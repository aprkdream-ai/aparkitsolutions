<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    protected function filtered(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) (is_string($request->query('q')) ? $request->query('q') : ''));

        return Enquiry::query()->latest()->latest('id')
            ->when(is_string($status) && isset(Enquiry::STATUSES[$status]), fn ($x) => $x->where('status', $status))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('data', 'like', "%{$q}%")));
    }

    public function index(Request $request)
    {
        return view('admin.enquiries', [
            'enquiries' => $this->filtered($request)->simplePaginate(25)->withQueryString(),
            'counts' => Enquiry::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
        ]);
    }

    public function show(Enquiry $enquiry)
    {
        if (! $enquiry->read_at) {
            $enquiry->update(['read_at' => now()]);
        }

        return view('admin.enquiry', ['e' => $enquiry]);
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $enquiry->update($request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))],
            'note' => ['nullable', 'string', 'max:5000'],
        ]));

        return back()->with('saved', 'Enquiry updated.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries')->with('saved', 'Enquiry deleted.');
    }

    public function attachment(Enquiry $enquiry, int $index)
    {
        $file = $enquiry->data['attachments'][$index] ?? abort(404);
        abort_unless(Storage::disk('local')->exists($file['path']), 404);

        return Storage::disk('local')->download($file['path'], $file['name']);
    }

    public function export(Request $request)
    {
        $rows = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // Excel reads UTF-8 correctly
            // A leading = + - @ would run as a formula in a spreadsheet.
            $safe = fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : (string) $v;
            fputcsv($out, ['Date', 'Form', 'Status', 'Name', 'Email', 'Phone', 'Company', 'Country', 'Service', 'Budget', 'Timeline', 'Urgency', 'Source', 'Message', 'Note'], escape: '');
            foreach ($rows as $e) {
                $d = $e->data;
                fputcsv($out, array_map($safe, [$e->created_at, Enquiry::FORMS[$e->form] ?? $e->form, $e->status, $e->name, $e->email, $d['phone'] ?? '', $d['company'] ?? '', $d['country'] ?? '', $d['service_title'] ?? '', $d['budget'] ?? '', $d['timeline'] ?? '', $d['urgency'] ?? '', $d['source'] ?? '', $d['message'] ?? '', $e->note]), escape: '');
            }
            fclose($out);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
