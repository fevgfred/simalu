@extends('layouts.app')

@section('title', 'Beranda - Sistem Informasi Desa')

@section('content')
<!-- Hero Section dengan Carousel Berita -->
<section class="relative bg-gradient-to-r from-primary via-secondary to-accent text-white py-20 overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <!-- Left Content -->
            <div class="z-10">
                <h1 class="text-5xl font-bold font-rubik mb-6">Selamat Datang di Sistem Informasi Desa Margaluyu</h1>
                <p class="text-lg mb-8">Jembatan komunikasi antara pemerintah desa dan masyarakat untuk pembangunan berkelanjutan.</p>
                <div class="flex gap-4 flex-wrap">
                    <a href="#berita" class="bg-white text-primary font-bold px-8 py-3 rounded-lg hover:bg-gray-100 transition">
                        Jelajahi Berita
                    </a>
                    <a href="{{ route('umkm') }}" class="border-2 border-white text-white font-bold px-8 py-3 rounded-lg hover:bg-white hover:text-primary transition">
                        Lihat UMKM
                    </a>
                </div>
            </div>
            
            <!-- Right Carousel -->
            <div class="relative h-80 rounded-lg overflow-hidden shadow-2xl">
                <div id="carousel" class="relative w-full h-full">
                    @forelse($latestNews as $index => $news)
                        <div class="carousel-item absolute w-full h-full transition-opacity duration-1000 opacity-0 flex items-center justify-center" style="transition: opacity 1s ease-in-out;" data-index="{{ $index }}">
                            <div class="w-full h-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center p-6">
                                <div class="text-center text-white">
                                    <div class="text-4xl font-bold font-rubik mb-4">📰</div>
                                    <p class="text-lg font-semibold">{{ Str::limit($news->title, 40) }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-600">Tidak ada berita</span>
                        </div>
                    @endforelse
                </div>
                
                <!-- Carousel Controls -->
                @if(count($latestNews) > 1)
                    <button onclick="prevSlide()" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white text-primary rounded-full p-2 hover:bg-gray-100 z-20 shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <button onclick="nextSlide()" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white text-primary rounded-full p-2 hover:bg-gray-100 z-20 shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Highlight Berita Terbaru -->
<section id="berita" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold font-rubik mb-4 text-gray-800">Berita Terbaru</h2>
        <p class="text-gray-600 mb-12">Informasi dan perkembangan terkini dari desa kami</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($latestNews as $news)
                <article class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                    <div class="h-40 bg-gradient-to-r from-primary to-secondary flex items-center justify-center">
                        <span class="text-white font-semibold text-center px-4">{{ Str::limit($news->title, 30) }}</span>
                    </div>
                    <div class="p-6">
                        <div class="text-sm text-secondary font-semibold mb-2">
                            {{ $news->published_at?->format('d M Y') ?? 'Tidak dipublikasikan' }}
                        </div>
                        <h3 class="text-xl font-bold font-rubik text-gray-800 mb-3">{{ $news->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit(strip_tags($news->content), 100) }}</p>
                        <a href="{{ route('news.index') }}" class="text-primary hover:text-secondary font-semibold transition">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada berita desa</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-10">
            <a href="{{ route('news.index') }}" class="inline-block bg-primary text-white font-bold px-8 py-3 rounded-lg hover:bg-secondary transition">
                Lihat Semua Berita
            </a>
        </div>
    </div>
</section>

<!-- Highlight Agenda Desa -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold font-rubik mb-4 text-gray-800">Agenda Desa Mendatang</h2>
        <p class="text-gray-600 mb-12">Jadwal kegiatan penting di desa kami</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($latestAgendas as $agenda)
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-6 border-l-4 border-primary hover:shadow-lg transition">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-xl font-bold font-rubik text-gray-800">{{ $agenda->title }}</h3>
                        </div>
                        <div class="bg-primary text-white rounded-full p-3 flex-shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 7V3m8 4V3m4 6h-1v10c0 1-1 2-2 2H7c-1 0-2-1-2-2V9H4m16 0h-3.5M4 9h3.5M9 17h6"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($agenda->description, 80) }}</p>
                    
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center space-x-2 text-primary font-semibold">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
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
                            <div class="flex items-center space-x-2 text-secondary font-semibold">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"></path>
                                </svg>
                                <span>{{ $agenda->time }} WIB</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada agenda desa</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-10">
            <a href="{{ route('agenda.index') }}" class="inline-block bg-primary text-white font-bold px-8 py-3 rounded-lg hover:bg-secondary transition">
                Lihat Semua Agenda
            </a>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Desa -->
