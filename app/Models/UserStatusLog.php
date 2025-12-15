<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserStatusLog extends Model
{
    protected $fillable = ['user_id', 'status'];
}
