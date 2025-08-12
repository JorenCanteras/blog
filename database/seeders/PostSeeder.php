<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert([
            'title' => 'My First Post',     // Sample title
            'content' => 'Hello Laravel + MySQL!', // Sample content
            'created_at' => now(),          // Current time
            'updated_at' => now(),          // Current time
        ]);
    }

}
