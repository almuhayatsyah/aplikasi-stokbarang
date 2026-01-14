<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filter;

    public function __construct($filter)
    {
        $this->filter = $filter;
    }

    public function collection()
    {
        $query = Transaction::with('items.product');
        
        switch ($this->filter) {
            case 'daily':
                $query->whereDate('transaction_date', today());
                break;
            case 'weekly':
                $query->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'monthly':
                $query->whereMonth('transaction_date', now()->month)
                      ->whereYear('transaction_date', now()->year);
                break;
            case 'yearly':
                $query->whereYear('transaction_date', now()->year);
                break;
        }
        
        return $query->orderBy('transaction_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID Transaksi',
            'Tanggal',
            'Total Penjualan',
            'Modal HPP',
            'Laba Bersih',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->id,
            $transaction->transaction_date->format('d/m/Y H:i'),
            $transaction->total_amount,
            $transaction->total_cost,
            $transaction->profit,
        ];
    }
}
