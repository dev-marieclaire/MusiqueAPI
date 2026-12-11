<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Oeuvre;

class Recording extends Model
{
    /** @use HasFactory<\Database\Factories\RecordingFactory> */
    use HasFactory;

    protected $fillable = [
        'interpreter',
        'recording_year',
        'length',
        'record_label',
        'release_name',
        'oeuvre_id'
    ];

    function oeuvre()
    { return $this->belongsTo(Oeuvre::class, 'oeuvre_id'); }
}
