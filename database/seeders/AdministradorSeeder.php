<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\CalidadJuridica;
use App\Models\Escalafon;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_ADMIN_PASSWORD');
        if (!is_string($password) || strlen($password) < 12) {
            throw new RuntimeException('Configura SEED_ADMIN_PASSWORD con al menos 12 caracteres en .env antes de ejecutar --seed.');
        }

        $email = env('SEED_ADMIN_EMAIL', 'capacitaciones.admin@example.test');
        $rut = env('SEED_ADMIN_RUT', '11111111-1'); // RUT ficticio; reemplazar por el real cuando corresponda.

        User::updateOrCreate(
            ['email' => $email],
            [
                'rut' => $rut,
                'id_calidad_juridica' => CalidadJuridica::where('descripcion', 'Planta')->value('id'),
                'id_area' => Area::where('descripcion', 'Sección de Capacitaciones')->value('id'),
                'nombre' => 'Administrador',
                'apellido_paterno' => 'Capacitaciones',
                'apellido_materno' => 'Municipal',
                'grado' => 1,
                'id_escalafon' => Escalafon::where('descripcion', 'Administrativo')->value('id'),
                'role' => 'admin',
                'password' => Hash::make($password),
                'estado' => 1,
            ]
        );
    }
}
