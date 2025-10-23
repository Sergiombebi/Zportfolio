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
        }
        
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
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
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="logo-container">
                    <div class="logo-icon">
                        SP
                    </div>
                    <div class="text-2xl font-bold gradient-text">
                        Solution Provider
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }} text-gray-700 hover:text-indigo-600 font-medium">
                        Accueil
                    </a>
                    <a href="{{ route('about') }}" class="nav-link {{ request()->is('about') ? 'active' : '' }} text-gray-700 hover:text-indigo-600 font-medium">
                        À propos
                    </a>
                    <a href="{{ route('projects') }}" class="nav-link {{ request()->is('projects*') ? 'active' : '' }} text-gray-700 hover:text-indigo-600 font-medium">
                        Projets
                    </a>
                    <a href="{{ route('blog') }}" class="nav-link {{ request()->is('blog*') ? 'active' : '' }} text-gray-700 hover:text-indigo-600 font-medium">
                        Blog
                    </a>
                    <a href="{{ route('contact') }}" class="nav-link {{ request()->is('contact') ? 'active' : '' }} text-gray-700 hover:text-indigo-600 font-medium">
                        Contact
                    </a>
                    
                    <!-- Bouton Contact -->
                    <a href="{{ route('contact') }}" class="contact-btn px-6 py-2 rounded-full text-white font-medium">
                        Me Contacter
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <a href="/" class="block py-2 text-gray-700 hover:text-indigo-600">Accueil</a>
                <a href="{{ route('about') }}" class="block py-2 text-gray-700 hover:text-indigo-600">À propos</a>
                <a href="{{ route('projects') }}" class="block py-2 text-gray-700 hover:text-indigo-600">Projets</a>
                <a href="{{ route('blog') }}" class="block py-2 text-gray-700 hover:text-indigo-600">Blog</a>
                <a href="{{ route('contact') }}" class="block py-2 text-gray-700 hover:text-indigo-600">Contact</a>
                <a href="{{ route('contact') }}" class="block mt-4 contact-btn px-6 py-2 rounded-full text-white font-medium text-center">
                    Me Contacter
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-20">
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
                        <li><a href="/" class="text-gray-400 hover:text-white transition">Accueil</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">À propos</a></li>
                        <li><a href="{{ route('projects') }}" class="text-gray-400 hover:text-white transition">Projets</a></li>
                        <li><a href="{{ route('blog') }}" class="text-gray-400 hover:text-white transition">Blog</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Social -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Suivez-moi</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition">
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

    <!-- Mobile Menu Script -->
    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

</body>
</html>