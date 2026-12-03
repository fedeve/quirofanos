<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Cirugia extends Model
{
    use SoftDeletes;

    
    protected $dates = ['deleted_at'];
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_paciente', 'id_profesional', 'fecha' , 'hora_inicio', 'hora_fin' , 
    'id_estado_cirugias' ,'id_tipos_cirugia', 'id_institucion', 'observacion' , 'minuto_inicio', 'minuto_fin'
    , 'preanestesico','autorizacion','id_profesional_afin','id_convenio'
//calendar info
    ,'start','end', 'title','backgroundColor','borderColor','textColor', 'resourceIds'];

     
    protected $table = 'cirugias';

    public function Paciente()
    {
        return $this->belongsTo('App\Models\Paciente', 'id_paciente');
    }
  
    public function Profesional()
    {
        return $this->belongsTo('App\Models\Profesional', 'id_profesional');
    }
     public function ProfesionalAfin()
    {
        return $this->belongsTo('App\Models\ProfesionalAfin', 'id_profesional_afin');
    }

    public function Institucion()
    {
        return $this->belongsTo('App\Models\Institucion', 'id_institucion');
    }

    public function EstadoCirugia()
    {
        return $this->belongsTo('App\Models\EstadoCirugia', 'id_estado_cirugias');
    }

    public function TipoCirugia()
    {
        return $this->belongsTo('App\Models\TipoCirugia', 'id_tipos_cirugia');
    }

    public function Practica()
    {
        return $this->belongsTo(Practica::class, 'id_practica');
    }

     public function Convenio()
    {
        return $this->belongsTo('App\Models\Convenio', 'id_convenio');
    }

     public function Medicamentos()
     {
         return $this->belongsToMany(Medicamento::class, 'cirugia_medicamentos', 'id_cirugia', 'id_medicamento')
             ->withPivot(['id_paciente', 'cantidad', 'notas'])
             ->withTimestamps();
     }

    public function Insumos()
    {
        return $this->belongsToMany(Insumo::class, 'cirugia_insumos', 'id_cirugia', 'id_insumo')
            ->withPivot(['id_paciente', 'cantidad', 'notas'])
            ->withTimestamps();
    }

    public function setFechaAttribute($value)
    {
        if(trim($value) !== '')
        {
            $p = new Carbon($value);
            $p = $p->format('Y-m-d');
        }
        else
        {
            $p = null;
        }
        $this->attributes['fecha']=$p;
    }

   public function getFechaAttribute($value)
    {
        $value = $value !== null ? new Carbon($value) : null;
        $value = $value !== null ? $value->format('d-m-Y') : null;
      
        return $value;
    }

    //para la seccion de busqueda
    public static function search(Request $request)
    {
        $query = Cirugia::query();        

        if (isset($request->fec_desde)) {
            $fecha_d= new Carbon($request->fec_desde); 
            $query = $query->where('fecha', '>=', $fecha_d->format('Y-m-d'));
        }

        if (isset($request->fec_hasta)) {
            $fecha_h= new Carbon($request->fec_hasta);
            $query = $query->where('fecha', '<=', $fecha_h->format('Y-m-d'));
        }
        
        if (isset($request->id_estado_cirugias)){
            $query= $query->where('id_estado_cirugias', '=' , $request->id_estado_cirugias); 
        }
        if(isset(Auth::user()->Profesional))
        {        
            $query= $query->where('id_profesional', '=' , Auth::user()->id_profesional); 
        }
        else
        {
            if (isset($request->id_profesional)){
                $query= $query->where('id_profesional', '=' , $request->id_profesional); 
            }
    
        }
      
        if (isset($request->id_institucion)){
            $query= $query->where('id_institucion', '=' , $request->id_institucion); 
        }


       return  $query = $query->orderby('id', 'desc') ;

    }

    //cronograma
    public static function search_dia(Request $request)
    {
        $query = Cirugia::query();      

         
        
        if (isset($request->id_estado_cirugias)){
            $query= $query->where('id_estado_cirugias', '=' , $request->id_estado_cirugias); 
        }
        if(isset(Auth::user()->Profesional))
        {        
            $query= $query->where('id_profesional', '=' , Auth::user()->id_profesional); 
        }
        else
        {
            if (isset($request->id_profesional)){
                $query= $query->where('id_profesional', '=' , $request->id_profesional); 
            }
    
        }
      

        if (isset($request->id_institucion)){
            $query= $query->where('id_institucion', '=' , $request->id_institucion); 
        }


       return  $query = $query->orderby('id', 'desc') ;

    }
 // se utiliza para elegir cuándo se puede editar
 
    public function hasEvaluacion()
    {
        if( EvaluacionAnestesica::where('id_cirugia', $this->id)->count() == 0 )
            return true;
        else
            return false;
    }
 public function getEvaluacion()
    {
        return( EvaluacionAnestesica::where('id_cirugia', $this->id)->first()->id);
    }
 

}
