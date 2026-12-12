@php
    $S = \App\Support\AdminSchema::class;
    $k = str_replace('.', '__', $name); $id = 'f-'.$k; $n = "f[{$k}]"; $type = $field[0];
    $restored = session()->hasOldInput();
    $v = $restored ? old("f.{$k}") : $value;
    if (! $restored && $type === 'lines') { $v = implode("\n", (array) $v); }
    $icons = $name === 'icon';
@endphp
<div class="field" @error('f.'.$k) data-error @enderror>
@if ($type === 'bool')
    <label class="switch"><input type="hidden" name="{{ $n }}" value="0"><input type="checkbox" role="switch" name="{{ $n }}" value="1" @checked($v)><i aria-hidden="true"></i><span>{{ $field[1] }}</span></label>
@elseif ($icons)
    <fieldset><legend>{{ $field[1] }}</legend><div class="icons">@foreach ($S::options($field) as $o)<label title="{{ $o }}"><input type="radio" name="{{ $n }}" value="{{ $o }}" @checked($v === $o)><x-icon :name="$o" /><span class="sr">{{ $o }}</span></label>@endforeach</div></fieldset>
@elseif ($type === 'refs')
    @php($options = $S::options($field))
    <fieldset data-refs><legend>{{ $field[1] }} <span class="num" data-count>{{ count((array) $v) }} selected</span></legend>
        @if (count($options) > 12)<input type="search" class="mini" placeholder="Filter" aria-label="Filter {{ mb_strtolower($field[1]) }}" data-refs-filter>@endif
        <div class="checks">
        {{-- Saved order first: the website shows them in this order --}}
        @foreach (array_replace(array_intersect_key(array_flip((array) $v), $options), $options) as $o => $label)
            <label class="check"><input type="checkbox" name="{{ $n }}[]" value="{{ $o }}" @checked(in_array($o, (array) $v))> <span>{{ $label }}</span></label>
        @endforeach
    </div></fieldset>
@elseif (in_array($type, ['rows', 'pairs', 'map', 'keyed']))
    @php($cols = $S::columns($field))
    @php($rows = $restored ? array_values((array) $v) : $S::toRows($field, $v))
    <fieldset data-rows><legend>{{ $field[1] }}</legend>
        <div data-list>@foreach ($rows as $i => $row) @include('admin.row') @endforeach</div>
        <template>@include('admin.row', ['i' => '__i__', 'row' => []])</template>
        <button type="button" class="btn btn--quiet" data-add><x-aicon name="plus" /> Add</button>
    </fieldset>
@else
    <label for="{{ $id }}">{{ $field[1] }}@if (! empty($field['required']))<span class="req" title="Required">*<span class="sr"> required</span></span>@endif</label>
    @if ($type === 'select')
        <select id="{{ $id }}" name="{{ $n }}">@foreach ($S::options($field) as $o => $label)<option value="{{ $o }}" @selected((string) $v === (string) $o)>{{ $label }}</option>@endforeach</select>
    @elseif ($type === 'image')
        <div class="drop" data-drop>
            <img src="{{ $value ? asset($value) : '' }}" alt="Current image" @if (! $value) hidden @endif>
            <p><x-aicon name="image" /> Choose or drop an image<br><small>JPG, PNG, or WebP, up to 8 MB</small></p>
            <input id="{{ $id }}" name="{{ $n }}" type="file" accept="image/jpeg,image/png,image/webp">
        </div>
        @if ($value)<label class="check"><input type="checkbox" name="remove[{{ $k }}]" value="1"> <span>Remove this image</span></label>@endif
    @elseif ($type === 'markdown')
        <div class="md" data-md="{{ route('admin.preview') }}">
            <div class="md-bar" role="toolbar" aria-label="Formatting">
                <button type="button" data-md-do="h">Heading</button><button type="button" data-md-do="b"><b>Bold</b></button><button type="button" data-md-do="l">List</button><button type="button" data-md-do="a">Link</button>
                <button type="button" class="md-toggle" data-md-preview aria-pressed="false">Preview</button>
            </div>
            <textarea id="{{ $id }}" name="{{ $n }}" rows="{{ $name === 'body' ? 22 : 10 }}">{{ $v }}</textarea><div class="md-out" hidden tabindex="0" aria-label="Preview"></div>
        </div>
    @elseif (in_array($type, ['textarea', 'lines']))
        <textarea id="{{ $id }}" name="{{ $n }}" @if (! empty($field['items'])) data-items @endif data-grow rows="{{ max(2, substr_count((string) $v, "\n") + 1) }}" @if ($name === 'meta_description') data-ideal="120,158" @endif>{{ $v }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $n }}" type="{{ $type === 'date' ? 'date' : 'text' }}" value="{{ $v }}" @isset($field['suggest']) list="{{ $id }}-l" @endisset @if ($name === 'meta_title') data-ideal="15,40" @endif>
        @isset($field['suggest'])<datalist id="{{ $id }}-l">@foreach ($field['suggest']() as $o)<option value="{{ $o }}">@endforeach</datalist>@endisset
    @endif
@endif
@isset($field['hint'])<p class="hint">{{ $field['hint'] }}</p>@endisset
@error('f.'.$k)<p class="err">{{ $message }}</p>@enderror
</div>
