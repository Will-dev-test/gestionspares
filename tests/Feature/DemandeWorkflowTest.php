<?php

namespace Tests\Feature;

use App\Enums\EtatMateriel;
use App\Enums\StatutDemande;
use App\Models\Demande;
use App\Models\Emplacement;
use App\Models\Materiel;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandeWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_demande_workflow(): void
    {
        $emplacement = Emplacement::create(['nomEmplacement' => 'A1']);
        $materiel = Materiel::create([
            'nomMateriel' => 'Cable',
            'reference' => 'CAB-1',
            'avecNumeroSerie' => false,
        ]);
        Stock::create([
            'materiel_id' => $materiel->id,
            'emplacement_id' => $emplacement->id,
            'etat' => EtatMateriel::Bon,
            'quantite' => 10,
        ]);

        $technicien = User::factory()->create(['role' => \App\Enums\RoleUtilisateur::Technicien]);
        $manager = User::factory()->manager()->create();
        $magasinier = User::factory()->magasinier()->create();

        $this->actingAs($technicien)->post(route('technicien.demandes.store'), [
            'lignes' => [
                ['materiel_id' => $materiel->id, 'etat' => 'bon', 'quantiteDemandee' => 3],
            ],
        ])->assertRedirect();

        $demande = Demande::first();
        $ligne = $demande->lignesDemande->first();

        $this->actingAs($manager)->post(route('manager.demandes.valider', $demande), [
            'lignes' => [$ligne->id => ['quantiteValidee' => 2]],
        ])->assertRedirect(route('manager.demandes.index'));

        $demande->refresh();
        $this->assertEquals(StatutDemande::ValideePartielle, $demande->statut);
        $this->assertEquals($manager->id, $demande->validateur_id);

        $this->actingAs($magasinier)->post(route('magasinier.demandes.sortie', $demande), [
            'recepteur' => 'Jean Dupont',
            'lignes' => [$ligne->id => ['quantiteSortie' => 2]],
        ])->assertRedirect(route('magasinier.demandes.index'));

        $this->assertEquals(8, Stock::first()->quantite);

        $demande->refresh();
        $this->assertEquals(StatutDemande::SortieEffectuee, $demande->statut);

        $this->actingAs($technicien)->post(route('technicien.demandes.reception', $demande), [
            'lignes' => [$ligne->id => ['quantiteRecue' => 2]],
        ])->assertRedirect();

        $demande->refresh();
        $this->assertEquals(StatutDemande::Recue, $demande->statut);
    }
}
