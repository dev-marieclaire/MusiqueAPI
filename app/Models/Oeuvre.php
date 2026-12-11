<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Composer;
use App\Models\Recording;

class Oeuvre extends Model
{
    /** @use HasFactory<\Database\Factories\OeuvreFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'genre',
        'musical_key',
        'work_number',
        'ensemble',
        'catalogue_acronym',
        'catalogue_number',
        'catalogue_subnumber',
        'composer_id'
    ];

    public function composer(): BelongsTo
    { return $this->belongsTo(Composer::class, 'composer_id'); }

    public function recordings(): HasMany
    { return $this->hasMany(Recording::class); }
}
