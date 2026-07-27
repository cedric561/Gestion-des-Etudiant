<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-School - Connexion</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
    </style>
</head>

<body class="min-h-screen bg-gray-100">

<div class="flex min-h-screen">

    <!-- LEFT SIDE -->
    <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-[#1e3560] to-[#243f73] text-white flex-col justify-between p-14 relative overflow-hidden">

        <!-- decoration -->
        <div class="absolute -top-20 -left-20 w-72 h-72 bg-yellow-400/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-300/10 rounded-full blur-3xl"></div>

        <!-- logo -->
        <div class="flex items-center gap-3">
            <div class="w-14 h-14 bg-white/10 backdrop-blur rounded-2xl flex items-center justify-center">
                <i class="bi bi-mortarboard text-3xl text-yellow-400"></i>
            </div>

            <div>
                <h1 class="font-playfair text-3xl font-bold">
                    E-<span class="text-yellow-400">School</span>
                </h1>
                <p class="text-sm text-white/60">Plateforme académique</p>
            </div>
        </div>

        <!-- hero text -->
        <div>
            <h1 class="font-playfair text-5xl font-bold leading-tight mb-6">
                L'excellence académique<br>
                modernisée.
            </h1>

            <p class="text-white/70 max-w-md text-base leading-relaxed">
                BTS, Licence, Master — gérez notes, emplois du temps et étudiants dans une seule plateforme fluide et intuitive.
            </p>

            <div class="mt-8 flex items-center gap-3 text-white/60 text-sm">
                <i class="bi bi-shield-check text-yellow-400"></i>
                Sécurisé • Rapide • Simple
            </div>
        </div>

        <p class="text-xs text-white/40">
            © 2026 E-School - Tous droits réservés
        </p>
    </div>

    <!-- RIGHT SIDE -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 bg-white">

        <div class="w-full max-w-md">

            <!-- header -->
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-gray-900">Bienvenue</h2>
                <p class="text-gray-500 mt-2">
                    Connectez-vous à votre espace
                </p>
            </div>

            <!-- error -->
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- email -->
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           required
                           placeholder="vous@ecole.com"
                           class="mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50
                                  focus:outline-none focus:ring-2 focus:ring-[#243f73]/20 focus:border-[#243f73]
                                  transition">
                </div>

                <!-- password -->
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        Mot de passe
                    </label>

                    <input type="password"
                           name="password"
                           required
                           placeholder="••••••••"
                           class="mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50
                                  focus:outline-none focus:ring-2 focus:ring-[#243f73]/20 focus:border-[#243f73]
                                  transition">
                </div>

                <!-- button -->
                <button type="submit"
                        class="w-full bg-[#243f73] hover:bg-[#1e3560] text-white py-3 rounded-xl font-semibold
                               transition active:scale-[0.98] shadow-sm">
                    Se connecter
                </button>

                <!-- footer -->
                <p class="text-center text-sm text-gray-400 mt-4">
                    Accès réservé aux utilisateurs autorisés
                </p>

            </form>

        </div>
    </div>

</div>

</body>
</html>
