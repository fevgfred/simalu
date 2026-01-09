@extends('layouts.app')

@section('title', 'Berita Desa')

@section('content')
<div class="container mx-auto px-4 py-20">
    <h1 class="text-4xl font-bold font-rubik mb-2 text-gray-800">Berita Desa</h1>
    <p class="text-gray-600 mb-12">Informasi dan berita terbaru dari desa kami</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($newsList as $news)
            <article class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                <img src="{{ $news->image ? asset('storage/' . $news->image) : 'https://via.placeholder.com/400x250' }}" 
                     alt="{{ $news->title }}" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="text-sm text-secondary font-semibold mb-2">
                        {{ $news->published_at?->format('d M Y') ?? 'Tidak dipublikasikan' }}
                    </div>
                    <h2 class="text-xl font-bold font-rubik text-gray-800 mb-3">{{ $news->title }}</h2>
                    <p class="text-gray-600 mb-4">{{ Str::limit(strip_tags($news->content), 150) }}</p>
                    <a href="#" class="text-primary hover:text-secondary font-semibold transition">Baca Selengkapnya →</a>
                </div>
            </article>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada berita desa</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $newsList->links() }}
    </div>
</div>
@endsection
