<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComunicadoRequest;
use App\Models\Anexo;
use App\Models\Categoria;
use App\Models\Comunicado;
use App\Models\Departamento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class ComunicadoController extends Controller
{
    public function index()
    {
        $comunicados = Comunicado::visiveisPara(Auth::user())
            ->with(['categoria', 'autor'])
            ->withCount('anexos')
            ->orderByDesc('data_publicacao')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('comunicacao.comunicados.index', compact('comunicados'));
    }

    public function create()
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        $categorias = Categoria::orderBy('nome')->get();
        $departamentos = Departamento::orderBy('nome')->get();
        $roles = Role::orderBy('name')->get();

        return view('comunicacao.comunicados.create', compact('categorias', 'departamentos', 'roles'));
    }

    public function store(StoreComunicadoRequest $request)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        $validated = $request->validated();
        $validated['user_id'] = Auth::id();

        if ($validated['estado'] === 'publicado') {
            $validated['data_publicacao'] = now();
        }

        $comunicado = Comunicado::create($validated);

        $this->sincronizarDestinatarios($comunicado, $validated);
        $this->guardarAnexos($comunicado, $request);

        return redirect()->route('comunicados.index')->with('success', 'Comunicado gravado com sucesso.');
    }

    public function show(Comunicado $comunicado)
    {
        $user = Auth::user();
        $comunicado = Comunicado::visiveisPara($user)
            ->with(['anexos', 'categoria', 'autor', 'departamentos'])
            ->findOrFail($comunicado->id);

        if ($comunicado->estado === 'publicado') {
            $comunicado->leituras()->syncWithoutDetaching([
                $user->id => ['lido_em' => now()],
            ]);
        }

        return view('comunicacao.comunicados.show', compact('comunicado'));
    }

    public function edit(Comunicado $comunicado)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        $comunicado->load(['anexos', 'departamentosOriginais', 'roles']);
        $categorias = Categoria::orderBy('nome')->get();
        $departamentos = Departamento::orderBy('nome')->get();
        $roles = Role::orderBy('name')->get();

        return view('comunicacao.comunicados.edit', compact('comunicado', 'categorias', 'departamentos', 'roles'));
    }

    public function update(StoreComunicadoRequest $request, Comunicado $comunicado)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        $validated = $request->validated();

        if ($validated['estado'] === 'publicado' && ! $comunicado->data_publicacao) {
            $validated['data_publicacao'] = now();
        } elseif ($validated['estado'] === 'rascunho') {
            $validated['data_publicacao'] = null;
        }

        $comunicado->update($validated);

        $this->sincronizarDestinatarios($comunicado, $validated);
        $this->guardarAnexos($comunicado, $request);

        return redirect()->route('comunicados.show', $comunicado)->with('success', 'Comunicado atualizado com sucesso.');
    }

    public function destroy(Comunicado $comunicado)
    {
        abort_unless(Auth::user()->podeGerirComunicacao(), 403, 'Acesso não autorizado.');

        $comunicado->delete();

        return redirect()->route('comunicados.index')->with('success', 'Comunicado removido com sucesso.');
    }

    public function marcarComoLido(Comunicado $comunicado)
    {
        $user = Auth::user();
        $comunicado = Comunicado::visiveisPara($user)->findOrFail($comunicado->id);

        if ($comunicado->estado !== 'publicado') {
            return back()->with('error', 'Apenas comunicados publicados podem ser marcados como lidos.');
        }

        $comunicado->leituras()->syncWithoutDetaching([
            $user->id => ['lido_em' => now()],
        ]);

        return back()->with('success', 'Comunicado marcado como lido.');
    }

    public function downloadAnexo(Comunicado $comunicado, Anexo $anexo)
    {
        // Garante que o utilizador tem permissão para ver o comunicado (incluindo estado e visibilidade)
        Comunicado::visiveisPara(Auth::user())->findOrFail($comunicado->id);

        // 1. Verifica se o anexo pertence mesmo a este comunicado
        if ($anexo->comunicado_id !== $comunicado->id) {
            abort(404);
        }

        // 2. Verifica se o ficheiro existe
        if (! Storage::disk('public')->exists($anexo->caminho_ficheiro)) {
            abort(404, 'Ficheiro não encontrado.');
        }

        // 3. Descarrega com nome original
        return Storage::disk('public')->download($anexo->caminho_ficheiro, $anexo->nome_original);
    }

    private function sincronizarDestinatarios(Comunicado $comunicado, array $validated): void
    {
        if ($validated['tipo_visibilidade'] === 'departamentos_especificos') {
            $comunicado->departamentos()->sync($validated['departamentos'] ?? []);
        } else {
            $comunicado->departamentos()->sync([]);
        }

        if ($validated['tipo_visibilidade'] === 'roles_especificos') {
            $comunicado->roles()->sync($validated['roles'] ?? []);
        } else {
            $comunicado->roles()->sync([]);
        }
    }

    private function guardarAnexos(Comunicado $comunicado, StoreComunicadoRequest $request): void
    {
        if (! $request->hasFile('documentos')) {
            return;
        }

        foreach ($request->file('documentos') as $file) {
            $path = $file->store('anexos', 'public');

            $comunicado->anexos()->create([
                'nome_original' => $file->getClientOriginalName(),
                'caminho_ficheiro' => $path,
                'extensao' => $file->getClientOriginalExtension(),
                'tamanho' => $file->getSize(),
            ]);
        }
    }
}