<section class="py-20 bg-gradient-to-r from-primary/5 via-secondary/5 to-accent/5">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold font-rubik mb-12 text-gray-800 text-center">Sambutan Kepala Desa</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Foto -->
            <div class="flex justify-center">
                <div class="w-80 h-96 bg-gradient-to-br from-primary to-secondary rounded-2xl shadow-2xl flex items-center justify-center">
                    <div class="text-white text-center">
                        <svg class="w-24 h-24 mx-auto mb-4 opacity-50" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path>
                        </svg>
                        <p class="text-lg font-semibold">Foto Kepala Desa</p>
                    </div>
                </div>
            </div>
            
            <!-- Teks Sambutan -->
            <div>
                <h3 class="text-3xl font-bold font-rubik text-gray-800 mb-4">Budi Santoso</h3>
                <p class="text-primary font-semibold mb-6 text-lg">Kepala Desa</p>
                <p class="text-gray-700 leading-relaxed mb-6">
                    "Assalamu'alaikum Warahmatullahi Wabarakatuh. Dengan penuh rasa syukur, kami menyambut Anda di platform digital resmi Desa kami. Melalui sistem informasi desa ini, kami berkomitmen untuk memberikan pelayanan yang transparan, akuntabel, dan responsif kepada seluruh masyarakat desa."
                </p>
                <p class="text-gray-700 leading-relaxed">
                    "Kami percaya bahwa pembangunan desa adalah tanggung jawab bersama antara pemerintah dan masyarakat. Mari bersama-sama membangun desa yang lebih maju, sejahtera, dan berkelanjutan untuk generasi mendatang."
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Highlight Sejarah Desa -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold font-rubik mb-4 text-gray-800">Sejarah Desa</h2>
        <p class="text-gray-600 mb-12">Warisan budaya dan perjalanan desa kami</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="h-80 bg-gradient-to-br from-secondary to-accent rounded-lg flex items-center justify-center shadow-lg">
                <svg class="w-32 h-32 text-white opacity-30" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"></path>
                </svg>
            </div>
            
            <div>
                <p class="text-gray-700 leading-relaxed mb-6">
                    Desa kami memiliki sejarah panjang yang kaya dengan warisan budaya lokal. Didirikan pada abad ke-18, desa kami berkembang dari komunitas petani kecil menjadi sebuah pemukiman yang makmur dengan ribuan penduduk.
                </p>
                <p class="text-gray-700 leading-relaxed mb-8">
                    Melalui semangat gotong-royong dan persatuan, masyarakat desa terus membangun infrastruktur, mengembangkan ekonomi lokal, dan melestarikan budaya tradisional yang menjadi identitas kami.
                </p>
                
                <a href="{{ route('history') }}" class="inline-block bg-primary text-white font-bold px-8 py-3 rounded-lg hover:bg-secondary transition">
                    Pelajari Sejarah Selengkapnya
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Map Wilayah Desa -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold font-rubik mb-4 text-gray-800">Peta Wilayah Desa</h2>
        <p class="text-gray-600 mb-12">Lokasi geografis desa kami</p>
        
        <div class="rounded-lg overflow-hidden shadow-lg">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.2187343375256!2d110.39656332345028!3d-7.797068392045974!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a57fb57fb57fb%3A0x57fb57fb57fb57fb!2sDesa!5e0!3m2!1sid!2sid!4v1234567890" 
                    width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        
        <div class="mt-8 text-center">
            <a href="{{ route('regions') }}" class="inline-block bg-secondary text-white font-bold px-8 py-3 rounded-lg hover:bg-primary transition">
                Jelajahi Wilayah Desa
            </a>
        </div>
    </div>
</section>

