<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\{Demande, User, Matiere, Filiere, Note};
use Illuminate\Foundation\Testing\RefreshDatabase;

class DemandeTest extends TestCase
{
    use RefreshDatabase;

    public function test_demande_belongs_to_etudiant(): void
    {
        $demande = Demande::factory()->create();
        $this->assertInstanceOf(User::class, $demande->etudiant);
    }

    public function test_demande_belongs_to_matiere(): void
    {
        $demande = Demande::factory()->create();
        $this->assertInstanceOf(Matiere::class, $demande->matiere);
    }

    public function test_demande_can_have_enseignant(): void
    {
        $enseignant = User::factory()->create(['role' => 'enseignant']);
        $demande = Demande::factory()->create(['enseignant_id' => $enseignant->id]);
        $this->assertInstanceOf(User::class, $demande->enseignant);
    }

    public function test_demande_has_default_status(): void
    {
        $demande = Demande::factory()->create();
        $this->assertEquals('en_attente', $demande->statut);
    }

    public function test_demande_can_be_recevable(): void
    {
        $demande = Demande::factory()->recevable()->create();
        $this->assertEquals('recevable', $demande->statut);
    }
}
