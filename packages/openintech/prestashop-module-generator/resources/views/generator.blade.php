<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PrestaShop Module Generator</title>

    @if(file_exists(public_path('vendor/prestashop-generator/build/app.css')))
        <link rel="stylesheet" href="{{ asset('vendor/prestashop-generator/build/app.css') }}">
    @else
        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/standalone-generator.tsx'])
    @endif
</head>
<body class="antialiased">
    <div id="app" data-api-url="{{ url(config('prestashop-generator.routes.prefix', 'prestashop-generator') . '/generate') }}"></div>

    @if(file_exists(public_path('vendor/prestashop-generator/build/app.js')))
        <script src="{{ asset('vendor/prestashop-generator/build/app.js') }}"></script>
    @endif
</body>
</html>
