<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::orderBy('name')->get();
        return view('stock.in', compact('products'));
    }

    public function stockIn(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'purchase_price' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        $product = \App\Models\Product::findOrFail($validated['product_id']);
        
        // Update stock
        $product->addStock($validated['quantity']);
        
        // Update purchase price if provided
        if (isset($validated['purchase_price'])) {
            $product->purchase_price = $validated['purchase_price'];
            $product->save();
        }
        
        // Record stock movement
        \App\Models\StockMovement::create([
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => $validated['quantity'],
            'notes' => $validated['notes'] ?? 'Restock barang'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Stok berhasil ditambahkan!',
            'new_stock' => $product->stock
        ]);
    }
}
