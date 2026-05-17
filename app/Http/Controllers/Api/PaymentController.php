<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'payment_method' => 'required|string',
            'proof_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $transaction = Transaction::where('user_id', $request->user()->id)
            ->findOrFail($request->transaction_id);

        if ($request->hasFile('proof_image')) {
            $path = $request->file('proof_image')->store('payments', 'public');
            
            $payment = Payment::create([
                'transaction_id' => $transaction->id,
                'payment_method' => $request->payment_method,
                'proof_image' => $path,
                'status' => 'pending',
            ]);

            $transaction->update(['status' => 'waiting_verification']);

            return response()->json([
                'message' => 'Bukti pembayaran berhasil diupload',
                'data' => $payment
            ], 201);
        }

        return response()->json(['message' => 'Upload gagal'], 400);
    }
}
