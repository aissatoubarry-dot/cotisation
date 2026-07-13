<?php

require_once dirname(__DIR__) . "/models/UtilisateurModel.php";
require_once dirname(__DIR__) . "/core/SessionManager.php";

function connexion()
{
    initialiserUtilisateurs();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $login = $_POST["login"];
        $password = $_POST["password"];

        $utilisateur = chercherUtilisateur($login, $password);

        if ($utilisateur != null) {

            setSession("utilisateur", $utilisateur);

            if ($utilisateur["role"] == "gerant") {

                header("Location: index.php?controller=gerant&action=dashboard");
                exit();

            }

            if ($utilisateur["role"] == "apprenant") {

                header("Location: index.php?controller=apprenant&action=historique");
                exit();

            }

            if ($utilisateur["role"] == "coach") {

                header("Location: index.php?controller=coach&action=audit");
                exit();

            }

        } else {

            $erreur = "Identifiant ou mot de passe incorrect.";

        }
    }

    require_once dirname(__DIR__) . "/views/auth/connexion.view.php";
}