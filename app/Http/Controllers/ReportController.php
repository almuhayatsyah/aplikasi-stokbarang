<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'monthly');
        
        $query = \App\Models\Transaction::with('items.product');
        
        switch ($filter) {
            case 'daily':
                $query->whereDate('transaction_date', today());
                $periodLabel = 'Hari Ini';
                break;
            case 'weekly':
                $query->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
                $periodLabel = 'Minggu Ini';
                break;
            case 'monthly':
                $query->whereMonth('transaction_date', now()->month)
                      ->whereYear('transaction_date', now()->year);
                $periodLabel = now()->format('F Y');
                break;
            case 'yearly':
                $query->whereYear('transaction_date', now()->year);
                $periodLabel = now()->year;
                break;
        }
        
        $grossRevenue = $query->sum('total_amount');
        $totalCost = $query->sum('total_cost');
        $netProfit = $query->sum('profit');
        
        $transactions = $query->orderBy('transaction_date', 'desc')->paginate(10);
        
        return view('reports.index', compact('filter', 'periodLabel', 'grossRevenue', 'totalCost', 'netProfit', 'transactions'));
    }

    public function exportPdf(Request $request)
    {
        $filter = $request->get('filter', 'monthly');
        $data = $this->getReportData($filter);
        
        $pdf = \PDF::loadView('reports.pdf', $data);
        return $pdf->download('laporan-keuangan-' . now()->format('Y-m-d') . '.pdf');
    }

    public function destroy($id)
    {
        try {
            $transaction = Transaction::findOrFail($id);
            
            // Delete transaction items first (cascade)
            $transaction->items()->delete();
            
            // Delete transaction
            $transaction->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $filter = $request->get('filter', 'monthly');
        return \Excel::download(new \App\Exports\ReportExport($filter), 'laporan-keuangan-' . date('Y-m-d') . '.xlsx');
    }

    private function getReportData($filter)
    {
        $query = \App\Models\Transaction::with('items.product');
        
        switch ($filter) {
            case 'daily':
                $query->whereDate('transaction_date', today());
                $periodLabel = 'Hari Ini';
                break;
            case 'weekly':
                $query->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
                $periodLabel = 'Minggu Ini';
                break;
            case 'monthly':
                $query->whereMonth('transaction_date', now()->month)
                      ->whereYear('transaction_date', now()->year);
                $periodLabel = now()->format('F Y');
                break;
            case 'yearly':
                $query->whereYear('transaction_date', now()->year);
                $periodLabel = now()->year;
                break;
        }
        
        $grossRevenue = $query->sum('total_amount');
        $totalCost = $query->sum('total_cost');
        $netProfit = $query->sum('profit');
        $transactions = $query->orderBy('transaction_date', 'desc')->get();
        
        return compact('filter', 'periodLabel', 'grossRevenue', 'totalCost', 'netProfit', 'transactions');
    }
}
