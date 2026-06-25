<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERBEC TRANS - Gérer la candidature</title>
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
        .navbar a.active { color: #84cc16 !important; border-bottom: 2px solid #84cc16; padding-bottom: 4px; }
        .info-card { transition: all 0.3s ease; border-left: 4px solid #84cc16; }
        .info-card:hover { box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        .status-badge { transition: all 0.3s ease; }
        .status-btn { transition: all 0.2s ease; }
        .status-btn:hover { transform: scale(1.02); }
        .status-btn.active-status { box-shadow: 0 0 0 3px rgba(132, 204, 22, 0.4); }
        .section-title { color: #0a192f; border-bottom: 2px solid #84cc16; padding-bottom: 8px; }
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
        <div class="max-w-5xl mx-auto">

            <!-- En-tête -->
            <div class="bg-gradient-to-r from-nuit to-nuit-light rounded-2xl p-6 mb-8 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold flex items-center">
                            <i class="fas fa-user-check text-citron mr-3"></i> Gérer la candidature
                        </h1>
                        <p class="text-gray-300 text-sm mt-1">Examinez et gérez la candidature de {{ $candidature->candidate->name ?? 'Candidat inconnu' }}</p>
                    </div>
                    <a href="{{ route('recruteur.candidatures') }}" class="bg-white/20 hover:bg-white/30 px-5 py-2 rounded-lg transition text-sm flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i> Retour
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Grille d'informations -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Offre -->
                <div class="bg-white rounded-xl shadow-md p-6 info-card">
                    <h3 class="text-lg font-bold text-nuit mb-4 flex items-center">
                        <i class="fas fa-briefcase text-citron mr-2"></i> Offre
                    </h3>
                    <div class="space-y-2 text-gray-700">
                        <p><span class="font-semibold">Titre :</span> {{ $candidature->jobOffer->title }}</p>
                        <p><span class="font-semibold">Localisation :</span> {{ $candidature->jobOffer->location }}</p>
                        <p><span class="font-semibold">Contrat :</span> {{ $candidature->jobOffer->contract_type }}</p>
                        <p><span class="font-semibold">Expiration :</span> {{ \Carbon\Carbon::parse($candidature->jobOffer->expiry_date)->format('d/m/Y') }}</p>
                    </div>
                </div>

                <!-- Candidat -->
                <div class="bg-white rounded-xl shadow-md p-6 info-card">
                    <h3 class="text-lg font-bold text-nuit mb-4 flex items-center">
                        <i class="fas fa-user-circle text-citron mr-2"></i> Candidat
                    </h3>
                    <div class="grid grid-cols-1 gap-2 text-gray-700">
                        <p><span class="font-semibold">Nom :</span> {{ $candidature->candidate->name ?? 'Candidat inconnu' }}</p>
                        <p><span class="font-semibold">Email :</span> {{ $candidature->candidate->email ?? 'Email inconnu' }}</p>
                        <p><span class="font-semibold">Téléphone :</span> {{ $candidature->candidate->phone ?? 'Non renseigné' }}</p>
                        <p><span class="font-semibold">Ville :</span> {{ $candidature->candidate->address ?? 'Non renseignée' }}</p>
                        <p><span class="font-semibold">Postulé le :</span> {{ $candidature->created_at->format('d/m/Y à H:i') }}</p>
                        <p>
                            <span class="font-semibold">CV :</span>
                            @if($candidature->resume_path)
                                <a href="{{ Storage::url($candidature->resume_path) }}" target="_blank" class="text-citron hover:underline font-medium">
                                    <i class="fas fa-file-pdf mr-1"></i> Télécharger
                                </a>
                            @else
                                Non disponible
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Lettre de motivation -->
            @if($candidature->cover_letter)
            <div class="bg-white rounded-xl shadow-md p-6 mb-8 info-card">
                <h3 class="text-lg font-bold text-nuit mb-4 flex items-center">
                    <i class="fas fa-envelope text-citron mr-2"></i> Lettre de motivation
                </h3>
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <p class="whitespace-pre-line text-gray-700">{{ $candidature->cover_letter }}</p>
                </div>
            </div>
            @endif

            <!-- Statut -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                <h3 class="text-lg font-bold text-nuit mb-4 flex items-center">
                    <i class="fas fa-tasks text-citron mr-2"></i> Statut actuel
                </h3>

                <div class="flex items-center gap-3 mb-4">
                    <span class="font-semibold text-gray-700">Statut :</span>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold status-badge
                        @if($candidature->status == 'reçue') bg-blue-100 text-blue-700
                        @elseif($candidature->status == 'en_cours') bg-yellow-100 text-yellow-700
                        @elseif($candidature->status == 'entretien') bg-purple-100 text-purple-700
                        @elseif($candidature->status == 'acceptée') bg-green-100 text-green-700
                        @else bg-red-100 text-red-700
                        @endif">
                        @if($candidature->status == 'reçue') 📝 Reçue
                        @elseif($candidature->status == 'en_cours') 🔄 En cours
                        @elseif($candidature->status == 'entretien') 📅 Entretien
                        @elseif($candidature->status == 'acceptée') ✅ Acceptée
                        @else ❌ Refusée
                        @endif
                    </span>
                </div>

                <form action="{{ route('recruteur.candidatures.status', $candidature->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" name="status" value="reçue" class="status-btn px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ $candidature->status == 'reçue' ? 'bg-blue-600 text-white active-status' : 'bg-gray-200 text-gray-700 hover:bg-blue-100' }}">
                            📝 Reçue
                        </button>
                        <button type="submit" name="status" value="en_cours" class="status-btn px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ $candidature->status == 'en_cours' ? 'bg-yellow-500 text-white active-status' : 'bg-gray-200 text-gray-700 hover:bg-yellow-100' }}">
                            🔄 En cours
                        </button>
                        <button type="submit" name="status" value="entretien" class="status-btn px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ $candidature->status == 'entretien' ? 'bg-purple-600 text-white active-status' : 'bg-gray-200 text-gray-700 hover:bg-purple-100' }}">
                            📅 Entretien
                        </button>
                        <button type="submit" name="status" value="acceptée" class="status-btn px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ $candidature->status == 'acceptée' ? 'bg-green-600 text-white active-status' : 'bg-gray-200 text-gray-700 hover:bg-green-100' }}">
                            ✅ Accepter
                        </button>
                        <button type="submit" name="status" value="refusée" class="status-btn px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ $candidature->status == 'refusée' ? 'bg-red-600 text-white active-status' : 'bg-gray-200 text-gray-700 hover:bg-red-100' }}">
                            ❌ Refuser
                        </button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Commentaire pour le candidat</label>
                        <textarea name="recruiter_comments" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-citron focus:ring-1 focus:ring-citron" placeholder="Ajoutez un commentaire...">{{ $candidature->recruiter_comments }}</textarea>
                    </div>

                    <button type="submit" class="btn-citron px-6 py-2 rounded-lg font-medium text-sm">
                        <i class="fas fa-save mr-2"></i> Mettre à jour
                    </button>
                </form>
            </div>

            <!-- Planification entretien -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-nuit mb-4 flex items-center">
                    <i class="fas fa-calendar-plus text-citron mr-2"></i> Planifier un entretien
                </h3>

                <form action="{{ route('recruteur.candidatures.schedule-interview', $candidature->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="flex flex-wrap gap-4 items-center">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date et heure</label>
                            <input type="datetime-local" name="interview_date"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-citron focus:ring-1 focus:ring-citron"
                                   value="{{ $candidature->interview_date ? \Carbon\Carbon::parse($candidature->interview_date)->format('Y-m-d\TH:i') : '' }}" required>
                        </div>
                        <button type="submit" class="btn-citron px-6 py-3 rounded-lg font-medium mt-6">
                            <i class="fas fa-calendar-check mr-2"></i> Programmer
                        </button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes pour l'entretien</label>
                        <textarea name="interview_notes" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-citron focus:ring-1 focus:ring-citron" placeholder="Informations supplémentaires...">{{ $candidature->interview_notes }}</textarea>
                    </div>
                </form>

                @if($candidature->interview_date)
                <div class="mt-4 p-4 bg-purple-50 border border-purple-200 rounded-lg">
                    <p class="text-purple-800 text-sm font-medium">
                        <i class="fas fa-check-circle mr-2"></i> Entretien programmé le {{ \Carbon\Carbon::parse($candidature->interview_date)->format('d/m/Y à H:i') }}
                    </p>
                </div>
                @endif
            </div>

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