<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partition extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'compositeur',
        'genre',
        'description',
        'dateAjout',
        'user_id',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'user_id');
    }

    public function arrangements()
    {
        return $this->hasMany(Arrangement::class);
    }
}
