@extends('admin.layouts.sidebar')

@section('title', 'Edit Data Penyakit')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-sm">
            <div class="p-6">

                <form action="{{ route('admin-disease.update', $disease->id) }}" method="POST">
                    @method('PATCH')
                    @csrf

                    <!-- Nama -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama
                        </label>
                        <input type="text" name="name" id="name" value="{{ $disease->name }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                            Deskripsi
                        </label>
                        <textarea name="description" id="description" rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">{{ $disease->description }}</textarea>
                    </div>

                    <!-- Rekomendasi -->
                    <div class="mb-6">
                        <label for="treatment_recommendation" class="block text-sm font-medium text-gray-700 mb-2">
                            Rekomendasi
                        </label>
                        <textarea name="treatment_recommendation" id="treatment_recommendation" rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">{{ $disease->treatment_recommendation }}
                        </textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-2 mb-6">
                        @foreach ($symptoms as $symptom)
                            <div class="flex items-center ps-4 border border-gray-200 rounded-sm">
                                <input id="symptoms_field_{{ $symptom->id }}" type="checkbox" value="{{ $symptom->id }}"
                                    name="symptoms[]"
                                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500"
                                    {{ isset($selected_symptoms) && in_array($symptom->id, $selected_symptoms) ? 'checked' : '' }}>
                                <label for="symptoms_field_{{ $symptom->id }}"
                                    class="w-full py-4 ms-2 text-sm font-medium text-black">
                                    {{ $symptom->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div class="mb-4">
                        <label for="confidence_level" class="block text-sm font-medium text-gray-700 mb-1">
                            Confidence Level
                        </label>
                        <input type="text" name="confidence_level" id="confidence_level"
                            value="{{ $disease->rules[0] ? $disease->rules[0]?->confidence_level : '' }}"
                            placeholder="Tentukan confidence level"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                    </div>


                    <!-- Submit Button -->
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin-disease.index') }}"
                            class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
