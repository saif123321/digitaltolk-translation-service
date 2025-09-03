<?php 
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Translation;

class TranslationSeeder extends Seeder
{
    public function run(): void
    {
        // Generate ~120k rows in batches for memory safety
        $total = 120_000;
        $batch = 5_000;
        for ($i = 0; $i < $total; $i += $batch) {
            Translation::factory()->count($batch)->create();
        }
    }
}
