<?php

declare(strict_types=1);

class HttpClient
{
    public function getJson(string $url, array $query = []): ?array
    {
        $response = $this->get($url, $query);
        if ($response === null || $response['status'] >= 400) {
            return null;
        }

        $data = json_decode($response['body'], true);
        if (!is_array($data)) {
            return null;
        }

        return $data;
    }

    public function postJson(string $url, array $payload): ?array
    {
        $body = json_encode($payload);
        if ($body === false) {
            return null;
        }

        $response = $this->post($url, $body, [
            'Content-Type: application/json',
        ]);

        if ($response === null || $response['status'] >= 400) {
            return null;
        }

        $data = json_decode($response['body'], true);
        if (!is_array($data)) {
            return null;
        }

        return $data;
    }

    public function get(string $url, array $query = []): ?array
    {
        $target = $url;
        if (!empty($query)) {
            $target .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($query);
        }

        if (function_exists('curl_init')) {
            $ch = curl_init($target);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 12,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT => 'MesVols/1.0',
            ]);

            $body = curl_exec($ch);
            if ($body === false) {
                curl_close($ch);
                return null;
            }

            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return [
                'status' => $status,
                'body' => $body,
            ];
        }

        $context = stream_context_create([
            'http' => [
                'timeout' => 12,
            ],
        ]);
        $body = @file_get_contents($target, false, $context);
        if ($body === false) {
            return null;
        }

        $status = 200;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $header) {
                if (preg_match('#HTTP/\S+\s+(\d{3})#', $header, $matches)) {
                    $status = (int) $matches[1];
                    break;
                }
            }
        }

        return [
            'status' => $status,
            'body' => $body,
        ];
    }

    public function post(string $url, string $body, array $headers = []): ?array
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            $baseHeaders = [
                'Accept: application/json',
            ];
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 12,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT => 'MesVols/1.0',
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_HTTPHEADER => array_merge($baseHeaders, $headers),
            ]);

            $responseBody = curl_exec($ch);
            if ($responseBody === false) {
                curl_close($ch);
                return null;
            }

            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return [
                'status' => $status,
                'body' => $responseBody,
            ];
        }

        $context = stream_context_create([
            'http' => [
                'timeout' => 12,
                'method' => 'POST',
                'header' => implode("\r\n", array_merge(['Accept: application/json'], $headers)),
                'content' => $body,
            ],
        ]);
        $responseBody = @file_get_contents($url, false, $context);
        if ($responseBody === false) {
            return null;
        }

        $status = 200;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $header) {
                if (preg_match('#HTTP/\\S+\\s+(\\d{3})#', $header, $matches)) {
                    $status = (int) $matches[1];
                    break;
                }
            }
        }

        return [
            'status' => $status,
            'body' => $responseBody,
        ];
    }
}
