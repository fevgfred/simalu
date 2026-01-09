@extends('layouts.app')

@section('title', 'Agenda Desa')

@section('content')
<div class="container mx-auto px-4 py-20">
    <h1 class="text-4xl font-bold font-rubik mb-2 text-gray-800">Agenda Desa</h1>
    <p class="text-gray-600 mb-12">Jadwal acara dan kegiatan desa</p>

    <div class="max-w-3xl mx-auto">
        @forelse($agendas as $agenda)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 mb-6 border-l-4" style="border-color: var(--primary);">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-2xl font-bold font-rubik text-gray-800">{{ $agenda->title }}</h2>
                        <p class="text-gray-600 mt-2">{{ $agenda->description }}</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6 text-sm">
                    <div class="flex items-center space-x-2 text-accent font-semibold">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 7V3m8 4V3m4 6h-1v10c0 1-1 2-2 2H7c-1 0-2-1-2-2V9H4m16 0h-3.5M4 9h3.5M9 17h6"></path>
                        </svg>
                        <span>
                            @if(is_object($agenda->date))
                                {{ $agenda->date->format('d M Y') }}
                            @else
                                {{ \Carbon\Carbon::parse($agenda->date)->format('d M Y') }}
                            @endif
                        </span>
                    </div>
                    @if($agenda->time)
                        <div class="flex items-center space-x-2 text-primary font-semibold">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"></path>
                            </svg>
                            <span>{{ $agenda->time }} WIB</span>
                        </div>
                    @endif
                    @if($agenda->location)
                        <div class="flex items-center space-x-2 text-secondary font-semibold">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path>
                            </svg>
                            <span>{{ $agenda->location }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada agenda desa</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $agendas->links() }}
    </div>
</div>
@endsection
