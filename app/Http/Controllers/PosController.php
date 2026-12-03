<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        $products = Product::with('category')->where('is_active', true)->orderBy('name')->get();
        return view('pos.index', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
            'paid' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,qris,transfer,debit',
            'customer_name' => 'nullable|string|max:100',
        ]);

        try {
            $transaction = DB::transaction(function () use ($request) {
                $subtotal = 0;
                $totalCost = 0;
                $itemsData = [];

                foreach ($request->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                    $qty = (int) $item['qty'];

                    if ($product->stock < $qty) {
                        throw new \Exception("Stok {$product->name} tidak cukup (sisa {$product->stock}).");
                    }

                    $lineSubtotal = $product->price * $qty;
                    $subtotal += $lineSubtotal;
                    $totalCost += $product->cost * $qty;

                    $itemsData[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'cost' => $product->cost,
                        'qty' => $qty,
                        'subtotal' => $lineSubtotal,
                    ];

                    $product->decrement('stock', $qty);
                }

                $discount = (float) ($request->discount ?? 0);
                $total = max(0, $subtotal - $discount);
                $paid = (float) $request->paid;

                if ($paid < $total) {
                    throw new \Exception('Jumlah bayar kurang dari total.');
                }

                $transaction = Transaction::create([
                    'code' => Transaction::generateCode(),
                    'user_id' => auth()->id(),
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => 0,
                    'total' => $total,
                    'total_cost' => $totalCost,
                    'profit' => $total - $totalCost,
                    'paid' => $paid,
                    'change' => $paid - $total,
                    'payment_method' => $request->payment_method,
                    'customer_name' => $request->customer_name,
                    'status' => 'completed',
                ]);

                foreach ($itemsData as $data) {
                    $transaction->items()->create($data);
                }

                return $transaction;
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'transaction_id' => $transaction->id,
                'code' => $transaction->code,
                'change' => $transaction->change,
                'receipt_url' => route('transactions.receipt', $transaction->id),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
