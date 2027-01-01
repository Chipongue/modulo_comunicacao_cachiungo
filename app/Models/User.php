<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo_perfil',
        'departamento_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function comunicadosLidos()
    {
        return $this->belongsToMany(Comunicado::class, 'comunicado_leituras')
                    ->withPivot('lido_em')
                    ->withTimestamps();
    }

    public function educandos()
    {
        return $this->belongsToMany(User::class, 'encarregado_aluno', 'encarregado_id', 'aluno_id');
    }

    public function encarregados()
    {
        return $this->belongsToMany(User::class, 'encarregado_aluno', 'aluno_id', 'encarregado_id');
    }

    public function mensagensEnviadas()
    {
        return $this->hasMany(Mensagem::class, 'remetente_id');
    }

    public function mensagensRecebidas()
    {
        return $this->hasMany(Mensagem::class, 'destinatario_id');
    }

    /**
     * Identifica administradores e gestores autorizados a gerir a comunicação institucional.
     *
     * Valores de tipo_perfil na tabela users: 'aluno', 'encarregado', 'funcionario'.
     */
    public function podeGerirComunicacao(): bool
    {
        return $this->hasAnyRole(['admin', 'director'])
            || ($this->tipo_perfil === 'funcionario' && ! $this->hasAnyRole(['professor', 'aluno', 'encarregado']));
    }
}
