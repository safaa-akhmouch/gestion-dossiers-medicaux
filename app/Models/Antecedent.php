<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Antecedent extends Model
{
    protected $fillable = [
        'patient_id',
        'titre',
        'details',
        'date_detection',
    ];

    protected $casts = [
        'date_detection' => 'date',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
