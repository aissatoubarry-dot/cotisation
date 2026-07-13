<?php

require_once dirname(__DIR__) . "/core/SessionManager.php";

function initialiserUtilisateurs()
{
   startSession();

    if (getSession("utilisateurs") == null) {

        $utilisateurs = [

            [
                "id" => 1,
                "nom" => "Aïssatou Barry",
                "login" => "gerant",
                "password" => "1234",
                "role" => "gerant"
            ],

            [
                "id" => 2,
                "nom" => "Awa Diop",
                "login" => "awa",
                "password" => "1234",
                "role" => "apprenant"
            ],

            [
                "id" => 3,
                "nom" => "Moussa Coach",
                "login" => "coach",
                "password" => "1234",
                "role" => "coach"
            ]

        ];

        setSession("utilisateurs", $utilisateurs);
      
    }

}

function chercherUtilisateur($login, $password){

    $utilisateurs = getSession("utilisateurs");

    foreach ($utilisateurs as  $utilisateur) {
       if ($utilisateur["login"] == $login && $utilisateur["password"] == $password) {
            return $utilisateur;
       }
    }
    return null;

}