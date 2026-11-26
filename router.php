<?php
// Afficher les erreurs pendant le dev
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Définir le chemin racine
define('ROOT_PATH', __DIR__);

// URL de base du site (marche à la racine comme dans un sous-dossier local)
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

// Autoloader pour les modèles
spl_autoload_register(function ($class_name) {
    $file = ROOT_PATH . '/models/' . strtolower($class_name) . '.php';
    if (file_exists($file)) require_once $file;
});

// Charger automatiquement tous les contrôleurs
foreach (glob(ROOT_PATH . '/controllers/*.php') as $file) {
    require_once $file;
}

// Récupérer le contrôleur et l'action depuis l'URL
$controllerName = $_GET['c'] ?? 'home';
$actionName = $_GET['a'] ?? 'index';

// Vérifier si le contrôleur existe
if (class_exists($controllerName)) {
    $controller = new $controllerName();
    
    // Appeler l'action si elle existe, sinon index()
    if (method_exists($controller, $actionName)) {
        $controller->$actionName();
    } elseif (method_exists($controller, 'index')) {
        $controller->index();
    } else {
        show404("Action '$actionName' introuvable dans le contrôleur '$controllerName'");
    }
} else {
    show404("Contrôleur '$controllerName' introuvable");
}

// Fonction pour afficher la page 404
function show404($message = "") {
    error_log("Router Error: $message");
    http_response_code(404);
    echo "<!DOCTYPE html>
    <html>
    <head><title>Erreur 404</title></head>
    <body>
        <h1>Page non trouvée</h1>
        <p>$message</p>
        <a href='/'>Retour à l'accueil</a>
    </body>
    </html>";
    exit();
}
?>
