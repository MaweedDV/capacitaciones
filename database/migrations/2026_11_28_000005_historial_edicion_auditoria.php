<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('historial_cursos', function (Blueprint $table) {
            $table->json('jornadas')->nullable()->after('fecha_termino');
            $table->string('estado_revision', 25)->default('pendiente')->after('observaciones');
        });
        Schema::create('historial_curso_cambios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('historial_curso_id')->constrained('historial_cursos')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('accion', 60);
            $table->json('cambios')->nullable();
            $table->text('motivo')->nullable();
            $table->timestamps();
            $table->index(['historial_curso_id', 'created_at']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('historial_curso_cambios');
        Schema::table('historial_cursos', function (Blueprint $table) {
            $table->dropColumn(['jornadas', 'estado_revision']);
        });
    }
};
