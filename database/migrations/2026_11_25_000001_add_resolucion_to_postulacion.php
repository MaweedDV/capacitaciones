<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('postulacion', function (Blueprint $table) {
            $table->text('observacion_resolucion')->nullable();
            $table->unsignedBigInteger('resuelto_por')->nullable();
            $table->timestamp('fecha_resolucion')->nullable();
            $table->foreign('resuelto_por')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('postulacion', function (Blueprint $table) {
            $table->dropForeign(['resuelto_por']);
            $table->dropColumn(['observacion_resolucion', 'resuelto_por', 'fecha_resolucion']);
        });
    }
};
