<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    use HasFactory;

    protected $table = 'stock_in';

    protected $fillable = [
        'reference_no',
        'product_id',
        'quantity',
        'cost_per_unit',
        'total_cost',
        'supplier',
        'created_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'cost_per_unit' => 'decimal:2',
            'total_cost' => 'decimal:2',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->reference_no) {
                $model->reference_no = 'IN-' . date('YmdHis') . '-' . mt_rand(1000, 9999);
            }
        });
    }
}
