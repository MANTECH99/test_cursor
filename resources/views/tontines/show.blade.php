<x-mobile-layout :title="$tontine->name">
    <div class="mobile-card">
        <div class="mobile-card-title">{{ $tontine->name }}</div>
        @if ($tontine->description)
            <div class="mobile-card-muted">{{ $tontine->description }}</div>
        @endif
        <div class="mobile-badges">
            <span class="mobile-badge">Code: {{ $tontine->join_code }}</span>
            <span class="mobile-badge">{{ number_format($tontine->amount_per_cycle) }} FCFA / tour</span>
            <span class="mobile-badge">{{ $tontine->frequency }}</span>
            <span class="mobile-badge">{{ $tontine->memberEntries->count() }}/{{ $tontine->total_members }} membres</span>
            <span class="mobile-badge">Status: {{ $tontine->status }}</span>
        </div>
    </div>

    <div class="mobile-section">
        <div class="mobile-section-title">Payer une cotisation</div>

        @php
            $current = $tontine->cycles->firstWhere('cycle_number', $tontine->current_cycle);
        @endphp

        @if ($current && $current->status === 'pending')
            <form method="POST" action="{{ route('payments.payContribution', $current) }}" class="mobile-inline-form">
                @csrf
                <select name="provider" class="mobile-select" required>
                    <option value="orange_money">Orange Money</option>
                    <option value="wave">Wave</option>
                </select>
                <button class="mobile-btn mobile-btn-primary" type="submit">Payer ma cotisation (tour {{ $current->cycle_number }})</button>
            </form>
        @else
            <div class="mobile-card">
                <div class="mobile-card-muted">Aucun cycle en attente pour le moment.</div>
            </div>
        @endif
    </div>

    <div class="mobile-section">
        <div class="mobile-section-title">Membres (ordre)</div>
        <div class="mobile-card">
            <ol class="mobile-list">
                @foreach ($tontine->members as $member)
                    <li class="mobile-list-item">
                        <div class="mobile-list-main">
                            <div class="mobile-list-title">{{ $member->name }}</div>
                            <div class="mobile-list-muted">Position {{ $member->pivot->position_order }}</div>
                        </div>
                        @if ($member->pivot->has_received)
                            <span class="mobile-pill mobile-pill-success">Reçu</span>
                        @else
                            <span class="mobile-pill">En attente</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    <div class="mobile-section">
        <div class="mobile-section-title">Cycles</div>
        @if ($tontine->cycles->isEmpty())
            <div class="mobile-card">
                <div class="mobile-card-muted">Cycles non générés (la tontine doit être complète).</div>
            </div>
        @else
            @foreach ($tontine->cycles as $cycle)
                <div class="mobile-card">
                    <div class="mobile-card-title">Tour {{ $cycle->cycle_number }}</div>
                    <div class="mobile-card-muted">
                        Bénéficiaire: {{ $cycle->beneficiary?->name }} — dû le {{ $cycle->due_date?->format('d/m/Y') }}
                    </div>
                    <div class="mobile-badges">
                        <span class="mobile-badge">Status: {{ $cycle->status }}</span>
                        @if ($cycle->cycle_number === $tontine->current_cycle)
                            <span class="mobile-badge mobile-badge-primary">Actuel</span>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</x-mobile-layout>

