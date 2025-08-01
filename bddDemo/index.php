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
<form method="POST">
    <label>Nom</label>
    <input type="text" name="nom" placeholder="Entrez le nom"><br>
    <label>Prénom</label>
    <input type="text" name="prenom" placeholder="Entrez le prénom"><br>
    <label>age</label>
    <input type="number" name="age" placeholder="Entrez l'âge"><br>
    <label>Email</label>
    <input type="email" name="email" placeholder="Entrez l'adresse e-mail"><br>
    <label>Mot de passe</label>
    <input type="password" name="password" placeholder="Entrez le mot de passe"><br>
    <input type="submit" name="submitAddUser" value="Ajouter un utilisateur">
</form>
<?php
if (isset($_POST['submitAddUser'])) {
    $name = $_POST['nom'];
    $firstName = $_POST['prenom'];
    $age = $_POST['age'];
    $mail = $_POST['email'];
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

