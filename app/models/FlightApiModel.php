<?php

declare(strict_types=1);

class FlightApiModel
{
    private HttpClient $client;
    private array $config;

    public function __construct()
    {
        $this->client = new HttpClient();
        $this->config = (array) Config::get('flights_api', []);
    }

    public function search(array $filters): array
    {
        if (!$this->isEnabled()) {
            return [];
        }

        $query = $this->buildQuery($filters);
        if (empty($query) && empty($this->config['allow_empty_query'])) {
            return [];
        }

        $endpoint = rtrim((string) ($this->config['base_url'] ?? ''), '/') . '/flights';
        $query['access_key'] = (string) $this->config['access_key'];
        $query['limit'] = (int) ($this->config['limit'] ?? 20);

        $data = $this->client->getJson($endpoint, $query);
        if ($data === null) {
            return [];
        }

        $flights = $this->normalize($data, $filters);
        $flights = $this->applyClientFilters($flights, $filters);

        return $this->sortFlights($flights, (string) ($filters['sort'] ?? 'price_asc'));
    }

    private function isEnabled(): bool
    {
        return !empty($this->config['enabled'])
            && !empty($this->config['access_key'])
            && !empty($this->config['base_url']);
    }

    private function buildQuery(array $filters): array
    {
        $query = [];

        $origin = $this->resolveAirportCode((string) ($filters['origin'] ?? ''));
        $destination = $this->resolveAirportCode((string) ($filters['destination'] ?? ''));

        if ($origin !== null) {
            $query['dep_iata'] = $origin;
        }

        if ($destination !== null) {
            $query['arr_iata'] = $destination;
        }

        if (!empty($filters['depart_date'])) {
            $query['flight_date'] = $filters['depart_date'];
        }

        if (!empty($filters['airline'])) {
            $query['airline_name'] = $filters['airline'];
        }

        if (empty($query) && !empty($this->config['allow_empty_query'])) {
            $query['flight_date'] = (new DateTimeImmutable('today'))->format('Y-m-d');
        }

        if (empty($query)) {
            return [];
        }

        return $query;
    }

    private function resolveAirportCode(string $value): ?string
    {
        $value = strtoupper(trim($value));
        if ($value === '') {
            return null;
        }

        $value = preg_replace('/\s+/', ' ', $value);
        if (preg_match('/^[A-Z]{3}$/', $value)) {
            return $value;
        }

        $map = $this->cityCodeMap();
        if (isset($map[$value])) {
            return $map[$value];
        }

        if (!empty($this->config['airport_lookup'])) {
            return $this->lookupAirportCode($value);
        }

        return null;
    }

    private function cityCodeMap(): array
    {
        return [
            'PARIS' => 'PAR',
            'LONDON' => 'LON',
            'DUBAI' => 'DXB',
            'NEW YORK' => 'NYC',
            'TOKYO' => 'TYO',
            'MADRID' => 'MAD',
            'ROME' => 'ROM',
            'BERLIN' => 'BER',
            'ATHENS' => 'ATH',
            'DOHA' => 'DOH',
            'BANGKOK' => 'BKK',
            'CAPE TOWN' => 'CPT',
            'MARRAKECH' => 'RAK',
            'MARRAKESH' => 'RAK',
            'CASABLANCA' => 'CMN',
            'LYON' => 'LYS',
            'MARSEILLE' => 'MRS',
            'NICE' => 'NCE',
            'MUNICH' => 'MUC',
        ];
    }

    private function lookupAirportCode(string $search): ?string
    {
        $endpoint = rtrim((string) ($this->config['base_url'] ?? ''), '/') . '/airports';
        $query = [
            'access_key' => (string) $this->config['access_key'],
            'search' => $search,
            'limit' => 1,
        ];

        $data = $this->client->getJson($endpoint, $query);
        if ($data === null || empty($data['data']) || !is_array($data['data'])) {
            return null;
        }

        $first = $data['data'][0] ?? [];
        $iata = strtoupper((string) ($first['iata_code'] ?? $first['iata'] ?? ''));

        return preg_match('/^[A-Z]{3}$/', $iata) ? $iata : null;
    }

