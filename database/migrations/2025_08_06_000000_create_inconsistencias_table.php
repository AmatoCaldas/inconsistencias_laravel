<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration para criação da tabela de inconsistências
 * 
 * Esta migration cria a tabela que armazenará todas as inconsistências
 * detectadas nos dados de atendimento da API do Ministério da Saúde.
 * 
 * Estrutura:
 * - Chave estrangeira para registro_atendimento_apis
 * - Campos para categorização e descrição da inconsistência
 * - Campos para rastreamento de correção
 * - Timestamps automáticos
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */
return new class extends Migration {
    /**
     * Executa as migrações
     * 
     * Cria a tabela 'inconsistencias' com todos os campos necessários
     * para armazenar e gerenciar inconsistências detectadas.
     */
    public function up(): void
    {
        Schema::create('inconsistencias', function (Blueprint $table) {
            // === CHAVE PRIMÁRIA ===
            $table->id()->comment('ID único da inconsistência');

            // === RELACIONAMENTO ===
            $table->foreignId('registro_atendimento_api_id')
                ->constrained('registro_atendimento_apis')
                ->onDelete('cascade')
                ->comment('FK para o registro de atendimento relacionado');

            // === CLASSIFICAÇÃO DA INCONSISTÊNCIA ===
            $table->string('tipo_inconsistencia', 50)
                ->comment('Tipo/categoria da inconsistência (campo_obrigatorio, formato_invalido, etc.)');

            $table->string('campo_afetado', 100)
                ->nullable()
                ->comment('Nome do campo que apresenta a inconsistência');

            // === DETALHES DA INCONSISTÊNCIA ===
            $table->text('valor_atual')
                ->nullable()
                ->comment('Valor atual (problemático) encontrado no campo');

            $table->text('valor_esperado')
                ->nullable()
                ->comment('Valor esperado ou formato correto para o campo');

            $table->text('descricao')
                ->comment('Descrição detalhada da inconsistência detectada');

            // === CORREÇÃO ===
            $table->string('url_correcao', 500)
                ->nullable()
                ->comment('URL para correção da inconsistência no sistema origem');

            $table->enum('status', ['pendente', 'corrigida', 'ignorada'])
                ->default('pendente')
                ->comment('Status atual da inconsistência');

            // === TIMESTAMPS DE CONTROLE ===
            $table->timestamp('detectada_em')
                ->useCurrent()
                ->comment('Data e hora de detecção da inconsistência');

            $table->timestamp('corrigida_em')
                ->nullable()
                ->comment('Data e hora de correção da inconsistência');

            // === TIMESTAMPS AUTOMÁTICOS ===
            $table->timestamps(); // created_at e updated_at

            // === ÍNDICES PARA PERFORMANCE ===
            $table->index(['status', 'detectada_em'], 'idx_inconsistencias_status_data');
            $table->index('tipo_inconsistencia', 'idx_inconsistencias_tipo');
            $table->index('campo_afetado', 'idx_inconsistencias_campo');
            $table->index('detectada_em', 'idx_inconsistencias_detectada_em');
        });
    }

    /**
     * Reverte as migrações
     * 
     * Remove a tabela 'inconsistencias' se ela existir.
     */
    public function down(): void
    {
        Schema::dropIfExists('inconsistencias');
    }
};
