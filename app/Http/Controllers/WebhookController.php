<?php

namespace App\Http\Controllers;

use App\Jobs\CheckCycleCompletionJob;
use App\Models\Contribution;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class WebhookController extends Controller
{
    public function dexchange(Request $request): Response
    {
        $secret = (string) config('services.dexchange.webhook_secret');
        $provided = (string) ($request->header('X-Webhook-Token') ?? $request->query('token') ?? '');

        if ($secret !== '' && ! hash_equals($secret, $provided)) {
            return response('Unauthorized', 401);
        }

        $payload = $request->all();

        $transactionId = $payload['transaction_id']
            ?? data_get($payload, 'data.transaction_id')
            ?? $payload['transactionId']
            ?? data_get($payload, 'data.transactionId')
            ?? $payload['id']
            ?? data_get($payload, 'data.id');

        if (! $transactionId) {
            return response('Missing transaction_id', 422);
        }

        $status = strtoupper((string) (
            $payload['STATUS']
            ?? data_get($payload, 'data.STATUS')
            ?? $payload['status']
            ?? data_get($payload, 'data.status')
            ?? ''
        ));

        $payment = Payment::where('dexchange_transaction_id', $transactionId)->first();
        if (! $payment) {
            // On accepte quand même le webhook pour éviter les retries en boucle.
            return response('Payment not found', 200);
        }

        // Enrichit la trace.
        $payment->raw_response = $payload;

        if (in_array($status, ['SUCCESS', 'SUCCEEDED', 'OK'], true)) {
            $payment->status = 'success';
        } elseif (in_array($status, ['FAILED', 'CANCELED', 'CANCELLED', 'ERROR'], true)) {
            $payment->status = 'failed';
        } else {
            $payment->status = 'pending';
        }
        $payment->save();

        $contribution = Contribution::where('transaction_id', $transactionId)->first();
        if ($contribution) {
            if ($payment->status === 'success') {
                $contribution->status = 'success';
                $contribution->paid_at = Carbon::now();
            } elseif ($payment->status === 'failed') {
                $contribution->status = 'failed';
            } else {
                $contribution->status = 'pending';
            }
            $contribution->save();

            CheckCycleCompletionJob::dispatch($contribution->cycle_id);
        }

        return response('OK', 200);
    }
}

