<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialParticipacion extends Model
{
    protected $table = 'historial_participaciones';
    protected $guarded = ['id'];

    public function curso()
    {
        return $this->belongsTo(HistorialCurso::class, 'historial_curso_id');
    }
    public function funcionario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
