<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio Laravel')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Header -->
    <header class="bg-white shadow-md">
        <div class="max-w-6xl mx-auto flex justify-between items-center py-4 px-6">
            <h1 class="text-2xl font-bold text-blue-600">Zegou Portfolio</h1>
            <nav class="space-x-6">
                <a href="{{ route('home') }}" class="hover:text-blue-600">Accueil</a>
                <a href="{{ route('about') }}" class="hover:text-blue-600">À propos</a>
                <a href="{{ route('projects') }}" class="hover:text-blue-600">Projets</a>
                <a href="{{ route('contact') }}" class="hover:text-blue-600">Contact</a>
            </nav>
        </div>
    </header>

    <!-- Main content -->
    <main class="max-w-6xl mx-auto py-12 px-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-6 mt-10">
        <p>&copy; {{ date('Y') }} Zegou — Tous droits réservés.</p>
    </footer>

</body>
</html>
