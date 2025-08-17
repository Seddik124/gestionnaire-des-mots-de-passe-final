<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordShare extends Model
{
    use HasFactory;

    protected $fillable = [
        'shared_by_user_id',
        'shared_with_user_id',
        'application_id',
        'has_expiration',
        'expires_at',
        'message',
    ];

    protected $casts = [
        'has_expiration' => 'boolean',
        'expires_at' => 'datetime',
    ];

    // Relation avec l'utilisateur qui partage
    public function sharedByUser()
    {
        return $this->belongsTo(User::class, 'shared_by_user_id');
    }

    // Relation avec l'utilisateur qui reçoit
    public function sharedWithUser()
    {
        return $this->belongsTo(User::class, 'shared_with_user_id');
    }

    // Relation avec l'application partagée
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    // Vérifier si le partage a expiré
    public function isExpired()
    {
        if (!$this->has_expiration || !$this->expires_at) {
            return false;
        }

        return $this->expires_at->isPast();
    }

    // Vérifier si le partage est actif
    public function isActive()
{
    if ($this->has_expiration && $this->expires_at) {
        return $this->expires_at->isFuture();
    }
    return true; // Si pas d'expiration, toujours actif
}

    // Scope pour récupérer les partages actifs
    public function scopeActive($query)
{
    return $query->where(function($q) {
        $q->where('has_expiration', false)
          ->orWhere(function($q2) {
              $q2->where('has_expiration', true)
                 ->where('expires_at', '>', now());
          });
    });
}

    // Scope pour récupérer les partages expirés
    public function scopeExpired($query)
    {
        return $query->where('has_expiration', true)
            ->where('expires_at', '<=', now());
    }


}
