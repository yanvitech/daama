<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>@yield('title', 'Daama')</title>

    {{-- Une seule police, un seul fichier préchargé (26,7 Ko). --}}
    <link rel="preload" href="/fonts/plus-jakarta-sans-latin-wght-normal.woff2?v=1" as="font" type="font/woff2" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-body text-ink antialiased">
    @yield('content')
</body>
</html>
