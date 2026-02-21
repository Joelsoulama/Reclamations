<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_role(): void
    {
        $user = User::factory()->create(['role' => 'etudiant']);
        $this->assertEquals('etudiant', $user->role);
    }

    public function test_user_is_etudiant(): void
    {
        $user = User::factory()->create(['role' => 'etudiant']);
        $this->assertTrue($user->isEtudiant());
    }

    public function test_user_is_enseignant(): void
    {
        $user = User::factory()->create(['role' => 'enseignant']);
        $this->assertTrue($user->isEnseignant());
    }

    public function test_user_is_scolarite(): void
    {
        $user = User::factory()->create(['role' => 'scolarite']);
        $this->assertTrue($user->isScolarite());
    }

    public function test_user_is_directeur_academique(): void
    {
        $user = User::factory()->create(['role' => 'directeur_academique']);
        $this->assertTrue($user->isDirecteurAcademique());
    }
}
