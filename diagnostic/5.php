<?php
    require_once __DIR__ . '/../functions/functions.php';

    $pdo = db();

    $sql = 'SELECT modele, prix_jour FROM velos';

    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    $velos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velos</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>Modèle</th>
                <th>Prix</th>
            </tr>
        </thead>
        <?php foreach($velos as $velo): ?>
        <tbody>
            <tr>
                <td> <?= $velo['modele']; ?></td>
                <td><?= $velo['prix_jour']; ?></td>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table>
</body>
</html>