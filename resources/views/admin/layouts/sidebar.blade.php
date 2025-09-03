<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg transform transition-transform duration-200 ease-in-out lg:translate-x-0"
        id="sidebar">
        <!-- Logo Section -->
        <div class="flex items-center justify-center h-16 px-6 border-b border-gray-200">
            <h1 class="text-xl font-bold text-gray-800">AdminPanel</h1>
        </div>

        <!-- Navigation Menu -->
        <nav class="mt-6 px-3">
            <div class="space-y-1">
                <!-- Dashboard -->


                <!-- Users -->
                <a href="{{ route('admin-disease.index') }}"
                    class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150 {{ request()->routeIs('admin-disease.index*') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-700' : '' }}">
                    <i class="fas fa-users w-5 h-5 mr-3"></i>
                    Data Penyakit
                </a>

                <!-- Products -->
                <a href="{{ route('admin-symptom.index') }}"
                    class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150 {{ request()->routeIs('admin-symptom.index*') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-700' : '' }}">
                    <i class="fas fa-box w-5 h-5 mr-3"></i>
                    Data Gejala
                </a>

                <!-- Settings Dropdown -->
                {{-- <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center justify-between w-full px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150">
                        <div class="flex items-center">
                            <i class="fas fa-cog w-5 h-5 mr-3"></i>
                            Settings
                        </div>
                        <i class="fas fa-chevron-down w-3 h-3 transition-transform duration-200"
                            :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-1 ml-6 space-y-1">
                        <a href=""
                            class="flex items-center px-3 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150">
                            <i class="fas fa-sliders-h w-4 h-4 mr-3"></i>
                            General
                        </a>
                        <a href=""
                            class="flex items-center px-3 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150">
                            <i class="fas fa-shield-alt w-4 h-4 mr-3"></i>
                            Security
                        </a>
                        <a href=""
                            class="flex items-center px-3 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150">
                            <i class="fas fa-bell w-4 h-4 mr-3"></i>
                            Notifications
                        </a>
                    </div>
                </div> --}}
            </div>

            <!-- Divider -->
            <div class="my-6 border-t border-gray-200"></div>

            <!-- Bottom Menu Items -->

        </nav>
    </div>

    <!-- Mobile Overlay -->
    <div class="fixed inset-0 z-40 lg:hidden" id="sidebar-overlay" style="display: none;">
        <div class="absolute inset-0 bg-gray-600 opacity-75" onclick="toggleSidebar()"></div>
    </div>

    <!-- Main Content -->
    <div class="lg:ml-64">
        <!-- Top Navigation Bar -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between px-6 py-4">
                <!-- Mobile Menu Button -->
                <button class="lg:hidden text-gray-500 hover:text-gray-700" onclick="toggleSidebar()">
                    <i class="fas fa-bars w-6 h-6"></i>
                </button>

                <!-- Page Title -->
                <h2 class="text-xl font-semibold text-gray-800">
                    @yield('title', 'Dashboard')
                </h2>

                <!-- User Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">


                    <div x-show="open" @click.away="open = false" x-transition
                        class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                        <a href="" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user w-4 h-4 mr-3"></i>
                            Profile
                        </a>
                        <a href="" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-cog w-4 h-4 mr-3"></i>
                            Account Settings
                        </a>
                        <div class="border-t border-gray-200 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                <i class="fas fa-sign-out-alt w-4 h-4 mr-3"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6">
            <!-- Breadcrumb -->
            <nav class="mb-6" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm text-gray-500">
                    <li>
                        <a href="" class="hover:text-gray-700">Dashboard</a>
                    </li>
                    @hasSection('breadcrumb')
                        @yield('breadcrumb')
                    @endif
                </ol>
            </nav>

            <!-- Content Area -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.toggle('-translate-x-full');

            if (sidebar.classList.contains('-translate-x-full')) {
                overlay.style.display = 'none';
            } else {
                overlay.style.display = 'block';
            }
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth < 1024) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>

</html>
