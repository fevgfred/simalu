@extends('layouts.app')

@section('title', 'Struktur Pemerintahan Desa')

@section('content')
<div class="container mx-auto px-4 py-20">
    <h1 class="text-4xl font-bold font-rubik mb-2 text-gray-800">Struktur Pemerintahan Desa</h1>
    <p class="text-gray-600 mb-12">Susunan organisasi pemerintahan desa</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($government as $official)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                <img src="{{ $official->image ? asset('storage/' . $official->image) : 'https://via.placeholder.com/400x300' }}" 
                     alt="{{ $official->name }}" class="w-full h-56 object-cover bg-gray-200">
                <div class="p-6">
                    <h2 class="text-xl font-bold font-rubik text-gray-800 mb-1">{{ $official->name }}</h2>
                    <p class="text-primary font-semibold mb-4">{{ $official->position }}</p>
                    @if($official->bio)
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($official->bio, 100) }}</p>
                    @endif
                    @if($official->contact)
                        <div class="flex items-center space-x-2 text-secondary text-sm">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"></path>
                            </svg>
                            <span>{{ $official->contact }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada data struktur pemerintahan</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
