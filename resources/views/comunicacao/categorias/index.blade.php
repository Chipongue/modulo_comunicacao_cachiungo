@extends('layouts.app')
@section('header_title', 'Categorias de Comunicação')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Todas as Categorias</h2>
        <a href="{{ route('categorias.create') }}" class="btn btn-primary">
            <i class="ph-bold ph-plus"></i> Nova Categoria
        </a>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Slug</th>
                    <th>Descrição</th>
                    <th style="width: 150px; text-align: right;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categorias as $categoria)
                <tr>
                    <td><strong>{{ $categoria->nome }}</strong></td>
                    <td class="text-muted">{{ $categoria->slug }}</td>
                    <td>{{ Str::limit($categoria->descricao, 50) }}</td>
                    <td style="text-align: right;">
                        <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.85rem;">Editar</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 32px;">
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
