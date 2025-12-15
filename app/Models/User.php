<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, CanResetPassword;

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The "type" of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'int';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_login',
        'pincode',
        'landmark',
        'city',
        'state',
        'address',
        'business_name',
    ];

    protected $casts = [
        'is_login' => 'boolean',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function billing(): HasOne
    {
        return $this->hasOne(Billing::class, 'user_id', 'id');
    }

    public function latestStatusLog(): HasOne
    {
        return $this->hasOne(UserStatusLog::class, 'user_id', 'user_id')->latestOfMany();
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        try {
            $this->notify(new \App\Notifications\PasswordResetNotification($token));
        } catch (\Exception $e) {
            // Log error but don't expose to user
            \Log::error('Password reset notification failed: ' . $e->getMessage(), [
                'user_id' => $this->id,
                'email' => $this->email
            ]);
        }
    }
}
