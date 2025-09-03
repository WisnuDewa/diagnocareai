<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            '50': '#eff6ff',
                            '100': '#dbeafe',
                            '200': '#bfdbfe',
                            '300': '#93c5fd',
                            '400': '#60a5fa',
                            '500': '#3b82f6',
                            '600': '#2563eb',
                            '700': '#1d4ed8',
                            '800': '#1e40af',
                            '900': '#1e3a8a',
                            '950': '#172554'
                        }
                    }
                }
            }
        }
    </script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    @stack('style')
</head>

<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-slate-800 backdrop-blur-lg shadow-sm sticky top-0 z-50 border-b border-slate-700/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <i class="fas fa-heart-pulse text-blue-500 text-2xl mr-3"></i>
                        <span class="font-bold text-xl text-white">Diagnocare AI</span>
                    </a>
                    <div class="flex items-center">
                        @if (auth()->user())
                            {{-- <div class="hidden md:ml-10 md:flex md:space-x-8">
                                <a href="{{ route('diagnosis.index') }}"
                                    class="nav-link {{ request()->routeIs('diagnosis.*') ? 'active' : '' }}">
                                    <i class="fas fa-stethoscope mr-2"></i>Diagnosis
                                </a>
                                <a href="{{ route('diagnosis.history') }}"
                                    class="nav-link {{ request()->routeIs('diagnosis.history') ? 'active' : '' }}">
                                    <i class="fas fa-history mr-2"></i>Riwayat
                                </a>
                            </div> --}}
                            <div class="flex items-center">
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('home') }}"
                                        class="nav-link {{ request()->routeIs('home') ? 'text-blue-400' : 'text-gray-50 hover:text-gray-200' }}">
                                        <i class="fas fa-home mr-2"></i>Beranda
                                    </a>
                                    <a href="{{ route('artikel.index') }}"
                                        class="nav-link {{ request()->routeIs('artikel.index') ? 'text-blue-400' : 'text-gray-50 hover:text-gray-200' }}">
                                        <i class="fas fa-newspaper mr-2"></i>Artikel
                                    </a>
                                    <a href="{{ route('diagnosis.index') }}"
                                        class="nav-link {{ request()->routeIs('diagnosis.index') ? 'text-blue-400' : 'text-gray-50 hover:text-gray-200' }}">
                                        <i class="fas fa-stethoscope mr-2"></i>Diagnosis
                                    </a>
                                    <a href="{{ route('diagnosis.history') }}"
                                        class="nav-link {{ request()->routeIs('diagnosis.history') ? 'text-blue-400' : 'text-gray-50 hover:text-gray-200' }}">
                                        <i class="fas fa-history mr-2"></i>Riwayat
                                    </a>
                                    <div class="flex items-center space-x-2">
                                        <img class="h-8 w-8 rounded-full"
                                            src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}"
                                            alt="{{ auth()->user()->name }}">
                                        <span
                                            class="text-sm font-medium text-gray-50">{{ auth()->user()->name }}</span>
                                    </div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="text-sm text-gray-50 hover:text-gray-100 transition">
                                            <i class="fas fa-sign-out-alt mr-1"></i>Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('auth.google') }}"
                                class="flex items-center justify-center gap-2 md:gap-3 px-3 md:px-8 py-2 md:py-2 backdrop-blur-md bg-white/10 hover:bg-white/20 rounded-xl border border-white/20 hover:border-white/30 shadow-[0_4px_30px_rgba(0,0,0,0.1)] hover:shadow-[0_8px_30px_rgba(0,118,255,0.2)] transition-all duration-500 group relative overflow-hidden mobile-google-button">

                                <div
                                    class="p-1 rounded-lg bg-white/5 group-hover:bg-white/10 transition-all duration-300">
                                    <svg class="w-5 h-5 md:w-6 md:h-6" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 48 48">
                                        <path fill="#EA4335"
                                            d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                                        <path fill="#4285F4"
                                            d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                                        <path fill="#FBBC05"
                                            d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                                        <path fill="#34A853"
                                            d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
                                    </svg>
                                </div>

                                <span
                                    class="text-sm font-medium tracking-wider drop-shadow-sm group-hover:tracking-widest transition-all duration-500 google-login-text text-white hidden md:inline mobile-google-text">
                                    Login with Google
                                </span>

                                <svg class="w-4 h-4 ml-1 opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 hidden md:block mobile-chevron"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>
        <!-- Navigation -->
        {{-- <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <a href="{{ route('home') }}" class="flex items-center">
                                <i class="fas fa-heartbeat text-primary-600 text-2xl mr-2"></i>
                                <span class="font-bold text-xl text-gray-900">DiagnoCare AI</span>
                            </a>
                        </div>

                        <div class="hidden md:ml-10 md:flex md:space-x-8">
                            @auth
                                <a href="{{ route('diagnosis.index') }}"
                                    class="nav-link {{ request()->routeIs('diagnosis.*') ? 'active' : '' }}">
                                    <i class="fas fa-stethoscope mr-2"></i>Diagnosis
                                </a>
                                <a href="{{ route('diagnosis.history') }}"
                                    class="nav-link {{ request()->routeIs('diagnosis.history') ? 'active' : '' }}">
                                    <i class="fas fa-history mr-2"></i>Riwayat
                                </a>
                            @else
                                <a href="{{ route('auth.google') }}" class="nav-link">
                                    <i class="fas fa-stethoscope mr-2"></i>Diagnosis
                                </a>
                                <a href="{{ route('auth.google') }}" class="nav-link">
                                    <i class="fas fa-history mr-2"></i>Riwayat
                                </a>
                            @endauth
                        </div>
                    </div>



                </div>
            </div>
        </nav> --}}

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="border-t border-gray-700 pt-6 text-sm text-gray-500 text-center">
                    © 2025 DiagnoCare AI. Dibuat oleh Wisnu Dewa Brata
                    <div class="flex justify-center items-center gap-4 mt-2">
                        <a href="https://wa.me/6289617141648" target="_blank"
                            class="text-green-400 hover:text-green-300 inline-flex items-center gap-1 hover:underline">
                            <i class="fab fa-whatsapp text-lg"></i>
                            WhatsApp
                        </a>
                        <a href="https://instagram.com/_yaudahsihhh_" target="_blank"
                            class="text-pink-400 hover:text-pink-300 inline-flex items-center gap-1 hover:underline">
                            <i class="fab fa-instagram text-lg"></i>
                            Instagram
                        </a>
                        <a href="https://facebook.com/MBDL" target="_blank"
                            class="text-blue-400 hover:text-blue-300 inline-flex items-center gap-1 hover:underline">
                            <i class="fab fa-facebook text-lg"></i>
                            Facebook
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Custom CSS -->
    <style>
        .nav-link {
            @apply text-gray-50 hover:text-primary-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200;
        }

        .nav-link.active {
            @apply text-primary-600 bg-primary-50;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</body>

</html>
