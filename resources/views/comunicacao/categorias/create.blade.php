@extends('layouts.app')
@section('header_title', 'Nova Categoria')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h2 class="card-title">Adicionar Categoria</h2>
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">
            Voltar
        </a>
    </div>

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label" for="nome">Nome da Categoria</label>
            <input type="text" name="nome" id="nome" class="form-control" value="{{ old('nome') }}" required>
            @error('nome') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="descricao">Descrição (Opcional)</label>
            <textarea name="descricao" id="descricao" class="form-control">{{ old('descricao') }}</textarea>
            @error('descricao') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-between mt-4">
            <button type="submit" class="btn btn-primary">Gravar Categoria</button>
        </div>
    </form>
</div>
@endsection
