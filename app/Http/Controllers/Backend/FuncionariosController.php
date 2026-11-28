<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\{User, Area, CalidadJuridica, Escalafon};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class FuncionariosController extends Controller
{
    public function index()
    {
        return view('backend.sections.funcionarios.index', [
            'funcionarios' => User::where('role', 'funcionario')->orderBy('apellido_paterno')->orderBy('nombre')->paginate(15),
            'areas' => Area::orderBy('descripcion')->get(),
            'escalafones' => Escalafon::orderBy('descripcion')->get(),
            'calidades' => CalidadJuridica::orderBy('descripcion')->get(),
        ]);
    }

    private function reglas(?User $funcionario = null): array
    {
        $id = $funcionario?->id;
        return [
            'rut' => ['required', 'string', 'max:20', Rule::unique('users', 'rut')->ignore($id)],
            'nombre' => ['required', 'string', 'max:255'],
            'apellido_paterno' => ['required', 'string', 'max:255'],
            'apellido_materno' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'id_area' => ['required', 'integer', 'exists:area,id'],
            'id_calidad_juridica' => ['required', 'integer', 'exists:calidad_juridica,id'],
            'id_escalafon' => ['required', 'integer', 'exists:escalafon,id'],
            'grado' => ['required', 'integer', 'between:1,30'],
            'password' => [$funcionario ? 'nullable' : 'required', 'confirmed', Password::min(12)],
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->reglas());
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'funcionario';
        $data['estado'] = 1;
        User::create($data);
        return to_route('funcionarios.index')->with('success', 'Funcionario creado correctamente.');
    }

    public function edit(User $funcionario)
    {
        abort_unless($funcionario->role === 'funcionario', 404);
        return view('backend.sections.funcionarios.edit', [
            'funcionario' => $funcionario,
            'areas' => Area::orderBy('descripcion')->get(),
            'escalafones' => Escalafon::orderBy('descripcion')->get(),
            'calidades' => CalidadJuridica::orderBy('descripcion')->get(),
        ]);
    }

    public function update(Request $request, User $funcionario)
    {
        abort_unless($funcionario->role === 'funcionario', 404);
        $data = $request->validate($this->reglas($funcionario));
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $funcionario->update($data); // El rol no se acepta desde el formulario.
        return to_route('funcionarios.index')->with('success', 'Funcionario actualizado correctamente.');
    }

    public function cambiarEstado(User $funcionario)
    {
        abort_unless($funcionario->role === 'funcionario', 404);
        $funcionario->update(['estado' => (int) $funcionario->estado === 1 ? 0 : 1]);
        return back()->with('success', 'Estado del funcionario actualizado.');
    }
}
