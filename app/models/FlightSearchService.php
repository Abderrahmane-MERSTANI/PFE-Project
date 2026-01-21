<?php

declare(strict_types=1);

class FlightSearchService
{
    private FlightApiModel $api;
    private FlightModel $db;
    private ?string $lastError = null;

    public function __construct()
    {
        $this->api = new FlightApiModel();
        $this->db = new FlightModel();
    }

    public function search(array $filters): array
    {
        $this->lastError = null;
        $config = (array) Config::get('flights_api', []);
        $enabled = !empty($config['enabled']);
        $apiConfigured = $enabled
            && !empty($config['access_key'])
            && !empty($config['base_url']);
        $useApi = $apiConfigured;

        if ($useApi) {
            $results = $this->api->search($filters);
            if (!empty($results)) {
                return $results;
            }

            if (empty($config['fallback_to_db'])) {
                $this->lastError = "Aucun résultat depuis l'API. Essayez une autre date ou un autre aéroport.";
                return [];
            }
        } elseif ($enabled) {
            $this->lastError = "API vols activée mais non configurée. Ajoutez votre clé dans app/config/config.php.";
            if (empty($config['fallback_to_db'])) {
                return [];
            }
        }

        try {
            return $this->db->search($filters);
        } catch (PDOException $exception) {
            $this->lastError = "Base de données indisponible. Importez database/schema.sql ou activez l'API.";
            return [];
        }
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }
}
