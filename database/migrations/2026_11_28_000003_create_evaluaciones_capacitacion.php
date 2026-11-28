<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evaluaciones_capacitacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('postulacion_id')->unique()->constrained('postulacion')->cascadeOnDelete();
            $table->unsignedTinyInteger('contenido');
            $table->unsignedTinyInteger('relator');
            $table->unsignedTinyInteger('organizacion');
            $table->unsignedTinyInteger('utilidad');
            $table->text('comentarios')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('evaluaciones_capacitacion'); }
};
