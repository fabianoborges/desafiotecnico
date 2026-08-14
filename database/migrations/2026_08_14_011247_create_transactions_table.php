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
        Schema::create('transactions', function (Blueprint $table) {
        $table->id(); // ID automático
        $table->foreignId('user_id')->constrained(); // Usuário criador
        $table->decimal('valor', 10, 2); // Valor em reais
        $table->string('cpf'); // CPF do portador
        $table->string('documento')->nullable(); // Caminho do arquivo/comprovante
        $table->enum('status', ['Em processamento', 'Aprovada', 'Negada'])->default('Em processamento');
        $table->softDeletes(); // O Soft Delete (Exclusão suave) pedido no desafio
        $table->timestamps(); // Cria as colunas created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
