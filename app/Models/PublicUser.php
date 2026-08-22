<?php

namespace App\Models;

use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PublicUser extends Authenticatable implements CanResetPasswordContract
{
    use HasFactory, Notifiable, CanResetPassword;

    protected $table = 'public_users';

    protected $fillable = [
        'name', 'email', 'mobile_number', 'password', 'user_district',
        'user_city', 'user_school', 'user_category', 'status', 'google_id',
    ];

    protected $hidden = [
        'password', 'remember_token', 'otp_code',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'status' => 'integer',
        'is_deleted' => 'integer',
    ];
}
