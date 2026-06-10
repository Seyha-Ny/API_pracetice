<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('customers')->insert([
            ['name' => 'Alice Johnson', 'email' => 'alice@example.com', 'phone' => '555-0100', 'gender' => 'female'],
            ['name' => 'Bob Smith', 'email' => 'bob@example.com', 'phone' => '555-0123', 'gender' => 'male'],
            ['name' => 'Carol Lee', 'email' => 'carol@example.com', 'phone' => '555-0145', 'gender' => 'female'],
        ]);
    }
}
