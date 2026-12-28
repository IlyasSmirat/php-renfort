<?php

require_once __DIR__ . '/../config/db.php';

function db() {
    global $pdo;
    return $pdo;
}

