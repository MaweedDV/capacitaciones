<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\CalidadJuridica;
use App\Models\Escalafon;
use Illuminate\Database\Seeder;

class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Planta', 'Contrata', 'Código del Trabajo', 'Honorarios'] as $descripcion) {
            CalidadJuridica::firstOrCreate(['descripcion' => $descripcion]);
        }

        foreach (['Directivo', 'Profesional', 'Técnico', 'Administrativo', 'Auxiliar'] as $descripcion) {
            Escalafon::firstOrCreate(['descripcion' => $descripcion]);
        }

        // Catálogo inicial editable. No representa el organigrama oficial completo.
        foreach (['Sección de Capacitaciones', 'Administración Municipal', 'Otra unidad municipal'] as $descripcion) {
            Area::firstOrCreate(['descripcion' => $descripcion]);
        }
    }
}
