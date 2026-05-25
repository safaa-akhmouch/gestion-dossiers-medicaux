<?php

/**
 * Comptes de démonstration — soutenance (un mot de passe par rôle).
 * Utilisés uniquement par le seeder — NON affichés dans l'interface.
 * Référence orale / fichier : docs/PRESENTATION_ROLES.md
 * Après modification : php artisan migrate:fresh --seed
 */
return [
    'admin' => [
        'label' => 'Administration',
        'email' => 'admin@medical.ma',
        'password' => 'admin2026',
        'color' => 'rose',
    ],
    'medecin' => [
        'label' => 'Médecin',
        'email' => 'dr.hassan@medical.ma',
        'password' => 'medecin2026',
        'color' => 'blue',
    ],
    'patient' => [
        'label' => 'Patient',
        'email' => 'youssef.aitben@medical.ma',
        'password' => 'patient2026',
        'color' => 'emerald',
    ],
];
