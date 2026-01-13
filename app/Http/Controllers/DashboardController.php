<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\User;
use App\Enums\StatutDemande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isEtudiant()) {
            return $this->etudiantDashboard($user);
        } elseif ($user->isEnseignant()) {
            return $this->enseignantDashboard($user);
        } elseif ($user->isScolarite()) {
            return $this->scolariteDashboard();
        } elseif ($user->isDirecteurAcademique()) {
            return $this->directeurDashboard();
        }
        
        abort(403);
    }
    
    private function etudiantDashboard($user)
    {
        $stats = [
            'total_demandes' => $user->demandes()->count(),
            'en_cours' => $user->demandes()->where('statut', StatutDemande::EN_COURS)->count(),
            'validees' => $user->demandes()->where('statut', StatutDemande::VALIDEE)->count(),
            'rejetees' => $user->demandes()->where('statut', StatutDemande::REJETEE)->count(),
        ];
        
        $demandes_recentes = $user->demandes()->with('matiere')->latest()->take(5)->get();
        
        return view('dashboard.etudiant', compact('stats', 'demandes_recentes'));
    }
    
    private function enseignantDashboard($user)
    {
        $stats = [
            'demandes_assignees' => Demande::where('enseignant_id', $user->id)->count(),
            'en_attente' => Demande::where('enseignant_id', $user->id)
                ->where('statut', StatutDemande::EN_COURS)->count(),
            'traitees' => Demande::where('enseignant_id', $user->id)
                ->whereIn('statut', [StatutDemande::VALIDEE, StatutDemande::REJETEE])->count(),
        ];
        
        $demandes_recentes = Demande::where('enseignant_id', $user->id)
            ->with(['etudiant', 'matiere'])->latest()->take(5)->get();
        
        return view('dashboard.enseignant', compact('stats', 'demandes_recentes'));
    }
    
    private function scolariteDashboard()
    {
        $stats = [
            'total_demandes' => Demande::count(),
            'recevables' => Demande::where('statut', StatutDemande::RECEVABLE)->count(),
            'non_recevables' => Demande::where('statut', StatutDemande::NON_RECEVABLE)->count(),
            'en_cours' => Demande::where('statut', StatutDemande::EN_COURS)->count(),
        ];
        
        $demandes_recentes = Demande::with(['etudiant', 'matiere'])->latest()->take(10)->get();
        
        return view('dashboard.scolarite', compact('stats', 'demandes_recentes'));
    }
    
    private function directeurDashboard()
    {
        $stats = [
            'total_demandes' => Demande::count(),
            'total_etudiants' => User::where('role', 'etudiant')->count(),
            'total_enseignants' => User::where('role', 'enseignant')->count(),
            'demandes_mois' => Demande::whereMonth('created_at', now()->month)->count(),
        ];
        
        $demandes_par_statut = Demande::selectRaw('statut, COUNT(*) as count')
            ->groupBy('statut')->get();
        
        $demandes_recentes = Demande::with(['etudiant', 'matiere', 'enseignant'])
            ->latest()->take(10)->get();
        
        // Demandes en attente d'assignation (pour le DA)
        $demandes_a_assigner = Demande::where('statut', 'en_cours')
            ->whereNull('enseignant_id')
            ->with(['etudiant', 'matiere'])
            ->get();
        
        return view('dashboard.directeur', compact('stats', 'demandes_par_statut', 'demandes_recentes', 'demandes_a_assigner'));
    }
}
