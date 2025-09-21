@props(['name'])

<svg {{ $attributes->merge(['class' => 'icon']) }} aria-hidden="true" focusable="false">
    <use href="{{ get_theme_file_uri('resources/sprites/icons.svg') }}#{{ $name }}"></use>
</svg>