<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('categories')->insert([
            ['name' => 'Electronics', 'description' => 'Phones, computers, and accessories', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Books', 'description' => 'Fiction, non-fiction, and textbooks', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Clothing', 'description' => "Men's and women's apparel", 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Home & Garden', 'description' => 'Furniture, decor, and gardening', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sports', 'description' => 'Sporting goods and outdoor gear', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
