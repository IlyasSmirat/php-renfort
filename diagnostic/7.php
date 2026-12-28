    <?php
        require_once __DIR__ . '/../functions/functions.php';

        $pdo = db();

        $sql = 'SELECT  id,
                        modele,
                        prix_jour
                        FROM
                        velos
                        ';
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute();
        
        $velos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $Modifier = null;

        if(isset($_GET['edit'])){

            $Modifier = $_GET['edit'];

            $sqlId = 'SELECT id, prix_jour FROM velos WHERE id = :edit';

            $stmtId = $pdo->prepare($sqlId);

            $stmtId->execute([
                'edit' => $Modifier
            ]);

            $Modifier = $stmtId->fetch(PDO::FETCH_ASSOC);
            
        }
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            if(isset($_POST['prix'])){
                $prix = $_POST['prix'];
                $sqlUpdate = 'UPDATE velos SET prix_jour = :prix WHERE id = :id ';

                $stmtUpdate = $pdo->prepare($sqlUpdate);

                $stmtUpdate->execute([
                    'prix' => $prix,
                    'id' => $_POST['id']
                ]);

                header('Location: 7.php');
                exit;
            }
        }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>UPDATE</title>
    </head>
    <body>
        <form action="7.php" method="POST">
            <label>Prix</label>
            <input name="prix" value="<?= $Modifier['prix_jour'] ?? '' ?>">
            <input type="hidden" name="id" value="<?= $Modifier['id'] ?? '' ?>">
            <button type="submit">Modifier</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Modèle</th>
                    <th>Prix</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($velos as $velo): ?>
                <tr>
                <td><?= $velo['modele']; ?></td>
                <td><?= $velo['prix_jour']; ?></td>
                <td><a href="7.php?edit=<?= $velo['id']; ?>">Modifier</a></td>
            </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </body>
    </html>