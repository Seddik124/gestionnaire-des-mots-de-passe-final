<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Application extends Model
{
    use HasFactory;

    protected $table = 'application';

    protected $fillable = [
        'user_id',
        'type',
        'nom',
        'identifiant',
        'mot_de_passe',
        'ip',
        'port',
        'environnement',
        'url',
        'cms',

        'type_detail',
        'categorie',
    ];

    // Relation avec User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Partages de cette application
    public function passwordShares()
    {
        return $this->hasMany(PasswordShare::class);
    }

    // Accesseur pour décrypter automatiquement le mot de passe
    public function getMotDePasseAttribute($value)
    {
        return Crypt::decryptString($value);
    }

    // Mutateur pour crypter automatiquement le mot de passe
    public function setMotDePasseAttribute($value)
    {
        $this->attributes['mot_de_passe'] = Crypt::encryptString($value);
    }

    // Dans app/Models/Application.php
public function getPasswordStrengthAttribute()
{
    $password = $this->mot_de_passe;

    // Même logique que pour vos statistiques
    $hasLength = strlen($password) >= 8;
    $hasDigit = preg_match('/[0-9]/', $password);
    $hasUpper = preg_match('/[A-Z]/', $password);
    $hasSpecial = preg_match('/[^a-zA-Z0-9]/', $password);

    if ($hasLength && $hasDigit && $hasUpper && $hasSpecial) {
        return 'fort';
    }
    if (($hasLength && $hasDigit) || ($hasLength && $hasUpper)) {
        return 'moyen';
    }
    return 'faible';
}

public function shares()
{
    return $this->hasMany(PasswordShare::class);
}

public function activeShares()
{
    return $this->shares()->active();
}
}
