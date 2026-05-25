<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;

/**
 * Code métier du rôle PATIENT — à montrer en 3e au professeur.
 */
trait PatientDashboard
{
    private function getPatientStats(User $user): array
    {
        $patient = $user->patient;

        if (! $patient) {
            return [
                'derniere_consultation' => null,
                'prochain_rdv' => null,
                'ordonnances_actives' => 0,
                'consultations_total' => 0,
                'rendez_vous_total' => 0,
            ];
        }

        $prochainRdv = $patient->rendezVous()
            ->upcoming()
            ->orderBy('date')
            ->orderBy('heure')
            ->first();

        return [
            'derniere_consultation' => $patient->consultations()
                ->latest('date_consultation')
                ->first(),
            'prochain_rdv' => $prochainRdv,
            'ordonnances_actives' => $patient->consultations()
                ->whereNotNull('medicaments')
                ->count(),
            'consultations_total' => $patient->consultations()->count(),
            'rendez_vous_total' => $patient->rendezVous()->count(),
        ];
    }

    private function getPatientChartStats(Patient $patient): array
    {
        $consultationsParMois = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('M');

            $consultationsParMois[] = [
                'month' => $month,
                'count' => $patient->consultations()
                    ->whereBetween('date_consultation', [
                        $date->copy()->startOfMonth(),
                        $date->copy()->endOfMonth(),
                    ])
                    ->count(),
            ];
        }

        return [
            'consultations_par_mois' => $consultationsParMois,
        ];
    }
}
