@extends('layouts.app')

@section('title', 'Sejarah Desa')

@section('content')
<div class="container mx-auto px-4 py-20">
    <h1 class="text-4xl font-bold font-rubik mb-2 text-gray-800">Sejarah Desa</h1>
    <p class="text-gray-600 mb-12">Perjalanan dan warisan budaya desa kami</p>

    <div class="max-w-4xl mx-auto">
        @forelse($histories as $history)
            <article class="bg-white rounded-lg shadow-md p-8 mb-8">
                @if($history->image)
                    <img src="{{ asset('storage/' . $history->image) }}" alt="{{ $history->title }}" class="w-full h-96 object-cover rounded-lg mb-6">
                @endif
                <h2 class="text-3xl font-bold font-rubik text-gray-800 mb-4">{{ $history->title }}</h2>
                <div class="prose prose-lg max-w-none text-gray-700">
                    {!! $history->content !!}
                </div>
            </article>
        @empty
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada data sejarah desa</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
