<?php

namespace Database\Seeders;

use App\Models\College;
use Illuminate\Database\Seeder;

class CollegeSeeder extends Seeder
{
    public function run(): void
    {
        $colleges = [
            'COL-01' => 'วิทยาลัยเทคนิคระนอง',
            'COL-02' => 'วิทยาลัยเทคนิคพังงา',
            'COL-03' => 'วิทยาลัยเทคนิคภูเก็ต',
            'COL-04' => 'วิทยาลัยอาชีวศึกษาภูเก็ต',
            'COL-05' => 'วิทยาลัยเทคนิคกระบี่',
            'COL-06' => 'วิทยาลัยเทคนิคตรัง',
            'COL-07' => 'วิทยาลัยการอาชีพตรัง',
        ];

        foreach ($colleges as $code => $name) {
            College::firstOrCreate(
                ['code' => $code],
                ['name' => $name]
            );
        }
    }
}
