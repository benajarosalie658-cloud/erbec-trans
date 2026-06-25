<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERBEC TRANS - Agence de Transport Lubumbashi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <a href="{{ route('home') }}" class="text-xl font-bold text-blue-600">
                            ERBEC TRANS
                        </a>
                        
                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">Accueil</a>
                            
                            @auth
                                @if(auth()->user()->isCandidate())
                                    <a href="{{ route('candidat.offres.liste') }}" class="text-gray-700 hover:text-blue-600">Offres</a>
                                    <a href="{{ route('candidat.mes-candidatures') }}" class="text-gray-700 hover:text-blue-600">Mes candidatures</a>
                                @endif
                                
                                @if(auth()->user()->isRecruiter())
                                    <a href="{{ route('recruteur.offres') }}" class="text-gray-700 hover:text-blue-600">Mes offres</a>
                                    <a href="{{ route('recruteur.publier-offre') }}" class="text-gray-700 hover:text-blue-600">Publier une offre</a>
                                    <a href="{{ route('recruteur.candidatures') }}" class="text-gray-700 hover:text-blue-600">Candidatures</a>
                                @endif
                                
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.comptes') }}" class="text-gray-700 hover:text-blue-600">Gérer comptes</a>
                                @endif
                            @endauth
                        </div>
                    </div>
                    
                    <!-- Right Side -->
                    <div class="flex items-center space-x-4">
                        @auth
                            <!-- Notifications -->
                            <div class="relative">
                                <button class="relative focus:outline-none">
                                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                            
                            <!-- User Menu -->
                            <div class="relative">
                                <div class="flex items-center space-x-3">
                                    <span class="text-sm text-gray-700">{{ Auth::user()->name }}</span>
                                    <span class="text-xs text-gray-400">({{ Auth::user()->role->name ?? 'Utilisateur' }})</span>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                                            Déconnexion
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <livewire:auth.login-modal />
                            <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:text-blue-800">
                                S'inscrire
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white mt-12">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <p class="text-center text-sm">
                    &copy; {{ date('Y') }} ERBEC TRANS - Agence de Transport, Lubumbashi, RDC
                </p>
            </div>
        </footer>
    </div>

    @livewireScripts
</body>
</html>