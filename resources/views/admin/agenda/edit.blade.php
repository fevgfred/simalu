@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <a href="{{ route('admin.agenda.index') }}" class="text-primary hover:underline font-semibold">← Kembali ke Daftar Agenda</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-6" style="font-family: 'Rubik'">Edit Agenda</h2>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.agenda.update', $agenda) }}">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Judul Agenda *</label>
                    <input 
                        type="text" 
                        name="title" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('title') border-red-500 @enderror"
                        value="{{ old('title', $agenda->title) }}"
                        placeholder="Masukkan judul agenda"
                        required
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi *</label>
                    <textarea 
                        name="description" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary h-32 @error('description') border-red-500 @enderror"
                        placeholder="Masukkan deskripsi agenda"
                        required
                    >{{ old('description', $agenda->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Tanggal *</label>
                        <input 
                            type="date" 
                            name="date" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('date') border-red-500 @enderror"
                            value="{{ old('date', \Carbon\Carbon::parse($agenda->date)->format('Y-m-d')) }}"
                            required
                        >
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Waktu *</label>
                        <input 
                            type="time" 
                            name="time" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary @error('time') border-red-500 @enderror"
                            value="{{ old('time', $agenda->time) }}"
                            required
                        >
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Lokasi</label>
                    <input 
                        type="text" 
                        name="location" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                        value="{{ old('location', $agenda->location) }}"
                        placeholder="Masukkan lokasi agenda"
                    >
                </div>

                <div class="flex gap-4">
                    <button 
                        type="submit" 
                        class="bg-primary hover:bg-teal-600 text-white font-bold py-3 px-8 rounded-lg transition"
                    >
                        Update Agenda
                    </button>
                    <a 
                        href="{{ route('admin.agenda.index') }}" 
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
