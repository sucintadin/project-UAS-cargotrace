<?php

namespace App\Services;

use App\Models\Location;

class RealCompanyCatalog
{
    /**
     * Authentic corporate shippers/consignees mapped by UN/LOCODE hub or country.
     *
     * @return array<string, list<string>>
     */
    public static function companiesByCode(): array
    {
        return [
            'IDJKT' => [
                'PT Astra International Tbk (Jakarta)',
                'PT Krakatau Steel (Persero) Tbk',
                'PT Kalbe Farma Tbk (Jakarta)',
                'PT Unilever Indonesia Tbk',
            ],
            'IDSUB' => [
                'PT Indofood Sukses Makmur Tbk (Surabaya)',
                'PT Semen Indonesia (Persero) Tbk',
                'PT Pupuk Indonesia (Persero)',
                'PT Wilmar Nabati Indonesia',
            ],
            'IDCKR' => [
                'PT Astra Daihatsu Motor (Cikarang)',
                'PT Panasonic Manufacturing Indonesia',
                'PT Toyota Motor Manufacturing Indonesia',
            ],
            'SGSIN' => [
                'PSA Corporation Ltd (Singapore)',
                'Wilmar International Limited',
                'Flextronics Manufacturing Singapore Pte Ltd',
            ],
            'NLRTM' => [
                'ASML Netherlands B.V. (Rotterdam Hub)',
                'Royal Philips N.V. (Netherlands)',
                'Vopak Terminal Europoort B.V.',
            ],
            'DEHAM' => [
                'Siemens Energy AG (Hamburg)',
                'Robert Bosch GmbH (Germany)',
                'BASF SE Logistics Europe',
            ],
            'KRPUS' => [
                'Samsung Display Co., Ltd. (Busan)',
                'LG Electronics Inc. (South Korea)',
                'Hyundai Mobis Co., Ltd.',
            ],
            'JPTYO' => [
                'Toyota Tsusho Corporation (Tokyo)',
                'FANUC Corporation Robotics',
                'Sony Global Manufacturing & Operations',
            ],
            'USLAX' => [
                'Pfizer Global Supply Chain (LA Hub)',
                'Apple Operations Logistics USA',
                'SpaceX / Aerospace Components CA',
            ],
            'USSEA' => [
                'Boeing Commercial Logistics (Seattle)',
                'Amazon Global Freight Services',
                'Microsoft Hardware Supply Seattle',
            ],
            'USMIA' => [
                'Medtronic Americas Supply Corp (Miami)',
                'Johnson & Johnson MedTech Miami',
            ],
            'USCHI' => [
                'Caterpillar Inc. Logistics (Chicago)',
                'Abbott Laboratories Supply Hub',
            ],
            'USSFO' => [
                'Intel Corporation (Silicon Valley)',
                'NVIDIA Hardware Distribution Hub',
            ],
            'USDAL' => [
                'Texas Instruments Inc. (Dallas)',
                'Bell Textron Industrial Supply',
            ],
            'USNYC' => [
                'Siemens Healthineers USA (New York)',
                'Bristol-Myers Squibb Pharma Hub',
            ],
            'USDTT' => [
                'Ford Motor Company Powertrain (Detroit)',
                'General Motors EV Components LLC',
            ],
        ];
    }

    public static function resolveCompany(?Location $location, int $seedIndex = 0, string $fallback = 'PT Nusantara Logistik Tbk'): string
    {
        if (! $location) {
            return $fallback;
        }

        $byCode = self::companiesByCode();
        $code = strtoupper((string) $location->code);
        if (isset($byCode[$code]) && count($byCode[$code]) > 0) {
            $list = $byCode[$code];

            return $list[abs($seedIndex) % count($list)];
        }

        $country = strtolower((string) $location->country);
        if (str_contains($country, 'indonesia')) {
            $list = $byCode['IDJKT'];

            return $list[abs($seedIndex) % count($list)];
        }
        if (str_contains($country, 'singap')) {
            return $byCode['SGSIN'][0];
        }
        if (str_contains($country, 'jepang') || str_contains($country, 'japan')) {
            return $byCode['JPTYO'][0];
        }
        if (str_contains($country, 'korea')) {
            return $byCode['KRPUS'][0];
        }
        if (str_contains($country, 'belanda') || str_contains($country, 'netherlands')) {
            return $byCode['NLRTM'][0];
        }
        if (str_contains($country, 'jerman') || str_contains($country, 'germany')) {
            return $byCode['DEHAM'][0];
        }
        if (str_contains($country, 'usa') || str_contains($country, 'america')) {
            return $byCode['USLAX'][0];
        }

        return ($location->city ?: $location->name).' Industrial Corp.';
    }

