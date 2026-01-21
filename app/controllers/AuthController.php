<?php

declare(strict_types=1);

class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->view('auth/login', [
            'pageTitle' => 'AeroLux | Log In',
            'bodyClass' => 'page-auth',
            'activePage' => 'login',
        ]);
    }

    public function signup(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->view('auth/signup', [
            'pageTitle' => 'AeroLux | Sign Up',
            'bodyClass' => 'page-auth',
            'activePage' => 'signup',
        ]);
    }

    public function authenticate(): void
    {
        if (!verify_csrf()) {
            http_response_code(400);
            $this->view('auth/login', [
                'pageTitle' => 'AeroLux | Log In',
                'bodyClass' => 'page-auth',
                'activePage' => 'login',
                'error' => 'Invalid session token. Please try again.',
            ]);
            return;
        }

        $email = clean_text(filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW), 120);
        $password = (string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

        if ($email === '' || $password === '') {
            $error = 'Email and password are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } elseif (!Auth::attempt($email, $password)) {
            $error = Auth::getLastError() === 'db'
                ? 'Database unavailable. Please try again later.'
                : 'Invalid credentials.';
        }

        if (isset($error)) {
            $this->view('auth/login', [
                'pageTitle' => 'AeroLux | Log In',
                'bodyClass' => 'page-auth',
                'activePage' => 'login',
                'error' => $error,
                'email' => $email,
            ]);
            return;
        }

        $this->redirect('/');
    }

    public function register(): void
    {
        if (!verify_csrf()) {
            http_response_code(400);
            $this->view('auth/signup', [
                'pageTitle' => 'AeroLux | Sign Up',
                'bodyClass' => 'page-auth',
                'activePage' => 'signup',
                'error' => 'Invalid session token. Please try again.',
            ]);
            return;
        }

        $email = clean_text(filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW), 120);
        $password = (string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);
        $confirm = (string) filter_input(INPUT_POST, 'confirm_password', FILTER_UNSAFE_RAW);

        if ($email === '' || $password === '' || $confirm === '') {
            $error = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } elseif (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        }

        $email = strtolower($email);

        if (isset($error)) {
            $this->view('auth/signup', [
                'pageTitle' => 'AeroLux | Sign Up',
                'bodyClass' => 'page-auth',
                'activePage' => 'signup',
                'error' => $error,
                'email' => $email,
            ]);
            return;
        }

        $model = new UserModel();

        try {
            if ($model->findByEmail($email) !== null) {
                $this->view('auth/signup', [
                    'pageTitle' => 'AeroLux | Sign Up',
                    'bodyClass' => 'page-auth',
                    'activePage' => 'signup',
                    'error' => 'Email already exists.',
                    'email' => $email,
                ]);
                return;
            }

            $userId = $model->create($email, $password);
            Auth::login($userId, $email);
        } catch (PDOException $exception) {
            $this->view('auth/signup', [
                'pageTitle' => 'AeroLux | Sign Up',
                'bodyClass' => 'page-auth',
                'activePage' => 'signup',
                'error' => 'Database unavailable. Please try again later.',
                'email' => $email,
            ]);
            return;
        }

        $this->redirect('/');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/');
    }
}
