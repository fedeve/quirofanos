<?php

namespace Database\Seeders;

use App\Models\TipoConvenio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TiposConvenioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tipos = [
            'ART',
            'GERENCIADORA',
            'HOSPITALES',
            'MUTUAL',
            'NO ASIGNADO',
            'OBRA SOCIAL',
            'OS PUBLICA',
            'PREPAGA',
        ];

        foreach ($tipos as $denominacion) {
            TipoConvenio::firstOrCreate(['denominacion' => $denominacion]);
        }
    }
}
