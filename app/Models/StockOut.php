<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    use HasFactory;

    protected $table = 'stock_out';

    protected $fillable = [
        'reference_no',
        'product_id',
        'quantity',
        'type',
        'created_by',
        'notes',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeLabel()
    {
        return [
            'penjualan' => 'Penjualan',
            'retur' => 'Retur',
            'rusak' => 'Rusak',
            'lainnya' => 'Lainnya',
        ][$this->type] ?? $this->type;
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->reference_no) {
                $model->reference_no = 'OUT-' . date('YmdHis') . '-' . mt_rand(1000, 9999);
            }
        });
    }
}
