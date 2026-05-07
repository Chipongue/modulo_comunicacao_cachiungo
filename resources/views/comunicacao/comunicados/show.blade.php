@extends('layouts.app')
@section('header_title', 'Ler Comunicado')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    
    <a href="{{ route('comunicados.index') }}" class="btn btn-secondary mb-4" style="border-radius: var(--radius-full);">
        <i class="ph-bold ph-arrow-left"></i> Voltar ao Feed
    </a>

    <div class="card" style="padding: 40px;">
        <!-- Cabeçalho Institucional -->
        <div style="text-align: center; border-bottom: 2px solid var(--bg-body); padding-bottom: 24px; margin-bottom: 24px;">
            <div style="display: flex; justify-content: center; margin-bottom: 16px; font-size: 2rem; color: var(--primary);">
                <i class="ph-fill ph-buildings"></i>
            </div>
            <div style="text-transform: uppercase; font-weight: 700; letter-spacing: 1px; color: var(--text-muted); font-size: 0.85rem; margin-bottom: 12px;">
                Cachiungo - Comunicação Institucional
            </div>
            <h1 style="font-size: 2rem; color: var(--text-main); line-height: 1.2;">{{ $comunicado->titulo }}</h1>
        </div>

        <!-- Metadados -->
        <div class="flex justify-between items-center bg-gray text-sm text-muted" style="background: var(--bg-body); padding: 12px 16px; border-radius: var(--radius-md); margin-bottom: 32px;">
            <div class="flex gap-4">
                <span><i class="ph-fill ph-calendar"></i> {{ $comunicado->data_publicacao ? $comunicado->data_publicacao->format('d/m/Y') : 'Data Indisponível' }}</span>
                <span><i class="ph-fill ph-user"></i> {{ $comunicado->autor->name ?? 'Admin' }}</span>
            </div>
            <div>
                <span class="badge badge-blue">{{ $comunicado->categoria->nome ?? 'Geral' }}</span>
            </div>
        </div>

        <!-- Corpo do Texto -->
        <div style="font-size: 1.05rem; line-height: 1.7; color: #374151; min-height: 200px;">
            {!! nl2br(e($comunicado->conteudo)) !!}
        </div>

        <!-- Área de Anexos -->
        @if($comunicado->anexos && $comunicado->anexos->count() > 0)
        <div style="margin-top: 48px; border-top: 1px dashed #d1d5db; padding-top: 24px;">
            <h4 style="font-size: 1rem; color: var(--text-muted); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                <i class="ph-fill ph-paperclip" style="font-size: 1.2rem;"></i> Documentos Anexos
            </h4>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px;">
                @foreach($comunicado->anexos as $anexo)
                <a href="{{ route('comunicados.anexos.download', [$comunicado, $anexo]) }}" class="card" style="margin-bottom: 0; padding: 16px; display: flex; align-items: center; gap: 12px; text-decoration: none; border: 1px solid #e5e7eb;">
                    <div style="width: 40px; height: 40px; background: #fee2e2; color: #dc2626; border-radius: 8px; display: flex; justify-content: center; align-items: center; font-size: 1.5rem;">
                        <i class="ph-bold ph-file-pdf"></i>
                    </div>
                    <div style="flex: 1; overflow: hidden;">
                        <div style="font-weight: 500; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $anexo->nome_original }}
                        </div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">
                            {{ number_format($anexo->tamanho / 1024, 2) }} KB
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
