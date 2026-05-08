@extends('layouts.app')
@section('header_title', 'Editar Categoria')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h2 class="card-title">Alterar Categoria: {{ $categoria->nome }}</h2>
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">
            Voltar
        </a>
    </div>

    <form action="{{ route('categorias.update', $categoria) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label" for="nome">Nome da Categoria</label>
            <input type="text" name="nome" id="nome" class="form-control" value="{{ old('nome', $categoria->nome) }}" required>
            @error('nome') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="descricao">Descrição (Opcional)</label>
            <textarea name="descricao" id="descricao" class="form-control">{{ old('descricao', $categoria->descricao) }}</textarea>
            @error('descricao') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-between mt-4">
            <button type="submit" class="btn btn-primary">Atualizar Categoria</button>
            <button form="delete-form" class="btn btn-danger" type="submit" onclick="return confirm('Tem a certeza?')">Remover</button>
        </div>
    </form>

    <form id="delete-form" action="{{ route('categorias.destroy', $categoria) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection
