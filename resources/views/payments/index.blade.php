<x-mobile-layout title="Paiements">
    @forelse ($payments as $payment)
        <div class="mobile-card">
            <div class="mobile-card-title">{{ number_format($payment->amount) }} FCFA</div>
            <div class="mobile-card-muted">
                {{ $payment->type }} — {{ $payment->provider }} — {{ $payment->created_at?->format('d/m/Y H:i') }}
            </div>
            <div class="mobile-badges">
                <span class="mobile-badge">Status: {{ $payment->status }}</span>
                <span class="mobile-badge">Tél: {{ $payment->phone }}</span>
            </div>
            <div class="mobile-card-muted mobile-mono">{{ $payment->dexchange_transaction_id }}</div>
        </div>
    @empty
        <div class="mobile-card">
            <div class="mobile-card-muted">Aucun paiement.</div>
        </div>
    @endforelse
</x-mobile-layout>

