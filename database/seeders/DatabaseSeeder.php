<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ProductSeeder::class);
        User::create([
            'first_name' => 'Mehedi',
            'last_name' => 'Shihab',
            'email' => 'admin@shihab.com',
            'gender' => 'Male',
            'dob' => '2000-01-01',
            'password' => Hash::make('password'),
            'phone' => '01234567890',
            'type' => 'admin',
            'shihab_identifier' => 'sshihabb007'
        ]);
    }
}
