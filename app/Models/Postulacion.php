<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_capacitacion',
        'id_funcionario',
        'confirmacion_postulacion',
        'lugarde_trabajo',
        'jefe_directo',
        'correo',
        'justificacion_postulacion',
        'observacion_resolucion',
        'resuelto_por',
        'fecha_resolucion',
        'estado_asistencia', 'resultado_capacitacion', 'observacion_resultado',
        'certificado_pdf', 'fecha_registro_resultado', 'resultado_registrado_por', 'fecha_asistencia_qr'
    ];

    protected $table = 'postulacion';

    protected $casts = ['fecha_resolucion' => 'datetime', 'fecha_registro_resultado' => 'datetime', 'fecha_asistencia_qr' => 'datetime'];

    public function evaluacion()
    {
        return $this->hasOne(EvaluacionCapacitacion::class, 'postulacion_id');
    }

    public function responsableResultado()
    {
        return $this->belongsTo(User::class, 'resultado_registrado_por');
    }

    public function responsableResolucion()
    {
        return $this->belongsTo(User::class, 'resuelto_por', 'id');
    }

    public function capacitacion()
    {
        return $this->belongsTo(Capacitacion::class, 'id_capacitacion', 'id');
    }

    public function funcionario()
    {
        return $this->belongsTo(User::class, 'id_funcionario', 'id');
    }
}
