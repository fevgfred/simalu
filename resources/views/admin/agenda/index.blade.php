@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline font-semibold">← Dashboard</a>
                <h2 class="text-2xl font-bold text-gray-800" style="font-family: 'Rubik'">Kelola Agenda</h2>
            </div>
            <a href="{{ route('admin.agenda.create') }}" class="bg-primary hover:bg-teal-600 text-white px-6 py-2 rounded-lg transition font-semibold">
                + Tambah Agenda
            </a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Judul</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Tanggal</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Waktu</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Lokasi</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($agendas as $agenda)
                        <tr class="border-t hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">{{ $agenda->title }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                @if(is_object($agenda->date))
                                    {{ $agenda->date->format('d M Y') }}
                                @else
                                    {{ \Carbon\Carbon::parse($agenda->date)->format('d M Y') }}
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $agenda->time ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $agenda->location ?? '-' }}</td>
                            <td class="px-6 py-4 flex gap-2">
                                <a href="{{ route('admin.agenda.edit', $agenda) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm transition font-semibold">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.agenda.destroy', $agenda) }}" style="display:inline;" onsubmit="return confirm('Yakin hapus agenda ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm transition font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                📭 Belum ada agenda. <a href="{{ route('admin.agenda.create') }}" class="text-primary hover:underline">Tambah sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $agendas->links() }}
        </div>
    </div>
</div>
@endsection
