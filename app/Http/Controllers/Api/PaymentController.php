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
            'address' => 'required|string',
            'phone_number' => 'required|string',
            'postal_code' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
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

            $transaction->update([
                'status' => 'waiting_verification',
                'address' => $request->address,
                'phone_number' => $request->phone_number,
                'postal_code' => $request->postal_code,
                'city' => $request->city,
                'province' => $request->province,
            ]);

            return response()->json([
                'message' => 'Bukti pembayaran berhasil diupload',
                'data' => $payment
            ], 201);
        }

        return response()->json(['message' => 'Upload gagal'], 400);
    }
}
