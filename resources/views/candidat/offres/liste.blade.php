<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERBEC TRANS - Offres d'emploi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .bg-nuit { background: #0a192f; }
        .bg-nuit-light { background: #112240; }
        .text-nuit { color: #0a192f; }
        .bg-citron { background: #84cc16; }
        .text-citron { color: #84cc16; }
        .border-citron { border-color: #84cc16; }
        .btn-citron { background: #84cc16; color: #0a192f; transition: all 0.3s ease; }
        .btn-citron:hover { background: #65a30d; color: white; transform: scale(1.02); }
        .btn-outline-citron { border: 2px solid #84cc16; color: #84cc16; transition: all 0.3s ease; }
        .btn-outline-citron:hover { background: #84cc16; color: #0a192f; }
        .navbar { background: rgba(10, 25, 47, 0.95) !important; backdrop-filter: blur(12px); }
        .navbar a:hover { color: #84cc16 !important; }
        .offer-card { transition: all 0.3s ease; border-left: 4px solid transparent; }
        .offer-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.06); border-left-color: #84cc16; }
        .badge-type { background: rgba(132, 204, 22, 0.12); color: #0a192f; }
        .section-title { border-bottom: 3px solid #84cc16; padding-bottom: 8px; }
        .bg-nuit-gradient { background: linear-gradient(135deg, #0a192f, #112240); }
        .empty-state { animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Navigation -->
    <nav class="navbar fixed w-full z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <span class="text-2xl font-black text-citron">ERBEC</span>
                    <span class="text-2xl font-bold text-white">TRANS</span>
                </a>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('candidat.offres.liste') }}" class="text-citron font-medium border-b-2 border-citron">Offres</a>
                    <a href="{{ route('candidat.mes-candidatures') }}" class="text-gray-300 hover:text-citron font-medium">Mes candidatures</a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-white text-sm">{{ Auth::user()->name }}</span>
                    <span class="text-xs text-gray-400 bg-white/10 px-2 py-1 rounded-full">candidat</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Déconnexion</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="pt-20 pb-12 px-4">
        <div class="max-w-7xl mx-auto">

            <!-- En-tête -->
            <div class="bg-nuit-gradient rounded-2xl p-8 mb-8 text-white shadow-xl">
                <div class="flex flex-wrap justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold flex items-center">
                            <i class="fas fa-briefcase text-citron mr-3"></i> Offres d'emploi
                        </h1>
                        <p class="text-gray-300 text-sm mt-1">Découvrez toutes les opportunités disponibles</p>
                    </div>
                    <div class="mt-3 md:mt-0 flex items-center gap-3 bg-white/10 rounded-lg px-4 py-2">
                        <i class="fas fa-calendar-alt text-citron"></i>
                        <span class="text-sm text-gray-300">{{ $offres->total() ?? 0 }} offres disponibles</span>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center shadow-sm">
                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Liste des offres -->
            @if($offres->count() > 0)
                <div class="space-y-4">
                    @foreach($offres as $offre)
                    <div class="offer-card bg-white rounded-xl shadow-md p-6 transition border-l-4 border-transparent hover:border-citron">
                        <div class="flex flex-wrap justify-between items-start">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h3 class="text-xl font-bold text-nuit">{{ $offre->title }}</h3>
                                    <span class="badge-type px-3 py-1 rounded-full text-xs font-semibold">
                                        {{ $offre->contract_type }}
                                    </span>
                                    @if($offre->isExpired())
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        ⚠️ Expirée
                                    </span>
                                    @endif
                                </div>
                                <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-500">
                                    <span><i class="fas fa-map-marker-alt text-citron mr-1"></i> {{ $offre->location }}</span>
                                    <!-- Ligne du salaire SUPPRIMÉE -->
                                    <span><i class="fas fa-calendar-alt text-citron mr-1"></i> Publiée le {{ $offre->created_at->format('d/m/Y') }}</span>
                                </div>
                                <p class="text-gray-600 mt-3 text-sm leading-relaxed">{{ Str::limit($offre->description, 200) }}</p>
                            </div>
                            <div class="mt-4 md:mt-0 flex flex-col gap-2 ml-0 md:ml-4">
                                @if(!$offre->isExpired() && $offre->is_active)
                                    @php
                                        $hasApplied = auth()->user()->applications()->where('job_offer_id', $offre->id)->exists();
                                    @endphp
                                    @if($hasApplied)
                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center">
                                            <i class="fas fa-check-circle mr-2"></i> Candidature envoyée
                                        </span>
                                    @else
                                        <a href="{{ route('candidat.candidatures.soumettre', $offre->id) }}" 
                                           class="btn-citron px-6 py-2.5 rounded-lg font-medium text-center flex items-center justify-center">
                                            <i class="fas fa-paper-plane mr-2"></i> Postuler
                                        </a>
                                    @endif
                                @else
                                    <span class="bg-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm font-medium flex items-center">
                                        <i class="fas fa-clock mr-2"></i> Offre expirée
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-6 bg-white rounded-xl shadow-md p-4">
                    {{ $offres->links() }}
                </div>

            @else
                <div class="empty-state bg-white rounded-xl shadow-md p-16 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-search text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Aucune offre disponible</h3>
                    <p class="text-gray-500">Aucune offre d'emploi n'est disponible pour le moment.</p>
                    <p class="text-gray-400 text-sm mt-2">Revenez plus tard pour découvrir de nouvelles opportunités</p>
                </div>
            @endif

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-nuit text-gray-400 py-6 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm">
            &copy; {{ date('Y') }} <span class="text-citron font-semibold">ERBEC TRANS</span> - Agence de Transport, Lubumbashi, RDC
        </div>
    </footer>

</body>
</html>