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
        Schema::create('liquidaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lote_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('cosecha_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('total_ventas', 10, 2);
            $table->decimal('total_kilos', 10, 2);
            $table->decimal('utilidad', 10, 2);
            $table->decimal('ganancia_padre', 10, 2);
            $table->decimal('ganancia_socio', 10, 2);
            $table->date('fecha_calculo');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('liquidaciones');
    }
};
