<?php
session_start(); // Ajout de session_start() pour utiliser $_SESSION

$host = 'localhost';
$dbname = 'democonnet';
$user = 'root';
$password = '';


    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    // Active les erreurs PDO en exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
if (!isset($_SESSION['user'])) {
    echo '
    <form method="POST">
        <label>Identifiant</label>
        <input type="text" name="identifiant" placeholder="Entrez l\'identifiant"><br>
        <label>Mot de passe</label>
        <input type="password" name="password" placeholder="Entrez le mot de passe"><br>
        <input type="submit" name="submitConnect" value="Se connecter"><br>
    </form>';
} else {
    echo '<form method="POST">
        <input type="submit" name="deconnect" value="Se déconnecter">
    </form>';
   echo "Bienvenue " . $_SESSION['user']['prenom_user'] . " " . $_SESSION['user']['nom_user'] . " Vous êtes connecté. ";

}
?>

<?php
if (isset($_POST['submitConnect'])) {
    $id = $_POST['identifiant'];
    $password = $_POST['password'];

    // Requête sécurisée avec paramètre
    $sql = "SELECT * FROM users WHERE adresse_mail_user = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $results = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($results) {
        // Si le mot de passe est haché dans la base, utilisez password_verify()
        if ($password === $results['password_user']) {
            $_SESSION['user'] = [
                "id_user" => $results['id_user'],
                "nom_user" => $results['nom_user'],
                "prenom_user" => $results['prenom_user'],
                "age_user" => $results['age_user'],
                "adresse_mail_user" => $results['adresse_mail_user'],
            ];
            header("Location: index.php");
            exit;
        } else {
            echo "<p>Utilisateur non connecté - Mot de passe incorrect.</p>";
        }
    } else {
        echo "<p>Utilisateur non trouvé.</p>";
    }
}

// Gestion de la déconnexion (doit être en dehors du test de connexion)
if (isset($_POST['deconnect'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
    if (isset($_POST['submit'])){
        $name = $_POST['name'];
        $firstName = $_POST['firstName'];
        $age = $_POST['age'];
        $mail = $_POST['mail'];
        $password = $_POST['password'];
        
        $sql = "INSERT INTO `users`(`nom_user`, `prenom_user`, `age_user`, `adresse_mail_user`, `password_user`) VALUES (:nom,:prenom,:age,:mail,:motDePass)";
        // 
        // Préparation + Execution de la requête
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':nom', $name);
        $stmt->bindParam(':prenom', $firstName);
        $stmt->bindParam(':age', $age);
        $stmt->bindParam(':mail', $mail);
        $stmt->bindParam(':motDePass', $password);


        $stmt->execute();
    }
?>
</body>
</html>
