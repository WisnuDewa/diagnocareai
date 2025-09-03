@extends('admin.layouts.sidebar')

@section('title', 'Data Penyakit')

@section('content')
    @if (session()->has('success'))
        <div class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50"
            role="alert">
            <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                viewBox="0 0 20 20">
                <path
                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
            </svg>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">Success!</span> {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="w-full mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-sm">
            <!-- Search Form -->
            <div class="p-6 border-b-2 border-gray-200 flex justify-between">
                <div class="flex gap-2">
                    <form action="" method="GET">
                        <div class="relative">
                            <input type="text" name="search" placeholder="Cari data..." value="{{ request('search') }}"
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                            <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </form>
                    <button class="px-4 py-2 text-sm bg-gray-500 text-white font-medium rounded-lg">
                        <i class="fas fa-magnifying-glass mr-1"></i>
                        Cari
                    </button>
                    <a href="{{ route('admin-disease.index') }}"
                        class="px-4 py-2 text-sm bg-red-500 text-white font-medium rounded-lg">
                        <i class="fas fa-retweet mr-1"></i>
                        Reset
                    </a>
                </div>
                <a href="{{ route('admin-disease.create') }}"
                    class="px-4 py-2 text-sm bg-green-500 text-white font-medium rounded-lg">
                    <i class="fas fa-circle-plus mr-1"></i>
                    Tambah
                </a>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Deskripsi
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Rekomendasi
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($diseases as $disease)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $disease->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $disease->description }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $disease->treatment_recommendation }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin-disease.edit', $disease->id) }}"
                                            class="px-3 py-2 bg-yellow-50 border border-yellow-500 text-yellow-800 hover:bg-yellow-100 rounded-md">
                                            <i class="fas fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin-disease.destroy', $disease->id) }}" method="POST">
                                            @method('DELETE')
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-2 bg-red-50 border border-red-500 text-red-800 hover:bg-red-100 rounded-md">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    Tidak ada data ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $diseases->links() }}
            </div>

        </div>
    </div>
@endsection
