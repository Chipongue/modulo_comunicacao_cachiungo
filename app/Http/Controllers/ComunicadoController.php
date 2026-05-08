<?php

namespace App\Http\Controllers;

use App\Models\Comunicado;
use App\Models\Anexo;
use App\Http\Requests\StoreComunicadoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ComunicadoController extends Controller
{
    public function index()
    {
        // Aqui deve-se aplicar lógica para mostrar os comunicados baseados no perfil
        // Por exemplo, usando Scopes, mas vamos manter básico para começar:
        $comunicados = Comunicado::with(['categoria', 'autor'])
                        ->orderBy('data_publicacao', 'desc')
                        ->paginate(15);
                        
        return view('comunicacao.comunicados.index', compact('comunicados'));
    }

    public function create()
    {
        return view('comunicacao.comunicados.create');
    }

    public function store(StoreComunicadoRequest $request)
    {
        $validated = $request->validated();
        
        // Define additional logic before saving
        $validated['user_id'] = Auth::id() ?? 1; // Assuming auth is working, fallback 1 for testing
        
        if ($validated['estado'] === 'publicado') {
            $validated['data_publicacao'] = now();
        }

        $comunicado = Comunicado::create($validated);

        // Attach Departamentos se for 'departamentos_especificos'
        if ($validated['tipo_visibilidade'] === 'departamentos_especificos' && $request->has('departamentos')) {
            $comunicado->departamentosOriginais()->sync($request->departamentos);
        }

        // Fazer Upload dos ficheiros - Anexos
        if ($request->hasFile('documentos')) {
            foreach ($request->file('documentos') as $file) {
                // Upload normal -> /storage/app/public/anexos
                $path = $file->store('anexos', 'public');
                
                $comunicado->anexos()->create([
                    'nome_original' => $file->getClientOriginalName(),
                    'caminho_ficheiro' => $path,
                    'extensao' => $file->getClientOriginalExtension(),
                    'tamanho' => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('comunicados.index')->with('success', 'Comunicado gravado com sucesso.');
    }

    public function show(Comunicado $comunicado)
    {
        $comunicado->load('anexos', 'categoria', 'autor');

        // Logic for tracking views (Leituras)
        if (Auth::check()) {
            $user_id = Auth::id();
            
            // Sync without detaching avoids duplicates since we enforce uniqueness in migrations
            $comunicado->leituras()->syncWithoutDetaching([
                $user_id => ['lido_em' => now()]
            ]);
        }

        return view('comunicacao.comunicados.show', compact('comunicado'));
    }

    public function downloadAnexo(Comunicado $comunicado, Anexo $anexo)
    {
        // Verifica se o anexo pertence mesmo ao comunicado
        if ($anexo->comunicado_id !== $comunicado->id) {
            abort(404);
        }

        return Storage::disk('public')->download($anexo->caminho_ficheiro, $anexo->nome_original);
    }
}
