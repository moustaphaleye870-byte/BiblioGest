<?php
require_once "../config/database.php";

$id = $_GET['id'];

$requete = $connexion->prepare(
    "SELECT * FROM ouvrages WHERE id_ouvrage = ?"
);
$requete->execute([$id]);

$ouvrage = $requete->fetch(PDO::FETCH_ASSOC);

$auteurs = $connexion->query("SELECT * FROM auteurs")->fetchAll(PDO::FETCH_ASSOC);
$genres = $connexion->query("SELECT * FROM genres")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un ouvrage</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Modifier un ouvrage</h1>

<form action="modifier_traitement.php" method="POST">

    <input type="hidden" name="id"
           value="<?= $ouvrage['id_ouvrage'] ?>">

    <label>Titre :</label>
    <input type="text" name="titre"
           value="<?= htmlspecialchars($ouvrage['titre']) ?>" required>

    <br><br>

    <label>ISBN :</label>
    <input type="text" name="isbn"
           value="<?= htmlspecialchars($ouvrage['isbn'] ?? '') ?>">

    <br><br>

    <label>Année de publication :</label>
    <input type="number" name="annee_publication"
           value="<?= $ouvrage['annee_publication'] ?>">

    <br><br>

    <label>Auteur :</label>
    <select name="id_auteur">
        <?php foreach ($auteurs as $auteur) { ?>
            <option value="<?= $auteur['id_auteur'] ?>"
                <?= $auteur['id_auteur'] == $ouvrage['id_auteur'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Genre :</label>
    <select name="id_genre">
        <?php foreach ($genres as $genre) { ?>
            <option value="<?= $genre['id_genre'] ?>"
                <?= $genre['id_genre'] == $ouvrage['id_genre'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($genre['libelle']) ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <button type="submit">Enregistrer les modifications</button>

</form>

</body>
</html>