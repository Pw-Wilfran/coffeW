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
        Schema::create('producciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lote_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('cosecha_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->date('fecha');
            $table->decimal('kilos', 8, 2);
            $table->string('observaciones')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producciones');
    }
};
