<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('capacitacion', function (Blueprint $table) {
            $table->string('estado_ejecucion', 20)->default('programada');
            $table->text('observacion_seguimiento')->nullable();
            $table->timestamp('fecha_actualizacion_estado')->nullable();
            $table->foreignId('estado_actualizado_por')->nullable()->constrained('users')->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('capacitacion', function (Blueprint $table) {
            $table->dropConstrainedForeignId('estado_actualizado_por');
            $table->dropColumn(['estado_ejecucion','observacion_seguimiento','fecha_actualizacion_estado']);
        });
    }
};
