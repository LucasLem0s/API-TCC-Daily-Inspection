<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mapeamentos', function (Blueprint $table) {
            $table->id();
            $table->json('facilidades');
            $table->json('infraestrutura');
            $table->text('observacoes')->nullable();
            $table->foreignId('id_condominio')
                ->constrained('condominios')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mapeamentos');
    }
};
