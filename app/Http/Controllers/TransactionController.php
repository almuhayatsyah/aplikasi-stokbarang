<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function create()
    {
        return view('transactions.create');
    }

    public function searchProducts(Request $request)
    {
        $query = $request->get('q', '');
        
        $products = \App\Models\Product::where('name', 'LIKE', "%{$query}%")
                    ->where('stock', '>', 0)
                    ->select('id', 'name', 'stock', 'selling_price', 'purchase_price')
                    ->limit(10)
                    ->get();

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        \DB::beginTransaction();
        try {
            $totalAmount = 0;
            $totalCost = 0;

            // Create transaction
            $transaction = \App\Models\Transaction::create([
                'transaction_date' => now(),
                'total_amount' => 0, // Will update later
                'total_cost' => 0,
                'profit' => 0,
            ]);

            foreach ($validated['items'] as $item) {
                $product = \App\Models\Product::findOrFail($item['product_id']);
                
                // Check stock
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi!");
                }

                $subtotal = $product->selling_price * $item['quantity'];
                $itemCost = $product->purchase_price * $item['quantity'];

                // Create transaction item
                \App\Models\TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->selling_price,
                    'cost' => $product->purchase_price,
                    'subtotal' => $subtotal,
                ]);

                // Reduce stock
                $product->reduceStock($item['quantity']);

                // Record stock movement
                \App\Models\StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'notes' => 'Transaksi #' . $transaction->id,
                ]);

                $totalAmount += $subtotal;
                $totalCost += $itemCost;
            }

            // Update transaction totals
            $transaction->update([
                'total_amount' => $totalAmount,
                'total_cost' => $totalCost,
                'profit' => $totalAmount - $totalCost,
            ]);

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan!',
                'transaction_id' => $transaction->id,
                'total' => $totalAmount,
                'profit' => $totalAmount - $totalCost,
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
