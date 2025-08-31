<?php

include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_prenom = $_POST["nom_prenom"] ?? "";
    $niveau = $_POST["level"] ?? "";
    $section = $_POST["section"] ?? "";
    $motdepasse = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $email = $_POST["email"] ?? "";
    $numeroTLF = $_POST["phone"] ?? "";
    $categorie = $_POST["category"] ?? ""; 

    // Séparer nom et prénom
    $nom_prenom_parts = explode(" ", $nom_prenom);
    $nom = $nom_prenom_parts[0];
    $prenom = $nom_prenom_parts[1] ?? "";

    // Vérification des mots de passe
    if ($motdepasse !== $confirm_password) {
        echo "Les mots de passe ne correspondent pas.";
        exit;
    }

    // Hash du mot de passe
    $motdepasse = password_hash($motdepasse, PASSWORD_DEFAULT);

    if (!$conn) {
        die("Erreur de connexion à la base de données.");
    }

    $sql = "INSERT INTO etudiant (nom, prenom, niveau, section, motdepasse, adresseEmail, numTLF, categorie) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssssss", $nom, $prenom, $niveau, $section, $motdepasse, $email, $numeroTLF, $categorie);

        if ($stmt->execute()) {
            echo "Inscription réussie.";
        } else {
            echo "Erreur : " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Erreur de préparation de la requête : " . $conn->error;
    }
} else {
    echo "Aucune donnée reçue.";
}
?>
