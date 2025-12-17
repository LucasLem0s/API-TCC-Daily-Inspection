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
        Schema::create('solicitacao_amizades', function (Blueprint $table) {
            $table->id();

            // Quem enviou a solicitação
            $table->unsignedBigInteger('id_remetente');
            $table->string('tipo_remetente');

            // Quem recebeu a solicitação
            $table->unsignedBigInteger('id_destinatario');
            $table->string('tipo_destinatario');

            // Status
            $table->enum('status', ['pendente', 'aceita', 'rejeitada'])->default('pendente');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitacao_amizades');
    }
};
