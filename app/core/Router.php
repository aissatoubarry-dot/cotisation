<?php

$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'connexion';

$routes = [

    "auth" => [

        "connexion" => "connexion"

    ],

    "gerant" => [

        "dashboard" => "dashboardGerant",
        "paiement" => "paiementGerant",
        "campagnes" => "campagnesGerant",
        "creerCampagne" => "creerCampagneGerant"

    ],

    "apprenant" => [

        "historique" => "historiqueApprenant"

    ],

    "coach" => [

        "audit" => "auditCoach"

    ]

];

// if ($controller == "auth") {
//     require_once dirname(__DIR__)."/controllers/AuthController.php";
//     $fonction = $routes[$controller][$action];
//     $fonction();
// }elseif ($controller == "gerant") {
//     require_once dirname(__DIR__)."/controllers/GerantController.php";
//     $fonction = $routes[$controller][$action];
//     $fonction();
// }

$controllerFile = ucfirst($controller)."Controller.php";
require_once dirname(__DIR__) . "/controllers/" . $controllerFile;
$fonction = $routes[$controller][$action];
$fonction();


