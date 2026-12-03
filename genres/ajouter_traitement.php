<?php
require_once "../config/database.php";

if (isset($_POST['libelle'])) {

    $libelle = htmlspecialchars($_POST['libelle']);
    $description = htmlspecialchars($_POST['description']);

    $sql = "INSERT INTO genres (libelle, description)
            VALUES (?, ?)";

    $requete = $connexion->prepare($sql);
    $requete->execute([$libelle, $description]);

    header("Location: liste.php");
    exit;
}
?>