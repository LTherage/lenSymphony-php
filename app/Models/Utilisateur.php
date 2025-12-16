<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UtilisateurFactory> */
    use HasFactory, Notifiable;

    protected $table = 'utilisateurs';

    protected $fillable = [
        'email',
        'username',
        'password',
        'avatar',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relations
    public function partitions()
    {
        return $this->hasMany(Partition::class, 'user_id');
    }

    // Arrangements créés par l'utilisateur
    public function arrangements()
    {
        return $this->hasMany(Arrangement::class, 'user_id');
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class, 'user_id');
    }

    public function likes()
    {
        return $this->hasMany(Like::class, 'user_id');
    }

    // Méthodes pour les rôles
    public function isAdmin(): bool
    {
        return $this->role === 'administrateur';
    }

    public function isArrangeur(): bool
    {
        return $this->role === 'arrangeur';
    }

    public function isUtilisateur(): bool
    {
        return $this->role === 'utilisateur';
    }
}
