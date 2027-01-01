<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartamentoController extends Controller
{
    public function index()
    {
        $departamentos = Departamento::orderBy('nome')->paginate(10);
        return view('comunicacao.departamentos.index', compact('departamentos'));
    }

    public function create()
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        return view('comunicacao.departamentos.create');
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        $validated = $request->validate([
            'nome' => 'required|string|max:255|unique:departamentos,nome',
            'sigla' => 'nullable|string|max:20',
        ]);

        Departamento::create($validated);
        return redirect()->route('departamentos.index')->with('success', 'Departamento criado com sucesso.');
    }

    public function edit(Departamento $departamento)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        return view('comunicacao.departamentos.edit', compact('departamento'));
    }

    public function update(Request $request, Departamento $departamento)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        $validated = $request->validate([
            'nome' => 'required|string|max:255|unique:departamentos,nome,' . $departamento->id,
            'sigla' => 'nullable|string|max:20',
        ]);

        $departamento->update($validated);
        return redirect()->route('departamentos.index')->with('success', 'Departamento atualizado.');
    }

    public function destroy(Departamento $departamento)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        $temUtilizadores = $departamento->users()->exists();
        $temComunicados = $departamento->comunicados()->exists();

        if ($temUtilizadores || $temComunicados) {
            $motivo = match (true) {
                $temUtilizadores && $temComunicados => 'utilizadores e comunicados vinculados',
                $temUtilizadores => 'utilizadores vinculados',
                default => 'comunicados vinculados',
            };

            return back()->with('error', "Não é possível remover este departamento porque existem {$motivo}.");
        }

        $departamento->delete();
        return redirect()->route('departamentos.index')->with('success', 'Departamento removido.');
    }
}
