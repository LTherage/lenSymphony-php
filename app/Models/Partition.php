<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partition extends Model
{
    use HasFactory;

    protected $table = 'partitions';

    protected $fillable = [
        'titre',
        'compositeur',
        'genre',
        'description',
        'xml_path',
        'dateAjout',
        'user_id',
    ];

    protected $casts = [
        'dateAjout' => 'datetime',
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
