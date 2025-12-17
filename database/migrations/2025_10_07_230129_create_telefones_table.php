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
        Schema::create('telefones', function (Blueprint $table) {
            $table->id();
            $table->string('numero',11);
            $table->foreignId('id_sindico')->nullable()->contrained('sindicos')->onDelete('set null');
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
        Schema::dropIfExists('telefones');
    }
};
