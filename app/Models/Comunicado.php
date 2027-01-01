<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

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

    protected static function booted(): void
    {
        static::saving(function (Comunicado $comunicado): void {
            if (blank($comunicado->slug) || ($comunicado->isDirty('titulo') && ! $comunicado->isDirty('slug'))) {
                $baseSlug = Str::slug($comunicado->titulo);
            } elseif ($comunicado->isDirty('slug')) {
                $baseSlug = Str::slug($comunicado->slug);
            } else {
                return;
            }

            $baseSlug = $baseSlug !== '' ? $baseSlug : 'comunicado';
            $slug = $baseSlug;
            $counter = 2;

            // Inclui registos soft-deleted porque a coluna slug tem índice UNIQUE na base de dados
            while (static::withTrashed()
                ->where('slug', $slug)
                ->when($comunicado->exists, fn ($query) => $query->where('id', '!=', $comunicado->id))
                ->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $comunicado->slug = $slug;
        });
    }

    /**
     * Filtra comunicados visíveis para o utilizador autenticado.
     *
     * Admins/gestores veem tudo; utilizadores comuns veem apenas comunicados
     * com estado 'publicado' e visibilidade 'publico', 'interno_geral',
     * direcionada ao seu departamento (ou dos educandos, se encarregado)
     * ou ao seu role (incluindo 'aluno' para encarregados).
     */
    public function scopeVisiveisPara(Builder $query, User $user): Builder
    {
        if ($user->podeGerirComunicacao()) {
            return $query;
        }

        $departamentoIds = [];
        if ($user->departamento_id) {
            $departamentoIds[] = $user->departamento_id;
        }

        $roleNames = $user->getRoleNames()->toArray();

        if ($user->tipo_perfil === 'encarregado') {
            $educandosDepartamentos = $user->educandos()
                ->pluck('departamento_id')
                ->filter()
                ->all();

            $departamentoIds = array_values(array_unique(array_merge($departamentoIds, $educandosDepartamentos)));

            if (! in_array('aluno', $roleNames, true)) {
                $roleNames[] = 'aluno';
            }
        }

        return $query->where('estado', 'publicado')
            ->where(function (Builder $q) use ($departamentoIds, $roleNames) {
                $q->whereIn('tipo_visibilidade', ['publico', 'interno_geral']);

                if (! empty($departamentoIds)) {
                    $q->orWhere(function (Builder $dq) use ($departamentoIds) {
                        $dq->where('tipo_visibilidade', 'departamentos_especificos')
                            ->whereHas('departamentos', function (Builder $rel) use ($departamentoIds) {
                                $rel->whereIn('departamentos.id', $departamentoIds);
                            });
                    });
                }

                if (! empty($roleNames)) {
                    $q->orWhere(function (Builder $rq) use ($roleNames) {
                        $rq->where('tipo_visibilidade', 'roles_especificos')
                            ->whereHas('roles', function (Builder $rel) use ($roleNames) {
                                $rel->whereIn('name', $roleNames);
                            });
                    });
                }
            });
    }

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

    public function departamentos(): BelongsToMany
    {
        return $this->belongsToMany(Departamento::class, 'comunicado_departamento');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(\Spatie\Permission\Models\Role::class, 'comunicado_role');
    }

    public function leituras(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'comunicado_leituras')
                    ->withPivot('lido_em')
                    ->withTimestamps();
    }
}
