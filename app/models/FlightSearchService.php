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

            if (!empty($filters['depart_date'])) {
                $fallback = $filters;
                $fallback['depart_date'] = null;
                $fallbackResults = $this->api->search($fallback);
                if (!empty($fallbackResults)) {
                    $this->lastError = "Aucun vol en temps reel pour cette date. Affichage des vols du jour.";
                    return $fallbackResults;
                }
            }

            if (empty($config['fallback_to_db'])) {
                $this->lastError = "Aucun resultat depuis l'API. Essayez une autre date ou un autre aeroport.";
                return [];
            }
        } elseif ($enabled) {
            $this->lastError = "API vols activee mais non configuree. Ajoutez votre cle dans app/config/config.php.";
            if (empty($config['fallback_to_db'])) {
                return [];
            }
        }

        try {
            $results = $this->db->search($filters);
            if (!empty($results)) {
                return $results;
            }

            if (!empty($filters['depart_date'])) {
                $fallback = $filters;
                $fallback['depart_date'] = null;
                $fallbackResults = $this->db->search($fallback);
                if (!empty($fallbackResults)) {
                    if ($this->lastError === null) {
                        $this->lastError = "Aucun vol pour cette date. Affichage d'autres dates disponibles.";
                    }
                    return $fallbackResults;
                }
            }

            return [];
        } catch (PDOException $exception) {
            $this->lastError = "Base de donnees indisponible. Importez database/schema.sql ou activez l'API.";
            return [];
        }
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }
}
