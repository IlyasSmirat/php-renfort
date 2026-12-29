<?php

require_once __DIR__ . '/../config/db.php';

function db() {
    global $pdo;
    return $pdo;
}


function validerVelo($modele, $reference, $prix){
    $errorCount = 0;
    if(strlen($modele) > 40
        || strlen($modele) < 2){
            $errorCount += 1;      
        }
    if(!preg_match('/^VEL-[0-9]{3}$/', $reference)){
        $errorCount += 1;
    }
    if(!is_numeric($prix) || $prix > 50000 || $prix < 1000){
        $errorCount += 1;
    }
    return $errorCount;
}

