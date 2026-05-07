@extends('layouts.app')
@section('header_title', 'Editar Departamento')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h2 class="card-title">Alterar: {{ $departamento->nome }}</h2>
        <a href="{{ route('departamentos.index') }}" class="btn btn-secondary">
            Voltar
        </a>
    </div>

    <form action="{{ route('departamentos.update', $departamento) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label" for="nome">Nome Completo</label>
            <input type="text" name="nome" id="nome" class="form-control" value="{{ old('nome', $departamento->nome) }}" required>
            @error('nome') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="sigla">Sigla / Abreviatura</label>
            <input type="text" name="sigla" id="sigla" class="form-control" value="{{ old('sigla', $departamento->sigla) }}">
            @error('sigla') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-between mt-4">
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            <button form="delete-form" class="btn btn-danger" type="submit" onclick="return confirm('Após remover, utilizadores ou referências fiquem quebrados. Continuar?')">Remover</button>
        </div>
    </form>

    <form id="delete-form" action="{{ route('departamentos.destroy', $departamento) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection
