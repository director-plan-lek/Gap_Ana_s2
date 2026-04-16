<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CollegeSeeder::class,
            CriteriaRequirementSeeder::class,
            ApprovalStepSeeder::class,
            UserSeeder::class,
        ]);
    }
}
