<x-guest-layout>
    <h1 class="mobile-title">Connexion</h1>
    <p class="mobile-subtitle">Accéder à vos tontines</p>

    <form method="POST" action="{{ route('login.store') }}" class="mobile-form">
        @csrf

        <label class="mobile-label">
            Téléphone
            <input class="mobile-input" name="phone" value="{{ old('phone') }}" required>
            @error('phone') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-label">
            Mot de passe
            <input class="mobile-input" name="password" type="password" required>
            @error('password') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-checkbox">
            <input type="checkbox" name="remember" value="1">
            Se souvenir de moi
        </label>

        <button class="mobile-btn mobile-btn-primary" type="submit">Se connecter</button>

        <div class="mobile-muted">
            Pas encore de compte ?
            <a class="mobile-link" href="{{ route('register') }}">Créer un compte</a>
        </div>
    </form>
</x-guest-layout>

