<?php

    require_once __DIR__ . '/../functions/functions.php';

    $pdo = db();

    $sqlAfficher = 'SELECT modele, reference, prix_jour
                    FROM velos';
    
    $stmtAfficher = $pdo->prepare($sqlAfficher);

    $stmtAfficher->execute();

    $list = $stmtAfficher->fetchAll(PDO::FETCH_ASSOC);

    
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $modele = $_POST['modele'];
        $reference = $_POST['reference'];
        $prix_jour = $_POST['prix_jour'];
        
        $sql = 'INSERT INTO velos (modele,
                            reference,
                            prix_jour)
                            VALUES(:modele,
                                    :reference,
                                    :prix_jour)
                                    ';
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        'modele' => $modele,
        'reference' => $reference,
        'prix_jour' => $prix_jour
        ]);
        header('Location: 6.php');
        exit;
        
    }
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDO INSERT</title>
</head>
<body>
    <form action="6.php" method="POST">
        <label>Modèle</label>
        <input name="modele"></input>
        <label>Réference</label>
        <input name="reference">
        <label>Prix</label>
        <input name="prix_jour">
        <button type="submit" >Ajouter</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Modèle</th>
                <th>Réference</th>
                <th>Prix</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($list as $data): ?>
            <tr>
            <td><?= $data['modele']; ?></td>
            <td><?= $data['reference']; ?></td>
            <td><?= $data['prix_jour']; ?></td>
        </tr>
             <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>