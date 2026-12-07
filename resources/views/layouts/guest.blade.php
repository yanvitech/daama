<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">

    <title>@yield('title', 'Daama')</title>

    <link rel="preload" href="/fonts/plus-jakarta-sans-latin-wght-normal.woff2?v=1" as="font" type="font/woff2" crossorigin>

    <script>
        try {
            var stored = localStorage.getItem('daama-theme');
            if (stored === 'dark' || stored === 'light') {
                document.documentElement.dataset.theme = stored;
            }
        } catch (e) {}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-canvas text-ink">

    {{-- Bandeau de marque : vert bouteille, jamais terre cuite (réservée à l'action). --}}
    <header class="bg-primary text-on-primary">
        <div class="mx-auto flex w-full max-w-5xl items-center gap-2 px-4 py-4">
            <span class="flex h-9 w-9 items-center justify-center rounded-sm bg-on-primary/15">
                <x-icon name="crate" :size="20" />
            </span>
            <span>
                <span class="block text-h3 leading-tight">Daama</span>
                <span class="block text-badge font-semibold opacity-70">Gestion de dépôt de boissons</span>
            </span>
        </div>
    </header>

    <main id="contenu" class="mx-auto flex w-full max-w-md flex-col px-4 py-8">
        @yield('content')
    </main>

    <footer class="mx-auto w-full max-w-md px-4 pb-8 text-label text-ink-3">
        <p>Bénin · montants en FCFA · interface en français</p>
    </footer>

    <script>
        (() => {
            const root = document.documentElement;

            document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
                button.addEventListener('click', () => {
                    const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
                    root.dataset.theme = next;

                    try {
                        localStorage.setItem('daama-theme', next);
                    } catch (e) {}
                });
            });
        })();
    </script>
</body>
</html>
