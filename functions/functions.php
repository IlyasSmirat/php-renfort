<?php

require_once __DIR__ . '/../config/db.php';

function db() {
    global $pdo;
    return $pdo;
}

function error($modele, $reference, $prix){
    $errors = [];
     if(strlen($modele) > 40
        || strlen($modele) < 2){
            $errors[] = 'Le modele doit étre entre 2 et 40 charactères.';
        }
    if(!preg_match('/^VEL-[0-9]{3}$/', $reference)){
        $errors[] = 'Réference doit étre en sous form de "VEL-???".';
    }
    if(!is_numeric($prix) || $prix > 50000 || $prix < 1000){
        $errors[] = 'Le prix doit étre validé entre 1000 et 50000 centimes.';
    }
    return $errors;
}

