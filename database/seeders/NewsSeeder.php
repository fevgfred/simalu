<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        News::create([
            'title' => 'Peluncuran Program Pemberdayaan UMKM Desa',
            'slug' => 'peluncuran-program-pemberdayaan-umkm-desa',
            'content' => 'Pemerintah Desa telah meluncurkan program pemberdayaan UMKM untuk meningkatkan ekonomi lokal. Program ini meliputi pelatihan, pendampingan, dan akses ke pasar yang lebih luas.',
            'image' => null,
            'published_at' => now(),
        ]);

        News::create([
            'title' => 'Kegiatan Bersih-Bersih Lingkungan Desa',
            'slug' => 'kegiatan-bersih-bersih-lingkungan-desa',
            'content' => 'Masyarakat desa secara bersama-sama melakukan kegiatan bersih-bersih lingkungan sebagai wujud kepedulian terhadap kebersihan dan kesehatan lingkungan desa.',
            'image' => null,
            'published_at' => now()->subDays(5),
        ]);

        News::create([
            'title' => 'Pembangunan Infrastruktur Jalan Desa Selesai',
            'slug' => 'pembangunan-infrastruktur-jalan-desa-selesai',
            'content' => 'Pembangunan jalan utama desa telah selesai dilaksanakan. Jalan ini diharapkan dapat meningkatkan aksesibilitas dan mobilitas masyarakat desa.',
            'image' => null,
            'published_at' => now()->subDays(10),
        ]);

        News::create([
            'title' => 'Workshop Pelatihan Digital Marketing untuk UMKM',
            'slug' => 'workshop-pelatihan-digital-marketing',
            'content' => 'Sebagai bagian dari transformasi digital, desa mengadakan workshop pelatihan digital marketing untuk para pelaku UMKM.',
            'image' => null,
            'published_at' => now()->subDays(15),
        ]);
    }
}
