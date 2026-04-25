<?php

// Define base URL for assets
define('BASE_URL', '/reservation-app');

// Error reporting settings
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Europe/Paris');

// Start session
session_start();

// Autoload core classes
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/core/',
        __DIR__ . '/app/controllers/',
        __DIR__ . '/app/models/'
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Handle CORS for API endpoints
if (isset($_GET['url']) && (strpos($_GET['url'], 'getAvailableSlots') !== false)) {
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET');
    header('Access-Control-Allow-Headers: Content-Type');
}

// Initialize and dispatch router
try {
    $router = new Router();
    $router->dispatch();
} catch (Exception $e) {
    // Handle errors gracefully
    http_response_code(500);
    
    if (isset($_GET['url']) && (strpos($_GET['url'], 'getAvailableSlots') !== false)) {
        echo json_encode(['error' => 'Internal server error']);
    } else {
        echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur - Système de Réservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-exclamation-triangle text-danger fs-1"></i>
                        <h3 class="mt-3">Une erreur est survenue</h3>
                        <p class="text-muted">Désolé, une erreur technique est survenue. Veuillez réessayer plus tard.</p>
                        <a href="index.php" class="btn btn-primary">Retour à l\'accueil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>';
    }
    
    // Log the error
    error_log("Reservation System Error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
}
