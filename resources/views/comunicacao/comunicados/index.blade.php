@extends('layouts.app')
@section('header_title', 'Feed de Comunicados')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2>Últimos Comunicados</h2>
    @if(auth()->user()?->podeGerirComunicacao())
    <a href="{{ route('comunicados.create') }}" class="btn btn-primary">
        <i class="ph-bold ph-plus"></i> Novo Comunicado
    </a>
    @endif
</div>

<!-- News Feed Layout -->
<div style="display: flex; flex-direction: column; gap: 20px;">
    @forelse ($comunicados as $comunicado)
    @php
        $estadoBadgeClass = match ($comunicado->estado) {
            'publicado' => 'badge-green',
            'rascunho' => 'badge-yellow',
            default => 'badge-gray',
        };
        $borderColor = match ($comunicado->estado) {
            'publicado' => 'var(--success)',
            'rascunho' => 'var(--warning)',
            default => '#9ca3af',
        };
    @endphp
    <div class="card" style="padding: 0; overflow: hidden; position: relative; margin-bottom: 0;">
        <!-- Card Left Border indicator based on status -->
        <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: {{ $borderColor }};"></div>

        <div style="padding: 24px 24px 24px 32px;">
            <a href="{{ route('comunicados.show', $comunicado) }}" style="display: block; text-decoration: none; color: inherit;">
                <div class="flex justify-between items-center" style="margin-bottom: 12px; gap: 12px; flex-wrap: wrap;">
                    <div class="flex items-center gap-2" style="flex-wrap: wrap;">
                        @if($comunicado->categoria)
                            <span class="badge badge-blue"><i class="ph-fill ph-tag"></i> {{ $comunicado->categoria->nome }}</span>
                        @endif
                        <span class="badge badge-gray">{{ ucfirst(str_replace('_', ' ', $comunicado->tipo_visibilidade)) }}</span>
                        @if(auth()->user()?->podeGerirComunicacao())
                            <span class="badge {{ $estadoBadgeClass }}">{{ ucfirst($comunicado->estado) }}</span>
                        @endif
                    </div>
                    <div class="text-muted text-sm">
                        <i class="ph ph-calendar"></i>
                        {{ $comunicado->data_publicacao ? $comunicado->data_publicacao->format('d/m/Y H:i') : 'Por Publicar' }}
                    </div>
                </div>

                <h3 style="font-size: 1.4rem; color: var(--text-main); margin-bottom: 8px;">{{ $comunicado->titulo }}</h3>
                <p class="text-muted" style="margin-bottom: 16px;">{{ Str::limit($comunicado->resumo ?? $comunicado->conteudo, 150) }}</p>
            </a>

            <div class="flex justify-between items-center gap-4 text-sm" style="border-top: 1px solid #f3f4f6; padding-top: 16px; flex-wrap: wrap;">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <div style="width: 24px; height: 24px; border-radius: 50%; background: var(--bg-body); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.7rem; color: var(--primary);">
                            {{ substr($comunicado->autor->name ?? 'A', 0, 1) }}
                        </div>
                        <span>{{ $comunicado->autor->name ?? 'Administração' }}</span>
                    </div>

                    @if($comunicado->anexos_count > 0)
                    <div class="text-muted">
                        <i class="ph-fill ph-paperclip"></i> {{ $comunicado->anexos_count }} {{ $comunicado->anexos_count === 1 ? 'anexo' : 'anexos' }}
                    </div>
                    @endif
                </div>

                @if(auth()->user()?->podeGerirComunicacao())
                <div class="flex items-center gap-2">
                    <a href="{{ route('comunicados.edit', $comunicado) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.85rem;">
                        <i class="ph-bold ph-pencil-simple"></i> Editar
                    </a>
                    <form action="{{ route('comunicados.destroy', $comunicado) }}" method="POST" onsubmit="return confirm('Tem a certeza que deseja eliminar este comunicado?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.85rem;">
                            <i class="ph-bold ph-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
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
