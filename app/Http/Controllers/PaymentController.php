<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Payment;
use App\Services\Payments\PaymentGateway;
use App\Services\Router\MikrotikClient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function start(Request $request, PaymentGateway $gateway)
    {
        $data = $request->all();
        $validator = Validator::make($data, [
            'package_id' => 'required|integer|exists:packages,id',
            'mac_address' => 'required|string',
            'payment_method' => 'required|string',
            'payer_msisdn' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $package = Package::findOrFail($data['package_id']);

        $payment = Payment::create([
            'package_id' => $package->id,
            'amount' => $package->price_fcfa,
            'currency' => 'XAF',
            'payment_method' => $data['payment_method'],
            'payment_status' => 'pending',
        ]);

        $callbackUrl = route('payment.callback');
        $init = $gateway->initializePayment(
            amountFcfa: (int) $package->price_fcfa,
            method: $data['payment_method'],
            reference: (string) $payment->id,
            callbackUrl: $callbackUrl,
            metadata: [
                'mac_address' => $data['mac_address'],
                'package_id' => $package->id,
                'payer_msisdn' => $data['payer_msisdn'] ?? null,
            ]
        );

        if (!$init->success) {
            return back()->with('error', 'Impossible de démarrer le paiement.');
        }

        return redirect()->away($init->redirectUrl);
    }

    public function callback(Request $request, PaymentGateway $gateway, MikrotikClient $mikrotik)
    {
        try {
            $verification = $gateway->verifyCallback($request->all());
        } catch (\Throwable $e) {
            Log::error('Payment callback error', ['error' => $e->getMessage()]);
            return response('Invalid callback', 400);
        }

        $payment = Payment::findOrFail((int) $verification->reference);

        if ($verification->status === 'success') {
            $payment->payment_status = 'success';
            $payment->payment_time = Carbon::now();
            $payment->expiry_time = Carbon::now()->addHours(optional($payment->package)->duration_hours ?? 1);
            $payment->transaction_id = $verification->transactionId;
            $payment->save();

            $mac = $verification->metadata['mac_address'] ?? null;
            if ($mac) {
                $durationHours = optional($payment->package)->duration_hours ?? 1;
                $authorized = $mikrotik->authorizeMac(
                    macAddress: $mac,
                    durationHours: $durationHours,
                    comment: 'wifi_portail payment #' . $payment->id
                );
                if (!$authorized) {
                    Log::warning('Mikrotik authorization failed', ['mac' => $mac]);
                }
            }

            return view('captive.payment_success', ['payment' => $payment]);
        }

        $payment->payment_status = 'failed';
        $payment->save();
        return view('captive.payment_failed', ['payment' => $payment]);
    }
}


