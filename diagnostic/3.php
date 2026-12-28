<?php 
$nom = '';
    if($_SERVER['REQUEST_METHOD'] == 'GET'){
        $nom = $_GET['nom'];
        echo 'Bonjour' . ' ' . $nom;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SARA</title>
</head>
<body>
    <form action="3.php" method="GET">
        <label>Nom :</label>
        <input type="text" name="nom"></input>
        <button type="submit">Ajouter</button>
    </form>
</body>
</html>