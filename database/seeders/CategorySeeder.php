<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Phones', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laptops', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Audio', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Watches', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'TV', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
