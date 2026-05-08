@extends('layouts.app')
@section('header_title', 'Novo Departamento')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h2 class="card-title">Criar Departamento / Secção</h2>
        <a href="{{ route('departamentos.index') }}" class="btn btn-secondary">
            Voltar
        </a>
    </div>

    <form action="{{ route('departamentos.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label" for="nome">Nome Completo</label>
            <input type="text" name="nome" id="nome" class="form-control" value="{{ old('nome') }}" required placeholder="Ex: Direção Pedagógica">
            @error('nome') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="sigla">Sigla / Abreviatura</label>
            <input type="text" name="sigla" id="sigla" class="form-control" value="{{ old('sigla') }}" placeholder="Ex: DP">
            @error('sigla') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
        </div>

        <div class="flex mt-4">
            <button type="submit" class="btn btn-primary">Salvar Departamento</button>
        </div>
    </form>
</div>
@endsection
