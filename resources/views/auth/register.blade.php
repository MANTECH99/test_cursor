<x-guest-layout>
    <h1 class="mobile-title">Créer un compte</h1>
    <p class="mobile-subtitle">Inscription avec téléphone</p>

    <form method="POST" action="{{ route('register.store') }}" class="mobile-form">
        @csrf

        <label class="mobile-label">
            Nom complet
            <input class="mobile-input" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-label">
            Téléphone
            <input class="mobile-input" name="phone" value="{{ old('phone') }}" required placeholder="ex: 77xxxxxxx">
            @error('phone') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-label">
            Email (optionnel)
            <input class="mobile-input" name="email" type="email" value="{{ old('email') }}">
            @error('email') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-label">
            Mot de passe
            <input class="mobile-input" name="password" type="password" required>
            @error('password') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-label">
            Confirmer le mot de passe
            <input class="mobile-input" name="password_confirmation" type="password" required>
        </label>

        <button class="mobile-btn mobile-btn-primary" type="submit">S'inscrire</button>

        <div class="mobile-muted">
            Déjà un compte ?
            <a class="mobile-link" href="{{ route('login') }}">Se connecter</a>
        </div>
    </form>
</x-guest-layout>

