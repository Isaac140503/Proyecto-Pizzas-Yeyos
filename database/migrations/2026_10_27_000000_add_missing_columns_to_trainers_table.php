<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega las columnas que falten en trainers (por si la tabla
     * ya existia con la version anterior de la migracion).
     */
    public function up(): void
    {
        Schema::table('trainers', function (Blueprint $table) {
            if (! Schema::hasColumn('trainers', 'name')) {
                $table->string('name')->nullable();
            }
            if (! Schema::hasColumn('trainers', 'apellido')) {
                $table->string('apellido')->nullable();
            }
            if (! Schema::hasColumn('trainers', 'avatar')) {
                $table->string('avatar')->nullable();
            }
        });
    }

    public function down(): void
    {
        // No se elimina nada: las columnas pertenecen a las migraciones anteriores.
    }
};
