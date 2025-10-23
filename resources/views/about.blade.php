@extends('layouts.app')

@section('title', 'À propos - Portfolio ZEGOU')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-indigo-50 to-purple-50 py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-gray-900 mb-6">À propos de moi</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Développeur passionné avec une vision claire : créer des solutions technologiques 
            qui font la différence
        </p>
    </div>
</section>

<!-- Bio Section -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Image -->
            <div class="relative">
                <div class="w-full h-96 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-2xl shadow-2xl flex items-center justify-center">
                    <i class="fas fa-user text-white text-9xl opacity-20"></i>
                </div>
                <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-xl shadow-lg">
                    <div class="text-3xl font-bold text-indigo-600">5+</div>
                    <div class="text-sm text-gray-600">Ans d'expérience</div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="space-y-6">
                <h2 class="text-4xl font-bold text-gray-900">
                    ZEGOU MEGNIZON LOE
                </h2>
                
                <p class="text-lg text-gray-700 leading-relaxed">
                    Je suis un développeur passionné spécialisé en <strong>systèmes d'information</strong> 
                    et <strong>génie logiciel</strong>. Mon parcours m'a permis de maîtriser l'ensemble 
                    du cycle de développement, du mobile au web, en passant par le desktop et la cybersécurité.
                </p>
                
                <p class="text-lg text-gray-700 leading-relaxed">
                    Mon objectif est de concevoir des applications performantes, élégantes et intuitives 
                    qui répondent aux besoins réels des utilisateurs. Je crois fermement que la technologie 
                    doit être au service de l'humain.
                </p>
                
                <div class="bg-indigo-50 p-6 rounded-xl border-l-4 border-indigo-600">
                    <p class="text-gray-700 italic">
                        "La programmation n'est pas seulement une compétence, c'est un art qui nécessite 
                        créativité, rigueur et passion."
                    </p>
                </div>
                
                <div class="flex gap-4">
                    <a href="{{ route('projects') }}" class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                        Voir mes projets
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center bg-white text-indigo-600 px-6 py-3 rounded-lg border-2 border-indigo-600 hover:bg-gray-50 transition">
                        Me contacter
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Compétences Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Compétences techniques</h2>
            <p class="text-gray-600 text-lg">Technologies et outils que je maîtrise</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Frontend -->
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-palette text-blue-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 text-gray-900">Frontend</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">React / Vue.js</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">HTML / CSS / JS</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Tailwind CSS</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Backend -->
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-server text-green-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 text-gray-900">Backend</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Laravel / PHP</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Node.js</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Python</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile -->
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-mobile-alt text-purple-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 text-gray-900">Mobile</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Flutter</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">React Native</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Android / iOS</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Database -->
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-database text-indigo-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 text-gray-900">Base de données</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">MySQL / PostgreSQL</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">MongoDB</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Redis</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Desktop -->
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-desktop text-red-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 text-gray-900">Desktop</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">.NET / WPF</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Electron</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">C# / C++</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- DevOps & Tools -->
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-tools text-orange-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 text-gray-900">DevOps & Outils</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Git / GitHub</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">Docker</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">CI/CD</span>
                        <div class="flex gap-1">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="far fa-star text-gray-300"></i>
                            <i class="far fa-star text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Experience Timeline -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Parcours professionnel</h2>
            <p class="text-gray-600 text-lg">Mon évolution dans le domaine du développement</p>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <!-- Timeline Item 1 -->
            <div class="relative pl-8 pb-12 border-l-2 border-indigo-200">
                <div class="absolute -left-3 top-0 w-6 h-6 bg-indigo-600 rounded-full border-4 border-white"></div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <span class="text-sm text-indigo-600 font-semibold">2020 - Présent</span>
                    <h3 class="text-xl font-bold text-gray-900 mt-2">Développeur Full Stack Senior</h3>
                    <p class="text-gray-600 mt-2">
                        Conception et développement d'applications web, mobile et desktop complexes. 
                        Lead technique sur plusieurs projets d'envergure.
                    </p>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">Laravel</span>
                        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">React</span>
                        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">Flutter</span>
                    </div>
                </div>
            </div>
            
            <!-- Timeline Item 2 -->
            <div class="relative pl-8 pb-12 border-l-2 border-indigo-200">
                <div class="absolute -left-3 top-0 w-6 h-6 bg-indigo-600 rounded-full border-4 border-white"></div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <span class="text-sm text-indigo-600 font-semibold">2018 - 2020</span>
                    <h3 class="text-xl font-bold text-gray-900 mt-2">Développeur Web</h3>
                    <p class="text-gray-600 mt-2">
                        Développement d'applications web et API RESTful. Collaboration avec des équipes 
                        multidisciplinaires sur des projets innovants.
                    </p>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">PHP</span>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Vue.js</span>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">MySQL</span>
                    </div>
                </div>
            </div>
            
            <!-- Timeline Item 3 -->
            <div class="relative pl-8">
                <div class="absolute -left-3 top-0 w-6 h-6 bg-indigo-600 rounded-full border-4 border-white"></div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <span class="text-sm text-indigo-600 font-semibold">2016 - 2018</span>
                    <h3 class="text-xl font-bold text-gray-900 mt-2">Développeur Junior</h3>
                    <p class="text-gray-600 mt-2">
                        Débuts dans le développement web. Apprentissage des fondamentaux et participation 
                        à divers projets de taille moyenne.
                    </p>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">HTML/CSS</span>
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">JavaScript</span>
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">Bootstrap</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Travaillons ensemble</h2>
        <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
            Vous avez un projet en tête ? Discutons-en et créons quelque chose d'exceptionnel
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('contact') }}" class="inline-flex items-center bg-white text-indigo-600 px-8 py-4 rounded-lg hover:bg-gray-100 transition shadow-lg font-semibold">
                Me contacter
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
            <a href="{{ route('projects') }}" class="inline-flex items-center bg-transparent text-white px-8 py-4 rounded-lg border-2 border-white hover:bg-white hover:text-indigo-600 transition font-semibold">
                Voir mes projets
            </a>
        </div>
    </div>
</section>

@endsection