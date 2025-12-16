<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arrangement extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'partition_id',
        'user_id',
        'pistes',
        'wav_path',
    ];

    protected $casts = [
        'pistes' => 'array',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'user_id');
    }

    public function partition()
    {
        return $this->belongsTo(Partition::class);
    }

    // Many-to-many avec pivot track_index
    public function instruments()
    {
        return $this->belongsToMany(Instrument::class, 'arrangement_instruments')
            ->withPivot(['track_index', 'track'])
            ->orderBy('arrangement_instruments.track_index');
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
