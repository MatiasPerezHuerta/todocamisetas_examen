<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camiseta_talla', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('camiseta_id')->constrained('camisetas')->cascadeOnDelete();
            $table->foreignUuid('talla_id')->constrained('tallas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['camiseta_id', 'talla_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camiseta_talla');
    }
};
