<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Requests\StoreCategoriaRequest;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::orderBy('nome')->paginate(10);
        return view('comunicacao.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('comunicacao.categorias.create');
    }

    public function store(StoreCategoriaRequest $request)
    {
        Categoria::create($request->validated());
        return redirect()->route('categorias.index')->with('success', 'Categoria criada com sucesso.');
    }

    public function show(Categoria $categoria)
    {
        return view('comunicacao.categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        return view('comunicacao.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:1000',
        ]);
        
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['nome']);
        
        $categoria->update($validated);
        return redirect()->route('categorias.index')->with('success', 'Categoria atualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        // Se a categoria tem comunicados afixados, devia lançar block, mas por agora delete on cascade ou fails safe.
        $categoria->delete();
        return redirect()->route('categorias.index')->with('success', 'Categoria removida.');
    }
}
