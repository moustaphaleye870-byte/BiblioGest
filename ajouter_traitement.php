<?php
require_once "../config/database.php";

if (
    isset($_POST['titre'], $_POST['id_auteur'], $_POST['id_genre'])
) {
    $titre = trim($_POST['titre']);
    $isbn = trim($_POST['isbn'] ?? '');
    $annee = $_POST['annee_publication'] ?: null;
    $id_auteur = $_POST['id_auteur'];
    $id_genre = $_POST['id_genre'];

    $sql = "INSERT INTO ouvrages
            (titre, isbn, annee_publication, id_auteur, id_genre)
            VALUES (?, ?, ?, ?, ?)";

    $requete = $connexion->prepare($sql);

    $requete->execute([
        $titre,
        $isbn ?: null,
        $annee,
        $id_auteur,
        $id_genre
    ]);

    header("Location: liste.php");
    exit;
}
?>