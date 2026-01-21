<?php

declare(strict_types=1);

function base_url(string $path = ''): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $base = str_replace('\\', '/', dirname($scriptName));
    $base = rtrim($base, '/');
    if ($base === '/' || $base === '.') {
        $base = '';
    }

    $path = ltrim($path, '/');
    if ($path === '') {
        return $base === '' ? '/' : $base;
    }

    return ($base === '' ? '' : $base) . '/' . $path;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function clean_text(?string $value, int $maxLen = 80): string
{
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }

    if (strlen($value) > $maxLen) {
        $value = substr($value, 0, $maxLen);
    }

    return $value;
}

function clean_textarea(?string $value, int $maxLen = 500): string
{
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }

    $value = strip_tags($value);
    if (strlen($value) > $maxLen) {
        $value = substr($value, 0, $maxLen);
    }

    return $value;
}

function clean_date(?string $value): ?string
{
    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return null;
    }

    return $value;
}

function clean_int($value, int $min, int $max): ?int
{
    if ($value === null || $value === '') {
        return null;
    }

    $value = filter_var($value, FILTER_VALIDATE_INT);
    if ($value === false) {
        return null;
    }

    $value = max($min, min($max, $value));

    return $value;
}

function clean_int_array(?array $values, int $min, int $max): array
{
    if (empty($values)) {
        return [];
    }

    $clean = [];
    foreach ($values as $value) {
        $value = filter_var($value, FILTER_VALIDATE_INT);
        if ($value === false || $value < $min || $value > $max) {
            continue;
        }
        $clean[] = $value;
    }

    return array_values(array_unique($clean));
}

function format_duration(int $minutes): string
{
    $hours = intdiv($minutes, 60);
    $mins = $minutes % 60;

    return sprintf('%dh %02dm', $hours, $mins);
}

function format_stops(int $stops): string
{
    if ($stops <= 0) {
        return 'Non-stop';
    }

    if ($stops === 1) {
        return '1 stop';
    }

    return $stops . '+ stops';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = filter_input(INPUT_POST, '_csrf', FILTER_UNSAFE_RAW);
    if ($token === null) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
