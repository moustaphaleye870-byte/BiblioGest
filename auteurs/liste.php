<?php
require_once "../config/database.php";

$requete = $connexion->query("SELECT * FROM auteurs");

$auteurs = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des auteurs</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Liste des auteurs</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Nationalité</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        <?php foreach ($auteurs as $auteur) { ?>
        <a href="ajouter.php">+ Ajouter un auteur</a>
<br><br>
            <tr>
                <td><?= $auteur['id_auteur'] ?></td>
                <td><?= $auteur['nom'] ?></td>
                <td><?= $auteur['prenom'] ?></td>
                <td><?= $auteur['nationalite'] ?></td>
                <td><?= $auteur['email'] ?></td>
                <td>
    <a href="supprimer.php?id=<?= $auteur['id_auteur'] ?>"
       onclick="return confirm('Voulez-vous vraiment supprimer cet auteur ?')">
        Supprimer
    </a>
    <a href="modifier.php?id=<?= $auteur['id_auteur'] ?>">
    Modifier
</a>
|
</td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>