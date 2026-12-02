<?php

namespace App\Console\Commands;

use App\Models\Cirugia;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ActualizarCirugias extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'actualizar_cirugias:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $ayer = Carbon::yesterday();
           
        $cirugias = Cirugia::where('id_estado_cirugias', 1)
        ->where('fecha','<=', $ayer->format('Y-m-d'))->get();

        foreach($cirugias as $cirugia)
        {
            $cirugia->id_estado_cirugias = 3;
            $cirugia->save();
        }
        
        return  'hola';
    }
}
