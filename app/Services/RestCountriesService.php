<?php

namespace App\Services;
use App\Jobs\ExportCountries;
use App\Jobs\SendEmailNotification;
use App\Models\ExportCountryHistory;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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

    public function getCountriesByRegion($region)
    {
        $response = Http::retry(5, 300)->get($this->baseUrl . '/region/' . $region)->throw()->json();

        $perPage = 10;
        $page = request()->query('page', 1);
        $offset = ($page - 1) * $perPage;

        $paginatedCountries = new LengthAwarePaginator(
            array_slice($response, $offset, $perPage),
            count($response),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return $paginatedCountries;
    }

    public function getCountriesByLanguage($lang)
    {
        $response = Http::retry(5, 300)->get($this->baseUrl . '/lang/' . $lang)->throw()->json();

        $perPage = 10;
        $page = request()->query('page', 1);
        $offset = ($page - 1) * $perPage;

        $paginatedCountries = new LengthAwarePaginator(
            array_slice($response, $offset, $perPage),
            count($response),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return $paginatedCountries;
    }

    public function exportCountries($filters)
    {
        try {
            $user = User::find(Auth::id());

            ExportCountries::withChain([
                new SendEmailNotification($user, 'countries.xlsx'),
            ])->dispatch($user,$filters);

        } catch (\Throwable $e) {
            Log::error('Erro ao exportar países: ' . $e->getMessage());
            throw new \Exception('Falha ao exportar países. Tente novamente mais tarde.');
        }
    }
}