<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComunicadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Autorização validada no middleware e controller
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'resumo' => ['nullable', 'string', 'max:500'],
            'conteudo' => ['required', 'string'],
            'tipo_visibilidade' => ['required', 'in:publico,interno_geral,departamentos_especificos,roles_especificos'],
            'estado' => ['required', 'in:rascunho,publicado,arquivado'],
            'categoria_id' => ['nullable', 'exists:categorias,id'],
            'departamentos' => ['nullable', 'array'],
            'departamentos.*' => ['exists:departamentos,id'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
            // Anexos validation
            'documentos' => ['nullable', 'array'],
            'documentos.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip', 'max:10240'], // Max 10MB per file
        ];
    }
}
