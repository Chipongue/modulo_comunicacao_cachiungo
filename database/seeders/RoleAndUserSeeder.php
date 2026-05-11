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
        $roleAdmin = Role::create(['name' => 'admin']);
        $roleDirector = Role::create(['name' => 'director']);
        $roleTeacher = Role::create(['name' => 'professor']);
        $roleStudent = Role::create(['name' => 'aluno']);
        $roleParent = Role::create(['name' => 'encarregado']);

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
    }
}
