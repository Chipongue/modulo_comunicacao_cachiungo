<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Autenticação e Perfil de Diretor podem ser validados no middleware
    }

    protected function prepareForValidation()
    {
        if ($this->has('nome')) {
            $this->merge([
                'slug' => Str::slug($this->nome),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'unique:categorias,slug'],
            'descricao' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
