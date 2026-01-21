<?php

declare(strict_types=1);

class ApiController extends Controller
{
    public function flights(): void
    {
        $filters = FlightFilters::fromRequest();
        $service = new FlightSearchService();
        $flights = $service->search($filters);

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        echo json_encode($flights, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function cities(): void
    {
        $country = clean_text(filter_input(INPUT_GET, 'country', FILTER_UNSAFE_RAW), 80);

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

        if ($country === '') {
            echo json_encode([
                'ok' => false,
                'error' => 'Country is required.',
            ]);
            return;
        }

        $client = new HttpClient();
        $countryInfo = $this->resolveCountryInfo($country, $client);
        $countryToUse = $countryInfo['name'] ?? $country;
        $countryCode = $countryInfo['code'] ?? null;

        $response = $client->postJson(
            'https://countriesnow.space/api/v0.1/countries/cities',
            ['country' => $countryToUse]
        );

        if ($response === null || !empty($response['error'])) {
            if (strcasecmp($countryToUse, $country) !== 0) {
                $countryToUse = $country;
                $response = $client->postJson(
                    'https://countriesnow.space/api/v0.1/countries/cities',
                    ['country' => $countryToUse]
                );
            }
        }

        if ($response === null || !empty($response['error'])) {
            echo json_encode([
                'ok' => false,
                'error' => 'Unable to load cities for this country.',
            ]);
            return;
        }

        $cities = $response['data'] ?? [];
        if (!is_array($cities)) {
            $cities = [];
        }

        $popular = $this->fetchPopularCities($countryCode, $client);

        echo json_encode([
            'ok' => true,
            'country' => $countryToUse,
            'cities' => array_values($cities),
            'popular' => $popular,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function resolveCountryInfo(string $country, HttpClient $client): ?array
    {
        $endpoint = 'https://restcountries.com/v3.1/translation/' . rawurlencode($country);
        $data = $client->getJson($endpoint);
        if (empty($data) || !is_array($data)) {
            return null;
        }

        $first = $data[0] ?? [];
        $name = $first['name']['common'] ?? null;
        $code = $first['cca2'] ?? null;

        if (!is_string($name) || $name === '') {
            $name = $country;
        }

        return [
            'name' => $name,
            'code' => is_string($code) ? $code : null,
        ];
    }

    private function fetchPopularCities(?string $countryCode, HttpClient $client): array
    {
        if ($countryCode === null || $countryCode === '') {
            return [];
        }

        $response = $client->getJson(
            'https://geodb-free-service.wirefreethought.com/v1/geo/cities',
            [
                'countryIds' => $countryCode,
                'limit' => 12,
                'sort' => '-population',
                'types' => 'CITY',
            ]
        );

        if (empty($response['data']) || !is_array($response['data'])) {
            return [];
        }

        $popular = [];
        foreach ($response['data'] as $item) {
            if (!is_array($item)) {
                continue;
            }

            $name = $item['name'] ?? $item['city'] ?? '';
            if (!is_string($name)) {
                continue;
            }

            $name = preg_replace('/^City of\\s+/i', '', $name);
            $name = preg_replace('/\\s+City$/i', '', $name);
            $name = trim($name);

            if ($name === '') {
                continue;
            }

            $key = function_exists('mb_strtolower')
                ? mb_strtolower($name, 'UTF-8')
                : strtolower($name);
            if (isset($popular[$key])) {
                continue;
            }

            $popular[$key] = $name;
            if (count($popular) >= 10) {
                break;
            }
        }

        return array_values($popular);
    }
}
