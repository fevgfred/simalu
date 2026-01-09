@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <a href="{{ route('admin.umkm.index') }}" class="text-primary hover:underline font-semibold">← Kembali ke Daftar UMKM</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-6" style="font-family: 'Rubik'">Edit UMKM</h2>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.umkm.update', $umkm) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Nama UMKM *</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('name') border-red-500 @enderror"
                        value="{{ old('name', $umkm->name) }}"
                        placeholder="Masukkan nama UMKM"
                        required
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi *</label>
                    <textarea 
                        name="description" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary h-32 @error('description') border-red-500 @enderror"
                        placeholder="Masukkan deskripsi UMKM"
                        required
                    >{{ old('description', $umkm->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nama Pemilik *</label>
                        <input 
                            type="text" 
                            name="owner" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('owner') border-red-500 @enderror"
                            value="{{ old('owner', $umkm->owner) }}"
                            placeholder="Masukkan nama pemilik"
                            required
                        >
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Kategori</label>
                        <input 
                            type="text" 
                            name="category" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                            value="{{ old('category', $umkm->category) }}"
                            placeholder="Contoh: Kerajinan, Makanan"
                        >
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Kontak (WA/Telp) *</label>
                    <input 
                        type="text" 
                        name="contact" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('contact') border-red-500 @enderror"
                        value="{{ old('contact', $umkm->contact) }}"
                        placeholder="Contoh: 0812-3456-7890"
                        required
                    >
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
                    @if ($umkm->image)
                        <div class="mt-4">
                            <p class="text-sm font-semibold text-gray-700 mb-2">Gambar saat ini:</p>
                            <img src="{{ asset($umkm->image) }}" alt="{{ $umkm->name }}" class="w-32 h-32 object-cover rounded">
                        </div>
                    @endif
                </div>

                <div class="flex gap-4">
                    <button 
                        type="submit" 
                        class="bg-primary hover:bg-teal-600 text-white font-bold py-3 px-8 rounded-lg transition"
                    >
                        Update UMKM
                    </button>
                    <a 
                        href="{{ route('admin.umkm.index') }}" 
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
