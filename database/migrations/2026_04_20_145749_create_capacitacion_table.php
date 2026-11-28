<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('capacitacion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_capacitacion', 100);
            $table->string('lugar_realizacion', 100);
            $table->date('fecha_inicio');
            $table->date('fecha_termino');
            $table->integer('cantidad_dias');
            $table->integer('cantidad_horas');
            $table->integer('horario');
            //crear tabla de empresas con empresas seed y relacionar con capacitacion
            $table->integer('id_empresa');
            //fin comentario
            $table->integer('id_ciudad');
            $table->string('cantidad_cupos')->nullable();
            $table->integer('costo_inscripcion');
            $table->string('decreto_pdf', 500)->nullable();
            $table->string('detalle_cupos_pdf', 500)->nullable();
            $table->string('programa_pdf', 500)->nullable();
            $table->integer('modalidad');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capacitacion');
    }
};
