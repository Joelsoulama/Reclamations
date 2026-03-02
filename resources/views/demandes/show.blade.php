<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-eye mr-2 text-blue-600"></i>
            Détails de la demande
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Informations principales -->
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $demande->objet }}</h3>
                    <span class="px-3 py-1 text-sm font-semibold rounded-full
                        @if($demande->statut->value === 'validee') bg-green-100 text-green-800
                        @elseif($demande->statut->value === 'rejetee') bg-red-100 text-red-800
                        @elseif($demande->statut->value === 'en_cours') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ $demande->statut->label() }}
                    </span>
                </div>
            </div>

            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Étudiant</label>
                        <p class="text-gray-900">{{ $demande->etudiant->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Matière</label>
                        <p class="text-gray-900">{{ $demande->matiere->nom }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Note concernée</label>
                        <p class="text-gray-900">{{ $demande->note_concernee }}/20</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date de création</label>
                        <p class="text-gray-900">{{ $demande->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    @if(Auth::user()->isEtudiant() && $demande->statut->value === 'validee')
                        @php
                            $noteActuelle = \App\Models\Note::where('etudiant_id', $demande->etudiant_id)
                                ->where('matiere_id', $demande->matiere_id)
                                ->first();
                        @endphp
                        @if($noteActuelle && $noteActuelle->valeur != $demande->note_concernee)
                            <div class="md:col-span-2">
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                        <div>
                                            <p class="text-green-800 font-medium">Note corrigée !</p>
                                            <p class="text-sm text-green-600">
                                                Ancienne note : {{ $demande->note_concernee }}/20 → 
                                                <strong>Nouvelle note : {{ $noteActuelle->valeur }}/20</strong>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Motif</label>
                    <p class="text-gray-900 bg-gray-50 p-3 rounded-lg">{{ $demande->motif }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Justification</label>
                    <p class="text-gray-900 bg-gray-50 p-3 rounded-lg">{{ $demande->justification }}</p>
                </div>
            </div>
        </div>

        <!-- Historique -->
        @if($demande->historiques->count() > 0)
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-history mr-2 text-blue-500"></i>
                    Historique
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($demande->historiques as $historique)
                        <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-circle text-gray-400 text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center space-x-2">
                                    <span class="font-medium text-gray-900">{{ $historique->user->name }}</span>
                                    <span class="text-sm text-gray-500">{{ $historique->created_at->format('d/m/Y à H:i') }}</span>
                                </div>
                                <p class="text-sm text-gray-700 mt-1">
                                    Changement de statut : 
                                    @if($historique->ancien_statut)
                                        <span class="font-medium">{{ $historique->ancien_statut->label() }}</span> → 
                                    @endif
                                    <span class="font-medium">{{ $historique->nouveau_statut->label() }}</span>
                                </p>
                                @if($historique->commentaire)
                                    <p class="text-sm text-gray-600 mt-1 italic">{{ $historique->commentaire }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Actions -->
        @if(Auth::user()->isScolarite() && $demande->statut->value === 'recevable')
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Actions Scolarité</h3>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('demandes.update-statut', $demande) }}">
                    @csrf
                    @method('PATCH')
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Décision</label>
                            <select name="statut" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="en_cours">Transmettre au DA (En cours)</option>
                                <option value="non_recevable">Rejeter (Non recevable)</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire</label>
                            <textarea name="commentaire" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Motif de la décision..."></textarea>
                        </div>
                        
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Valider la décision
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @elseif(Auth::user()->isDirecteurAcademique() && $demande->statut->value === 'en_cours')
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Actions Directeur Académique</h3>
            </div>
            <div class="p-6">
                @if(!$demande->enseignant_id)
                    <form method="POST" action="{{ route('demandes.assign-enseignant', $demande) }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Assigner à l'enseignant</label>
                                <select name="enseignant_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                                    <option value="">Sélectionner un enseignant</option>
                                    @foreach($demande->matiere->enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}">{{ $enseignant->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire</label>
                                <textarea name="commentaire" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Instructions pour l'enseignant..."></textarea>
                            </div>
                            
                            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                                Assigner la demande
                            </button>
                        </div>
                    </form>
                @else
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <p class="text-blue-800">
                            <i class="fas fa-info-circle mr-2"></i>
                            Cette demande est déjà assignée à <strong>{{ $demande->enseignant->name }}</strong>
                        </p>
                        <p class="text-sm text-blue-600 mt-2">En attente de la décision de l'enseignant.</p>
                    </div>
                @endif
            </div>
        </div>
        @elseif(Auth::user()->isEnseignant() && $demande->statut->value === 'en_cours' && $demande->enseignant_id === Auth::id())
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Actions Enseignant</h3>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('demandes.update-statut', $demande) }}">
                    @csrf
                    @method('PATCH')
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Décision</label>
                            <select name="statut" class="w-full px-3 py-2 border border-gray-300 rounded-lg" onchange="toggleNouvelleNote(this)">
                                <option value="validee">Valider la réclamation</option>
                                <option value="rejetee">Rejeter la réclamation</option>
                            </select>
                        </div>
                        
                        <div id="nouvelle_note_div" class="">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Note à corriger <span class="text-red-500">*</span></label>
                            <input type="number" id="nouvelle_note_input" name="nouvelle_note" step="0.01" min="0" max="20" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="{{ $demande->note_concernee }}" required>
                            <p class="text-xs text-gray-500 mt-1">Note actuelle : {{ $demande->note_concernee }}/20</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire</label>
                            <textarea name="commentaire" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Justification de votre décision..."></textarea>
                        </div>
                        
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Valider la décision
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @elseif(Auth::user()->isScolarite() && in_array($demande->statut->value, ['validee', 'rejetee']))
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Actions Scolarité</h3>
            </div>
            <div class="p-6">
                @if($demande->statut->value === 'validee')
                    <div class="bg-green-50 p-4 rounded-lg mb-4">
                        <p class="text-green-800 font-medium">
                            <i class="fas fa-check-circle mr-2"></i>
                            Demande validée - Correction de note disponible
                        </p>
                    </div>
                    
                    <form method="POST" action="{{ route('demandes.corriger-note', $demande) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <i class="fas fa-edit mr-2"></i>
                            Appliquer la correction de note
                        </button>
                    </form>
                @else
                    <div class="bg-red-50 p-4 rounded-lg">
                        <p class="text-red-800">
                            <i class="fas fa-times-circle mr-2"></i>
                            Demande rejetée - Aucune correction nécessaire
                        </p>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Retour -->
        <div class="text-center">
            <a href="{{ route('demandes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour à la liste
            </a>
        </div>
    </div>

    <script>
        function toggleNouvelleNote(select) {
            const nouvelleNoteDiv = document.getElementById('nouvelle_note_div');
            const nouvelleNoteInput = document.getElementById('nouvelle_note_input');
            if (select.value === 'validee') {
                nouvelleNoteDiv.classList.remove('hidden');
                nouvelleNoteInput.required = true;
            } else {
                nouvelleNoteDiv.classList.add('hidden');
                nouvelleNoteInput.required = false;
            }
        }
    </script>
</x-app-layout>