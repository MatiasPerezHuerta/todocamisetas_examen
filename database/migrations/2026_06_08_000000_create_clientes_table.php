<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre_comercial');
            $table->string('rut_comercial', 20)->unique();
            $table->string('direccion');
            $table->string('categoria')->default('Regular');
            $table->string('contacto_nombre');
            $table->string('contacto_email');
            $table->string('contacto_telefono', 20)->nullable();
            $table->decimal('porcentaje_oferta', 5, 2)->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
