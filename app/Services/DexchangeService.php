<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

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
        $token = config('services.dexchange.api_key') ?: config('services.dexchange.token');
        $timeout = (int) (config('services.dexchange.timeout') ?? 60);

        return Http::connectTimeout(10)
            ->timeout($timeout)
            ->acceptJson()
            ->asJson()
            ->withHeaders(array_filter([
                'Authorization' => $token ? "Bearer {$token}" : null,
            ]));
    }

    /**
     * On évite de "retry" sur timeout/connexion pour ne pas ré-initier
     * plusieurs fois une transaction non idempotente côté provider.
     * En revanche, on peut retenter sur erreurs 5xx.
     */
    protected function postWithServerRetry(string $url, array $payload): Response
    {
        $attempts = 0;

        while (true) {
            $attempts++;

            try {
                $response = $this->http()->post($url, $payload);
            } catch (ConnectionException $e) {
                throw $e;
            }

            if (! $response->serverError() || $attempts >= 2) {
                return $response;
            }

            usleep(500_000); // 500ms
        }
    }

    /**
     * Initie un paiement chez DExchange.
     *
     * @param  array{description?:string, customer_name?:string, customer_email?:string, success_url?:string, failure_url?:string}  $meta
     * @return array{ok:bool, transaction_id:?string, payment_url:?string, response:array}
     */
    public function initiatePayment(int $amount, string $phone, string $provider, string $reference, array $meta = []): array
    {
        $webhookSecret = (string) config('services.dexchange.webhook_secret');
        $callbackUrl = route('webhooks.dexchange', $webhookSecret !== '' ? ['token' => $webhookSecret] : []);

        $url = (string) (config('services.dexchange.api_url') ?? '');
        if ($url === '') {
            $baseUrl = rtrim((string) config('services.dexchange.base_url'), '/');
            $initPath = (string) config('services.dexchange.init_path', '/api/v1/transaction/init');
            $initUrl = (string) (config('services.dexchange.init_url') ?? '');
            $url = $initUrl !== '' ? rtrim($initUrl, '/') : $this->buildUrl($baseUrl, $initPath);
        }

        $number = $this->formatSenegalPhone($phone);
        if (! $number) {
            return [
                'ok' => false,
                'transaction_id' => null,
                'payment_url' => null,
                'response' => [
                    'error' => 'Numéro invalide. Format attendu: 77/76/78/70 + 7 chiffres (9 chiffres au total).',
                ],
            ];
        }

        $serviceCode = (string) (config("services.dexchange.service_codes.{$provider}") ?? '');
        if ($serviceCode === '') {
            $serviceCode = $provider === 'wave' ? 'WAVE_SN_CASHOUT' : 'OM_SN_CASHOUT';
        }

        // Payload aligné avec la spec DExchange utilisée dans tes autres logiciels.
        $payload = [
            'externalTransactionId' => $reference,
            'serviceCode' => $serviceCode,
            'number' => $number,
            'amount' => (float) $amount,
            'currency' => 'XOF',
            'description' => $meta['description'] ?? "Paiement {$reference}",
            'customer_name' => $meta['customer_name'] ?? 'Client',
            'customer_email' => $meta['customer_email'] ?? 'client@example.com',
            'callBackURL' => $callbackUrl,
            'successUrl' => $meta['success_url'] ?? config('app.url'),
            'failureUrl' => $meta['failure_url'] ?? config('app.url'),
        ];

        try {
            $resp = $this->postWithServerRetry($url, $payload)->throw();
            $response = $resp->json() ?? [];
        } catch (\Throwable $e) {
            Log::error('DExchange initiatePayment failed', [
                'message' => $e->getMessage(),
                'url' => $url,
                'payload' => $payload,
            ]);

            return [
                'ok' => false,
                'transaction_id' => null,
                'payment_url' => null,
                'response' => [
                    'error' => $e->getMessage(),
                ],
            ];
        }

        $transactionId = data_get($response, 'transaction.transactionId')
            ?? data_get($response, 'transaction.id')
            ?? data_get($response, 'transactionId')
            ?? data_get($response, 'transaction_id')
            ?? data_get($response, 'id');

        $paymentUrl = data_get($response, 'transaction.cashout_url')
            ?? data_get($response, 'transaction.deepLink')
            ?? data_get($response, 'cashout_url')
            ?? data_get($response, 'deepLink');

        $success = (bool) (data_get($response, 'transaction.success') ?? false);

        return [
            'ok' => $success && (bool) $transactionId,
            'transaction_id' => $transactionId,
            'payment_url' => $paymentUrl,
            'response' => $response,
        ];
    }

    /**
     * Retourne les 9 chiffres (sans +221). Exemple: 772607977.
     */
    protected function formatSenegalPhone(string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', $phone) ?? '';
        $last9 = substr($digits, -9);

        if (strlen($last9) === 9 && preg_match('/^(77|76|78|70)/', $last9)) {
            return $last9;
        }

        return null;
    }
}

