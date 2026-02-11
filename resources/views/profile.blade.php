<x-mobile-layout title="Profil">
    <div class="mobile-card">
        <div class="mobile-card-title">{{ auth()->user()->name }}</div>
        <div class="mobile-card-muted">Téléphone: {{ auth()->user()->phone }}</div>
        <div class="mobile-card-muted">Rôle: {{ auth()->user()->role }}</div>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="mobile-section">
        @csrf
        <button class="mobile-btn mobile-btn-danger" type="submit">Se déconnecter</button>
    </form>
</x-mobile-layout>

