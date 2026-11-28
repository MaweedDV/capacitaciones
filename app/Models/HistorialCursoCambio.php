<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialCursoCambio extends Model
{
    protected $table = 'historial_curso_cambios';
    protected $guarded = ['id'];
    protected $casts = ['cambios' => 'array'];

    public function usuario() { return $this->belongsTo(User::class, 'user_id'); }
    public function curso() { return $this->belongsTo(HistorialCurso::class, 'historial_curso_id'); }
}
