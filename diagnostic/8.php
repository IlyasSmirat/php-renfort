<?php
    require_once __DIR__ . '/../functions/functions.php';

    $pdo = db();

    $sql = 'SELECT L.client,
                    V.modele,
                     L.prix_total
            FROM locations L
            INNER JOIN velos V
            ON L.id = V.id';
    
    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    $velos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jointure</title>
</head>
<body>
    <table>
        <thead>
        <tr>
            <th>Client</th>
            <th>Modèle</th>
            <th>Prix</th>
        </tr>
        </thead>
        <?php foreach($velos as $velo): ?>
        <tbody>
            <tr>
                <td><?= $velo['client']; ?></td>
                <td><?= $velo['modele']; ?></td>
                <td><?= $velo['prix_total'] ?></td>
            </tr>
        </tbody>
        <?php endforeach;?>
    </table>
</body>
</html>