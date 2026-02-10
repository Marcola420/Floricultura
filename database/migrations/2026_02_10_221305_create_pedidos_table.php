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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();

            // Cliente
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Identificação do pedido
            $table->string('codigo')->unique();

            // Status do pedido
            $table->string('status')->default('pendente');

            // Valores
            $table->decimal('subtotal', 10, 2);
            $table->decimal('taxa_entrega', 10, 2)->nullable();
            $table->decimal('total', 10, 2);

            // Entrega
            $table->string('tipo_entrega'); // retirada ou entrega
            $table->date('data_entrega')->nullable();
            $table->string('horario_entrega')->nullable();
            $table->text('endereco_entrega')->nullable();
            $table->text('observacoes_entrega')->nullable();

            // Pagamento
            $table->string('forma_pagamento');
            $table->string('status_pagamento')->default('pendente');
            $table->timestamp('pago_em')->nullable();

            // Mensagem do cartão
            $table->string('remetente')->nullable();
            $table->text('mensagem')->nullable();

            // Observações gerais
            $table->text('observacoes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
