<?php

namespace App\Jobs;

use App\Models\Cycle;
use App\Models\TontineMember;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckCycleCompletionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $cycleId)
    {
    }

    public function handle(): void
    {
        $cycle = Cycle::with('tontine')->findOrFail($this->cycleId);

        if ($cycle->status === 'completed') {
            return;
        }

        $tontine = $cycle->tontine;
        $totalMembers = (int) $tontine->total_members;

        $successCount = $cycle->contributions()
            ->where('status', 'success')
            ->count();

        if ($successCount < $totalMembers) {
            return;
        }

        $cycle->status = 'completed';
        $cycle->save();

        // Marquer le bénéficiaire comme "a reçu"
        TontineMember::query()
            ->where('tontine_id', $tontine->id)
            ->where('user_id', $cycle->beneficiary_user_id)
            ->update(['has_received' => true]);

        // Avancer le cycle courant
        $tontine->current_cycle = min($tontine->current_cycle + 1, $totalMembers);
        if ($tontine->current_cycle >= $totalMembers) {
            // Si tous les cycles sont terminés, on pourra passer la tontine en completed.
            $allCompleted = $tontine->cycles()
                ->where(fn (Builder $q) => $q->where('status', '!=', 'completed'))
                ->doesntExist();

            if ($allCompleted) {
                $tontine->status = 'completed';
            }
        }
        $tontine->save();
    }
}

