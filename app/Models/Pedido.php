<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_id',
        'codigo',
        'status',
        'subtotal',
        'taxa_entrega',
        'total',
        'tipo_entrega',
        'data_entrega',
        'horario_entrega',
        'endereco_entrega',
        'observacoes_entrega',
        'forma_pagamento',
        'status_pagamento',
        'pago_em',
        'remetente',
        'mensagem',
        'observacoes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'taxa_entrega' => 'decimal:2',
        'total' => 'decimal:2',
        'data_entrega' => 'date',
        'pago_em' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    // Pedido pertence a um cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // Pedido tem várias flores
    public function flores()
    {
        return $this->belongsToMany(Flor::class, 'pedido_itens')
            ->withPivot('quantidade', 'preco')
            ->withTimestamps();
    }
}
