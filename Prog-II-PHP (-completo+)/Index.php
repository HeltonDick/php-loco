<?php

// ======================================================
// Auto-load básico (simples)
// ======================================================
spl_autoload_register(function ($class) {
    $paths = [
        "Model/$class.php",
        "Repository/$class.php",
        "Controller/$class.php",
        "Core/$class.php"
    ];

    foreach ($paths as $path) {
        $full = __DIR__ . "/" . $path;
        if (file_exists($full)) {
            require $full;
            return;
        }
    }
});

// Conexão com banco
require __DIR__ . "/ConnectionPDO/Database.php";
$pdo = Database::getConnection();

// ======================================================
// Registrando Repositories
// ======================================================
$repositories = [
    "activities"         => new ActivityRepository($pdo),
    "persons"            => new PersonRepository($pdo),
    "addresses"          => new AddressRepository($pdo),
    "institutions"       => new InstitutionRepository($pdo),
    "person_in_activity" => new PersonInActivityRepository($pdo)
];

// ======================================================
// Registrando Controllers
// ======================================================
$controllers = [
    "activities"         => new ActivityController($repositories["activities"]),
    "persons"            => new PersonController($repositories["persons"]),
    "addresses"          => new AddressController($repositories["addresses"]),
    "institutions"       => new InstitutionController($repositories["institutions"]),
    "person_in_activity" => new PersonInActivityController($repositories["person_in_activity"])
];

// ======================================================
// Roteamento
// ======================================================

$route = $_GET["route"] ?? "home";

// Formato esperado:
// route=activities/index
// route=persons/create
// route=institutions/edit&id=5
// etc.

if ($route === "home") {
    require __DIR__ . "/View/Home.php";
    exit;
}

$parts = explode("/", $route);

$entity = $parts[0] ?? null;   // activities, persons, etc
$action = $parts[1] ?? "index"; // index, create, edit, delete...

// ======================================================
// Verificação de entidade
// ======================================================
if (!isset($controllers[$entity])) {
    http_response_code(404);
    echo "<h1>404 — Controller para '$entity' não encontrado</h1>";
    exit;
}

$controller = $controllers[$entity];

if (!method_exists($controller, $action)) {
    http_response_code(404);
    echo "<h1>404 — Método '$action' não existe para '$entity'</h1>";
    exit;
}

// ======================================================
// Chamar o método do controller
// ======================================================
$controller->$action();

