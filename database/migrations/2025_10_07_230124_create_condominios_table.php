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
        Schema::create('condominios', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('cnpj', 18)->unique();
            $table->string('tipo', 11);
            $table->integer('ano_construcao');
            $table->integer('total_torres');
            $table->integer('total_andares');
            $table->integer('area_total');
            $table->string('construtora');
            $table->string('arquiteto');
            $table->foreignId('id_endereco')->nullable()->constrained('enderecos')->cascadeOnDelete();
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
        Schema::dropIfExists('condominios');
    }
};
