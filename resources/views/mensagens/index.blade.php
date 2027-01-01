@extends('layouts.app')

@section('header_title', 'Linha Directa - Contactos')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Mensagens de Encarregados</h2>
    </div>

    @if($conversas->isEmpty())
        <div style="text-align: center; padding: 40px; color: var(--text-muted);">
            <i class="ph ph-chat-circle-dots" style="font-size: 3rem; margin-bottom: 10px;"></i>
            <p>Ainda não há mensagens de encarregados.</p>
        </div>
    @else
        <div style="display: grid; gap: 15px;">
            @foreach($conversas as $conversa)
                <a href="{{ route('mensagens.show', $conversa->id) }}" style="display: flex; align-items: center; padding: 15px; background: #f8fafc; border-radius: var(--radius-md); text-decoration: none; color: inherit; border: 1px solid var(--border-color); transition: var(--transition);">
                    <div class="avatar" style="margin-right: 15px;">
                        {{ substr($conversa->name, 0, 1) }}
                    </div>
                    <div>
                        <strong style="display: block; font-size: 1.1rem; color: var(--text-main);">{{ $conversa->name }}</strong>
                        <span style="font-size: 0.9rem; color: var(--text-muted);">Encarregado de Educação</span>
                    </div>
                    <i class="ph ph-caret-right" style="margin-left: auto; color: var(--text-muted);"></i>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
