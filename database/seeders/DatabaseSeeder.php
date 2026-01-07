<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        DB::table('users')->insert([
            [
                'type' => 'ADMIN',
                'name' => 'John',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('User123'),
            ], 
            [
                'type' => 'USER',
                'name' => 'Jane',
                'email' => 'user@gmail.com',
                'password' => bcrypt('User123'),
            ],
            
        ]);
    }
}
