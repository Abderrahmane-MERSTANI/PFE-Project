<?php

declare(strict_types=1);

class ExperiencesController extends Controller
{
    public function index(): void
    {
        $experiences = [];
        $error = '';
        $successFlag = clean_text(filter_input(INPUT_GET, 'success', FILTER_UNSAFE_RAW), 10);
        $success = $successFlag === '1' ? 'Experience deleted.' : '';

        if (Auth::check()) {
            $model = new ExperienceModel();
            try {
                $experiences = $model->forUser((int) ($_SESSION['user']['id'] ?? 0));
            } catch (PDOException $exception) {
                $error = 'Database unavailable. Please try again later.';
            }
        }

        $this->view('pages/experiences', [
            'pageTitle' => 'AeroLux | Experiences',
            'bodyClass' => 'page-experiences',
            'activePage' => 'experiences',
            'experiences' => $experiences,
            'error' => $error,
            'success' => $success,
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

        $title = clean_text(filter_input(INPUT_POST, 'title', FILTER_UNSAFE_RAW), 80);
        $location = clean_text(filter_input(INPUT_POST, 'location', FILTER_UNSAFE_RAW), 80);
        $rating = clean_int(filter_input(INPUT_POST, 'rating', FILTER_UNSAFE_RAW), 1, 5);
        $notes = clean_textarea(filter_input(INPUT_POST, 'notes', FILTER_UNSAFE_RAW), 500);

        if ($title === '' || $location === '' || $rating === null) {
            $this->renderForm('Please fill in all required fields.', $title, $location, $notes, $rating);
            return;
        }

        $model = new ExperienceModel();

        try {
            $model->create((int) ($_SESSION['user']['id'] ?? 0), $title, $location, $notes, $rating);
        } catch (PDOException $exception) {
            $this->renderForm('Database unavailable. Please try again later.', $title, $location, $notes, $rating);
            return;
        }

        $this->redirect('/experiences');
    }

    public function delete(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if (!verify_csrf()) {
            http_response_code(400);
            $this->renderForm('Invalid session token. Please try again.');
            return;
        }

        $experienceId = clean_int(filter_input(INPUT_POST, 'experience_id', FILTER_UNSAFE_RAW), 1, 1000000000);
        if ($experienceId === null) {
            $this->renderForm('Invalid experience selection.');
            return;
        }

        $model = new ExperienceModel();

        try {
            $deleted = $model->deleteForUser($experienceId, (int) ($_SESSION['user']['id'] ?? 0));
        } catch (PDOException $exception) {
            $this->renderForm('Database unavailable. Please try again later.');
            return;
        }

        if (!$deleted) {
            $this->renderForm('Experience not found.');
            return;
        }

        $this->redirect('/experiences?success=1');
    }

    private function renderForm(
        string $error,
        string $title = '',
        string $location = '',
        string $notes = '',
        ?int $rating = null
    ): void {
        $experiences = [];
        if (Auth::check()) {
            $model = new ExperienceModel();
            try {
                $experiences = $model->forUser((int) ($_SESSION['user']['id'] ?? 0));
            } catch (PDOException $exception) {
                $experiences = [];
            }
        }

        $this->view('pages/experiences', [
            'pageTitle' => 'AeroLux | Experiences',
            'bodyClass' => 'page-experiences',
            'activePage' => 'experiences',
            'experiences' => $experiences,
            'error' => $error,
            'success' => '',
            'form' => [
                'title' => $title,
                'location' => $location,
                'notes' => $notes,
                'rating' => $rating,
            ],
        ]);
    }
}
