<?php

namespace Tests\Feature\Admin;

use App\Enums\EtatMateriel;
use App\Enums\TypeSource;
use App\Models\Emplacement;
use App\Models\Materiel;
use App\Models\Site;
use App\Models\Source;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferentielCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_manage_emplacements(): void
    {
        $admin = User::factory()->superadmin()->create();

        $this->actingAs($admin)
            ->post(route('admin.emplacements.store'), ['nomEmplacement' => 'Rayon A1'])
            ->assertRedirect(route('admin.emplacements.index'));

        $this->assertDatabaseHas('emplacements', ['nomEmplacement' => 'Rayon A1']);
    }

    public function test_superadmin_can_manage_sources(): void
    {
        $admin = User::factory()->superadmin()->create();

        $this->actingAs($admin)
            ->post(route('admin.sources.store'), [
                'nomSource' => 'Fournisseur X',
                'typeSource' => TypeSource::Fournisseur->value,
            ])
            ->assertRedirect(route('admin.sources.index'));

        $this->assertDatabaseHas('sources', ['nomSource' => 'Fournisseur X']);
    }

    public function test_superadmin_can_manage_sites(): void
    {
        $admin = User::factory()->superadmin()->create();

        $this->actingAs($admin)
            ->post(route('admin.sites.store'), ['nomSite' => 'Chantier Nord'])
            ->assertRedirect(route('admin.sites.index'));

        $this->assertDatabaseHas('sites', ['nomSite' => 'Chantier Nord']);
    }

    public function test_superadmin_can_manage_materiels(): void
    {
        $admin = User::factory()->superadmin()->create();

        $this->actingAs($admin)
            ->post(route('admin.materiels.store'), [
                'nomMateriel' => 'Routeur',
                'reference' => 'RT-001',
                'avecNumeroSerie' => '1',
                'descriptionMateriel' => 'Routeur 4G',
            ])
            ->assertRedirect(route('admin.materiels.index'));

        $this->assertDatabaseHas('materiels', [
            'nomMateriel' => 'Routeur',
            'reference' => 'RT-001',
            'avecNumeroSerie' => true,
        ]);
    }

    public function test_manager_cannot_access_referentiels(): void
    {
        $manager = User::factory()->manager()->create();

        $this->actingAs($manager)
            ->get(route('admin.emplacements.index'))
            ->assertForbidden();

        $this->actingAs($manager)
            ->get(route('admin.materiels.index'))
            ->assertForbidden();
    }

    public function test_cannot_delete_emplacement_with_stocks(): void
    {
        $admin = User::factory()->superadmin()->create();
        $emplacement = Emplacement::create(['nomEmplacement' => 'Zone test']);
        Materiel::create([
            'nomMateriel' => 'Cable',
            'reference' => 'CAB-1',
            'avecNumeroSerie' => false,
        ]);
        $materiel = Materiel::first();
        $materiel->stocks()->create([
            'emplacement_id' => $emplacement->id,
            'etat' => EtatMateriel::Bon,
            'quantite' => 5,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.emplacements.destroy', $emplacement))
            ->assertRedirect();

        $this->assertDatabaseHas('emplacements', ['id' => $emplacement->id]);
    }
}
