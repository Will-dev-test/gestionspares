<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleUtilisateur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_route_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_guest_cannot_register_via_post(): void
    {
        $this->post('/register', [
            'nomUtilisateur' => 'Dupont',
            'prenomUtilisateur' => 'Jean',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->assertGuest();
        $this->assertDatabaseMissing('utilisateurs', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_superadmin_can_create_user(): void
    {
        $admin = User::factory()->superadmin()->create();

        $this->actingAs($admin)
            ->post(route('admin.utilisateurs.store'), [
                'nomUtilisateur' => 'Dupont',
                'prenomUtilisateur' => 'Marie',
                'email' => 'marie@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => RoleUtilisateur::Magasinier->value,
            ])
            ->assertRedirect(route('admin.utilisateurs.index'));

        $this->assertDatabaseHas('utilisateurs', [
            'email' => 'marie@example.com',
            'role' => RoleUtilisateur::Magasinier->value,
        ]);
    }

    public function test_non_superadmin_cannot_access_user_management(): void
    {
        $manager = User::factory()->manager()->create();

        $this->actingAs($manager)
            ->get(route('admin.utilisateurs.index'))
            ->assertForbidden();
    }
}
