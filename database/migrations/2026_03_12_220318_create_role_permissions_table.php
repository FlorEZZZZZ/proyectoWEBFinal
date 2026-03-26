<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id(); // ID de la tabla role_permissions
            $table->integer('role_id'); // Coincide con tbl_rolesadministrativos.NIS
            $table->string('view'); // Nombre de la vista o ruta
            $table->timestamps();

            // Foreign key manual
            $table->foreign('role_id')
                  ->references('NIS')
                  ->on('tbl_rolesadministrativos')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};