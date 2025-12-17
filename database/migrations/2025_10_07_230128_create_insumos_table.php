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
        Schema::create('insumos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo');
            $table->string('nome');
            $table->decimal('valor_unitario', 10, 2);
            $table->text('descricao');
            $table->string('fornecedor');
            $table->foreignId('id_uni_medida')->nullable()->constrained('uni_medidas')->onDelete('set null');
            $table->foreignId('id_cat_insumo')->nullable()->constrained('cat_insumos')->onDelete('set null');
            $table->foreignId('id_engenheiro')->nullable()->constrained('engenheiros')->onDelete('set null');
            $table->foreignId('id_fornecedor')->nullable()->constrained('fornecedores')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insumos');
    }
};
