<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flor extends Model
{
    protected $table = 'flores';

    protected $fillable = [
        'nome',
        'familia',
        'clima',
        'solo',
        'ciclo',
        'valor_de_compra',
        'disponivel',
    ];

    protected $casts = [
        'valor_de_compra' => 'decimal:2',
        'disponivel' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function pedidos()
    {
        return $this->belongsToMany(Pedido::class, 'pedido_itens')
            ->withPivot('quantidade', 'preco')
            ->withTimestamps();
    }
}
