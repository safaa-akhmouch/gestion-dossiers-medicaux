# Présentation des 3 rôles — Guide pour le professeur

**Application :** http://127.0.0.1:8000  
**Page aide :** http://127.0.0.1:8000/presentation-roles  
**Ces identifiants ne sont pas affichés dans l'application** — à garder pour vous (soutenance) :

**Un mot de passe différent par rôle** :

| Rôle | E-mail | Mot de passe (code) |
|------|--------|---------------------|
| **Admin** | `admin@medical.ma` | `admin2026` |
| **Médecin** | `dr.hassan@medical.ma` | `medecin2026` |
| **Patient** | `youssef.aitben@medical.ma` | `patient2026` |

> Les autres médecins / patients du seeder utilisent le même code que leur rôle (`medecin2026` / `patient2026`).

Après changement : `php artisan migrate:fresh --seed`

---

## Ordre recommandé (un rôle après l'autre)

| Étape | Rôle | Email | Code | Déconnexion puis suivant |
|-------|------|-------|------|--------------------------|
| 1 | **Admin** | `admin@medical.ma` | `admin2026` | Oui |
| 2 | **Médecin** | `dr.hassan@medical.ma` | `medecin2026` | Oui |
| 3 | **Patient** | `youssef.aitben@medical.ma` | `patient2026` | Fin |

---

## Flux soutenance (comme avant)

1. Accueil → bouton **Espace Pro** → http://127.0.0.1:8000/login  
2. Saisir l'e-mail + mot de passe du rôle à montrer  
3. **Déconnexion** puis répéter pour le rôle suivant  
4. Le système affiche automatiquement le bon tableau de bord (admin / médecin / patient)

---

## ÉTAPE 1 — ADMIN (Administration)

### Démo à l'écran
1. **Espace Pro** → `admin@medical.ma` / `admin2026`  
2. Tableau de bord → stats globales (patients, RDV du jour, consultations du mois)  
3. Menu **Administration** : Utilisateurs, Rôles, Accès  

### Fichiers de code à ouvrir (dans l'IDE)

| Fichier | Rôle |
|---------|------|
| `app/Http/Controllers/Dashboard/AdminDashboard.php` | Statistiques admin |
| `resources/views/dashboard/partials/admin.blade.php` | Interface admin |
| `routes/web.php` (lignes `role:admin`) | Routes réservées admin |
| `app/Http/Middleware/CheckRole.php` | Contrôle d'accès |

### Routes admin (`middleware role:admin`)

```
/admin/utilisateurs
/admin/roles
/admin/acces
/admin/backup
```

### Code clé — dispatch du rôle

```php
// DashboardController.php
$stats = match ($user->role) {
    User::ROLE_ADMIN => $this->getAdminStats(),
    // ...
};
```

### Code clé — stats admin

```php
// AdminDashboard.php
'total_patients' => Patient::count(),
'rendez_vous_aujourd_hui' => RendezVous::today()->count(),
```

---

## ÉTAPE 2 — MÉDECIN

### Démo à l'écran
1. **Espace Pro** → `dr.hassan@medical.ma` / `medecin2026`  
1. Déconnexion → connexion `dr.hassan@medical.ma`  
2. Dashboard : **Mes patients**, RDV aujourd'hui, consultations du mois  
3. Menu : Patients, Planning RDV, Consultations  

### Fichiers de code à ouvrir

| Fichier | Rôle |
|---------|------|
| `app/Http/Controllers/Dashboard/MedecinDashboard.php` | Stats médecin |
| `resources/views/dashboard/partials/medecin.blade.php` | Interface médecin |
| `routes/web.php` (lignes `role:admin,medecin`) | CRUD patients & consultations |
| `app/Models/Medecin.php` | Profil lié à `users` |

### Routes médecin (+ admin)

```
/patients (CRUD)
/consultations (CRUD)
/rendez-vous (CRUD)
/agenda
```

### Code clé — stats médecin

```php
// MedecinDashboard.php
$medecin = $user->medecin;
'mes_patients' => Patient::whereHas('consultations', fn ($q) =>
    $q->where('medecin_id', $medecin->id))->count(),
'rendez_vous_aujourd_hui' => $medecin->rendezVous()->today()->count(),
```

---

## ÉTAPE 3 — PATIENT

### Démo à l'écran
1. **Espace Pro** → `youssef.aitben@medical.ma` / `patient2026`  
2. Dashboard : consultations, rendez-vous, prochain RDV  
3. Menu : **Mes rendez-vous**, **Mes consultations**  

### Fichiers de code à ouvrir

| Fichier | Rôle |
|---------|------|
| `app/Http/Controllers/Dashboard/PatientDashboard.php` | Stats patient |
| `resources/views/dashboard/partials/patient.blade.php` | Interface patient |
| `routes/web.php` (lignes `role:patient`) | Routes patient seul |
| `app/Models/Patient.php` | Profil & méthodes RDV |

### Routes patient uniquement

```
/mes-rendez-vous
/mes-consultations
```

### Code clé — prochain RDV

```php
// PatientDashboard.php
$prochainRdv = $patient->rendezVous()
    ->upcoming()
    ->orderBy('date')
    ->orderBy('heure')
    ->first();
```

---

## Architecture commune (à mentionner une fois)

- **STI** : table `users` + colonne `role` (`admin`, `medecin`, `patient`)
- **Profils** : tables `patients` et `medecins` avec `user_id`
- **Middleware** : `CheckRole` alias `role` dans `bootstrap/app.php`
- **Modèle User** : constantes `ROLE_*` + scopes `scopeAdmin()`, etc.

```php
// app/Models/User.php
public const ROLE_ADMIN = 'admin';
public const ROLE_MEDECIN = 'medecin';
public const ROLE_PATIENT = 'patient';
```

---

## Lancer le serveur

```powershell
cd gestion-medicale
php artisan serve
```
