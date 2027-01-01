<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'slug',
        'descricao',
    ];

    protected static function booted(): void
    {
        static::saving(function (Categoria $categoria): void {
            if (blank($categoria->slug) || ($categoria->isDirty('nome') && ! $categoria->isDirty('slug'))) {
                $baseSlug = Str::slug($categoria->nome);
            } elseif ($categoria->isDirty('slug')) {
                $baseSlug = Str::slug($categoria->slug);
            } else {
                return;
            }

            $baseSlug = $baseSlug !== '' ? $baseSlug : 'categoria';
            $slug = $baseSlug;
            $counter = 2;

            while (static::query()
                ->where('slug', $slug)
                ->when($categoria->exists, fn ($query) => $query->where('id', '!=', $categoria->id))
                ->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $categoria->slug = $slug;
        });
    }

    public function comunicados(): HasMany
    {
        return $this->hasMany(Comunicado::class);
    }
}
