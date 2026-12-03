<?php

require_once "../config/database.php";

if (
    isset($_POST['id']) &&
    isset($_POST['nom']) &&
    isset($_POST['prenom'])
) {
    $id = $_POST['id'];
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $nationalite = htmlspecialchars($_POST['nationalite']);
    $email = htmlspecialchars($_POST['email']);

    $sql = "UPDATE auteurs
            SET nom = ?, prenom = ?, nationalite = ?, email = ?
            WHERE id_auteur = ?";

    $requete = $connexion->prepare($sql);

    $requete->execute([
        $nom,
        $prenom,
        $nationalite,
        $email,
        $id
    ]);

    header("Location: liste.php");
    exit;
}

?>