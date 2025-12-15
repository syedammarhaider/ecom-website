<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Billing extends Model
{
    protected $table = 'billing';
    protected $primaryKey = 'bill_id';
    protected $fillable = [
        'user_id',
        'country',
        'full_name',
        'email',
        'pincode',
        'landmark',
        'city',
        'state',
        'address'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
