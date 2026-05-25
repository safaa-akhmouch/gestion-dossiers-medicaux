<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Medecin;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;

/**
 * Code métier du rôle MÉDECIN — à montrer en 2e au professeur.
 */
trait MedecinDashboard
{
    private function getMedecinStats(User $user): array
    {
        $medecin = $user->medecin;

        if (! $medecin) {
            return [
                'mes_patients' => 0,
                'consultations_ce_mois' => 0,
                'rendez_vous_aujourd_hui' => 0,
                'dossiers_actifs' => 0,
                'ordonnances_ce_mois' => 0,
            ];
        }

        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        return [
            'mes_patients' => Patient::whereHas('consultations', function ($q) use ($medecin) {
                $q->where('medecin_id', $medecin->id);
            })->count(),
            'consultations_ce_mois' => $medecin->consultations()
                ->whereBetween('date_consultation', [$monthStart, $monthEnd])
                ->count(),
            'rendez_vous_aujourd_hui' => $medecin->rendezVous()->today()->count(),
            'dossiers_actifs' => $medecin->consultations()->distinct()->count('patient_id'),
            'ordonnances_ce_mois' => $medecin->consultations()
                ->whereNotNull('medicaments')
                ->whereBetween('date_consultation', [$monthStart, $monthEnd])
                ->count(),
        ];
    }

    private function getMedecinChartStats(Medecin $medecin): array
    {
        $consultationsParMois = [];
        $ordonnancesParMois = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('M');

            $consultationsParMois[] = [
                'month' => $month,
                'count' => $medecin->consultations()
                    ->whereBetween('date_consultation', [
                        $date->copy()->startOfMonth(),
                        $date->copy()->endOfMonth(),
                    ])
                    ->count(),
            ];

            $ordonnancesParMois[] = [
                'month' => $month,
                'count' => $medecin->consultations()
                    ->whereNotNull('medicaments')
                    ->whereBetween('date_consultation', [
                        $date->copy()->startOfMonth(),
                        $date->copy()->endOfMonth(),
                    ])
                    ->count(),
            ];
        }

        return [
            'consultations_par_mois' => $consultationsParMois,
            'ordonnances_par_mois' => $ordonnancesParMois,
        ];
    }
}
