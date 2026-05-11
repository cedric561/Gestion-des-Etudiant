<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudGest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'playfair': ['"Playfair Display"', 'serif'],
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col font-sans">

    <main class="flex-1 w-full">

        <!-- Header -->
        <header class="bg-white/70 backdrop-blur-md shadow-sm sticky top-0 z-10 w-full">
            <div class="flex justify-between items-center px-6 py-4 w-full">

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 flex items-center justify-center bg-[#243f73] text-white shadow-md rounded-[10px]">
                        <i class="bi bi-mortarboard" style="font-size: 25px;"></i>
                    </div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-wide font-playfair" style="font-size: 30px;">
                        StudGest
                    </h1>
                </div>

                <a href="{{ route('login') }}"
                   class="text-white px-5 py-2 rounded-lg hover:bg-blue-800 bg-[#243f73] transition-colors">
                    Connexion
                </a>

            </div>
        </header>

        <section class="text-white py-24 w-full bg-[#243f73]">
            <div class="text-center max-w-4xl mx-auto px-6">

                <span class="inline-flex items-center gap-1 bg-white/10 backdrop-blur-md text-white text-sm px-6 py-1.5 border border-white/20 shadow-lg" style="border-radius: 20px; margin-bottom: 10px;">
                    <i class="bi bi-shield-check text-lg"></i>
                    Plateforme de gestion académique
                </span>

                <h1 class="text-6xl font-bold text-white mt-3 font-playfair">
                    Gérez votre établissement<br>
                    en toute simplicité
                </h1>

                <p class="text-lg text-white/80 max-w-2xl mx-auto" style="margin-top: 15px;">
                    Étudiants, professeurs, classes et emplois du temps — tout au même endroit. <br>
                    Une interface dédiée pour chaque rôle.
                </p>

                <a href="{{ route('login') }}"
                   class="inline-block mt-8 bg-yellow-600 text-black px-6 py-3 rounded-lg font-semibold hover:bg-yellow-500 transition-colors">
                    Accéder à la plateforme →
                </a>

            </div>
        </section>

        <div class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-6">
                <h2 class="text-4xl font-bold text-center text-gray-900 mb-12 font-playfair">
                    Une plateforme, trois espaces
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="bg-[#243f73] w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                            <i class="bi bi-shield-check text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3 font-playfair">Administrateur</h3>
                        <p class="text-gray-600">
                            Tableau de bord global, supervision complète.
                        </p>
                    </div>

                    <!-- Étudiant -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="bg-[#243f73] w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                            <i class="bi bi-book text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3 font-playfair">Étudiant</h3>
                        <p class="text-gray-600">
                            Cours, matières et emploi du temps personnalisés.
                        </p>
                    </div>

                    <!-- Professeur -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="bg-[#243f73] w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                            <i class="bi bi-calendar-check text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3 font-playfair">Professeur</h3>
                        <p class="text-gray-600">
                            Matières assignées et emploi du temps.
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white mt-auto w-full">

            <div class="max-w-6xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-6">

                <div>
                    <h3 class="text-lg font-bold">EduGest</h3>
                    <p class="text-sm text-gray-400 mt-2">
                        Plateforme de gestion scolaire moderne pour établissements ivoiriens.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold">Liens rapides</h3>
                    <ul class="mt-2 space-y-2 text-sm text-gray-400">
                        <li>Accueil</li>
                        <li>Connexion</li>
                        <li>Contact</li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold">Contact</h3>
                    <p class="text-sm text-gray-400 mt-2">
                        support@edugest.com <br>
                        +225 07 00 00 00 00
                    </p>
                </div>

            </div>

            <div class="text-center py-4 border-t border-gray-700 text-sm text-gray-500">
                © 2026 EduGest - Tous droits réservés
            </div>

        </footer>

    </main>

</body>
</html>
