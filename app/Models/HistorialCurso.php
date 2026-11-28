<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialCurso extends Model
{
    protected $table = 'historial_cursos';
    protected $guarded = ['id'];
    protected $casts = ['fecha_inicio' => 'date', 'fecha_termino' => 'date', 'jornadas' => 'array'];

    public function cambios()
    {
        return $this->hasMany(HistorialCursoCambio::class, 'historial_curso_id');
    }

    public function participantes()
    {
        return $this->hasMany(HistorialParticipacion::class, 'historial_curso_id');
    }
}
