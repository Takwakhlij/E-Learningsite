<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérification que les champs email et motdepasse sont présents
    if (isset($_POST["email"]) && isset($_POST["motdepasse"])) {
        $email = $_POST["email"];
        $motdepasse = $_POST["motdepasse"];
        
        // Debug: Afficher les données envoyées
        echo "<pre>";
        var_dump($_POST);  // Vérifie que les données sont bien envoyées
        echo "</pre>";

        // Connexion à la base de données
        $conn = new mysqli("localhost", "root", "", "smartacademy");

        // Vérification de la connexion à la base de données
        if ($conn->connect_error) {
            die("Erreur de connexion à la base de données : " . $conn->connect_error);
        }

        // Préparation de la requête SQL pour vérifier l'email etudiant
        $sql = "SELECT * FROM etudiant WHERE adresseEmail=? ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultat = $stmt->get_result();

        // Vérification de l'utilisateur et du mot de passe
        if ($utilisateur = $resultat->fetch_assoc()) {
            // Vérification du mot de passe
            if ( password_verify($motdepasse, $utilisateur["motdepasse"])) {
                // L'utilisateur est connecté, on enregistre son ID dans la session
                $_SESSION["utilisateur_id"] = $utilisateur["id"];
             
                header("Location: cours.php");
                exit(); 
            } else {
                echo "Mot de passe incorrect." ;
            }
        } else {
            echo "Aucun utilisateur trouvé avec cet e-mail.";
        }

    
        $stmt->close();
        $conn->close();
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}
?>
