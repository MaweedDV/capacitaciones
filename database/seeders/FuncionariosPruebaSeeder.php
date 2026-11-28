<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\CalidadJuridica;
use App\Models\Escalafon;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class FuncionariosPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_FUNCIONARIOS_PASSWORD');
        if (!is_string($password) || strlen($password) < 12) {
            throw new RuntimeException('Para usuarios de prueba configura SEED_FUNCIONARIOS_PASSWORD (mínimo 12 caracteres) en .env.');
        }

        $funcionarios = [
            ['rut' => '22222222-2', 'nombre' => 'Funcionario', 'apellido_paterno' => 'Prueba', 'apellido_materno' => 'Uno', 'email' => 'funcionario1@example.test'],
            ['rut' => '33333333-3', 'nombre' => 'Funcionaria', 'apellido_paterno' => 'Prueba', 'apellido_materno' => 'Dos', 'email' => 'funcionario2@example.test'],
            ['rut' => '44444444-4', 'nombre' => 'Funcionario', 'apellido_paterno' => 'Prueba', 'apellido_materno' => 'Tres', 'email' => 'funcionario3@example.test'],
        ];

        foreach ($funcionarios as $funcionario) {
            User::updateOrCreate(
                ['email' => $funcionario['email']],
                array_merge($funcionario, [
                    'id_calidad_juridica' => CalidadJuridica::where('descripcion', 'Contrata')->value('id'),
                    'id_area' => Area::where('descripcion', 'Otra unidad municipal')->value('id'),
                    'grado' => 12,
                    'id_escalafon' => Escalafon::where('descripcion', 'Administrativo')->value('id'),
                    'role' => 'funcionario',
                    'password' => Hash::make($password),
                    'estado' => 1,
                ])
            );
        }
    }
}
