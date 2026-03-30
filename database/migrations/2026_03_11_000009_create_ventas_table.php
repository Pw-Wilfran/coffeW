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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lote_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('cosecha_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('comprador_id')
                ->nullable()
                ->constrained('compradores')
                ->cascadeOnDelete();

            $table->decimal('kilos_totales', 10, 2);
            $table->decimal('precio_kilo', 10, 2);
            $table->string('observaciones')->nullable();
            $table->decimal('total', 10, 2);
            $table->date('fecha');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
