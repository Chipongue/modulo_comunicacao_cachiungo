<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreComunicadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorize later per route/policy
    }

    protected function prepareForValidation()
    {
        if ($this->has('titulo')) {
            $this->merge([
                'slug' => Str::slug($this->titulo) . '-' . time(),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'unique:comunicados,slug'],
            'resumo' => ['nullable', 'string', 'max:500'],
            'conteudo' => ['required', 'string'],
            'tipo_visibilidade' => ['required', 'in:publico,interno_geral,departamentos_especificos,roles_especificos'],
            'estado' => ['required', 'in:rascunho,publicado,arquivado'],
            'categoria_id' => ['nullable', 'exists:categorias,id'],
            'departamentos' => ['nullable', 'array'],
            'departamentos.*' => ['exists:departamentos,id'],
            'roles' => ['nullable', 'array'],
            // Anexos validation
            'documentos' => ['nullable', 'array'],
            'documentos.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip', 'max:10240'], // Max 10MB per file
        ];
    }
}
