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

// Ajouter un livre
if (isset($_POST['submitAddBook'])) {
    $sql = "INSERT INTO livres (nom_livre, annee, id_ecrivain, id_genre) 
            VALUES (:nom_livre, :annee, :id_ecrivain, :id_genre)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom_livre' => $_POST['nom_livre'],
        ':annee' => $_POST['annee'],
        ':id_ecrivain' => $_POST['ecrivains'],
        ':id_genre' => $_POST['genres']
    ]);
}


// Récupération des écrivains pour la liste déroulante
$ecrivains = $pdo->query("SELECT * FROM ecrivains")->fetchAll(PDO::FETCH_ASSOC);
// Récupération des genres pour la liste déroulante
$genres = $pdo->query("SELECT * FROM genres")->fetchAll(PDO::FETCH_ASSOC);
// Recupération des livres pour la liste déroulante
$livres = $pdo->query("SELECT * FROM livres")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Bibliothèque</title>
    <style>
    .styled-table {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        margin-top: 10px;
    }

    .styled-table th, .styled-table td {
        border: 1px solid #dddddd;
        padding: 8px 12px;
        text-align: left;
    }

    .styled-table th {
        background-color: #f2f2f2;
    }

    .styled-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .styled-table tr:hover {
        background-color: #f1f1f1;
    }
</style>

</head>
<body>
    <h1>Ajouter un utilisateur</h1>
    <form method="POST">
        <label>Nom :</label><br>
        <input type="text" name="nom"><br>
        <label>Prénom :</label><br>
        <input type="text" name="prenom"><br>
        <label>Email :</label><br>
        <input type="email" name="email"><br>
        <input type="submit" name="submitAddUser" value="Ajouter utilisateur">
    </form>

    <h1>Ajouter un écrivain</h1>
    <form method="POST">
        <label>Nom :</label><br>
        <input type="text" name="nom_auteur"><br>
        <label>Prénom :</label><br>
        <input type="text" name="prenom_auteur"><br>
        <label>Nationalité :</label><br>
        <input type="text" name="nationalite"><br>
        <input type="submit" name="submitAddAuthor" value="Ajouter écrivain">
    </form>

    <h1>Ajouter un livre</h1>
    <form method="POST">
        <label>Titre du livre :</label><br>
        <input type="text" name="nom_livre"><br>
        <label>Année de publication :</label><br>
        <input type="text" name="annee"><br>
        <label>Auteur :</label><br>
        <select name="ecrivains" required>
            <option value="">-- Sélectionnez un écrivain --</option>
            <?php foreach ($ecrivains as $ecrivain): ?>
                <option value="<?= $ecrivain['id_ecrivain'] ?>">
                    <?= $ecrivain['nom_ecrivain'] . " " . $ecrivain['prenom_ecrivain'] ?>
                </option>
            <?php endforeach; ?>
        </select><br>
        <label>Genre :</label><br>
    <select name="genres" required>
        <option value="">-- Sélectionnez un genre --</option>
        <?php foreach ($genres as $g): ?>
            <option value="<?= $g['id_genre'] ?>"><?= $g['type_genre'] ?></option>
        <?php endforeach; ?>
    </select><br>
        <input type="submit" name="submitAddBook" value="Ajouter livre">
    </form>
    <h2>Livres disponibles</h2>

