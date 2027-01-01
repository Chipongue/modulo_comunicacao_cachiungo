<?php

namespace App\Http\Controllers;

use App\Models\Mensagem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MensagemController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Se for admin/funcionario, vê mensagens de todos os encarregados
        if ($user->hasRole('admin') || $user->tipo_perfil == 'funcionario') {
            $conversas = User::whereHas('mensagensEnviadas', function ($q) {
                $q->where('destinatario_id', Auth::id());
            })->orWhereHas('mensagensRecebidas', function ($q) {
                $q->where('remetente_id', Auth::id());
            })->get();
            
            return view('mensagens.index', compact('conversas'));
        } 
        
        // Se for encarregado, tem uma "linha directa" com o Admin (primeiro admin encontrado)
        $admin = User::role('admin')->first();
        
        if (!$admin) {
            return back()->with('error', 'Nenhum administrador disponível de momento.');
        }

        // Marcar mensagens recebidas como lidas
        Mensagem::where('remetente_id', $admin->id)
                ->where('destinatario_id', $user->id)
                ->whereNull('lida_em')
                ->update(['lida_em' => now()]);

        $mensagens = Mensagem::where(function ($query) use ($user, $admin) {
            $query->where('remetente_id', $user->id)
                  ->where('destinatario_id', $admin->id);
        })->orWhere(function ($query) use ($user, $admin) {
            $query->where('remetente_id', $admin->id)
                  ->where('destinatario_id', $user->id);
        })->orderBy('created_at', 'asc')->get();

        return view('mensagens.show', compact('mensagens', 'admin'));
    }

    public function show($id)
    {
        $user = Auth::user();
        
        // Apenas admin/funcionario pode ver conversas específicas por ID
        if (!$user->hasRole('admin') && $user->tipo_perfil != 'funcionario') {
            return redirect()->route('mensagens.index');
        }

        $outroUtilizador = User::findOrFail($id);

        // Marcar mensagens como lidas
        Mensagem::where('remetente_id', $outroUtilizador->id)
                ->where('destinatario_id', $user->id)
                ->whereNull('lida_em')
                ->update(['lida_em' => now()]);

        $mensagens = Mensagem::where(function ($query) use ($user, $outroUtilizador) {
            $query->where('remetente_id', $user->id)
                  ->where('destinatario_id', $outroUtilizador->id);
        })->orWhere(function ($query) use ($user, $outroUtilizador) {
            $query->where('remetente_id', $outroUtilizador->id)
                  ->where('destinatario_id', $user->id);
        })->orderBy('created_at', 'asc')->get();

        return view('mensagens.show_admin', compact('mensagens', 'outroUtilizador'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'destinatario_id' => 'required|exists:users,id',
            'conteudo' => 'required|string|max:1000',
        ]);

        Mensagem::create([
            'remetente_id' => Auth::id(),
            'destinatario_id' => $request->destinatario_id,
            'conteudo' => $request->conteudo,
        ]);

        return back();
    }
}
