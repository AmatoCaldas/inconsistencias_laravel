<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registro_atendimento_apis', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->bigInteger('co_atendimento')->unique()->comment('ID único do atendimento na API do Ministério'); // ID da API, com índice único
            $table->string('unidade')->nullable();
            $table->date('dt_atendimento')->nullable();
            $table->string('no_profissional_atendimento')->nullable();
            $table->string('st_primeiro_atendimento')->nullable();
            $table->string('no_civil')->nullable();
            $table->string('no_social')->nullable(); // Pode ser nulo
            $table->string('no_mae')->nullable();
            $table->date('dt_nascimento')->nullable();
            $table->string('cpf', 11)->nullable(); // CPF com 11 dígitos, único, pode ser nulo
            $table->string('pais_nacionalidade')->nullable();
            $table->string('uf_residencia')->nullable();
            $table->string('st_autoriza_contato')->nullable();
            $table->string('raca')->nullable();
            $table->string('escolaridade')->nullable();
            $table->string('genero')->nullable();
            $table->string('orgao_genital')->nullable();
            $table->string('ds_orientacao_sexual')->nullable();
            $table->json('motivos_procura')->nullable(); // Tipo JSON para arrays
            $table->string('st_situacao_rua')->nullable();
            $table->string('st_liberdade')->nullable();
            $table->string('st_relacao_sexual')->nullable();
            $table->json('parceria_sexual')->nullable();
            $table->string('st_gestante')->nullable();
            $table->string('sexo_dinheiro')->nullable();
            $table->string('trabalhador_sexo')->nullable();
            $table->json('tipo_relacao_sexual')->nullable();
            $table->json('tipo_exposicao_risco')->nullable();
            $table->string('uso_droga')->nullable();
            $table->json('tipo_substancias')->nullable();
            $table->string('st_instrumento')->nullable();
            $table->json('tipo_instrumento')->nullable();
            $table->string('st_dose_alcool')->nullable();
            $table->string('st_uso_anabolizante')->nullable();
            $table->string('st_uso_hormonio')->nullable();
            $table->string('st_uso_silicone')->nullable();
            $table->string('st_interfere_impede')->nullable();
            $table->string('st_sintoma_ist')->nullable();
            $table->json('sintoma_ist')->nullable();
            $table->string('st_diagnostico_ist')->nullable();
            $table->json('diagnostico_ist')->nullable();
            $table->string('st_tratamento')->nullable();
            $table->json('tratamento_tipo_ist')->nullable();
            $table->string('st_vacina_hepatite')->nullable();
            $table->string('st_teste_hiv')->nullable();
            $table->string('tp_resultado_hiv')->nullable();
            $table->string('st_tratamento_hiv')->nullable();
            $table->string('tp_hiv_inicial_tr')->nullable();
            $table->string('tp_hiv_inicial_fluido_oral')->nullable();
            $table->string('tp_hiv_complementar_teste_rapido')->nullable();
            $table->string('tp_hiv_complementar_laboratorial')->nullable();
            $table->date('dt_hiv_complementar_laboratorial')->nullable();
            $table->string('ds_hiv_complementar_laboratorial')->nullable();
            $table->string('st_exame_cd4_hiv')->nullable();
            $table->string('st_exame_cv_hiv')->nullable();
            $table->string('st_encaminhado_hiv')->nullable();
            $table->string('st_primeira_consulta_hiv')->nullable();
            $table->string('st_inicio_tratamento_hiv')->nullable();
            $table->string('tp_hepatite_b_teste_rapido_hbsag')->nullable();
            $table->string('tp_hepatite_c_teste_rapido')->nullable();
            $table->string('tp_sifilis_teste_rapido')->nullable();
            $table->string('tp_interpretacao_resultado')->nullable();
            $table->string('tp_laboratorial_nao_treponemico')->nullable();
            $table->json('seguimentos')->nullable();
            $table->string('populacao_chave')->nullable();

            $table->timestamp('api_last_updated_at')->nullable()->comment('Data da última atualização na API, se disponível'); // Campo para controle de atualização
            $table->timestamps(); // Adds created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registro_atendimento_apis');
    }
};