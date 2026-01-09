@extends('layouts.app')

@section('title', 'Wilayah Desa')

@section('content')
<div class="container mx-auto px-4 py-20">
    <h1 class="text-4xl font-bold font-rubik mb-2 text-gray-800">Wilayah Desa</h1>
    <p class="text-gray-600 mb-12">Pembagian wilayah administrasi desa</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        @forelse($regions as $region)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                @if($region->image)
                    <img src="{{ asset('storage/' . $region->image) }}" alt="{{ $region->name }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-6">
                    <h2 class="text-2xl font-bold font-rubik text-gray-800 mb-3">{{ $region->name }}</h2>
                    <p class="text-gray-600">{{ $region->description }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-2 text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada data wilayah desa</p>
            </div>
        @endforelse
    </div>

    <!-- Map -->
    <div class="rounded-lg overflow-hidden shadow-lg">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.2187343375256!2d110.39656332345028!3d-7.797068392045974!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a57fb57fb57fb%3A0x57fb57fb57fb57fb!2sDesa!5e0!3m2!1sid!2sid!4v1234567890" 
                width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>
@endsection
