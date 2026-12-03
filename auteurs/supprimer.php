<?php

require_once "../config/database.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM auteurs WHERE id_auteur = ?";
    $requete = $connexion->prepare($sql);
    $requete->execute([$id]);

    header("Location: liste.php");
    exit;
}

?>