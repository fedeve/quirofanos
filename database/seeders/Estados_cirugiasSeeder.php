<?php

namespace Database\Seeders;

use App\Models\EstadoCirugia;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Estados_cirugiasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    
        EstadoCirugia::create([
            'denominacion' => 'Programado',
            'icono' => 'calendar-plus-fill',
            'color' => 'green',
            'color_class'=> 'success',
            'color_clarito'=> '#ADD8E6'
        ] );

        EstadoCirugia::create([
            'denominacion' => 'Cancelado',
            'icono' => 'calendar-x-fill',
            'color' => 'red',
            'color_class'=> 'danger',
            'color_clarito'=> '#FFCCCB'
        ] );
        

        EstadoCirugia::create([
            'denominacion' => 'Realizado',
            'icono' => 'calendar-check-fill',
            'color' => 'gray',
            'color_class'=> 'secondary',
            'color_clarito'=> '#cfcccc'
 
        ] );
    }
}
