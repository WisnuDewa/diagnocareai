<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Sistem Diagnosa Penyakit Berbasis Website</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Inisialisasi Tailwind dengan warna kustom jika ada --}}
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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-900">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-slate-900/80 backdrop-blur-lg shadow-sm sticky top-0 z-50 border-b border-slate-700/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <i class="fas fa-heart-pulse text-primary-500 text-2xl mr-3"></i>
                        <span class="font-bold text-xl text-white">Diagnocare AI</span>
                    </div>
                    <div class="flex items-center">
                        @if (auth()->user())
                            <div class="flex items-center">
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center space-x-2">
                                        <img class="h-8 w-8 rounded-full"
                                            src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}"
                                            alt="{{ auth()->user()->name }}">
                                        <span
                                            class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</span>
                                    </div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="text-sm text-gray-500 hover:text-gray-700 transition">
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

        <!-- Hero Section -->
        <div class="relative overflow-hidden bg-slate-900">
            {{-- Background Grid Pattern --}}
            <div
                class="absolute inset-0 bg-[radial-gradient(#2a3c5a_1px,transparent_1px)] [background-size:24px_24px] [mask-image:radial-gradient(ellipse_50%_50%_at_50%_50%,#000_70%,transparent_100%)]">
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32">
                <div class="text-center">
                    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight mb-6">
                        Sistem Diagnosa
                        <span
                            class="block bg-clip-text text-transparent bg-gradient-to-r from-primary-400 via-purple-400 to-pink-400 mt-2">
                            Penyakit Cerdas
                        </span>
                    </h1>
                    <p class="text-lg sm:text-xl text-slate-400 mb-10 max-w-3xl mx-auto">
                        Dapatkan diagnosis awal yang akurat untuk gejala penyakit umum menggunakan teknologi
                        sistem pakar dengan metode forward chaining yang canggih.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        @auth
                            <a href="{{ route('diagnosis.index') }}"
                                class="inline-flex items-center justify-center text-lg px-8 py-4 font-semibold text-white bg-gradient-to-r from-primary-600 to-purple-600 rounded-lg shadow-lg hover:scale-105 hover:shadow-primary-500/30 transform transition-all duration-300">
                                <i class="fas fa-stethoscope mr-3"></i>
                                Mulai Diagnosis
                            </a>
                        @else
                            <a href="{{ route('auth.google') }}"
                                class="inline-flex items-center justify-center text-lg px-8 py-4 font-semibold text-white bg-gradient-to-r from-primary-600 to-purple-600 rounded-lg shadow-lg hover:scale-105 hover:shadow-primary-500/30 transform transition-all duration-300">
                                <i class="fas fa-stethoscope mr-3"></i>
                                Mulai Diagnosis Penyakit
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section - Updated Design -->
        <div class="py-24 bg-gradient-to-br from-blue-50 to-slate-50 relative overflow-hidden">
            <!-- Medical-themed background elements -->
            <div class="absolute inset-0 opacity-5">
                <svg class="absolute top-0 left-0 w-full h-full" xmlns="http://www.w3.org/2000/svg" version="1.1"
                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 800 800">
                    <defs>
                        <filter id="bbblurry-filter" x="-100%" y="-100%" width="400%" height="400%"
                            filterUnits="objectBoundingBox" primitiveUnits="userSpaceOnUse"
                            color-interpolation-filters="sRGB">
                            <feGaussianBlur stdDeviation="80" x="0%" y="0%" width="100%" height="100%"
                                in="SourceGraphic" edgeMode="none" result="blur"></feGaussianBlur>
                        </filter>
                    </defs>
                    <g filter="url(#bbblurry-filter)">
                        <ellipse rx="150" ry="150" cx="20%" cy="30%"
                            fill="rgba(59, 130, 246, 0.5)"></ellipse>
                        <ellipse rx="150" ry="150" cx="80%" cy="70%"
                            fill="rgba(139, 92, 246, 0.5)"></ellipse>
                        <ellipse rx="150" ry="150" cx="50%" cy="20%"
                            fill="rgba(236, 72, 153, 0.5)"></ellipse>
                    </g>
                </svg>
            </div>

            <!-- Medical icons pattern -->
            <div class="absolute inset-0 opacity-10 flex flex-wrap justify-center items-center pointer-events-none">
                <i class="fas fa-dna text-primary-300 text-4xl m-8"></i>
                <i class="fas fa-microscope text-purple-300 text-4xl m-8"></i>
                <i class="fas fa-heartbeat text-pink-300 text-4xl m-8"></i>
                <i class="fas fa-vial text-blue-300 text-4xl m-8"></i>
                <i class="fas fa-brain text-indigo-300 text-4xl m-8"></i>
                <i class="fas fa-lungs text-teal-300 text-4xl m-8"></i>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-16">
                    <span
                        class="inline-block px-3 py-1 text-sm font-semibold text-primary-700 bg-primary-100 rounded-full mb-4">Teknologi
                        Kesehatan</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-slate-800 mb-4 tracking-tight">
                        Solusi Diagnosa Modern
                    </h2>
                    <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                        Sistem kami menggabungkan kecerdasan buatan dengan pengetahuan medis untuk memberikan analisis
                        yang akurat.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature Card 1 - Sistem Pakar -->
                    <div onclick="window.location.href='/artikel';"
                        class="cursor-pointer group text-center p-8 rounded-xl bg-white border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-white opacity-80 z-0"></div>
                        <div class="relative z-10">
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-6 transform group-hover:scale-110 transition-transform duration-300 shadow-md">
                                <i class="fas fa-robot text-white text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-3">Artikel Kesehatan</h3>
                            <p class="text-slate-600 leading-relaxed">
                                Artikel-Artikel Kesehatan yang Sedikit Membantu Apa Saja jenis-jenis Penyakit Umum.
                            </p>
                            <div
                                class="mt-4 text-primary-600 group-hover:text-primary-700 transition-colors duration-300">
                                <span class="text-sm font-medium">Pelajari lebih lanjut</span>
                                <i class="fas fa-arrow-right ml-1 text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Feature Card 2 - Akurasi -->
                    <div
                        onclick="window.location.href='/analisis';
                        "class="cursor-pointer group text-center p-8 rounded-xl bg-white border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-green-50 to-white opacity-80 z-0"></div>
                        <div class="relative z-10">
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mx-auto mb-6 transform group-hover:scale-110 transition-transform duration-300 shadow-md">
                                <i class="fas fa-chart-pie text-white text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-3">Analisis Akurasi</h3>
                            <p class="text-slate-600 leading-relaxed">
                                Visualisasi tingkat kepercayaan diagnosis dengan statistik yang mudah dipahami.
                            </p>
                            <div class="mt-4 text-green-600 group-hover:text-green-700 transition-colors duration-300">
                                <span class="text-sm font-medium">Lihat contoh</span>
                                <i class="fas fa-arrow-right ml-1 text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Feature Card 3 - Riwayat -->
                    <div onclick="window.location.href='/riwayat';"
                        class="cursor-pointer group text-center p-8 rounded-xl bg-white border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-50 to-white opacity-80 z-0"></div>
                        <div class="relative z-10">
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-6 transform group-hover:scale-110 transition-transform duration-300 shadow-md">
                                <i class="fas fa-clipboard-list text-white text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-3">Riwayat Lengkap</h3>
                            <p class="text-slate-600 leading-relaxed">
                                Arsipkan dan kelola semua hasil diagnosis Anda dalam satu tempat yang aman.
                            </p>
                            <div
                                class="mt-4 text-purple-600 group-hover:text-purple-700 transition-colors duration-300">
                                <span class="text-sm font-medium">Lihat riwayat</span>
                                <i class="fas fa-arrow-right ml-1 text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
    </div>
</body>

</html>
