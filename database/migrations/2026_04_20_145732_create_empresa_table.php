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
        Schema::create('empresa', function (Blueprint $table) {
            $table->id();
            $table->string('rut', 20)->unique();
            $table->string('nombre_empresa', 100);
            $table->string('razon_social', 100)->nullable();
            $table->string('email', 100)->unique();
            $table->string('telefono', 20);
            $table->string('nombre_encargado', 200);
            $table->string('nombre_banco', 100);
            $table->string('numero_cuenta', 100);
            $table->string('tipo_cuenta', 100);
            $table->integer('estado')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresa');
    }
};
