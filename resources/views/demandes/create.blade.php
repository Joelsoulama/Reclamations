<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-plus-circle mr-2 text-green-600"></i>
            Nouvelle demande de réclamation
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-xl">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-edit mr-2 text-blue-600"></i>
                    Formulaire de réclamation de note
                </h3>
                <p class="mt-1 text-sm text-gray-700">Veuillez remplir tous les champs obligatoires pour soumettre votre demande.</p>
            </div>

            <form method="POST" action="{{ route('demandes.store') }}" class="p-6 space-y-6">
                @csrf

                <!-- Objet -->
                <div>
                    <label for="objet" class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-tag mr-1 text-blue-500"></i>
                        Objet de la demande <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="objet" id="objet" value="{{ old('objet', 'Réclamation de note') }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 bg-white text-gray-900 @error('objet') border-red-500 @enderror">
                    @error('objet')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Matière -->
                <div>
                    <label for="matiere_id" class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-book mr-1 text-green-500"></i>
                        Matière concernée <span class="text-red-500">*</span>
                    </label>
                    <select name="matiere_id" id="matiere_id" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 bg-white text-gray-900 @error('matiere_id') border-red-500 @enderror">
                        <option value="">— Sélectionnez une matière —</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                {{ $matiere->nom }} ({{ $matiere->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('matiere_id')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Note concernée -->
                <div>
                    <label for="note_concernee" class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-star mr-1 text-yellow-500"></i>
                        Note concernée <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="note_concernee" id="note_concernee" step="0.01" min="0" max="20" value="{{ old('note_concernee') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 bg-white text-gray-900 @error('note_concernee') border-red-500 @enderror"
                           placeholder="Ex: 12.50">
                    @error('note_concernee')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Motif -->
                <div>
                    <label for="motif" class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-question-circle mr-1 text-purple-500"></i>
                        Motif de la réclamation <span class="text-red-500">*</span>
                    </label>
                    <textarea name="motif" id="motif" rows="4" 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 bg-white text-gray-900 @error('motif') border-red-500 @enderror"
                              placeholder="Décrivez brièvement le motif de votre réclamation...">{{ old('motif') }}</textarea>
                    @error('motif')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Justification -->
                <div>
                    <label for="justification" class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-align-left mr-1 text-indigo-500"></i>
                        Justification détaillée <span class="text-red-500">*</span>
                    </label>
                    <textarea name="justification" id="justification" rows="6" 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 bg-white text-gray-900 @error('justification') border-red-500 @enderror"
                              placeholder="Fournissez une justification détaillée de votre demande...">{{ old('justification') }}</textarea>
                    @error('justification')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Mes notes actuelles -->
                @if($notes->count() > 0)
                <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-lg p-6 border border-gray-200">
                    <h4 class="text-sm font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-chart-line mr-2 text-blue-500"></i>
                        Vos notes actuelles :
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($notes as $note)
                            <div class="flex justify-between items-center p-3 bg-white rounded-lg border shadow-sm">
                                <span class="text-sm text-gray-800 font-medium">{{ $note->matiere->nom }}</span>
                                <span class="text-sm font-bold text-gray-900 bg-blue-100 px-2 py-1 rounded">{{ $note->valeur }}/20</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Boutons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transform hover:scale-105 transition duration-200 shadow-lg">
                        <i class="fas fa-times mr-2"></i>
                        Annuler
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-blue-800 transform hover:scale-105 transition duration-200 shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Soumettre la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>