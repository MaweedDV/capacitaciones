<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('postulacion', function (Blueprint $table) {
            $table->string('estado_asistencia', 20)->default('sin_registrar');
            $table->string('resultado_capacitacion', 20)->default('pendiente');
            $table->text('observacion_resultado')->nullable();
            $table->string('certificado_pdf')->nullable();
            $table->timestamp('fecha_registro_resultado')->nullable();
            $table->foreignId('resultado_registrado_por')->nullable()->constrained('users')->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('postulacion', function (Blueprint $table) {
            $table->dropConstrainedForeignId('resultado_registrado_por');
            $table->dropColumn(['estado_asistencia', 'resultado_capacitacion', 'observacion_resultado', 'certificado_pdf', 'fecha_registro_resultado']);
        });
    }
};
