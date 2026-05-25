<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Dashboard\AdminDashboard;
use App\Http\Controllers\Dashboard\MedecinDashboard;
use App\Http\Controllers\Dashboard\PatientDashboard;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use AdminDashboard, MedecinDashboard, PatientDashboard;

    /**
     * Affiche le tableau de bord selon le rôle connecté (match PHP 8).
     */
    public function index(): View
    {
        $user = Auth::user();

        $stats = match ($user->role) {
            User::ROLE_ADMIN => $this->getAdminStats(),
            User::ROLE_MEDECIN => $this->getMedecinStats($user),
            User::ROLE_PATIENT => $this->getPatientStats($user),
            default => [],
        };

        return view('dashboard', [
            'stats' => $stats,
            'role' => $user->role,
        ]);
    }

    /**
     * API JSON des graphiques — une réponse par rôle.
     */
    public function stats(): JsonResponse
    {
        $user = Auth::user();

        $data = match ($user->role) {
            User::ROLE_ADMIN => $this->getAdminChartStats(),
            User::ROLE_MEDECIN => $user->medecin
                ? $this->getMedecinChartStats($user->medecin)
                : [],
            User::ROLE_PATIENT => $user->patient
                ? $this->getPatientChartStats($user->patient)
                : [],
            default => [],
        };

        return response()->json($data);
    }
}
