<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'sigla',
    ];

    public function comunicados(): BelongsToMany
    {
        return $this->belongsToMany(Comunicado::class, 'comunicado_departamento');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
