<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Consultation;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\User;
use Carbon\Carbon;

/**
 * Code métier du rôle ADMIN — à montrer en 1er au professeur.
 */
trait AdminDashboard
{
    private function getAdminStats(): array
    {
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        return [
            'total_patients' => Patient::count(),
            'total_medecins' => Medecin::count(),
            'total_users' => User::count(),
            'consultations_ce_mois' => Consultation::whereBetween('date_consultation', [$monthStart, $monthEnd])->count(),
            'rendez_vous_aujourd_hui' => RendezVous::today()->count(),
            'consultations_total' => Consultation::count(),
            'ordonnances_actives' => Consultation::whereNotNull('medicaments')->count(),
        ];
    }

    private function getAdminChartStats(): array
    {
        $consultationsParMois = [];
        $rendezVousParMois = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('M');

            $consultationsParMois[] = [
                'month' => $month,
                'count' => Consultation::whereBetween('date_consultation', [
                    $date->copy()->startOfMonth(),
                    $date->copy()->endOfMonth(),
                ])->count(),
            ];

            $rendezVousParMois[] = [
                'month' => $month,
                'count' => RendezVous::whereBetween('date', [
                    $date->copy()->startOfMonth()->toDateString(),
                    $date->copy()->endOfMonth()->toDateString(),
                ])->count(),
            ];
        }

        return [
            'consultations_par_mois' => $consultationsParMois,
            'rendez_vous_par_mois' => $rendezVousParMois,
            'utilisateurs_by_role' => [
                ['role' => 'Admin', 'count' => User::where('role', User::ROLE_ADMIN)->count()],
                ['role' => 'Médecin', 'count' => User::where('role', User::ROLE_MEDECIN)->count()],
                ['role' => 'Patient', 'count' => User::where('role', User::ROLE_PATIENT)->count()],
            ],
        ];
    }
}
