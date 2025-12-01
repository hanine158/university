<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Université</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-purple-400 to-indigo-500 font-sans min-h-screen flex flex-col items-center justify-center">

    <div class="text-center text-white px-4">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-4 drop-shadow-lg">Bienvenue à l'Université</h1>
        <p class="text-lg md:text-2xl mb-8 drop-shadow-md">Accédez rapidement à votre tableau de bord et découvrez nos fonctionnalités.</p>

        <div class="flex flex-col md:flex-row justify-center gap-6">
            <a href="{{ route('admin.dashboard') }}" class="bg-white text-purple-700 font-bold px-8 py-4 rounded-2xl shadow-lg hover:bg-purple-700 hover:text-white transition transform hover:-translate-y-1 hover:scale-105">
                Dashboard Admin
            </a>
            <a href="{{ route('user.dashboard') }}" class="bg-white text-indigo-700 font-bold px-8 py-4 rounded-2xl shadow-lg hover:bg-indigo-700 hover:text-white transition transform hover:-translate-y-1 hover:scale-105">
                Dashboard User
            </a>
        </div>
    </div>

</body>
</html>
