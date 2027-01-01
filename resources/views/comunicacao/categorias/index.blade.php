@extends('layouts.app')
@section('header_title', 'Categorias de Comunicação')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Todas as Categorias</h2>
        @if(auth()->user()?->podeGerirComunicacao())
        <a href="{{ route('categorias.create') }}" class="btn btn-primary">
            <i class="ph-bold ph-plus"></i> Nova Categoria
        </a>
        @endif
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Slug</th>
                    <th>Descrição</th>
                    @if(auth()->user()?->podeGerirComunicacao())
                    <th style="width: 220px; text-align: right;">Ações</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($categorias as $categoria)
                <tr>
                    <td><strong>{{ $categoria->nome }}</strong></td>
                    <td class="text-muted">{{ $categoria->slug }}</td>
                    <td>{{ Str::limit($categoria->descricao, 50) }}</td>
                    @if(auth()->user()?->podeGerirComunicacao())
                    <td style="text-align: right;">
                        <div class="flex gap-2" style="justify-content: flex-end;">
                            <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.85rem;">Editar</a>
                            <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" onsubmit="return confirm('Tem a certeza que deseja eliminar esta categoria?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.85rem;">Eliminar</button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()?->podeGerirComunicacao() ? 4 : 3 }}" style="text-align: center; color: var(--text-muted); padding: 32px;">
                        <i class="ph ph-folder-open" style="font-size: 2rem; margin-bottom: 8px;"></i><br>
                        Nenhuma categoria encontrada.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categorias->links() }}
    </div>
</div>
@endsection
