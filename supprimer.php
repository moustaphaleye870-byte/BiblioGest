<?php
require_once "../config/database.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $requete = $connexion->prepare(
        "DELETE FROM ouvrages WHERE id_ouvrage = ?"
    );

    $requete->execute([$id]);

    header("Location: liste.php");
    exit;
}
?>