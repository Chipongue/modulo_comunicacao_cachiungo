@extends('layouts.app')

@section('header_title', 'Linha Directa - Administração')

@section('content')
<div class="card" style="display: flex; flex-direction: column; height: 70vh; padding: 0; overflow: hidden;">
    <div class="card-header" style="padding: 20px; border-bottom: 1px solid var(--border-color); background: #f8fafc; margin-bottom: 0;">
        <h2 class="card-title" style="display: flex; align-items: center; gap: 10px;">
            <i class="ph-fill ph-headset"></i> Atendimento ao Encarregado
        </h2>
    </div>

    <div style="flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; background: #f1f5f9;">
        @foreach($mensagens as $msg)
            @if($msg->remetente_id === Auth::id())
                <div style="align-self: flex-end; background: var(--primary); color: white; padding: 12px 18px; border-radius: 18px 18px 0 18px; max-width: 70%;">
                    {{ $msg->conteudo }}
                    <div style="font-size: 0.7rem; color: rgba(255,255,255,0.7); text-align: right; margin-top: 5px;">{{ $msg->created_at->format('H:i') }}</div>
                </div>
            @else
                <div style="align-self: flex-start; background: white; border: 1px solid var(--border-color); color: var(--text-main); padding: 12px 18px; border-radius: 18px 18px 18px 0; max-width: 70%;">
                    <strong>Administração:</strong><br>
                    {{ $msg->conteudo }}
                    <div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 5px;">{{ $msg->created_at->format('H:i') }}</div>
                </div>
            @endif
        @endforeach
    </div>

    <div style="padding: 15px; background: white; border-top: 1px solid var(--border-color);">
        <form method="POST" action="{{ route('mensagens.store') }}" style="display: flex; gap: 10px;">
            @csrf
            <input type="hidden" name="destinatario_id" value="{{ $admin->id }}">
            <input type="text" name="conteudo" placeholder="Escreva a sua mensagem..." required style="flex: 1; padding: 12px 15px; border: 1px solid var(--border-color); border-radius: var(--radius-md); outline: none;">
            <button type="submit" class="btn" style="background: var(--primary); color: white; border: none; border-radius: var(--radius-md); padding: 0 20px; cursor: pointer;">
                <i class="ph-fill ph-paper-plane-right" style="font-size: 1.2rem;"></i>
            </button>
        </form>
    </div>
</div>
@endsection
