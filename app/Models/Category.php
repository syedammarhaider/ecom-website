<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    public $fillable = [
        'c_name', 
        'c_commission',
        'p_c_id'
    ];

    protected $primaryKey = 'c_id';

  public function parentCategory()
{
    return $this->belongsTo(Category::class, 'p_c_id');
}

public function subCategory()
{
    return $this->hasMany(Category::class, 'p_c_id');
}

public function products()
{
    return $this->hasMany(Product::class, 'c_id');
}
}
