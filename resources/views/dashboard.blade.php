<x-mobile-layout title="Dashboard">
    <div class="mobile-grid">
        <div class="mobile-card">
            <div class="mobile-card-label">Tontines actives</div>
            <div class="mobile-card-value">{{ $activeTontines }}</div>
        </div>
        <div class="mobile-card">
            <div class="mobile-card-label">Total reçu</div>
            <div class="mobile-card-value">{{ number_format($totalReceived) }} FCFA</div>
        </div>
    </div>

    <div class="mobile-section">
        <div class="mobile-section-title">Prochain paiement</div>

        @if ($nextCycle)
            <div class="mobile-card">
                <div class="mobile-card-title">{{ $nextCycle->tontine->name }}</div>
                <div class="mobile-card-muted">
                    Cycle {{ $nextCycle->cycle_number }} — dû le {{ $nextCycle->due_date?->format('d/m/Y') }}
                </div>

                <form method="POST" action="{{ route('payments.payContribution', $nextCycle) }}" class="mobile-inline-form">
                    @csrf
                    <select name="provider" class="mobile-select" required>
                        <option value="orange_money">Orange Money</option>
                        <option value="wave">Wave</option>
                    </select>
                    <button class="mobile-btn mobile-btn-primary" type="submit">Payer ma cotisation</button>
                </form>
            </div>
        @else
            <div class="mobile-card">
                <div class="mobile-card-muted">Aucune cotisation en attente pour le moment.</div>
            </div>
        @endif
    </div>

    <div class="mobile-section">
        <div class="mobile-section-title">Mes tontines</div>

        @forelse ($tontines as $tontine)
            <a class="mobile-card mobile-card-link" href="{{ route('tontines.show', $tontine) }}">
                <div class="mobile-card-title">{{ $tontine->name }}</div>
                <div class="mobile-card-muted">
                    Tour actuel: {{ $tontine->current_cycle }} — Status: {{ $tontine->status }}
                </div>
            </a>
        @empty
            <div class="mobile-card">
                <div class="mobile-card-muted">Vous n’êtes membre d’aucune tontine.</div>
            </div>
        @endforelse
    </div>
</x-mobile-layout>

