<?php

namespace App\Services;
use App\Events\ReportCountriesCreated;
use App\Exports\CountriesExport;
use App\Models\ExportCountryHistory;
use Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Storage;

class RestCountriesService
{

    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.restCountries.baseUrl');
    }

    public function getCountries()
    {

        $response = Http::retry(5, 300)->get($this->baseUrl . '/all')->throw()->json();

        $perPage = 10;
        $page = request()->query('page', 1);
        $offset = ($page - 1) * $perPage;

        // Cria a coleção paginada
        $paginatedCountries = new LengthAwarePaginator(
            array_slice($response, $offset, $perPage),
            count($response),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return $paginatedCountries;
    }

    public function getCountriesByCurrency($currency)
    {

        $response = Http::retry(5, 300)->get($this->baseUrl . '/currency/' . $currency)->throw()->json();

        return $response;
    }

    public function exportCountries($filters)
    {
        $response = Http::retry(5, 300)->get($this->baseUrl . '/all')->throw()->json();

        if (isset($filters['lang'])) {
            $response = Http::retry(5, 300)->get($this->baseUrl . '/lang/' . $filters['lang'])->throw()->json();
        }

        if (isset($filters['region'])) {
            $response = Http::retry(5, 300)->get($this->baseUrl . '/region/' . $filters['region'])->throw()->json();
        }

        try {
            $this->exportToExcel($response);
            $historyData = ExportCountryHistory::createOrFirst([
                'url_file' => Storage::disk('s3')->url('countries.xlsx'),
                'user_id' => auth()->id()
            ]);

            //dd($historyData);

            if(!$historyData->exists()){
                //criar um evento para mandar por email que algo inesperado aconteceu ao salvar o arquivo
            }

            // criar um evento para mandar por email que o arquivo foi salvo com sucesso
            event(new ReportCountriesCreated(Storage::disk('s3')->url('countries.xlsx'), Auth::user()));

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }


    private function exportToExcel($data)
    {
        $fileName = 'countries.xlsx';
        $isExported = Excel::store(new CountriesExport(collect($data)->map(function ($item) {
            return [
                'name' => $item['name']['common'] ?? null,
                'capital' => $item['capital'] ?? null,
                'population' => $item['population'] ?? null,
                'area' => $item['area'] ?? null,
                'region' => $item['region'] ?? null,
                'currencies' => $item['currencies'] ?? null,
            ];
        })), $fileName, 's3');

        if(!$isExported){
            throw new \Exception('Erro ao exportar o arquivo');
        }
    }
}