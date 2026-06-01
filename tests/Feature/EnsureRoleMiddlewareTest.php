<?php

namespace Tests\Feature;

use App\Enums\RoleUtilisateur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class EnsureRoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'role:manager'])->get('/test-zone-manager', fn () => 'ok-manager');
    }

    public function test_manager_can_access_manager_route(): void
    {
        $manager = User::factory()->manager()->create();

        $this->actingAs($manager)
            ->get('/test-zone-manager')
            ->assertOk()
            ->assertSee('ok-manager');
    }

    public function test_superadmin_can_access_any_role_route(): void
    {
        $admin = User::factory()->superadmin()->create();

        $this->actingAs($admin)
            ->get('/test-zone-manager')
            ->assertOk();
    }

    public function test_technicien_cannot_access_manager_route(): void
    {
        $technicien = User::factory()->create();

        $this->actingAs($technicien)
            ->get('/test-zone-manager')
            ->assertForbidden();
    }

    public function test_guest_cannot_access_role_protected_route(): void
    {
        $this->get('/test-zone-manager')->assertRedirect(route('login'));
    }

    public function test_user_model_role_helpers(): void
    {
        $manager = User::factory()->manager()->create();
        $technicien = User::factory()->create(['role' => RoleUtilisateur::Technicien]);
        $admin = User::factory()->superadmin()->create();

        $this->assertTrue($manager->aLeRole(RoleUtilisateur::Manager));
        $this->assertFalse($technicien->aLeRole(RoleUtilisateur::Manager));
        $this->assertTrue($admin->aLeRole(RoleUtilisateur::Magasinier));
        $this->assertTrue($technicien->aUnDesRoles(RoleUtilisateur::Technicien, RoleUtilisateur::Manager));
    }
}
