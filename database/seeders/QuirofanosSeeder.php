<?php

namespace Database\Seeders;

use App\Models\Quirofano;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuirofanosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    { 
        
        Quirofano::create([
            'nombre' => 'Quirófano Principal'
        ]);
       
    }
}
