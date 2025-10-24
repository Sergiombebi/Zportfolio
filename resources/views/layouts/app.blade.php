<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ZEGOU MEGNIZON LOE - Portfolio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .contact-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .contact-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .logo-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 8px;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #4F46E5;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link.active-section {
            color: #4F46E5 !important;
            font-weight: 600;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 8px;
            position: relative;
        }

        .nav-link.active-section::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 3px;
        }

        /* Effet de surlignage pour le menu mobile */
        #mobile-menu .active-section {
            color: #4F46E5 !important;
            font-weight: 600;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 8px;
            margin: 2px 0;
        }

        /* Background animé pour toutes les pages */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-bubble {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        /* Sections avec effet de verre */
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
        }

        /* Badge de technologie */
        .tech-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            margin: 2px;
        }

        /* Curseur de frappe */
        .typing-cursor {
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Background animé pour toutes les pages -->
    <div class="animated-bg">
        <div class="bg-bubble w-72 h-72 top-10 left-10 opacity-30" style="animation-delay: 0s;"></div>
        <div class="bg-bubble w-96 h-96 top-20 right-10 opacity-20" style="animation-delay: 2s;"></div>
        <div class="bg-bubble w-64 h-64 bottom-20 left-20 opacity-25" style="animation-delay: 4s;"></div>
        <div class="bg-bubble w-80 h-80 bottom-10 right-20 opacity-30" style="animation-delay: 1s;"></div>
        <div class="bg-bubble w-56 h-56 top-1/2 left-1/3 opacity-15" style="animation-delay: 3s;"></div>
    </div>

    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-200/50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="logo-container">
                    <div class="logo-icon">
                        ZL
                    </div>
                    <div class="text-2xl font-bold gradient-text">
                        ZEGOU LOE
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-2 items-center">
                    <a href="#accueil" class="nav-link active-section text-indigo-600 font-medium">
                        Accueil
                    </a>
                    <a href="#apropos" class="nav-link text-gray-700 hover:text-indigo-600 font-medium">
                        À propos
                    </a>
                    <a href="#competences" class="nav-link text-gray-700 hover:text-indigo-600 font-medium">
                        Compétences
                    </a>
                    <a href="#projets" class="nav-link text-gray-700 hover:text-indigo-600 font-medium">
                        Projets
                    </a>
                    <a href="#contact" class="nav-link text-gray-700 hover:text-indigo-600 font-medium">
                        Contact
                    </a>
                    
                    <!-- Bouton Contact -->
                    <a href="#contact" class="contact-btn px-6 py-2 rounded-full text-white font-medium ml-4">
                        Me Contacter
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-2">
                <a href="#accueil" class="nav-link block py-3 px-4 text-indigo-600 font-medium active-section">Accueil</a>
                <a href="#apropos" class="nav-link block py-3 px-4 text-gray-700 hover:text-indigo-600">À propos</a>
                <a href="#competences" class="nav-link block py-3 px-4 text-gray-700 hover:text-indigo-600">Compétences</a>
                <a href="#projets" class="nav-link block py-3 px-4 text-gray-700 hover:text-indigo-600">Projets</a>
                <a href="#contact" class="nav-link block py-3 px-4 text-gray-700 hover:text-indigo-600">Contact</a>
                <a href="#contact" class="block mt-4 contact-btn px-6 py-3 rounded-full text-white font-medium text-center">
                    Me Contacter
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content - Toutes les sections sur une seule page -->
    <main class="relative z-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900/90 backdrop-blur-md text-white py-12 mt-20 border-t border-gray-700/50">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-xl font-bold mb-4 gradient-text">ZEGOU MEGNIZON LOE</h3>
                    <p class="text-gray-400">
                        Développeur passionné créant des solutions innovantes dans le mobile, web, desktop et la cybersécurité.
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Liens rapides</h4>
                    <ul class="space-y-2">
                        <li><a href="#accueil" class="text-gray-400 hover:text-white transition">Accueil</a></li>
                        <li><a href="#apropos" class="text-gray-400 hover:text-white transition">À propos</a></li>
                        <li><a href="#competences" class="text-gray-400 hover:text-white transition">Compétences</a></li>
                        <li><a href="#projets" class="text-gray-400 hover:text-white transition">Projets</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Social -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Suivez-moi</h4>
                    <div class="flex space-x-4">
                        <a href="https://github.com/Zgit-hub237" target="_blank" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/loe-zegou-068066390/" target="_blank" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="https://www.snapchat.com/add/z_loe237?share_id=r5pOotIgiI8&locale=en-CM" target="_blank" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-yellow-500 transition">
                            <i class="fab fa-snapchat"></i>
                        </a>
                        <a href="https://www.instagram.com/z_loe237?igsh=NGgyNGY4dGU4c29q" target="_blank" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} ZEGOU MEGNIZON LOE. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Script pour la navigation active -->
    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Navigation active au scroll
        document.addEventListener('DOMContentLoaded', function() {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');

            function updateActiveNavLink() {
                let current = '';
                const scrollY = window.pageYOffset;

                sections.forEach(section => {
                    const sectionHeight = section.offsetHeight;
                    const sectionTop = section.offsetTop - 100;
                    const sectionId = section.getAttribute('id');

                    if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                        current = sectionId;
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('active-section', 'text-indigo-600');
                    link.classList.add('text-gray-700');
                    
                    if (link.getAttribute('href') === `#${current}`) {
                        link.classList.add('active-section', 'text-indigo-600');
                        link.classList.remove('text-gray-700');
                    }
                });
            }

            window.addEventListener('scroll', updateActiveNavLink);
            
            // Gestion du clic sur les liens de navigation
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetSection = document.querySelector(targetId);
                    
                    if (targetSection) {
                        targetSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                    
                    // Fermer le menu mobile après clic
                    mobileMenu.classList.add('hidden');
                });
            });

            // Animation du texte de profession
            const professions = ['Développeur Full-Stack', 'Expert Cybersécurité', 'Designer UI/UX', 'Architecte Solutions'];
            const professionElement = document.getElementById('animated-profession');
            let currentProfession = 0;
            let currentChar = 0;
            let isDeleting = false;
            let typingSpeed = 100;

            function typeProfession() {
                const currentText = professions[currentProfession];
                
                if (isDeleting) {
                    professionElement.textContent = currentText.substring(0, currentChar - 1);
                    currentChar--;
                    typingSpeed = 50;
                } else {
                    professionElement.textContent = currentText.substring(0, currentChar + 1);
                    currentChar++;
                    typingSpeed = 100;
                }

                if (!isDeleting && currentChar === currentText.length) {
                    typingSpeed = 1500;
                    isDeleting = true;
                } else if (isDeleting && currentChar === 0) {
                    isDeleting = false;
                    currentProfession = (currentProfession + 1) % professions.length;
                    typingSpeed = 500;
                }

                setTimeout(typeProfession, typingSpeed);
            }

            // Démarrer l'animation
            if (professionElement) {
                setTimeout(typeProfession, 1000);
            }
        });
    </script>

</body>
</html>