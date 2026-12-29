<?php
    require_once __DIR__ . '/../../functions/functions.php';

    $pdo = db();

    $velos = [];

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        if(isset($_POST['modele'], $_POST['reference'], $_POST['prix_jour'])
            && !empty($_POST['modele'])
        && !empty($_POST['reference'])
        && !empty($_POST['prix_jour']))
        {
            $modele = $_POST['modele'];
            $reference = $_POST['reference'];
            $prix_jour = $_POST['prix_jour'];

            $errors = error($modele, $reference, $prix_jour);

            if(empty($errors)){
            $sql = 'INSERT INTO velos (modele, reference, prix_jour)
                            VALUES (:modele,
                                    :reference,
                                    :prix_jour)';

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'modele' => $modele,
                'reference' => $reference,
                'prix_jour' => $prix_jour
            ]);
            
            }
            else{
                echo 'vous avez' . ' ' . count($errors) . ' ' . 'erreurs';
                foreach ($errors as $message) {
                    echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
                }
            }
            }
            }
            $sqlAfficher = 'SELECT * FROM velos
                            ORDER BY id desc
                            limit 1';
            
            $stmtAfficher = $pdo->prepare($sqlAfficher);

            $stmtAfficher->execute();

            $velos = $stmtAfficher->fetchAll(PDO::FETCH_ASSOC);

            ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire B</title>
</head>
<body>
    <form action="velo.php" method="POST">
        <label>Modèle</label>
        <input name="modele" type="text" value="<?= htmlspecialchars($modele ?? '', ENT_QUOTES, 'UTF-8');?>">
        <label>Réference</label>
        <input name="reference" type="text" value="<?= htmlspecialchars($reference ?? '', ENT_QUOTES, 'UTF-8');?>">
        <label>Prix jour</label>
        <input name="prix_jour" type="text" value="<?= htmlspecialchars($prix_jour ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit">Ajouter</button>
    </form>
    <table border ="1">
        <thead>
            <tr>
                <th>Modèle</th>
                <th>Réference</th>
                <th>Prix jour</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($velos as $velo): ?>
            <tr>
                <td> <?= $velo['modele']; ?> </td>
                <td> <?= $velo['reference']; ?> </td>
                <td> <?= $velo['prix_jour']; ?> </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>