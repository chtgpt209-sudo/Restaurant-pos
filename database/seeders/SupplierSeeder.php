<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'PT Sumber Pangan', 'phone' => '021-1234567', 'address' => 'Jl. Merdeka No. 123, Jakarta'],
            ['name' => 'CV Segar Selalu', 'phone' => '021-7654321', 'address' => 'Jl. Sudirman No. 456, Jakarta'],
            ['name' => 'UD Jaya Abadi', 'phone' => '021-8889999', 'address' => 'Jl. Thamrin No. 789, Jakarta'],
            ['name' => 'PT Bahan Baku Utama', 'phone' => '021-1112222', 'address' => 'Jl. Gatot Subroto No. 321, Jakarta'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}