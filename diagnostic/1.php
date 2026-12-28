<?php

require_once __DIR__ . '/../functions/functions.php';

$prixArray = [8000, 5000, 15000, 3000, 12000];

$totalPrix = 0;
$upperThen = 0;

foreach($prixArray as $prix){
    $totalPrix += $prix;

    if($prix > 7000){
        $upperThen += 1;
    }
}

echo $totalPrix . "\n";
echo $upperThen;
