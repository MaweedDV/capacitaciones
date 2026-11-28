<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('capacitacion', function (Blueprint $table) {
            $table->uuid('asistencia_qr_token')->nullable()->unique();
        });
        Schema::table('postulacion', function (Blueprint $table) {
            $table->timestamp('fecha_asistencia_qr')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('postulacion', fn (Blueprint $table) => $table->dropColumn('fecha_asistencia_qr'));
        Schema::table('capacitacion', fn (Blueprint $table) => $table->dropColumn('asistencia_qr_token'));
    }
};
