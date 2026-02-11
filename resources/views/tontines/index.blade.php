<x-mobile-layout title="Mes tontines">
    <div class="mobile-actions">
        <a class="mobile-btn mobile-btn-primary" href="{{ route('tontines.create') }}">Créer</a>
        <a class="mobile-btn mobile-btn-secondary" href="{{ route('tontines.join') }}">Rejoindre</a>
    </div>

    @forelse ($tontines as $tontine)
        <a class="mobile-card mobile-card-link" href="{{ route('tontines.show', $tontine) }}">
            <div class="mobile-card-title">{{ $tontine->name }}</div>
            <div class="mobile-card-muted">
                Status: {{ $tontine->status }} — Créée par {{ $tontine->creator->name ?? 'N/A' }}
            </div>
        </a>
    @empty
        <div class="mobile-card">
            <div class="mobile-card-muted">Aucune tontine pour le moment.</div>
        </div>
    @endforelse
</x-mobile-layout>

