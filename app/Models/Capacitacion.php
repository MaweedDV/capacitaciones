<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capacitacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_capacitacion',
        'lugar_realizacion',
        'fecha_inicio',
        'fecha_termino',
        'cantidad_dias',
        'cantidad_horas',
        'horario',
        'id_empresa',
        'cantidad_cupos',
        'costo_inscripcion',
        'decreto_pdf',
        'detalle_cupos_pdf',
        'id_ciudad',
        'programa_pdf',
        'modalidad',
        'observaciones',
        'fecha_inicio_postulacion',
        'fecha_fin_postulacion',
        'estado_ejecucion',
        'observacion_seguimiento',
        'fecha_actualizacion_estado',
        'estado_actualizado_por',
        'asistencia_qr_token', 'tipo_fechas', 'fechas_individuales'
    ];

    protected $table = 'capacitacion';

    protected $casts = ['fecha_actualizacion_estado' => 'datetime', 'fecha_inicio_postulacion' => 'datetime', 'fecha_fin_postulacion' => 'datetime', 'fechas_individuales' => 'array'];

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'id_capacitacion', 'id');
    }
}
