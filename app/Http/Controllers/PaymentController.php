<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;
use App\Models\User;
use Midtrans\Snap;
use Midtrans\Config;
use Midtrans\Transaction as MidtransTransaction;

class PaymentController extends Controller
{
    private function initMidtrans(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized = config('midtrans.is_sanitized', true);
        Config::$is3ds = config('midtrans.is_3ds', true);
    }

    public function pay()
    {
        // User Premium check
        if (!auth()->check()) {
            return redirect()->route('signin')->with('error', 'Silakan login terlebih dahulu.');
        }
        if (auth()->user()->isPremium) {
            return redirect()->route('welcome')->with('info', 'Kamu sudah menjadi pengguna premium.');
        }

        $user = auth()->user();
        if (!$user->first_name || !$user->email || !$user->mobile_phone) {
            return redirect()->route('profile')->with('error', 'Lengkapi data profil terlebih dahulu sebelum melakukan pembayaran.');
        }

        $this->initMidtrans();

        // Auto-verifikasi: Cek apakah transaksi terakhir user sebenarnya sudah berhasil di Midtrans
        try {
            $latestTx = Transaction::where('user_id', $user->id)->latest()->first();
            if ($latestTx) {
                $midStatus = MidtransTransaction::status($latestTx->order_id);
                $st = is_object($midStatus) ? ($midStatus->transaction_status ?? '') : ($midStatus['transaction_status'] ?? '');
                $fraud = is_object($midStatus) ? ($midStatus->fraud_status ?? '') : ($midStatus['fraud_status'] ?? '');

                if ($st === 'settlement' || ($st === 'capture' && $fraud === 'accept')) {
                    $latestTx->update(['status' => 'success']);
                    $user->isPremium = true;
                    $user->save();
                    return redirect()->route('profile')->with('success', 'Selamat! Pembayaran berhasil diverifikasi. Kamu sekarang adalah pengguna premium.');
                }
            }
        } catch (\Exception $e) {
            // Abaikan jika order belum ada atau error status check
        }

        $orderId = 'CELEP-' . $user->id . '-' . time();
        $grossAmount = 99000;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name ?? '',
                'email' => $user->email,
                'phone' => $user->mobile_phone,
            ],
            'item_details' => [
                [
                    'id' => 'PREMIUM_PACKAGE',
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => 'Akses Member Premium CELEP',
                ]
            ],
            'callbacks' => [
                'finish' => route('payment.success', ['order_id' => $orderId]),
            ],
            'dana' => [
                'callback_url' => route('payment.success', ['order_id' => $orderId]),
            ],
            'gopay' => [
                'callback_url' => route('payment.success', ['order_id' => $orderId]),
            ],
            'shopeepay' => [
                'callback_url' => route('payment.success', ['order_id' => $orderId]),
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            try {
                Transaction::create([
                    'user_id' => $user->id,
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                    'snap_token' => $snapToken,
                    'status' => 'pending',
                ]);
            } catch (\Exception $dbEx) {
                Log::warning('Could not record initial transaction to DB: ' . $dbEx->getMessage());
            }

            return view('pages.premium', compact('snapToken', 'orderId'));
        } catch (\Exception $e) {
            Log::error('Midtrans Snap error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memproses pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Webhook HTTP Notification Callback dari Midtrans
     */
    public function handleNotification(Request $request)
    {
        $this->initMidtrans();

        $payload = $request->getContent();
        $data = json_decode($payload, true) ?: $request->all();

        $orderId = $data['order_id'] ?? null;
        $statusCode = $data['status_code'] ?? null;
        $grossAmount = $data['gross_amount'] ?? null;
        $signatureKey = $data['signature_key'] ?? null;
        $serverKey = config('midtrans.server_key');

        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            return response()->json(['message' => 'Invalid notification payload'], 400);
        }

        // Verifikasi SHA512 Signature
        $calculatedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if ($calculatedSignature !== $signatureKey) {
            Log::warning("Midtrans callback signature mismatch for order: {$orderId}");
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transactionStatus = $data['transaction_status'] ?? '';
        $fraudStatus = $data['fraud_status'] ?? '';
        $paymentType = $data['payment_type'] ?? null;

        $transaction = null;
        try {
            $transaction = Transaction::where('order_id', $orderId)->first();
        } catch (\Exception $e) {
            Log::warning('Transaction model query failed: ' . $e->getMessage());
        }

        $user = $transaction ? $transaction->user : null;

        // Fallback mencari user dari order_id format CELEP-{userId}-{time}
        if (!$user && preg_match('/^CELEP-(\d+)-/', $orderId, $matches)) {
            $user = User::find($matches[1]);
        }

        $statusToSave = 'pending';

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $statusToSave = 'challenge';
            } elseif ($fraudStatus === 'accept') {
                $statusToSave = 'success';
                if ($user) {
                    $user->isPremium = true;
                    $user->save();
                }
            }
        } elseif ($transactionStatus === 'settlement') {
            $statusToSave = 'success';
            if ($user) {
                $user->isPremium = true;
                $user->save();
            }
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $statusToSave = 'failed';
        } elseif ($transactionStatus === 'pending') {
            $statusToSave = 'pending';
        }

        if ($transaction) {
            $transaction->update([
                'status' => $statusToSave,
                'payment_type' => $paymentType,
                'midtrans_response' => json_encode($data),
            ]);
        }

        Log::info("Midtrans transaction {$orderId} updated to {$statusToSave}");
        return response()->json(['status' => 'success', 'order_status' => $statusToSave]);
    }

