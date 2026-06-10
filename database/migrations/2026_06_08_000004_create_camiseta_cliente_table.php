<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camiseta_cliente', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('camiseta_id')->constrained('camisetas')->cascadeOnDelete();
            $table->foreignUuid('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['camiseta_id', 'cliente_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camiseta_cliente');
    }
};
