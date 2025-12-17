<?php

use App\Enums\PrioridadeSolicitacoes;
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
        Schema::create('solicitacoes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('local');
            $table->enum(
                'prioridade', array_column(
                    PrioridadeSolicitacoes::cases(), 
                    'value'
                )
            )->default(PrioridadeSolicitacoes::BAIXA->value);
            $table->string('categoria');
            $table->string('descricao');
            $table->date('data_solicitacao');
            $table->date('data_resposta');
            $table->foreignId('id_cat_solicitacoes')->nullable()->constrained('cat_solicitacoes')->onDelete('set null');
            $table->foreignId('id_condominio')->nullable()->constrained('condominios')->onDelete('set null');
            $table->foreignId('id_sindico')->nullable()->constrained('sindicos')->onDelete('set null');
            $table->foreignId('id_engenheiro')->nullable()->constrained('engenheiros')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitacoes');
    }
};
