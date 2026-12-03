<?php
require_once "../config/database.php";

$id = $_GET['id'];

$requete = $connexion->prepare(
    "SELECT * FROM auteurs WHERE id_auteur = ?"
);
$requete->execute([$id]);

$auteur = $requete->fetch(PDO::FETCH_ASSOC);

if (!$auteur) {
    die("Auteur introuvable.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un auteur</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Modifier un auteur</h1>

<form action="modifier_traitement.php" method="POST">

    <input type="hidden" name="id" value="<?= $auteur['id_auteur'] ?>">

    Nom :
    <input type="text" name="nom" value="<?= htmlspecialchars($auteur['nom']) ?>" required>
    <br><br>

    Prénom :
    <input type="text" name="prenom" value="<?= htmlspecialchars($auteur['prenom']) ?>" required>
    <br><br>

    Nationalité :
    <input type="text" name="nationalite" value="<?= htmlspecialchars($auteur['nationalite'] ?? '') ?>">
    <br><br>

    Email :
    <input type="email" name="email" value="<?= htmlspecialchars($auteur['email'] ?? '') ?>">
    <br><br>

    <button type="submit">Enregistrer les modifications</button>

</form>

</body>
</html>