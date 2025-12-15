<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arrangement extends Model
{
    /** @use HasFactory<\Database\Factories\ArrangementFactory> */
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'dateAjout',
        'user_id',
        'partition_id',
    ];

    // Relations
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'user_id');
    }

    public function partition()
    {
        return $this->belongsTo(Partition::class);
    }

    public function instruments()
    {
        return $this->hasMany(ArrangementInstrument::class); // BelongsToMany withpivot
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}
