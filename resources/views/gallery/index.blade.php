@extends('layouts.app')

@section('title', 'Galeri Desa')

@section('content')
<div class="container mx-auto px-4 py-20">
    <h1 class="text-4xl font-bold font-rubik mb-2 text-gray-800">Galeri Desa</h1>
    <p class="text-gray-600 mb-12">Koleksi foto dan momen dari desa kami</p>

    <!-- Filter by Category -->
    <div class="mb-8 flex flex-wrap gap-2 justify-center">
        <button class="px-4 py-2 rounded-full text-white bg-primary hover:bg-secondary transition">Semua</button>
        <button class="px-4 py-2 rounded-full text-gray-700 bg-gray-200 hover:bg-gray-300 transition">Acara</button>
        <button class="px-4 py-2 rounded-full text-gray-700 bg-gray-200 hover:bg-gray-300 transition">Pariwisata</button>
        <button class="px-4 py-2 rounded-full text-gray-700 bg-gray-200 hover:bg-gray-300 transition">Kegiatan Sosial</button>
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-12">
        @forelse($galleries as $image)
            <div class="rounded-lg overflow-hidden shadow-md hover:shadow-lg transition group cursor-pointer">
                <img src="{{ $image->image ? asset('storage/' . $image->image) : 'https://via.placeholder.com/400x300' }}" 
                     alt="{{ $image->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
            </div>
        @empty
            <div class="col-span-4 text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada gambar di galeri</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    {{ $galleries->links() }}
</div>
@endsection
