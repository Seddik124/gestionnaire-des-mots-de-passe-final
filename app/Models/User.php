<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'login', 'password', 'first_name', 'last_name', 'email', 'two_factor_secret',
        'is_2fa_enabled', 'role', 'profile_picture', 'is_active',
    ];

    protected $hidden = [
        'password',
        'two_factor_code',
        'remember_token',
    ];

    protected $casts = [
        'is_2fa_enabled' => 'boolean',
    ];

    // Applications de l'utilisateur
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    // Partages envoyés par l'utilisateur
    public function passwordSharesSent()
    {
        return $this->hasMany(PasswordShare::class, 'shared_by_user_id');
    }

    // Partages reçus par l'utilisateur
    public function passwordSharesReceived()
    {
        return $this->hasMany(PasswordShare::class, 'shared_with_user_id');
    }

    // Logs d'activité de l'utilisateur
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
