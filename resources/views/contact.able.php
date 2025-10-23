@extends('layouts.app')

@section('title', 'Contact - Portfolio ZEGOU')

@section('content')

<!-- CTA SECTION -->
<section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Prêt à collaborer ?</h2>
        <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
            Discutons de votre projet et créons ensemble quelque chose d'extraordinaire
        </p>
        <a href="{{ route('contact') }}" class="inline-flex items-center bg-white text-indigo-600 px-8 py-4 rounded-lg hover:bg-gray-100 transition shadow-lg font-semibold">
            Démarrer un projet
            <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</section>

@endsection