@extends('layouts.app')

@section('title', 'UMKM Desa')

@section('content')
<div class="container mx-auto px-4 py-20">
    <h1 class="text-4xl font-bold font-rubik mb-2 text-gray-800">UMKM Desa</h1>
    <p class="text-gray-600 mb-12">Usaha Mikro Kecil Menengah dari masyarakat desa</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($umkms as $umkm)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                <img src="{{ $umkm->image ? asset('storage/' . $umkm->image) : 'https://via.placeholder.com/400x300' }}" 
                     alt="{{ $umkm->name }}" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-xl font-bold font-rubik text-gray-800 mb-2">{{ $umkm->name }}</h2>
                    <div class="mb-3">
                        <p class="text-sm text-gray-500">Pemilik</p>
                        <p class="text-gray-800 font-semibold">{{ $umkm->owner }}</p>
                    </div>
                    <p class="text-gray-600 mb-4">{{ $umkm->description }}</p>
                    @if($umkm->contact)
                        <div class="flex items-center space-x-2 text-primary text-sm">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"></path>
                            </svg>
                            <span>{{ $umkm->contact }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada data UMKM</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $umkms->links() }}
    </div>
</div>
@endsection
