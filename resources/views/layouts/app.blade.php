<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - EduGest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @if(auth()->check())
            @yield('sidebar')
        @endif

        <!-- Main Area -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            @if(auth()->check())
            <nav class="bg-white border-b px-6 py-4 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-800">@yield('title')</h1>
                @include('layouts.partials.year-selector')
            </nav>
            @endif

            <!-- Content -->
            <main class="flex-1 overflow-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
