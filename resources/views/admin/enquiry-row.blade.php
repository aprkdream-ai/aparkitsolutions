<a class="enq @if (! $e->read_at) is-unread @endif" href="{{ route('admin.enquiries.show', $e) }}">
    <span class="avatar avatar--soft" aria-hidden="true">{{ mb_strtoupper(mb_substr($e->name, 0, 1)) }}</span>
    <span class="enq-main"><strong>{{ $e->name }}@if (! $e->read_at)<span class="sr"> (unread)</span>@endif</strong><span>{{ $e->data['service_title'] ?? \App\Models\Enquiry::FORMS[$e->form] ?? $e->form }} · {{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $e->data['message'] ?? ''), 80) }}</span></span>
    <span class="enq-side"><time datetime="{{ $e->created_at->toIso8601String() }}">{{ $e->created_at->diffForHumans(short: true) }}</time><span class="tag tag--{{ $e->status }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></span>
</a>
