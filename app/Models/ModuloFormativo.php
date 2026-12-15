<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ModuloFormativo extends Model
{
    protected $fillable = ['ciclo_formativo_id', 'nombre', 'codigo', 'horas_totales', 'curso_escolar', 'centro', 'docente_id', 'descripcion'];
    //nombre de la tabla
    protected $table = 'modulos_formativos';
    //casts
    protected $casts = [
        'horas_totales' => 'integer',
    ];

    public function estudiantes():BelongsToMany
    {
        return $this->belongsToMany(User::class, 'matriculas', 'modulo_formativo_id', 'estudiante_id')
            ->withTimestamps();
    }
}
