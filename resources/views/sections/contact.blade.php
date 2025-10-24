<!-- SECTION CONTACT -->
<section id="contact" class="py-20 relative">
    <!-- Background avec effet de verre -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 left-0 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse" style="animation-delay: 4s;"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <div class="inline-block mb-4">
                    <span class="bg-indigo-100 text-indigo-600 px-4 py-2 rounded-full text-sm font-semibold">
                        CONTACT
                    </span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Travaillons Ensemble</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Discutons de votre prochain projet et transformons vos idées en réalité
                </p>
            </div>

            <div class="glass-card rounded-2xl shadow-2xl overflow-hidden">
                <div class="grid md:grid-cols-2">
                    <!-- Informations de contact -->
                    <div class="bg-gradient-to-br from-indigo-600 to-purple-700 p-8 text-white">
                        <h2 class="text-3xl font-bold mb-6">Parlons de votre projet</h2>
                        <p class="text-indigo-100 mb-8 leading-relaxed">
                            Passionné par l'innovation et les défis technologiques, je suis toujours ouvert à de nouvelles collaborations. 
                            N'hésitez pas à me contacter pour discuter de vos idées.
                        </p>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-envelope text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Email</h4>
                                    <p class="text-indigo-100">zegouloe237@gmail.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-phone text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Téléphone</h4>
                                    <p class="text-indigo-100">+237 693 454 977</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Localisation</h4>
                                    <p class="text-indigo-100">YDE-NSIMEYON II, YAOUNDÉ<br>Cameroun</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-8 pt-8 border-t border-indigo-400">
                            <h3 class="text-lg font-semibold mb-4">Suivez-moi</h3>
                            <div class="flex space-x-4">
                                <a href="https://github.com/Zgit-hub237" target="_blank" class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center hover:bg-indigo-400 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                                    <i class="fab fa-github text-white"></i>
                                </a>
                                <a href="https://www.linkedin.com/in/loe-zegou-068066390/" target="_blank" class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center hover:bg-blue-500 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                                    <i class="fab fa-linkedin text-white"></i>
                                </a>
                                <a href="https://www.snapchat.com/add/z_loe237?share_id=r5pOotIgiI8&locale=en-CM" target="_blank" class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center hover:bg-yellow-500 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                                    <i class="fab fa-snapchat text-white"></i>
                                </a>
                                <a href="https://www.instagram.com/z_loe237?igsh=NGgyNGY4dGU4c29q" target="_blank" class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center hover:bg-pink-500 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                                    <i class="fab fa-instagram text-white"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Formulaire de contact -->
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Envoyez un message</h3>
                        <form id="contactForm" class="space-y-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="from_name" class="block text-gray-700 mb-2 font-semibold">Nom complet *</label>
                                    <input type="text" id="from_name" name="from_name" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300" 
                                           placeholder="Votre nom">
                                    <div id="nameError" class="hidden text-red-500 text-sm mt-1"></div>
                                </div>
                                <div>
                                    <label for="from_email" class="block text-gray-700 mb-2 font-semibold">Email *</label>
                                    <input type="email" id="from_email" name="from_email" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300" 
                                           placeholder="votre@email.com">
                                    <div id="emailError" class="hidden text-red-500 text-sm mt-1"></div>
                                </div>
                            </div>
                            <div>
                                <label for="subject" class="block text-gray-700 mb-2 font-semibold">Sujet *</label>
                                <input type="text" id="subject" name="subject" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300" 
                                       placeholder="Objet de votre message">
                                <div id="subjectError" class="hidden text-red-500 text-sm mt-1"></div>
                            </div>
                            <div>
                                <label for="message" class="block text-gray-700 mb-2 font-semibold">Message *</label>
                                <textarea id="message" name="message" rows="5" required
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300" 
                                          placeholder="Décrivez votre projet..."></textarea>
                                <div id="messageError" class="hidden text-red-500 text-sm mt-1"></div>
                            </div>
                            <button type="submit" id="submitBtn"
                                    class="w-full bg-indigo-600 text-white py-4 rounded-lg hover:bg-indigo-700 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-paper-plane"></i>
                                <span id="submitText">Envoyer le message</span>
                                <div id="spinner" class="hidden animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
                            </button>
                            <div id="formMessage" class="hidden p-4 rounded-lg text-center border"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Inclure EmailJS SDK -->
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

<script>
// Initialiser EmailJS avec votre Public Key
// REMPLACEZ 'YOUR_PUBLIC_KEY' par votre vraie clé publique EmailJS
emailjs.init('Vk6wTnko5n7d2GjRx');

