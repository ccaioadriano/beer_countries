<?php

namespace App\Services;
use App\Exports\CountriesExport;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Facades\Excel;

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

        Excel::store(new CountriesExport(collect($response)->map(function ($item) {
            return [
                'name' => $item['name']['common'] ?? null,
                'capital' => $item['capital'] ?? null,
                'population' => $item['population'] ?? null,
                'area' => $item['area'] ?? null,
                'region' => $item['region'] ?? null,
                'currencies' =>  $item['currencies'] ?? null,
            ];
        })), 'countries.xlsx', 's3');
    }

}