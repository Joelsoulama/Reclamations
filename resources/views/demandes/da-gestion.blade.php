<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-tasks mr-2 text-purple-600"></i>
            Gestion des demandes - Directeur Académique
        </h2>
    </x-slot>

    <!-- Demandes à imputer -->
    <div class="bg-white rounded-xl shadow-lg mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-red-50">
            <h3 class="text-lg font-semibold text-red-800 flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Demandes à imputer ({{ $demandes_a_imputer->count() }})
            </h3>
            <p class="text-sm text-red-600 mt-1">Ces demandes nécessitent votre assignation à un enseignant</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Étudiant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Matière</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Note</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($demandes_a_imputer as $demande)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $demande->etudiant->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $demande->matiere->nom }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $demande->note_concernee }}/20</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $demande->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <form method="POST" action="{{ route('demandes.assign-enseignant', $demande) }}" class="inline-flex items-center space-x-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="enseignant_id" class="px-2 py-1 border border-gray-300 rounded text-xs" required>
                                        <option value="">Choisir enseignant</option>
                                        @foreach($demande->matiere->enseignants as $enseignant)
                                            <option value="{{ $enseignant->id }}">{{ $enseignant->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1 bg-purple-600 text-white text-xs rounded hover:bg-purple-700">
                                        Imputer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-check-circle text-4xl mb-4 text-green-300"></i>
                                <p>Toutes les demandes sont imputées</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Demandes en cours de traitement -->
    <div class="bg-white rounded-xl shadow-lg mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-yellow-50">
            <h3 class="text-lg font-semibold text-yellow-800 flex items-center">
                <i class="fas fa-clock mr-2"></i>
                Demandes en cours de traitement ({{ $demandes_en_cours->count() }})
            </h3>
            <p class="text-sm text-yellow-600 mt-1">Demandes assignées aux enseignants, en attente de décision</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Étudiant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Matière</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Enseignant assigné</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Note</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date assignation</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($demandes_en_cours as $demande)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $demande->etudiant->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $demande->matiere->nom }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $demande->enseignant->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $demande->note_concernee }}/20</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $demande->updated_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('demandes.show', $demande) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye"></i> Suivre
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <p>Aucune demande en cours de traitement</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Demandes traitées à transmettre -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200 bg-green-50">
            <h3 class="text-lg font-semibold text-green-800 flex items-center">
                <i class="fas fa-paper-plane mr-2"></i>
                Demandes traitées à transmettre ({{ $demandes_traitees->count() }})
            </h3>
            <p class="text-sm text-green-600 mt-1">Demandes validées/rejetées par les enseignants, à transmettre à la scolarité</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Étudiant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Matière</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Enseignant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Décision</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($demandes_traitees as $demande)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $demande->etudiant->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $demande->matiere->nom }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $demande->enseignant->name }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                    @if($demande->statut->value === 'validee') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ $demande->statut->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $demande->updated_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <form method="POST" action="{{ route('demandes.transmettre-scolarite', $demande) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                                        Transmettre
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <p>Aucune demande à transmettre</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>