<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_date',
        'total_amount',
        'total_cost',
        'profit',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
    ];

    // Relationship
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    // Query Scopes untuk Filter Laporan
    public function scopeDaily($query, $date = null)
    {
        $date = $date ?? now();
        return $query->whereDate('transaction_date', $date);
    }

    public function scopeWeekly($query, $startDate = null)
    {
        $startDate = $startDate ?? now()->startOfWeek();
        $endDate = now()->endOfWeek();
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    public function scopeMonthly($query, $month = null, $year = null)
    {
        $month = $month ?? now()->month;
        $year = $year ?? now()->year;
        return $query->whereMonth('transaction_date', $month)
                     ->whereYear('transaction_date', $year);
    }

    public function scopeYearly($query, $year = null)
    {
        $year = $year ?? now()->year;
        return $query->whereYear('transaction_date', $year);
    }
}