<!-- Highlight Potensi Desa -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold font-rubik mb-4 text-gray-800">Potensi Desa</h2>
        <p class="text-gray-600 mb-12">Kekuatan dan keunggulan desa kami</p>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-gradient-to-br from-primary to-secondary rounded-lg p-8 text-white text-center shadow-lg hover:shadow-xl transition">
                <div class="text-4xl font-bold mb-2">{{ $stats['total_umkm'] }}</div>
                <p class="font-semibold">UMKM Aktif</p>
            </div>
            <div class="bg-gradient-to-br from-secondary to-accent rounded-lg p-8 text-white text-center shadow-lg hover:shadow-xl transition">
                <div class="text-4xl font-bold mb-2">{{ $stats['total_tourism'] }}</div>
                <p class="font-semibold">Destinasi Wisata</p>
            </div>
            <div class="bg-gradient-to-br from-accent to-primary rounded-lg p-8 text-white text-center shadow-lg hover:shadow-xl transition">
                <div class="text-4xl font-bold mb-2">{{ $stats['total_products'] }}</div>
                <p class="font-semibold">Produk Unggulan</p>
            </div>
            <div class="bg-gradient-to-br from-green-400 to-blue-500 rounded-lg p-8 text-white text-center shadow-lg hover:shadow-xl transition">
                <div class="text-4xl font-bold mb-2">{{ $stats['total_population'] }}</div>
                <p class="font-semibold">Total Penduduk</p>
            </div>
        </div>
    </div>
</section>

<!-- Highlight Wisata Desa -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold font-rubik mb-4 text-gray-800">Wisata Desa</h2>
        <p class="text-gray-600 mb-12">Tempat-tempat menarik untuk dikunjungi</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($tourismHighlights as $tourism)
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                    <div class="h-48 bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                        <svg class="w-16 h-16 text-white opacity-30" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold font-rubik text-gray-800 mb-3">{{ $tourism->name }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($tourism->description, 80) }}</p>
                        @if($tourism->location)
                            <div class="flex items-center space-x-2 text-primary text-sm">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path>
                                </svg>
                                <span>{{ $tourism->location }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada wisata desa</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-10">
            <a href="{{ route('tourism') }}" class="inline-block bg-primary text-white font-bold px-8 py-3 rounded-lg hover:bg-secondary transition">
                Lihat Semua Wisata
            </a>
        </div>
    </div>
</section>

<!-- Produk Unggulan UMKM -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold font-rubik mb-4 text-gray-800">Produk Unggulan UMKM</h2>
        <p class="text-gray-600 mb-12">Produk berkualitas dari usaha lokal desa kami</p>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @forelse($featuredUMKM as $umkm)
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden border-t-4" style="border-color: var(--primary);">
                    <div class="h-40 bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                        <svg class="w-12 h-12 text-primary opacity-30" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold font-rubik text-gray-800 mb-2">{{ $umkm->name }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($umkm->description, 60) }}</p>
                        <p class="text-primary font-semibold text-sm">{{ $umkm->owner }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada UMKM</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-10">
            <a href="{{ route('umkm') }}" class="inline-block bg-primary text-white font-bold px-8 py-3 rounded-lg hover:bg-secondary transition">
                Lihat Semua UMKM
            </a>
        </div>
    </div>
</section>

<!-- Highlight Galeri Desa -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold font-rubik mb-4 text-gray-800">Galeri Desa</h2>
        <p class="text-gray-600 mb-12">Momen berharga dari berbagai kegiatan desa</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse($galleryImages as $image)
                <div class="rounded-lg overflow-hidden shadow-md hover:shadow-lg transition group cursor-pointer h-48">
                    <div class="w-full h-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center group-hover:scale-105 transition duration-300">
                        <svg class="w-12 h-12 text-white opacity-30" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"></path>
                        </svg>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada galeri</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-10">
            <a href="{{ route('gallery-resource.index') }}" class="inline-block bg-primary text-white font-bold px-8 py-3 rounded-lg hover:bg-secondary transition">
                Lihat Semua Galeri
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-item');
    
    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('opacity-100'));
        if (slides[index]) {
            slides[index].classList.add('opacity-100');
        }
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }
    
    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    }
    
    // Auto-rotate carousel every 5 seconds
    if (slides.length > 0) {
        showSlide(0);
        setInterval(nextSlide, 5000);
    }
</script>
@endpush
