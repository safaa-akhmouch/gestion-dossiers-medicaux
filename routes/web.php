<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RendezVousController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Guide présentation des 3 rôles (pour démo prof)
Route::get('/presentation-roles', function () {
    $demo = config('demo_accounts');

    return view('presentation-roles', [
        'demo' => $demo,
        'roles' => [
            [
                'title' => 'Administrateur',
                'color' => 'bg-rose-600',
                'email' => $demo['admin']['email'],
                'files' => [
                    'app/Http/Controllers/Dashboard/AdminDashboard.php',
                    'resources/views/dashboard/partials/admin.blade.php',
                    'routes/web.php → middleware role:admin',
                ],
                'routes' => [
                    '/admin/utilisateurs — gestion utilisateurs',
                    '/admin/roles — gestion des rôles',
                    '/admin/acces — gestion des accès',
                ],
                'code' => "User::ROLE_ADMIN => \$this->getAdminStats(),\n// AdminDashboard.php\n'rendez_vous_aujourd_hui' => RendezVous::today()->count(),",
            ],
            [
                'title' => 'Médecin',
                'color' => 'bg-blue-600',
                'email' => $demo['medecin']['email'],
                'files' => [
                    'app/Http/Controllers/Dashboard/MedecinDashboard.php',
                    'resources/views/dashboard/partials/medecin.blade.php',
                    'routes/web.php → middleware role:admin,medecin',
                ],
                'routes' => [
                    '/patients — liste et fiches patients',
                    '/consultations — CRUD consultations',
                    '/rendez-vous — planning et agenda',
                ],
                'code' => "User::ROLE_MEDECIN => \$this->getMedecinStats(\$user),\n// MedecinDashboard.php\n\$medecin->rendezVous()->today()->count(),",
            ],
            [
                'title' => 'Patient',
                'color' => 'bg-emerald-600',
                'email' => $demo['patient']['email'],
                'files' => [
                    'app/Http/Controllers/Dashboard/PatientDashboard.php',
                    'resources/views/dashboard/partials/patient.blade.php',
                    'routes/web.php → middleware role:patient',
                ],
                'routes' => [
                    '/mes-rendez-vous — voir / modifier ses RDV',
                    '/mes-consultations — historique personnel',
                ],
                'code' => "User::ROLE_PATIENT => \$this->getPatientStats(\$user),\n// PatientDashboard.php\n\$patient->rendezVous()->upcoming()->first(),",
            ],
        ],
    ]);
})->name('presentation.roles');

// Route publique pour le formulaire rapide
Route::get('/prendre-rdv', [RendezVousController::class, 'createPublic'])->name('rendez-vous.public.create');
Route::post('/rdv-rapide', [RendezVousController::class, 'storePublic'])->name('rendez-vous.public.store');
Route::get('/rdv-occupied-dates', [RendezVousController::class, 'occupiedDates'])->name('rendez-vous.occupied-dates');
Route::get('/rdv-available-dates', [RendezVousController::class, 'availableDates'])->name('rendez-vous.available-dates');
Route::get('/rdv-available-times', [RendezVousController::class, 'availableTimes'])->name('rendez-vous.public.available-times');
// Routes publiques pour gérer un RDV via token (créé après réservation publique)
Route::get('/rdv/gerer/{token}', [RendezVousController::class, 'publicEdit'])->name('rendez-vous.public.edit');
Route::put('/rdv/gerer/{token}', [RendezVousController::class, 'publicUpdate'])->name('rendez-vous.public.update');
Route::delete('/rdv/gerer/{token}', [RendezVousController::class, 'publicDestroy'])->name('rendez-vous.public.destroy');

