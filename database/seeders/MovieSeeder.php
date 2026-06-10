<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('movies')->insert([
            ['title' => 'The Matrix', 'date' => '1999-03-31', 'description' => 'A hacker discovers reality is a simulation.'],
            ['title' => 'Inception', 'date' => '2010-07-16', 'description' => 'A thief enters people\'s dreams to steal secrets.'],
            ['title' => 'Interstellar', 'date' => '2014-11-07', 'description' => 'Explorers travel through a wormhole in search of a new home for humanity.'],
        ]);
    }
}
