<?php

namespace Database\Seeders;

use App\Models\College;
use Illuminate\Database\Seeder;

class CollegeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range(1, 7) as $index) {
            College::firstOrCreate(
                ['code' => 'COL-0'.$index],
                ['name' => 'College '.$index]
            );
        }
    }
}
