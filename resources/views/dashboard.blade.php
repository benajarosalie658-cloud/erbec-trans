@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Welcome Banner -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
            <div class="p-6 bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                <h1 class="text-2xl font-bold">Bonjour, {{ Auth::user()->name }} !</h1>
                <p class="mt-1">Bienvenue sur votre espace ERBEC TRANS</p>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            @foreach($stats as $key => $value)
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">
                        {{ ucfirst(str_replace('_', ' ', $key)) }}
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $value }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Recent Items -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Activités récentes</h2>
                
                @if(count($recentItems) > 0)
                    <div class="space-y-4">
                        @foreach($recentItems as $item)
                            <div class="border-b pb-3">
                                @if(Auth::user()->isCandidate())
                                    <p class="text-gray-800">
                                        <strong>{{ $item->jobOffer->title }}</strong>
                                        <span class="ml-2 px-2 py-1 text-xs rounded-full 
                                            @if($item->status == 'reçue') bg-blue-100 text-blue-700
                                            @elseif($item->status == 'en_cours') bg-yellow-100 text-yellow-700
                                            @elseif($item->status == 'entretien') bg-purple-100 text-purple-700
                                            @elseif($item->status == 'acceptée') bg-green-100 text-green-700
                                            @else bg-red-100 text-red-700
                                            @endif">
                                            {{ $item->status }}
                                        </span>
                                    </p>
                                    <p class="text-sm text-gray-500">Postulé le {{ $item->created_at->format('d/m/Y') }}</p>
                                @elseif(Auth::user()->isRecruiter())
                                    <p class="text-gray-800">
                                        <strong>{{ $item->title }}</strong>
                                        <span class="ml-2 px-2 py-1 text-xs rounded-full 
                                            @if($item->is_active) bg-green-100 text-green-700
                                            @else bg-red-100 text-red-700
                                            @endif">
                                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </p>
                                    <p class="text-sm text-gray-500">Publiée le {{ $item->created_at->format('d/m/Y') }}</p>
                                @elseif(Auth::user()->isAdmin())
                                    <p class="text-gray-800">
                                        <strong>{{ $item->name }}</strong>
                                        <span class="ml-2 px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                                            {{ $item->role->name ?? 'Utilisateur' }}
                                        </span>
                                    </p>
                                    <p class="text-sm text-gray-500">Inscrit le {{ $item->created_at->format('d/m/Y') }}</p>
                                @else
                                    <p class="text-gray-800">
                                        <strong>{{ $item->name ?? 'Activité' }}</strong>
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">Aucune activité récente.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection