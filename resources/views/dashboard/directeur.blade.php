<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-user-shield mr-2 text-purple-600"></i>
            Tableau de bord - Directeur Académique
        </h2>
    </x-slot>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full mr-4">
                    <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total demandes</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['total_demandes'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full mr-4">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600 text-sm font-medium">Étudiants</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['total_etudiants'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full mr-4">
                    <i class="fas fa-chalkboard-teacher text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600 text-sm font-medium">Enseignants</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['total_enseignants'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500">
            <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-full mr-4">
                    <i class="fas fa-calendar-alt text-orange-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600 text-sm font-medium">Ce mois</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['demandes_mois'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Demandes à assigner (DA uniquement) -->
    <div class="bg-white rounded-xl shadow-lg mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-user-plus mr-2 text-purple-500"></i>
                Demandes à assigner ({{ $demandes_a_assigner->count() }})
            </h3>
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
                    @forelse($demandes_a_assigner as $demande)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $demande->etudiant->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $demande->matiere->nom }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $demande->note_concernee }}/20
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $demande->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('demandes.show', $demande) }}" class="text-purple-600 hover:text-purple-800 font-medium">
                                    <i class="fas fa-user-plus"></i> Assigner
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-check-circle text-4xl mb-4 text-gray-300"></i>
                                <p>Aucune demande en attente d'assignation</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Répartition par statut -->
    <div class="bg-white rounded-xl shadow-lg mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-chart-pie mr-2 text-blue-500"></i>
                Répartition des demandes par statut
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($demandes_par_statut as $statut)
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-2xl font-bold text-gray-900">{{ $statut->count }}</div>
                        <div class="text-sm text-gray-600 capitalize">{{ str_replace('_', ' ', $statut->statut->value) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Demandes récentes -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-list mr-2 text-blue-500"></i>
                Demandes récentes
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Étudiant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Matière</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Enseignant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Note</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($demandes_recentes as $demande)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $demande->etudiant->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $demande->matiere->nom }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $demande->enseignant->name ?? 'Non assigné' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $demande->note_concernee }}/20
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full
                                    @if($demande->statut->value === 'validee') bg-green-100 text-green-800
                                    @elseif($demande->statut->value === 'rejetee') bg-red-100 text-red-800
                                    @elseif($demande->statut->value === 'en_cours') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $demande->statut->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $demande->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('demandes.show', $demande) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                                <p>Aucune demande trouvée</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>