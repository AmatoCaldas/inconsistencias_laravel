<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MinisterioApiService; // Importe o serviço
use App\Models\RegistroAtendimentoApi; // Importe seu modelo
use Carbon\Carbon;

class FetchMinisterioData extends Command
{
    protected $signature = 'app:fetch-ministerio-data {--start_date=} {--end_date=}';
    protected $description = 'Coleta dados de atendimento da API do Ministério por período e os salva no banco.';

    private MinisterioApiService $apiService;

    // Injeção de dependência: O Laravel automaticamente resolverá MinisterioApiService
    public function __construct(MinisterioApiService $apiService)
    {
        parent::__construct();
        $this->apiService = $apiService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 1. Definição das Datas
        $startDate = $this->option('start_date') ? Carbon::parse($this->option('start_date')) : Carbon::yesterday();
        $endDate = $this->option('end_date') ? Carbon::parse($this->option('end_date')) : Carbon::now();

        $this->info("Iniciando coleta de dados da API do Ministério de {$startDate->format('Y-m-d')} até {$endDate->format('Y-m-d')}.");

        try {
            // 2. Coletar e processar dados da API usando o serviço
            $recordsToSave = $this->apiService->fetchDataForPeriod($startDate->format('Y-m-d'), $endDate->format('Y-m-d'));

            if (empty($recordsToSave)) {
                $this->info('Nenhum dado válido para salvar no banco de dados para o período especificado.');
                return Command::SUCCESS;
            }

            $this->info(count($recordsToSave) . ' registros preparados para serem salvos.');

            // 3. Salvar os dados no banco de dados
            $importedCount = 0;
            $updatedCount = 0;

            foreach ($recordsToSave as $record) {
                // Validação mínima: Garante que 'co_atendimento' existe para updateOrCreate
                if (empty($record['co_atendimento'])) {
                    $this->warn("Registro ignorado durante o salvamento: 'co_atendimento' não encontrado. Dados: " . json_encode($record));
                    continue;
                }

                $registro = RegistroAtendimentoApi::updateOrCreate(
                    ['co_atendimento' => $record['co_atendimento']],
                    $record
                );

                if ($registro->wasRecentlyCreated) {
                    $importedCount++;
                } elseif ($registro->wasChanged()) {
                    $updatedCount++;
                }
            }

            $this->info("Importação concluída. Registros importados: {$importedCount}, Registros atualizados: {$updatedCount}.");

        } catch (\Exception $e) {
            $this->error('Ocorreu um erro durante a coleta ou salvamento: ' . $e->getMessage());
            $this->error('Linha: ' . $e->getLine() . ' no arquivo: ' . $e->getFile());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}