<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentGateway
{
    public function initializePayment(int $amountFcfa, string $method, string $reference, string $callbackUrl, array $metadata = []): object
    {
        // Implémentation MTN MoMo Collection (inspirée de l'API officielle). Gestion simple request-to-pay.
        if ($method === 'mtn') {
            $cfg = config('services.mobile_money.mtn');

            // 1) Obtenir le token d'accès (OAuth) pour Collection
            $basicAuth = base64_encode($cfg['api_user'] . ':' . $cfg['api_key']);
            $tokenResp = Http::withHeaders([
                'Ocp-Apim-Subscription-Key' => $cfg['collection_primary_key'],
                'Authorization' => 'Basic ' . $basicAuth,
            ])->post(rtrim($cfg['base_url'], '/') . '/collection/token/');

            if (!$tokenResp->ok()) {
                return (object) ['success' => false, 'message' => 'MTN token error'];
            }
            $accessToken = $tokenResp->json('access_token');

            // 2) Créer une demande de paiement (requestToPay)
            $payerMsisdn = $metadata['payer_msisdn'] ?? '';
            $uuid = (string) Str::uuid();
            $rtpResp = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'X-Reference-Id' => $uuid,
                'X-Target-Environment' => $cfg['target_environment'],
                'Ocp-Apim-Subscription-Key' => $cfg['collection_primary_key'],
                'Content-Type' => 'application/json',
            ])->post(rtrim($cfg['base_url'], '/') . '/collection/v1_0/requesttopay', [
                'amount' => (string) $amountFcfa,
                'currency' => 'XAF',
                'externalId' => (string) $reference,
                'payer' => [
                    'partyIdType' => 'MSISDN',
                    'partyId' => $payerMsisdn,
                ],
                'payerMessage' => 'WiFi Forfait #' . $reference,
                'payeeNote' => 'wifi_portail',
            ]);

            if ($rtpResp->status() !== 202) {
                return (object) ['success' => false, 'message' => 'MTN requestToPay error'];
            }

            // Rediriger l'utilisateur vers une page d'attente qui poll l'état (ou revenir direct)
            // Ici on reste simple: on renvoie vers le callback simulé (le contrôleur fera une vérification active)
            return (object) [
                'success' => true,
                'redirectUrl' => url('/payment/callback?reference=' . urlencode($reference) . '&mtn_ref=' . urlencode($uuid)),
            ];
        }

        return (object) [
            'success' => true,
            'redirectUrl' => url('/captive?ref=' . urlencode($reference)),
        ];
    }

    public function verifyCallback(array $payload): object
    {
        // MTN: si mtn_ref présent, on interroge le statut requestToPay
        if (!empty($payload['mtn_ref'])) {
            $cfg = config('services.mobile_money.mtn');
            $basicAuth = base64_encode($cfg['api_user'] . ':' . $cfg['api_key']);
            $tokenResp = Http::withHeaders([
                'Ocp-Apim-Subscription-Key' => $cfg['collection_primary_key'],
                'Authorization' => 'Basic ' . $basicAuth,
            ])->post(rtrim($cfg['base_url'], '/') . '/collection/token/');
            if (!$tokenResp->ok()) {
                return (object) ['status' => 'failed', 'reference' => (string) ($payload['reference'] ?? '0'), 'transactionId' => ''];
            }
            $accessToken = $tokenResp->json('access_token');

            $statusResp = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'X-Target-Environment' => $cfg['target_environment'],
                'Ocp-Apim-Subscription-Key' => $cfg['collection_primary_key'],
            ])->get(rtrim($cfg['base_url'], '/') . '/collection/v1_0/requesttopay/' . urlencode((string) $payload['mtn_ref']));

            $reference = (string) ($payload['reference'] ?? '0');
            if ($statusResp->ok()) {
                $status = strtolower((string) $statusResp->json('status'));
                if ($status === 'successfull' || $status === 'successful') {
                    return (object) [
                        'status' => 'success',
                        'transactionId' => (string) ($statusResp->json('financialTransactionId') ?? $payload['mtn_ref']),
                        'reference' => $reference,
                        'metadata' => $payload['metadata'] ?? [],
                    ];
                }
                if ($status === 'failed' || $status === 'rejected' || $status === 'timeout') {
                    return (object) [
                        'status' => 'failed',
                        'transactionId' => (string) ($statusResp->json('financialTransactionId') ?? ''),
                        'reference' => $reference,
                        'metadata' => $payload['metadata'] ?? [],
                    ];
                }
            }

            return (object) [
                'status' => 'failed',
                'transactionId' => '',
                'reference' => $reference,
                'metadata' => $payload['metadata'] ?? [],
            ];
        }

        // Fallback stub
        $reference = (string) ($payload['reference'] ?? ($payload['ref'] ?? '0'));
        $ok = (string) ($payload['ok'] ?? '1');
        return (object) [
            'status' => $ok === '1' ? 'success' : 'failed',
            'transactionId' => (string) ($payload['tx'] ?? 'stub-tx-' . $reference),
            'reference' => $reference,
            'metadata' => $payload['metadata'] ?? [],
        ];
    }
}


