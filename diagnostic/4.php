<?php
    $PriceCheck = '';
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $Price = $_POST['Prix'];

        $Price = filter_var($Price, FILTER_VALIDATE_INT);
        if($Price && ($_POST['Prix'] <= 50000 && $_POST['Prix'] >= 1000)){
            $PrixFinal = $_POST['Prix'];
            echo 'Prix :' . ' ' . $_POST['Prix'];
        }
        else{
            echo 'Error in price';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRIX</title>
</head>
<body>
    <form action="4.php" method="POST">
        <label>Prix :</label>
        <input name="Prix" type="text"></input>
        <button type="submit">Ajouter</button>
    </form>
</body>
</html>