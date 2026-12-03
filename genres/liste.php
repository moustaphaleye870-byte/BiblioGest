<?php
require_once "../config/database.php";

$requete = $connexion->query("SELECT * FROM genres");
$genres = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des genres</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Liste des genres</h1>

    <a href="ajouter.php">+ Ajouter un genre</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Libellé</th>
            <th>Description</th>
            <th>Action</th>
        </tr>

        <?php foreach ($genres as $genre) { ?>
            <tr>
                <td><?= $genre['id_genre'] ?></td>
                <td><?= htmlspecialchars($genre['libelle']) ?></td>
                <td><?= htmlspecialchars($genre['description'] ?? '') ?></td>
                <td>
                    <a href="supprimer.php?id=<?= $genre['id_genre'] ?>"
                       onclick="return confirm('Supprimer ce genre ?')">
                        Supprimer
                    </a>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>