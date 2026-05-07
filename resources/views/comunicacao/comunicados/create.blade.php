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
                <textarea name="conteudo" id="conteudo" class="form-control" style="min-height: 250px;" required placeholder="Escreva o comunicado detalhado aqui..."></textarea>
                @error('conteudo') <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group mt-4">
                <label class="form-label">
                    <i class="ph-bold ph-paperclip"></i> Adicionar Documentos em Anexo (PDF, Imagens)
                </label>
                <div style="border: 2px dashed #d1d5db; padding: 32px; border-radius: var(--radius-md); text-align: center; background: #f9fafb; cursor: pointer; transition: var(--transition);" onmouseover="this.style.borderColor='var(--primary)';" onmouseout="this.style.borderColor='#d1d5db';">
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
                
                <div class="form-group">
                    <label class="form-label">Estado de Publicação</label>
                    <select name="estado" class="form-control">
                        <option value="rascunho">🖋️ Guardar como Rascunho</option>
                        <option value="publicado" selected>🚀 Publicar Imediatamente</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Visibilidade</label>
                    <select name="tipo_visibilidade" class="form-control">
                        <option value="interno_geral">🏛️ Interno (Geral Instituição)</option>
                        <option value="publico">🌍 Público (Aberta)</option>
                        <option value="departamentos_especificos">🏢 Direcionar a Departamentos</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Categoria</label>
                    <!-- Na prática: usar App\Models\Categoria::all() -->
                    <select name="categoria_id" class="form-control">
                        <option value="">Sem Categoria Específica</option>
                        <!-- Adicionar num foreach de $categorias enviadas do Controller create() se existisse -->
                        <option value="1">Despachos</option>
                        <option value="2">Circulares</option>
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
@endsection
