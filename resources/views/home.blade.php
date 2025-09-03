@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
    <!-- Hero Section -->
    <div class="relative min-h-[50rem] flex flex-col justify-center overflow-hidden bg-slate-900">
        {{-- Background Grid Pattern --}}
        <div
            class="absolute inset-0 bg-[radial-gradient(#2a3c5a_1px,transparent_1px)] [background-size:24px_24px] [mask-image:radial-gradient(ellipse_50%_50%_at_50%_50%,#000_70%,transparent_100%)]">
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32">
            <div class="text-center">
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight mb-6">
                    Sistem Diagnosa
                    <span
                        class="block bg-clip-text text-transparent bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 mt-2">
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
                            class="inline-flex items-center justify-center text-lg px-8 py-4 font-semibold text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg hover:scale-105 hover:shadow-blue-500/30 transform transition-all duration-300">
                            <i class="fas fa-stethoscope mr-3"></i>
                            Mulai Diagnosis
                        </a>
                    @else
                        <a href="{{ route('auth.google') }}"
                            class="inline-flex items-center justify-center text-lg px-8 py-4 font-semibold text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg hover:scale-105 hover:shadow-blue-500/30 transform transition-all duration-300">
                            <i class="fas fa-stethoscope mr-3"></i>
                            Mulai Diagnosis Penyakit
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 relative overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-10 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute top-40 right-20 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse delay-1000">
            </div>
            <div
                class="absolute bottom-20 left-1/3 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl animate-pulse delay-500">
            </div>
        </div>

        <div class="relative z-10 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-6xl mx-auto">
                <!-- Header Section -->
                <div class="text-center mb-12 animate-fadeInUp">
                    <div
                        class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 rounded-full mb-8 shadow-2xl relative">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 rounded-full blur opacity-75 animate-pulse">
                        </div>
                        <svg class="relative w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z">
                            </path>
                        </svg>
                    </div>
                    <h1
                        class="text-5xl md:text-6xl font-black bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent mb-6">
                        Analisis Sistem Pakar
                    </h1>
                    <p class="text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
                        Sistem Cerdas dengan Teknologi Forward Chaining untuk Diagnosis Penyakit Akurat
                    </p>
                </div>

                <!-- Main Analysis Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                    <!-- Architecture Analysis -->
                    <div
                        class="group bg-white/5 backdrop-blur-xl p-8 rounded-3xl border border-white/10 hover:border-blue-500/30 transition-all duration-500 hover:shadow-2xl hover:shadow-blue-500/10">
                        <div class="flex items-center mb-6">
                            <div
                                class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                    </path>
                                </svg>
                            </div>
                            <h3
                                class="text-2xl font-bold text-white group-hover:text-blue-400 transition-colors duration-300">
                                Arsitektur Sistem
                            </h3>
                        </div>

                        <div class="space-y-4">
                            <div
                                class="flex items-start space-x-4 p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors duration-300">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mt-2 animate-pulse"></div>
                                <div>
                                    <h4 class="text-lg font-semibold text-blue-300 mb-2">Knowledge Base</h4>
                                    <p class="text-slate-300 text-sm leading-relaxed">
                                        Basis pengetahuan medis komprehensif yang berisi aturan diagnosis, gejala, dan
                                        penyakit yang telah divalidasi oleh para ahli medis.
                                    </p>
                                </div>
                            </div>

                            <div
                                class="flex items-start space-x-4 p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors duration-300">
                                <div class="w-3 h-3 bg-cyan-500 rounded-full mt-2 animate-pulse delay-200"></div>
                                <div>
                                    <h4 class="text-lg font-semibold text-cyan-300 mb-2">Inference Engine</h4>
                                    <p class="text-slate-300 text-sm leading-relaxed">
                                        Mesin inferensi menggunakan forward chaining untuk memproses fakta-fakta gejala
                                        menuju kesimpulan diagnosis yang akurat.
                                    </p>
                                </div>
                            </div>

                            <div
                                class="flex items-start space-x-4 p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors duration-300">
                                <div class="w-3 h-3 bg-purple-500 rounded-full mt-2 animate-pulse delay-500"></div>
                                <div>
                                    <h4 class="text-lg font-semibold text-purple-300 mb-2">User Interface</h4>
                                    <p class="text-slate-300 text-sm leading-relaxed">
                                        Antarmuka yang intuitif dan responsif untuk memudahkan pengguna dalam memasukkan
                                        gejala dan melihat hasil diagnosis.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Forward Chaining Process -->
                    <div
                        class="group bg-white/5 backdrop-blur-xl p-8 rounded-3xl border border-white/10 hover:border-purple-500/30 transition-all duration-500 hover:shadow-2xl hover:shadow-purple-500/10">
                        <div class="flex items-center mb-6">
                            <div
                                class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3
                                class="text-2xl font-bold text-white group-hover:text-purple-400 transition-colors duration-300">
                                Forward Chaining
                            </h3>
                        </div>

                        <div class="space-y-6">
                            <div class="relative">
                                <div class="flex items-center space-x-4 mb-4">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                        1</div>
                                    <div class="flex-1 h-0.5 bg-gradient-to-r from-green-500 to-emerald-500"></div>
                                </div>
                                <div class="ml-12">
                                    <h4 class="text-lg font-semibold text-green-300 mb-2">Input Gejala</h4>
                                    <p class="text-slate-300 text-sm">Pengguna memasukkan gejala-gejala yang dialami sebagai
                                        fakta awal dalam sistem.</p>
                                </div>
                            </div>

                            <div class="relative">
                                <div class="flex items-center space-x-4 mb-4">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                        2</div>
                                    <div class="flex-1 h-0.5 bg-gradient-to-r from-yellow-500 to-orange-500"></div>
                                </div>
                                <div class="ml-12">
                                    <h4 class="text-lg font-semibold text-yellow-300 mb-2">Pencocokan Aturan</h4>
                                    <p class="text-slate-300 text-sm">Sistem mencocokkan gejala dengan aturan-aturan dalam
                                        knowledge base untuk menemukan pola.</p>
                                </div>
                            </div>

                            <div class="relative">
                                <div class="flex items-center space-x-4 mb-4">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                        3</div>
                                    <div class="flex-1 h-0.5 bg-gradient-to-r from-blue-500 to-indigo-500"></div>
                                </div>
                                <div class="ml-12">
                                    <h4 class="text-lg font-semibold text-blue-300 mb-2">Hasil Diagnosis</h4>
                                    <p class="text-slate-300 text-sm">Sistem menghasilkan diagnosis dengan tingkat keyakinan
                                        berdasarkan analisis forward chaining.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Technical Details -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                    <!-- Algorithm Details -->
                    <div class="bg-white/5 backdrop-blur-xl p-8 rounded-3xl border border-white/10">
                        <div class="flex items-center mb-6">
                            <div
                                class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-white">Detail Algoritma</h3>
                        </div>

                        <div class="space-y-4">
                            <div class="p-4 bg-white/5 rounded-xl">
                                <h4 class="font-semibold text-indigo-300 mb-2">Metode Inferensi</h4>
                                <p class="text-slate-300 text-sm">Forward Chaining dengan rule-based reasoning untuk
                                    diagnosis penyakit</p>
                            </div>
                            <div class="p-4 bg-white/5 rounded-xl">
                                <h4 class="font-semibold text-purple-300 mb-2">Struktur Data</h4>
                                <p class="text-slate-300 text-sm">Database relasional dengan tabel gejala, penyakit, dan
                                    aturan diagnosis</p>
                            </div>
                            <div class="p-4 bg-white/5 rounded-xl">
                                <h4 class="font-semibold text-pink-300 mb-2">Validasi Hasil</h4>
                                <p class="text-slate-300 text-sm">Sistem confidence scoring untuk menentukan tingkat
                                    keyakinan diagnosis</p>
                            </div>
                        </div>
                    </div>

                    <!-- System Benefits -->
                    <div class="bg-white/5 backdrop-blur-xl p-8 rounded-3xl border border-white/10">
                        <div class="flex items-center mb-6">
                            <div
                                class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-white">Keunggulan Sistem</h3>
                        </div>

                        <div class="space-y-4">
                            <div
                                class="flex items-center space-x-4 p-4 bg-white/5 rounded-xl hover:bg-white/10 transition-colors duration-300">
                                <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                                <span class="text-slate-300 text-sm">Diagnosis cepat dan akurat berbasis gejala</span>
                            </div>
                            <div
                                class="flex items-center space-x-4 p-4 bg-white/5 rounded-xl hover:bg-white/10 transition-colors duration-300">
                                <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                                <span class="text-slate-300 text-sm">Interface yang user-friendly dan responsif</span>
                            </div>
                            <div
                                class="flex items-center space-x-4 p-4 bg-white/5 rounded-xl hover:bg-white/10 transition-colors duration-300">
                                <div class="w-2 h-2 bg-cyan-500 rounded-full"></div>
                                <span class="text-slate-300 text-sm">Knowledge base yang dapat diperluas</span>
                            </div>
                            <div
                                class="flex items-center space-x-4 p-4 bg-white/5 rounded-xl hover:bg-white/10 transition-colors duration-300">
                                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                <span class="text-slate-300 text-sm">Transparansi proses reasoning</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Call to Action -->
                <div
                    class="text-center bg-gradient-to-r from-blue-600/20 via-purple-600/20 to-pink-600/20 backdrop-blur-xl p-12 rounded-3xl border border-white/10">
                    <h3 class="text-3xl font-bold text-white mb-4">Siap Mencoba Sistem Diagnosis?</h3>
                    <p class="text-slate-300 mb-8 max-w-2xl mx-auto">
                        Manfaatkan teknologi sistem pakar untuk mendapatkan diagnosis awal yang akurat berdasarkan gejala
                        yang Anda alami
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('diagnosis.index') }}"
                            class="group inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                            <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Mulai Diagnosis Sekarang
                        </a>
                    </div>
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
                        <feGaussianBlur stdDeviation="80" x="0%" y="0%" width="100%" height="100%" in="SourceGraphic"
                            edgeMode="none" result="blur"></feGaussianBlur>
                    </filter>
                </defs>
                <g filter="url(#bbblurry-filter)">
                    <ellipse rx="150" ry="150" cx="20%" cy="30%"
                        fill="rgba(59, 130, 246, 0.5)">
                    </ellipse>
                    <ellipse rx="150" ry="150" cx="80%" cy="70%"
                        fill="rgba(139, 92, 246, 0.5)">
                    </ellipse>
                    <ellipse rx="150" ry="150" cx="50%" cy="20%"
                        fill="rgba(236, 72, 153, 0.5)">
                    </ellipse>
                </g>
            </svg>
        </div>

        <!-- Medical icons pattern -->
        <div class="absolute inset-0 opacity-10 flex flex-wrap justify-center items-center pointer-events-none">
            <i class="fas fa-dna text-blue-300 text-4xl m-8"></i>
            <i class="fas fa-microscope text-purple-300 text-4xl m-8"></i>
            <i class="fas fa-heartbeat text-pink-300 text-4xl m-8"></i>
            <i class="fas fa-vial text-blue-300 text-4xl m-8"></i>
            <i class="fas fa-brain text-indigo-300 text-4xl m-8"></i>
            <i class="fas fa-lungs text-teal-300 text-4xl m-8"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <span
                    class="inline-block px-3 py-1 text-sm font-semibold text-blue-700 bg-blue-100 rounded-full mb-4">Teknologi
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
                        <div class="mt-4 text-blue-600 group-hover:text-blue-700 transition-colors duration-300">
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
                        <div class="mt-4 text-purple-600 group-hover:text-purple-700 transition-colors duration-300">
                            <span class="text-sm font-medium">Lihat riwayat</span>
                            <i class="fas fa-arrow-right ml-1 text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
