<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio de ZEGOU MEGNIZON LOE - Développeur Full-Stack, Expert Cybersécurité, Designer UI/UX et Architecte Solutions">
    <meta name="keywords" content="développeur, portfolio, full-stack, cybersécurité, UI/UX, solutions">
    <meta name="author" content="ZEGOU MEGNIZON LOE">
    
    <!-- Open Graph -->
    <meta property="og:title" content="ZEGOU MEGNIZON LOE - Portfolio Professionnel">
    <meta property="og:description" content="Développeur passionné créant des solutions innovantes dans le mobile, web, desktop et la cybersécurité">
    <meta property="og:type" content="website">
    
    <title>@yield('title', 'ZEGOU MEGNIZON LOE - Portfolio Professionnel')</title>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://cdn.tailwindcss.com" as="script">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.2);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%);
            background-attachment: fixed;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* Loading Screen */
        #loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
        }
        
        .loader {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .gradient-text {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .gradient-bg {
            background: var(--primary-gradient);
        }
        
        .secondary-gradient {
            background: var(--secondary-gradient);
        }
        
        .contact-btn {
            background: var(--primary-gradient);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .contact-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .contact-btn:hover::before {
            left: 100%;
        }
        
        .contact-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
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
            background: var(--primary-gradient);
            color: white;
            font-weight: bold;
            font-size: 18px;
            transition: transform 0.3s ease;
        }
        
        .logo-icon:hover {
            transform: rotate(15deg) scale(1.1);
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 500;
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
            background: var(--primary-gradient);
            border-radius: 3px;
        }

        /* Mobile Menu */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
        }
        
        #mobile-menu.show {
            display: block;
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animated Background */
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
            0%, 100% { 
                transform: translateY(0) rotate(0deg) scale(1); 
            }
            50% { 
                transform: translateY(-20px) rotate(180deg) scale(1.05); 
            }
        }

        /* Glass Effect */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        /* Tech Badge */
        .tech-badge {
            display: inline-block;
            background: var(--primary-gradient);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            margin: 3px;
            transition: all 0.3s ease;
        }
        
        .tech-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        /* Typing Animation */
        .typing-cursor {
            animation: blink 1s infinite;
            font-weight: 300;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }
        
        /* Back to Top Button */
        #back-to-top {
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        #back-to-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        /* Section Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Progress Bar */
        .progress-bar {
            width: 100%;
            height: 6px;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 3px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: var(--primary-gradient);
            border-radius: 3px;
            transition: width 1s ease-in-out;
        }
        
        /* Social Media Icons */
        .social-icon {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .social-icon::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .social-icon:hover::before {
            left: 100%;
        }
        
        .social-icon:hover {
            transform: translateY(-3px) scale(1.1);
        }
        
        /* Particle Effect */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .particle {
            position: absolute;
            background: var(--primary-gradient);
            border-radius: 50%;
            opacity: 0.3;
            animation: float-particle 15s infinite linear;
        }
        
        @keyframes float-particle {
            0% {
                transform: translateY(100vh) rotate(0deg);
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
            }
        }
        
        /* Responsive Design Improvements */
        @media (max-width: 768px) {
            .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .glass-card {
                margin: 0.5rem;
            }
            
            .bg-bubble {
                display: none;
            }
        }
        
        /* Print Styles */
        @media print {
            .animated-bg,
            #back-to-top,
            .contact-btn,
            .social-icon {
                display: none !important;
            }
            
            .glass-card {
                background: white;
                border: 1px solid #ccc;
                box-shadow: none;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Loading Screen -->
    <div id="loading-screen">
        <div class="loader"></div>
        <div class="text-white text-lg font-semibold mt-4">Chargement du portfolio...</div>
    </div>
    
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="bg-bubble w-72 h-72 top-10 left-10 opacity-30" style="animation-delay: 0s;"></div>
        <div class="bg-bubble w-96 h-96 top-20 right-10 opacity-20" style="animation-delay: 2s;"></div>
        <div class="bg-bubble w-64 h-64 bottom-20 left-20 opacity-25" style="animation-delay: 4s;"></div>
        <div class="bg-bubble w-80 h-80 bottom-10 right-20 opacity-30" style="animation-delay: 1s;"></div>
        <div class="bg-bubble w-56 h-56 top-1/2 left-1/3 opacity-15" style="animation-delay: 3s;"></div>
    </div>
    
    <!-- Particle Effect -->
    <div class="particles" id="particles-container"></div>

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
                        <i class="fas fa-home mr-2"></i>Accueil
                    </a>
                    <a href="#apropos" class="nav-link text-gray-700 hover:text-indigo-600 font-medium">
                        <i class="fas fa-user mr-2"></i>À propos
                    </a>
                    <a href="#competences" class="nav-link text-gray-700 hover:text-indigo-600 font-medium">
                        <i class="fas fa-code mr-2"></i>Compétences
                    </a>
                    <a href="#projets" class="nav-link text-gray-700 hover:text-indigo-600 font-medium">
                        <i class="fas fa-project-diagram mr-2"></i>Projets
                    </a>
                    <a href="#contact" class="nav-link text-gray-700 hover:text-indigo-600 font-medium">
                        <i class="fas fa-envelope mr-2"></i>Contact
                    </a>
                    
                    <!-- Contact Button -->
                    <a href="#contact" class="contact-btn px-6 py-2 rounded-full text-white font-medium ml-4 flex items-center">
                        <i class="fas fa-paper-plane mr-2"></i>Me Contacter
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-700 hover:text-indigo-600 transition-colors">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-2 bg-white/95 rounded-lg mt-2 shadow-lg">
                <a href="#accueil" class="nav-link block py-3 px-4 text-indigo-600 font-medium active-section">
                    <i class="fas fa-home mr-3"></i>Accueil
                </a>
                <a href="#apropos" class="nav-link block py-3 px-4 text-gray-700 hover:text-indigo-600 transition-colors">
                    <i class="fas fa-user mr-3"></i>À propos
                </a>
                <a href="#competences" class="nav-link block py-3 px-4 text-gray-700 hover:text-indigo-600 transition-colors">
                    <i class="fas fa-code mr-3"></i>Compétences
                </a>
                <a href="#projets" class="nav-link block py-3 px-4 text-gray-700 hover:text-indigo-600 transition-colors">
                    <i class="fas fa-project-diagram mr-3"></i>Projets
                </a>
                <a href="#contact" class="nav-link block py-3 px-4 text-gray-700 hover:text-indigo-600 transition-colors">
                    <i class="fas fa-envelope mr-3"></i>Contact
                </a>
                <a href="#contact" class="block mt-4 contact-btn px-6 py-3 rounded-full text-white font-medium text-center mx-4">
                    <i class="fas fa-paper-plane mr-2"></i>Me Contacter
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="relative z-10">
        @yield('content')
    </main>

    <!-- Back to Top Button -->
    <button id="back-to-top" class="fixed bottom-8 right-8 w-12 h-12 gradient-bg text-white rounded-full shadow-lg flex items-center justify-center opacity-0 invisible transition-all duration-300 z-40">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Footer -->
    <footer class="bg-gray-900/90 backdrop-blur-md text-white py-12 mt-20 border-t border-gray-700/50">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- About -->
                <div class="md:col-span-2">
                    <h3 class="text-xl font-bold mb-4 gradient-text">ZEGOU MEGNIZON LOE</h3>
                    <p class="text-gray-400 mb-4">
                        Développeur passionné créant des solutions innovantes dans le mobile, web, desktop et la cybersécurité. 
                        Toujours à la recherche de nouveaux défis et opportunités pour mettre mes compétences au service de projets ambitieux.
                    </p>
                    <div class="flex space-x-4">
                        <a href="mailto:zeguemegnizou237@gmail.com" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fas fa-envelope mr-2"></i>zeguemegnizou237@gmail.com
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Navigation</h4>
                    <ul class="space-y-2">
                        <li><a href="#accueil" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Accueil</a></li>
                        <li><a href="#apropos" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>À propos</a></li>
                        <li><a href="#competences" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Compétences</a></li>
                        <li><a href="#projets" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Projets</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs"></i>Contact</a></li>
                    </ul>
                </div>
                
                <!-- Social -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Réseaux sociaux</h4>
                    <div class="flex space-x-4">
                        <a href="https://github.com/Zgit-hub237" target="_blank" class="social-icon w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition-colors">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/loe-zegou-068066390/" target="_blank" class="social-icon w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="https://www.snapchat.com/add/z_loe237?share_id=r5pOotIgiI8&locale=en-CM" target="_blank" class="social-icon w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-yellow-500 transition-colors">
                            <i class="fab fa-snapchat"></i>
                        </a>
                        <a href="https://www.instagram.com/z_loe237?igsh=NGgyNGY4dGU4c29q" target="_blank" class="social-icon w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                    
                    <div class="mt-6">
                        <h4 class="text-lg font-semibold mb-4">Télécharger mon CV</h4>
                        <a href="#" class="contact-btn px-4 py-2 rounded-full text-white font-medium text-sm inline-flex items-center">
                            <i class="fas fa-download mr-2"></i>CV PDF
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} ZEGOU MEGNIZON LOE. Tous droits réservés.</p>
                <p class="text-sm mt-2">Développé avec <i class="fas fa-heart text-red-500 mx-1"></i> et beaucoup de café</p>
            </div>
        </div>
    </footer>

    <!-- Enhanced JavaScript -->
    <script>
        // Loading Screen
        window.addEventListener('load', function() {
            const loadingScreen = document.getElementById('loading-screen');
            setTimeout(() => {
                loadingScreen.style.opacity = '0';
                loadingScreen.style.visibility = 'hidden';
            }, 500);
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            mobileMenu.classList.toggle('show');
            // Change icon based on menu state
            const icon = mobileMenuBtn.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                icon.className = 'fas fa-bars text-2xl';
            } else {
                icon.className = 'fas fa-times text-2xl';
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInsideNav = event.target.closest('nav');
            if (!isClickInsideNav && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
                mobileMenu.classList.remove('show');
                mobileMenuBtn.querySelector('i').className = 'fas fa-bars text-2xl';
            }
        });

        // Active Navigation on Scroll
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

                // Back to Top Button Visibility
                const backToTopBtn = document.getElementById('back-to-top');
                if (current !== 'accueil' && current !== '') {
                    backToTopBtn.classList.remove('opacity-0', 'invisible');
                    backToTopBtn.classList.add('opacity-100', 'visible');
                } else {
                    backToTopBtn.classList.remove('opacity-100', 'visible');
                    backToTopBtn.classList.add('opacity-0', 'invisible');
                }
            }

            window.addEventListener('scroll', updateActiveNavLink);
            
            // Smooth Scroll for Navigation Links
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
                    
                    // Close mobile menu after click
                    mobileMenu.classList.add('hidden');
                    mobileMenu.classList.remove('show');
                    mobileMenuBtn.querySelector('i').className = 'fas fa-bars text-2xl';
                });
            });

            // Typing Animation for Profession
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

            // Start typing animation
            if (professionElement) {
                setTimeout(typeProfession, 1000);
            }

            // Back to Top Button
            const backToTopBtn = document.getElementById('back-to-top');
            backToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Scroll Animation for Elements
            const fadeElements = document.querySelectorAll('.fade-in');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            fadeElements.forEach(element => {
                observer.observe(element);
            });

            // Particle Effect
            function createParticles() {
                const container = document.getElementById('particles-container');
                const particleCount = 30;
                
                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.classList.add('particle');
                    
                    // Random properties
                    const size = Math.random() * 10 + 5;
                    const posX = Math.random() * 100;
                    const duration = Math.random() * 20 + 10;
                    const delay = Math.random() * 5;
                    
                    particle.style.width = `${size}px`;
                    particle.style.height = `${size}px`;
                    particle.style.left = `${posX}%`;
                    particle.style.animationDuration = `${duration}s`;
                    particle.style.animationDelay = `${delay}s`;
                    
                    container.appendChild(particle);
                }
            }
            
            createParticles();

            // Progress Bar Animation
            const progressBars = document.querySelectorAll('.progress-fill');
            
            function animateProgressBars() {
                progressBars.forEach(bar => {
                    const targetWidth = bar.getAttribute('data-width');
                    bar.style.width = targetWidth;
                });
            }
            
            // Animate progress bars when they come into view
            const progressObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateProgressBars();
                    }
                });
            });
            
            document.querySelectorAll('.progress-bar').forEach(bar => {
                progressObserver.observe(bar);
            });
        });

        // Add CSS for print media
        const style = document.createElement('style');
        style.textContent = `
            @media print {
                .animated-bg,
                #back-to-top,
                .contact-btn,
                .social-icon,
                nav,
                footer {
                    display: none !important;
                }
                
                .glass-card {
                    background: white !important;
                    border: 1px solid #ccc !important;
                    box-shadow: none !important;
                    backdrop-filter: none !important;
                }
                
                body {
                    background: white !important;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>