<?php

require_once __DIR__ . "/ConnectionPDO/Database.php";
require_once __DIR__ . "/Repository/IActivityRepository.php";
require_once __DIR__ . "/Repository/ActivityRepository.php";
require_once __DIR__ . "/Model/Activity.php";
require_once __DIR__ . "/Controller/ActivityController.php";

$pdo = Database::getConnection();
$repository = new ActivityRepository($pdo);
$controller = new ActivityController($repository);

$route = $_GET['route'] ?? 'activities';

switch ($route) {
    case 'activities':
        $controller->index();
        break;

    case 'activities/create':
        $controller->create();
        break;

    case 'activities/store':
        $controller->store();
        break;

    case 'activities/edit':
        $controller->edit($_GET['id'] ?? null);
        break;

    case 'activities/update':
        $controller->update();
        break;

    case 'activities/delete':
        $controller->delete($_GET['id'] ?? null);
        break;

    default:
        echo '404 - Página não encontrada';
        break;
}
?>
