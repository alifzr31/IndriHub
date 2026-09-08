<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superadmin = User::updateOrCreate(
            [
                'username' => 'superadmin',
            ],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@mail.com',
                'password' => bcrypt('superadmin'),
            ]
        );

        $adminMarketplace = User::updateOrCreate(
            [
                'username' => 'putri',
            ],
            [
                'name' => 'Putri',
                'email' => 'putri@mail.com',
                'password' => bcrypt('password'),
            ]
        );

        $adminSosmed = User::updateOrCreate(
            [
                'username' => 'judith',
            ],
            [
                'name' => 'Judith',
                'email' => 'judith@mail.com',
                'password' => bcrypt('password'),
            ]
        );

        $superadmin->assignRole('superadmin');
        $adminMarketplace->assignRole('admin marketplace');
        $adminSosmed->assignRole('admin sosial media');
    }
}
