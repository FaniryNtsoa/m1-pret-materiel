<?php
// Renvoie le chemin demandé, sans paramètres ni barre finale
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Envoie le code d'erreur HTTP avec un message, puis arrête le script
function erreur(int $code, string $message): never
{
    http_response_code($code);
    exit("Erreur $code : $message");
}
