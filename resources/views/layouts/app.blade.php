<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Desa')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #36d4ad;
            --secondary: #86cde5;
            --accent: #60a6dd;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Rubik', sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-bold">
                        D
                    </div>
                    <h1 class="text-xl font-bold text-gray-800">Sistem Informasi Desa</h1>
                </div>
                
                <button id="menu-toggle" class="lg:hidden text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                
                <ul id="nav-menu" class="hidden lg:flex space-x-6 text-gray-700 pr-4">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition">Beranda</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-primary transition">Berita</a></li>
                    <li><a href="{{ route('agenda.index') }}" class="hover:text-primary transition">Agenda</a></li>
                    <li class="relative group">
                        <button class="hover:text-primary transition">Informasi Desa</button>
                        <div class="hidden group-hover:block absolute left-0 mt-0 bg-white rounded shadow-lg z-10">
                            <a href="{{ route('history') }}" class="block px-4 py-2 hover:bg-primary hover:text-white">Sejarah Desa</a>
                            <a href="{{ route('regions') }}" class="block px-4 py-2 hover:bg-primary hover:text-white">Wilayah Desa</a>
                            <a href="{{ route('gallery') }}" class="block px-4 py-2 hover:bg-primary hover:text-white">Galeri Desa</a>
                        </div>
                    </li>
                    <li class="relative group">
                        <button class="hover:text-primary transition">Potensi Desa</button>
                        <div class="hidden group-hover:block absolute left-0 mt-0 bg-white rounded shadow-lg z-10">
                            <a href="{{ route('umkm') }}" class="block px-4 py-2 hover:bg-primary hover:text-white">UMKM</a>
                            <a href="{{ route('tourism') }}" class="block px-4 py-2 hover:bg-primary hover:text-white">Wisata</a>
                            <a href="{{ route('statistics') }}" class="block px-4 py-2 hover:bg-primary hover:text-white">Statistik</a>
                        </div>
                    </li>
                    <li class="relative group">
                        <button class="hover:text-primary transition">Organisasi</button>
                        <div class="hidden group-hover:block absolute right-0 mt-0 bg-white rounded shadow-lg z-10 min-w-48">
                            <a href="{{ route('government') }}" class="block px-4 py-2 hover:bg-primary hover:text-white">Pemerintahan</a>
                            <a href="#" class="block px-4 py-2 hover:bg-primary hover:text-white">BPD</a>
                            <a href="#" class="block px-4 py-2 hover:bg-primary hover:text-white">LPM</a>
                            <a href="#" class="block px-4 py-2 hover:bg-primary hover:text-white">PKK</a>
                            <a href="#" class="block px-4 py-2 hover:bg-primary hover:text-white">Karang Taruna</a>
                        </div>
                    </li>
                </ul>
            </div>
            
            <!-- Mobile Menu -->
            <ul id="mobile-menu" class="hidden mt-4 space-y-2 text-gray-700 lg:hidden">
                <li><a href="{{ route('home') }}" class="block py-2 hover:text-primary">Beranda</a></li>
                <li><a href="{{ route('news.index') }}" class="block py-2 hover:text-primary">Berita</a></li>
                <li><a href="{{ route('agenda.index') }}" class="block py-2 hover:text-primary">Agenda</a></li>
                <li><a href="{{ route('history') }}" class="block py-2 hover:text-primary">Sejarah Desa</a></li>
                <li><a href="{{ route('regions') }}" class="block py-2 hover:text-primary">Wilayah Desa</a></li>
                <li><a href="{{ route('gallery') }}" class="block py-2 hover:text-primary">Galeri Desa</a></li>
                <li><a href="{{ route('umkm') }}" class="block py-2 hover:text-primary">UMKM</a></li>
                <li><a href="{{ route('tourism') }}" class="block py-2 hover:text-primary">Wisata Desa</a></li>
                <li><a href="{{ route('statistics') }}" class="block py-2 hover:text-primary">Statistik</a></li>
                <li><a href="{{ route('government') }}" class="block py-2 hover:text-primary">Struktur Pemerintahan</a></li>
            </ul>
        </div>
    </nav>

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-20 py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="font-rubik font-bold text-lg mb-4">Sistem Informasi Desa</h3>
                    <p class="text-gray-400">Platform informasi digital untuk transparansi dan komunikasi dengan masyarakat desa.</p>
                </div>
                <div>
                    <h4 class="font-rubik font-bold mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-primary">Berita</a></li>
                        <li><a href="{{ route('agenda.index') }}" class="hover:text-primary">Agenda</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-primary">Galeri</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-rubik font-bold mb-4">Informasi</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('history') }}" class="hover:text-primary">Sejarah Desa</a></li>
                        <li><a href="{{ route('regions') }}" class="hover:text-primary">Wilayah Desa</a></li>
                        <li><a href="{{ route('umkm') }}" class="hover:text-primary">UMKM</a></li>
                        <li><a href="{{ route('tourism') }}" class="hover:text-primary">Wisata</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-rubik font-bold mb-4">Kontak</h4>
                    <p class="text-gray-400 mb-2">Email: info@desa.gov.id</p>
                    <p class="text-gray-400 mb-2">Telepon: (0274) 123-4567</p>
                    <p class="text-gray-400">Alamat: Desa, Kecamatan, Kabupaten</p>
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-8">
                <p class="text-center text-gray-400">&copy; 2025 Sistem Informasi Desa. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        
        menuToggle?.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
    
    @stack('scripts')
</body>
</html>
