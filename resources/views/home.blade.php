<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Mon Site</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

    <!-- Header / Hero -->
    <header class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-20 text-center shadow-lg">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-4">Bienvenue sur notre plateforme</h1>
        <p class="text-lg md:text-xl text-gray-200">Accédez à votre tableau de bord rapidement et en toute simplicité</p>
    </header>

    <!-- Buttons Admin / User -->
    <main class="flex flex-col md:flex-row justify-center items-center gap-6 mt-16 px-4">
        <a href="{{ route('admin.dashboard') }}" class="bg-white text-purple-600 font-bold px-10 py-4 rounded-lg shadow-lg hover:bg-purple-600 hover:text-white transition transform hover:-translate-y-1 hover:scale-105">
            Dashboard Admin
        </a>
        <a href="{{ route('user.dashboard') }}" class="bg-white text-indigo-600 font-bold px-10 py-4 rounded-lg shadow-lg hover:bg-indigo-600 hover:text-white transition transform hover:-translate-y-1 hover:scale-105">
            Dashboard User
        </a>
    </main>

    <!-- Footer -->
    <footer class="bg-white text-gray-600 text-center py-6 mt-32 shadow-inner">
        &copy; {{ date('Y') }} Mon Site - Tous droits réservés
    </footer>

</body>
</html>
