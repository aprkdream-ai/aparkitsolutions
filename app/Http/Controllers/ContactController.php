<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactAcknowledgement;
use App\Mail\ContactSubmitted;
use App\Models\Enquiry;
use App\Support\Captcha;
use App\Support\Cms;
use App\Support\Content;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ContactController extends Controller
{
    /** Minimum seconds between rendering the form and submitting it (bots submit instantly). */
    public const MIN_FILL_SECONDS = 3;

    /** Confirmation shown by the AJAX response before the browser moves to the thank-you page. */
    protected string $sentTitle = 'contact.thank-you-your-message-has-been';

    protected string $sentMessage = 'contact.we-have-received-your-enquiry-and';

    public function show(Request $request)
    {
        return view('pages.contact', [
            'seo' => Seo::make(
                txt('seo.contact-us-start-a-project'),
                txt('seo.tell-us-about-your-software-website'),
                ['breadcrumbs' => ['Contact' => null]]
            )->schema(Seo::localBusiness() ?? []),
            'services' => Content::services(),
            'formToken' => Crypt::encryptString((string) now()->timestamp),
            'captcha' => Captcha::make(),
            'selectedService' => is_string($service = $request->query('service')) && Content::services()->has($service) ? $service : null,
        ]);
    }

    /** Returns a fresh captcha question (used by the refresh button). */
    public function captcha()
    {
        $captcha = Captcha::make();

        return response()->json(['question' => $captcha['question'], 'token' => $captcha['token']])->header('Cache-Control', 'no-store');
    }

    public function store(ContactRequest $request)
    {

        if ($this->looksLikeSpam($request)) {
            Log::notice('Contact form spam blocked', ['ip' => $request->ip()]);

            // Respond as if successful so bots get no signal.
            return $this->respond($request, 'sent');
        }

        $data = $request->safe()->except(['consent', 'captcha']);
        $data['service_title'] = Content::find('services', $data['service'] ?? '')['title'] ?? (($data['service'] ?? null) === 'other' ? 'Other / not sure' : null);

        return $this->deliver($request, $data);
    }

    /** Stores the enquiry, emails the team, and queues the visitor's confirmation. */
    protected function deliver(Request $request, array $data)
    {
        // How the visitor found us, filled in by app.js. Informational only, so it never blocks an enquiry.
        $source = $request->input('source');
        $source = is_string($source) ? Str::limit(trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $source)), 300, '') : '';
        if ($source !== '') {
            $data['source'] = $source;
        }

        $this->storeBackup($data, $request);

        $recipient = config('site.contact.recipient');
        try {
            if (! $recipient) {
                throw new \RuntimeException('CONTACT_RECIPIENT is not configured.');
            }
            Mail::to($recipient)->send(new ContactSubmitted($data));
        } catch (Throwable $e) {
            Log::error('Contact form mail failed: '.$e->getMessage());

            // The enquiry is still stored when backups are enabled, so it is not lost.
            if (! config('site.contact.store_submissions')) {
                return $this->respond($request, 'error');
            }
        }

        if (config('site.contact.crm_webhook')) {
            defer(fn () => $this->sendToCrm($data));
        }

        // Confirmation to the visitor, sent after the response so the form stays fast.
        if (config('site.contact.autoreply')) {
            defer(function () use ($data) {
                try {
                    Mail::to($data['email'], $data['name'])->send(new ContactAcknowledgement($data));
                } catch (Throwable $e) {
                    Log::warning('Contact auto-reply failed: '.$e->getMessage());
                }
            });
        }

        return $this->respond($request, 'sent');
    }

    /** Posts the enquiry to a CRM or automation tool (n8n, Zapier, HubSpot workflow...). Files are never sent. */
    protected function sendToCrm(array $data): void
    {
        $url = config('site.contact.crm_webhook');
        if (! str_starts_with($url, 'https://')) {
            Log::warning('CRM webhook skipped: the address must start with https://');

            return;
        }
        $payload = json_encode(Arr::except($data, 'attachments') + ['form' => 'contact', 'submitted_at' => now()->toIso8601String()], JSON_UNESCAPED_UNICODE);
        $secret = (string) config('site.contact.crm_secret');
        try {
            Http::timeout(8)->withBody($payload, 'application/json')
                ->withHeaders($secret === '' ? [] : ['X-Signature' => hash_hmac('sha256', $payload, $secret)])
                ->post($url)->throw();
        } catch (Throwable $e) {
            Log::warning('CRM webhook failed: '.class_basename($e).' '.$e->getCode()); // the message may contain the private address
        }
    }

    /** JSON for AJAX submissions (with a fresh captcha); redirect + flash for the no-JS fallback. */
    protected function respond(Request $request, string $status)
    {
        if ($request->expectsJson()) {
            $captcha = Captcha::make();
            $email = config('site.contact.email');

            return response()->json([
                'status' => $status,
                'title' => $status === 'sent' ? txt($this->sentTitle) : 'Sorry, we could not send your message.',
                'message' => $status === 'sent'
                    ? txt($this->sentMessage)
                    : 'Please try again in a few minutes'.($email ? ' or email us at '.$email : '').'.',
                'redirect' => $status === 'sent' ? route('thank-you') : null,
                'captcha' => ['question' => $captcha['question'], 'token' => $captcha['token']],
            ], $status === 'sent' ? 200 : 503);
        }

        $redirect = $status === 'sent' ? redirect()->route('thank-you') : back()->withInput();

        return $redirect->with('contact_status', $status);
    }

    protected function looksLikeSpam(Request $request): bool
    {
        if (filled($request->input('website'))) { // honeypot
            return true;
        }

        try {
            $renderedAt = (int) Crypt::decryptString((string) $request->input('form_token'));
        } catch (Throwable) {
            return true;
        }

        $elapsed = now()->timestamp - $renderedAt;

        return $elapsed < self::MIN_FILL_SECONDS || $elapsed > 86400;
    }

    protected function storeBackup(array $data, Request $request): void
    {
        if (! config('site.contact.store_submissions')) {
            return;
        }

        // With the admin panel on, enquiries go to its inbox; the file is the fallback if the database fails.
        if (Cms::enabled()) {
            try {
                Enquiry::record($data + ['ip' => $request->ip()]);

                return;
            } catch (Throwable $e) {
                report($e);
            }
        }

        try {
            Storage::disk('local')->append('contact/submissions.jsonl', json_encode($data + [
                'submitted_at' => now()->toIso8601String(),
                'ip' => $request->ip(),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        } catch (Throwable $e) {
            Log::error('Contact form backup failed: '.$e->getMessage());
        }
    }
}
