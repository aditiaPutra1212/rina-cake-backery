<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->truncate();
        DB::table('products')->insert([
            [
                'name' => 'Roti Sobek',
                'description' => 'Roti lembut yang bisa disobek, isi coklat lumer.',
                'price' => 10000,
                'image' => 'roti-sobek.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Red Velvet',
                'description' => 'Kue merah mewah dengan lapisan krim keju.',
                'price' => 45000,
                'image' => 'red-velvet.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Black Forest',
                'description' => 'Kue coklat klasik dengan ceri dan krim.',
                'price' => 100000,
                'image' => 'black-forest.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