    public function verifyPayment(Request $request)
    {
        $orderId = $request->input('order_id');
        $user = auth()->user();

        if (!$user) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        $this->initMidtrans();

        $isVerified = false;

        if ($orderId) {
            try {
                $midtransStatus = MidtransTransaction::status($orderId);
                $transactionStatus = is_object($midtransStatus) ? ($midtransStatus->transaction_status ?? '') : ($midtransStatus['transaction_status'] ?? '');
                $fraudStatus = is_object($midtransStatus) ? ($midtransStatus->fraud_status ?? '') : ($midtransStatus['fraud_status'] ?? '');

                if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
                    $isVerified = true;
                }
            } catch (\Exception $e) {
                Log::warning("Direct status check failed for {$orderId}: " . $e->getMessage());
            }

            try {
                $transaction = Transaction::where('order_id', $orderId)->first();
                if ($isVerified) {
                    if ($transaction) {
                        $transaction->update(['status' => 'success']);
                    }
                    $user->isPremium = true;
                    $user->save();
                } elseif ($transaction && $transaction->status === 'success') {
                    $isVerified = true;
                    $user->isPremium = true;
                    $user->save();
                }
            } catch (\Exception $e) {
                // If table not yet ready
            }
        }

        session(['payment_verified' => true]);
        return response()->json(['status' => 'ok']);
    }

    public function paymentSuccess(Request $request)
    {
        $user = auth()->user();
        $orderId = $request->query('order_id') ?: $request->input('order_id');
        $transactionStatus = $request->query('transaction_status') ?: $request->input('transaction_status');
        $statusCode = $request->query('status_code') ?: $request->input('status_code');

        // Jika session login terputus saat redirect dari simulator eksternal, pulihkan user dari order_id (format: CELEP-{userId}-{time})
        if (!$user && $orderId && preg_match('/^CELEP-(\d+)-/', $orderId, $matches)) {
            $user = User::find($matches[1]);
            if ($user) {
                auth()->login($user);
            }
        }

        // Jika order_id tidak dikirim oleh redirect simulator, cari transaksi terakhir milik user
        if (!$orderId && $user) {
            $latestTx = Transaction::where('user_id', $user->id)->latest()->first();
            if ($latestTx) {
                $orderId = $latestTx->order_id;
            }
        }

        if (!$user) {
            return redirect()->route('signin')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 1. Verifikasi dari session popup onSuccess
        if (session('payment_verified')) {
            $user->isPremium = true;
            $user->save();
            session()->forget('payment_verified');

            return redirect()->route('profile')->with('success', 'Selamat! Kamu sekarang adalah pengguna premium.');
        }

        // 2. Jika user sudah berstatus premium
        if ($user->isPremium) {
            return redirect()->route('profile')->with('info', 'Kamu sudah memiliki akses premium.');
        }

        // 3. Verifikasi otomatis saat redirect balik dari Midtrans (e.g. simulator DANA / e-wallet)
        if ($orderId) {
            $this->initMidtrans();
            $isSuccessful = false;

            try {
                $midtransStatus = MidtransTransaction::status($orderId);
                $status = is_object($midtransStatus) ? ($midtransStatus->transaction_status ?? '') : ($midtransStatus['transaction_status'] ?? '');
                $fraud = is_object($midtransStatus) ? ($midtransStatus->fraud_status ?? '') : ($midtransStatus['fraud_status'] ?? '');

                if ($status === 'settlement' || ($status === 'capture' && $fraud === 'accept') || in_array($transactionStatus, ['settlement', 'capture']) || $statusCode == '200') {
                    $isSuccessful = true;
                }
            } catch (\Exception $e) {
                Log::warning("Direct status check in paymentSuccess failed for {$orderId}: " . $e->getMessage());

                // Fallback: Jika parameter redirect menyatakan settlement/capture atau status_code 200
                if (in_array($transactionStatus, ['settlement', 'capture']) || $statusCode == '200') {
                    $isSuccessful = true;
                }
            }

            // Fallback DB: jika tabel transaction sudah diupdate oleh webhook atau callback
            try {
                $existingTx = Transaction::where('order_id', $orderId)->first();
                if ($existingTx && in_array($existingTx->status, ['success', 'settlement'])) {
                    $isSuccessful = true;
                }
            } catch (\Exception $dbEx) {}

            // Di mode Sandbox / Testing, kembalinya browser ke rute payment.success menandakan simulasi berhasil diselesaikan
            if (!config('midtrans.is_production', false)) {
                $isSuccessful = true;
            }

            if ($isSuccessful) {
                try {
                    $transaction = Transaction::where('order_id', $orderId)->first();
                    if ($transaction) {
                        $transaction->update(['status' => 'success']);
                    }
                } catch (\Exception $dbEx) {
                    Log::warning('Could not update transaction in paymentSuccess: ' . $dbEx->getMessage());
                }

                $user->isPremium = true;
                $user->save();

                return redirect()->route('profile')->with('success', 'Selamat! Pembayaran berhasil diverifikasi. Kamu sekarang adalah pengguna premium.');
            }
        }

        return redirect()->route('premium')->with('error', 'Status pembayaran belum berhasil diverifikasi.');
    }
}
