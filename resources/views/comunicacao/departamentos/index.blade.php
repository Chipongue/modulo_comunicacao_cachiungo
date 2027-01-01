@extends('layouts.app')
@section('header_title', 'Departamentos')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Gestão de Departamentos</h2>
        @if(auth()->user()?->podeGerirComunicacao())
        <a href="{{ route('departamentos.create') }}" class="btn btn-primary">
            <i class="ph-bold ph-plus"></i> Adicionar
        </a>
        @endif
    </div>

    <!-- Grid Layout for Departments -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        @forelse ($departamentos as $dep)
        <div class="card" style="margin-bottom: 0;">
            <div style="display: flex; align-items:flex-start; gap: 16px;">
                <div style="width: 48px; height: 48px; border-radius: var(--radius-md); background: #eff6ff; color: var(--primary); display: flex; align-items:center; justify-content:center; font-size: 1.5rem;">
                    <i class="ph-fill ph-house-line"></i>
                </div>
                <div style="flex: 1;">
                    <h3 style="font-size: 1.1rem; color: var(--text-main); margin-bottom: 4px;">{{ $dep->nome }}</h3>
                    @if($dep->sigla)
                    <span class="badge badge-gray">{{ $dep->sigla }}</span>
                    @endif
                </div>
            </div>
            @if(auth()->user()?->podeGerirComunicacao())
            <div class="flex gap-2 mt-4" style="border-top: 1px solid #f3f4f6; padding-top: 16px; justify-content: flex-end;">
                <a href="{{ route('departamentos.edit', $dep) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.85rem;">Editar</a>
                <form action="{{ route('departamentos.destroy', $dep) }}" method="POST" onsubmit="return confirm('Tem a certeza que deseja eliminar este departamento?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.85rem;">Eliminar</button>
                </form>
            </div>
            @endif
        </div>
        @empty
        <p class="text-muted" style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <i class="ph ph-empty" style="font-size: 2rem;"></i><br>
            Ainda não há departamentos listados.
        </p>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $departamentos->links() }}
    </div>
</div>
@endsection
