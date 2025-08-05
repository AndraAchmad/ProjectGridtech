<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gridtech Production Monitoring')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <header class="bg-white shadow-md sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-800 tracking-wider">
                GRIDTECH
            </a>

            <!-- Wrapper untuk semua menu di sebelah kanan -->
            <div class="hidden md:flex items-center space-x-8">
                
                <!-- Menu Navigasi Utama -->
                <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
                <a href="{{ route('about') }}" class="hover:text-blue-600">Tentang Kami</a>
                <a href="{{ route('services') }}" class="hover:text-blue-600">Layanan</a>
                @auth
                    @if(auth()->user()->usertype !== 'admin')
                        <a href="{{ route('tracking') }}" class="font-semibold text-blue-600 hover:text-blue-800">Lacak Proyek</a>
                    @endif
                @endauth

                <!-- Tombol Aksi Login/Register/Panel -->
                <div class="flex items-center space-x-4">
                    @auth
                        @if (auth()->user()->usertype === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                                <i class="fas fa-user-shield mr-2"></i>Admin Panel
                            </a>
                        @else
                            <a href="{{ route('tracking') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                <i class="fas fa-tasks mr-2"></i>Lacak Proyek
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="hover:text-blue-600">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Register</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; {{ date('Y') }} Gridtech. Semua Hak Cipta Dilindungi.</p>
            <div class="mt-4 flex justify-center space-x-6">
                <a href="#" class="hover:text-blue-400"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-blue-400"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-blue-400"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </footer>

</body>
</html>