<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call all seeders
        $this->call([
            NewsSeeder::class,
            AgendaSeeder::class,
            HistorySeeder::class,
            GallerySeeder::class,
            TourismSeeder::class,
            UMKMSeeder::class,
            StatisticSeeder::class,
            GovernmentStructureSeeder::class,
        ]);
    }
}
