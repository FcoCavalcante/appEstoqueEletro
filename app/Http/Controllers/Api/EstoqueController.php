<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Estoque;

class EstoqueController extends Controller
{
    /**
     * Lista todos os itens do estoque.
     */
    public function index()
    {
        // Recupera todos os registros, ordenando pelo mais novo (id desc)
        $itens = Estoque::orderBy('id', 'desc')->get();

        // Retorna JSON com sucesso e os dados
        return response()->json([
            'success' => true,
            'data' => $itens
        ], 200);
    }

    /**
     * Mostra um item pelo ID.
     */
    public function show($id)
    {
        // Procura o item pelo id
        $item = Estoque::find($id);

        // Se não existir, retorna 404
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item não encontrado.'
            ], 404);
        }

        // Retorna o item encontrado
        return response()->json([
            'success' => true,
            'data' => $item
        ], 200);
    }

    /**
     * Cria um novo item no estoque.
     * Valida entrada e retorna 201 se criado.
     */
    public function store(Request $request)
    {
        // Validação das entradas
        $validated = $request->validate([
            'nomeprod' => 'required|string|max:255',
            'marcaprod' => 'nullable|string|max:255',
            'descprod' => 'nullable|string',
            'qtdprod' => 'required|integer|min:0',
            // Formato de data/hora: "YYYY-MM-DD HH:MM:SS" (ex: 2025-10-03 20:00:00)
            'dtentradaprod' => 'nullable|date_format:Y-m-d H:i:s',
            'dtsaidaprod' => 'nullable|date_format:Y-m-d H:i:s',
        ]);

        // Cria o registro no BD
        $item = Estoque::create($validated);

        // Retorna 201 Created com o novo registro
        return response()->json([
            'success' => true,
            'data' => $item
        ], 201);
    }

    /**
     * Atualiza um item existente.
     */
    public function update(Request $request, $id)
    {
        // Procura o item
        $item = Estoque::find($id);
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item não encontrado.'
            ], 404);
        }

        // Validação (mesmas regras que para criação, mas qtdprod pode ser opcional)
        $validated = $request->validate([
            'nomeprod' => 'sometimes|required|string|max:255',
            'marcaprod' => 'nullable|string|max:255',
            'descprod' => 'nullable|string',
            'qtdprod' => 'sometimes|required|integer|min:0',
            'dtentradaprod' => 'nullable|date_format:Y-m-d H:i:s',
            'dtsaidaprod' => 'nullable|date_format:Y-m-d H:i:s',
        ]);

        // Atualiza os campos permitidos
        $item->update($validated);

        // Retorna o item atualizado
        return response()->json([
            'success' => true,
            'data' => $item
        ], 200);
    }

    /**
     * Remove um item do estoque.
     */
    public function destroy($id)
    {
        $item = Estoque::find($id);
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item não encontrado.'
            ], 404);
        }

        // Deleta o item
        $item->delete();

        // Resposta de sucesso sem conteúdo específico
        return response()->json([
            'success' => true,
            'message' => 'Item removido com sucesso.'
        ], 200);
    }
}
