<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DexchangeService
{
    protected function http(): PendingRequest
    {
        $token = config('services.dexchange.token');

        return Http::timeout(20)
            ->acceptJson()
            ->asJson()
            ->withHeaders(array_filter([
                'Authorization' => $token ? "Bearer {$token}" : null,
            ]));
    }

    /**
     * Initie un paiement chez DExchange.
     *
     * @return array{ok:bool, transaction_id:?string, response:array}
     */
    public function initiatePayment(int $amount, string $phone, string $provider, string $reference): array
    {
        $baseUrl = rtrim((string) config('services.dexchange.base_url'), '/');
        $callbackUrl = route('webhooks.dexchange');

        // NOTE: Le schéma exact DExchange peut varier. On centralise l'appel ici
        // pour faciliter l'adaptation sans toucher aux contrôleurs.
        $payload = [
            'amount' => $amount,
            'phone' => $phone,
            'provider' => $provider,
            'reference' => $reference,
            'callback_url' => $callbackUrl,
        ];

        try {
            $response = $this->http()
                ->post("{$baseUrl}/payments", $payload)
                ->throw()
                ->json() ?? [];
        } catch (\Throwable $e) {
            Log::error('DExchange initiatePayment failed', [
                'message' => $e->getMessage(),
                'payload' => $payload,
            ]);

            return [
                'ok' => false,
                'transaction_id' => null,
                'response' => [
                    'error' => $e->getMessage(),
                ],
            ];
        }

        $transactionId = $response['transaction_id']
            ?? $response['transactionId']
            ?? $response['id']
            ?? null;

        return [
            'ok' => (bool) $transactionId,
            'transaction_id' => $transactionId,
            'response' => $response,
        ];
    }
}

