@extends('layout')

@section('title', 'Accueil')

@section('content')
    <div class="text-center">
        <h2 class="text-4xl font-bold text-blue-600 mb-4">Bienvenue sur mon Portfolio Laravel 🚀</h2>
        <p class="text-lg text-gray-700 max-w-2xl mx-auto">
            Je suis un développeur passionné par la création d’applications web modernes et performantes.
        </p>
        <a href="{{ route('projects') }}" 
           class="inline-block mt-6 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700">
           Voir mes projets
        </a>
    </div>
@endsection
