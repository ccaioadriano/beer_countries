<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportCountryRequest;
use App\Services\RestCountriesService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Log;

class CountryController extends Controller
{
    public function index(Request $request, RestCountriesService $countryService)
    {
        $countries = $countryService->getCountries();

        if ($request->has('currency')) {
            $countries = $countryService->getCountriesByCurrency($request->currency);
        }

        return Inertia::render('countries/Index', ['countries' => $countries, 'filters' => $request->all()]);
    }

    public function export(ExportCountryRequest $request, RestCountriesService $countryService)
    {
        $filters = $request->validated();



        try {
            $countryService->exportCountries($filters);
        } catch (\Exception $e) {
            Log::error('Erro ao exportar os países: ' . $e->getMessage());
            return response()->json(['message' => 'Erro ao exportar os países'], 500);
        }

        return response()->json(['message' => 'Exportação iniciada. Você receberá um email quando o arquivo estiver pronto.'], 202);
    }
}
