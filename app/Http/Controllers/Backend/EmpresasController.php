<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmpresasController extends Controller
{
    public function index()
    {
        return view('backend.sections.empresacapacitadora.index', [
            'empresas' => Empresa::orderBy('nombre_empresa')->paginate(15),
        ]);
    }

    private function reglas(?Empresa $empresa = null): array
    {
        $id = $empresa?->id;
        return [
            'rut' => ['required', 'string', 'max:20', Rule::unique('empresa', 'rut')->ignore($id)],
            'nombre_empresa' => ['required', 'string', 'max:100'],
            'razon_social' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('empresa', 'email')->ignore($id)],
            'telefono' => ['required', 'string', 'max:20'],
            'nombre_encargado' => ['required', 'string', 'max:200'],
            'nombre_banco' => ['required', 'string', 'max:100'],
            'numero_cuenta' => ['required', 'string', 'max:100'],
            'tipo_cuenta' => ['required', 'string', 'max:100'],
        ];
    }

    public function store(Request $request)
    {
        Empresa::create($request->validate($this->reglas()) + ['estado' => 1]);
        return to_route('empresas-capacitadoras.index')->with('success', 'Empresa registrada correctamente.');
    }

    public function edit(Empresa $empresa)
    {
        return view('backend.sections.empresacapacitadora.edit', compact('empresa'));
    }

    public function update(Request $request, Empresa $empresa)
    {
        $empresa->update($request->validate($this->reglas($empresa)));
        return to_route('empresas-capacitadoras.index')->with('success', 'Empresa actualizada correctamente.');
    }

    public function cambiarEstado(Empresa $empresa)
    {
        $empresa->update(['estado' => (int) $empresa->estado === 1 ? 0 : 1]);
        return back()->with('success', 'Estado de la empresa actualizado.');
    }
}
