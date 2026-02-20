<?php

namespace App\Policies;

use App\Models\Demande;
use App\Models\User;

class DemandePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Demande $demande): bool
    {
        if ($user->isEtudiant()) {
            return $demande->etudiant_id === $user->id;
        }
        
        if ($user->isEnseignant()) {
            return $demande->enseignant_id === $user->id;
        }
        
        return $user->isScolarite() || $user->isDirecteurAcademique();
    }

    public function create(User $user): bool
    {
        return $user->isEtudiant();
    }

    public function update(User $user, Demande $demande): bool
    {
        return false;
    }

    public function delete(User $user, Demande $demande): bool
    {
        return false;
    }

    public function updateStatut(User $user, Demande $demande): bool
    {
        if ($user->isScolarite() && $demande->statut->value === 'recevable') {
            return true;
        }
        
        if ($user->isEnseignant() && $demande->statut->value === 'en_cours' && $demande->enseignant_id === $user->id) {
            return true;
        }
        
        return false;
    }

    public function assignEnseignant(User $user, Demande $demande): bool
    {
        return $user->isDirecteurAcademique();
    }

    public function transmettreScolarite(User $user, Demande $demande): bool
    {
        return $user->isDirecteurAcademique() && in_array($demande->statut->value, ['validee', 'rejetee']);
    }

    public function corrigerNote(User $user, Demande $demande): bool
    {
        return $user->isScolarite() && $demande->statut->value === 'validee';
    }
}
