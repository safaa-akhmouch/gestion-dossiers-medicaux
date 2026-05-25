<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RendezVous extends Model
{
    protected $table = 'rendez_vous';

    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date',
        'heure',
        'statut',
        'motif',
        'manage_token',
    ];

    protected $casts = [
        'date' => 'date',
        'heure' => 'datetime:H:i',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function medecin(): BelongsTo
    {
        return $this->belongsTo(Medecin::class, 'medecin_id');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query
            ->whereDate('date', '>=', now()->toDateString())
            ->whereIn('statut', ['planifie', 'confirme']);
    }

    public function scopeByStatut(Builder $query, string $statut): Builder
    {
        return $query->where('statut', $statut);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('date', now()->toDateString());
    }

    public function getDateHeureAttribute()
    {
        $date = $this->date instanceof Carbon ? $this->date : Carbon::parse($this->date);
        $heure = $this->heure instanceof Carbon ? $this->heure->format('H:i') : $this->heure;

        return Carbon::createFromFormat('Y-m-d H:i', $date->format('Y-m-d').' '.$heure);
    }

    public function getCanModifyAttribute()
    {
        return today()->lt($this->date->copy()->subDay());
    }
}
