interface CountryName {
    common: string;
    official: string;
}

interface CountryCurrency {
    name: string;
    symbol: string;
}

export interface Country {
    name: CountryName;
    currencies: CountryCurrency[];
    population: number;
    area: number;
    flag: string;
    capital: string;
    region: string;
    subregion: string;
}