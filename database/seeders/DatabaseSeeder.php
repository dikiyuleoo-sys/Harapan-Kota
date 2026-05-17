<?php

namespace Database\Seeders;

use App\Models\Aspiration;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 30 laporan warga secara otomatis [cite: 246]
        Aspiration::factory()->count(30)->create();
    }
}