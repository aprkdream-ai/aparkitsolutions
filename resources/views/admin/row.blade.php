@php($compact = collect($cols)->every(fn ($c) => in_array($c[0], ['text', 'choice'])))
<div class="row @if ($compact) row--line @endif" data-row>
    <div class="row-fields">
    @if ($type === 'keyed')<input type="hidden" name="{{ $n }}[{{ $i }}][_key]" value="{{ $row['_key'] ?? '' }}">@endif
    @foreach ($cols as $c => $col)
        @php($cv = $row[$c] ?? '')
        @php($cv = is_array($cv) ? implode("\n", $cv) : $cv)
        <label><span>{{ $col[1] }}</span>
            @if ($col[0] === 'text')<input name="{{ $n }}[{{ $i }}][{{ $c }}]" value="{{ $cv }}">
            @elseif ($col[0] === 'choice')<select name="{{ $n }}[{{ $i }}][{{ $c }}]">@foreach ($S::options($col) as $o => $label)<option value="{{ $o }}" @selected((string) $cv === (string) $o)>{{ $label }}</option>@endforeach</select>
            @else<textarea name="{{ $n }}[{{ $i }}][{{ $c }}]" data-grow rows="2">{{ $cv }}</textarea>@endif
        </label>
    @endforeach
    </div>
    <div class="row-tools"><button type="button" class="ibtn" data-up aria-label="Move up"><x-aicon name="chevron-down" class="icon flip" /></button><button type="button" class="ibtn" data-down aria-label="Move down"><x-aicon name="chevron-down" /></button><button type="button" class="ibtn bad" data-remove aria-label="Remove"><x-aicon name="trash" /></button></div>
</div>
