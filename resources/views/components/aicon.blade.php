@props(['name'])
@php($own = in_array($name, ['search', 'plus', 'trash', 'copy', 'logout', 'inbox', 'image', 'settings', 'grip', 'download', 'file', 'lock', 'home', 'edit', 'text']))
<svg {{ $attributes->merge(['class' => 'icon']) }} aria-hidden="true" focusable="false"><use href="{{ asset_v($own ? 'assets/img/admin-icons.svg' : 'assets/img/icons.svg') }}#{{ $name }}"></use></svg>