document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const spinner = document.getElementById('spinner');
    const formMessage = document.getElementById('formMessage');
    
    // Cacher les messages d'erreur précédents
    hideAllErrors();
    
    // Validation des champs
    if (!validateForm()) {
        return;
    }
    
    // Afficher le spinner et désactiver le bouton
    submitText.classList.add('hidden');
    spinner.classList.remove('hidden');
    submitBtn.disabled = true;
    formMessage.classList.add('hidden');
    
    // Préparer les données avec la date
    const templateParams = {
        from_name: document.getElementById('from_name').value,
        from_email: document.getElementById('from_email').value,
        subject: document.getElementById('subject').value,
        message: document.getElementById('message').value,
        date: new Date().toLocaleString('fr-FR')
    };
    
    // REMPLACEZ ces valeurs par vos vraies IDs
    const SERVICE_ID = 'service_zobedzy';
    const TEMPLATE_ID = 'template_mjcjhyj';
    
    // Envoyer l'email via EmailJS
    emailjs.send(SERVICE_ID, TEMPLATE_ID, templateParams)
        .then(function(response) {
            console.log('SUCCESS!', response.status, response.text);
            
            // Afficher le message de succès
            showMessage('Message envoyé avec succès ! Je vous répondrai dans les plus brefs délais.', 'success');
            
            // Réinitialiser le formulaire
            document.getElementById('contactForm').reset();
        })
        .catch(function(error) {
            console.log('FAILED...', error);
            
            // Afficher le message d'erreur
            showMessage('Erreur lors de l\'envoi. Veuillez réessayer ou me contacter directement par email.', 'error');
        })
        .finally(function() {
            // Réinitialiser le bouton
            submitText.classList.remove('hidden');
            spinner.classList.add('hidden');
            submitBtn.disabled = false;
        });
});

// Fonction de validation
function validateForm() {
    let isValid = true;
    
    const name = document.getElementById('from_name').value.trim();
    const email = document.getElementById('from_email').value.trim();
    const subject = document.getElementById('subject').value.trim();
    const message = document.getElementById('message').value.trim();
    
    // Validation du nom
    if (name.length < 2) {
        showError('nameError', 'Le nom doit contenir au moins 2 caractères');
        isValid = false;
    }
    
    // Validation de l'email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        showError('emailError', 'Veuillez entrer une adresse email valide');
        isValid = false;
    }
    
    // Validation du sujet
    if (subject.length < 5) {
        showError('subjectError', 'Le sujet doit contenir au moins 5 caractères');
        isValid = false;
    }
    
    // Validation du message
    if (message.length < 10) {
        showError('messageError', 'Le message doit contenir au moins 10 caractères');
        isValid = false;
    }
    
    return isValid;
}

// Fonctions utilitaires
function showError(elementId, message) {
    const errorElement = document.getElementById(elementId);
    errorElement.textContent = message;
    errorElement.classList.remove('hidden');
}

function hideAllErrors() {
    const errorElements = document.querySelectorAll('[id$="Error"]');
    errorElements.forEach(element => {
        element.classList.add('hidden');
    });
}

function showMessage(message, type) {
    const formMessage = document.getElementById('formMessage');
    formMessage.classList.remove('hidden');
    formMessage.classList.remove('bg-green-100', 'text-green-700', 'border-green-300', 'bg-red-100', 'text-red-700', 'border-red-300');
    
    if (type === 'success') {
        formMessage.classList.add('bg-green-100', 'text-green-700', 'border-green-300');
        formMessage.innerHTML = `
            <i class="fas fa-check-circle mr-2"></i>
            ${message}
        `;
    } else {
        formMessage.classList.add('bg-red-100', 'text-red-700', 'border-red-300');
        formMessage.innerHTML = `
            <i class="fas fa-exclamation-circle mr-2"></i>
            ${message}
        `;
    }
    
    // Cacher le message après 5 secondes
    setTimeout(() => {
        formMessage.classList.add('hidden');
    }, 5000);
}

// Validation en temps réel
document.getElementById('from_name').addEventListener('blur', function() {
    if (this.value.trim().length < 2) {
        showError('nameError', 'Le nom doit contenir au moins 2 caractères');
    } else {
        document.getElementById('nameError').classList.add('hidden');
    }
});

document.getElementById('from_email').addEventListener('blur', function() {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(this.value.trim())) {
        showError('emailError', 'Veuillez entrer une adresse email valide');
    } else {
        document.getElementById('emailError').classList.add('hidden');
    }
});

document.getElementById('subject').addEventListener('blur', function() {
    if (this.value.trim().length < 5) {
        showError('subjectError', 'Le sujet doit contenir au moins 5 caractères');
    } else {
        document.getElementById('subjectError').classList.add('hidden');
    }
});

document.getElementById('message').addEventListener('blur', function() {
    if (this.value.trim().length < 10) {
        showError('messageError', 'Le message doit contenir au moins 10 caractères');
    } else {
        document.getElementById('messageError').classList.add('hidden');
    }
});
</script>