<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vendor extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'vendors';

    protected $primaryKey = 'v_id';

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'password',
        'address',
        'id_number',
        'business_name',
        'business_type',
        'gst_number',
        'business_category',
        'bank_account_no',
        'payment_method',
        'image',
        'is_verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_verified' => 'boolean',
    ];
}
