@extends('layouts.app')

@section('title', 'Hasil Diagnosis')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header Section -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-8 text-white">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Hasil Diagnosis</h1>
                            <p class="text-blue-100">Berikut adalah hasil analisis sistem berdasarkan gejala yang Anda pilih
                            </p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <span class="inline-block bg-white bg-opacity-20 rounded-full px-4 py-2 text-sm font-medium">
                                {{ count($symptomNames) }} Gejala Dipilih
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Selected Symptoms -->
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-2" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Gejala yang Anda Pilih
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach ($symptomNames as $symptom)
                            <div class="bg-blue-50 rounded-lg px-4 py-3 text-blue-800 flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-500 mr-2 mt-0.5 flex-shrink-0" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>{{ $symptom }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Diagnosis Results -->
                <div class="p-6">
                    @if (count($diagnosisResults) > 0)
                        <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500 mr-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            3 Kemungkinan Penyakit Teratas
                        </h2>

                        <div class="space-y-6">
                            @foreach (array_slice($diagnosisResults, 0, 3) as $result)
                                <div
                                    class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                                    <div class="p-5">
                                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                            <div class="flex items-start">
                                                <div class="flex-shrink-0 bg-indigo-100 rounded-lg p-3 mr-4">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-lg font-bold text-gray-900">
                                                        {{ $result['disease']->name }}</h3>
                                                    <div class="mt-1 flex items-center">
                                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                                            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-2.5 rounded-full"
                                                                style="width: {{ $result['confidence'] }}%"></div>
                                                        </div>
                                                        <span
                                                            class="ml-3 text-sm font-medium text-gray-700">{{ $result['confidence'] }}%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-500 mb-1">Deskripsi</h4>
                                                <p class="text-gray-700">
                                                    {{ $result['disease']->description ?? 'Tidak ada deskripsi tersedia' }}
                                                </p>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-500 mb-1">Rekomendasi Pengobatan
                                                </h4>
                                                <p class="text-gray-700">
                                                    {{ $result['disease']->treatment_recommendation ?? 'Tidak ada rekomendasi tersedia' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-4 text-lg font-medium text-gray-900">Tidak ditemukan penyakit yang cocok</h3>
                            <p class="mt-1 text-sm text-gray-500">Sistem tidak dapat mengidentifikasi penyakit yang sesuai
                                dengan gejala yang dipilih.</p>
                        </div>
                    @endif
                </div>

                {{-- AI Conclusion Card Component --}}
                <div class="mx-auto p-6">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        {{-- Header --}}
                        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-white text-xl font-bold">Kesimpulan AI</h2>
                                    <p class="text-blue-100 text-sm">Hasil analisis dan rekomendasi</p>
                                </div>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="p-6">
                            {{-- Status Badge --}}
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-2">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Analisis Selesai
                                    </span>
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ date('d M Y, H:i') }}
                                </div>
                            </div>

                            {{-- Main Content --}}
                            <div class="space-y-4">
                                {{-- Kesimpulan Text dengan penanganan \n --}}
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        Hasil Kesimpulan
                                    </h3>
                                    <div class="prose prose-sm max-w-none">
                                        {{-- Contoh penggunaan dengan data dari controller --}}
                                        @if (isset($geminiResult))
                                            <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                                {{ $geminiResult }}</p>
                                        @else
                                            {{-- Contoh static untuk demo --}}
                                            <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                                {{ "Berdasarkan analisis data yang telah dilakukan, dapat disimpulkan bahwa:\n\n1. Performa sistem menunjukkan peningkatan yang signifikan\n2. Tingkat kepuasan pengguna meningkat 25%\n3. Efisiensi operasional naik 15%\n\nRekomendasi untuk langkah selanjutnya:\n- Implementasi fitur tambahan\n- Optimasi database\n- Peningkatan keamanan sistem" }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Footer Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-center">
                    <a href="{{ route('diagnosis.index') }}"
                        class="btn-primary px-8 py-3 rounded-lg font-medium transition-all hover:shadow-md inline-flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                                clip-rule="evenodd" />
                        </svg>
                        Kembali ke Halaman Diagnosis
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
