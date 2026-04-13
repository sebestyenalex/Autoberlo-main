<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    
    public function run(): void
{
    User::firstOrCreate(
        ['email' => 'alexsebestyen19@gmail.com'], // Ezt keresi
        [
            'name' => 'Admin',
            'password' => Hash::make('jelszo123'),
            'is_admin' => 1,
        ] // Ha nem találja, ezekkel hozza létre
    );

    }
}
