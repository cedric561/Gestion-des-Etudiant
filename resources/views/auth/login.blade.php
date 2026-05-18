<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGest - Connexion</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }

        .font-playfair {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-100">

    <div class="flex w-full h-screen">

        <div class="w-1/2 bg-[#1e3560] text-white flex flex-col justify-between p-12">

            <div class="flex items-start justify-between">
                <div>
                    <i class="bi bi-mortarboard text-5xl text-yellow-400 block ml-6"></i>

                    <span class="font-playfair text-3xl font-bold mt-2 mr-4 block">
                        Edu<span class="text-yellow-400">Gest</span>
                    </span>
                </div>

                <a href="{{ route("login") }}"
                    class="text-white/60 hover:text-white text-2xl transition">
                    <i class="bi bi-arrow-left"></i>
                </a>
            </div>

            <div>
                <h1 class="font-playfair text-5xl font-bold leading-tight mb-6">
                    L'excellence académique,<br>
                    à portée de clic.
                </h1>

                <p class="text-base text-white/70 leading-relaxed max-w-md">
                    Plateforme de gestion intégrée pour grande école —
                    BTS, Licence Pro, Master.
                </p>
            </div>

            <p class="text-sm text-white/40">
                © 2026 EduGest
            </p>
        </div>

        <div class="w-1/2 bg-white flex items-center justify-center p-12">

            <div class="w-full max-w-md">

                <h2 class="text-3xl font-semibold text-gray-800 mb-2">
                    Bienvenue
                </h2>

                <p class="text-sm text-gray-400 mb-8">
                    Connectez-vous à votre espace
                </p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="space-y-6">
                        @if(session('error'))
                            <div class="bg-red-100 border border-red-700 text-red-700 px-5 py-3 rounded-xl mb-6">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">
                                Adresse email
                            </label>

                            <input type="email"
                                name="email"
                                required
                                placeholder="vous@ecole.fr"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">
                                Mot de passe
                            </label>

                            <input type="password"
                                name="password"
                                required
                                placeholder="••••••••"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                        </div>

                        <button type="submit"
                            class="w-full bg-[#1e3560] hover:bg-[#243f73] text-white py-3.5 rounded-xl text-sm font-semibold transition active:scale-[0.99]">
                            Se connecter
                        </button>

                    </div>
                </form>

            </div>

        </div>

    </div>

</body>
</html>
