<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Oeuvre;

class Composer extends Model
{
    /** @use HasFactory<\Database\Factories\ComposerFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'lastname',
        'birth_year',
        'death_year',
        'period'
    ];

    protected $casts = [
        'birth_year' => 'date',
        'death_year' => 'date',
    ];

    public function oeuvres(): HasMany
    { return $this->hasMany(Oeuvre::class); }
}
