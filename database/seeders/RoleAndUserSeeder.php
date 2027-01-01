<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // Limpar cache de permissões do Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Criar Roles (Perfis)
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleDirector = Role::firstOrCreate(['name' => 'director']);
        $roleTeacher = Role::firstOrCreate(['name' => 'professor']);
        $roleStudent = Role::firstOrCreate(['name' => 'aluno']);
        $roleParent = Role::firstOrCreate(['name' => 'encarregado']);

        // 2. Criar Utilizadores de Teste
        
        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@cachiungo.ao'],
            [
                'name' => 'Administrador Geral',
                'password' => Hash::make('password123'),
                'tipo_perfil' => 'funcionario'
            ]
        );
        $admin->assignRole($roleAdmin);

        // Director
        $director = User::firstOrCreate(
            ['email' => 'director@cachiungo.ao'],
            [
                'name' => 'Director do Departamento',
                'password' => Hash::make('password123'),
                'tipo_perfil' => 'funcionario'
            ]
        );
        $director->assignRole($roleDirector);

        // Aluno
        $aluno = User::firstOrCreate(
            ['email' => 'aluno@cachiungo.ao'],
            [
                'name' => 'Estudante Exemplo',
                'password' => Hash::make('password123'),
                'tipo_perfil' => 'aluno'
            ]
        );
        $aluno->assignRole($roleStudent);

        // Encarregado
        $encarregado = User::firstOrCreate(
            ['email' => 'encarregado@cachiungo.ao'],
            [
                'name' => 'Pai do Estudante',
                'password' => Hash::make('password123'),
                'tipo_perfil' => 'encarregado'
            ]
        );
        $encarregado->assignRole($roleParent);

        // Vincular Encarregado ao Aluno
        if (!$encarregado->educandos()->where('aluno_id', $aluno->id)->exists()) {
            $encarregado->educandos()->attach($aluno->id);
        }

        // Criar mensagem inicial se não houver
        if (\App\Models\Mensagem::count() === 0) {
            \App\Models\Mensagem::create([
                'remetente_id' => $encarregado->id,
                'destinatario_id' => $admin->id,
                'conteudo' => 'Olá! Gostaria de saber como consultar as faltas do meu educando.',
            ]);
            
            \App\Models\Mensagem::create([
                'remetente_id' => $admin->id,
                'destinatario_id' => $encarregado->id,
                'conteudo' => 'Boa tarde! Pode verificar essa informação através do portal principal do município, na secção académica.',
            ]);
        }
    }
}
