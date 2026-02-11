<?php

namespace App\Jobs;

use App\Models\Cycle;
use App\Models\Tontine;
use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateCyclesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $tontineId)
    {
    }

    public function handle(): void
    {
        $tontine = Tontine::with(['memberEntries' => fn ($q) => $q->orderBy('position_order')])->findOrFail($this->tontineId);

        // Cycles déjà générés
        if ($tontine->cycles()->exists()) {
            return;
        }

        $members = $tontine->memberEntries;
        if ($members->count() !== (int) $tontine->total_members) {
            return;
        }

        $start = CarbonImmutable::today();
        $totalAmount = (int) $tontine->amount_per_cycle * (int) $tontine->total_members;

        foreach ($members as $member) {
            $cycleNumber = (int) $member->position_order;
            $dueDate = match ($tontine->frequency) {
                'daily' => $start->addDays($cycleNumber - 1),
                'weekly' => $start->addWeeks($cycleNumber - 1),
                'monthly' => $start->addMonths($cycleNumber - 1),
                default => $start->addWeeks($cycleNumber - 1),
            };

            Cycle::create([
                'tontine_id' => $tontine->id,
                'cycle_number' => $cycleNumber,
                'beneficiary_user_id' => $member->user_id,
                'total_amount' => $totalAmount,
                'due_date' => $dueDate->toDateString(),
                'status' => 'pending',
            ]);
        }
    }
}

