<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kos'],
            [
                'name' => 'Pemilik Kos ',
                'phone' => '081234567890',
                'role' => 'admin',
                'password' => bcrypt('admin123'),
                'email_verified_at' => now(),
            ]
        );

        $tenants = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@kos.test',
                'phone' => '081298765432',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@kos.test',
                'phone' => '081345678901',
            ],
            [
                'name' => 'Andi Pratama',
                'email' => 'andi@kos.test',
                'phone' => '085612349876',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@kos.test',
                'phone' => '082198761234',
            ],
            [
                'name' => 'Rizky Ramadhan',
                'email' => 'rizky@kos.test',
                'phone' => '087812345678',
            ],
        ];

        foreach ($tenants as $tenant) {
            User::updateOrCreate(
                ['email' => $tenant['email']],
                [
                    'name' => $tenant['name'],
                    'phone' => $tenant['phone'],
                    'role' => 'penghuni',
                    'password' => bcrypt('penghuni123'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
