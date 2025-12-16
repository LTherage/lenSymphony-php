<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'label'];

    public function arrangements()
    {
        return $this->belongsToMany(Arrangement::class, 'arrangement_instruments')
            ->withPivot(['track_index', 'track'])
            ->withTimestamps();
    }
}
