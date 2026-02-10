<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Flor;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    // Listar todos os pedidos
    public function index()
    {
        $pedidos = Pedido::with(['cliente', 'flores'])->get();
        return response()->json($pedidos);
    }

    // Mostrar um pedido específico
    public function show($id)
    {
        $pedido = Pedido::with(['cliente', 'flores'])->findOrFail($id);
        return response()->json($pedido);
    }

    // Criar um pedido
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'codigo' => 'required|unique:pedidos,codigo',
            'status' => 'required|string',
            'subtotal' => 'required|numeric',
            'taxa_entrega' => 'nullable|numeric',
            'total' => 'required|numeric',
            'tipo_entrega' => 'required|string',
            'data_entrega' => 'nullable|date',
            'horario_entrega' => 'nullable|string',
            'endereco_entrega' => 'nullable|string',
            'observacoes_entrega' => 'nullable|string',
            'forma_pagamento' => 'required|string',
            'status_pagamento' => 'required|string',
            'pago_em' => 'nullable|date',
            'remetente' => 'nullable|string',
            'mensagem' => 'nullable|string',
            'observacoes' => 'nullable|string',
            'flores' => 'required|array', // array de flores com quantidade e preço
            'flores.*.id' => 'required|exists:flores,id',
            'flores.*.quantidade' => 'required|integer|min:1',
            'flores.*.preco' => 'required|numeric|min:0',
        ]);

        // Criar pedido
        $pedido = Pedido::create($validated);

        // Vincular flores ao pedido
        foreach ($validated['flores'] as $flor) {
            $pedido->flores()->attach($flor['id'], [
                'quantidade' => $flor['quantidade'],
                'preco' => $flor['preco'],
            ]);
        }

        return response()->json($pedido->load('flores', 'cliente'), 201);
    }

    // Atualizar pedido
    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);

        $validated = $request->validate([
            'status' => 'sometimes|required|string',
            'subtotal' => 'sometimes|required|numeric',
            'taxa_entrega' => 'sometimes|nullable|numeric',
            'total' => 'sometimes|required|numeric',
            'tipo_entrega' => 'sometimes|required|string',
            'data_entrega' => 'sometimes|nullable|date',
            'horario_entrega' => 'sometimes|nullable|string',
            'endereco_entrega' => 'sometimes|nullable|string',
            'observacoes_entrega' => 'sometimes|nullable|string',
            'forma_pagamento' => 'sometimes|required|string',
            'status_pagamento' => 'sometimes|required|string',
            'pago_em' => 'sometimes|nullable|date',
            'remetente' => 'sometimes|nullable|string',
            'mensagem' => 'sometimes|nullable|string',
            'observacoes' => 'sometimes|nullable|string',
        ]);

        $pedido->update($validated);
        return response()->json($pedido->load('flores', 'cliente'));
    }

    // Deletar pedido
    public function destroy($id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->flores()->detach();
        $pedido->delete();
        return response()->json(['message' => 'Pedido deletado com sucesso']);
    }
}
