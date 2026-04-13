<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Fuel;

class FuelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items =['Benzin', 'Dízel','Elektormos','Hibrid','Plug-in hibrid','LPG'];
        foreach($items as $item) {
            fuel::create(['fuel'=>$item ]);
        }
    }
}
