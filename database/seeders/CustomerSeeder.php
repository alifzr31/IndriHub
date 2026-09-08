<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'Budi Santoso',
            'phone_number' => '081234567890',
            'address' => 'Jl. Wastukencana No. 123, Babakan Ciamis, Sumur Bandung, Kota Bandung, Jawa Barat 40117',
            'description' => null,
        ]);
    }
}
