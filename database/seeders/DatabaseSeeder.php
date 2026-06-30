<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name'     => 'Admin Showroom',
            'email'    => 'admin@showroom.com',
            'password' => bcrypt('password123'),
            'role'     => 'admin',
        ]);

        User::factory()->create([
            'name'     => 'Pemilik Showroom',
            'email'    => 'superadmin@showroom.com',
            'password' => bcrypt('superadmin123'),
            'role'     => 'super_admin',
        ]);

        $this->call([
            MotorcycleSeeder::class,
        ]);
    }
}
