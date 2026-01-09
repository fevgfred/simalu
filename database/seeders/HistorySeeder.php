<?php

namespace Database\Seeders;

use App\Models\History;
use Illuminate\Database\Seeder;

class HistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        History::create([
            'title' => 'Asal Usul dan Berdirinya Desa',
            'content' => '<p>Desa kami memiliki sejarah yang panjang dan kaya budaya. Menurut catatan sejarah, desa ini didirikan pada abad ke-18 oleh para petani yang mencari lahan subur di daerah ini. Dengan cuaca yang ideal dan tanah yang subur, desa berkembang menjadi pusat pertanian yang makmur.</p><p>Masyarakat desa yang awalnya hanya beberapa keluarga, kini telah berkembang menjadi ribuan penduduk yang hidup berdampingan dengan harmonis dan saling gotong-royong.</p>',
            'image' => null,
        ]);

        History::create([
            'title' => 'Perkembangan Desa di Masa Kemerdekaan',
            'content' => '<p>Setelah Indonesia merdeka, desa kami turut memberikan kontribusi terhadap pembangunan bangsa. Pertanian dan kerajinan lokal menjadi tulang punggung ekonomi desa pada masa itu.</p><p>Dengan semangat gotong-royong, masyarakat desa terus melakukan pembangunan infrastruktur untuk meningkatkan kesejahteraan bersama.</p>',
            'image' => null,
        ]);
    }
}
