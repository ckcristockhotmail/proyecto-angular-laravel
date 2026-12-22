<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_economicos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('persona_id')
                ->constrained('personas')
                ->cascadeOnDelete();

            $table->string('tipo'); // me_debe | le_debo
            $table->string('concepto');
            $table->decimal('monto', 12, 2);
            $table->decimal('saldo', 12, 2);

            $table->string('estado')->default('pendiente');

            $table->date('fecha');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_economicos');
    }
};