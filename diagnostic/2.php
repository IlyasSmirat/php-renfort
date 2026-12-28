<?php

function formatPrix($centimes){
    return $centToMad = (int)$centimes / 100;
}

echo formatPrix(8000);