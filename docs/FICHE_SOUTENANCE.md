# Fiche soutenance — Clinique JIJI

## Avant de commencer (5 min)

1. Démarrer **XAMPP** (ou WAMP) → **MySQL** = **Start** (vert).
2. Vérifier **phpMyAdmin** : base **`dossiers_medicaux`** visible à gauche.
3. Dans le terminal :

```powershell
cd "c:\Users\akhmo\OneDrive\Desktop\MEDICAL\gestion-medicale"
php artisan config:clear
php artisan serve
```

4. Ouvrir : **http://127.0.0.1:8000**

---

## Comptes (fiche papier — pas à l’écran)

| Étape | Rôle | E-mail | Mot de passe |
|-------|------|--------|--------------|
| 1 | Admin | `admin@medical.ma` | `admin2026` |
| 2 | Médecin | `dr.hassan@medical.ma` | `medecin2026` |
| 3 | Patient | `youssef.aitben@medical.ma` | `patient2026` |

**Entrée unique :** bouton **Espace Pro** → puis connexion → **tableau de bord** selon le rôle.

---

## Déroulé de la démo (ordre)

### 1. Accueil (1 min)
- URL : http://127.0.0.1:8000
- Montrer : page Clinique JIJI, **Prendre RDV**, **Espace Pro**.

### 2. Admin (3–4 min)
- **Espace Pro** → admin → mot de passe sur fiche.
- Montrer : **tableau de bord** (stats), menu **Administration** (utilisateurs, rôles, accès).
- **Déconnexion.**

### 3. Médecin (3–4 min)
- **Espace Pro** → médecin.
- Montrer : **Patients**, **Consultations** (créer / liste), **Planning RDV**, **Agenda**.
- **Déconnexion.**

### 4. Patient (3–4 min)
- **Espace Pro** → patient.
- Montrer : **Mes rendez-vous**, **Mes consultations** (lecture seule uniquement).
- Option : **Prendre RDV** (public) si le prof demande l’inscription en ligne.

### 5. Base de données (2 min)
- Ouvrir **phpMyAdmin** → `dossiers_medicaux` → **Structure**.
- Dire : **MySQL**, **14 tables**, **7 métier** : `users`, `patients`, `medecins`, `rendez_vous`, `consultations`, `antecedents`.

### 6. Code (si demandé)
- `routes/web.php` — routes et middleware `role`.
- `app/Http/Controllers/DashboardController.php` — dashboard par rôle.
- `database/migrations/` — structure des tables.

---

## Phrases clés pour le prof

**Projet :**
> Application web de gestion médicale pour la Clinique JIJI, développée en **Laravel (PHP)** avec **MySQL** et **phpMyAdmin**.

**Base de données :**
> Base **`dossiers_medicaux`**, **MySQL**, tables créées par **migrations Laravel**. Sept tables métier principales.

**Sécurité :**
> Trois rôles dans `users` : admin, médecin, patient. Middleware qui bloque les routes selon le rôle. Le patient ne crée pas de consultations, il les consulte seulement.

**RDV en ligne :**
> Page publique **Prendre RDV** : calendrier, créneaux, inscription ou connexion patient.

---

## URLs utiles

| Page | URL |
|------|-----|
| Accueil | http://127.0.0.1:8000 |
| Espace Pro | http://127.0.0.1:8000/login |
| Prendre RDV | http://127.0.0.1:8000/prendre-rdv |
| Guide rôles | http://127.0.0.1:8000/presentation-roles |
| phpMyAdmin | http://localhost/phpmyadmin |

---

## En cas de problème

| Problème | Solution |
|----------|----------|
| Erreur connexion MySQL | XAMPP → démarrer MySQL |
| Page blanche / 500 | `php artisan config:clear` |
| Pas de données | `php artisan migrate --seed` (avec MySQL démarré) |
| Mauvaise base | Vérifier `.env` : `DB_DATABASE=dossiers_medicaux` |

---

## Si les comptes ne marchent pas

```powershell
php artisan migrate --seed
```

(Cela recrée les comptes démo avec les mots de passe du tableau ci-dessus.)
