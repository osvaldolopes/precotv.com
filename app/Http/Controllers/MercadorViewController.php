<?php

namespace App\Http\Controllers;

use App\Models\Mercador_view;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MercadorViewController extends Controller
{
    public function tables(Request $request)
    {
        // Captura o valor do select (GET ou POST)
        $departamentoId = $request->input('departamento');

        // Se o usuário escolheu um departamento, filtra
        $mercador_views = Mercador_view::when($departamentoId, function ($query) use ($departamentoId) {
            return $query->where('departament_id', $departamentoId);
        })->get();

        // Retorna para a view
        return view('admin.tables', [
            'mercador_views' => $mercador_views
        ]);
    }

    // Abre o formulário preenchido com os dados do produto
    public function edit(Mercador_view $produto)
    {
        $departamentos = DB::table('departaments')
            ->orderBy('dep_description')
            ->pluck('dep_description', 'departament_id');

        return view('admin.update', compact('produto', 'departamentos'));
    }

    // Salva as alterações
    public function update(Request $request, Mercador_view $produto)
    {
        // Converte "1.234,56" para "1234.56" antes de validar
        $request->merge([
            'valor' => $this->paraDecimal($request->input('valor')),
            'PrecoOferta' => $this->paraDecimal($request->input('PrecoOferta')),
        ]);

        $dados = $request->validate([
            'prod_description' => 'required|string|max:255',
            'departament_id'   => 'required|exists:departaments,departament_id',
            'valor'            => 'required|numeric|min:0',
            'PrecoOferta'      => 'nullable|numeric|min:0',
        ]);
        
        DB::transaction(function () use ($produto, $dados) {
            DB::table('products')
                ->where('id', $produto->id)
                ->update([
                    'prod_description' => $dados['prod_description'],
                    'departament_id'   => $dados['departament_id'],
                    'updated_at'       => now(),
                ]);

            DB::table('mercador_parcials')
                ->where('codigoint', $produto->prod_cod)
                ->update([
                    'valor'       => $dados['valor'],
                    'PrecoOferta' => $dados['PrecoOferta'] ?? null,
                    'updated_at'  => now(),
                ]);
        });

        return redirect()
            ->route('tables', ['departamento' => $dados['departament_id']])
            ->with('success', 'Produto atualizado com sucesso!');
    }

    private function paraDecimal($valor)
    {
        if ($valor !== null && str_contains($valor, ',')) {
            return str_replace(['.', ','], ['', '.'], $valor);
        }

        return $valor;
    }
}
