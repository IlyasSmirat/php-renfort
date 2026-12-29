<?php 
    require_once __DIR__ . '/../../functions/functions.php';

    $pdo = db();

    $sql = 'SELECT * FROM velos';

    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    $velos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $reference = $_POST['reference'];
        $modele = $_POST['modele'];
        $prix_jour = $_POST['prix_jour'];

        if(isset($_POST['modele'], $_POST['reference'], $_POST['prix_jour'])){

            if(empty(error($_POST['modele'], $_POST['reference'], $_POST['prix_jour']))){
        
                $sqlCount = 'SELECT COUNT(*) FROM velos WHERE reference = :reference';
        
                $stmtCount = $pdo->prepare($sqlCount);
        
                $stmtCount->execute([
                    'reference' => $reference
                ]);

                $referenceCount = $stmtCount->fetchColumn();

                if($referenceCount > 0){
                    echo 'Cette référence existe déjà';
                }
                else{
                    $sqlInsert = 'INSERT INTO velos (modele, reference, prix_jour)
                                    VALUES (:modele, :reference, :prix_jour)';
                    
                    $stmtInsert = $pdo->prepare($sqlInsert);

                    $stmtInsert->execute([
                        'modele' => $modele,
                        'reference' => $reference,
                        'prix_jour' => $prix_jour
                    ]);
                    header('Location: ajouter.php');
                    exit;
                }

                }
                
                }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réference count</title>
</head>
<body>
    <h1> <?= $_POST['reference'] ?? ''; ?> </h1>
    <form action="ajouter.php" method="POST">
        <label>Modèle</label>
        <input name="modele" type="text">
        <label>Réference</label>
        <input name="reference" type="text">
        <label>Prix</label>
        <input name="prix_jour" type="text">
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
            <?php foreach($velos as $velo): ?>
            <tr>
                <td><?= $velo['modele'];?></td>
                <td><?= $velo['reference'];?></td>
                <td><?= $velo['prix_jour'];?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>