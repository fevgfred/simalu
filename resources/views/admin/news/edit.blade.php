@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <a href="{{ route('admin.news.index') }}" class="text-primary hover:underline font-semibold">← Kembali ke Daftar Berita</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-6" style="font-family: 'Rubik'">Edit Berita</h2>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Judul Berita *</label>
                    <input 
                        type="text" 
                        name="title" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('title') border-red-500 @enderror"
                        value="{{ old('title', $news->title) }}"
                        placeholder="Masukkan judul berita"
                        required
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Konten *</label>
                    <textarea 
                        name="content" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary h-64 @error('content') border-red-500 @enderror"
                        placeholder="Masukkan isi berita"
                        required
                    >{{ old('content', $news->content) }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Gambar</label>
                    <input 
                        type="file" 
                        name="image" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('image') border-red-500 @enderror"
                        accept="image/*"
                    >
                    <p class="text-sm text-gray-500 mt-2">Format: JPG, PNG, GIF (Maks 2MB)</p>
                    @if ($news->image)
                        <p class="text-sm text-gray-600 mt-2">Gambar saat ini: {{ $news->image }}</p>
                    @endif
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Tanggal Publikasi *</label>
                    <input 
                        type="datetime-local" 
                        name="published_at" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('published_at') border-red-500 @enderror"
                        value="{{ old('published_at', $news->published_at->format('Y-m-d\TH:i')) }}"
                        required
                    >
                </div>

                <div class="flex gap-4">
                    <button 
                        type="submit" 
                        class="bg-primary hover:bg-teal-600 text-white font-bold py-3 px-8 rounded-lg transition"
                    >
                        Update Berita
                    </button>
                    <a 
                        href="{{ route('admin.news.index') }}" 
                        class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-8 rounded-lg transition"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