    private function normalize(array $payload, array $filters): array
    {
        if (empty($payload['data']) || !is_array($payload['data'])) {
            return [];
        }

        $results = [];
        foreach ($payload['data'] as $item) {
            if (!is_array($item)) {
                continue;
            }

            $departure = $item['departure'] ?? [];
            $arrival = $item['arrival'] ?? [];
            $airline = $item['airline']['name'] ?? $item['airline']['iata'] ?? 'Unknown';
            $flightNo = $item['flight']['iata'] ?? $item['flight']['number'] ?? '';
            $departIso = $departure['scheduled'] ?? '';
            $arriveIso = $arrival['scheduled'] ?? '';

            $departDate = $this->extractDate($departIso) ?? ($filters['depart_date'] ?? '');
            $departTime = $this->extractTime($departIso) ?? '--:--';
            $arriveTime = $this->extractTime($arriveIso) ?? '--:--';
            $duration = $this->durationMinutes($departIso, $arriveIso);

            $results[] = [
                'id' => $flightNo !== '' ? $flightNo : md5($departIso . $arriveIso . $airline),
                'flight_no' => $flightNo,
                'airline' => (string) $airline,
                'origin' => (string) ($departure['airport'] ?? $departure['iata'] ?? ($filters['origin'] ?? '')),
                'destination' => (string) ($arrival['airport'] ?? $arrival['iata'] ?? ($filters['destination'] ?? '')),
                'depart_date' => (string) $departDate,
                'depart_time' => (string) $departTime,
                'arrive_time' => (string) $arriveTime,
                'duration_minutes' => $duration,
                'stops' => 0,
                'price' => $this->estimatePrice($duration),
            ];
        }

        return $results;
    }

    private function applyClientFilters(array $flights, array $filters): array
    {
        $maxPrice = $filters['max_price'] ?? null;
        $stops = $filters['stops'] ?? [];

        $filtered = [];
        foreach ($flights as $flight) {
            if (!is_array($flight)) {
                continue;
            }

            if (!empty($stops) && !in_array((int) ($flight['stops'] ?? 0), $stops, true)) {
                continue;
            }

            if (!empty($maxPrice) && (float) ($flight['price'] ?? 0) > (float) $maxPrice) {
                continue;
            }

            $filtered[] = $flight;
        }

        return $filtered;
    }

    private function sortFlights(array $flights, string $sort): array
    {
        usort($flights, function (array $a, array $b) use ($sort): int {
            $priceA = (float) ($a['price'] ?? 0);
            $priceB = (float) ($b['price'] ?? 0);
            $durationA = (int) ($a['duration_minutes'] ?? 0);
            $durationB = (int) ($b['duration_minutes'] ?? 0);

            switch ($sort) {
                case 'price_desc':
                    return $priceB <=> $priceA;
                case 'duration_asc':
                    return $durationA <=> $durationB;
                default:
                    return $priceA <=> $priceB;
            }
        });

        return $flights;
    }

    private function extractDate(string $iso): ?string
    {
        $date = $this->parseDateTime($iso);
        return $date ? $date->format('Y-m-d') : null;
    }

    private function extractTime(string $iso): ?string
    {
        $date = $this->parseDateTime($iso);
        return $date ? $date->format('H:i') : null;
    }

    private function durationMinutes(string $startIso, string $endIso): int
    {
        $start = $this->parseDateTime($startIso);
        $end = $this->parseDateTime($endIso);
        if ($start === null || $end === null) {
            return 0;
        }

        $diffSeconds = $end->getTimestamp() - $start->getTimestamp();
        if ($diffSeconds < 0) {
            $diffSeconds += 86400;
        }

        return (int) round($diffSeconds / 60);
    }

    private function parseDateTime(string $iso): ?DateTimeImmutable
    {
        $iso = trim($iso);
        if ($iso === '') {
            return null;
        }

        try {
            return new DateTimeImmutable($iso);
        } catch (Exception $exception) {
            return null;
        }
    }

    private function estimatePrice(int $durationMinutes): float
    {
        $rate = (float) ($this->config['price_per_minute'] ?? 1.9);
        if ($durationMinutes <= 0) {
            return 180.0;
        }

        $estimate = $durationMinutes * $rate;
        return max(80.0, round($estimate, 0));
    }
}
