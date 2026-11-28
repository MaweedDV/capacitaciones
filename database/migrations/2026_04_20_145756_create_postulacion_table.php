<?php

use App\Models\Capacitacion;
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
        Schema::create('postulacion', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_capacitacion');
            $table->unsignedBigInteger('id_funcionario');
            $table->integer('confirmacion_postulacion');
            $table->string('lugarde_trabajo', 100);
            $table->string('jefe_directo', 100);
            $table->string('correo', 100);
            $table->text('justificacion_postulacion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postulacion');
    }
};
