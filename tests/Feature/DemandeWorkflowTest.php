<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\{Demande, User, Matiere, Filiere};
use Illuminate\Foundation\Testing\RefreshDatabase;

class DemandeWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_etudiant_can_create_demande(): void
    {
        $etudiant = User::factory()->create(['role' => 'etudiant']);
        $filiere = Filiere::factory()->create();
        $matiere = Matiere::factory()->create(['filiere_id' => $filiere->id]);

        $this->actingAs($etudiant);

        $response = $this->post('/demandes', [
            'matiere_id' => $matiere->id,
            'objet' => 'Test',
            'motif' => 'Test motif',
            'justification' => 'Test justification',
            'note_concernee' => 10
        ]);

        $this->assertDatabaseHas('demandes', [
            'etudiant_id' => $etudiant->id,
            'matiere_id' => $matiere->id,
            'statut' => 'en_attente'
        ]);
    }

    public function test_scolarite_can_mark_recevable(): void
    {
        $scolarite = User::factory()->create(['role' => 'scolarite']);
        $demande = Demande::factory()->create();

        $this->actingAs($scolarite);

        $response = $this->patch("/demandes/{$demande->id}/statut", [
            'statut' => 'recevable'
        ]);

        $this->assertDatabaseHas('demandes', [
            'id' => $demande->id,
            'statut' => 'recevable'
        ]);
    }

    public function test_directeur_can_assign_enseignant(): void
    {
        $directeur = User::factory()->create(['role' => 'directeur_academique']);
        $enseignant = User::factory()->create(['role' => 'enseignant']);
        $demande = Demande::factory()->recevable()->create();

        $this->actingAs($directeur);

        $response = $this->patch("/demandes/{$demande->id}/assign", [
            'enseignant_id' => $enseignant->id
        ]);

        $this->assertDatabaseHas('demandes', [
            'id' => $demande->id,
            'enseignant_id' => $enseignant->id,
            'statut' => 'en_cours'
        ]);
    }

    public function test_enseignant_can_validate_demande(): void
    {
        $enseignant = User::factory()->create(['role' => 'enseignant']);
        $demande = Demande::factory()->enCours()->create(['enseignant_id' => $enseignant->id]);

        $this->actingAs($enseignant);

        $response = $this->patch("/demandes/{$demande->id}/statut", [
            'statut' => 'validee',
            'nouvelle_note' => 15
        ]);

        $this->assertDatabaseHas('demandes', [
            'id' => $demande->id,
            'statut' => 'validee',
            'nouvelle_note' => 15
        ]);
    }
}
