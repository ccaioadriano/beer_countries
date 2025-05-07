<?php

namespace App\Jobs;

use App\Events\ReportCountriesCreated;
use App\Exports\CountriesExport;
use App\Models\ExportCountryHistory;
use App\Models\User;
use App\Services\RestCountriesService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ExportCountries implements ShouldQueue
{
    use Queueable;

    protected $filters;
    protected $restCountriesService;

    public $tries = 5;

    protected User $user;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user, array $filters, RestCountriesService $restCountriesService = new RestCountriesService)
    {
        $this->filters = $filters;
        $this->restCountriesService = $restCountriesService;
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        try {
            Log::info('Iniciando exportação de países.', ['filters' => $this->filters]);

            // Busca os países pela API
            $response = $this->restCountriesService->getCountries();

            // Aplica os filtros corretamente
            if (isset($this->filters['lang'])) {
                Log::info('Filtrando por idioma.', ['lang' => $this->filters['lang']]);
                $response = $this->restCountriesService->getCountriesByLanguage($this->filters['lang'])->items();
            }

            if (isset($this->filters['region'])) {
                Log::info('Filtrando por região.', ['region' => $this->filters['region']]);
                $response = $this->restCountriesService->getCountriesByRegion($this->filters['region'])->items();
            }

            if (isset($this->filters['currency'])) {
                Log::info('Filtrando por moeda.', ['currency' => $this->filters['currency']]);
                $response = $this->restCountriesService->getCountriesByCurrency($this->filters['currency'])->items();
            }

            // Nome do arquivo no S3
            $fileName = 'countries_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

            // Transforma os dados para exportação
            $formattedData = collect($response)->map(function ($item) {
                return [
                    'name' => $item['name']['common'] ?? null,
                    'capital' => $item['capital'] ?? null,
                    'population' => $item['population'] ?? null,
                    'area' => $item['area'] ?? null,
                    'region' => $item['region'] ?? null,
                    'currencies' => $item['currencies'] ?? null,
                ];
            });

            Log::info('Dados formatados para exportação.', ['total_countries' => $formattedData->count()]);

            // Armazena no S3
            Excel::store(new CountriesExport($formattedData), $fileName, 's3');


            if (
                $this->user->reports()->updateOrCreate([
                    'url_file' => Storage::disk('s3')->url($fileName)
                ])
            ) {
                event(new ReportCountriesCreated($fileName, $this->user));
                Log::info('Arquivo salvo com sucesso no S3.', ['file' => $fileName]);
            }


        } catch (\Throwable $e) {
            // Log de erro com detalhes da exceção
            Log::error('Erro durante a exportação de países.', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e; // Repassa a exceção para o sistema de filas do Laravel
        }
    }
}