    public static function resolveCorridor(?Location $origin, ?Location $destination, string $mode): string
    {
        $oCity = $origin?->city ?? $origin?->name ?? 'Origin';
        $dCity = $destination?->city ?? $destination?->name ?? 'Destination';
        $oCode = strtoupper((string) ($origin?->code ?? ''));
        $dCode = strtoupper((string) ($destination?->code ?? ''));

        if ($mode === 'sea') {
            if (in_array($oCode, ['IDJKT', 'SGSIN', 'IDSUB', 'JPTYO'], true) && in_array($dCode, ['NLRTM', 'DEHAM'], true)) {
                return "Jalur Laut: {$oCity} → Selat Malaka → Samudra Hindia → Terusan Suez → {$dCity}";
            }
            if (in_array($oCode, ['KRPUS', 'JPTYO', 'IDJKT'], true) && in_array($dCode, ['USLAX', 'USSEA'], true)) {
                return "Jalur Laut: {$oCity} → Laut Tiongkok Timur → Samudra Pasifik → {$dCity}";
            }
            if (in_array($oCode, ['IDJKT', 'IDSUB', 'SGSIN'], true) && in_array($dCode, ['SGSIN', 'JPTYO', 'IDJKT'], true)) {
                return "Jalur Laut: {$oCity} → Laut Jawa / Laut Natuna → {$dCity}";
            }

            return "Jalur Laut Internasional: {$oCity} → Koridor Pelayaran Samudra → {$dCity}";
        }

        if (str_contains(strtolower((string) ($origin?->country ?? '')), 'indonesia')) {
            return "Jalur Darat: {$oCity} → Tol Trans-Jawa (Pelabuhan Priok – Cikampek) → {$dCity}";
        }
        if (str_contains(strtolower((string) ($origin?->country ?? '')), 'usa')) {
            return "Jalur Darat: {$oCity} → Koridor Tol Interstate Highway US → {$dCity}";
        }

        return "Jalur Darat Kontinental: {$oCity} → Jalan Tol Logistik Utama → {$dCity}";
    }

    public static function resolveFleetUnit(string $mode, int $seedIndex = 0): string
    {
        if ($mode === 'sea') {
            $vessels = [
                'MV Samudera Nusantara (Kapal Kontainer IMO 9481203)',
                'MV Maersk Java (Kapal Kargo IMO 9632189)',
                'MV Sinar Priok Express (Kapal Kontainer IMO 9517402)',
                'MV Meratus Jayapura (Kapal Kontainer IMO 9408812)',
                'MV Pacific Horizon (Kapal Kontainer IMO 9724510)',
            ];

            return $vessels[abs($seedIndex) % count($vessels)];
        }

        $trucks = [
            'Trailer Kontainer 40ft Volvo FH16 (Unit TRK-01)',
            'Truk Heavy-Duty Hino 500 FM 285 JD (Unit TRK-02)',
            'Semi-Trailer Freightliner Cascadia 53ft (Unit TRK-03)',
            'Truk Kontainer Scania R500 V8 Logistics (Unit TRK-04)',
        ];

        return $trucks[abs($seedIndex) % count($trucks)];
    }

    public static function buildCargoManifest(string $cargoType, float $weightKg, string $mode): string
    {
        $container = $mode === 'sea' ? 'Kontainer 40ft High-Cube' : 'Box Trailer Kontainer 40ft';
        $weightFormatted = number_format(max(100, $weightKg), 0, ',', '.');

        return "{$cargoType} • Kemasan {$container} • Berat Total {$weightFormatted} kg";
    }
}
