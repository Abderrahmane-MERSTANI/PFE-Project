<?php

declare(strict_types=1);

class FlightsController extends Controller
{
    public function index(): void
    {
        $filters = FlightFilters::fromRequest();
        $service = new FlightSearchService();
        $flights = $service->search($filters);

        $this->view('flights/index', [
            'pageTitle' => 'AeroLux | Vols disponibles',
            'bodyClass' => 'page-flights',
            'activePage' => 'flights',
            'filters' => $filters,
            'flights' => $flights,
            'apiUrl' => base_url('api/flights'),
            'searchError' => $service->getLastError(),
        ]);
    }
}
