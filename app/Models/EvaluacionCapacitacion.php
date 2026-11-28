<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluacionCapacitacion extends Model
{
    protected $table = 'evaluaciones_capacitacion';
    protected $fillable = ['postulacion_id','contenido','relator','organizacion','utilidad','comentarios'];
    public function postulacion() { return $this->belongsTo(Postulacion::class); }
}
