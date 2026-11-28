<?php
namespace App\Http\Controllers\BackendFuncionario;

use App\Http\Controllers\Controller;
use App\Models\Postulacion;
use Illuminate\Http\Request;

class EvaluacionesController extends Controller
{
    private function autorizada(Postulacion $postulacion): void
    {
        abort_unless($postulacion->id_funcionario === auth()->id(), 403);
        abort_unless($postulacion->confirmacion_postulacion == 1 && $postulacion->resultado_capacitacion === 'aprobado' && $postulacion->capacitacion->estado_ejecucion === 'finalizada', 403);
    }

    public function formulario(Postulacion $postulacion)
    {
        $this->autorizada($postulacion);
        $postulacion->load('evaluacion');
        return view('backendFuncionario.section.capacitacion.evaluar', compact('postulacion'));
    }
    public function guardar(Request $request, Postulacion $postulacion)
    {
        $this->autorizada($postulacion);
        $datos = $request->validate([
            'contenido'=>['required','integer','between:1,5'], 'relator'=>['required','integer','between:1,5'],
            'organizacion'=>['required','integer','between:1,5'], 'utilidad'=>['required','integer','between:1,5'],
            'comentarios'=>['nullable','string','max:2000'],
        ]);
        $postulacion->evaluacion()->firstOrCreate(['postulacion_id' => $postulacion->id], $datos);
        return redirect()->route('cursos.finalizados')->with('success', 'Evaluación registrada. Si tiene un certificado disponible, ya puede descargarlo.');
    }
}
