<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoConvenio extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['denominacion'];

    protected $table = 'tipos_convenio';

    public function Convenios()
    {
        return $this->hasMany(Convenio::class, 'id_tipo_convenio');
    }
}
