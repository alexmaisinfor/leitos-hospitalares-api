<?php

namespace Database\Seeders;

use App\Models\Bed;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Patient::factory()->count(20)->create();

        collect(['UTI', 'ENF', 'OBS'])->each(function (string $sector): void {
            for ($i = 1; $i <= 10; $i++) {
                Bed::query()->firstOrCreate([
                    'identifier' => sprintf('%s-%02d', $sector, $i),
                ]);
            }
        });
    }
}