<?php
$livres_disponibles = $pdo->query("SELECT l.id_livres, l.nom_livre, l.annee, e.nom_ecrivain, e.prenom_ecrivain, g.type_genre 
    FROM livres l
    JOIN ecrivains e ON l.id_ecrivain = e.id_ecrivain
    JOIN genres g ON l.id_genre = g.id_genre
    WHERE l.disponible = 1
    ORDER BY l.nom_livre ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if ($livres_disponibles): ?>
    <table class="styled-table">
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Année</th>
            <th>Genre</th>
        </tr>
        <?php foreach ($livres_disponibles as $livre): ?>
            <tr>
                <td><?= $livre['id_livres'] ?></td>
                <td><?= htmlspecialchars($livre['nom_livre']) ?></td>
                <td><?= htmlspecialchars($livre['prenom_ecrivain'] . ' ' . $livre['nom_ecrivain']) ?></td>
                <td><?= $livre['annee'] ?></td>
                <td><?= htmlspecialchars($livre['type_genre']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Aucun livre disponible actuellement.</p>
<?php endif; ?>

    <!-- AJOUT GENRE -->
<h1>Ajouter un genre</h1>
<form method="POST">
    <input type="text" name="type_genre" placeholder="Genre littéraire">
    <input type="submit" name="submitAddGenre" value="Ajouter genre">
</form>

<?php
if (isset($_POST['submitAddGenre'])) {
    $stmt = $pdo->prepare("INSERT INTO genres (type_genre) VALUES (:genre)");
    $stmt->execute([':genre' => $_POST['type_genre']]);
}
?>
<!-- AJOUT EMPRUNT -->
<h1>Enregistrer un emprunt</h1>

<form method="POST">
    <label>Utilisateur :</label>
    <select name="id_utilisateurs" required>
        <option value="">-- Utilisateur --</option>
        <?php
        $users = $pdo->query("SELECT * FROM utilisateurs")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($users as $u) {
            echo "<option value='{$u['id_utilisateurs']}'>{$u['prenom_utilisateur']} {$u['nom_utilisateur']}</option>";
        }
        ?>
    </select>

    <label>Livre :</label>
    <select name="id_livres" required>
        <option value="">-- Livre disponible --</option>
        <?php
        $livres = $pdo->query("SELECT * FROM livres")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($livres as $l) {
            echo "<option value='{$l['id_livres']}'>{$l['nom_livre']}</option>";
        }
        ?>
    </select>

    <label>Date de retour prévue :</label>
    <input type="date" name="retour_emprunt" required>

    <input type="submit" name="submitEmprunt" value="Valider l'emprunt">
</form>

<?php
if (isset($_POST['submitEmprunt'])) {
    $id_utilisateurs = $_POST['id_utilisateurs'];
    $id_livres = $_POST['id_livres'];
    $retour_emprunt = $_POST['retour_emprunt'];

    if (!empty($id_utilisateurs) && !empty($id_livres) && !empty($retour_emprunt)) {
        $stmt = $pdo->prepare("INSERT INTO emprunts (date_emprunt, retour_emprunt, id_livres, id_utilisateurs) 
                               VALUES (CURDATE(), :retour_emprunt, :id_livres, :id_utilisateurs)");
        $stmt->execute([
            ':retour_emprunt' => $retour_emprunt,
            ':id_livres' => $id_livres,
            ':id_utilisateurs' => $id_utilisateurs
        ]);
         header("Location: " . $_SERVER['PHP_SELF']);
         exit;

        echo "<p style='color:green;'>Emprunt enregistré avec succès !</p>";
    } else {
        echo "<p style='color:red;'>Veuillez remplir tous les champs.</p>";
    }
}
if (isset($_GET['retour']) && is_numeric($_GET['retour'])) {
    $id_emprunt = (int)$_GET['retour'];

    // On récupère le livre concerné
    $stmt = $pdo->prepare("SELECT id_livres FROM emprunts WHERE id_emprunt = :id");
    $stmt->execute([':id' => $id_emprunt]);
    $livre = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($livre) {
        $id_livre = $livre['id_livres'];

        // Remettre le livre comme disponible
        $pdo->beginTransaction();
        try {
    $stmt = $pdo->prepare("INSERT INTO emprunts (date_emprunt, retour_emprunt, id_livres, id_utilisateurs) 
                           VALUES (CURDATE(), :retour_emprunt, :id_livres, :id_utilisateurs)");
    $stmt->execute([
        ':retour_emprunt' => $retour_emprunt,
        ':id_livres' => $id_livres,
        ':id_utilisateurs' => $id_utilisateurs
    ]);

    // Mise à jour : le livre devient indisponible
    $stmt = $pdo->prepare("UPDATE livres SET disponible = 0 WHERE id_livres = :id_livres");
    $stmt->execute([':id_livres' => $id_livres]);

    $pdo->commit();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    echo "<p style='color:red;'>Erreur : " . $e->getMessage() . "</p>";
}
        // Supprimer l'emprunt
        $stmt = $pdo->prepare("DELETE FROM emprunts WHERE id_emprunt = :id");
        $stmt->execute([':id' => $id_emprunt]);

        echo "<p style='color:green;'>Livre retourné avec succès !</p>";
    } else {
        echo "<p style='color:red;'>Emprunt non trouvé.</p>";
    }
}

?>
<h2>Liste des emprunts</h2>
<?php
$emprunts = $pdo->query("SELECT e.id_emprunt, u.prenom_utilisateur, u.nom_utilisateur, l.nom_livre, 
                                e.date_emprunt, e.retour_emprunt
                         FROM emprunts e 
                         JOIN utilisateurs u ON e.id_utilisateurs = u.id_utilisateurs 
                         JOIN livres l ON e.id_livres = l.id_livres")
                ->fetchAll(PDO::FETCH_ASSOC);

if ($emprunts):
?>
    <table class="styled-table">
        <tr>
            <th>ID</th>
            <th>Utilisateur</th>
            <th>Livre</th>
            <th>Date d'emprunt</th>
            <th>Date de retour</th>
            <th>Action</th>
        </tr>
        <?php foreach ($emprunts as $emp): ?>
            <tr>
                <td><?= $emp['id_emprunt'] ?></td>
                <td><?= htmlspecialchars($emp['nom_utilisateur'] . ' ' . $emp['prenom_utilisateur']) ?></td>
                <td><?= htmlspecialchars($emp['nom_livre']) ?></td>
                <td><?= $emp['date_emprunt'] ?></td>
                <td><?= $emp['retour_emprunt'] ?></td>
                <td>
                    <a href="?retour=<?= $emp['id_emprunt'] ?>" onclick="return confirm('Confirmer le retour du livre ?')">Retourner</a>
                </td>

            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Aucun emprunt enregistré pour le moment.</p>
<?php endif; ?>


</body>
</html>
