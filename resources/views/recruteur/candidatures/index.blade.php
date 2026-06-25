<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERBEC TRANS - Gestion des candidatures</title>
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
        .navbar { background: rgba(10, 25, 47, 0.95) !important; backdrop-filter: blur(12px); }
        .navbar a:hover { color: #84cc16 !important; }
        .navbar a.active { color: #84cc16 !important; border-bottom: 2px solid #84cc16; padding-bottom: 4px; }
        .stat-card { transition: all 0.3s ease; border-bottom: 3px solid #84cc16; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .filter-btn { transition: all 0.3s ease; }
        .filter-btn:hover { transform: translateY(-2px); }
        .filter-btn.active { background: #84cc16 !important; color: #0a192f !important; }
        .candidature-card { transition: all 0.3s ease; border-left: 4px solid transparent; }
        .candidature-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.06); border-left-color: #84cc16; }
        .status-badge { transition: all 0.2s ease; }
        .badge-reçue { background: #dbeafe; color: #1d4ed8; }
        .badge-en_cours { background: #fef3c7; color: #d97706; }
        .badge-entretien { background: #f3e8ff; color: #7c3aed; }
        .badge-acceptée { background: #dcfce7; color: #166534; }
        .badge-refusée { background: #fee2e2; color: #991b1b; }
        .section-title { color: #0a192f; border-bottom: 3px solid #84cc16; padding-bottom: 8px; }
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
                <a href="{{ route('recruteur.offres') }}" class="text-gray-300 hover:text-citron font-medium">Mes offres</a>
                <a href="{{ route('recruteur.publier-offre') }}" class="text-gray-300 hover:text-citron font-medium">Publier</a>
                <a href="{{ route('recruteur.candidatures') }}" class="text-citron font-medium border-b-2 border-citron">Candidatures</a>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-white text-sm">{{ Auth::user()->name ?? 'Recruteur' }}</span>
                <span class="text-xs text-gray-400 bg-white/10 px-2 py-1 rounded-full">recruteur</span>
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
            <div class="bg-gradient-to-r from-nuit to-nuit-light rounded-2xl p-8 mb-8 text-white">
                <div class="flex flex-wrap justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold flex items-center">
                            <i class="fas fa-users text-citron mr-3"></i> Gestion des candidatures
                        </h1>
                        <p class="text-gray-300 mt-1">Suivez et gérez toutes les candidatures reçues pour vos offres</p>
                    </div>
                    <div class="mt-3 md:mt-0 flex items-center gap-3 bg-white/10 rounded-lg px-4 py-2">
                        <i class="fas fa-calendar-alt text-citron"></i>
                        <span class="text-sm text-gray-300">Mis à jour : {{ now()->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center shadow-sm">
                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Cartes statistiques -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <div class="stat-card bg-white rounded-xl shadow-md p-5 text-center">
                    <div class="text-3xl font-bold text-citron">{{ $statistiques['total'] }}</div>
                    <div class="text-gray-500 text-sm font-medium mt-1">📊 Total</div>
                </div>
                <div class="stat-card bg-white rounded-xl shadow-md p-5 text-center">
                    <div class="text-3xl font-bold text-blue-600">{{ $statistiques['recues'] }}</div>
                    <div class="text-gray-500 text-sm font-medium mt-1">📝 Reçues</div>
                </div>
                <div class="stat-card bg-white rounded-xl shadow-md p-5 text-center">
                    <div class="text-3xl font-bold text-yellow-600">{{ $statistiques['en_cours'] }}</div>
                    <div class="text-gray-500 text-sm font-medium mt-1">🔄 En cours</div>
                </div>
                <div class="stat-card bg-white rounded-xl shadow-md p-5 text-center">
                    <div class="text-3xl font-bold text-purple-600">{{ $statistiques['entretien'] }}</div>
                    <div class="text-gray-500 text-sm font-medium mt-1">📅 Entretien</div>
                </div>
                <div class="stat-card bg-white rounded-xl shadow-md p-5 text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $statistiques['acceptees'] }}</div>
                    <div class="text-gray-500 text-sm font-medium mt-1">✅ Acceptées</div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="bg-white rounded-xl shadow-md p-4 mb-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-medium text-gray-500 mr-2"><i class="fas fa-filter mr-1"></i> Filtres :</span>
                    <a href="{{ route('recruteur.candidatures') }}" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ !request('status') ? 'active bg-citron text-nuit' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                        Toutes <span class="ml-1 text-xs opacity-70">({{ $statistiques['total'] }})</span>
                    </a>
                    <a href="{{ route('recruteur.candidatures', ['status' => 'reçue']) }}" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'reçue' ? 'active bg-citron text-nuit' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                        📝 Reçues <span class="ml-1 text-xs opacity-70">({{ $statistiques['recues'] }})</span>
                    </a>
                    <a href="{{ route('recruteur.candidatures', ['status' => 'en_cours']) }}" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'en_cours' ? 'active bg-citron text-nuit' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                        🔄 En cours <span class="ml-1 text-xs opacity-70">({{ $statistiques['en_cours'] }})</span>
                    </a>
                    <a href="{{ route('recruteur.candidatures', ['status' => 'entretien']) }}" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'entretien' ? 'active bg-citron text-nuit' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                        📅 Entretien <span class="ml-1 text-xs opacity-70">({{ $statistiques['entretien'] }})</span>
                    </a>
                    <a href="{{ route('recruteur.candidatures', ['status' => 'acceptée']) }}" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'acceptée' ? 'active bg-citron text-nuit' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                        ✅ Acceptées <span class="ml-1 text-xs opacity-70">({{ $statistiques['acceptees'] }})</span>
                    </a>
                    <a href="{{ route('recruteur.candidatures', ['status' => 'refusée']) }}" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'refusée' ? 'active bg-citron text-nuit' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                        ❌ Refusées <span class="ml-1 text-xs opacity-70">({{ $statistiques['refusees'] ?? 0 }})</span>
                    </a>
                </div>
            </div>

            <!-- Liste des candidatures -->
            @if($candidatures->count() > 0)
                <div class="space-y-4">
                    @foreach($candidatures as $candidature)
                    <div class="candidature-card bg-white rounded-xl shadow-md p-6 transition border-l-4 border-transparent hover:border-citron">
                        <div class="flex flex-wrap justify-between items-start">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h3 class="text-xl font-bold text-nuit">{{ $candidature->jobOffer->title }}</h3>
                                    <span class="status-badge px-3 py-1 rounded-full text-sm font-semibold
                                        @if($candidature->status == 'reçue') badge-reçue
                                        @elseif($candidature->status == 'en_cours') badge-en_cours
                                        @elseif($candidature->status == 'entretien') badge-entretien
                                        @elseif($candidature->status == 'acceptée') badge-acceptée
                                        @else badge-refusée
                                        @endif">
                                        @if($candidature->status == 'reçue') 📝 Reçue
                                        @elseif($candidature->status == 'en_cours') 🔄 En cours
                                        @elseif($candidature->status == 'entretien') 📅 Entretien
                                        @elseif($candidature->status == 'acceptée') ✅ Acceptée
                                        @else ❌ Refusée
                                        @endif
                                    </span>
                                    @if($candidature->interview_date)
                                    <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full">
                                        <i class="fas fa-calendar-check mr-1"></i> Entretien programmé
                                    </span>
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 mt-3 text-sm text-gray-600">
                                    <span><i class="fas fa-user text-citron w-5"></i> {{ $candidature->candidate->name ?? 'Candidat inconnu' }}</span>
                                    <span><i class="fas fa-envelope text-citron w-5"></i> {{ $candidature->candidate->email ?? 'Email inconnu' }}</span>
                                    <span><i class="fas fa-calendar-alt text-citron w-5"></i> {{ $candidature->created_at->format('d/m/Y') }}</span>
                                </div>

                                @if($candidature->cover_letter)
                                <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-quote-left text-citron mr-2"></i>
                                        {{ Str::limit($candidature->cover_letter, 180) }}
                                    </p>
                                </div>
                                @endif

                                <div class="mt-3 flex flex-wrap items-center gap-4">
                                    @if($candidature->resume_path)
                                    <a href="{{ Storage::url($candidature->resume_path) }}" target="_blank" class="text-citron hover:text-nuit text-sm font-medium transition">
                                        <i class="fas fa-file-pdf mr-1"></i> Télécharger le CV
                                    </a>
                                    @endif
                                    @if($candidature->interview_date)
                                    <span class="text-sm text-purple-700 bg-purple-50 px-3 py-1 rounded-full">
                                        <i class="fas fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($candidature->interview_date)->format('d/m/Y à H:i') }}
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-col gap-2 mt-3 md:mt-0">
                                <a href="{{ route('recruteur.candidatures.show', $candidature->id) }}"
                                   class="bg-nuit text-white px-5 py-2 rounded-lg hover:bg-nuit-light transition text-sm text-center font-medium">
                                    <i class="fas fa-eye mr-1"></i> Gérer
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-6 bg-white rounded-xl shadow-md p-4">
                    {{ $candidatures->links() }}
                </div>

            @else
                <div class="empty-state bg-white rounded-xl shadow-md p-16 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-inbox text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Aucune candidature reçue</h3>
                    <p class="text-gray-500">Les candidatures apparaîtront ici dès que des candidats postuleront à vos offres.</p>
                    <a href="{{ route('recruteur.publier-offre') }}" class="inline-block mt-4 btn-citron px-6 py-2 rounded-lg font-medium">
                        <i class="fas fa-plus mr-2"></i> Publier une offre
                    </a>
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