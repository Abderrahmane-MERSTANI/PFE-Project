<?php

declare(strict_types=1);  // PHP doit respecter strictement les types.

$defaultAccessKey = '';
$accessKey = getenv('AVIATIONSTACK_ACCESS_KEY'); //La clé API = une sorte de mot de passe pour accéder au service.
if ($accessKey === false || $accessKey === '') {
    $accessKey = $defaultAccessKey;
}
$enabledEnv = getenv('AVIATIONSTACK_ENABLED');                  //On regarde si une variable existe pour dire : "est-ce qu'on autorise les requêtes sans critères de recherche ?"
$apiEnabled = $enabledEnv !== false                             // pour activer l'API ou non
    ? filter_var($enabledEnv, FILTER_VALIDATE_BOOLEAN)
    : ($accessKey !== '');
$allowEmptyEnv = getenv('AVIATIONSTACK_ALLOW_EMPTY_QUERY');        // autoriser des recherche meme si rien n'est tape dans la bar de recherche
$allowEmptyQuery = $allowEmptyEnv !== false                         
    ? filter_var($allowEmptyEnv, FILTER_VALIDATE_BOOLEAN)           
    : true;
$fallbackEnv = getenv('AVIATIONSTACK_FALLBACK_DB');           //Si l’API tombe en panne, on utilise la base de données locale 
$fallbackToDb = $fallbackEnv !== false
    ? filter_var($fallbackEnv, FILTER_VALIDATE_BOOLEAN)
    : false;

return [
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'mesvols',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'flights_api' => [                                                // prepare la configuration pour l'API de vols pour que le reste de l'application puisse l'utiliser facilement
        'provider' => 'aviationstack',
        'base_url' => 'https://api.aviationstack.com/v1',
        'access_key' => $accessKey,
        'enabled' => $apiEnabled,
        'limit' => 20,
        'price_per_minute' => 1.9,
        'airport_lookup' => true,
        'fallback_to_db' => $fallbackToDb,
        'allow_empty_query' => $allowEmptyQuery,
    ],
];
