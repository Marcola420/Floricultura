<?php

namespace App\Http\Controllers;

use App\Models\Flor;
use Illuminate\Http\Request;

class FlorController extends Controller
{
    // Listar todas as flores
    public function index()
    {
        $flores = Flor::all();
        return response()->json($flores);
    }

    // Mostrar uma flor específica
    public function show($id)
    {
        $flor = Flor::findOrFail($id);
        return response()->json($flor);
    }

    // Criar uma nova flor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'familia' => 'nullable|string|max:255',
            'clima' => 'nullable|string|max:255',
            'solo' => 'nullable|string|max:255',
            'ciclo' => 'nullable|string|max:255',
            'valor_de_compra' => 'required|numeric',
            'disponivel' => 'boolean',
        ]);

        $flor = Flor::create($validated);
        return response()->json($flor, 201);
    }

    // Atualizar uma flor existente
    public function update(Request $request, $id)
    {
        $flor = Flor::findOrFail($id);

        $validated = $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'familia' => 'sometimes|nullable|string|max:255',
            'clima' => 'sometimes|nullable|string|max:255',
            'solo' => 'sometimes|nullable|string|max:255',
            'ciclo' => 'sometimes|nullable|string|max:255',
            'valor_de_compra' => 'sometimes|required|numeric',
            'disponivel' => 'sometimes|boolean',
        ]);

        $flor->update($validated);
        return response()->json($flor);
    }

    // Deletar uma flor
    public function destroy($id)
    {
        $flor = Flor::findOrFail($id);
        $flor->delete();
        return response()->json(['message' => 'Flor deletada com sucesso']);
    }
}
