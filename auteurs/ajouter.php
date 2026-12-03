<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un auteur</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Ajouter un auteur</h1>

    <form action="ajouter_traitement.php" method="POST">

        <label>Nom :</label>
        <input type="text" name="nom" required>
        <br><br>

        <label>Prénom :</label>
        <input type="text" name="prenom" required>
        <br><br>

        <label>Nationalité :</label>
        <input type="text" name="nationalite">
        <br><br>

        <label>Email :</label>
        <input type="email" name="email">
        <br><br>

        <button type="submit">Enregistrer</button>

    </form>

</body>
</html>