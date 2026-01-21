<?php

declare(strict_types=1);

class View
{
    public static function render(string $template, array $data = []): void
    {
        $viewPath = BASE_PATH . '/app/views/' . $template . '.php';
        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo 'View not found.';
            return;
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require BASE_PATH . '/app/views/layouts/main.php';
    }
}
