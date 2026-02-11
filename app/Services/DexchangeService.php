<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DexchangeService
{
    protected function buildUrl(string $baseUrl, string $pathOrUrl): string
    {
        $pathOrUrl = trim($pathOrUrl);

        // Si on fournit une URL complète, on la respecte.
        if (str_starts_with($pathOrUrl, 'http://') || str_starts_with($pathOrUrl, 'https://')) {
            return rtrim($pathOrUrl, '/');
        }

        return rtrim($baseUrl, '/').'/'.ltrim($pathOrUrl, '/');
    }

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
        $webhookSecret = (string) config('services.dexchange.webhook_secret');
        $callbackUrl = route('webhooks.dexchange', $webhookSecret !== '' ? ['token' => $webhookSecret] : []);
        $initPath = (string) config('services.dexchange.init_path', '/api/v1/transaction/init');
        $initUrl = (string) (config('services.dexchange.init_url') ?? '');
        $url = $initUrl !== '' ? rtrim($initUrl, '/') : $this->buildUrl($baseUrl, $initPath);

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
                ->post($url, $payload)
                ->throw()
                ->json() ?? [];
        } catch (\Throwable $e) {
            Log::error('DExchange initiatePayment failed', [
                'message' => $e->getMessage(),
                'url' => $url,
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

