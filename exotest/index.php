<?php
$host = 'localhost';
$dbname = 'exo_vehicule2';
$user = 'root';
$password = '';

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    // Active les erreurs PDO en exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    

    $sqlAll = "SELECT * FROM `vehicule`";
    $stmtAll = $pdo->prepare($sqlAll);
    $stmtAll->execute();
    $resultAll = $stmtAll->fetchAll(PDO::FETCH_ASSOC);
    // var_dump($resultAll);




?>

<!DOCTYPE html><html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice Véhicule</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exercice Véhicule</h1>
    <form  method="POST">
        <input type="text" name="colorName" placeholder="Entrez une couleur">
        <input type="submit" name="submitColor" value="Ajouter une couleur">
        <br>
         <input type="text" name="typeName" placeholder="Entrez un type">
        <input type="submit" name="submitType" value="Ajouter un type de véhicule">
    </form>

    <form  method="POST">
        <input type="text" name="immatriculation" placeholder="Entrez l'immatriculation">
        <select name="selectAddColor" >
            <option value="">-- Sélectionnez une couleur --</option>
            <?php
            $sql = "SELECT * FROM `couleur`";
            $stmtCouleur = $pdo->prepare($sql);
            $stmtCouleur->execute();
            $colors = $stmtCouleur->fetchAll(PDO::FETCH_ASSOC);
            foreach ($colors as $color) {
                echo "<option value='{$color['id_couleur']}'>{$color['nom_couleur']}</option>";
            }
            ?>
        </select>
        <select name="selectAddType">
            <option value="">-- Sélectionnez un type de véhicule --</option>
            <?php
            $sql = "SELECT * FROM `typevehicule`";
            $stmtType = $pdo->prepare($sql);
            $stmtType->execute();
            $types = $stmtType->fetchAll(PDO::FETCH_ASSOC);
            foreach ($types as $type) {
                echo "<option value='{$type['id_type']}'>{$type['nom_type']}</option>";
            }
            ?>
        </select>
        <br>
        <input type="submit" name="submitVehicule" >

    </form>
    <hr>
    
        <?php
        foreach ($resultAll as $key => $value) {
            $idASupprimer = $value['id_vehicule'];
            echo"<form method='POST'>";
            echo "<input type='hidden' name='idDelete' value='$idASupprimer'>"; 
            foreach ($value as $key => $value2) {
                echo $key . " : " . $value2 . " _ ";
            }
echo '<a href="index.php?id=' . $idASupprimer . '">Modifier</a> ';
           
        echo '<input type="submit" name="submitDelete" value="Supprimer"><br>';
            echo "</form>";
        }
        if (isset($_POST['submitDelete'])) {
            $idToDelete = $_POST['idDelete'];
            $sqlDelete = "DELETE FROM `vehicule` WHERE id_vehicule = '$idToDelete'";
            $stmtDelete = $pdo->prepare($sqlDelete);
            $stmtDelete->execute();
        }
        ?>
        <hr>
    
    
</body>
</html>
<?php
if (isset($_POST['submitColor'])) {
    $colorName = $_POST['colorName'];
    $sql = "INSERT INTO `couleur`(`nom_couleur`) VALUES ('$colorName')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo "<p>Couleur ajoutée : $colorName</p>";

    
}
if (isset($_POST['submitType'])) {
    $typeName = $_POST['typeName'];
    $sql = "INSERT INTO `typevehicule`(`nom_type`) VALUES ('$typeName')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo "<p>Type de véhicule ajouté : $typeName</p>";
}
if (isset($_POST['submitVehicule'])) {
    $immatriculation = $_POST['immatriculation'];
    $colorName = $_POST['selectAddColor'];
    $typeName = $_POST['selectAddType'];

    $sql = "INSERT INTO `vehicule`(`immatriculation`, `id_couleur`, `id_type`) 
    VALUES ('$immatriculation', '$colorName', '$typeName')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo "<p>Véhicule ajouté : $immatriculation</p>";
}

?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sqlId = "SELECT * FROM `vehicule` WHERE id_vehicule = '$id'";
    $stmtId = $pdo->prepare($sqlId);
    $stmtId->execute();
    $resultsId = $stmtId->fetch(PDO::FETCH_ASSOC);

    echo '
    <form method="POST">
    <h2>Modifier le véhicule</h2>
    <label for="idUpdate">ID du véhicule :</label>
    <input type="text" name="idUpdate" value="' . $resultsId['id_vehicule'] . '">
    <br>
    <label for="">Immatriculation :</label>
    <input type="text" name="immatriculationUpdate" value="' . $resultsId['immatriculation'] . '">
    <br>
    <label for="">Couleur :</label>
    <input type="text" name="colorUpdate" value="' . $resultsId['id_couleur'] . '">
    <br>
    <label for="">Type :</label>
    <input type="text" name="typeUpdate" value="' . $resultsId['id_type'] . '">
    <br>
    <input type="submit" name="submitUpdate" value="Mettre à jour">
    </form>';    

}
if (isset($_POST['submitUpdate'])) {
    $idUpdate = $_POST['idUpdate'];
    $immatriculationUpdate = $_POST['immatriculationUpdate'];
    $colorUpdate = $_POST['colorUpdate'];
    $typeUpdate = $_POST['typeUpdate'];

    $sqlUpdate = "UPDATE `vehicule` SET `immatriculation`='$immatriculationUpdate', `id_couleur`='$colorUpdate', `id_type`='$typeUpdate' WHERE id_vehicule = '$idUpdate'";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute();
    echo "<p>Véhicule mis à jour : $immatriculationUpdate</p>";
}

?>




   