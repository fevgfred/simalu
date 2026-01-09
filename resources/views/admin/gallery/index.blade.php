@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline font-semibold">← Dashboard</a>
                <h2 class="text-2xl font-bold text-gray-800" style="font-family: 'Rubik'">Kelola Galeri</h2>
            </div>
            <a href="{{ route('admin.gallery.create') }}" class="bg-primary hover:bg-teal-600 text-white px-6 py-2 rounded-lg transition font-semibold">
                + Tambah Galeri
            </a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($galleries as $gallery)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800 mb-2 truncate">{{ $gallery->title }}</h3>
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $gallery->description }}</p>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.gallery.edit', $gallery) }}" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm transition font-semibold text-center">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.gallery.destroy', $gallery) }}" style="flex: 1;" onsubmit="return confirm('Yakin hapus galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm transition font-semibold">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-lg">
                    <p class="text-gray-500 mb-4">📭 Belum ada galeri</p>
                    <a href="{{ route('admin.gallery.create') }}" class="text-primary hover:underline font-semibold">Tambah sekarang</a>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $galleries->links() }}
        </div>
    </div>
</div>
@endsection
