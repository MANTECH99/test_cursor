<?php

namespace App\Http\Controllers;

use App\Jobs\CheckCycleCompletionJob;
use App\Models\Contribution;
use App\Models\Cycle;
use App\Models\Payment;
use App\Services\DexchangeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = $request->user()
            ->payments()
            ->latest()
            ->limit(100)
            ->get();

        return view('payments.index', compact('payments'));
    }

    public function payContribution(Request $request, Cycle $cycle, DexchangeService $dexchange): RedirectResponse
    {
        $validated = $request->validate([
            'provider' => ['required', Rule::in(['orange_money', 'wave'])],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = $request->user();
        $tontine = $cycle->tontine()->with('members')->firstOrFail();

        abort_unless($tontine->members()->whereKey($user->id)->exists(), 403);
        abort_unless($cycle->status === 'pending', 400);

        $amount = (int) $tontine->amount_per_cycle;
        $phone = $validated['phone'] ?? $user->phone;
        $provider = $validated['provider'];
        // DExchange peut tronquer l'externalTransactionId: on met l'aléatoire au début.
        $reference = Str::upper(Str::random(12)).'-'.$cycle->id.$user->id;

        // Crée/garantit la contribution en pending.
        $contribution = Contribution::firstOrCreate(
            ['cycle_id' => $cycle->id, 'user_id' => $user->id],
            [
                'tontine_id' => $tontine->id,
                'amount' => $amount,
                'payment_method' => $provider,
                'status' => 'pending',
            ]
        );

        if ($contribution->status === 'success') {
            return back()->withErrors(['provider' => 'Cotisation déjà payée pour ce cycle.']);
        }

        $description = "Cotisation tontine {$tontine->name} — tour {$cycle->cycle_number}";

        $init = $dexchange->initiatePayment($amount, $phone, $provider, $reference, [
            'description' => $description,
            'customer_name' => $user->name,
            'customer_email' => $user->email ?: 'client@example.com',
            'success_url' => route('payments.index'),
            'failure_url' => route('payments.index'),
        ]);
        if (! $init['ok']) {
            return back()->withErrors(['provider' => 'Impossible d’initier le paiement. Vérifie le numéro et la config DExchange.']);
        }

        $transactionId = (string) $init['transaction_id'];

        Payment::create([
            'user_id' => $user->id,
            'type' => 'contribution',
            'provider' => $provider,
            'dexchange_transaction_id' => $transactionId,
            'amount' => $amount,
            'phone' => $phone,
            'status' => 'pending',
            'raw_response' => $init['response'],
        ]);

        $contribution->payment_method = $provider;
        $contribution->transaction_id = $transactionId;
        $contribution->status = 'pending';
        $contribution->save();

        // Optionnel: lancer une vérification asynchrone de fin de cycle.
        CheckCycleCompletionJob::dispatch($cycle->id);

        $paymentUrl = (string) ($init['payment_url'] ?? '');
        if ($paymentUrl !== '' && (str_starts_with($paymentUrl, 'http://') || str_starts_with($paymentUrl, 'https://'))) {
            return redirect()->away($paymentUrl);
        }

        return redirect()->route('tontines.show', $tontine)->with('status', 'Paiement initié. Confirmez sur votre téléphone (ou consulte Paiements pour le lien).');
    }
}

