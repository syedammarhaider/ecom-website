<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Product;
use App\Models\Order;
use App\Models\Vendor;
class OrderItem extends Model
{
    protected $primaryKey = 'order_item_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;
    
    protected $fillable = [
        'order_id',
        'image',
        'name',
        'price',
        'qty',
        'total',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'total' => 'decimal:2',
        'qty' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function product(){
         return $this->belongsTo(Product::class, 'name', 'p_name');
    }
    public function vendor(){
        return $this->belongsTo(Vendor::class);
    }
}
