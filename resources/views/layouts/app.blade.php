<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - MonEcole</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>

    <style>
       
    </style>
</head>

<body class="bg-gray-100 text-gray-800">

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    @auth
        @yield('sidebar')
    @endauth

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col min-h-screen bg-gray-100">

        {{-- TOPBAR --}}
        @auth
        <header class="sticky top-0 z-30 border-b border-gray-200
                       bg-white/70 backdrop-blur-xl">

            <div class="px-6 py-4 flex items-center justify-between">

                {{-- TITLE --}}
                <div>
                    <h1 class="text-lg font-semibold text-gray-800 tracking-tight">
                        @yield('title')
                    </h1>
                    <p class="text-xs text-gray-500">
                        Tableau de gestion
                    </p>
                </div>

                {{-- RIGHT --}}
                <div class="flex items-center gap-4">

                    {{-- YEAR SELECTOR --}}
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
                        @include('layouts.partials.year-selector')
                    </div>



                </div>

            </div>

        </header>
        @endauth

        {{-- CONTENT --}}
        <main class="flex-1 overflow-y-auto p-6 lg:p-8">

            <div class="max-w-7xl mx-auto space-y-6">
                @yield('content')
            </div>

        </main>

    </div>

</div>

</body>
</html>
