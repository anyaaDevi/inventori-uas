<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category_id',
        'supplier_id',
        'price',
        'image',
        'description'
    ];

    /* ================= RELATION ================= */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /* ================= ACCESSOR ================= */
    // stok otomatis (IN - OUT)
    public function getStockAttribute()
    {
        $in  = $this->stockMovements()
                    ->where('type', 'IN')
                    ->sum('quantity');

        $out = $this->stockMovements()
                    ->where('type', 'OUT')
                    ->sum('quantity');

        return $in - $out;
    }
}
