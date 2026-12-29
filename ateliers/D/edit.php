<?php
    require_once __DIR__ . '/../../functions/functions.php';

    $pdo = db();

    $sql = 'SELECT * FROM velos';

    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    $velos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $modifier = null;

    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        if(isset($_GET['edit'])){
            
            $id = $_GET['edit'];

            $sqlGetId = 'SELECT * FROM velos WHERE id = :id';

            $stmtGetId = $pdo->prepare($sqlGetId);

            $stmtGetId->execute([
                'id' => $id
            ]);

            $modifier = $stmtGetId->fetch(PDO::FETCH_ASSOC);
            if($modifier && isset($_GET['modele'] , $_GET['reference'], $_GET['prix_jour'])){
            $sqlUpdate = 'UPDATE velos SET modele = :modele, reference = :reference, prix_jour = :prix_jour
                            WHERE id = :id';

            $stmtUpdate = $pdo->prepare($sqlUpdate);

            $stmtUpdate->execute([
                'modele' => $_GET['modele'],
                'reference' => $_GET['reference'],
                'prix_jour' => $_GET['prix_jour'],
                'id' => $id
            ]);

            header('Location: edit.php');
            exit;
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE et DELETE</title>
</head>
<body>
    <?php if(isset($_GET['edit']) && $modifier === false): ?>
        <p>Id introuvable .</p>
        <?php endif; ?>
    <form method="GET">
        <input type="hidden" name="edit" value="<?= $id; ?>">
        <label>Modèle</label>
        <input name="modele" value="<?= $modifier ? $modifier['modele'] : ''; ?>">
        <label>Réference</label>
        <input name="reference" value="<?= $modifier ? $modifier['reference'] : ''; ?>" >
        <label>Prix</label>
        <input name="prix_jour" value="<?= $modifier ? $modifier['prix_jour'] : ''; ?>">
        <button type="submit">Modifier</button>
    </form>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Modele</th>
                <th>Réference</th>
                <th>Prix</th>
                <th>Action modifier</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($velos as $velo): ?>
            <tr>
                <td><?= $velo['id']; ?></td>
                <td><?= $velo['modele']; ?></td>
                <td><?= $velo['reference']; ?></td>
                <td><?= $velo['prix_jour']; ?></td>
                <td><a href="edit.php?edit=<?= $velo['id'] ?>">Modifier</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>