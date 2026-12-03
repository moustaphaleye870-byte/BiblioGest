<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un genre</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Ajouter un genre</h1>

    <form action="ajouter_traitement.php" method="POST">

        <label>Libellé :</label>
        <input type="text" name="libelle" required>
        <br><br>

        <label>Description :</label>
        <textarea name="description"></textarea>
        <br><br>

        <button type="submit">Enregistrer</button>

    </form>

</body>
</html>