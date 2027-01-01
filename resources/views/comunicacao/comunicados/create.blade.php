@extends('layouts.app')
@section('header_title', 'Escrever Novo Comunicado')

@section('content')
<form action="{{ route('comunicados.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div style="display: flex; gap: 24px; align-items: flex-start;">
        <!-- Coluna Principal -->
        <div class="card" style="flex: 2;">
            <div class="card-header">
                <h2 class="card-title">Conteúdo do Comunicado</h2>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="titulo">Título Principal</label>
                <input type="text" name="titulo" id="titulo" class="form-control" style="font-size: 1.25rem; font-weight: 600;" value="{{ old('titulo') }}" required placeholder="Ex: Aviso aos Encarregados de Educação">
                @error('titulo') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="resumo">Resumo / Subtítulo</label>
                <input type="text" name="resumo" id="resumo" class="form-control" value="{{ old('resumo') }}" placeholder="Ex: Informação sobre reuniões do primeiro trimestre">
                @error('resumo') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="conteudo">Corpo do Texto</label>
                <textarea name="conteudo" id="conteudo" class="form-control" style="min-height: 250px;" required placeholder="Escreva o comunicado detalhado aqui...">{{ old('conteudo') }}</textarea>
                @error('conteudo') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group mt-4">
                <label class="form-label">
                    <i class="ph-bold ph-paperclip"></i> Adicionar Documentos em Anexo (PDF, Imagens)
                </label>
                <div style="position: relative; border: 2px dashed #d1d5db; padding: 32px; border-radius: var(--radius-md); text-align: center; background: #f9fafb; cursor: pointer; transition: var(--transition);" onmouseover="this.style.borderColor='var(--primary)';" onmouseout="this.style.borderColor='#d1d5db';">
                    <i class="ph ph-upload-simple" style="font-size: 2.5rem; color: var(--text-muted); margin-bottom: 8px;"></i>
                    <p style="font-weight: 500; color: var(--text-main); margin-bottom: 4px;">Clique para anexar ficheiros do computador</p>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Max 10MB por ficheiro</p>
                    <input type="file" name="documentos[]" multiple class="form-control" style="opacity: 0; position: absolute; left: 0; top: 0; height: 100%; width: 100%; cursor: pointer;">
                </div>
            </div>
        </div>

        <!-- Coluna Configurações -->
        <div style="flex: 1; display:flex; flex-direction: column; gap: 24px;">
            <div class="card" style="margin-bottom: 0;">
                <h3 class="card-title" style="font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 12px; margin-bottom: 16px;">Configurações</h3>
                
                @php
                    $estadoAtual = old('estado', 'publicado');
                    $visibilidadeAtual = old('tipo_visibilidade', 'interno_geral');
                    $departamentosSelecionados = old('departamentos', []);
                    $rolesSelecionados = old('roles', []);
                @endphp

                <div class="form-group">
                    <label class="form-label" for="estado">Estado de Publicação</label>
                    <select name="estado" id="estado" class="form-control">
                        <option value="rascunho" {{ $estadoAtual === 'rascunho' ? 'selected' : '' }}>Guardar como Rascunho</option>
                        <option value="publicado" {{ $estadoAtual === 'publicado' ? 'selected' : '' }}>Publicar Imediatamente</option>
                        <option value="arquivado" {{ $estadoAtual === 'arquivado' ? 'selected' : '' }}>Arquivado</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tipo_visibilidade">Visibilidade</label>
                    <select name="tipo_visibilidade" id="tipo_visibilidade" class="form-control">
                        <option value="interno_geral" {{ $visibilidadeAtual === 'interno_geral' ? 'selected' : '' }}>Interno (Geral Instituição)</option>
                        <option value="publico" {{ $visibilidadeAtual === 'publico' ? 'selected' : '' }}>Público (Aberta)</option>
                        <option value="departamentos_especificos" {{ $visibilidadeAtual === 'departamentos_especificos' ? 'selected' : '' }}>Direcionar a Departamentos</option>
                        <option value="roles_especificos" {{ $visibilidadeAtual === 'roles_especificos' ? 'selected' : '' }}>Direcionar a Perfis</option>
                    </select>
                </div>

                <div class="form-group" id="departamentos-group" style="display: {{ $visibilidadeAtual === 'departamentos_especificos' ? 'block' : 'none' }};">
                    <label class="form-label">Departamentos Destinatários</label>
                    <div style="display: flex; flex-direction: column; gap: 6px; max-height: 180px; overflow-y: auto; border: 1px solid #e5e7eb; border-radius: var(--radius-md); padding: 10px;">
                        @forelse($departamentos as $departamento)
                            <label style="display: flex; align-items: center; gap: 8px; font-weight: 400; cursor: pointer;">
                                <input type="checkbox" name="departamentos[]" value="{{ $departamento->id }}" {{ in_array($departamento->id, $departamentosSelecionados) ? 'checked' : '' }}>
                                <span>{{ $departamento->nome }}</span>
                            </label>
                        @empty
                            <span class="text-muted text-sm">Sem departamentos registados.</span>
                        @endforelse
                    </div>
                </div>

                <div class="form-group" id="roles-group" style="display: {{ $visibilidadeAtual === 'roles_especificos' ? 'block' : 'none' }};">
                    <label class="form-label">Perfis Destinatários</label>
                    <div style="display: flex; flex-direction: column; gap: 6px; max-height: 180px; overflow-y: auto; border: 1px solid #e5e7eb; border-radius: var(--radius-md); padding: 10px;">
                        @forelse($roles as $role)
                            <label style="display: flex; align-items: center; gap: 8px; font-weight: 400; cursor: pointer;">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" {{ in_array($role->id, $rolesSelecionados) ? 'checked' : '' }}>
                                <span>{{ ucfirst($role->name) }}</span>
                            </label>
                        @empty
                            <span class="text-muted text-sm">Sem perfis registados.</span>
                        @endforelse
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Categoria</label>
                    <select name="categoria_id" class="form-control">
                        <option value="">Sem Categoria Específica</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>{{ $categoria->nome }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            <button class="btn btn-primary" type="submit" style="width: 100%; padding: 16px; font-size: 1.1rem; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);">
                Confirmar Gravação
            </button>
            <a href="{{ route('comunicados.index') }}" class="btn btn-secondary" style="width: 100%; text-align: center;">Cancelar</a>
        </div>
    </div>
</form>

<script>
    (function () {
        const select = document.getElementById('tipo_visibilidade');
        const depGroup = document.getElementById('departamentos-group');
        const rolesGroup = document.getElementById('roles-group');

        function toggleGroups() {
            depGroup.style.display = select.value === 'departamentos_especificos' ? 'block' : 'none';
            rolesGroup.style.display = select.value === 'roles_especificos' ? 'block' : 'none';
        }

        select.addEventListener('change', toggleGroups);
        toggleGroups();
    })();
</script>
@endsection
