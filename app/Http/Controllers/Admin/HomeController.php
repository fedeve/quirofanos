<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cirugia;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function dashboard()
    {
        $fecha_mes = new Carbon();
        $fecha_mes -> addDays(-30);

        if(isset(Auth::user()->Profesional))
        {
            //si es profesional 
            $cantidad_programados = Cirugia::where('id_estado_cirugias', 1)
            -> where('fecha','>=', $fecha_mes->format('Y-m-d'))
            -> where('id_profesional', Auth::user()->id_profesional)
            ->count();
    
            $cantidad_cancelados = Cirugia::where('id_estado_cirugias', 2)
            -> where('fecha','>=', $fecha_mes->format('Y-m-d'))
            -> where('id_profesional', Auth::user()->id_profesional)
            ->count();
    
            $cantidad_realizados = Cirugia::where('id_estado_cirugias', 3)
            -> where('fecha','>=', $fecha_mes->format('Y-m-d'))
            -> where('id_profesional', Auth::user()->id_profesional)
            ->count();
        }
        else
        {

            $cantidad_programados = Cirugia::where('id_estado_cirugias', 1)
            -> where('fecha','>=', $fecha_mes->format('Y-m-d'))
            ->count();
    
            $cantidad_cancelados = Cirugia::where('id_estado_cirugias', 2)
            -> where('fecha','>=', $fecha_mes->format('Y-m-d'))
            ->count();
    
            $cantidad_realizados = Cirugia::where('id_estado_cirugias', 3)
            -> where('fecha','>=', $fecha_mes->format('Y-m-d'))
            ->count();
        }
       

        return view('admin.dashboard', compact('cantidad_programados','fecha_mes' , 'cantidad_cancelados', 'cantidad_realizados'));
    }
}