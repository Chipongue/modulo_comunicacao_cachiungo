<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{
    public function index()
    {
        $departamentos = Departamento::orderBy('nome')->paginate(10);
        return view('comunicacao.departamentos.index', compact('departamentos'));
    }

    public function create()
    {
        return view('comunicacao.departamentos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255|unique:departamentos,nome',
            'sigla' => 'nullable|string|max:20',
        ]);

        Departamento::create($validated);
        return redirect()->route('departamentos.index')->with('success', 'Departamento criado com sucesso.');
    }

    public function edit(Departamento $departamento)
    {
        return view('comunicacao.departamentos.edit', compact('departamento'));
    }

    public function update(Request $request, Departamento $departamento)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255|unique:departamentos,nome,' . $departamento->id,
            'sigla' => 'nullable|string|max:20',
        ]);

        $departamento->update($validated);
        return redirect()->route('departamentos.index')->with('success', 'Departamento atualizado.');
    }

    public function destroy(Departamento $departamento)
    {
        $departamento->delete();
        return redirect()->route('departamentos.index')->with('success', 'Departamento removido.');
    }
}
