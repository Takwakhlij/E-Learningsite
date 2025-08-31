<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "smartacademy";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
} else {
    echo "Connexion à la base de données réussie.";
}
?>
