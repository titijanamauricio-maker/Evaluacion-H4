<?php

namespace Database\Seeders;

use App\Models\Product;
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
        $this->call(AdminUserSeeder::class);

        Product::firstOrCreate(
            ['code' => 'PARA-001'],
            ['name' => 'Paracetamol 500mg', 'price' => 1.50, 'stock' => 4, 'laboratory' => 'LabFarm']
        );

        Product::firstOrCreate(
            ['code' => 'IBU-002'],
            ['name' => 'Ibuprofeno 400mg', 'price' => 2.25, 'stock' => 10, 'laboratory' => 'Boliviana']
        );
    }
}
