<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-orange-600 to-orange-800 rounded-lg shadow-lg mb-8">
                <div class="px-6 py-8 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-white">Mes offres</h1>
                        <p class="text-orange-100 mt-2">Gérez vos offres d'emploi publiées</p>
                    </div>
                    <a href="{{ route('recruteur.publier-offre') }}" 
                       class="px-4 py-2 bg-white text-orange-600 rounded-lg hover:bg-gray-100 transition font-medium">
                        + Publier une offre
                    </a>
                </div>
            </div>

            <!-- Filtres -->
            <div class="bg-white rounded-lg shadow-md mb-6 p-4">
                <div class="flex gap-4">
                    <input type="text" wire:model.live="search" 
                           placeholder="Rechercher une offre..."
                           class="flex-1 rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                    <select wire:model.live="statut" 
                            class="rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Tous les statuts</option>
                        <option value="active">Active</option>
                        <option value="fermee">Fermée</option>
                        <option value="expiree">Expirée</option>
                    </select>
                </div>
            </div>

            <!-- Liste des offres -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                @if($offres->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lieu</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Candidatures</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($offres as $offre)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">{{ $offre->titre }}</div>
                                        <div class="text-xs text-gray-500">{{ $offre->created_at->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm">{{ $offre->type_contrat }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $offre->lieu }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="{{ route('recruteur.candidatures', $offre) }}" class="text-blue-600 hover:text-blue-800">
                                            {{ $offre->candidatures_count ?? 0 }} candidature(s)
                                        </a>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $badgeClass = match($offre->statut) {
                                                'active' => 'bg-green-100 text-green-800',
                                                'fermee' => 'bg-red-100 text-red-800',
                                                'expiree' => 'bg-gray-100 text-gray-800',
                                                default => 'bg-gray-100 text-gray-800',
                                            };
                                        @endphp
                                        <span class="px-2 py-1 text-xs rounded-full {{ $badgeClass }}">{{ $offre->statut }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('candidat.offres.detail', $offre) }}" class="text-blue-600 hover:text-blue-800">Voir</a>
                                            <button wire:click="deleteOffre({{ $offre->id }})" class="text-red-600 hover:text-red-800" 
                                                    onclick="return confirm('Supprimer cette offre ?')">Supprimer</button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4">
                        {{ $offres->links() }}
                    </div>
                @else
                    <div class="p-12 text-center">
                        <p class="text-gray-500">Vous n'avez pas encore publié d'offre.</p>
                        <a href="{{ route('recruteur.publier-offre') }}" class="mt-2 inline-block text-blue-600 hover:text-blue-800">
                            Publier ma première offre
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>