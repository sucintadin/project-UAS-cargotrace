<?php

namespace App\Services;

class WorldCurrencyCatalog
{
    /**
     * Comprehensive ISO-4217 world currency catalog with country labels & USD reference cross-rates.
     *
     * @return array<string, array{name: string, country: string, usd_rate: float}>
     */
    public static function all(): array
    {
        return [
            'USD' => ['name' => 'US Dollar', 'country' => 'Amerika Serikat', 'usd_rate' => 1.0],
            'IDR' => ['name' => 'Indonesian Rupiah', 'country' => 'Indonesia', 'usd_rate' => 15850.0],
            'EUR' => ['name' => 'Euro', 'country' => 'Zona Euro (Eropa)', 'usd_rate' => 0.92],
            'SGD' => ['name' => 'Singapore Dollar', 'country' => 'Singapura', 'usd_rate' => 1.34],
            'JPY' => ['name' => 'Japanese Yen', 'country' => 'Jepang', 'usd_rate' => 151.4],
            'GBP' => ['name' => 'British Pound Sterling', 'country' => 'Inggris (UK)', 'usd_rate' => 0.79],
            'CNY' => ['name' => 'Chinese Yuan Renminbi', 'country' => 'Tiongkok (China)', 'usd_rate' => 7.24],
            'AUD' => ['name' => 'Australian Dollar', 'country' => 'Australia', 'usd_rate' => 1.53],
            'MYR' => ['name' => 'Malaysian Ringgit', 'country' => 'Malaysia', 'usd_rate' => 4.46],
            'KRW' => ['name' => 'South Korean Won', 'country' => 'Korea Selatan', 'usd_rate' => 1395.0],
            'THB' => ['name' => 'Thai Baht', 'country' => 'Thailand', 'usd_rate' => 34.5],
            'SAR' => ['name' => 'Saudi Riyal', 'country' => 'Arab Saudi', 'usd_rate' => 3.75],
            'AED' => ['name' => 'UAE Dirham', 'country' => 'Uni Emirat Arab', 'usd_rate' => 3.6725],
            'AFN' => ['name' => 'Afghan Afghani', 'country' => 'Afganistan', 'usd_rate' => 68.5],
            'ALL' => ['name' => 'Albanian Lek', 'country' => 'Albania', 'usd_rate' => 92.8],
            'AMD' => ['name' => 'Armenian Dram', 'country' => 'Armenia', 'usd_rate' => 388.0],
            'ANG' => ['name' => 'Netherlands Antillean Guilder', 'country' => 'Curacao & Sint Maarten', 'usd_rate' => 1.79],
            'AOA' => ['name' => 'Angolan Kwanza', 'country' => 'Angola', 'usd_rate' => 912.0],
            'ARS' => ['name' => 'Argentine Peso', 'country' => 'Argentina', 'usd_rate' => 1015.0],
            'AWG' => ['name' => 'Aruban Florin', 'country' => 'Aruba', 'usd_rate' => 1.79],
            'AZN' => ['name' => 'Azerbaijani Manat', 'country' => 'Azerbaijan', 'usd_rate' => 1.7],
            'BAM' => ['name' => 'Bosnia-Herzegovina Mark', 'country' => 'Bosnia & Herzegovina', 'usd_rate' => 1.8],
            'BBD' => ['name' => 'Barbadian Dollar', 'country' => 'Barbados', 'usd_rate' => 2.0],
            'BDT' => ['name' => 'Bangladeshi Taka', 'country' => 'Bangladesh', 'usd_rate' => 119.5],
            'BGN' => ['name' => 'Bulgarian Lev', 'country' => 'Bulgaria', 'usd_rate' => 1.8],
            'BHD' => ['name' => 'Bahraini Dinar', 'country' => 'Bahrain', 'usd_rate' => 0.376],
            'BIF' => ['name' => 'Burundian Franc', 'country' => 'Burundi', 'usd_rate' => 2950.0],
            'BMD' => ['name' => 'Bermudian Dollar', 'country' => 'Bermuda', 'usd_rate' => 1.0],
            'BND' => ['name' => 'Brunei Dollar', 'country' => 'Brunei Darussalam', 'usd_rate' => 1.34],
            'BOB' => ['name' => 'Bolivian Boliviano', 'country' => 'Bolivia', 'usd_rate' => 6.91],
            'BRL' => ['name' => 'Brazilian Real', 'country' => 'Brasil', 'usd_rate' => 6.02],
            'BSD' => ['name' => 'Bahamian Dollar', 'country' => 'Bahama', 'usd_rate' => 1.0],
            'BTN' => ['name' => 'Bhutanese Ngultrum', 'country' => 'Bhutan', 'usd_rate' => 84.5],
            'BWP' => ['name' => 'Botswana Pula', 'country' => 'Botswana', 'usd_rate' => 13.7],
            'BYN' => ['name' => 'Belarusian Ruble', 'country' => 'Belarus', 'usd_rate' => 3.27],
            'BZD' => ['name' => 'Belize Dollar', 'country' => 'Belize', 'usd_rate' => 2.0],
            'CAD' => ['name' => 'Canadian Dollar', 'country' => 'Kanada', 'usd_rate' => 1.4],
            'CDF' => ['name' => 'Congolese Franc', 'country' => 'Republik Demokratik Kongo', 'usd_rate' => 2845.0],
            'CHF' => ['name' => 'Swiss Franc', 'country' => 'Swiss', 'usd_rate' => 0.88],
            'CLP' => ['name' => 'Chilean Peso', 'country' => 'Chili', 'usd_rate' => 975.0],
            'COP' => ['name' => 'Colombian Peso', 'country' => 'Kolombia', 'usd_rate' => 4410.0],
            'CRC' => ['name' => 'Costa Rican Colon', 'country' => 'Kosta Rika', 'usd_rate' => 508.0],
            'CUP' => ['name' => 'Cuban Peso', 'country' => 'Kuba', 'usd_rate' => 24.0],
            'CVE' => ['name' => 'Cape Verdean Escudo', 'country' => 'Tanjung Verde', 'usd_rate' => 101.4],
            'CZK' => ['name' => 'Czech Koruna', 'country' => 'Ceko', 'usd_rate' => 23.2],
            'DJF' => ['name' => 'Djiboutian Franc', 'country' => 'Djibouti', 'usd_rate' => 177.7],
            'DKK' => ['name' => 'Danish Krone', 'country' => 'Denmark', 'usd_rate' => 6.87],
            'DOP' => ['name' => 'Dominican Peso', 'country' => 'Republik Dominika', 'usd_rate' => 60.4],
            'DZD' => ['name' => 'Algerian Dinar', 'country' => 'Aljazair', 'usd_rate' => 134.2],
            'EGP' => ['name' => 'Egyptian Pound', 'country' => 'Mesir', 'usd_rate' => 49.6],
            'ERN' => ['name' => 'Eritrean Nakfa', 'country' => 'Eritrea', 'usd_rate' => 15.0],
            'ETB' => ['name' => 'Ethiopian Birr', 'country' => 'Etiopia', 'usd_rate' => 126.0],
            'FJD' => ['name' => 'Fijian Dollar', 'country' => 'Fiji', 'usd_rate' => 2.27],
            'FKP' => ['name' => 'Falkland Islands Pound', 'country' => 'Kepulauan Falkland', 'usd_rate' => 0.79],
            'FOK' => ['name' => 'Faroese Krona', 'country' => 'Kepulauan Faroe', 'usd_rate' => 6.87],
            'GEL' => ['name' => 'Georgian Lari', 'country' => 'Georgia', 'usd_rate' => 2.75],
            'GGP' => ['name' => 'Guernsey Pound', 'country' => 'Guernsey', 'usd_rate' => 0.79],
            'GHS' => ['name' => 'Ghanaian Cedi', 'country' => 'Ghana', 'usd_rate' => 15.4],
            'GIP' => ['name' => 'Gibraltar Pound', 'country' => 'Gibraltar', 'usd_rate' => 0.79],
            'GMD' => ['name' => 'Gambian Dalasi', 'country' => 'Gambia', 'usd_rate' => 71.0],
            'GNF' => ['name' => 'Guinean Franc', 'country' => 'Guinea', 'usd_rate' => 8600.0],
            'GTQ' => ['name' => 'Guatemalan Quetzal', 'country' => 'Guatemala', 'usd_rate' => 7.72],
            'GYD' => ['name' => 'Guyanaese Dollar', 'country' => 'Guyana', 'usd_rate' => 209.0],
            'HKD' => ['name' => 'Hong Kong Dollar', 'country' => 'Hong Kong', 'usd_rate' => 7.78],
            'HNL' => ['name' => 'Honduran Lempira', 'country' => 'Honduras', 'usd_rate' => 25.3],
            'HRK' => ['name' => 'Croatian Kuna (Legacy)', 'country' => 'Kroasia', 'usd_rate' => 6.93],
            'HTG' => ['name' => 'Haitian Gourde', 'country' => 'Haiti', 'usd_rate' => 131.0],
            'HUF' => ['name' => 'Hungarian Forint', 'country' => 'Hungaria', 'usd_rate' => 381.0],
            'ILS' => ['name' => 'Israeli New Shekel', 'country' => 'Israel', 'usd_rate' => 3.63],
            'IMP' => ['name' => 'Manx Pound', 'country' => 'Isle of Man', 'usd_rate' => 0.79],
            'INR' => ['name' => 'Indian Rupee', 'country' => 'India', 'usd_rate' => 84.5],
            'IQD' => ['name' => 'Iraqi Dinar', 'country' => 'Irak', 'usd_rate' => 1310.0],
            'IRR' => ['name' => 'Iranian Rial', 'country' => 'Iran', 'usd_rate' => 42000.0],
            'ISK' => ['name' => 'Icelandic Krona', 'country' => 'Islandia', 'usd_rate' => 138.0],
            'JEP' => ['name' => 'Jersey Pound', 'country' => 'Jersey', 'usd_rate' => 0.79],
            'JMD' => ['name' => 'Jamaican Dollar', 'country' => 'Jamaika', 'usd_rate' => 157.5],
            'JOD' => ['name' => 'Jordanian Dinar', 'country' => 'Yordania', 'usd_rate' => 0.709],
            'KES' => ['name' => 'Kenyan Shilling', 'country' => 'Kenya', 'usd_rate' => 129.5],
            'KGS' => ['name' => 'Kyrgystani Som', 'country' => 'Kirgizstan', 'usd_rate' => 86.7],
            'KHR' => ['name' => 'Cambodian Riel', 'country' => 'Kamboja', 'usd_rate' => 4045.0],
            'KID' => ['name' => 'Kiribati Dollar', 'country' => 'Kiribati', 'usd_rate' => 1.53],
            'KMF' => ['name' => 'Comorian Franc', 'country' => 'Komoro', 'usd_rate' => 452.0],
            'KWD' => ['name' => 'Kuwaiti Dinar', 'country' => 'Kuwait', 'usd_rate' => 0.307],
            'KYD' => ['name' => 'Cayman Islands Dollar', 'country' => 'Kepulauan Cayman', 'usd_rate' => 0.833],
            'KZT' => ['name' => 'Kazakhstani Tenge', 'country' => 'Kazakhstan', 'usd_rate' => 520.0],
            'LAK' => ['name' => 'Laotian Kip', 'country' => 'Laos', 'usd_rate' => 21900.0],
            'LBP' => ['name' => 'Lebanese Pound', 'country' => 'Lebanon', 'usd_rate' => 89500.0],
            'LKR' => ['name' => 'Sri Lankan Rupee', 'country' => 'Sri Lanka', 'usd_rate' => 291.0],
            'LRD' => ['name' => 'Liberian Dollar', 'country' => 'Liberia', 'usd_rate' => 191.0],
            'LSL' => ['name' => 'Lesotho Loti', 'country' => 'Lesotho', 'usd_rate' => 18.1],
            'LYD' => ['name' => 'Libyan Dinar', 'country' => 'Libya', 'usd_rate' => 4.89],
            'MAD' => ['name' => 'Moroccan Dirham', 'country' => 'Maroko', 'usd_rate' => 10.0],
            'MDL' => ['name' => 'Moldovan Leu', 'country' => 'Moldova', 'usd_rate' => 18.2],
            'MGA' => ['name' => 'Malagasy Ariary', 'country' => 'Madagaskar', 'usd_rate' => 4675.0],
            'MKD' => ['name' => 'Macedonian Denar', 'country' => 'Makedonia Utara', 'usd_rate' => 56.6],
            'MMK' => ['name' => 'Myanmar Kyat', 'country' => 'Myanmar', 'usd_rate' => 2100.0],
            'MNT' => ['name' => 'Mongolian Tugrik', 'country' => 'Mongolia', 'usd_rate' => 3410.0],
            'MOP' => ['name' => 'Macanese Pataca', 'country' => 'Makau', 'usd_rate' => 8.01],
            'MRU' => ['name' => 'Mauritanian Ouguiya', 'country' => 'Mauritania', 'usd_rate' => 39.8],
            'MUR' => ['name' => 'Mauritian Rupee', 'country' => 'Mauritius', 'usd_rate' => 46.7],
            'MVR' => ['name' => 'Maldivian Rufiyaa', 'country' => 'Maladewa', 'usd_rate' => 15.4],
            'MWK' => ['name' => 'Malawian Kwacha', 'country' => 'Malawi', 'usd_rate' => 1734.0],
            'MXN' => ['name' => 'Mexican Peso', 'country' => 'Meksiko', 'usd_rate' => 20.3],
            'MZN' => ['name' => 'Mozambican Metical', 'country' => 'Mozambik', 'usd_rate' => 63.9],
            'NAD' => ['name' => 'Namibian Dollar', 'country' => 'Namibia', 'usd_rate' => 18.1],
            'NGN' => ['name' => 'Nigerian Naira', 'country' => 'Nigeria', 'usd_rate' => 1660.0],
            'NIO' => ['name' => 'Nicaraguan Cordoba', 'country' => 'Nikaragua', 'usd_rate' => 36.8],
            'NOK' => ['name' => 'Norwegian Krone', 'country' => 'Norwegia', 'usd_rate' => 11.1],
            'NPR' => ['name' => 'Nepalese Rupee', 'country' => 'Nepal', 'usd_rate' => 135.2],
            'NZD' => ['name' => 'New Zealand Dollar', 'country' => 'Selandia Baru', 'usd_rate' => 1.69],
            'OMR' => ['name' => 'Omani Rial', 'country' => 'Oman', 'usd_rate' => 0.3845],
            'PAB' => ['name' => 'Panamanian Balboa', 'country' => 'Panama', 'usd_rate' => 1.0],
            'PEN' => ['name' => 'Peruvian Sol', 'country' => 'Peru', 'usd_rate' => 3.74],
            'PGK' => ['name' => 'Papua New Guinean Kina', 'country' => 'Papua Nugini', 'usd_rate' => 3.99],
            'PHP' => ['name' => 'Philippine Peso', 'country' => 'Filipina', 'usd_rate' => 58.6],
            'PKR' => ['name' => 'Pakistani Rupee', 'country' => 'Pakistan', 'usd_rate' => 278.0],
            'PLN' => ['name' => 'Polish Zloty', 'country' => 'Polandia', 'usd_rate' => 4.06],
            'PYG' => ['name' => 'Paraguayan Guarani', 'country' => 'Paraguay', 'usd_rate' => 7815.0],
            'QAR' => ['name' => 'Qatari Rial', 'country' => 'Qatar', 'usd_rate' => 3.64],
            'RON' => ['name' => 'Romanian Leu', 'country' => 'Rumania', 'usd_rate' => 4.58],
            'RSD' => ['name' => 'Serbian Dinar', 'country' => 'Serbia', 'usd_rate' => 107.7],
            'RUB' => ['name' => 'Russian Ruble', 'country' => 'Rusia', 'usd_rate' => 103.5],
            'RWF' => ['name' => 'Rwandan Franc', 'country' => 'Rwanda', 'usd_rate' => 1375.0],
            'SBD' => ['name' => 'Solomon Islands Dollar', 'country' => 'Kepulauan Solomon', 'usd_rate' => 8.42],
            'SCR' => ['name' => 'Seychellois Rupee', 'country' => 'Seychelles', 'usd_rate' => 14.3],
            'SDG' => ['name' => 'Sudanese Pound', 'country' => 'Sudan', 'usd_rate' => 601.0],
            'SEK' => ['name' => 'Swedish Krona', 'country' => 'Swedia', 'usd_rate' => 10.9],
            'SHP' => ['name' => 'Saint Helena Pound', 'country' => 'Saint Helena', 'usd_rate' => 0.79],
            'SLE' => ['name' => 'Sierra Leonean Leone', 'country' => 'Sierra Leone', 'usd_rate' => 22.7],
            'SLL' => ['name' => 'Sierra Leonean Leone (Old)', 'country' => 'Sierra Leone', 'usd_rate' => 22700.0],
            'SOS' => ['name' => 'Somali Shilling', 'country' => 'Somalia', 'usd_rate' => 571.0],
            'SRD' => ['name' => 'Surinamese Dollar', 'country' => 'Suriname', 'usd_rate' => 35.4],
            'SSP' => ['name' => 'South Sudanese Pound', 'country' => 'Sudan Selatan', 'usd_rate' => 3500.0],
            'STN' => ['name' => 'Sao Tome & Principe Dobra', 'country' => 'Sao Tome & Principe', 'usd_rate' => 22.6],
            'SYP' => ['name' => 'Syrian Pound', 'country' => 'Suriah', 'usd_rate' => 13000.0],
            'SZL' => ['name' => 'Swazi Lilangeni', 'country' => 'Eswatini', 'usd_rate' => 18.1],
            'TJS' => ['name' => 'Tajikistani Somoni', 'country' => 'Tajikistan', 'usd_rate' => 10.9],
            'TMT' => ['name' => 'Turkmenistani Manat', 'country' => 'Turkmenistan', 'usd_rate' => 3.5],
            'TND' => ['name' => 'Tunisian Dinar', 'country' => 'Tunisia', 'usd_rate' => 3.15],
            'TOP' => ['name' => 'Tongan Paanga', 'country' => 'Tonga', 'usd_rate' => 2.38],
            'TRY' => ['name' => 'Turkish Lira', 'country' => 'Turki', 'usd_rate' => 34.7],
            'TTD' => ['name' => 'Trinidad & Tobago Dollar', 'country' => 'Trinidad & Tobago', 'usd_rate' => 6.78],
            'TVD' => ['name' => 'Tuvaluan Dollar', 'country' => 'Tuvalu', 'usd_rate' => 1.53],
            'TWD' => ['name' => 'New Taiwan Dollar', 'country' => 'Taiwan', 'usd_rate' => 32.5],
            'TZS' => ['name' => 'Tanzanian Shilling', 'country' => 'Tanzania', 'usd_rate' => 2645.0],
            'UAH' => ['name' => 'Ukrainian Hryvnia', 'country' => 'Ukraina', 'usd_rate' => 41.6],
            'UGX' => ['name' => 'Ugandan Shilling', 'country' => 'Uganda', 'usd_rate' => 3690.0],
            'UYU' => ['name' => 'Uruguayan Peso', 'country' => 'Uruguay', 'usd_rate' => 43.2],
            'UZS' => ['name' => 'Uzbekistan Som', 'country' => 'Uzbekistan', 'usd_rate' => 12850.0],
            'VES' => ['name' => 'Venezuelan Bolivar', 'country' => 'Venezuela', 'usd_rate' => 47.5],
            'VND' => ['name' => 'Vietnamese Dong', 'country' => 'Vietnam', 'usd_rate' => 25400.0],
            'VUV' => ['name' => 'Vanuatu Vatu', 'country' => 'Vanuatu', 'usd_rate' => 121.0],
            'WST' => ['name' => 'Samoan Tala', 'country' => 'Samoa', 'usd_rate' => 2.77],
            'XAF' => ['name' => 'CFA Franc BEAC', 'country' => 'Afrika Tengah', 'usd_rate' => 603.0],
            'XCD' => ['name' => 'East Caribbean Dollar', 'country' => 'Karibia Timur', 'usd_rate' => 2.7],
            'XDR' => ['name' => 'IMF Special Drawing Rights', 'country' => 'Internasional (IMF)', 'usd_rate' => 0.76],
            'XOF' => ['name' => 'CFA Franc BCEAO', 'country' => 'Afrika Barat', 'usd_rate' => 603.0],
            'XPF' => ['name' => 'CFP Franc', 'country' => 'Polinesia Prancis / Pasifik', 'usd_rate' => 110.0],
            'YER' => ['name' => 'Yemeni Rial', 'country' => 'Yaman', 'usd_rate' => 250.0],
            'ZAR' => ['name' => 'South African Rand', 'country' => 'Afrika Selatan', 'usd_rate' => 18.1],
            'ZMW' => ['name' => 'Zambian Kwacha', 'country' => 'Zambia', 'usd_rate' => 27.4],
            'ZWL' => ['name' => 'Zimbabwean Dollar', 'country' => 'Zimbabwe', 'usd_rate' => 13.6],
        ];
    }

    /**
     * @return array<string, float>
     */
    public static function crossRates(string $base = 'USD'): array
    {
        $catalog = self::all();
        $base = strtoupper($base);
        $baseUsd = $catalog[$base]['usd_rate'] ?? 1.0;

        $rates = [];
        foreach ($catalog as $code => $meta) {
            if ($code === $base) {
                continue;
            }
            $rates[$code] = round($meta['usd_rate'] / max(0.00001, $baseUsd), 6);
        }

        return $rates;
    }

    /**
     * @return array<string, array{name: string, country: string}>
     */
    public static function metadataMap(): array
    {
        $out = [];
        foreach (self::all() as $code => $meta) {
            $out[$code] = [
                'name' => $meta['name'],
                'country' => $meta['country'],
            ];
        }

        return $out;
    }
}
