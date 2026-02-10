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
        Schema::create('flores', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('familia');
            $table->string('clima');
            $table->string('solo');
            $table->string('ciclo');
            $table->decimal('valor_de_compra', 8, 2);
            $table->boolean('disponivel')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flores');
    }
};
