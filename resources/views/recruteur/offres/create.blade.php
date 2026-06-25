<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERBEC TRANS - Publier une offre</title>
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
        .form-input { transition: all 0.3s ease; }
        .form-input:focus { border-color: #84cc16; outline: none; box-shadow: 0 0 0 3px rgba(132, 204, 22, 0.2); }
        .form-label { font-weight: 600; color: #0a192f; }
        .form-card { transition: all 0.3s ease; }
        .form-card:hover { box-shadow: 0 10px 40px rgba(0,0,0,0.06); }
        .section-title { color: #0a192f; border-bottom: 3px solid #84cc16; padding-bottom: 8px; }
        .bg-nuit-gradient { background: linear-gradient(135deg, #0a192f, #112240); }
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
                    <a href="{{ route('recruteur.publier-offre') }}" class="text-citron font-medium border-b-2 border-citron">Publier</a>
                    <a href="{{ route('recruteur.candidatures') }}" class="text-gray-300 hover:text-citron font-medium">Candidatures</a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-white text-sm">{{ Auth::user()->name }}</span>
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
        <div class="max-w-3xl mx-auto">

            <!-- En-tête -->
            <div class="bg-gradient-to-r from-nuit to-nuit-light rounded-2xl p-6 mb-8 text-white">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-citron/20 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-plus-circle text-citron text-3xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold">📝 Publier une offre</h1>
                        <p class="text-gray-300 text-sm mt-1">Créez une nouvelle annonce pour recruter des talents</p>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="form-card bg-white rounded-2xl shadow-xl p-8">
                <form action="{{ route('recruteur.offres.store') }}" method="POST">
                    @csrf

                    <div class="space-y-6">

                        <!-- Titre -->
                        <div>
                            <label class="form-label block mb-2">
                                <i class="fas fa-heading text-citron mr-2"></i> Titre de l'offre <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" placeholder="Ex: Chauffeur Poids Lourd" required>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="form-label block mb-2">
                                <i class="fas fa-align-left text-citron mr-2"></i> Description <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" rows="6" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" placeholder="Décrivez le poste, les missions, le profil recherché, les avantages..." required></textarea>
                            <p class="text-xs text-gray-400 mt-1"><i class="fas fa-info-circle mr-1"></i> Minimum 50 caractères recommandé</p>
                        </div>

                        <!-- Grille -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="form-label block mb-2">
                                    <i class="fas fa-map-marker-alt text-citron mr-2"></i> Localisation <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="location" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" placeholder="Lubumbashi" required>
                            </div>

                            <div>
                                <label class="form-label block mb-2">
                                    <i class="fas fa-file-contract text-citron mr-2"></i> Type de contrat <span class="text-red-500">*</span>
                                </label>
                                <select name="contract_type" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" required>
                                    <option value="">Sélectionner</option>
                                    <option value="CDI">CDI</option>
                                    <option value="CDD">CDD</option>
                                    <option value="Stage">Stage</option>
                                    <option value="Alternance">Alternance</option>
                                    <option value="Freelance">Freelance</option>
                                </select>
                            </div>

                            <div>
                                <label class="form-label block mb-2">
                                    <i class="fas fa-money-bill-wave text-citron mr-2"></i> Salaire min (FCFA)
                                </label>
                                <input type="number" name="salary_min" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" placeholder="150000">
                            </div>

                            <div>
                                <label class="form-label block mb-2">
                                    <i class="fas fa-money-bill-wave text-citron mr-2"></i> Salaire max (FCFA)
                                </label>
                                <input type="number" name="salary_max" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" placeholder="250000">
                            </div>

                            <div class="md:col-span-2">
                                <label class="form-label block mb-2">
                                    <i class="fas fa-calendar-times text-citron mr-2"></i> Date d'expiration <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="expiry_date" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" required>
                                <p class="text-xs text-gray-400 mt-1"><i class="fas fa-info-circle mr-1"></i> L'offre ne sera plus visible après cette date</p>
                            </div>

                        </div>

                        <!-- Boutons -->
                        <div class="flex flex-wrap justify-end gap-3 pt-6 border-t border-gray-200">
                            <a href="{{ route('recruteur.offres') }}" class="px-6 py-2.5 border-2 border-gray-300 text-gray-600 rounded-xl hover:bg-gray-50 transition font-medium">
                                <i class="fas fa-times mr-2"></i> Annuler
                            </a>
                            <button type="submit" class="btn-citron px-8 py-2.5 rounded-xl font-medium">
                                <i class="fas fa-paper-plane mr-2"></i> Publier l'offre
                            </button>
                        </div>

                    </div>
                </form>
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