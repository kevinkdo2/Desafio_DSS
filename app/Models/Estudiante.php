<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['nombre', 'apellido', 'numero_carnet'];

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function materias()
    {
        return $this->belongsToMany(Materia::class);
    }
}
