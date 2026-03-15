<?php

namespace Database\Seeders;

use App\Models\User;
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
        User::upsert([
            [
                'name' => 'Manager',
                'email' => 'manager@vhs.com',
                'password' => bcrypt('password'),
                'role' => 'manager'
            ],
            [
                'name' => 'Staff',
                'email' => 'staff@vhs.com',
                'password' => bcrypt('password'),
                'role' => 'staff'
            ]
        ], uniqueBy: ['email'], update: []);
        
        $this->call([
            MovieSeeder::class,
            CustomerSeeder::class,
            RentalSeeder::class,
        ]);
    }
}
