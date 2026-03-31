<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Comunicado extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'titulo',
        'slug',
        'resumo',
        'conteudo',
        'tipo_visibilidade',
        'estado',
        'data_publicacao',
        'user_id',
        'categoria_id',
    ];

    protected $casts = [
        'data_publicacao' => 'datetime',
    ];

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function anexos(): HasMany
    {
        return $this->hasMany(Anexo::class);
    }

    public function departamentosOriginais(): BelongsToMany
    {
        return $this->belongsToMany(Departamento::class, 'comunicado_departamento');
    }

    public function leituras(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'comunicado_leituras')
                    ->withPivot('lido_em')
                    ->withTimestamps();
    }
}
