<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CountriesExport implements FromCollection, WithHeadings
{
    
    public function __construct(private Collection $countries)
    {
    }

    public function headings(): array
    {
        return [
            'Name',
            'Capital',
            'Population',
            'Area',
            'Region',
            'Currencies',
        ];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->countries;
    }
}
