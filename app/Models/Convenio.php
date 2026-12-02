<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\SoftDeletes;

class Convenio extends Model
{
    use SoftDeletes;

    
    protected $dates = ['deleted_at'];
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [ 'id_tipo_convenio', 'denominacion' , 'denominacion_amigable' , 'cuit','mail','estado',
     'telefono' , 'direccion' , 'observacion', 'fecha_presentacion_desde' , 
     'fecha_presentacion_hasta' , 'periodo_informe'  ];
      
    protected $table = 'convenios';

    public function TipoConvenio()
    {
        return $this->belongsTo(TipoConvenio::class, 'id_tipo_convenio');
    }

    public function getDenominacionAmigableYPeriodoInformeAttribute()
    {
        return $this->denominacion_amigable . ' (Informe ' . $this->periodo_informe . ')';
    }

        public function getDenominacionYDenominacionAmigableAttribute()
    {
        return $this->denominacion . ' - ' . $this->denominacion_amigable;
    }
}
