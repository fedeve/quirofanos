<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicamento extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['denominacion', 'codigo', 'notas', 'stock'];

    protected $casts = [
        'stock' => 'integer',
    ];

    public function Cirugias()
    {
        return $this->belongsToMany(Cirugia::class, 'cirugia_medicamentos', 'id_medicamento', 'id_cirugia')
            ->withPivot(['id_paciente', 'cantidad', 'notas'])
            ->withTimestamps();
    }
}
