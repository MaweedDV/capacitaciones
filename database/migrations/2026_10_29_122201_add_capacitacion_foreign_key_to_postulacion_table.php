
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('postulacion', function (Blueprint $table) {
            $table->foreign('id_capacitacion')
                ->references('id')
                ->on('capacitacion')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('postulacion', function (Blueprint $table) {
            $table->dropForeign(['id_capacitacion']);
        });
    }
};
