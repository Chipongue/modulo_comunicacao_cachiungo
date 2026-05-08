<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comunicado_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comunicado_id')->constrained('comunicados')->cascadeOnDelete();
            $table->unsignedBigInteger('role_id'); // Without constrained() so it works regardless of Spatie's timing
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comunicado_role');
    }
};
