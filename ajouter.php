<?php
require_once "../config/database.php";

$auteurs = $connexion->query("SELECT * FROM auteurs")->fetchAll(PDO::FETCH_ASSOC);
$genres = $connexion->query("SELECT * FROM genres")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un ouvrage</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Ajouter un ouvrage</h1>

<form action="ajouter_traitement.php" method="POST">

    <label>Titre :</label>
    <input type="text" name="titre" required>
    <br><br>

    <label>ISBN :</label>
    <input type="text" name="isbn">
    <br><br>

    <label>Année de publication :</label>
    <input type="number" name="annee_publication" min="1000" max="2155">
    <br><br>

    <label>Auteur :</label>
    <select name="id_auteur" required>
        <option value="">Choisir un auteur</option>
        <?php foreach ($auteurs as $auteur) { ?>
            <option value="<?= $auteur['id_auteur'] ?>">
                <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Genre :</label>
    <select name="id_genre" required>
        <option value="">Choisir un genre</option>
        <?php foreach ($genres as $genre) { ?>
            <option value="<?= $genre['id_genre'] ?>">
                <?= htmlspecialchars($genre['libelle']) ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <button type="submit">Enregistrer</button>

</form>

</body>
</html>