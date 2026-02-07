<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catering Muim Admin - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-indigo-700 text-white h-screen fixed">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-8">Catering Muim Admin</h1>
                
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="block p-3 rounded-lg hover:bg-indigo-600 transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600' : '' }}">
                        <svg class="inline mr-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2 10V5a1 1 0 00-1-1h-3"></path>
                        </svg>
                        Dashboard
                    </a>
                    
                    <!-- Paket Management -->
                    <div>
                        <a href="#" class="block p-3 rounded-lg hover:bg-indigo-600 transition 
                            {{ request()->routeIs('admin.paket.*') ? 'bg-indigo-600' : '' }}">
                            <svg class="inline mr-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Kelola Paket
                        </a>
                        <ul class="pl-8 mt-2 space-y-1">
                            <li>
                                <a href="{{ route('admin.paket.index') }}" 
                                   class="block p-2 rounded hover:bg-indigo-600 transition 
                                   {{ request()->routeIs('admin.paket.index') ? 'bg-indigo-600' : '' }}">
                                    Daftar Paket
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.paket.create') }}" 
                                   class="block p-2 rounded hover:bg-indigo-600 transition 
                                   {{ request()->routeIs('admin.paket.create') ? 'bg-indigo-600' : '' }}">
                                    Tambah Paket
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Pembayaran Management -->
                    <div>
                        <a href="#" class="block p-3 rounded-lg hover:bg-indigo-600 transition 
                            {{ request()->routeIs('admin.jenis-pembayaran.*') ? 'bg-indigo-600' : '' }}">
                            <svg class="inline mr-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Kelola Pembayaran
                        </a>
                        <ul class="pl-8 mt-2 space-y-1">
                            <li>
                                <a href="{{ route('admin.jenis-pembayaran.index') }}" 
                                   class="block p-2 rounded hover:bg-indigo-600 transition 
                                   {{ request()->routeIs('admin.jenis-pembayaran.index') ? 'bg-indigo-600' : '' }}">
                                    Metode Pembayaran
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.jenis-pembayaran.create') }}" 
                                   class="block p-2 rounded hover:bg-indigo-600 transition 
                                   {{ request()->routeIs('admin.jenis-pembayaran.create') ? 'bg-indigo-600' : '' }}">
                                    Tambah Metode
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Laporan -->
                    <a href="{{ route('admin.laporan.index') }}" 
                       class="block p-3 rounded-lg hover:bg-indigo-600 transition 
                       {{ request()->routeIs('admin.laporan.*') ? 'bg-indigo-600' : '' }}">
                        <svg class="inline mr-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Laporan Penjualan
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="ml-64 w-full">
            <!-- Top Navbar -->
            <nav class="bg-white shadow-lg h-16 flex items-center px-6">
                <div class="flex items-center">
                    <button class="text-gray-600 focus:outline-none" id="toggleSidebar">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="ml-auto flex items-center space-x-4">
                    @auth('admin')
                        <span class="text-gray-700">Halo, {{ Auth::guard('admin')->user()->name }}</span>
                        <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </nav>

            <!-- Page Content -->
            <main class="p-6 pt-8">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.querySelector('.w-64').classList.toggle('hidden');
            document.querySelector('.ml-64').classList.toggle('ml-0');
        });
    </script>
</body>
</html>