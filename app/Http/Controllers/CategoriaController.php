<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoriaRequest;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::orderBy('nome')->paginate(10);
        return view('comunicacao.categorias.index', compact('categorias'));
    }

    public function create()
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        return view('comunicacao.categorias.create');
    }

    public function store(StoreCategoriaRequest $request)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        Categoria::create($request->validated());
        return redirect()->route('categorias.index')->with('success', 'Categoria criada com sucesso.');
    }

    public function show(Categoria $categoria)
    {
        return view('comunicacao.categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        return view('comunicacao.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:1000',
        ]);

        $categoria->update($validated);
        return redirect()->route('categorias.index')->with('success', 'Categoria atualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        if ($categoria->comunicados()->exists()) {
            return back()->with('error', 'Não é possível remover esta categoria porque existem comunicados vinculados.');
        }

        $categoria->delete();
        return redirect()->route('categorias.index')->with('success', 'Categoria removida.');
    }
}
