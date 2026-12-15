<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin OPPA EATS',
                'email' => 'admin@oppaeats.id',
                'password' => Hash::make('admin123'),
            ]
        );

        $this->call([
            MenuSeeder::class,
            CareerSeeder::class,
        ]);
    }
}
