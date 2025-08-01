<?php
session_start();

$host = 'localhost';
$dbname = 'bibliotheque';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connexion échouée : " . $e->getMessage());
}

// Ajouter un utilisateur
if (isset($_POST['submitAddUser'])) {
    $sql = "INSERT INTO utilisateurs (nom_utilisateur, prenom_utilisateur, email) 
            VALUES (:nom, :prenom, :email)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $_POST['nom'],
        ':prenom' => $_POST['prenom'],
        ':email' => $_POST['email']
    ]); 
}

// Ajouter un écrivain
if (isset($_POST['submitAddAuthor'])) {
    $sql = "INSERT INTO ecrivains (nom_ecrivain, prenom_ecrivain, nationalite) 
            VALUES (:nom, :prenom, :nationalite)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $_POST['nom_auteur'],
        ':prenom' => $_POST['prenom_auteur'],
        ':nationalite' => $_POST['nationalite']
    ]);
}

// Ajouter un genre
if (isset($_POST['submitAddGenre'])) {
    $stmt = $pdo->prepare("INSERT INTO genres (type_genre) VALUES (:genre)");
    $stmt->execute([':genre' => $_POST['type_genre']]);
}

// Ajouter un livre
if (isset($_POST['submitAddBook'])) {
    $sql = "INSERT INTO livres (nom_livre, annee, id_ecrivain, id_genre) 
            VALUES (:nom_livre, :annee, :id_ecrivain, :id_genre)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom_livre' => $_POST['nom_livre'],
        ':annee' => $_POST['annee'],
        ':id_ecrivain' => $_POST['ecrivain'],
        ':id_genre' => $_POST['genre']
    ]);
}

// Récupération des écrivains et genres
$ecrivains = $pdo->query("SELECT * FROM ecrivains")->fetchAll(PDO::FETCH_ASSOC);
$genres = $pdo->query("SELECT * FROM genres")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Bibliothèque</title>
</head>
<body>

<h1>Ajouter un livre</h1>
<form method="POST">
    <label>Titre du livre :</label><br>
    <input type="text" name="nom_livre"><br>

    <label>Année de publication :</label><br>
    <input type="text" name="annee"><br>

    <label>Auteur :</label><br>
    <select name="ecrivain" required>
        <option value="">-- Sélectionnez un écrivain --</option>
        <?php foreach ($ecrivains as $ecrivain): ?>
            <option value="<?= $ecrivain['id_ecrivain'] ?>">
                <?= $ecrivain['nom_ecrivain'] . " " . $ecrivain['prenom_ecrivain'] ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Genre :</label><br>
    <select name="genre" required>
        <option value="">-- Sélectionnez un genre --</option>
        <?php foreach ($genres as $g): ?>
            <option value="<?= $g['id_genre'] ?>"><?= $g['type_genre'] ?></option>
        <?php endforeach; ?>
    </select><br>

    <input type="submit" name="submitAddBook" value="Ajouter livre">
</form>

</body>
</html>
