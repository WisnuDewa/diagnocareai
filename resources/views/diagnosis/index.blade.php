@extends('layouts.app')

@section('title', 'Diagnosis')

@section('content')
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8 font-sans relative overflow-hidden"
        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">

        <!-- Animated Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-10 w-72 h-72 bg-white/5 rounded-full mix-blend-multiply animate-pulse"></div>
            <div
                class="absolute top-40 right-10 w-96 h-96 bg-blue-300/10 rounded-full mix-blend-multiply animate-bounce delay-1000">
            </div>
            <div
                class="absolute bottom-20 left-1/3 w-80 h-80 bg-indigo-300/10 rounded-full mix-blend-multiply animate-pulse delay-500">
            </div>
        </div>

        <div class="max-w-6xl mx-auto relative z-10">
            <!-- Enhanced Header Section -->
            <div
                class="relative bg-white/95 backdrop-blur-xl rounded-3xl p-12 mb-16 shadow-2xl border border-white/20 overflow-hidden">
                <!-- Decorative Elements -->
                <div
                    class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-blue-400/20 to-purple-400/20 rounded-full -translate-y-20 translate-x-20">
                </div>
                <div
                    class="absolute bottom-0 left-0 w-32 h-32 bg-gradient-to-tr from-indigo-400/20 to-cyan-400/20 rounded-full translate-y-16 -translate-x-16">
                </div>

                <div class="relative z-10 text-center">
                    <!-- Medical Icon -->
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl mb-6 shadow-lg transform rotate-3 hover:rotate-0 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>

                    <h1
                        class="text-5xl sm:text-6xl font-black bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent mb-6 tracking-tight">
                        Diagnosis Penyakit
                    </h1>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed mb-8">
                        Pilih gejala yang Anda alami dan sistem akan menganalisisnya secara cerdas menggunakan metode
                        <span class="font-semibold text-indigo-600">forward chaining</span> untuk memberikan diagnosis yang
                        akurat.
                    </p>

                    <!-- Enhanced Divider -->
                    <div class="flex justify-center items-center space-x-4 mb-4">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-full animate-pulse"></div>
                        <div
                            class="w-32 h-2 rounded-full bg-gradient-to-r from-blue-500 via-purple-500 to-indigo-500 shadow-md">
                        </div>
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full animate-pulse delay-500">
                        </div>
                    </div>

                    <!-- Stats or Info Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-8 max-w-2xl mx-auto">
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                            <div class="text-2xl font-bold text-blue-600">AI</div>
                            <div class="text-sm text-gray-600">Powered Analysis</div>
                        </div>
                        <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-4 border border-purple-100">
                            <div class="text-2xl font-bold text-purple-600">⚡</div>
                            <div class="text-sm text-gray-600">Quick Results</div>
                        </div>
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-4 border border-green-100">
                            <div class="text-2xl font-bold text-green-600">✓</div>
                            <div class="text-sm text-gray-600">Accurate Detection</div>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('diagnosis.process') }}" method="POST" class="space-y-10">
                @csrf

                <!-- Enhanced Symptoms Selection Card -->
                <div
                    class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 overflow-hidden transform transition-all duration-300 hover:shadow-3xl">
                    <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 p-1">
                        <div class="bg-white rounded-t-3xl p-8 sm:p-10">
                            <div class="flex items-center justify-between mb-8">
                                <div class="flex items-center space-x-4">
                                    <div
                                        class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                    </div>
                                    <h2
                                        class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                        Gejala yang Dialami
                                    </h2>
                                </div>
                                <div id="selected-count"
                                    class="px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-sm font-semibold rounded-2xl shadow-lg transform transition-all duration-300 hover:scale-105">
                                    0 gejala dipilih
                                </div>
                            </div>

                            @error('symptoms')
                                <div
                                    class="mb-8 p-6 bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 rounded-xl shadow-md">
                                    <div class="flex items-center text-red-800">
                                        <svg class="h-6 w-6 mr-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span class="font-medium">{{ $message }}</span>
                                    </div>
                                </div>
                            @enderror

                            <!-- Enhanced Symptoms Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($symptoms as $symptom)
                                    <div class="symptom-item group">
                                        <label class="symptom-checkbox block relative">
                                            <input type="checkbox" name="symptoms[]" value="{{ $symptom->id }}"
                                                class="sr-only peer"
                                                {{ in_array($symptom->id, old('symptoms', [])) ? 'checked' : '' }}>

                                            <div
                                                class="cursor-pointer bg-gradient-to-br from-gray-50 to-white border-2 border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:border-indigo-300 hover:shadow-lg peer-checked:border-indigo-500 peer-checked:bg-gradient-to-br peer-checked:from-indigo-50 peer-checked:to-purple-50 peer-checked:shadow-xl transform hover:-translate-y-1 peer-checked:scale-105">
                                                <!-- Checkmark Icon -->
                                                {{-- appear only when the symptom selected --}}
                                                <!-- Checkmark Icon -->
                                                {{-- <div
                                                    class="absolute top-4 right-4 w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center transition-all duration-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-500 peer-checked:hidden">
                                                    <i class="fa fa-circle-check text-white peer-checked:text-blue-500"></i>
                                                </div> --}}

                                                <!-- Symptom Icon -->
                                                <div
                                                    class="w-12 h-12 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-xl flex items-center justify-center mb-4 group-hover:from-indigo-100 group-hover:to-purple-100 transition-all duration-300">
                                                    <svg class="w-6 h-6 text-indigo-600" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </div>

                                                <h3 class="font-bold text-gray-800 mb-2 text-lg">{{ $symptom->name }}</h3>
                                                @if ($symptom->description)
                                                    <p class="text-gray-600 text-sm leading-relaxed">
                                                        {{ $symptom->description }}</p>
                                                @endif
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Submit Button -->
                <div class="flex justify-center pb-12">
                    <button type="submit"
                        class="group relative px-12 py-5 rounded-2xl text-xl font-bold text-white bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-purple-500/30 flex items-center gap-4 overflow-hidden">
                        <!-- Button Glow Effect -->
                        <div
                            class="absolute inset-0 rounded-2xl bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 opacity-0 group-hover:opacity-30 blur-xl transition-opacity duration-300">
                        </div>

                        <!-- Animated Background -->
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl">
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000">
                            </div>
                        </div>

                        <div class="relative flex items-center gap-4">
                            <svg class="w-8 h-8 transform group-hover:rotate-12 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                            <span>Analisis Gejala</span>
                            <div class="w-2 h-2 bg-white rounded-full animate-ping"></div>
                        </div>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .symptom-checkbox input[type="checkbox"]:checked+div .checkmark-icon {
            animation: checkboxPulse 0.3s ease-in-out;
        }

        @keyframes checkboxPulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .symptom-item:hover {
            z-index: 10;
        }

        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.symptom-checkbox input[type="checkbox"]');
            const selectedCount = document.getElementById('selected-count');

            function updateSelectedCount() {
                const selected = document.querySelectorAll('.symptom-checkbox input[type="checkbox"]:checked');
                const count = selected.length;

                selectedCount.innerHTML = `
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-white rounded-full ${count > 0 ? 'animate-pulse' : ''}"></div>
                        <span>${count} ${count === 1 ? 'gejala' : 'gejala'} dipilih</span>
                    </div>
                `;

                // Enhanced styling based on selection count
                if (count > 0) {
                    selectedCount.className =
                        'px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-sm font-semibold rounded-2xl shadow-lg transform transition-all duration-300 hover:scale-105';
                } else {
                    selectedCount.className =
                        'px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-sm font-semibold rounded-2xl shadow-lg transform transition-all duration-300 hover:scale-105';
                }
            }

            // Add smooth animation when checkbox is clicked
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateSelectedCount();

                    // Add a little celebration effect when checking
                    if (this.checked) {
                        const card = this.closest('.symptom-item');
                        card.style.transform = 'scale(1.02)';
                        setTimeout(() => {
                            card.style.transform = '';
                        }, 200);
                    }
                });

                // Initialize count for pre-selected items
                if (checkbox.checked) {
                    checkbox.dispatchEvent(new Event('change'));
                }
            });

            // Initialize count display
            updateSelectedCount();
        });
    </script>
@endsection
