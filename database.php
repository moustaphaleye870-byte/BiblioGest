
<?php

$host = "localhost";
$dbname = "bibliogest";
$username = "root";
$password = "";

try {
    $connexion = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    echo "Connexion à la base de données réussie !";

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

?>
