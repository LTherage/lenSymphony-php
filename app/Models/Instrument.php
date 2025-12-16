<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
    /** @use HasFactory<\Database\Factories\InstrumentFactory> */
    use HasFactory;

    protected $fillable = [
        'nom',
        'famille',
        'description',
    ];

    // Relations
    public function arrangements()
    {
        return $this->hasMany(ArrangementInstrument::class);
    }
}
