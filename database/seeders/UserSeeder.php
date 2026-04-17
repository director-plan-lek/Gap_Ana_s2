<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $college = College::first();

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password123'),
                'role' => 'system_admin',
            ]
        )->forceFill([
            'email_verified_at' => now(),
        ])->save();

        User::updateOrCreate(
            ['email' => 'gradvoc@example.com'],
            [
                'name' => 'ผู้อำนวยการอาชีวศึกษาบัณฑิต (เปิดใช้งาน)',
                'password' => Hash::make('password123'),
                'role' => 'graduate_voc_director',
                'college_id' => $college?->id,
            ]
        )->forceFill([
            'email_verified_at' => now(),
        ])->save();

        User::updateOrCreate(
            ['email' => 'gradvoc.inactive@example.com'],
            [
                'name' => 'ผู้อำนวยการอาชีวศึกษาบัณฑิต (ปิดใช้งานตัวอย่าง)',
                'password' => Hash::make('password123'),
                'role' => 'graduate_voc_director',
                'college_id' => $college?->id,
            ]
        )->forceFill([
            'email_verified_at' => null,
        ])->save();
    }
}
