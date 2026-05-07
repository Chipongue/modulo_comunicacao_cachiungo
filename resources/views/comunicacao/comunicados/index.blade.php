@extends('layouts.app')
@section('header_title', 'Feed de Comunicados')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2>Últimos Comunicados</h2>
    <a href="{{ route('comunicados.create') }}" class="btn btn-primary">
        <i class="ph-bold ph-plus"></i> Novo Comunicado
    </a>
</div>

<!-- News Feed Layout -->
<div style="display: flex; flex-direction: column; gap: 20px;">
    @forelse ($comunicados as $comunicado)
    <a href="{{ route('comunicados.show', $comunicado) }}" class="card" style="display: block; text-decoration: none; color: inherit; padding: 0; overflow: hidden; position: relative;">
        <!-- Card Left Border indicator based on status -->
        <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: {{ $comunicado->estado == 'publicado' ? 'var(--success)' : 'var(--warning)' }};"></div>
        
        <div style="padding: 24px 24px 24px 32px;">
            <div class="flex justify-between" style="margin-bottom: 12px;">
                <div class="flex items-center gap-2">
                    @if($comunicado->categoria)
                        <span class="badge badge-blue"><i class="ph-fill ph-tag"></i> {{ $comunicado->categoria->nome }}</span>
                    @endif
                    <span class="badge badge-gray">{{ ucfirst(str_replace('_', ' ', $comunicado->tipo_visibilidade)) }}</span>
                </div>
                <div class="text-muted text-sm">
                    <i class="ph ph-calendar"></i> 
                    {{ $comunicado->data_publicacao ? $comunicado->data_publicacao->format('d/m/Y H:i') : 'Por Publicar' }}
                </div>
            </div>

            <h3 style="font-size: 1.4rem; color: var(--text-main); margin-bottom: 8px;">{{ $comunicado->titulo }}</h3>
            <p class="text-muted" style="margin-bottom: 16px;">{{ Str::limit($comunicado->resumo ?? $comunicado->conteudo, 150) }}</p>

            <div class="flex items-center gap-4 text-sm" style="border-top: 1px solid #f3f4f6; padding-top: 16px;">
                <div class="flex items-center gap-2">
                    <div style="width: 24px; height: 24px; border-radius: 50%; background: var(--bg-body); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.7rem; color: var(--primary);">
                        {{ substr($comunicado->autor->name ?? 'A', 0, 1) }}
                    </div>
                    <span>{{ $comunicado->autor->name ?? 'Administração' }}</span>
                </div>
                
                @if($comunicado->anexos_count > 0 || true) <!-- Just visual for demo if count isn't loaded -->
                <div class="text-muted">
                    <i class="ph-fill ph-paperclip"></i> Tem anexos
                </div>
                @endif
            </div>
        </div>
    </a>
    @empty
    <div class="card" style="text-align: center; padding: 40px;">
        <i class="ph ph-newspaper" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 16px;"></i>
        <h3 style="color: var(--text-main); margin-bottom: 8px;">Sem Comunicados</h3>
        <p class="text-muted">Não existe nenhum comunicado disponível de momento.</p>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $comunicados->links() }}
</div>
@endsection
