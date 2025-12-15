<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // 
        $this->call([
            BestikSeedLengkap::class,
            DawetSeedLengkap::class,
            NasiLiwetSeedLengkap::class,
            SateSeedLengkap::class,
            SelatSeedLengkap::class,
            SerabiSeedLengkap::class,
            SotoSeedLengkap::class,
            TengklengSeedLengkap::class,
            TimloSeedLengkap::class,
        ]);
    }
}
