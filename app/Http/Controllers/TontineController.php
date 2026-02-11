<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateCyclesJob;
use App\Models\Tontine;
use App\Models\TontineMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TontineController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $tontines = $user->tontines()
            ->with('creator')
            ->latest('tontines.created_at')
            ->get();

        return view('tontines.index', compact('tontines'));
    }

    public function create(): View
    {
        return view('tontines.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'amount_per_cycle' => ['required', 'integer', 'min:1'],
            'frequency' => ['required', Rule::in(['daily', 'weekly', 'monthly'])],
            'total_members' => ['required', 'integer', 'min:2', 'max:1000'],
        ]);

        // Génère un code d'invitation court.
        do {
            $joinCode = Str::upper(Str::random(6));
        } while (Tontine::where('join_code', $joinCode)->exists());

        $tontine = Tontine::create([
            ...$validated,
            'join_code' => $joinCode,
            'created_by' => $request->user()->id,
            'status' => 'active',
            'current_cycle' => 1,
        ]);

        // Le créateur rejoint automatiquement en position 1.
        TontineMember::create([
            'tontine_id' => $tontine->id,
            'user_id' => $request->user()->id,
            'position_order' => 1,
            'has_received' => false,
        ]);

        return redirect()->route('tontines.show', $tontine);
    }

    public function show(Request $request, Tontine $tontine): View
    {
        $user = $request->user();

        $isMember = $tontine->members()->whereKey($user->id)->exists();
        abort_unless($user->isAdmin() || $isMember, 403);

        $tontine->load([
            'creator',
            'members' => fn ($q) => $q->orderBy('tontine_members.position_order'),
            'cycles' => fn ($q) => $q->orderBy('cycle_number'),
        ]);

        return view('tontines.show', compact('tontine'));
    }

    public function joinForm(): View
    {
        return view('tontines.join');
    }

    public function join(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'join_code' => ['required', 'string', 'max:50'],
        ]);

        $tontine = Tontine::where('join_code', strtoupper($validated['join_code']))->firstOrFail();

        if ($tontine->status !== 'active') {
            return back()->withErrors(['join_code' => 'Cette tontine n’est pas active.']);
        }

        $user = $request->user();

        if ($tontine->members()->whereKey($user->id)->exists()) {
            return redirect()->route('tontines.show', $tontine);
        }

        $currentCount = $tontine->memberEntries()->count();
        if ($currentCount >= $tontine->total_members) {
            return back()->withErrors(['join_code' => 'Cette tontine est déjà complète.']);
        }

        $nextPosition = (int) $tontine->memberEntries()->max('position_order') + 1;

        TontineMember::create([
            'tontine_id' => $tontine->id,
            'user_id' => $user->id,
            'position_order' => $nextPosition,
            'has_received' => false,
        ]);

        // Générer les cycles quand la tontine devient complète.
        $newCount = $tontine->memberEntries()->count();
        if ($newCount === (int) $tontine->total_members) {
            GenerateCyclesJob::dispatchSync($tontine->id);
        }

        return redirect()->route('tontines.show', $tontine);
    }
}

