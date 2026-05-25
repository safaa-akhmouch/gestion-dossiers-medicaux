<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display users management page.
     */
    public function utilisateurs(Request $request): View
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(15);

        $roles = [
            User::ROLE_ADMIN => 'Administrateur',
            User::ROLE_MEDECIN => 'Médecin',
            User::ROLE_PATIENT => 'Patient',
        ];

        return view('admin.utilisateurs.index', [
            'users' => $users,
            'roles' => $roles,
            'selectedRole' => $request->role,
        ]);
    }

    /**
     * Show form to create a new user.
     */
    public function createUtilisateur(): View
    {
        $roles = [
            User::ROLE_ADMIN => 'Administrateur',
            User::ROLE_MEDECIN => 'Médecin',
            User::ROLE_PATIENT => 'Patient',
        ];

        return view('admin.utilisateurs.create', [
            'roles' => $roles,
        ]);
    }

    /**
     * Store a new user.
     */
    public function storeUtilisateur(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'role' => ['required', 'in:admin,medecin,patient'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt('password123'),
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Show form to edit a user.
     */
    public function editUtilisateur(int $id): View
    {
        $user = User::findOrFail($id);

        $roles = [
            User::ROLE_ADMIN => 'Administrateur',
            User::ROLE_MEDECIN => 'Médecin',
            User::ROLE_PATIENT => 'Patient',
        ];

        return view('admin.utilisateurs.edit', [
            'user' => $user,
            'roles' => $roles,
        ]);
    }

    /**
     * Update a user.
     */
    public function updateUtilisateur(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:admin,medecin,patient'],
        ]);

        $user->update($validated);

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Delete a user.
     */
    public function deleteUtilisateur(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Prevent deleting the last admin
        if ($user->role === User::ROLE_ADMIN && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            return back()->with('error', 'Impossible de supprimer le dernier administrateur.');
        }

        $user->delete();

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Display roles management page.
     */
    public function roles(): View
    {
        $roles = [
            [
                'name' => 'admin',
                'label' => 'Administrateur',
                'permissions' => ['gérer_utilisateurs', 'gérer_rôles', 'gérer_accès', 'backup', 'maintenance'],
            ],
            [
                'name' => 'medecin',
                'label' => 'Médecin',
                'permissions' => ['créer_consultation', 'consulter_patients', 'créer_ordonnance'],
            ],
            [
                'name' => 'patient',
                'label' => 'Patient',
                'permissions' => ['consulter_dossier', 'consulter_ordonnances', 'prendre_rdv'],
            ],
        ];

        return view('admin.roles.index', [
            'roles' => $roles,
        ]);
    }

    /**
     * Display permissions/access management page.
     */
    public function acces(): View
    {
        $users = User::all();
        $roles = [
            User::ROLE_ADMIN => 'Administrateur',
            User::ROLE_MEDECIN => 'Médecin',
            User::ROLE_PATIENT => 'Patient',
        ];

        $permissions = [
            'gérer_utilisateurs',
            'gérer_rôles',
            'gérer_accès',
            'créer_consultation',
            'consulter_patients',
            'créer_ordonnance',
            'backup',
            'maintenance',
        ];

        return view('admin.acces.index', [
            'users' => $users,
            'roles' => $roles,
            'permissions' => $permissions,
        ]);
    }

    /**
     * Perform database backup.
     */
    public function backup(): RedirectResponse
    {
        try {
            $backupPath = storage_path('backups');

            if (!is_dir($backupPath)) {
                mkdir($backupPath, 0755, true);
            }

            $timestamp = date('Y-m-d_H-i-s');
            $filename = "backup_{$timestamp}.sql";
            $filepath = "{$backupPath}/{$filename}";

            $config = config('database.connections.mysql');
            $password = $config['password'] ? "-p{$config['password']}" : '';
            $host = $config['host'];
            $user = $config['username'];
            $database = $config['database'];

            $command = "mysqldump -h{$host} -u{$user} {$password} {$database} > {$filepath}";

            exec($command, $output, $returnCode);

            if ($returnCode === 0) {
                return back()->with('success', "Sauvegarde effectuée avec succès: {$filename}");
            } else {
                return back()->with('error', 'Erreur lors de la sauvegarde de la base de données.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Get available backups.
     */
    public function backups(): View
    {
        $backupPath = storage_path('backups');
        $backups = [];

        if (is_dir($backupPath)) {
            $files = array_diff(scandir($backupPath), ['.', '..']);
            foreach ($files as $file) {
                if (substr($file, -4) === '.sql') {
                    $backups[] = [
                        'name' => $file,
                        'size' => filesize("{$backupPath}/{$file}"),
                        'date' => filemtime("{$backupPath}/{$file}"),
                    ];
                }
            }
            rsort($backups);
        }

        return view('admin.backups.index', [
            'backups' => $backups,
        ]);
    }

    /**
     * Download a backup file.
     */
    public function downloadBackup(string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $backupPath = storage_path('backups');
        $filepath = "{$backupPath}/{$filename}";

        if (!file_exists($filepath) || !str_ends_with($filename, '.sql')) {
            abort(404);
        }

        return response()->download($filepath);
    }

    /**
     * Toggle maintenance mode.
     */
    public function maintenance(Request $request): RedirectResponse
    {
        try {
            if ($request->input('enable') === 'true') {
                Artisan::call('down');
                $message = 'Mode maintenance activé.';
            } else {
                Artisan::call('up');
                $message = 'Mode maintenance désactivé.';
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Get system statistics API.
     */
    public function statsApi(): JsonResponse
    {
        $stats = [
            'total_users' => User::count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'medecins' => User::where('role', User::ROLE_MEDECIN)->count(),
            'patients' => User::where('role', User::ROLE_PATIENT)->count(),
            'db_size' => $this->getDatabaseSize(),
        ];

        return response()->json($stats);
    }

    /**
     * Get database size in MB.
     */
    private function getDatabaseSize(): float
    {
        $database = config('database.connections.mysql.database');

        $result = DB::selectOne(
            "SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size 
             FROM information_schema.TABLES 
             WHERE table_schema = ?",
            [$database]
        );

        return $result?->size ?? 0;
    }
}
