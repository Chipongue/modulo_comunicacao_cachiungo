<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('tipo_perfil')->default('funcionario')->after('email')->comment('aluno, encarregado, funcionario');
            $table->foreignId('departamento_id')->nullable()->after('tipo_perfil')->constrained('departamentos')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['departamento_id']);
            $table->dropColumn(['tipo_perfil', 'departamento_id']);
        });
    }
};
