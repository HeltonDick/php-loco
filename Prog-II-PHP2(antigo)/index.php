<?php

require __DIR__ . "/ConnectionPDO/Database.php";
require __DIR__ . "/Repository/IActivityRepository.php";
require __DIR__ . "/Repository/ActivityRepository.php";
require __DIR__ . "/Controller/ActivityController.php";


$pdo = Database::getConnection();
$repository = new ActivityRepository($pdo);
$controller = new ActivityController($repository);


// rota simples via query string: index.php?route=activities/store
$route = $_GET['route'] ?? '';
switch ($route) {
    case 'activities/store':
    $controller->store();
    break;

case 'activities/create':
    $controller->create();
    break;

case 'activities/edit':
    $controller->edit($_GET['id']);
    break;

case 'activities/update':
    $controller->update();
    break;


default:
$controller->index();
break;
}

?>
