
<?php
require_once "../config/database.php";

$recherche = $_GET['recherche'] ?? '';

$sql = "SELECT ouvrages.*, auteurs.nom, auteurs.prenom, genres.libelle
        FROM ouvrages
        INNER JOIN auteurs ON ouvrages.id_auteur = auteurs.id_auteur
        INNER JOIN genres ON ouvrages.id_genre = genres.id_genre
        WHERE ouvrages.titre LIKE ? OR ouvrages.isbn LIKE ?";

$requete = $connexion->prepare($sql);

$mot = "%" . $recherche . "%";
$requete->execute([$mot, $mot]);

$ouvrages = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des ouvrages</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Liste des ouvrages</h1>

<a href="ajouter.php">+ Ajouter un ouvrage</a>

<h2>Rechercher un ouvrage</h2>

<form method="GET" action="liste.php">
    <input
        type="text"
        name="recherche"
        placeholder="Entrer le titre ou l'ISBN"
        value="<?= htmlspecialchars($recherche) ?>"
    >

    <button type="submit">Rechercher</button>
    <a href="liste.php">Réinitialiser</a>
</form>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>ISBN</th>
        <th>Année</th>
        <th>Auteur</th>
        <th>Genre</th>
        <th>Action</th>
    </tr>

    <?php foreach ($ouvrages as $ouvrage) { ?>
    <tr>
        <td><?= $ouvrage['id_ouvrage'] ?></td>
        <td><?= htmlspecialchars($ouvrage['titre']) ?></td>
        <td><?= htmlspecialchars($ouvrage['isbn'] ?? '') ?></td>
        <td><?= $ouvrage['annee_publication'] ?></td>
        <td>
            <?= htmlspecialchars($ouvrage['prenom'] . ' ' . $ouvrage['nom']) ?>
        </td>
        <td><?= htmlspecialchars($ouvrage['libelle']) ?></td>
        <td>
            <a href="modifier.php?id=<?= $ouvrage['id_ouvrage'] ?>">Modifier</a>
            |
            <a href="supprimer.php?id=<?= $ouvrage['id_ouvrage'] ?>"
               onclick="return confirm('Supprimer cet ouvrage ?')">
               Supprimer
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php if (count($ouvrages) == 0) { ?>
    <p>Aucun ouvrage trouvé.</p>
<?php } ?>

</body>
</html>
