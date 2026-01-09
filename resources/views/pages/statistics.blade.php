@extends('layouts.app')

@section('title', 'Statistik Desa')

@section('content')
<div class="container mx-auto px-4 py-20">
    <h1 class="text-4xl font-bold font-rubik mb-2 text-gray-800">Statistik Desa</h1>
    <p class="text-gray-600 mb-12">Data statistik dan demografi desa</p>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        @forelse($statistics as $stat)
            <div class="bg-white rounded-lg shadow-md p-8 text-center border-t-4" style="border-color: var(--primary);">
                <div class="text-4xl font-bold text-primary mb-2">{{ number_format($stat->value) }}</div>
                <p class="text-gray-600 font-semibold">{{ $stat->label }}</p>
                @if($stat->category)
                    <p class="text-xs text-gray-500 mt-2">{{ $stat->category }}</p>
                @endif
            </div>
        @empty
            <div class="col-span-4 text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada data statistik</p>
            </div>
        @endforelse
    </div>

    <!-- Additional Statistics Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-gradient-to-br from-primary/10 to-secondary/10 rounded-lg p-8">
            <h2 class="text-2xl font-bold font-rubik text-gray-800 mb-6">Demografi Penduduk</h2>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Laki-laki</span>
                        <span class="font-semibold text-gray-800">45%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-primary h-2 rounded-full" style="width: 45%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Perempuan</span>
                        <span class="font-semibold text-gray-800">55%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-secondary h-2 rounded-full" style="width: 55%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-accent/10 to-primary/10 rounded-lg p-8">
            <h2 class="text-2xl font-bold font-rubik text-gray-800 mb-6">Tingkat Pendidikan</h2>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">SD/MI</span>
                        <span class="font-semibold text-gray-800">25%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-primary h-2 rounded-full" style="width: 25%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">SMP/MTS</span>
                        <span class="font-semibold text-gray-800">30%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-secondary h-2 rounded-full" style="width: 30%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">SMA/MA</span>
                        <span class="font-semibold text-gray-800">35%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-accent h-2 rounded-full" style="width: 35%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Sarjana</span>
                        <span class="font-semibold text-gray-800">10%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-gray-400 h-2 rounded-full" style="width: 10%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
