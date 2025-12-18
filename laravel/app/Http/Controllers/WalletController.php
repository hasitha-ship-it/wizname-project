<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\WalletTransaction;

class WalletController extends Controller
{
    /**
     * Initiate wallet top-up
     */
    public function topUp(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10|max:10000',
        ]);

        $user = auth()->user();
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['current_balance' => 0.00]
        );

        // Create PENDING transaction
        $transaction = WalletTransaction::create([
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'transaction_type' => 'TOPUP',
            'status' => 'PENDING',
            'description' => 'Wallet top-up of $' . number_format($validated['amount'], 2),
        ]);

        // Simulate payment gateway redirect
        // In real implementation, redirect to Stripe/PayPal/etc
        return redirect()->route('wallet.payment', ['transaction' => $transaction->id]);
    }

    /**
     * Handle payment (simulated gateway page)
     */
    public function payment($transactionId)
    {
        $transaction = WalletTransaction::findOrFail($transactionId);

        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.wallet-payment', compact('transaction'));
    }

    /**
     * Process payment callback (simulate success)
     */
    public function paymentCallback(Request $request, $transactionId)
    {
        $transaction = WalletTransaction::findOrFail($transactionId);

        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        if ($transaction->status !== 'PENDING') {
            return redirect()->route('user.billing')->with('error', 'Transaction already processed');
        }

        // Mark transaction as COMPLETED
        $transaction->markCompleted();

        // Credit the wallet
        $wallet = Wallet::where('user_id', $transaction->user_id)->first();
        $wallet->credit($transaction->amount);

        return redirect()->route('user.billing')->with('success', 'Wallet topped up successfully! Added $' . number_format($transaction->amount, 2));
    }

    /**
     * Get wallet balance
     */
    public function getBalance()
    {
        $wallet = Wallet::where('user_id', auth()->id())->first();
        return response()->json([
            'balance' => $wallet ? $wallet->current_balance : 0.00
        ]);
    }
}
