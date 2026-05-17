<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::where('user_id', $request->user()->id)
            ->with(['details.product', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json(['data' => $transactions]);
    }

    public function show(Request $request, $id)
    {
        $transaction = Transaction::where('user_id', $request->user()->id)
            ->with(['details.product', 'payment'])
            ->findOrFail($id);
            
        return response()->json(['data' => $transaction]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $total_price = 0;
            $transaction = Transaction::create([
                'user_id' => $request->user()->id,
                'total_price' => 0,
                'status' => 'pending',
            ]);

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak cukup");
                }

                $subtotal = $product->price * $item['quantity'];
                $total_price += $subtotal;

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            $transaction->update(['total_price' => $total_price]);

            DB::commit();

            return response()->json([
                'message' => 'Checkout berhasil',
                'data' => $transaction->load('details.product')
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Checkout gagal: ' . $e->getMessage()], 400);
        }
    }
}
