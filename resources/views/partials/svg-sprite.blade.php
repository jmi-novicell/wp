@if (file_exists($path = get_theme_file_path('public/build/resources/svg/icons.svg')))
    {!! file_get_contents($path) !!}
@endif