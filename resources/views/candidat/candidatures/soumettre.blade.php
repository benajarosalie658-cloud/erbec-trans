<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERBEC TRANS - Postuler</title>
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
        .form-input { transition: all 0.3s ease; }
        .form-input:focus { border-color: #84cc16; outline: none; box-shadow: 0 0 0 3px rgba(132, 204, 22, 0.2); }
        .form-label { font-weight: 600; color: #0a192f; }
        .form-card { transition: all 0.3s ease; }
        .form-card:hover { box-shadow: 0 10px 40px rgba(0,0,0,0.06); }
        .upload-area { transition: all 0.3s ease; }
        .upload-area:hover { border-color: #84cc16; background: rgba(132, 204, 22, 0.05); }
        .section-title { border-bottom: 3px solid #84cc16; padding-bottom: 8px; }
        .bg-body { background: linear-gradient(135deg, #f0f4f8, #e2e8f0); }
        .offre-badge { background: rgba(132, 204, 22, 0.15); color: #0a192f; }
    </style>
</head>
<body class="bg-body min-h-screen">

    <div class="py-12 px-4">
        <div class="max-w-4xl mx-auto">

            <!-- En-tête -->
            <div class="bg-nuit-gradient rounded-2xl p-8 mb-8 text-white shadow-xl">
                <div class="flex flex-wrap justify-between items-center">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-citron/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-file-signature text-citron text-2xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">📝 Candidature</h1>
                                <p class="text-gray-300 text-sm mt-1">Complétez le formulaire ci-dessous</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('candidat.offres.liste') }}" class="bg-white/20 hover:bg-white/30 px-5 py-2.5 rounded-lg transition flex items-center text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Retour aux offres
                    </a>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="form-card bg-white rounded-2xl shadow-xl p-8">

                <!-- Informations offre -->
                <div class="mb-8 p-5 bg-gray-50 rounded-xl border border-gray-200">
                    <div class="flex flex-wrap items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-nuit">{{ $offre->title }}</h2>
                            <div class="flex flex-wrap gap-4 mt-2 text-gray-600 text-sm">
                                <span><i class="fas fa-map-marker-alt text-citron mr-1"></i> {{ $offre->location }}</span>
                                <span><i class="fas fa-file-contract text-citron mr-1"></i> {{ $offre->contract_type }}</span>
                                <span><i class="fas fa-money-bill-wave text-citron mr-1"></i> {{ $offre->salary_min ?? 'Négociable' }} - {{ $offre->salary_max ?? 'Négociable' }} FCFA</span>
                            </div>
                        </div>
                        <span class="offre-badge px-4 py-1.5 rounded-full text-sm font-semibold mt-2 md:mt-0">
                            <i class="fas fa-clock mr-1"></i> Postulez maintenant
                        </span>
                    </div>
                </div>

                <form action="{{ route('candidat.candidatures.store', $offre->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Informations personnelles -->
                    <div class="mb-8">
                        <h3 class="section-title text-lg font-bold text-nuit mb-4 flex items-center">
                            <i class="fas fa-user-circle text-citron mr-2"></i> Informations personnelles
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label block mb-2">Nom complet <span class="text-red-500">*</span></label>
                                <input type="text" name="nom" value="{{ Auth::user()->name }}" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron bg-gray-50" required>
                            </div>
                            <div>
                                <label class="form-label block mb-2">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" value="{{ Auth::user()->email }}" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron bg-gray-50" required>
                            </div>
                            <div>
                                <label class="form-label block mb-2">Téléphone <span class="text-red-500">*</span></label>
                                <input type="tel" name="telephone" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" placeholder="+243 XX XXX XXXX" required>
                            </div>
                            <div>
                                <label class="form-label block mb-2">Ville <span class="text-red-500">*</span></label>
                                <input type="text" name="ville" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" placeholder="Lubumbashi, Kinshasa, ..." required>
                            </div>
                        </div>
                    </div>

                    <!-- Lettre de motivation -->
                    <div class="mb-8">
                        <h3 class="section-title text-lg font-bold text-nuit mb-4 flex items-center">
                            <i class="fas fa-envelope text-citron mr-2"></i> Lettre de motivation <span class="text-red-500">*</span>
                        </h3>
                        <textarea name="lettre_motivation" rows="8" class="form-input w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-citron" placeholder="Cher recruteur,&#10;&#10;Je me permets de vous adresser ma candidature pour le poste de {{ $offre->title }}.&#10;&#10;Fort de mon expérience dans le domaine du transport, je suis convaincu de pouvoir contribuer au développement de votre entreprise.&#10;&#10;Restant à votre disposition pour un éventuel entretien, je vous prie d'agréer, Madame, Monsieur, l'expression de mes salutations distinguées." required></textarea>
                        <p class="text-sm text-gray-400 mt-2 flex items-center">
                            <i class="fas fa-info-circle text-citron mr-1"></i> Minimum 50 caractères
                        </p>
                    </div>

                    <!-- CV Upload -->
                    <div class="mb-8">
                        <h3 class="section-title text-lg font-bold text-nuit mb-4 flex items-center">
                            <i class="fas fa-file-pdf text-citron mr-2"></i> CV <span class="text-red-500">*</span>
                        </h3>
                        <div class="upload-area border-2 border-dashed border-gray-300 rounded-xl p-10 text-center transition">
                            <input type="file" name="cv" id="cv" accept=".pdf" class="hidden" required>
                            <label for="cv" class="cursor-pointer block">
                                <div class="w-20 h-20 bg-citron/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-citron"></i>
                                </div>
                                <p class="text-gray-600 font-medium">Cliquez pour télécharger votre CV</p>
                                <p class="text-sm text-gray-400 mt-1">Format PDF uniquement (max 5 Mo)</p>
                            </label>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="flex flex-wrap justify-end gap-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('candidat.offres.liste') }}" class="px-6 py-2.5 border-2 border-gray-300 text-gray-600 rounded-xl hover:bg-gray-50 transition font-medium">
                            <i class="fas fa-times mr-2"></i> Annuler
                        </a>
                        <button type="submit" class="btn-citron px-8 py-2.5 rounded-xl font-medium">
                            <i class="fas fa-paper-plane mr-2"></i> Envoyer ma candidature
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

</body>
</html>