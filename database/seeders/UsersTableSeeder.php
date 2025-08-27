<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'aryarizki442@gmail.com'],
            [
                'name' => 'Arya Rizqi',
                'password' => Hash::make('memang88'),
            ]
        );
    }
}