Route::middleware(['auth'])->group(function () {
    
    // Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // Rendez-vous du patient connecté (accessible uniquement aux patients)
    // Les patients seuls peuvent voir leur liste de RDV.

    // Gestion du Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Patient : consultation en lecture seule (pas de création / modification)
    Route::middleware(['role:patient'])->group(function () {
        Route::get('/mes-rendez-vous', [RendezVousController::class, 'mesRendezVous'])->name('rendez-vous.mine');
        Route::get('/mes-rendez-vous/{rendezVous}/edit', [RendezVousController::class, 'edit'])->name('rendez-vous.mine.edit');
        Route::put('/mes-rendez-vous/{rendezVous}', [RendezVousController::class, 'update'])->name('rendez-vous.mine.update');
        Route::delete('/mes-rendez-vous/{rendezVous}', [RendezVousController::class, 'destroy'])->name('rendez-vous.mine.destroy');
        Route::get('/mes-consultations', [ConsultationController::class, 'mesConsultations'])->name('consultations.mine');
        Route::get('/mes-consultations/{consultation}', [ConsultationController::class, 'showMine'])->name('consultations.mine.show');
    });

    Route::middleware(['role:admin,medecin'])->group(function () {
        Route::get('/consultations/risk', [ConsultationController::class, 'riskForm'])->name('consultations.risk');
        Route::post('/consultations/risk', [ConsultationController::class, 'riskEvaluate'])->name('consultations.risk.evaluate');
        // Gestion des Patients
        Route::resource('patients', PatientController::class);
        Route::get('/patients-search', [PatientController::class, 'search'])->name('patients.search');

        // Gestion des Consultations
        Route::resource('consultations', ConsultationController::class);
        Route::get('/consultations/{patient}/historique', [ConsultationController::class, 'historique'])->name('consultations.historique');

        // Gestion des Rendez-vous (L-asmiyat matchés m3a l-Sidebar)
        Route::resource('rendez-vous', RendezVousController::class)->parameters([
            'rendez-vous' => 'rendezVous',
        ]);

        Route::get('/rendez-vous/available-times', [RendezVousController::class, 'availableTimes'])->name('rendez-vous.available-times');
        
        // Gestion des statuts de rendez-vous
        Route::patch('/rendez-vous/{rendezVous}/statut', [RendezVousController::class, 'changerStatut'])->name('rendez-vous.changerStatut');

        // Agenda
        Route::get('/agenda', [RendezVousController::class, 'agenda'])->name('rendez-vous.agenda');
    });

    // Administration (réservé aux admins)
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        // Gestion des utilisateurs
        Route::get('/utilisateurs', [AdminController::class, 'utilisateurs'])->name('utilisateurs');
        Route::get('/utilisateurs/create', [AdminController::class, 'createUtilisateur'])->name('utilisateurs.create');
        Route::post('/utilisateurs', [AdminController::class, 'storeUtilisateur'])->name('utilisateurs.store');
        Route::get('/utilisateurs/{id}/edit', [AdminController::class, 'editUtilisateur'])->name('utilisateurs.edit');
        Route::put('/utilisateurs/{id}', [AdminController::class, 'updateUtilisateur'])->name('utilisateurs.update');
        Route::delete('/utilisateurs/{id}', [AdminController::class, 'deleteUtilisateur'])->name('utilisateurs.delete');

        // Gestion des rôles
        Route::get('/roles', [AdminController::class, 'roles'])->name('roles');

        // Gestion des accès
        Route::get('/acces', [AdminController::class, 'acces'])->name('acces');

        // Sauvegardes
        Route::post('/backup', [AdminController::class, 'backup'])->name('backup');
        Route::get('/backups', [AdminController::class, 'backups'])->name('backups');
        Route::get('/backups/{filename}', [AdminController::class, 'downloadBackup'])->name('download-backup');

        // Maintenance
        Route::post('/maintenance', [AdminController::class, 'maintenance'])->name('maintenance');

        // API pour statistiques
        Route::get('/stats-api', [AdminController::class, 'statsApi'])->name('stats-api');
    });
});

require __DIR__.'/auth.php';