<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    protected $fillable = [
        'poli_id',
        'name',
        'specialist',
        'bio',
        'schedule_days',
        'session_times',
    ];

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function antreans(): HasMany
    {
        return $this->hasMany(Antrean::class);
    }
}
