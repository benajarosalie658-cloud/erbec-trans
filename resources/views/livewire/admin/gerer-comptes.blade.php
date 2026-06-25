<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- En-tête -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-xl mb-8 overflow-hidden">
                <div class="px-8 py-8">
                    <div class="flex flex-wrap justify-between items-center">
                        <div>
                            <div class="flex items-center gap-3">
                                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-users-cog text-white text-3xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-3xl font-bold text-white">👥 Gestion des comptes</h1>
                                    <p class="text-blue-100 text-sm mt-1">Gérez tous les utilisateurs de la plateforme</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 md:mt-0 flex items-center gap-3 bg-white/20 rounded-lg px-5 py-2.5">
                            <i class="fas fa-users text-white text-lg"></i>
                            <span class="text-sm text-white font-medium">{{ $users->total() }} utilisateurs</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-blue-600">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <i class="fas fa-user-shield text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Administrateurs</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $users->where('role_id', 1)->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-green-600">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-full">
                            <i class="fas fa-building text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Recruteurs</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $users->where('role_id', 2)->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-yellow-600">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-full">
                            <i class="fas fa-user-graduate text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Candidats</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $users->where('role_id', 3)->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-purple-600">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-full">
                            <i class="fas fa-clock text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Total comptes</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $users->total() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="bg-white rounded-xl shadow-md mb-6 p-5">
                <div class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-xs font-medium text-gray-500 mb-1">
                            <i class="fas fa-search mr-1"></i> Rechercher
                        </label>
                        <input type="text" wire:model.live="search" 
                               placeholder="Nom ou email..."
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="w-full sm:w-48">
                        <label class="block text-xs font-medium text-gray-500 mb-1">
                            <i class="fas fa-filter mr-1"></i> Rôle
                        </label>
                        <select wire:model.live="role_filter" 
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Tous les rôles</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button wire:click="resetFilters" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium text-sm">
                            <i class="fas fa-undo mr-1"></i> Réinitialiser
                        </button>
                    </div>
                </div>
            </div>

            <!-- Liste des utilisateurs -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <i class="fas fa-user mr-1"></i> Utilisateur
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <i class="fas fa-envelope mr-1"></i> Email
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <i class="fas fa-user-tag mr-1"></i> Rôle
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <i class="fas fa-exchange-alt mr-1"></i> Changer rôle
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <i class="fas fa-cog mr-1"></i> Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-400">
                                        <i class="far fa-calendar-alt mr-1"></i> {{ $user->created_at->format('d/m/Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $roleName = is_object($user->role) ? ($user->role->name ?? 'Non défini') : ($user->role ?? 'Non défini');
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($roleName == 'admin') bg-red-100 text-red-800
                                        @elseif($roleName == 'recruteur') bg-blue-100 text-blue-800
                                        @elseif($roleName == 'candidat') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        <i class="fas 
                                            @if($roleName == 'admin') fa-user-shield
                                            @elseif($roleName == 'recruteur') fa-building
                                            @elseif($roleName == 'candidat') fa-user-graduate
                                            @else fa-user
                                            @endif mr-1"></i>
                                        {{ $roleName }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <select wire:change="changeRole({{ $user->id }}, $event.target.value)"
                                            class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Changer...</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}" 
                                                {{ $roleName == $role->name ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->id !== auth()->id())
                                        <button wire:click="deleteUser({{ $user->id }})" 
                                                class="text-red-600 hover:text-red-800 text-sm font-medium transition"
                                                onclick="return confirm('⚠️ Supprimer définitivement cet utilisateur ?')">
                                            <i class="fas fa-trash mr-1"></i> Supprimer
                                        </button>
                                    @else
                                        <span class="text-gray-400 text-sm">
                                            <i class="fas fa-user-check mr-1"></i> Vous-même
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-search text-3xl block mb-2 text-gray-300"></i>
                                    Aucun utilisateur trouvé
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            </div>

            @if(session('success'))
                <div class="mt-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-lg flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                    {{ session('success') }}
                </div>
            @endif

        </div>
    </div>
</div>