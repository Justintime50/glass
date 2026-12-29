<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Order here is important!
        $this->call([
            UsersTableSeeder::class,
            CategoryTableSeeder::class,
            PostsTableSeeder::class,
        ]);
    }
}
