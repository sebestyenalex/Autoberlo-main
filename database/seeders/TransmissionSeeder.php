<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transmission;

class TransmissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = ['Manuális','Automata','Félautómata'];
        foreach ($items as $item) {
            Transmission::create(['transmission' =>$item]);
        }
    }
}
