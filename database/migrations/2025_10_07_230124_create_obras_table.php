<?php

use App\Enums\StatusObras;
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
        Schema::create('obras', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('descricao');
            $table->decimal('valor_total',10,2);
            $table->decimal('valor_gasto',10,2);
            $table->date('data_inicio');
            $table->date('data_termino');
            $table->enum(
                'status', array_column(
                    StatusObras::cases(), 
                    'value'
                )
            )->default(StatusObras::INICIADO->value);
            $table->string('responsavel');
            $table->foreignId('id_condominio')
                ->constrained('condominios')
                ->cascadeOnDelete();
            $table->foreignId('id_engenheiro')->nullable()->constrained('engenheiros')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obras');
    }
};
