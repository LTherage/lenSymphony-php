<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArrangementInstrument extends Model
{
    /** @use HasFactory<\Database\Factories\ArrangementInstrumentFactory> */
    use HasFactory;

    protected $fillable = [
        'arrangement_id',
        'instrument_id',
    ];

    // Relations
    public function arrangement()
    {
        return $this->belongsTo(Arrangement::class);
    }

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }
}
