<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PrestaShop Module Generator</title>
    <link rel="stylesheet" href="{{ asset('vendor/prestashop-generator/build/app.css') }}">
</head>
<body class="antialiased">
    <div id="app" data-api-url="{{ url(config('prestashop-generator.routes.prefix', 'prestashop-generator') . '/generate') }}"></div>
    <script src="{{ asset('vendor/prestashop-generator/build/app.js') }}"></script>
</body>
</html>
