<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportCountryRequest;
use App\Services\RestCountriesService;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index(Request $request, RestCountriesService $countryService)
    {
        $countries = $countryService->getCountries();

        if ($request->has('currency')) {
            $countries = $countryService->getCountriesByCurrency($request->currency);
        }

        return $countries;
    }

    public function export(ExportCountryRequest $request, RestCountriesService $countryService)
    {
        $filters = $request->validated();
        
        $countryService->exportCountries($filters);
    }
}
