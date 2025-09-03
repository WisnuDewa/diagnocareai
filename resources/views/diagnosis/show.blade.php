@extends('layouts.app')
@section('title', 'Detail Diagnosis')
@section('content')
    <div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8 font-sans relative overflow-hidden"
        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">

        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div
                class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-white/10 to-transparent rounded-full blur-3xl animate-pulse">
            </div>
            <div
                class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-tr from-white/5 to-transparent rounded-full blur-3xl animate-pulse delay-1000">
            </div>
            <div
                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-to-r from-purple-400/5 to-blue-400/5 rounded-full blur-3xl animate-pulse delay-500">
            </div>
        </div>

        <!-- Main Container -->
        <div
            class="relative backdrop-blur-xl bg-white/95 border border-white/20 max-w-5xl mx-auto shadow-2xl rounded-3xl overflow-hidden">

            <!-- Gradient Header Bar -->
            <div class="h-2 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

            <div class="p-8 space-y-8">
                <!-- Enhanced Header -->
                <div class="flex items-start justify-between mb-8">
                    <div class="space-y-2">
                        <div class="flex items-center space-x-3">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                <span class="text-2xl">🩺</span>
                            </div>
                            <div>
                                <h1
                                    class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                    Detail Diagnosis
                                </h1>
                                <p class="text-gray-500 text-sm font-medium mt-1">
                                    📅 {{ $historyData->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div
                        class="bg-gradient-to-r from-green-100 to-emerald-100 border border-green-200 px-4 py-2 rounded-full">
                        <span class="text-green-700 font-semibold text-sm flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                            Diagnosis Selesai
                        </span>
                    </div>
                </div>

                <!-- Enhanced Symptoms Section -->
                <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl p-6 border border-indigo-100 shadow-sm">
                    <div class="flex items-center space-x-3 mb-4">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-blue-500 rounded-lg flex items-center justify-center shadow-md">
                            <span class="text-lg">🧾</span>
                        </div>
                        <h2 class="text-xl font-bold text-indigo-800">Gejala yang Dipilih</h2>
                        <div class="bg-indigo-200 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold">
                            {{ count($selectedSymptoms) }} Gejala
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($selectedSymptoms as $index => $symptom)
                            <div
                                class="group bg-white/80 backdrop-blur-sm border border-indigo-200 hover:border-indigo-300 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 hover:shadow-md hover:scale-105">
                                <div class="flex items-center space-x-2">
                                    <span
                                        class="w-6 h-6 bg-gradient-to-br from-indigo-400 to-purple-500 text-white rounded-full flex items-center justify-center text-xs font-bold">
                                        {{ $index + 1 }}
                                    </span>
                                    <span
                                        class="text-indigo-900 group-hover:text-indigo-700 transition-colors">{{ $symptom }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Enhanced Diagnosis Results -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 border border-purple-100 shadow-sm">
                    <div class="flex items-center space-x-3 mb-6">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center shadow-md">
                            <span class="text-lg">📋</span>
                        </div>
                        <h2 class="text-xl font-bold text-purple-800">Hasil Diagnosis</h2>
                    </div>

                    @if (count($diagnosisResults) > 0)
                        <div class="space-y-4">
                            @foreach ($diagnosisResults as $index => $result)
                                <div
                                    class="group relative bg-white/90 backdrop-blur-sm border border-purple-200 hover:border-purple-300 rounded-xl p-5 transition-all duration-300 hover:shadow-lg hover:scale-[1.02]">
                                    <!-- Rank Badge -->
                                    <div
                                        class="absolute -top-2 -left-2 w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center shadow-lg">
                                        <span class="text-white font-bold text-sm">{{ $index + 1 }}</span>
                                    </div>

                                    <div class="flex items-center justify-between ml-4">
                                        <div class="flex-1">
                                            <h3
                                                class="font-bold text-purple-900 text-lg group-hover:text-purple-700 transition-colors">
                                                {{ $result['disease']['name'] }}
                                            </h3>
                                        </div>

                                        <div class="flex items-center space-x-3">
                                            <!-- Confidence Bar -->
                                            <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                <div class="h-full bg-gradient-to-r from-purple-500 to-pink-500 rounded-full transition-all duration-1000 ease-out"
                                                    style="width: {{ $result['confidence'] }}%"></div>
                                            </div>

                                            <!-- Confidence Badge -->
                                            <div
                                                class="bg-gradient-to-r from-purple-500 to-pink-500 text-white px-4 py-2 rounded-full shadow-md">
                                                <span class="font-bold text-sm">{{ $result['confidence'] }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-4xl text-gray-400">🔍</span>
                            </div>
                            <p class="text-gray-500 text-lg font-medium">Tidak ditemukan hasil diagnosis</p>
                            <p class="text-gray-400 text-sm mt-1">Coba lakukan diagnosis dengan gejala yang berbeda</p>
                        </div>
                    @endif
                </div>

                <!-- Rekomendasi Obat Section -->
                @if (count($diagnosisResults) > 0)
                    <div
                        class="bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl p-6 border border-green-100 shadow-sm">
                        <div class="flex items-center space-x-3 mb-6">
                            <div
                                class="w-10 h-10 bg-gradient-to-br from-green-500 to-teal-500 rounded-lg flex items-center justify-center shadow-md">
                                <span class="text-lg">💊</span>
                            </div>
                            <h2 class="text-xl font-bold text-green-800">Rekomendasi Obat</h2>
                            <div class="bg-green-200 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                Berdasarkan Diagnosis
                            </div>
                        </div>

                        @foreach ($diagnosisResults as $index => $result)
                            @if (isset($result['disease']['medicines']) && count($result['disease']['medicines']) > 0)
                                <div class="mb-6 last:mb-0">
                                    <div class="flex items-center space-x-2 mb-4">
                                        <div
                                            class="w-6 h-6 bg-gradient-to-br from-green-500 to-teal-500 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold text-xs">{{ $index + 1 }}</span>
                                        </div>
                                        <h3 class="font-semibold text-green-800">{{ $result['disease']['name'] }}</h3>
                                        <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">
                                            {{ $result['confidence'] }}% Match
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach ($result['disease']['medicines'] as $medicine)
                                            <div
                                                class="group bg-white/90 backdrop-blur-sm border border-green-200 hover:border-green-300 rounded-xl p-4 transition-all duration-300 hover:shadow-md hover:scale-105">
                                                <div class="flex items-start space-x-3">
                                                    <div
                                                        class="w-8 h-8 bg-gradient-to-br from-green-400 to-teal-400 rounded-lg flex items-center justify-center shadow-sm">
                                                        <span class="text-white text-sm">💊</span>
                                                    </div>
                                                    <div class="flex-1">
                                                        <h4
                                                            class="font-bold text-green-900 group-hover:text-green-700 transition-colors">
                                                            {{ $medicine['name'] }}
                                                        </h4>
                                                        @if (isset($medicine['dosage']))
                                                            <p class="text-xs text-green-600 mt-1">
                                                                <span class="font-medium">Dosis:</span>
                                                                {{ $medicine['dosage'] }}
                                                            </p>
                                                        @endif
                                                        @if (isset($medicine['type']))
                                                            <p class="text-xs text-green-600 mt-1">
                                                                <span class="font-medium">Jenis:</span>
                                                                {{ $medicine['type'] }}
                                                            </p>
                                                        @endif
                                                        @if (isset($medicine['description']))
                                                            <p class="text-xs text-gray-600 mt-2">
                                                                {{ $medicine['description'] }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        <!-- Disclaimer -->
                        <div class="mt-6 bg-amber-50 border border-amber-200 rounded-xl p-4">
                            <div class="flex items-start space-x-3">
                                <div
                                    class="w-6 h-6 bg-amber-400 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="text-white text-sm">⚠️</span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-amber-800 text-sm">Penting untuk Diperhatikan</h4>
                                    <p class="text-amber-700 text-xs mt-1 leading-relaxed">
                                        Rekomendasi obat di atas hanya sebagai referensi. Selalu konsultasikan dengan dokter
                                        atau apoteker sebelum mengonsumsi obat.
                                        Dosis dan penggunaan obat harus sesuai dengan petunjuk medis yang tepat.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Rekomendasi Obat Section -->
                <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl p-6 border border-indigo-100 shadow-sm">
                    <div class="flex items-center space-x-3 mb-6">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-teal-500 rounded-lg flex items-center justify-center shadow-md">
                            <i class="fa fa-scroll text-lg text-white"></i>
                        </div>
                        <h2 class="text-xl font-bold text-indigo-800">Kesimpulan</h2>
                        <div class="bg-indigo-200 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold">
                            AI
                        </div>
                    </div>

                    <p class="text-base text-indigo-600 whitespace-pre-line">
                        {{ $historyData->ai_result }}
                    </p>
                </div>

                <!-- Enhanced Back Button -->
                <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                    <a href="{{ route('diagnosis.history') }}"
                        class="group inline-flex items-center space-x-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        <span class="group-hover:-translate-x-1 transition-transform duration-300">←</span>
                        <span>Kembali ke Riwayat</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('style')
        <!-- Custom Styles -->
        <style>
            @keyframes float {

                0%,
                100% {
                    transform: translateY(0px);
                }

                50% {
                    transform: translateY(-10px);
                }
            }

            .animate-float {
                animation: float 3s ease-in-out infinite;
            }

            @keyframes slideInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-slide-in-up {
                animation: slideInUp 0.6s ease-out;
            }
        </style>
    @endpush
@endsection
