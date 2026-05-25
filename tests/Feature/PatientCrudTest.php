<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_patient()
    {
        // Create an admin user
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin);

        // Create patient
        $response = $this->post(route('patients.store'), [
            'name' => 'Jean Dupont',
            'email' => 'jean@example.test',
            'telephone' => '0123456789',
            'adresse' => '123 rue de Test',
            'date_naissance' => '1990-01-01',
            'sexe' => 'M',
        ]);

        $response->assertRedirect(route('patients.index'));

        $this->assertDatabaseHas('users', ['email' => 'jean@example.test']);
        $patient = Patient::whereHas('user', fn($q) => $q->where('email', 'jean@example.test'))->first();
        $this->assertNotNull($patient);

        // Update patient
        $response = $this->put(route('patients.update', $patient), [
            'name' => 'Jean Dupont Modifie',
            'email' => 'jean.modified@example.test',
            'telephone' => '0987654321',
            'adresse' => '456 rue Modified',
            'date_naissance' => '1990-01-01',
            'sexe' => 'M',
        ]);

        $response->assertRedirect(route('patients.show', $patient));
        $this->assertDatabaseHas('users', ['email' => 'jean.modified@example.test']);

        // Delete patient
        $response = $this->delete(route('patients.destroy', $patient));
        $response->assertRedirect(route('patients.index'));

        $this->assertDatabaseMissing('users', ['email' => 'jean.modified@example.test']);
    }
}
