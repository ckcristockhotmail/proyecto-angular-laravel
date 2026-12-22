<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persona_categoria', function (Blueprint $table) {
            $table->id();

            $table->foreignId('persona_id')
                ->constrained('personas')
                ->cascadeOnDelete();

            $table->foreignId('categoria_persona_id')
                ->constrained('categorias_personas')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['persona_id', 'categoria_persona_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persona_categoria');
    }
};