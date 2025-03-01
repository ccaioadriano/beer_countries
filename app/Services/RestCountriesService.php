<?php

namespace App\Services;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;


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


        if(isset($filters['lang'])){
            $response = Http::retry(5, 300)->get($this->baseUrl . '/lang/'. $filters['lang'])->throw()->json();
        }

        if(isset($filters['region'])){
            $response = Http::retry(5, 300)->get($this->baseUrl . '/region/'. $filters['region'])->throw()->json();
        }

        dd($response);

        //exportar para csv ou excel os paises fitrados
    }

}