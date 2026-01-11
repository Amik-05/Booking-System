<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminRegisterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'amik.pirov@yandex.ru'],
            [
                'name' => 'Амик',
                'email' => 'amik.pirov@yandex.ru',
                'password' => '12345678',
                'role' => 'admin',
            ]
        );
    }
}
