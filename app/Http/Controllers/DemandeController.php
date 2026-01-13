<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Historique;
use App\Models\User;
use App\Enums\StatutDemande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemandeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isEtudiant()) {
            $demandes = $user->demandes()->with(['matiere', 'historiques'])->latest()->get();
            return view('demandes.index', compact('demandes'));
        } elseif ($user->isDirecteurAcademique()) {
            // Vue spéciale pour le DA
            $demandes_a_imputer = Demande::where('statut', 'en_cours')
                ->whereNull('enseignant_id')
                ->with(['etudiant', 'matiere.enseignants'])->get();
                
            $demandes_en_cours = Demande::where('statut', 'en_cours')
                ->whereNotNull('enseignant_id')
                ->with(['etudiant', 'matiere', 'enseignant'])->get();
                
            $demandes_traitees = Demande::whereIn('statut', ['validee', 'rejetee'])
                ->with(['etudiant', 'matiere', 'enseignant'])->get();
                
            return view('demandes.da-gestion', compact('demandes_a_imputer', 'demandes_en_cours', 'demandes_traitees'));
        } elseif ($user->isEnseignant()) {
            $demandes = Demande::where('enseignant_id', $user->id)
                ->with(['etudiant', 'matiere', 'historiques'])->latest()->get();
            return view('demandes.index', compact('demandes'));
        } else {
            $demandes = Demande::with(['etudiant', 'matiere', 'enseignant', 'historiques'])->latest()->get();
            return view('demandes.index', compact('demandes'));
        }
    }

    public function create()
    {
        $user = Auth::user();
        
        if (!$user->isEtudiant()) {
            abort(403);
        }
        
        $matieres = Matiere::where('filiere_id', $user->filiere_id)->get();
        $notes = Note::where('etudiant_id', $user->id)->with('matiere')->get();
        
        return view('demandes.create', compact('matieres', 'notes'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isEtudiant()) {
            abort(403);
        }
        
        $request->validate([
            'objet' => 'required|string|max:255',
            'motif' => 'required|string',
            'justification' => 'required|string',
            'matiere_id' => 'required|exists:matieres,id',
            'note_concernee' => 'required|numeric|min:0|max:20'
        ]);
        
        $demande = Demande::create([
            'objet' => $request->objet,
            'motif' => $request->motif,
            'justification' => $request->justification,
            'etudiant_id' => $user->id,
            'matiere_id' => $request->matiere_id,
            'note_concernee' => $request->note_concernee,
            'statut' => StatutDemande::RECEVABLE
        ]);
        
        Historique::create([
            'demande_id' => $demande->id,
            'ancien_statut' => null,
            'nouveau_statut' => StatutDemande::RECEVABLE,
            'commentaire' => 'Demande créée par l\'étudiant',
            'user_id' => $user->id
        ]);
        
        return redirect()->route('demandes.index')->with('success', 'Demande créée avec succès');
    }

    public function show(Demande $demande)
    {
        $user = Auth::user();
        
        if ($user->isEtudiant() && $demande->etudiant_id !== $user->id) {
            abort(403);
        }
        
        if ($user->isEnseignant() && $demande->enseignant_id !== $user->id) {
            abort(403);
        }
        
        $demande->load(['etudiant', 'matiere', 'enseignant', 'historiques.user']);
        
        return view('demandes.show', compact('demande'));
    }

    public function assignEnseignant(Request $request, Demande $demande)
    {
        $user = Auth::user();
        
        if (!$user->isDirecteurAcademique()) {
            abort(403, 'Action non autorisée');
        }
        
        $request->validate([
            'enseignant_id' => 'required|exists:users,id',
            'commentaire' => 'nullable|string'
        ]);
        
        $demande->update(['enseignant_id' => $request->enseignant_id]);
        
        Historique::create([
            'demande_id' => $demande->id,
            'ancien_statut' => $demande->statut,
            'nouveau_statut' => $demande->statut,
            'commentaire' => 'Demande assignée à ' . User::find($request->enseignant_id)->name . '. ' . $request->commentaire,
            'user_id' => $user->id
        ]);
        
        return redirect()->back()->with('success', 'Demande assignée avec succès');
    }

    public function transmettreScolarite(Request $request, Demande $demande)
    {
        $user = Auth::user();
        
        if (!$user->isDirecteurAcademique()) {
            abort(403, 'Action non autorisée');
        }
        
        if (!in_array($demande->statut->value, ['validee', 'rejetee'])) {
            return redirect()->back()->with('error', 'Cette demande n\'est pas encore traitée');
        }
        
        Historique::create([
            'demande_id' => $demande->id,
            'ancien_statut' => $demande->statut,
            'nouveau_statut' => $demande->statut,
            'commentaire' => 'Décision transmise à la scolarité par le DA',
            'user_id' => $user->id
        ]);
        
        return redirect()->back()->with('success', 'Décision transmise à la scolarité avec succès');
    }

    public function corrigerNote(Request $request, Demande $demande)
    {
        $user = Auth::user();
        
        if (!$user->isScolarite()) {
            abort(403, 'Action non autorisée');
        }
        
        if ($demande->statut->value !== 'validee') {
            return redirect()->back()->with('error', 'Cette demande n\'est pas validée');
        }
        
        // Extraire la note depuis l'historique
        $dernierHistorique = $demande->historiques->where('nouveau_statut', 'validee')->last();
        $noteACorreger = null;
        if ($dernierHistorique && strpos($dernierHistorique->commentaire, '[Note à corriger:') !== false) {
            if (preg_match('/\[Note à corriger: ([0-9.]+)\/20\]/', $dernierHistorique->commentaire, $matches)) {
                $noteACorreger = $matches[1];
            }
        }
        
        if (!$noteACorreger) {
            return redirect()->back()->with('error', 'Aucune note à corriger trouvée');
        }
        
        $note = Note::where('etudiant_id', $demande->etudiant_id)
            ->where('matiere_id', $demande->matiere_id)
            ->first();
        
        if ($note) {
            $ancienneNote = $note->valeur;
            $note->update(['valeur' => $noteACorreger]);
            
            Historique::create([
                'demande_id' => $demande->id,
                'ancien_statut' => $demande->statut,
                'nouveau_statut' => $demande->statut,
                'commentaire' => "Note corrigée par la scolarité : {$ancienneNote}/20 → {$noteACorreger}/20",
                'user_id' => $user->id
            ]);
            
            return redirect()->back()->with('success', 'Note corrigée avec succès');
        }
        
        return redirect()->back()->with('error', 'Note non trouvée');
    }

    public function updateStatut(Request $request, Demande $demande)
    {
        $user = Auth::user();
        $ancienStatut = $demande->statut;
        
        // Vérifier les permissions selon le rôle
        if ($user->isScolarite() && $demande->statut->value !== 'recevable') {
            abort(403, 'Action non autorisée');
        }
        
        if ($user->isEnseignant() && ($demande->statut->value !== 'en_cours' || $demande->enseignant_id !== $user->id)) {
            abort(403, 'Action non autorisée');
        }
        
        $request->validate([
            'statut' => 'required|in:recevable,non_recevable,en_cours,validee,rejetee',
            'commentaire' => 'nullable|string',
            'nouvelle_note' => 'required_if:statut,validee|nullable|numeric|min:0|max:20'
        ]);
        
        // Quand la scolarité transmet au DA, pas d'assignation automatique
        if ($request->statut === 'en_cours' && !$demande->enseignant_id && $user->isScolarite()) {
            // Le DA doit imputer manuellement
        }
        
        $demande->update(['statut' => $request->statut]);
        
        // L'enseignant indique la note à corriger, mais ne la modifie pas directement
        // La scolarité appliquera la correction après transmission du DA
        if ($request->statut === 'validee' && $user->isEnseignant() && $request->nouvelle_note) {
            // Stocker la note à corriger dans l'historique pour la scolarité
            $commentaire_avec_note = $request->commentaire . ' [Note à corriger: ' . $request->nouvelle_note . '/20]';
        } else {
            $commentaire_avec_note = $request->commentaire;
        }
        
        Historique::create([
            'demande_id' => $demande->id,
            'ancien_statut' => $ancienStatut,
            'nouveau_statut' => StatutDemande::from($request->statut),
            'commentaire' => $commentaire_avec_note,
            'user_id' => $user->id
        ]);
        
        return redirect()->back()->with('success', 'Statut mis à jour avec succès');
    }
}
