<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Insumo extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['denominacion', 'stock', 'notas', 'descripcion'];

    protected $casts = [
        'stock' => 'integer',
    ];

    public function Cirugias()
    {
        return $this->belongsToMany(Cirugia::class, 'cirugia_insumos', 'id_insumo', 'id_cirugia')
            ->withPivot(['id_paciente', 'cantidad', 'notas'])
            ->withTimestamps();
    }
}
