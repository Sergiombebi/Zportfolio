@extends('layouts.app')

@section('title', 'Accueil - Portfolio ZEGOU')

@section('content')

<!-- HERO SECTION -->
<section class="relative bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-100 py-4 md:py-12 overflow-hidden">
    <!-- Background Gradient Design -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 left-0 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-pulse"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-pulse" style="animation-delay: 4s;"></div>
        <div class="absolute bottom-0 right-1/3 w-64 h-64 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-pulse" style="animation-delay: 6s;"></div>
    </div>

    <!-- Curved Wave Design -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden transform rotate-180">
        <svg class="relative block w-full h-16" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="fill-current text-indigo-200 opacity-60"></path>
        </svg>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="space-y-4">
                <div class="inline-block">
                    <span class="bg-indigo-100 text-indigo-600 px-4 py-2 rounded-full text-sm font-semibold">
                        👋 Bienvenue sur mon portfolio
                    </span>
                </div>
                
                <h1 class="text-4xl md:text-6xl font-bold text-gray-900 leading-tight">
                    Salut, je suis <br>
                    <span class="gradient-text">ZEGOU MEGNIZON LOE</span>
                </h1>

                <!-- Animated Profession Text -->
                <div class="h-16">
                    <p class="text-2xl md:text-3xl font-semibold text-gray-700">
                        Je suis <span id="animated-profession" class="text-indigo-600"></span>
                        <span class="typing-cursor">|</span>
                    </p>
                </div>
                
                <p class="text-xl text-gray-600 leading-relaxed">
                    Créateur de solutions innovantes à travers le <strong>mobile</strong>, <strong>desktop</strong>, <strong>web</strong> et la <strong>cybersécurité</strong>. 
                    Passionné par la résolution de problèmes technologiques complexes.
                </p>
                
                <!-- Buttons with improved design -->
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('projects') }}" class="group inline-flex items-center bg-indigo-600 text-white px-8 py-4 rounded-lg hover:bg-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <span class="font-semibold">Voir mes projets</span>
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="group inline-flex items-center bg-white text-indigo-600 px-8 py-4 rounded-lg hover:bg-gray-50 transition-all duration-300 border-2 border-indigo-600 shadow-md hover:shadow-lg transform hover:-translate-y-1">
                        <span class="font-semibold">Me contacter</span>
                        <i class="fas fa-paper-plane ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
                
                <!-- Social Links - Improved Layout -->
                <div class="pt-4">
                    <div class="flex items-center space-x-4">
                        <h4 class="text-lg font-semibold text-gray-700 whitespace-nowrap">Suivez-moi :</h4>
                        <div class="flex space-x-3">
                            <a href="https://github.com/Zgit-hub237" target="_blank" class="social-icon w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition-all duration-300 transform hover:-translate-y-1 shadow-md hover:shadow-lg border-2 border-gray-300 hover:border-indigo-400">
                                <i class="fab fa-github text-white text-lg"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/loe-zegou-068066390/" target="_blank" class="social-icon w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-all duration-300 transform hover:-translate-y-1 shadow-md hover:shadow-lg border-2 border-gray-300 hover:border-blue-400">
                                <i class="fab fa-linkedin text-white text-lg"></i>
                            </a>
                            <a href="https://www.snapchat.com/add/z_loe237?share_id=r5pOotIgiI8&locale=en-CM" target="_blank" class="social-icon w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center hover:bg-yellow-500 transition-all duration-300 transform hover:-translate-y-1 shadow-md hover:shadow-lg border-2 border-gray-300 hover:border-yellow-400">
                                <i class="fab fa-snapchat text-white text-lg"></i>
                            </a>
                            <a href="https://www.instagram.com/z_loe237?igsh=NGgyNGY4dGU4c29q" target="_blank" class="social-icon w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition-all duration-300 transform hover:-translate-y-1 shadow-md hover:shadow-lg border-2 border-gray-300 hover:border-pink-400">
                                <i class="fab fa-instagram text-white text-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Updated Stats with Improved Design -->
                <div class="grid grid-cols-2 gap-6 pt-8">
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between mb-3">
                            <div class="text-3xl font-bold text-indigo-600">15+</div>
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-code text-indigo-600"></i>
                            </div>
                        </div>
                        <div class="text-sm text-gray-600 font-medium">Technologies maîtrisées</div>
                        <div class="mt-3 flex flex-wrap gap-1">
                            <span class="tech-badge">HTML5</span>
                            <span class="tech-badge">CSS3</span>
                            <span class="tech-badge">JavaScript</span>
                            <span class="tech-badge">Tailwind</span>
                            <span class="tech-badge">React</span>
                            <span class="tech-badge">Node.js</span>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between mb-3">
                            <div class="text-3xl font-bold text-purple-600">10+</div>
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-laptop-code text-purple-600"></i>
                            </div>
                        </div>
                        <div class="text-sm text-gray-600 font-medium">Projets académiques</div>
                        <div class="mt-3">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-purple-600 h-2 rounded-full" style="width: 85%"></div>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">Taux de réussite: 85%</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Image/Illustration -->
            <div class="relative">
                <!-- Code Background Image -->
                <div class="absolute inset-0 z-0 opacity-10">
                    <div class="w-full h-full bg-gradient-to-br from-indigo-400 to-purple-500 rounded-2xl code-bg"></div>
                </div>
                
                <!-- Main Photo Container -->
                <div class="relative z-10 photo-container">
                    <div class="w-full h-[560px] bg-gradient-to-br from-indigo-400 to-purple-500 rounded-2xl shadow-2xl flex items-center justify-center overflow-hidden border-4 border-white photo-frame">
                        <!-- Profile Photo -->
                        <img src="{{ asset('assets/Z-black.png') }}" alt="ZEGOU MEGNIZON LOE" class="w-full h-full object-cover photo-image">
                    </div>
                    
                    <!-- Floating Code Elements -->
                    <div class="absolute -top-6 -right-6 code-element">
                        <div class="w-16 h-16 bg-indigo-500 rounded-lg flex items-center justify-center text-white font-mono text-xs opacity-90 border-2 border-white shadow-lg">
                            &lt;code/&gt;
                        </div>
                    </div>
                    <div class="absolute -bottom-6 -left-6 code-element">
                        <div class="w-20 h-20 bg-purple-500 rounded-full flex items-center justify-center text-white font-mono text-sm opacity-90 border-2 border-white shadow-lg">
                            { }
                        </div>
                    </div>
                    <div class="absolute -top-8 left-1/4 code-element">
                        <div class="w-12 h-12 bg-pink-500 rounded-lg flex items-center justify-center text-white font-mono text-xs opacity-90 border-2 border-white shadow-lg">
                            div
                        </div>
                    </div>
                    <div class="absolute -bottom-8 right-1/4 code-element">
                        <div class="w-14 h-14 bg-yellow-500 rounded-lg flex items-center justify-center text-white font-mono text-xs opacity-90 border-2 border-white shadow-lg">
                            css
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .typing-cursor {
        animation: blink 1s infinite;
        color: #4F46E5;
    }
    
    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0; }
    }
    
    .photo-container {
        perspective: 1000px;
    }
    
    .photo-frame {
        transform-style: preserve-3d;
        transition: all 0.3s ease;
        box-shadow: 
            0 20px 40px rgba(0,0,0,0.1),
            0 0 0 1px rgba(255,255,255,0.8),
            0 0 0 4px rgba(99, 102, 241, 0.3),
            0 0 0 8px rgba(139, 92, 246, 0.2);
    }
    
    .photo-image {
        transition: transform 0.3s ease;
    }
    
    .code-bg {
        background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23637eea' fill-opacity='0.4' fill-rule='evenodd'/%3E%3C/svg%3E");
        animation: float 6s ease-in-out infinite;
    }
    
    .code-element {
        animation: float 3s ease-in-out infinite;
        animation-delay: calc(var(--delay, 0) * 1s);
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    .social-icon {
        border: 2px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .tech-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .gradient-wave {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        height: 4px;
        border-radius: 2px;
        margin: 8px 0;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const professions = [
            "ÉTUDIANT EN MASTER I SIGL",
            "DÉVELOPPEUR MOBILE",
            "DÉVELOPPEUR DESKTOP",
            "DÉVELOPPEUR WEB",
            "PASSIONNÉ DE CYBERSÉCURITÉ",
            "CRÉATEUR DE SOLUTIONS INNOVANTES"
        ];
        
        const professionElement = document.getElementById('animated-profession');
        let currentProfessionIndex = 0;
        let currentCharIndex = 0;
        let isDeleting = false;
        let typingSpeed = 100;
        let deletingSpeed = 50;
        let pauseTime = 2000;
        
        function typeProfession() {
            const currentProfession = professions[currentProfessionIndex];
            
            if (isDeleting) {
                // Delete text
                professionElement.textContent = currentProfession.substring(0, currentCharIndex - 1);
                currentCharIndex--;
                typingSpeed = deletingSpeed;
            } else {
                // Type text
                professionElement.textContent = currentProfession.substring(0, currentCharIndex + 1);
                currentCharIndex++;
                typingSpeed = 100;
            }
            
            if (!isDeleting && currentCharIndex === currentProfession.length) {
                // Finished typing, pause then start deleting
                isDeleting = true;
                typingSpeed = pauseTime;
            } else if (isDeleting && currentCharIndex === 0) {
                // Finished deleting, move to next profession
                isDeleting = false;
                currentProfessionIndex = (currentProfessionIndex + 1) % professions.length;
                typingSpeed = 500; // Pause before starting next profession
            }
            
            setTimeout(typeProfession, typingSpeed);
        }
        
        // Start the typing animation
        setTimeout(typeProfession, 1000);
        
        // 3D Photo Tilt Effect
        const photoContainer = document.querySelector('.photo-frame');
        const photoImage = document.querySelector('.photo-image');
        
        if (photoContainer) {
            photoContainer.addEventListener('mousemove', (e) => {
                const { left, top, width, height } = photoContainer.getBoundingClientRect();
                const x = (e.clientX - left) / width;
                const y = (e.clientY - top) / height;
                
                const rotateY = (x - 0.5) * 20; // -10 to 10 degrees
                const rotateX = (0.5 - y) * 20; // -10 to 10 degrees
                
                const scale = 1.05;
                const translateZ = 10;
                
                photoContainer.style.transform = `
                    perspective(1000px)
                    rotateX(${rotateX}deg)
                    rotateY(${rotateY}deg)
                    scale(${scale})
                    translateZ(${translateZ}px)
                `;
                
                // Shadow effect based on mouse position
                const shadowX = (x - 0.5) * 20;
                const shadowY = (y - 0.5) * 20;
                photoContainer.style.boxShadow = `
                    ${shadowX}px ${shadowY}px 40px rgba(0,0,0,0.2),
                    0 0 0 1px rgba(255,255,255,0.8),
                    0 0 0 4px rgba(99, 102, 241, 0.3),
                    0 0 0 8px rgba(139, 92, 246, 0.2)
                `;
            });
            
            photoContainer.addEventListener('mouseleave', () => {
                photoContainer.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale(1) translateZ(0)';
                photoContainer.style.boxShadow = `
                    0 20px 40px rgba(0,0,0,0.1),
                    0 0 0 1px rgba(255,255,255,0.8),
                    0 0 0 4px rgba(99, 102, 241, 0.3),
                    0 0 0 8px rgba(139, 92, 246, 0.2)
                `;
            });
        }
        
        // Set animation delays for code elements
        document.querySelectorAll('.code-element').forEach((el, index) => {
            el.style.setProperty('--delay', index * 0.5);
        });
    });
</script>

@endsection