<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\StatusFuncionarios;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->integer('valor_hora');
            $table->integer('hora_trabalhada');
            $table->enum(
                'status', array_column(
                    StatusFuncionarios::cases(), 
                    'value'
                )
            )->default(StatusFuncionarios::ATIVO->value);
            $table->foreignId('id_funcao')->nullable()->constrained('funcoes')->onDelete('set null');
            $table->foreignId('id_especialidade')->nullable()->constrained('especialidades')->onDelete('set null');
            $table->foreignId('id_obra')->nullable()->constrained('obras')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionarios');
    }
};
