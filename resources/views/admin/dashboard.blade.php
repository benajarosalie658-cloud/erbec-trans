@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- En-tête -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-xl mb-8 overflow-hidden">
            <div class="px-8 py-8">
                <div class="flex flex-wrap justify-between items-center">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-users-cog text-white text-2xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-white">👥 Gestion des comptes</h1>
                                <p class="text-blue-100 text-sm mt-1">Gérez tous les utilisateurs de la plateforme</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 md:mt-0 flex items-center gap-3 bg-white/20 rounded-lg px-4 py-2">
                        <i class="fas fa-users text-white"></i>
                        <span class="text-sm text-blue-100">{{ $users->total() }} utilisateurs</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow-md mb-6 p-5 border-l-4 border-blue-600">
            <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        <i class="fas fa-search text-blue-600 mr-1"></i> Recherche
                    </label>
                    <input type="text" wire:model.live="search" 
                           placeholder="Nom ou email..."
                           class="w-full rounded-lg border-gray-300 focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div class="w-full sm:w-48">
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        <i class="fas fa-filter text-blue-600 mr-1"></i> Rôle
                    </label>
                    <select wire:model.live="role_filter" 
                            class="w-full rounded-lg border-gray-300 focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Tous les rôles</option>
                        <option value="admin">🔒 Administrateurs</option>
                        <option value="recruteur">🏢 Recruteurs</option>
                        <option value="candidat">🎓 Candidats</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button wire:click="resetFilters" class="text-sm text-blue-600 hover:text-blue-800 transition font-medium">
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-user mr-1"></i> Utilisateur
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-envelope mr-1"></i> Email
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-user-tag mr-1"></i> Rôle actuel
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-exchange-alt mr-1"></i> Changer rôle
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-cog mr-1"></i> Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                <div class="text-xs text-gray-400">
                                    <i class="far fa-calendar-alt mr-1"></i> Inscrit le {{ $user->created_at->format('d/m/Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $roleName = $user->role->name ?? 'Non défini';
                                    $roleColor = match($roleName) {
                                        'admin' => 'bg-red-100 text-red-700',
                                        'recruteur' => 'bg-blue-100 text-blue-700',
                                        'candidat' => 'bg-green-100 text-green-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                    $roleIcon = match($roleName) {
                                        'admin' => '🔒',
                                        'recruteur' => '🏢',
                                        'candidat' => '🎓',
                                        default => '👤',
                                    };
                                @endphp
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $roleColor }}">
                                    {{ $roleIcon }} {{ ucfirst($roleName) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <select wire:change="changeRole({{ $user->id }}, $event.target.value)"
                                        class="text-sm rounded-lg border-gray-300 focus:border-blue-600 focus:ring-blue-600">
                                    <option value="">Changer...</option>
                                    <option value="admin" {{ $roleName == 'admin' ? 'selected' : '' }}>🔒 Admin</option>
                                    <option value="recruteur" {{ $roleName == 'recruteur' ? 'selected' : '' }}>🏢 Recruteur</option>
                                    <option value="candidat" {{ $roleName == 'candidat' ? 'selected' : '' }}>🎓 Candidat</option>
                                </select>
                            </td>
                            <td class="px-6 py-4">
                                @if($user->id !== auth()->id())
                                    <button wire:click="deleteUser({{ $user->id }})" 
                                            class="text-red-500 hover:text-red-700 text-sm font-medium transition flex items-center gap-1"
                                            onclick="return confirm('⚠️ Supprimer définitivement cet utilisateur ?')">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                @else
                                    <span class="text-gray-400 text-sm flex items-center gap-1">
                                        <i class="fas fa-user-check"></i> Vous-même
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $users->links() }}
            </div>
        </div>

        <!-- Statistiques rapides -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl shadow-md p-4 flex items-center gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-shield text-red-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $users->where('role.name', 'admin')->count() }}</div>
                    <div class="text-sm text-gray-500">Administrateurs</div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-4 flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-building text-blue-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $users->where('role.name', 'recruteur')->count() }}</div>
                    <div class="text-sm text-gray-500">Recruteurs</div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-4 flex items-center gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-graduate text-green-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $users->where('role.name', 'candidat')->count() }}</div>
                    <div class="text-sm text-gray-500">Candidats</div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection