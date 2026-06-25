<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-gradient-to-r from-orange-600 to-orange-800 rounded-lg shadow-lg mb-8">
                <div class="px-6 py-8">
                    <h1 class="text-3xl font-bold text-white">Gestion des candidatures</h1>
                    <p class="text-orange-100 mt-2">Consultez et gérez toutes les candidatures reçues</p>
                </div>
            </div>

            <!-- Filtres -->
            <div class="bg-white rounded-lg shadow-md mb-8">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Offre</label>
                            <select wire:model.live="offre_id" 
                                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                <option value="">Toutes les offres</option>
                                @foreach($offres as $offre)
                                    <option value="{{ $offre->id }}">{{ $offre->titre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                            <select wire:model.live="statut" 
                                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                <option value="">Tous les statuts</option>
                                <option value="reçue">📥 Reçue</option>
                                <option value="en_cours">🔄 En cours</option>
                                <option value="entretien">📅 Entretien</option>
                                <option value="acceptée">✅ Acceptée</option>
                                <option value="refusée">❌ Refusée</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button wire:click="$set('offre_id', null)" 
                                    wire:click="$set('statut', '')"
                                    class="w-full px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                                Réinitialiser
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow-md p-4 text-center">
                    <div class="text-2xl font-bold text-gray-800">{{ $candidatures->total() }}</div>
                    <div class="text-sm text-gray-500">Total</div>
                </div>
                <div class="bg-yellow-50 rounded-lg shadow-md p-4 text-center">
                    <div class="text-2xl font-bold text-yellow-600">
                        {{ $candidatures->where('statut', 'reçue')->count() }}
                    </div>
                    <div class="text-sm text-yellow-600">Reçues</div>
                </div>
                <div class="bg-blue-50 rounded-lg shadow-md p-4 text-center">
                    <div class="text-2xl font-bold text-blue-600">
                        {{ $candidatures->where('statut', 'en_cours')->count() }}
                    </div>
                    <div class="text-sm text-blue-600">En cours</div>
                </div>
                <div class="bg-purple-50 rounded-lg shadow-md p-4 text-center">
                    <div class="text-2xl font-bold text-purple-600">
                        {{ $candidatures->where('statut', 'entretien')->count() }}
                    </div>
                    <div class="text-sm text-purple-600">Entretiens</div>
                </div>
                <div class="bg-green-50 rounded-lg shadow-md p-4 text-center">
                    <div class="text-2xl font-bold text-green-600">
                        {{ $candidatures->where('statut', 'acceptée')->count() }}
                    </div>
                    <div class="text-sm text-green-600">Acceptées</div>
                </div>
            </div>

            <!-- Message flash -->
            @if(session()->has('message'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
                    {{ session('message') }}
                </div>
            @endif

            <!-- Liste des candidatures -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                @if(count($candidatures) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Candidat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Offre</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date de postulation</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($candidatures as $candidature)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $candidature->candidat->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $candidature->email }}</div>
                                                <div class="text-sm text-gray-500">{{ $candidature->telephone }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ $candidature->offre->titre }}</div>
                                        <div class="text-xs text-gray-500">{{ $candidature->offre->type_contrat }} - {{ $candidature->offre->lieu }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $candidature->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $badgeClass = match($candidature->statut) {
                                                'reçue' => 'bg-yellow-100 text-yellow-800',
                                                'en_cours' => 'bg-blue-100 text-blue-800',
                                                'entretien' => 'bg-purple-100 text-purple-800',
                                                'acceptée' => 'bg-green-100 text-green-800',
                                                'refusée' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800',
                                            };
                                            $statutText = match($candidature->statut) {
                                                'reçue' => '📥 Reçue',
                                                'en_cours' => '🔄 En cours',
                                                'entretien' => '📅 Entretien',
                                                'acceptée' => '✅ Acceptée',
                                                'refusée' => '❌ Refusée',
                                                default => $candidature->statut,
                                            };
                                        @endphp
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $badgeClass }}">
                                            {{ $statutText }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium">
                                        <div class="flex flex-wrap gap-2">
                                            <!-- Voir CV -->
                                            <a href="{{ asset('storage/' . $candidature->cv_path) }}" target="_blank" 
                                               class="text-blue-600 hover:text-blue-900 text-sm">
                                                📄 CV
                                            </a>
                                            
                                            <!-- Voir lettre de motivation -->
                                            <button type="button" onclick="showMotivation({{ $candidature->id }})" 
                                                    class="text-green-600 hover:text-green-900 text-sm">
                                                📝 Motivation
                                            </button>
                                            
                                            <!-- Changer statut -->
                                            <select wire:change="updateStatut({{ $candidature->id }}, $event.target.value)"
                                                    class="text-sm border-gray-300 rounded-md focus:border-orange-500 focus:ring-orange-500">
                                                <option value="">Changer statut</option>
                                                <option value="reçue" {{ $candidature->statut == 'reçue' ? 'selected' : '' }}>📥 Reçue</option>
                                                <option value="en_cours" {{ $candidature->statut == 'en_cours' ? 'selected' : '' }}>🔄 En cours</option>
                                                <option value="entretien" {{ $candidature->statut == 'entretien' ? 'selected' : '' }}>📅 Entretien</option>
                                                <option value="acceptée" {{ $candidature->statut == 'acceptée' ? 'selected' : '' }}>✅ Acceptée</option>
                                                <option value="refusée" {{ $candidature->statut == 'refusée' ? 'selected' : '' }}>❌ Refusée</option>
                                            </select>
                                            
                                            <!-- Programmer entretien -->
                                            @if($candidature->statut == 'entretien' && !$candidature->date_entretien)
                                            <button type="button" onclick="showSchedule({{ $candidature->id }})" 
                                                    class="text-purple-600 hover:text-purple-900 text-sm">
                                                📅 Programmer
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Lettre de motivation -->
                                <div id="motivation-{{ $candidature->id }}" class="hidden fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeMotivation({{ $candidature->id }})"></div>
                                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                <div class="sm:flex sm:items-start">
                                                    <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                                                            Lettre de motivation - {{ $candidature->candidat->name }}
                                                        </h3>
                                                        <div class="mt-2 p-4 bg-gray-50 rounded-lg max-h-96 overflow-y-auto">
                                                            <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $candidature->lettre_motivation }}</p>
                                                        </div>
                                                        @if($candidature->experiences && count($candidature->experiences) > 0)
                                                        <div class="mt-4">
                                                            <h4 class="font-semibold text-gray-900">Expériences :</h4>
                                                            @foreach($candidature->experiences as $exp)
                                                                <p class="text-sm text-gray-600">{{ $exp['poste'] }} - {{ $exp['entreprise'] }} ({{ $exp['duree'] }})</p>
                                                            @endforeach
                                                        </div>
                                                        @endif
                                                        @if($candidature->formations && count($candidature->formations) > 0)
                                                        <div class="mt-4">
                                                            <h4 class="font-semibold text-gray-900">Formations :</h4>
                                                            @foreach($candidature->formations as $formation)
                                                                <p class="text-sm text-gray-600">{{ $formation['diplome'] }} - {{ $formation['etablissement'] }} ({{ $formation['annee'] }})</p>
                                                            @endforeach
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                <button type="button" onclick="closeMotivation({{ $candidature->id }})" 
                                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                    Fermer
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Programmer entretien -->
                                <div id="schedule-{{ $candidature->id }}" class="hidden fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
                                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                <h3 class="text-lg font-medium text-gray-900 mb-4">Programmer un entretien</h3>
                                                <div class="space-y-4">
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700">Date et heure</label>
                                                        <input type="datetime-local" id="date_entretien_{{ $candidature->id }}" 
                                                               class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700">Lieu / Lien</label>
                                                        <input type="text" id="lieu_entretien_{{ $candidature->id }}" 
                                                               placeholder="Ex: Bureau de Lubumbashi ou lien Zoom"
                                                               class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700">Type</label>
                                                        <select id="type_entretien_{{ $candidature->id }}" 
                                                                class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                                            <option value="presentiel">Présentiel</option>
                                                            <option value="visio">Visio-conférence</option>
                                                            <option value="telephone">Téléphone</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                <button type="button" onclick="scheduleInterview({{ $candidature->id }})" 
                                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-base font-medium text-white hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                    Envoyer
                                                </button>
                                                <button type="button" onclick="closeSchedule({{ $candidature->id }})" 
                                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                                    Annuler
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4">
                        {{ $candidatures->links() }}
                    </div>
                @else
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune candidature</h3>
                        <p class="mt-1 text-sm text-gray-500">Vous n'avez reçu aucune candidature pour le moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function showMotivation(id) {
    document.getElementById('motivation-' + id).classList.remove('hidden');
    document.getElementById('motivation-' + id).style.display = 'block';
}

function closeMotivation(id) {
    document.getElementById('motivation-' + id).classList.add('hidden');
    document.getElementById('motivation-' + id).style.display = 'none';
}

function showSchedule(id) {
    document.getElementById('schedule-' + id).classList.remove('hidden');
    document.getElementById('schedule-' + id).style.display = 'block';
}

function closeSchedule(id) {
    document.getElementById('schedule-' + id).classList.add('hidden');
    document.getElementById('schedule-' + id).style.display = 'none';
}

function scheduleInterview(id) {
    let date = document.getElementById('date_entretien_' + id).value;
    let lieu = document.getElementById('lieu_entretien_' + id).value;
    let type = document.getElementById('type_entretien_' + id).value;
    
    if (!date) {
        alert('Veuillez sélectionner une date et heure');
        return;
    }
    
    // Appeler Livewire pour programmer l'entretien
    @this.call('scheduleInterview', id, date, lieu, type);
    closeSchedule(id);
}
</script>