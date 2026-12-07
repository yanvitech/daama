<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Daama')</title>

    <link rel="preload" href="/fonts/plus-jakarta-sans-latin-wght-normal.woff2?v=1" as="font" type="font/woff2" crossorigin>

    {{-- Appliqué avant le premier rendu pour éviter un flash de thème clair. --}}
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

    <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-sm focus:bg-surface focus:px-3 focus:py-2 focus:text-dense focus:font-semibold">
        Aller au contenu
    </a>

    {{-- Barre latérale (bureau) --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-primary text-on-primary lg:flex">
        <div class="flex items-center gap-2 px-4 py-5">
            <span class="flex h-9 w-9 items-center justify-center rounded-sm bg-on-primary/15">
                <x-icon name="crate" :size="20" />
            </span>
            <span>
                <span class="block text-h3">Daama</span>
                <span class="block text-badge font-semibold opacity-70">{{ $depotName ?? 'Dépôt Cotonou' }}</span>
            </span>
        </div>

        <nav class="flex-1 space-y-0.5 overflow-y-auto px-2 pb-4" aria-label="Navigation principale">
            @foreach (config('daama.nav') as $item)
                <x-nav-item
                    :label="$item['label']"
                    :icon="$item['icon']"
                    :route="$item['route']"
                    :active="$item['route'] && request()->routeIs($item['route'])"
                />
            @endforeach

            <div class="mt-4 border-t border-on-primary/15 pt-3">
                @foreach (config('daama.secondary_nav') as $item)
                    <x-nav-item :label="$item['label']" :icon="$item['icon']" :route="$item['route']" />
                @endforeach
            </div>
        </nav>

        <div class="border-t border-on-primary/15 p-3">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-on-primary/15 text-dense font-bold">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-dense font-semibold">{{ auth()->user()->name }}</span>
                    <span class="block text-badge opacity-70">Patron</span>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-sm p-2 text-on-primary/75 hover:bg-on-primary/10 hover:text-on-primary" title="Se déconnecter">
                        <x-icon name="logout" :size="18" />
                        <span class="sr-only">Se déconnecter</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-64">
        {{-- Barre du haut --}}
        <header class="sticky top-0 z-30 border-b border-line-soft bg-surface/95 backdrop-blur">
            <div class="mx-auto flex h-14 w-full max-w-6xl items-center gap-3 px-4 lg:h-16 lg:px-8">
                <span class="flex items-center gap-2 lg:hidden">
                    <span class="flex h-8 w-8 items-center justify-center rounded-sm bg-primary text-on-primary">
                        <x-icon name="crate" :size="18" />
                    </span>
                    <span class="text-h3 text-ink">Daama</span>
                </span>

                <p class="hidden text-dense font-semibold text-ink-2 lg:block">@yield('breadcrumb', 'Dépôt Cotonou')</p>

                <div class="ml-auto flex items-center gap-1">
                    <button
                        type="button"
                        data-theme-toggle
                        class="rounded-sm p-2 text-ink-2 hover:bg-line-soft hover:text-ink"
                        title="Changer de thème"
                    >
                        <x-icon name="moon" :size="18" />
                        <span class="sr-only">Changer de thème</span>
                    </button>

                    <button type="button" class="rounded-full p-1 hover:bg-line-soft" title="{{ auth()->user()->name }}">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-badge font-bold text-on-primary">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </span>
                        <span class="sr-only">{{ auth()->user()->name }}</span>
                    </button>
                </div>
            </div>
        </header>

        <main id="contenu" class="mx-auto w-full max-w-6xl px-4 pb-28 pt-5 lg:px-8 lg:pb-12 lg:pt-8">
            @yield('content')
        </main>
    </div>

    {{-- Navigation basse (mobile) --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-line-soft bg-surface pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Navigation mobile">
        <ul class="flex">
            @foreach (collect(config('daama.nav'))->where('mobile', true) as $item)
                @php($isActive = $item['route'] && request()->routeIs($item['route']))
                <li class="flex-1">
                    @if ($item['route'] && Route::has($item['route']))
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($isActive) aria-current="page" @endif
                            class="flex min-h-14 flex-col items-center justify-center gap-0.5 {{ $isActive ? 'text-action' : 'text-ink-2' }}"
                        >
                            <x-icon :name="$item['icon']" :size="20" />
                            <span class="text-badge font-semibold">{{ $item['short'] ?? $item['label'] }}</span>
                        </a>
                    @else
                        <span class="flex min-h-14 flex-col items-center justify-center gap-0.5 text-ink-3/60" title="Bientôt disponible">
                            <x-icon :name="$item['icon']" :size="20" />
                            <span class="text-badge font-semibold">{{ $item['short'] ?? $item['label'] }}</span>
                        </span>
                    @endif
                </li>
            @endforeach

            <li class="flex-1">
                <span class="flex min-h-14 flex-col items-center justify-center gap-0.5 text-ink-3/60" title="Bientôt disponible">
                    <x-icon name="more" :size="20" />
                    <span class="text-badge font-semibold">Plus</span>
                </span>
            </li>
        </ul>
    </nav>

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
