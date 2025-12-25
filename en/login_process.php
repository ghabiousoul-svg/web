<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier si les champs email et mot de passe existent dans la requête POST
    if (isset($_POST['email']) && isset($_POST['pswd'])) {
        // Récupérer les valeurs des champs email et mot de passe
        $email = $_POST['email'];
        $pswd = $_POST['pswd'];
        // Vous pouvez ajouter une validation supplémentaire des données ici si nécessaire
        // Connexion à la base de données
        require_once "db_connection.php";
        $conn = connect_to_db();
        // Préparation de la requête SQL pour sélectionner le mot de passe correspondant à l'email fourni
        $stmt = $conn->prepare("SELECT pswd FROM client WHERE email = ?");
        $stmt->bind_param("s", $email);
        // Exécution de la requête SQL
        $stmt->execute();
        // Récupération du résultat de la requête
        $stmt->bind_result($hashed_pswd);
        $stmt->fetch();
        // Vérification si l'email existe dans la base de données
        if ($hashed_pswd !== null) {
            // Vérification si le mot de passe fourni correspond au mot de passe haché enregistré dans la base de données
            if (password_verify($pswd, $hashed_pswd)) {
                // Le mot de passe est correct, l'utilisateur est authentifié
                header("location:index2.php");
                // Redirection vers une autre page ou traitement supplémentaire
            } else {
                // Le mot de passe est incorrect
                echo "Invalid password.";
            }
        } else {
            // L'email n'existe pas dans la base de données
            echo "Email not registered.";
        }
        // Fermeture de la connexion à la base de données
        $stmt->close();
        $conn->close();
    } else {
        // Les champs email et mot de passe n'existent pas dans la requête POST
        echo "Email and password are required.";
    }
}
?>