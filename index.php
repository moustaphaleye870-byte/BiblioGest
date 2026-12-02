<?php
require_once "config/database.php";

$totalAuteurs = $connexion->query("SELECT COUNT(*) FROM auteurs")->fetchColumn();
$totalGenres = $connexion->query("SELECT COUNT(*) FROM genres")->fetchColumn();
$totalOuvrages = $connexion->query("SELECT COUNT(*) FROM ouvrages")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BiblioGest - Tableau de bord</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>📚 BiblioGest</h1>
<h2>Tableau de bord</h2>

<p>Bienvenue dans votre système de gestion de bibliothèque.</p>

<br>

<h2>Statistiques générales</h2>

<table>
    <tr>
        <th>Catégorie</th>
        <th>Nombre enregistré</th>
    </tr>
    <tr>
        <td>Auteurs</td>
        <td><?= $totalAuteurs ?></td>
    </tr>
    <tr>
        <td>Genres</td>
        <td><?= $totalGenres ?></td>
    </tr>
    <tr>
        <td>Ouvrages</td>
        <td><?= $totalOuvrages ?></td>
    </tr>
</table>

<br>

<h2>Gestion de la bibliothèque</h2>

<p><a href="auteurs/liste.php">Gérer les auteurs</a></p>
<br>
<p><a href="genres/liste.php">Gérer les genres</a></p>
<br>
<p><a href="ouvrages/liste.php">Gérer les ouvrages</a></p>

</body>
</html>