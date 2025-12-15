<?php

namespace App\Models;
use App\Models\category;
use App\Models\Vendor;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    public $fillable = [
        "v_id",
        "c_id",
        "p_name",
        "p_price",
        "old_price",
        "p_stock",
        "p_description",
        "p_image",
    ];

    function category()
    {
        return $this->belongsTo(category::class, 'c_id');
    }
    protected $primaryKey = 'p_id';

    public  function vendor(){
        return $this->belongsTo(Vendor::class);
    }
}
