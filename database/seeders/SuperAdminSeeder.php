<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Seed super admin account for showroom owner.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@showroom.com'],
            [
                'name'     => 'Pemilik Showroom',
                'password' => Hash::make('superadmin123'),
                'role'     => 'super_admin',
            ]
        );

        // Demo customer account
        User::updateOrCreate(
            ['email' => 'customer@demo.com'],
            [
                'name'     => 'Pelanggan Demo',
                'password' => Hash::make('password123'),
                'role'     => 'customer',
                'phone'    => '08123456789',
            ]
        );

        $this->command->info('✅ Akun demo berhasil dibuat/diperbarui:');
        $this->command->info('');
        $this->command->info('   👑 Super Admin  : superadmin@showroom.com / superadmin123');
        $this->command->info('   🛡️  Admin        : admin@showroom.com / password123');
        $this->command->info('   🙋 Pelanggan    : customer@demo.com / password123');
        $this->command->info('');
        $this->command->info('   🌐 URL Login    : /login');
    }
}
