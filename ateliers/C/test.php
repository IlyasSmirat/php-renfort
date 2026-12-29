<?php
    require_once __DIR__ . '/../../functions/functions.php';

    $pdo = db();

    $sql = 'SELECT COUNT(*) FROM velos';

    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    $totalVelos = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>atelier C</title>
</head>
<body>
    <p><?= $totalVelos; ?></p>
</body>
</html>