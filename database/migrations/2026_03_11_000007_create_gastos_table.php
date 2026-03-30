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
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lote_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('cosecha_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('tipo_gasto_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('monto', 10, 2);
            $table->string('descripcion')->nullable();
            $table->enum('pagado_por', ['padre', 'socio']);
            $table->string('observaciones')->nullable();
            $table->date('fecha');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gastos');
    }
};
