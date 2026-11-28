<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('capacitacion', function (Blueprint $table) {
            $table->string('tipo_fechas', 20)->default('corridos');
            $table->json('fechas_individuales')->nullable();
            $table->dateTime('fecha_inicio_postulacion')->nullable()->change();
            $table->dateTime('fecha_fin_postulacion')->nullable()->change();
        });
        // Evita cerrar a las 00:00 los períodos históricos de postulación que eran solo fechas.
        if (DB::getDriverName() === 'mysql') {
            DB::table('capacitacion')->whereNotNull('fecha_fin_postulacion')
                ->whereRaw('TIME(fecha_fin_postulacion) = ?', ['00:00:00'])
                ->update(['fecha_fin_postulacion' => DB::raw("DATE_ADD(fecha_fin_postulacion, INTERVAL 86399 SECOND)")]);
        }
    }
    public function down(): void
    {
        Schema::table('capacitacion', function (Blueprint $table) {
            $table->date('fecha_inicio_postulacion')->nullable()->change();
            $table->date('fecha_fin_postulacion')->nullable()->change();
            $table->dropColumn(['tipo_fechas', 'fechas_individuales']);
        });
    }
};
