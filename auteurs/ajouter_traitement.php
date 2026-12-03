<?php

require_once "../config/database.php";

if (
    isset($_POST['nom']) &&
    isset($_POST['prenom'])
) {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $nationalite = htmlspecialchars($_POST['nationalite']);
    $email = htmlspecialchars($_POST['email']);

    $sql = "INSERT INTO auteurs (nom, prenom, nationalite, email)
            VALUES (?, ?, ?, ?)";

    $requete = $connexion->prepare($sql);

    $requete->execute([
        $nom,
        $prenom,
        $nationalite,
        $email
    ]);

    header("Location: liste.php");
    exit;
}

?>