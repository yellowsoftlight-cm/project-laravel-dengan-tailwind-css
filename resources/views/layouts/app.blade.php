<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --primary:#e67e22;
            --accent:#f39c12;
            --dark:#1f2937;
            --light:#f9fafb;
            --white:#ffffff;
            --text:#374151;
        }

        body{
            font-family: sans-serif;
            color: var(--text);
        }

        .fade-in{
            animation: fadeInUp .7s ease;
        }

        @keyframes fadeInUp{
            from{
                opacity:0;
                transform:translateY(20px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        .btn{
            display:inline-block;
            padding:12px 24px;
            border-radius:8px;
            background:var(--primary);
            color:white;
            text-decoration:none;
            transition:.3s;
            font-weight:600;
        }

        .btn:hover{
            background:var(--accent);
        }
    </style>

    @stack('styles')
</head>

<body class="h-full">

<div class="min-h-full">

    {{-- NAVBAR --}}
    <nav class="bg-gray-900 shadow-lg">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">

                {{-- Logo --}}
                <div class="flex items-center">
                    <div class="shrink-0 text-2xl">
                        🌺
                    </div>

                    {{-- Menu --}}
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">

                            <a href="{{ route('home') }}"
                               class="rounded-md px-3 py-2 text-sm font-medium
                               {{ request()->routeIs('home') ? 'bg-gray-950 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                Home
                            </a>

                            <a href="{{ route('about') }}"
                               class="rounded-md px-3 py-2 text-sm font-medium
                               {{ request()->routeIs('about') ? 'bg-gray-950 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                About
                            </a>

                            <a href="{{ route('bebas') }}"
                               class="rounded-md px-3 py-2 text-sm font-medium
                               {{ request()->routeIs('bebas') ? 'bg-gray-950 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                Bebas
                            </a>

                            <a href="{{ route('reports') }}"
                               class="rounded-md px-3 py-2 text-sm font-medium
                               {{ request()->routeIs('reports') ? 'bg-gray-950 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                Reports
                            </a>

                        </div>
                    </div>
                </div>

                {{-- Profile --}}
                <div class="hidden md:block">
                    <div class="flex items-center">
                        <img
                            src="https://i.pravatar.cc/100"
                            class="w-10 h-10 rounded-full border-2 border-white"
                            alt="Profile"
                        >
                    </div>
                </div>

            </div>
        </div>
    </nav>

    {{-- HEADER --}}
    <header class="bg-white shadow-sm">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-800">
                @yield('title')
            </h1>
        </div>
    </header>

    {{-- CONTENT --}}
    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

</div>

</body>
</html>