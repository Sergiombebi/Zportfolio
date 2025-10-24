<!-- SECTION PROJETS -->
<section id="projets" class="py-20 relative">
    <!-- Background avec effet de verre -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 left-0 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse" style="animation-delay: 4s;"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <div class="inline-block mb-4">
                <span class="bg-indigo-100 text-indigo-600 px-4 py-2 rounded-full text-sm font-semibold">
                    RÉALISATIONS
                </span>
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Mes Projets Récents</h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Découvrez mes principales réalisations en développement mobile, web et cybersécurité
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Projet 1 - ZAuthentik -->
            <div class="glass-card rounded-2xl overflow-hidden group hover:transform hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl hover:shadow-indigo-500/20 border border-transparent hover:border-indigo-200">
                <div class="h-64 bg-gradient-to-br from-indigo-500 to-purple-600 relative overflow-hidden">
                    <img src="{{ asset('assets/Projet-Zauthentik.jpg') }}" alt="ZAuthentik - Application d'Authentification Biométrique" 
                         class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110 group-hover:brightness-75">
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-30 transition-opacity duration-300"></div>
                    <div class="absolute top-4 right-4">
                        <span class="bg-white/90 text-indigo-600 px-3 py-1 rounded-full text-sm font-semibold">Mobile</span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <a href="https://github.com/Zgit-hub237/Zauthentik" target="_blank" 
                           class="bg-white/90 text-gray-700 px-3 py-1 rounded-full text-sm font-semibold hover:bg-white transition-all duration-300 flex items-center gap-1">
                            <i class="fab fa-github"></i>
                            Code
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">ZAuthentik</h3>
                    <p class="text-gray-600 mb-4">Application d'authentification biométrique sécurisée développée avec Flutter</p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">Flutter</span>
                        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">Dart</span>
                        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">Biométrie</span>
                        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">Firebase</span>
                    </div>
                    <a href="https://github.com/Zgit-hub237/Zauthentik" target="_blank" 
                       class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold transition-all duration-300">
                        Voir le projet →
                    </a>
                </div>
            </div>
            
            <!-- Projet 2 - SAFE SCHOLAR -->
            <div class="glass-card rounded-2xl overflow-hidden group hover:transform hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl hover:shadow-green-500/20 border border-transparent hover:border-green-200">
                <div class="h-64 bg-gradient-to-br from-green-500 to-blue-600 relative overflow-hidden">
                    <img src="{{ asset('assets/Projet-SAFE-SCHOLAR.jpg') }}" alt="SAFE SCHOLAR - Plateforme Scolaire Sécurisée" 
                         class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110 group-hover:brightness-75">
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-30 transition-opacity duration-300"></div>
                    <div class="absolute top-4 right-4">
                        <span class="bg-white/90 text-green-600 px-3 py-1 rounded-full text-sm font-semibold">Web</span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <a href="https://github.com/Zgit-hub237/SAFE-SCHOLAR" target="_blank" 
                           class="bg-white/90 text-gray-700 px-3 py-1 rounded-full text-sm font-semibold hover:bg-white transition-all duration-300 flex items-center gap-1">
                            <i class="fab fa-github"></i>
                            Code
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">SAFE SCHOLAR</h3>
                    <p class="text-gray-600 mb-4">Plateforme scolaire sécurisée avec gestion des étudiants et ressources éducatives</p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Flutter</span>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Dart</span>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">MySQL</span>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Sécurité</span>
                    </div>
                    <a href="https://github.com/Zgit-hub237/SAFE-SCHOLAR" target="_blank" 
                       class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold transition-all duration-300">
                        Voir le projet →
                    </a>
                </div>
            </div>
            
            <!-- Projet 3 - AnnounceApp -->
            <div class="glass-card rounded-2xl overflow-hidden group hover:transform hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl hover:shadow-purple-500/20 border border-transparent hover:border-purple-200">
                <div class="h-64 bg-gradient-to-br from-purple-500 to-pink-600 relative overflow-hidden">
                    <img src="{{ asset('assets/Projet-AnnounceApp.jpg') }}" alt="AnnounceApp - Application d'Annonces" 
                         class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110 group-hover:brightness-75">
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-30 transition-opacity duration-300"></div>
                    <div class="absolute top-4 right-4">
                        <span class="bg-white/90 text-purple-600 px-3 py-1 rounded-full text-sm font-semibold">Mobile</span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <a href="https://github.com/Zgit-hub237/AnnounceApp" target="_blank" 
                           class="bg-white/90 text-gray-700 px-3 py-1 rounded-full text-sm font-semibold hover:bg-white transition-all duration-300 flex items-center gap-1">
                            <i class="fab fa-github"></i>
                            Code
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">AnnounceApp</h3>
                    <p class="text-gray-600 mb-4">Application mobile de publication et consultation d'annonces en temps réel</p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">Flutter</span>
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">Dart</span>
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">API REST</span>
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">SQLite</span>
                    </div>
                    <a href="https://github.com/Zgit-hub237/AnnounceApp" target="_blank" 
                       class="inline-flex items-center text-purple-600 hover:text-purple-700 font-semibold transition-all duration-300">
                        Voir le projet →
                    </a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-16">
            <p class="text-gray-600 mb-8">Vous souhaitez voir plus de mes réalisations ?</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="#accueil" class="bg-indigo-600 text-white px-8 py-4 rounded-lg hover:bg-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 font-semibold inline-flex items-center gap-2 hover:shadow-2xl hover:shadow-indigo-500/30 border border-transparent hover:border-indigo-300">
                    <i class="fas fa-home"></i>
                    Retour à l'accueil
                </a>
                <a href="https://github.com/Zgit-hub237" target="_blank" 
                   class="bg-gray-800 text-white px-8 py-4 rounded-lg hover:bg-gray-900 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 font-semibold inline-flex items-center gap-2 hover:shadow-2xl hover:shadow-gray-500/30 border border-transparent hover:border-gray-600">
                    <i class="fab fa-github"></i>
                    Voir tous mes projets
                </a>
            </div>
        </div>
    </div>
</section>

<style>
    .project-image {
        transition: all 0.5s ease-in-out;
    }
    
    .project-card:hover .project-image {
        transform: scale(1.1);
        filter: brightness(0.8);
    }
</style>