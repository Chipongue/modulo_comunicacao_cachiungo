<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comunicado_leituras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comunicado_id')->constrained('comunicados')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('lido_em');
            $table->timestamps();
            
            $table->unique(['comunicado_id', 'user_id']); // Um user só lê um comunicado uma vez (para tracking de primeira leitura)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comunicado_leituras');
    }
};
