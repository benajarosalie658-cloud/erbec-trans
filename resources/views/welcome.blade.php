<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ERBEC TRANS - Agence de Transport Lubumbashi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        
        /* Carrousel Hero */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-slides {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            transition: transform 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .hero-slide {
            min-width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .hero-slide::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(10, 25, 47, 0.75), rgba(10, 25, 47, 0.6));
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
        }

        /* Indicateurs du carrousel */
        .carousel-indicators {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 3;
        }

        .carousel-indicators button {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 2px solid #84cc16;
            background: transparent;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .carousel-indicators button.active {
            background: #84cc16;
            transform: scale(1.2);
            box-shadow: 0 0 20px rgba(132, 204, 22, 0.5);
        }

        .carousel-indicators button:hover {
            background: #84cc16;
            transform: scale(1.1);
        }

        /* Flèches de navigation */
        .carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 3;
            background: rgba(132, 204, 22, 0.3);
            backdrop-filter: blur(8px);
            border: 2px solid #84cc16;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .carousel-arrow:hover {
            background: #84cc16;
            color: #0a192f;
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-arrow.prev { left: 20px; }
        .carousel-arrow.next { right: 20px; }

        /* Couleurs personnalisées */
        .bg-nuit { background: #0a192f; }
        .bg-nuit-light { background: #112240; }
        .text-nuit { color: #0a192f; }
        .border-nuit { border-color: #0a192f; }
        .bg-citron { background: #84cc16; }
        .text-citron { color: #84cc16; }
        .hover-bg-citron:hover { background: #65a30d; }
        .border-citron { border-color: #84cc16; }

        /* Service Cards */
        .service-card {
            transition: all 0.4s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .service-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(132, 204, 22, 0.15);
            border-color: #84cc16;
        }
        .service-card .icon {
            transition: all 0.4s ease;
        }
        .service-card:hover .icon {
            transform: scale(1.2) rotate(10deg);
        }
        .service-card .icon i {
            transition: all 0.3s ease;
        }
        .service-card:hover .icon i {
            color: #84cc16 !important;
        }

        /* Popup modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 25, 47, 0.85);
            backdrop-filter: blur(8px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-content {
            animation: slideUp 0.4s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Bouton flottant */
        .btn-connect {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
            background: linear-gradient(135deg, #0a192f, #112240);
            border: 2px solid #84cc16;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 10px 30px rgba(132, 204, 22, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-connect:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(132, 204, 22, 0.5);
            border-color: #65a30d;
        }

        /* Stats */
        .stat-item {
            transition: all 0.3s ease;
        }
        .stat-item:hover {
            transform: scale(1.05);
        }

        /* Navigation */
        .navbar {
            transition: all 0.3s ease;
            background: rgba(10, 25, 47, 0.92) !important;
            backdrop-filter: blur(12px);
        }
        .navbar.scrolled {
            background: #0a192f !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .navbar a, .navbar span {
            color: #e2e8f0 !important;
        }
        .navbar a:hover {
            color: #84cc16 !important;
        }

        /* Boutons */
        .btn-citron {
            background: #84cc16;
            color: #0a192f;
            transition: all 0.3s ease;
        }
        .btn-citron:hover {
            background: #65a30d;
            transform: scale(1.05);
            color: white;
        }
        .btn-outline-citron {
            border: 2px solid #84cc16;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-outline-citron:hover {
            background: #84cc16;
            color: #0a192f;
            transform: scale(1.05);
        }

        .section-title {
            color: #0a192f;
        }
        .section-title .highlight {
            color: #84cc16;
        }

        .bg-nuit-gradient {
            background: linear-gradient(135deg, #0a192f, #112240);
        }

        html { scroll-behavior: smooth; }
    </style>
</head>
<body>

    <!-- ============================================================ -->
    <!-- ==========  ICI : MES PROPRE IMAGES POUR LE CARROUSEL ========= -->
    <!-- ============================================================ -->
    <!--
        INSTRUCTIONS :
        Pour utiliser tes propres images :
        1. Place tes images dans le dossier : public/images/
        2. Remplace les URLs ci-dessous par : url('/images/ton-image.jpg')
        
        Exemple : style="background-image: url('/images/agence-1.jpg');"
        
        Tu peux ajouter ou supprimer des slides en copiant/collant les lignes.
    -->
    <?php
        // Définis ici tes images pour le carrousel
        // Mets le chemin de tes propres images
        $carouselImages = [
        '/images/image01.jpg',
        '/images/image03.jpg',
        '/images/image05.jpg',
        '/images/image04.jpg',
        '/images/image07.jpg',
    ];
?>

    <!-- BOUTON CONNEXION FLOTTANT -->
    <button onclick="openModal()" class="btn-connect">
        <i class="fas fa-user"></i>
    </button>

    <!-- NAVIGATION -->
    <nav class="navbar fixed w-full z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="#home" class="flex items-center space-x-2">
                    <span class="text-2xl font-black text-citron">ERBEC</span>
                    <span class="text-2xl font-bold text-white">TRANS</span>
                </a>
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="font-medium transition hover:text-citron">Accueil</a>
                    <a href="#about" class="font-medium transition hover:text-citron">À propos</a>
                    <a href="#services" class="font-medium transition hover:text-citron">Services</a>
                    <a href="#stats" class="font-medium transition hover:text-citron">Chiffres</a>
                    <a href="#contact" class="font-medium transition hover:text-citron">Contact</a>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="openModal()" class="btn-citron px-5 py-2 rounded-lg font-medium">
                        <i class="fas fa-sign-in-alt mr-2"></i>Connexion
                    </button>
                    <a href="{{ route('register') }}" class="btn-outline-citron px-5 py-2 rounded-lg font-medium">
                        <i class="fas fa-user-plus mr-2"></i>S'inscrire
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO BANNIÈRE AVEC CARROUSEL -->
    <section id="home" class="hero">
        <!-- Slides du carrousel -->
        <div class="hero-slides" id="heroSlides">
            @foreach($carouselImages as $image)
                <div class="hero-slide" style="background-image: url('{{ $image }}');"></div>
            @endforeach
        </div>

        <!-- Flèches de navigation -->
        <button class="carousel-arrow prev" onclick="changeSlide(-1)">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="carousel-arrow next" onclick="changeSlide(1)">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Indicateurs -->
        <div class="carousel-indicators" id="indicators">
            @for($i = 0; $i < count($carouselImages); $i++)
                <button @if($i == 0) class="active" @endif onclick="goToSlide({{ $i }})"></button>
            @endfor
        </div>

        <!-- Contenu -->
        <div class="hero-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-5xl md:text-7xl font-black mb-6 tracking-tight animate-pulse">
                ERBEC <span class="text-citron">TRANS</span>
            </h1>
            <p class="text-xl md:text-2xl max-w-3xl mx-auto mb-8 text-gray-200">
                Votre partenaire de confiance pour le transport et la logistique en RDC
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <button onclick="openModal('candidat')" class="btn-citron px-8 py-3 rounded-lg font-semibold transition transform hover:scale-105">
                    <i class="fas fa-briefcase mr-2"></i> Postuler
                </button>
                <button onclick="openModal('recruteur')" class="btn-outline-citron px-8 py-3 rounded-lg font-semibold transition transform hover:scale-105">
                    <i class="fas fa-building mr-2"></i> Recruter
                </button>
                <a href="{{ route('register') }}" class="btn-citron px-8 py-3 rounded-lg font-semibold transition transform hover:scale-105">
                    <i class="fas fa-user-plus mr-2"></i> S'inscrire
                </a>
            </div>
        </div>
    </section>

    <!-- À PROPOS -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="section-title text-4xl font-bold">À propos de <span class="highlight">nous</span></h2>
                <div class="w-24 h-1 bg-citron mx-auto mt-4"></div>
            </div>
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        <strong class="text-citron">ERBEC TRANS</strong> est une agence de transport basée à Lubumbashi,
                        spécialisée dans le transport de passagers et de marchandises à travers toute la RDC.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        Avec plus de <strong class="text-nuit">4 ans d'expérience</strong>, nous offrons des services de qualité
                        pour répondre aux besoins de nos clients, avec une flotte moderne et des chauffeurs professionnels.
                    </p>
                    <div class="flex gap-6 mt-6">
                        <div class="text-center stat-item">
                            <div class="text-3xl font-black text-citron">200+</div>
                            <div class="text-gray-10 text-sm">Véhicules</div>
                        </div>
                        <div class="text-center stat-item">
                            <div class="text-3xl font-black text-citron">50+</div>
                            <div class="text-gray-15 text-sm">Chauffeurs</div>
                        </div>
                        <div class="text-center stat-item">
                            <div class="text-3xl font-black text-citron">98%</div>
                            <div class="text-gray-50 text-sm">Satisfaction</div>
                        </div>
                    </div>
                </div>
                <div>
                    <!-- =============================================== -->
                    <!-- ======  ICI : MA PHOTO "À PROPOS" ============= -->
                    <!-- =============================================== -->
                    <!--
                        INSTRUCTIONS :
                        Remplace l'URL ci-dessous par le chemin de ta propre photo.
                        Exemple : <img src="/images/mon-agence.jpg" ...>
                    -->
                    <img src="/images/image02.jpg" alt="ERBEC TRANS - Agence de Transport" class="rounded-2xl shadow-xl w-full">
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="section-title text-4xl font-bold">Nos <span class="highlight">Services</span></h2>
                <div class="w-24 h-1 bg-citron mx-auto mt-4"></div>
                <p class="text-gray-600 mt-4 text-lg">Des solutions adaptées à vos besoins</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Service 1 -->
                <div class="service-card bg-white rounded-2xl p-8 shadow-lg text-center">
                    <div class="icon w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-3xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-nuit mb-3">Caisse Passagère</h3>
                    <p class="text-gray-600">Transport de passagers confortable et sécurisé vers toutes les destinations.</p>
                </div>

                <!-- Service 2 -->
                <div class="service-card bg-white rounded-2xl p-8 shadow-lg text-center">
                    <div class="icon w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-boxes text-3xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-nuit mb-3">Caisses Marchandises</h3>
                    <p class="text-gray-600">Transport de marchandises avec une logistique fiable et rapide.</p>
                </div>

                <!-- Service 3 -->
                <div class="service-card bg-white rounded-2xl p-8 shadow-lg text-center">
                    <div class="icon w-20 h-20 bg-yellow-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-wrench text-3xl text-yellow-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-nuit mb-3">Maintenance</h3>
                    <p class="text-gray-600">Entretien et réparation de véhicules par des mécaniciens qualifiés.</p>
                </div>

                <!-- Service 4 -->
                <div class="service-card bg-white rounded-2xl p-8 shadow-lg text-center">
                    <div class="icon w-20 h-20 bg-purple-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-truck text-3xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-nuit mb-3">Chauffeurs</h3>
                    <p class="text-gray-600">Chauffeurs professionnels, expérimentés et formés à la sécurité routière.</p>
                </div>

                <!-- Service 5 -->
                <div class="service-card bg-white rounded-2xl p-8 shadow-lg text-center md:col-span-2 lg:col-span-1">
                    <div class="icon w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-chart-line text-3xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-nuit mb-3">Marketing</h3>
                    <p class="text-gray-600">Stratégies marketing innovantes pour promouvoir votre activité.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- STATISTIQUES -->
    <section id="stats" class="py-16 bg-nuit-gradient text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="stat-item">
                    <div class="text-5xl font-black text-citron">5000+</div>
                    <div class="text-gray-300 mt-2">Passagers transportés</div>
                </div>
                <div class="stat-item">
                    <div class="text-5xl font-black text-citron">2000+</div>
                    <div class="text-gray-300 mt-2">Marchandises livrées</div>
                </div>
                <div class="stat-item">
                    <div class="text-5xl font-black text-citron">150+</div>
                    <div class="text-gray-300 mt-2">Véhicules en flotte</div>
                </div>
                <div class="stat-item">
                    <div class="text-5xl font-black text-citron">98%</div>
                    <div class="text-gray-300 mt-2">Taux de satisfaction</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="py-20 bg-nuit">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-white">Contactez-<span class="text-citron">nous</span></h2>
                <div class="w-24 h-1 bg-citron mx-auto mt-4"></div>
                <p class="text-gray-300 mt-4 text-lg">Nous sommes à votre disposition</p>
            </div>
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-xl font-bold text-citron mb-4">Informations de contact</h3>
                    <div class="space-y-4 text-gray-300">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-map-marker-alt text-citron w-6"></i>
                            <span>Lubumbashi, RDC</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-citron w-6"></i>
                            <span>+243 991 234 567</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-citron w-6"></i>
                            <span>contact@erbec-trans.com</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-clock text-citron w-6"></i>
                            <span>Lun-Sam: 7h - 20h</span>
                        </div>
                    </div>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="w-10 h-10 bg-citron rounded-full flex items-center justify-center text-nuit hover:bg-white transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-citron rounded-full flex items-center justify-center text-nuit hover:bg-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 bg-citron rounded-full flex items-center justify-center text-nuit hover:bg-white transition"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div>
                    <form class="space-y-4">
                        <input type="text" placeholder="Votre nom" class="w-full px-4 py-3 bg-nuit-light border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-citron">
                        <input type="email" placeholder="Votre email" class="w-full px-4 py-3 bg-nuit-light border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-citron">
                        <input type="text" placeholder="Sujet" class="w-full px-4 py-3 bg-nuit-light border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-citron">
                        <textarea rows="4" placeholder="Votre message" class="w-full px-4 py-3 bg-nuit-light border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-citron"></textarea>
                        <button type="submit" class="w-full bg-citron text-nuit py-3 rounded-lg hover:bg-white transition font-semibold">
                            Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-nuit-light text-gray-400 py-8 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2026 <span class="text-citron font-semibold">ERBEC TRANS</span> - Agence de Transport Lubumbashi. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- POPUP DE CONNEXION -->
    <div id="loginModal" class="modal-overlay" onclick="if(event.target === this) closeModal()">
        <div class="modal-content bg-white rounded-3xl shadow-2xl max-w-md w-full mx-4 overflow-hidden">
            
            <div class="bg-nuit-gradient p-6 text-white text-center">
                <div class="flex justify-between items-center">
                    <div></div>
                    <h2 class="text-2xl font-bold">Connexion</h2>
                    <button onclick="closeModal()" class="text-white hover:text-citron text-2xl">&times;</button>
                </div>
                <p class="text-gray-300 text-sm mt-1">Choisissez votre profil pour vous connecter</p>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-3 gap-3 mb-6">
                    <button onclick="selectRole('admin')" id="btn-admin" class="py-3 px-2 rounded-xl border-2 border-gray-200 hover:border-citron transition text-center">
                        <i class="fas fa-user-shield text-2xl mb-1 block text-gray-600"></i>
                        <span class="text-xs font-medium">Admin</span>
                    </button>
                    <button onclick="selectRole('recruteur')" id="btn-recruiter" class="py-3 px-2 rounded-xl border-2 border-gray-200 hover:border-citron transition text-center">
                        <i class="fas fa-building text-2xl mb-1 block text-gray-600"></i>
                        <span class="text-xs font-medium">Recruteur</span>
                    </button>
                    <button onclick="selectRole('candidat')" id="btn-candidate" class="py-3 px-2 rounded-xl border-2 border-gray-200 hover:border-citron transition text-center">
                        <i class="fas fa-user-graduate text-2xl mb-1 block text-gray-600"></i>
                        <span class="text-xs font-medium">Candidat</span>
                    </button>
                </div>

                <form id="loginForm" action="{{ route('login') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role_type" id="role_type" value="">

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" id="login_email" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-citron">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                            <input type="password" name="password" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-citron">
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center text-sm text-gray-600">
                                <input type="checkbox" name="remember" class="mr-2"> Se souvenir
                            </label>
                            <a href="{{ route('password.request') }}" class="text-sm text-citron hover:underline">Mot de passe oublié ?</a>
                        </div>
                        <button type="submit" class="w-full bg-nuit-gradient text-white py-3 rounded-xl hover:opacity-90 transition font-semibold border border-citron">
                            Se connecter
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4 text-sm text-gray-600">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}" class="text-citron hover:underline font-medium">S'inscrire ici</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // CARROUSEL
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        const totalSlides = slides.length;
        const heroSlides = document.getElementById('heroSlides');
        const indicators = document.querySelectorAll('.carousel-indicators button');

        function updateCarousel() {
            heroSlides.style.transform = `translateX(-${currentSlide * 100}%)`;
            
            indicators.forEach((indicator, index) => {
                indicator.classList.toggle('active', index === currentSlide);
            });
        }

        function changeSlide(direction) {
            currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
            updateCarousel();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateCarousel();
        }

        // Auto-slide toutes les 5 secondes
        let autoSlide = setInterval(() => changeSlide(1), 5000);

        // Pause auto-slide au survol
        document.querySelector('.hero').addEventListener('mouseenter', () => {
            clearInterval(autoSlide);
        });

        document.querySelector('.hero').addEventListener('mouseleave', () => {
            autoSlide = setInterval(() => changeSlide(1), 5000);
        });

        // MODAL
        const modal = document.getElementById('loginModal');

        function openModal(role = null) {
            modal.classList.add('active');
            if (role) selectRole(role);
        }

        function closeModal() {
            modal.classList.remove('active');
            document.querySelectorAll('#btn-admin, #btn-recruiter, #btn-candidate').forEach(btn => {
                btn.classList.remove('border-citron', 'bg-green-50');
                btn.classList.add('border-gray-200');
            });
            document.getElementById('role_type').value = '';
        }

        function selectRole(role) {
            document.querySelectorAll('#btn-admin, #btn-recruiter, #btn-candidate').forEach(btn => {
                btn.classList.remove('border-citron', 'bg-green-50');
                btn.classList.add('border-gray-200');
            });

            const map = {
                'admin': 'btn-admin',
                'recruteur': 'btn-recruiter',
                'candidat': 'btn-candidate'
            };
            const btn = document.getElementById(map[role]);
            if (btn) {
                btn.classList.remove('border-gray-200');
                btn.classList.add('border-citron', 'bg-green-50');
            }

            document.getElementById('role_type').value = role;

            const emailInput = document.getElementById('login_email');
            if (role === 'admin') emailInput.value = 'admin@erbec-trans.com';
            else emailInput.value = '';
        }

        // Navbar scroll
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) nav.classList.add('scrolled');
            else nav.classList.remove('scrolled');
        });
    </script>

</body>
</html>