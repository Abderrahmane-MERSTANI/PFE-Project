<?php

declare(strict_types=1);

class HotelsController extends Controller
{
    public function index(): void
    {
        $bookings = [];
        $error = '';
        $success = clean_text(filter_input(INPUT_GET, 'success', FILTER_UNSAFE_RAW), 10);

        if (Auth::check()) {
            $model = new HotelBookingModel();
            try {
                $bookings = $model->forUser((int) ($_SESSION['user']['id'] ?? 0));
            } catch (PDOException $exception) {
                $error = 'Database unavailable. Please try again later.';
            }
        }

        $this->view('pages/hotels', [
            'pageTitle' => 'AeroLux | Hotels',
            'bodyClass' => 'page-hotels',
            'activePage' => 'hotels',
            'bookings' => $bookings,
            'error' => $error,
            'success' => $success === '1' ? 'Booking saved.' : '',
        ]);
    }

    public function store(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if (!verify_csrf()) {
            http_response_code(400);
            $this->renderForm('Invalid session token. Please try again.');
            return;
        }

        $hotel = clean_text(filter_input(INPUT_POST, 'hotel', FILTER_UNSAFE_RAW), 80);
        $city = clean_text(filter_input(INPUT_POST, 'city', FILTER_UNSAFE_RAW), 80);
        $checkIn = clean_date(filter_input(INPUT_POST, 'check_in', FILTER_UNSAFE_RAW));
        $checkOut = clean_date(filter_input(INPUT_POST, 'check_out', FILTER_UNSAFE_RAW));
        $guests = clean_int(filter_input(INPUT_POST, 'guests', FILTER_UNSAFE_RAW), 1, 6);
        $room = clean_text(filter_input(INPUT_POST, 'room_type', FILTER_UNSAFE_RAW), 30);
        $notes = clean_textarea(filter_input(INPUT_POST, 'notes', FILTER_UNSAFE_RAW), 500);

        $allowedRooms = ['Standard', 'Deluxe', 'Suite', 'Family'];
        if (!in_array($room, $allowedRooms, true)) {
            $room = '';
        }

        if ($hotel === '' || $city === '' || $checkIn === null || $checkOut === null || $guests === null || $room === '') {
            $this->renderForm('Please fill in all required fields.', $hotel, $city, $checkIn, $checkOut, $guests, $room, $notes);
            return;
        }

        if (strtotime($checkOut) <= strtotime($checkIn)) {
            $this->renderForm('Check-out must be after check-in.', $hotel, $city, $checkIn, $checkOut, $guests, $room, $notes);
            return;
        }

        $model = new HotelBookingModel();

        try {
            $model->create((int) ($_SESSION['user']['id'] ?? 0), $hotel, $city, $checkIn, $checkOut, $guests, $room, $notes);
        } catch (PDOException $exception) {
            $this->renderForm('Database unavailable. Please try again later.', $hotel, $city, $checkIn, $checkOut, $guests, $room, $notes);
            return;
        }

        $this->redirect('/hotels?success=1');
    }

    private function renderForm(
        string $error,
        string $hotel = '',
        string $city = '',
        ?string $checkIn = null,
        ?string $checkOut = null,
        ?int $guests = null,
        string $room = '',
        string $notes = ''
    ): void {
        $bookings = [];
        if (Auth::check()) {
            $model = new HotelBookingModel();
            try {
                $bookings = $model->forUser((int) ($_SESSION['user']['id'] ?? 0));
            } catch (PDOException $exception) {
                $bookings = [];
            }
        }

        $this->view('pages/hotels', [
            'pageTitle' => 'AeroLux | Hotels',
            'bodyClass' => 'page-hotels',
            'activePage' => 'hotels',
            'bookings' => $bookings,
            'error' => $error,
            'form' => [
                'hotel' => $hotel,
                'city' => $city,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'guests' => $guests,
                'room_type' => $room,
                'notes' => $notes,
            ],
        ]);
    }
}
