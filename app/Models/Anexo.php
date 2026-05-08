<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Anexo extends Model
{
    use HasFactory;

    protected $fillable = [
        'comunicado_id',
        'nome_original',
        'caminho_ficheiro',
        'extensao',
        'tamanho',
    ];

    public function comunicado(): BelongsTo
    {
        return $this->belongsTo(Comunicado::class);
    }
}
