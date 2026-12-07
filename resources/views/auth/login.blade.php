@extends('layouts.guest')

@section('title', 'Connexion — Daama')

@section('content')
    <div class="card p-6">
        <h1 class="text-h1 text-ink">Connexion</h1>
        <p class="mt-1 text-dense text-ink-2">
            Entre avec le compte du dépôt. Le patron voit tout ; le livreur ne voit que sa tournée.
        </p>

        @if (session('status'))
            <div class="alert alert-success mt-4" role="status">
                <x-icon name="check" />
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4" novalidate>
            @csrf

            <div>
                <label for="email" class="mb-1 block text-label text-ink">Adresse e-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="field"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    inputmode="email"
                    required
                    autofocus
                    @error('email') aria-invalid="true" aria-describedby="email-erreur" @enderror
                >
                @error('email')
                    <p id="email-erreur" class="field-error mt-1">{{ $message }}</p>
                @else
                    <p class="field-hint mt-1">Celle du compte créé pour ton dépôt.</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-label text-ink">Mot de passe</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="field"
                    autocomplete="current-password"
                    required
                    @error('password') aria-invalid="true" aria-describedby="password-erreur" @enderror
                >
                @error('password')
                    <p id="password-erreur" class="field-error mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex min-h-11 items-center gap-2 text-dense text-ink-2">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded-sm border border-line">
                <span>Rester connecté sur cet appareil</span>
            </label>

            <button type="submit" class="btn btn-action w-full">
                <x-icon name="logout" :size="18" />
                Se connecter
            </button>
        </form>
    </div>

    <div class="mt-4 flex items-center justify-between px-1">
        <p class="text-label text-ink-3">Mot de passe oublié ? Demande au patron de le réinitialiser.</p>

        <button type="button" data-theme-toggle class="btn btn-ghost text-dense">
            <x-icon name="moon" :size="16" />
            <span>Thème</span>
        </button>
    </div>
@endsection
