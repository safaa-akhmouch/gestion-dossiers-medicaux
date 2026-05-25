<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medecin extends Model
{
    protected $fillable = [
        'user_id',
        'specialite',
        'num_ordre',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function ajouterConsultation(array $attributes): Consultation
    {
        return $this->consultations()->create($attributes);
    }

    public function supprimerConsultation(int $consultationId): bool
    {
        return (bool) $this->consultations()->whereKey($consultationId)->delete();
    }

    public function modifierConsultation(int $consultationId, array $attributes): bool
    {
        return (bool) $this->consultations()->whereKey($consultationId)->update($attributes);
    }
}
