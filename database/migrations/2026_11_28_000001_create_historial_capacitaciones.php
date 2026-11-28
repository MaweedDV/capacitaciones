<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('historial_cursos', function (Blueprint $table) {
            $table->id();
            $table->char('clave_importacion', 64)->unique();
            $table->string('nombre', 500);
            $table->string('tipo', 100)->nullable();
            $table->string('ciudad', 150)->nullable();
            $table->string('institucion', 250)->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_termino')->nullable();
            $table->string('fecha_inicio_original', 120)->nullable();
            $table->string('fecha_termino_original', 120)->nullable();
            $table->unsignedInteger('horas_pedagogicas')->nullable();
            $table->decimal('valor_por_persona', 14, 2)->nullable();
            $table->decimal('valor_total', 14, 2)->nullable();
            $table->string('programa_pdf')->nullable();
            $table->string('detalle_cupos_pdf')->nullable();
            $table->string('decreto_pdf')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('historial_participaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('historial_curso_id')->constrained('historial_cursos')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('rut', 20);
            $table->string('rut_normalizado', 20);
            $table->string('nombre_funcionario', 250);
            $table->string('sexo', 30)->nullable();
            $table->string('tipo_contrato', 100)->nullable();
            $table->string('escalafon', 100)->nullable();
            $table->string('direccion', 150)->nullable();
            $table->string('asistio_original', 60)->nullable();
            $table->string('certificado_original', 60)->nullable();
            $table->string('mes_original', 40)->nullable();
            $table->string('numero_funcionarios_original', 50)->nullable();
            $table->unsignedInteger('fila_origen')->nullable();
            $table->timestamps();
            $table->unique(['historial_curso_id', 'rut_normalizado'], 'historial_curso_rut_unico');
            $table->index('rut_normalizado');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('historial_participaciones');
        Schema::dropIfExists('historial_cursos');
    }
};
