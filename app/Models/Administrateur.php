<?php

namespace App\Models;

class Administrateur extends User
{
    protected $table = 'users';

    public function gererUtilisateur(): string
    {
        return 'Gestion des utilisateurs effectuee.';
    }

    public function gererRoles(): string
    {
        return 'Gestion des roles effectuee.';
    }

    public function gereAcces(): string
    {
        return 'Gestion des acces effectuee.';
    }
}
