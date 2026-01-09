@extends('layouts.app')

@section('title', 'Wisata Desa')

@section('content')
<div class="container mx-auto px-4 py-20">
    <h1 class="text-4xl font-bold font-rubik mb-2 text-gray-800">Wisata Desa</h1>
    <p class="text-gray-600 mb-12">Tempat-tempat menarik untuk dikunjungi di desa kami</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($tourisms as $tourism)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                <img src="{{ $tourism->image ? asset('storage/' . $tourism->image) : 'https://via.placeholder.com/400x300' }}" 
                     alt="{{ $tourism->name }}" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-xl font-bold font-rubik text-gray-800 mb-3">{{ $tourism->name }}</h2>
                    <p class="text-gray-600 mb-4">{{ $tourism->description }}</p>
                    
                    <div class="space-y-2 text-sm">
                        @if($tourism->location)
                            <div class="flex items-center space-x-2 text-gray-600">
                                <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path>
                                </svg>
                                <span>{{ $tourism->location }}</span>
                            </div>
                        @endif
                        @if($tourism->contact)
                            <div class="flex items-center space-x-2 text-gray-600">
                                <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"></path>
                                </svg>
                                <span>{{ $tourism->contact }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada data wisata desa</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $tourisms->links() }}
    </div>
</div>
@endsection
