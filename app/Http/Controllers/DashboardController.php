<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Aset (Nilai Stok)
        $totalAssets = \App\Models\Product::selectRaw('SUM(stock * purchase_price) as total')->value('total') ?? 0;
        
        // Keuntungan Hari Ini
        $todayProfit = \App\Models\Transaction::whereDate('transaction_date', today())->sum('profit');
        
        // Total Transaksi Hari Ini
        $todayTransactions = \App\Models\Transaction::whereDate('transaction_date', today())->count();
        
        // Low Stock Products (stock <= 10)
        $lowStockCount = \App\Models\Product::where('stock', '<=', 10)->where('stock', '>', 0)->count();
        $outOfStockCount = \App\Models\Product::where('stock', '=', 0)->count();
        $lowStockProducts = \App\Models\Product::where('stock', '<=', 10)->orderBy('stock')->limit(5)->get();
        
        // Data untuk Chart - Omset 7 Hari Terakhir
        $last7Days = collect(range(6, 0))->map(function ($day) {
            $date = now()->subDays($day);
            $revenue = \App\Models\Transaction::whereDate('transaction_date', $date->toDateString())->sum('total_amount');
            
            return [
                'date' => $date->format('d M'),
                'revenue' => $revenue
            ];
        });
        
        return view('dashboard', compact('totalAssets', 'todayProfit', 'todayTransactions', 'lowStockCount', 'outOfStockCount', 'lowStockProducts', 'last7Days'));
    }
}
