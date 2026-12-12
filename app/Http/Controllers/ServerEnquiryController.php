<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServerEnquiryRequest;
use App\Support\Captcha;
use App\Support\Content;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

/** Server and hosting enquiries. Reuses the contact form's spam checks, backup, and email delivery. */
class ServerEnquiryController extends ContactController
{
    protected string $sentTitle = 'Thank you, your server enquiry has been received.';

    protected string $sentMessage = 'We will review the details and reply with questions or next steps.';

    public function show(Request $request)
    {
        $services = Content::services()->where('form', 'server');
        $service = $request->query('service');

        return view('pages.server-enquiry', [
            'seo' => Seo::make(
                'Server & Hosting Enquiry',
                'Tell us about your VPS, cloud server, migration, or deployment. APARK IT Solutions will review your setup and reply with questions or next steps.',
                ['breadcrumbs' => ['Server Enquiry' => null]]
            ),
            'services' => $services,
            'options' => config('site.contact.server'),
            'formToken' => Crypt::encryptString((string) now()->timestamp),
            'captcha' => Captcha::make(),
            'selectedService' => is_string($service) && $services->has($service) ? $service : null,
        ]);
    }

    public function submit(ServerEnquiryRequest $request)
    {
        if ($this->looksLikeSpam($request)) {
            Log::notice('Server enquiry spam blocked', ['ip' => $request->ip()]);

            return $this->respond($request, 'sent'); // bots get no signal
        }

        $input = $request->safe();
        $sections = array_filter([
            'Current problem or goal' => $input['problem'],
            'Server provider' => $input['provider'] ?? null,
            'Hosting environment' => $input['environment'] ?? null,
            'Operating system' => $input['system'] ?? null,
            'Application technology' => $input['technology'] ?? null,
            'Additional information' => $input['details'] ?? null,
        ]);

        return $this->deliver($request, array_filter([
            'form' => 'server_enquiry',
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $input['phone'] ?? null,
            'company' => $input['company'] ?? null,
            'service_title' => Content::find('services', $input['service'])['title'] ?? 'Other / not sure',
            'urgency' => $input['urgency'],
            'message' => collect($sections)->map(fn ($text, $label) => "{$label}:\n{$text}")->implode("\n\n"),
        ]));
    }
}
