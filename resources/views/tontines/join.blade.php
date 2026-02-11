<x-mobile-layout title="Rejoindre">
    <form method="POST" action="{{ route('tontines.join.store') }}" class="mobile-form">
        @csrf

        <label class="mobile-label">
            Code de la tontine
            <input class="mobile-input" name="join_code" value="{{ old('join_code') }}" required placeholder="ex: A1B2C3">
            @error('join_code') <div class="mobile-error">{{ $message }}</div> @enderror
        </label>

        <button class="mobile-btn mobile-btn-primary" type="submit">Rejoindre</button>
        <a class="mobile-btn mobile-btn-secondary" href="{{ route('tontines.index') }}">Retour</a>
    </form>
</x-mobile-layout>

