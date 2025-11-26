<?php

require_once __DIR__ . "/ConnectionPDO/Database.php";

//
// --------- Home --------------
require_once __DIR__ . "/Controller/HomeController.php";

//
// --------- ACTIVITY ----------
require_once __DIR__ . "/Repository/IActivityRepository.php";
require_once __DIR__ . "/Repository/ActivityRepository.php";
require_once __DIR__ . "/Model/Activity.php";
require_once __DIR__ . "/Controller/ActivityController.php";

//
// --------- ADDRESS ----------
require_once __DIR__ . "/Repository/IAddressRepository.php";
require_once __DIR__ . "/Repository/AddressRepository.php";
require_once __DIR__ . "/Model/Address.php";
require_once __DIR__ . "/Controller/AddressController.php";

//
// --------- PERSON ----------
require_once __DIR__ . "/Repository/IPersonRepository.php";
require_once __DIR__ . "/Repository/PersonRepository.php";
require_once __DIR__ . "/Model/Person.php";
require_once __DIR__ . "/Controller/PersonController.php";

//
// --------- INSTITUTION ----------
require_once __DIR__ . "/Repository/IInstitutionRepository.php";
require_once __DIR__ . "/Repository/InstitutionRepository.php";
require_once __DIR__ . "/Model/Institution.php";
require_once __DIR__ . "/Controller/InstitutionController.php";

// -----------------------------------------------------
//               INSTANCIAS GERAIS
// -----------------------------------------------------

$pdo = Database::getConnection();

// Home
$homeController = new HomeController();

// Activity
$activityRepository = new ActivityRepository($pdo);
$activityController = new ActivityController($activityRepository);

// Address
$addressRepository = new AddressRepository($pdo);
$addressController = new AddressController($addressRepository);

// Person
$personRepository = new PersonRepository($pdo);
$personController = new PersonController($personRepository);

// Institution
$institutionRepository = new InstitutionRepository($pdo);
$institutionController = new InstitutionController($institutionRepository);


// -----------------------------------------------------
//                        ROTAS
// -----------------------------------------------------

$route = $_GET['route'] ?? "home";

switch ($route) {

    // ------------------ HOME ------------------
    case "home":
        $homeController->index();
        break;

    // ------------------ ACTIVITY ------------------
    case "activities":
        $activityController->index();
        break;

    case "activities/create":
        $activityController->create();
        break;

    case "activities/store":
        $activityController->store();
        break;

    case "activities/edit":
        $activityController->edit($_GET['id'] ?? null);
        break;

    case "activities/update":
        $activityController->update();
        break;

    case "activities/delete":
        $activityController->delete($_GET['id'] ?? null);
        break;


    // ------------------ ADDRESS ------------------
    case "addresses":
        $addressController->index();
        break;

    case "addresses/create":
        $addressController->create();
        break;

    case "addresses/store":
        $addressController->store();
        break;

    case "addresses/edit":
        $addressController->edit($_GET['id'] ?? null);
        break;

    case "addresses/update":
        $addressController->update();
        break;

    case "addresses/delete":
        $addressController->delete($_GET['id'] ?? null);
        break;


    // ------------------ PERSON ------------------
    case "persons":
        $personController->index();
        break;

    case "persons/create":
        $personController->create();
        break;

    case "persons/store":
        $personController->store();
        break;

    case "persons/edit":
        $personController->edit($_GET['id'] ?? null);
        break;

    case "persons/update":
        $personController->update();
        break;

    case "persons/delete":
        $personController->delete($_GET['id'] ?? null);
        break;
        
    case "persons/relation":
        $personController->relation();
        break;


    // ------------------ INSTITUTION ------------------
    case "institutions":
        $institutionController->index();
        break;

    case "institutions/create":
        $institutionController->create();
        break;

    case "institutions/store":
        $institutionController->store();
        break;

    case "institutions/edit":
        $institutionController->edit($_GET['id'] ?? null);
        break;

    case "institutions/update":
        $institutionController->update();
        break;

    case "institutions/delete":
        $institutionController->delete($_GET['id'] ?? null);
        break;

    case "institutions/relation":
        $institutionController->relation();
        break;


    // ------------------ DEFAULT / 404 ------------------
    default:
        echo "404 - Página não encontrada";
        break;
}

?>
