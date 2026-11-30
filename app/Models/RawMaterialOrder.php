<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RawMaterialOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_no',
        'order_date',
        'supplier_id',
        'raw_material_id',
        'material_name',
        'quantity',
        'unit',
        'estimated_cost',
        'status',
        'received_at',
        'user_id',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'date',
        'quantity' => 'decimal:2',
        'estimated_cost' => 'decimal:2',
        'received_at' => 'datetime',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function rawMaterial()
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
