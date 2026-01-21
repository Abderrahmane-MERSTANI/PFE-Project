<?php

declare(strict_types=1);

class PagesController extends Controller
{
    public function hotels(): void
    {
        $this->view('pages/hotels', [
            'pageTitle' => 'AeroLux | Hotels',
            'bodyClass' => 'page-generic',
            'activePage' => 'hotels',
        ]);
    }

    public function experiences(): void
    {
        $this->view('pages/experiences', [
            'pageTitle' => 'AeroLux | Experiences',
            'bodyClass' => 'page-generic',
            'activePage' => 'experiences',
        ]);
    }

    public function manage(): void
    {
        $reference = clean_text(filter_input(INPUT_GET, 'reference', FILTER_UNSAFE_RAW), 20);
        $this->view('pages/manage', [
            'pageTitle' => 'AeroLux | Manage Booking',
            'bodyClass' => 'page-generic',
            'activePage' => 'manage',
            'reference' => $reference,
        ]);
    }

    public function booking(): void
    {
        $flight = clean_text(filter_input(INPUT_GET, 'flight', FILTER_UNSAFE_RAW), 30);
        $this->view('pages/booking', [
            'pageTitle' => 'AeroLux | Booking',
            'bodyClass' => 'page-generic',
            'activePage' => 'manage',
            'flightRef' => $flight,
        ]);
    }
}
