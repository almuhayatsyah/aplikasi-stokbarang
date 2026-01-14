<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'stock',
        'purchase_price',
        'selling_price',
    ];

    // Relationships
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    // Helper Methods
    public function reduceStock($quantity)
    {
        if ($this->stock < $quantity) {
            throw new \Exception("Stok tidak mencukupi! Stok tersedia: {$this->stock}, diminta: {$quantity}");
        }
        
        $this->stock -= $quantity;
        $this->save();
    }

    public function addStock($quantity)
    {
        $this->stock += $quantity;
        $this->save();
    }

    // Accessor untuk nilai total stok
    public function getTotalValueAttribute()
    {
        return $this->stock * $this->purchase_price;
    }
}
