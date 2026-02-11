<x-mobile-layout title="Créer">
    <form method="POST" action="{{ route('tontines.store') }}" class="mobile-form">
        @csrf

        <label class="mobile-label">
            Nom
            <input class="mobile-input" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-label">
            Description
            <textarea class="mobile-textarea" name="description">{{ old('description') }}</textarea>
            @error('description') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-label">
            Montant par cycle (FCFA)
            <input class="mobile-input" name="amount_per_cycle" type="number" min="1" value="{{ old('amount_per_cycle', 1000) }}" required>
            @error('amount_per_cycle') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-label">
            Fréquence
            <select name="frequency" class="mobile-select" required>
                @foreach (['daily' => 'Quotidien', 'weekly' => 'Hebdomadaire', 'monthly' => 'Mensuel'] as $k => $label)
                    <option value="{{ $k }}" @selected(old('frequency', 'weekly') === $k)>{{ $label }}</option>
                @endforeach
            </select>
            @error('frequency') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <label class="mobile-label">
            Nombre total de membres
            <input class="mobile-input" name="total_members" type="number" min="2" value="{{ old('total_members', 10) }}" required>
            @error('total_members') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <button class="mobile-btn mobile-btn-primary" type="submit">Créer la tontine</button>
        <a class="mobile-btn mobile-btn-secondary" href="{{ route('tontines.index') }}">Annuler</a>
    </form>
</x-mobile-layout>

