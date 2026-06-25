<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERBEC TRANS - Mes candidatures</title>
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
        .bg-nuit-gradient { background: linear-gradient(135deg, #0a192f, #112240); }
        .btn-citron { background: #84cc16; color: #0a192f; transition: all 0.3s ease; }
        .btn-citron:hover { background: #65a30d; color: white; transform: scale(1.02); }
        .btn-outline-citron { border: 2px solid #84cc16; color: #84cc16; transition: all 0.3s ease; }
        .btn-outline-citron:hover { background: #84cc16; color: #0a192f; }
        .candidature-card { transition: all 0.3s ease; border-left: 4px solid transparent; }
        .candidature-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.06); border-left-color: #84cc16; }
        .status-badge { transition: all 0.2s ease; }
        .badge-reçue { background: #dbeafe; color: #1d4ed8; }
        .badge-en_cours { background: #fef3c7; color: #d97706; }
        .badge-entretien { background: #f3e8ff; color: #7c3aed; }
        .badge-acceptée { background: #dcfce7; color: #166534; }
        .badge-refusée { background: #fee2e2; color: #991b1b; }
        .progress-bar { transition: width 1s ease; }
        .section-title { border-bottom: 3px solid #84cc16; padding-bottom: 8px; }
        .empty-state { animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .bg-body { background: linear-gradient(135deg, #f0f4f8, #e2e8f0); }
    </style>
</head>
<body class="bg-body min-h-screen">

    <div class="py-12 px-4">
        <div class="max-w-5xl mx-auto">

            <!-- En-tête -->
            <div class="bg-nuit-gradient rounded-2xl p-8 mb-8 text-white shadow-xl">
                <div class="flex flex-wrap justify-between items-center">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-citron/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-file-alt text-citron text-2xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">📋 Mes candidatures</h1>
                                <p class="text-gray-300 text-sm mt-1">Suivez l'évolution de vos candidatures</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('candidat.offres.liste') }}" class="bg-white/20 hover:bg-white/30 px-5 py-2.5 rounded-lg transition flex items-center text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Retour aux offres
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center shadow-sm">
                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                    {{ session('success') }}
                </div>
            @endif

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
                                    <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full flex items-center">
                                        <i class="fas fa-calendar-check mr-1"></i> Entretien programmé
                                    </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-500">
                                    <span><i class="fas fa-map-marker-alt text-citron mr-1"></i> {{ $candidature->jobOffer->location }}</span>
                                    <span><i class="fas fa-file-contract text-citron mr-1"></i> {{ $candidature->jobOffer->contract_type }}</span>
                                    <span><i class="fas fa-calendar-alt text-citron mr-1"></i> Postulé le {{ $candidature->created_at->format('d/m/Y') }}</span>
                                </div>

                                <!-- Barre de progression -->
                                <div class="mt-4">
                                    <div class="flex justify-between text-xs text-gray-400 mb-1">
                                        <span>📝 Reçue</span>
                                        <span>🔄 En cours</span>
                                        <span>📅 Entretien</span>
                                        <span>✅ Finalisée</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                        @php
                                            $progress = 0;
                                            if($candidature->status == 'reçue') $progress = 25;
                                            elseif($candidature->status == 'en_cours') $progress = 50;
                                            elseif($candidature->status == 'entretien') $progress = 75;
                                            elseif(in_array($candidature->status, ['acceptée', 'refusée'])) $progress = 100;
                                        @endphp
                                        <div class="progress-bar bg-citron h-2.5 rounded-full" style="width: {{ $progress }}%;"></div>
                                    </div>
                                </div>

                                <!-- Commentaire du recruteur -->
                                @if($candidature->recruiter_comments)
                                <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-comment text-citron mr-2"></i>
                                        <strong>Commentaire du recruteur :</strong> {{ $candidature->recruiter_comments }}
                                    </p>
                                </div>
                                @endif

                                <!-- Date d'entretien -->
                                @if($candidature->interview_date)
                                <div class="mt-3 p-3 bg-purple-50 rounded-lg border border-purple-200 flex items-start">
                                    <i class="fas fa-calendar-check text-purple-500 mt-0.5 mr-3"></i>
                                    <div>
                                        <p class="text-sm text-purple-700 font-medium">
                                            Entretien programmé le {{ \Carbon\Carbon::parse($candidature->interview_date)->format('d/m/Y à H:i') }}
                                        </p>
                                        @if($candidature->interview_notes)
                                        <p class="text-sm text-purple-600 mt-1">
                                            <i class="fas fa-info-circle mr-1"></i> {{ $candidature->interview_notes }}
                                        </p>
                                        @endif
                                    </div>
                                </div>
                                @endif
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
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Aucune candidature</h3>
                    <p class="text-gray-500">Vous n'avez encore postulé à aucune offre.</p>
                    <a href="{{ route('candidat.offres.liste') }}" class="inline-block mt-4 btn-citron px-6 py-2.5 rounded-lg font-medium">
                        <i class="fas fa-briefcase mr-2"></i> Découvrir les offres
                    </a>
                </div>
            @endif

        </div>
    </div>

</body>
</html>