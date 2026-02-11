<?php

namespace App\Http\Controllers;

use App\Models\Cycle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $tontineIds = $user->tontines()->pluck('tontines.id');

        $activeTontines = $user->tontines()
            ->where('status', 'active')
            ->count();

        $nextCycle = Cycle::query()
            ->whereIn('tontine_id', $tontineIds)
            ->where('status', 'pending')
            ->whereDoesntHave('contributions', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('status', 'success');
            })
            ->with('tontine')
            ->orderBy('due_date')
            ->first();

        $totalReceived = Cycle::query()
            ->where('beneficiary_user_id', $user->id)
            ->where('status', 'completed')
            ->sum('total_amount');

        $tontines = $user->tontines()
            ->with(['cycles' => fn ($q) => $q->orderBy('cycle_number')])
            ->get();

        return view('dashboard', compact('activeTontines', 'nextCycle', 'totalReceived', 'tontines'));
    }
}

