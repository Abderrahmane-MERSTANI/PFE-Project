<?php

declare(strict_types=1);

class FlightFilters
{
    public static function fromRequest(): array
    {
        $origin = clean_text(filter_input(INPUT_GET, 'origin', FILTER_UNSAFE_RAW));
        $destination = clean_text(filter_input(INPUT_GET, 'destination', FILTER_UNSAFE_RAW));
        $departDate = clean_date(filter_input(INPUT_GET, 'depart_date', FILTER_UNSAFE_RAW));
        $returnDate = clean_date(filter_input(INPUT_GET, 'return_date', FILTER_UNSAFE_RAW));
        $passengers = clean_int(filter_input(INPUT_GET, 'passengers', FILTER_UNSAFE_RAW), 1, 9);
        $maxPrice = clean_int(filter_input(INPUT_GET, 'max_price', FILTER_UNSAFE_RAW), 50, 2000);
        $stops = clean_int_array(
            filter_input(INPUT_GET, 'stops', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY),
            0,
            2
        );
        $airline = clean_text(filter_input(INPUT_GET, 'airline', FILTER_UNSAFE_RAW), 50);
        $sort = clean_text(filter_input(INPUT_GET, 'sort', FILTER_UNSAFE_RAW), 20);

        if (!in_array($sort, ['price_asc', 'price_desc', 'duration_asc'], true)) {
            $sort = 'price_asc';
        }

        return [
            'origin' => $origin,
            'destination' => $destination,
            'depart_date' => $departDate,
            'return_date' => $returnDate,
            'passengers' => $passengers,
            'max_price' => $maxPrice,
            'stops' => $stops,
            'airline' => $airline,
            'sort' => $sort,
        ];
    }
}
