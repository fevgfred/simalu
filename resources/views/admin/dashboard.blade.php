@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Admin Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <h2 class="text-2xl font-bold text-gray-800" style="font-family: 'Rubik'">📊 Admin Panel</h2>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-primary transition">← Kembali ke Website</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8" style="font-family: 'Rubik'">Selamat Datang, {{ Auth::user()->name }}!</h1>

        <!-- Dashboard Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <h3 class="text-gray-600 font-semibold text-sm mb-2">Total Berita</h3>
                <p class="text-3xl font-bold text-primary">{{ $totalNews }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <h3 class="text-gray-600 font-semibold text-sm mb-2">Total Agenda</h3>
                <p class="text-3xl font-bold text-secondary">{{ $totalAgenda }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <h3 class="text-gray-600 font-semibold text-sm mb-2">Total Galeri</h3>
                <p class="text-3xl font-bold text-accent">{{ $totalGallery }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <h3 class="text-gray-600 font-semibold text-sm mb-2">Total UMKM</h3>
                <p class="text-3xl font-bold" style="color: #36d4ad">{{ $totalUMKM }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <h3 class="text-gray-600 font-semibold text-sm mb-2">Total Wisata</h3>
                <p class="text-3xl font-bold" style="color: #86cde5">{{ $totalTourism }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <h3 class="text-gray-600 font-semibold text-sm mb-2">Total Statistik</h3>
                <p class="text-3xl font-bold" style="color: #60a6dd">{{ $totalStatistic }}</p>
            </div>
        </div>

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('admin.news.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl hover:scale-105 transition transform cursor-pointer border-l-4 border-primary">
                <h3 class="text-xl font-bold text-gray-800 mb-2" style="font-family: 'Rubik'">📰 Kelola Berita</h3>
                <p class="text-gray-600 text-sm">Tambah, edit, dan hapus berita desa</p>
                <div class="mt-4 text-primary font-semibold">Kelola →</div>
            </a>

            <a href="{{ route('admin.agenda.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl hover:scale-105 transition transform cursor-pointer border-l-4 border-secondary">
                <h3 class="text-xl font-bold text-gray-800 mb-2" style="font-family: 'Rubik'">📅 Kelola Agenda</h3>
                <p class="text-gray-600 text-sm">Kelola jadwal acara desa</p>
                <div class="mt-4 text-secondary font-semibold">Kelola →</div>
            </a>

            <a href="{{ route('admin.gallery.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl hover:scale-105 transition transform cursor-pointer border-l-4 border-accent">
                <h3 class="text-xl font-bold text-gray-800 mb-2" style="font-family: 'Rubik'">🖼️ Kelola Galeri</h3>
                <p class="text-gray-600 text-sm">Kelola foto dan gambar desa</p>
                <div class="mt-4 text-accent font-semibold">Kelola →</div>
            </a>

            <a href="{{ route('admin.umkm.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl hover:scale-105 transition transform cursor-pointer border-l-4" style="border-left-color: #36d4ad">
                <h3 class="text-xl font-bold text-gray-800 mb-2" style="font-family: 'Rubik'">🏪 Kelola UMKM</h3>
                <p class="text-gray-600 text-sm">Kelola produk unggulan desa</p>
                <div class="mt-4 font-semibold" style="color: #36d4ad">Kelola →</div>
            </a>
        </div>
    </div>
</div>
@endsection
