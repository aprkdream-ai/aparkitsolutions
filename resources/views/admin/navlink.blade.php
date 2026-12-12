<a href="{{ $url }}" @if ($on) aria-current="page" @endif><x-aicon :name="$icon" /> <span>{{ $label }}</span>@if ($n) <b class="count">{{ $n }}<span class="sr"> unread</span></b>@endif</a>
