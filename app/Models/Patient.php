<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'user_id',
        'telephone',
        'adresse',
        'cin',
        'date_naissance',
        'sexe',
        'num_dossier',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    protected static function booted(): void
    {
        static::created(function (Patient $patient): void {
            if (empty($patient->num_dossier)) {
                $patient->num_dossier = 'DOS-'.date('Y').'-'.str_pad((string) $patient->id, 4, '0', STR_PAD_LEFT);
                $patient->saveQuietly();
            }
        });
    }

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

    public function antecedents(): HasMany
    {
        return $this->hasMany(Antecedent::class);
    }

    public function ajouterRendezVous(array $attributes): RendezVous
    {
        return $this->rendezVous()->create($attributes);
    }

    public function modifierRendezVous(int $rendezVousId, array $attributes): bool
    {
        return (bool) $this->rendezVous()->whereKey($rendezVousId)->update($attributes);
    }

    public function annulerRendezVous(int $rendezVousId): bool
    {
        return (bool) $this->rendezVous()->whereKey($rendezVousId)->update(['statut' => 'annule']);
    }

    public function mettreAJourProfil(array $attributes): bool
    {
        return $this->update($attributes);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $term = trim($term);

        return $query
            ->where(function (Builder $q) use ($term): void {
                $q->where('num_dossier', 'like', "%{$term}%")
                    ->orWhere('telephone', 'like', "%{$term}%")
                    ->orWhere('adresse', 'like', "%{$term}%")
                    ->orWhereHas('user', function (Builder $userQuery) use ($term): void {
                        // Important: keep email condition scoped to the users table
                        $userQuery->where('name', 'like', "%{$term}%")
                            ->orWhere('users.email', 'like', "%{$term}%");
                    });
            });
    }
}
