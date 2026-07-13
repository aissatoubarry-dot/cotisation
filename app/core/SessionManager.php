<?php

function startSession(){
    if (session_status () == PHP_SESSION_NONE) {
        session_start();
    }
}

function setSession($cle,$valeur){
    $_SESSION[$cle] = $valeur;
}

function getSession($cle){
    return $_SESSION[$cle] ?? null;
}

function destroySession(){
    session_destroy();
}