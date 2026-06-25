<div>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-orange-600 to-orange-800 px-6 py-8">
                    <h1 class="text-3xl font-bold text-white">Publier une offre d'emploi</h1>
                    <p class="text-orange-100 mt-2">Créez une nouvelle opportunité pour les candidats</p>
                </div>

                <form wire:submit.prevent="save" class="p-6">
                    @csrf
                    
                    @if(session()->has('message'))
                        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
                            {{ session('message') }}
                        </div>
                    @endif

                    <!-- Informations principales -->
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Informations générales</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Titre du poste *</label>
                                <input type="text" wire:model="titre" 
                                       class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                                       placeholder="Ex: Chauffeur Poids Lourd">
                                @error('titre') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Lieu *</label>
                                <input type="text" wire:model="lieu" 
                                       class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                                       placeholder="Ex: Lubumbashi">
                                @error('lieu') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Type de contrat *</label>
                                <select wire:model="type_contrat" 
                                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                    <option value="">Sélectionnez</option>
                                    <option value="CDI">CDI - Contrat à durée indéterminée</option>
                                    <option value="CDD">CDD - Contrat à durée déterminée</option>
                                    <option value="Stage">Stage</option>
                                    <option value="Freelance">Freelance</option>
                                </select>
                                @error('type_contrat') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Description du poste *</h2>
                        <textarea wire:model="description" rows="8" 
                                  class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                                  placeholder="Décrivez les missions, responsabilités et conditions du poste..."></textarea>
                        @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Compétences requises -->
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Compétences requises</h2>
                        <div class="flex gap-2 mb-3">
                            <input type="text" wire:model="newCompetence" 
                                   placeholder="Ajouter une compétence"
                                   class="flex-1 rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                            <button type="button" wire:click="addCompetence" 
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                Ajouter
                            </button>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($competences_requises as $index => $competence)
                                <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">
                                    {{ $competence }}
                                    <button type="button" wire:click="removeCompetence({{ $index }})" class="ml-2 text-red-500 hover:text-red-700">
                                        ✕
                                    </button>
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Qualifications -->
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Qualifications</h2>
                        <div class="flex gap-2 mb-3">
                            <input type="text" wire:model="newQualification" 
                                   placeholder="Ajouter une qualification (diplôme, formation...)"
                                   class="flex-1 rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                            <button type="button" wire:click="addQualification" 
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                Ajouter
                            </button>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($qualifications as $index => $qualification)
                                <span class="inline-flex items-center px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm">
                                    {{ $qualification }}
                                    <button type="button" wire:click="removeQualification({{ $index }})" class="ml-2 text-red-500 hover:text-red-700">
                                        ✕
                                    </button>
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Date limite -->
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Date limite de candidature *</h2>
                        <input type="date" wire:model="date_limite" 
                               class="w-full md:w-1/2 rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                               min="{{ date('Y-m-d') }}">
                        @error('date_limite') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Boutons -->
                    <div class="flex justify-between items-center pt-4 border-t">
                        <a href="{{ route('recruteur.offres') }}" 
                           class="text-gray-600 hover:text-gray-800">
                            Annuler
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium">
                            Publier l'offre
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>