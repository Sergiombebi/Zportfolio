@extends('layouts.app')

@section('title', 'Portfolio ZEGOU MEGNIZON LOE')

@section('content')

<!-- Inclure toutes les sections -->
@include('sections.hero')
@include('sections.about')
@include('sections.skills')
@include('sections.projects')
@include('sections.contact')

<!-- Styles et scripts spécifiques à la home -->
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
                professionElement.textContent = currentProfession.substring(0, currentCharIndex - 1);
                currentCharIndex--;
                typingSpeed = deletingSpeed;
            } else {
                professionElement.textContent = currentProfession.substring(0, currentCharIndex + 1);
                currentCharIndex++;
                typingSpeed = 100;
            }
            
            if (!isDeleting && currentCharIndex === currentProfession.length) {
                isDeleting = true;
                typingSpeed = pauseTime;
            } else if (isDeleting && currentCharIndex === 0) {
                isDeleting = false;
                currentProfessionIndex = (currentProfessionIndex + 1) % professions.length;
                typingSpeed = 500;
            }
            
            setTimeout(typeProfession, typingSpeed);
        }
        
        setTimeout(typeProfession, 1000);
        
        // 3D Photo Tilt Effect
        const photoContainer = document.querySelector('.photo-frame');
        
        if (photoContainer) {
            photoContainer.addEventListener('mousemove', (e) => {
                const { left, top, width, height } = photoContainer.getBoundingClientRect();
                const x = (e.clientX - left) / width;
                const y = (e.clientY - top) / height;
                
                const rotateY = (x - 0.5) * 20;
                const rotateX = (0.5 - y) * 20;
                
                const scale = 1.05;
                const translateZ = 10;
                
                photoContainer.style.transform = `
                    perspective(1000px)
                    rotateX(${rotateX}deg)
                    rotateY(${rotateY}deg)
                    scale(${scale})
                    translateZ(${translateZ}px)
                `;
            });
            
            photoContainer.addEventListener('mouseleave', () => {
                photoContainer.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale(1) translateZ(0)';
            });
        }
        
        document.querySelectorAll('.code-element').forEach((el, index) => {
            el.style.setProperty('--delay', index * 0.5);
        });
    });
</script>

@endsection