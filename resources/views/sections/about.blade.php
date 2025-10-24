<!-- ABOUT SECTION -->
<section id="apropos" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Image Section -->
            <div class="relative">
                <div class="glass-card p-10 rounded-3xl shadow-2xl">
                    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-1">
                        <img src="{{ asset('assets/Z-black.png') }}" alt="ZEGOU MEGNIZON LOE" class="w-full h-98 object-cover rounded-2xl">
                    </div>
                </div>
                
                <!-- Experience Badges -->
                <div class="absolute -bottom-6 -left-6 glass-card p-4 rounded-2xl shadow-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-trophy text-white text-xl"></i>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-gray-900">1+</div>
                            <div class="text-sm text-gray-600">Années d'expérience</div>
                        </div>
                    </div>
                </div>
                
                <div class="absolute -top-6 -right-6 glass-card p-4 rounded-2xl shadow-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-project-diagram text-white text-xl"></i>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-gray-900">3+</div>
                            <div class="text-sm text-gray-600">Projets réalisés</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="space-y-6">
                <div class="inline-block">
                    <span class="bg-indigo-100 text-indigo-600 px-4 py-2 rounded-full text-sm font-semibold">
                        À PROPOS DE MOI
                    </span>
                </div>
                
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900">
                    Développeur Passionné & <span class="gradient-text">Solution Provider</span>
                </h2>
                
                <p class="text-lg text-gray-600 leading-relaxed">
                    Étudiant en Master professionnelle en Sisteme d'information et Genie Logiciel à l'Université de Yaoundé I, je m'intéresse aux domaines de la 
                    cybersécurité, du cloud computing et des systèmes réseaux. Fort d'une première expérience en développement 
                    web et mobile chez PIALOA Technologie, je combine créativité, rigueur et curiosité technologique pour concevoir 
                    des solutions numériques modernes, performantes et sécurisées. Passionné par l'innovation et l'apprentissage 
                    continu, je cherche à bâtir une carrière alliant développement logiciel et sécurité informatique.
                </p>

                <!-- Skills Progress avec couleurs différentes -->
                <div class="space-y-4">
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="font-semibold text-gray-700">Développement Mobile</span>
                            <span class="text-green-600 font-bold">80%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="skill-progress h-3 rounded-full bg-gradient-to-r from-green-400 to-green-600" style="width: 80%"></div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="font-semibold text-gray-700">Développement Web</span>
                            <span class="text-blue-600 font-bold">75%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="skill-progress h-3 rounded-full bg-gradient-to-r from-blue-400 to-blue-600" style="width: 75%"></div>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="font-semibold text-gray-700">Développement Desktop</span>
                            <span class="text-purple-600 font-bold">70%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="skill-progress h-3 rounded-full bg-gradient-to-r from-purple-400 to-purple-600" style="width: 70%"></div>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="font-semibold text-gray-700">Cybersécurité</span>
                            <span class="text-indigo-600 font-bold">70%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="skill-progress h-3 rounded-full bg-gradient-to-r from-indigo-400 to-indigo-600" style="width: 70%"></div>
                        </div>
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="flex flex-wrap gap-4 pt-6">
                    <a href="#contact" class="bg-indigo-600 text-white px-8 py-4 rounded-lg hover:bg-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 font-semibold">
                        Me Contacter
                    </a>
                    <a href="{{ asset('assets/CV.pdf') }}" download class="bg-white text-indigo-600 px-8 py-4 rounded-lg hover:bg-gray-50 transition-all duration-300 border-2 border-indigo-600 shadow-md hover:shadow-lg transform hover:-translate-y-1 font-semibold flex items-center gap-2">
                        <i class="fas fa-download"></i>
                        Télécharger mon CV
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .skill-progress {
        position: relative;
        overflow: hidden;
    }
    
    .skill-progress::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        animation: shimmer 2s infinite;
    }
    
    @keyframes shimmer {
        0% {
            left: -100%;
        }
        100% {
            left: 100%;
        }
    }
</style>

<script>
    // Animation des barres de compétences au scroll
    document.addEventListener('DOMContentLoaded', function() {
        const skillBars = document.querySelectorAll('.skill-progress');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const skillBar = entry.target;
                    const width = skillBar.style.width;
                    skillBar.style.width = '0';
                    
                    setTimeout(() => {
                        skillBar.style.transition = 'width 1.5s ease-in-out';
                        skillBar.style.width = width;
                    }, 200);
                    
                    observer.unobserve(skillBar);
                }
            });
        }, { threshold: 0.5 });
        
        skillBars.forEach(bar => {
            observer.observe(bar);
        });
    });
</script>