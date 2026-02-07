<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catering Muim - @yield('title', 'Home')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-indigo-600">
                        🍽️ Catering Muim
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    @guest('pelanggan')
                        <a href="{{ route('pelanggan.login') }}" class="text-gray-700 hover:text-indigo-600">
                            Login
                        </a>
                        <a href="{{ route('pelanggan.register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Register
                        </a>
                    @else
                        <span class="text-gray-700">Halo, {{ Auth::guard('pelanggan')->user()->nama_pelanggan }}</span>
                        <form action="{{ route('pelanggan.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                Logout
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="py-8">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2026 Catering Muim. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>