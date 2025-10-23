@extends('layouts.app')

@section('title', 'Projets - Portfolio ZEGOU')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-indigo-50 to-purple-50 py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-gray-900 mb-6">Mes Projets</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Découvrez une sélection de mes réalisations récentes dans le développement 
            web, mobile, desktop et la cybersécurité
        </p>
    </div>
</section>

<!-- Filters -->
<section class="py-8 bg-white border-b">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-center gap-4">
            <button class="filter-btn active px-6 py-3 rounded-lg font-semibold transition" data-filter="all">
                Tous
            </button>
            <button class="filter-btn px-6 py-3 rounded-lg font-semibold transition" data-filter="web">
                Web
            </button>
            <button class="filter-btn px-6 py-3 rounded-lg font-semibold transition" data-filter="mobile">
                Mobile
            </button>
            <button class="filter-btn px-6 py-3 rounded-lg font-semibold transition" data-filter="desktop">
                Desktop
            </button>
            <button class="filter-btn px-6 py-3 rounded-lg font-semibold transition" data-filter="security">
                Cybersécurité
            </button>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" id="projects-grid">
            
            <!-- Project 1 - Web -->
            <div class="project-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300" data-category="web">
                <div class="relative h-64 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-white text-6xl opacity-50"></i>
                    <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-blue-600">
                        Web
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">E-Commerce Platform</h3>
                    <p class="text-gray-600 mb-4">
                        Plateforme e-commerce complète avec gestion des stocks, paiements en ligne et tableau de bord administrateur.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">Laravel</span>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Vue.js</span>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">MySQL</span>
                    </div>
                    <div class="flex gap-4">
                        <a href="#" class="flex-1 text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Voir détails
                        </a>
                        <a href="#" class="w-12 h-10 flex items-center justify-center border-2 border-gray-300 rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Project 2 - Mobile -->
            <div class="project-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300" data-category="mobile">
                <div class="relative h-64 bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                    <i class="fas fa-mobile-alt text-white text-6xl opacity-50"></i>
                    <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-purple-600">
                        Mobile
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Fitness Tracker App</h3>
                    <p class="text-gray-600 mb-4">
                        Application mobile de suivi d'activités physiques avec statistiques détaillées et programmes d'entraînement personnalisés.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">Flutter</span>
                        <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm">Firebase</span>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">API REST</span>
                    </div>
                    <div class="flex gap-4">
                        <a href="#" class="flex-1 text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Voir détails
                        </a>
                        <a href="#" class="w-12 h-10 flex items-center justify-center border-2 border-gray-300 rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Project 3 - Desktop -->
            <div class="project-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300" data-category="desktop">
                <div class="relative h-64 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                    <i class="fas fa-desktop text-white text-6xl opacity-50"></i>
                    <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-green-600">
                        Desktop
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Inventory Manager</h3>
                    <p class="text-gray-600 mb-4">
                        Logiciel de gestion d'inventaire pour entreprises avec fonctionnalités avancées de reporting et alertes en temps réel.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">.NET</span>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">WPF</span>
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">SQL Server</span>
                    </div>
                    <div class="flex gap-4">
                        <a href="#" class="flex-1 text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Voir détails
                        </a>
                        <a href="#" class="w-12 h-10 flex items-center justify-center border-2 border-gray-300 rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Project 4 - Security -->
            <div class="project-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300" data-category="security">
                <div class="relative h-64 bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-white text-6xl opacity-50"></i>
                    <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-red-600">
                        Cybersécurité
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Security Audit Tool</h3>
                    <p class="text-gray-600 mb-4">
                        Outil d'audit de sécurité automatisé pour détecter les vulnérabilités courantes dans les applications web.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">Python</span>
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Nmap</span>
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">OWASP</span>
                    </div>
                    <div class="flex gap-4">
                        <a href="#" class="flex-1 text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Voir détails
                        </a>
                        <a href="#" class="w-12 h-10 flex items-center justify-center border-2 border-gray-300 rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Project 5 - Web -->
            <div class="project-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300" data-category="web">
                <div class="relative h-64 bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center">
                    <i class="fas fa-blog text-white text-6xl opacity-50"></i>
                    <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-indigo-600">
                        Web
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Blog CMS Platform</h3>
                    <p class="text-gray-600 mb-4">
                        Système de gestion de contenu complet avec éditeur WYSIWYG, gestion des médias et SEO optimisé.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">Livewire</span>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Tailwind</span>
                    </div>
                    <div class="flex gap-4">
                        <a href="#" class="flex-1 text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Voir détails
                        </a>
                        <a href="#" class="w-12 h-10 flex items-center justify-center border-2 border-gray-300 rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
