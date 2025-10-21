{{-- Assets pour la production - sans Vite --}}
@php
    $manifestPath = public_path('build/.vite/manifest.json');
    $manifest = file_exists($manifestPath) ? json_decode(file_get_contents($manifestPath), true) : null;
@endphp

@if($manifest && isset($manifest['resources/css/app.css']))
    <link rel="stylesheet" href="{{ asset('build/' . $manifest['resources/css/app.css']['file']) }}">
@endif

@if($manifest && isset($manifest['resources/js/app.js']))
    <script src="{{ asset('build/' . $manifest['resources/js/app.js']['file']) }}"></script>
@endif
