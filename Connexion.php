<?php
session_start();

$mysqli = new mysqli("localhost", "root", "root", "base");

// Vérifier la connexion
if ($mysqli->connect_error) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}

if ($_POST) {
    $pseudo = $mysqli->real_escape_string($_POST['pseudo']);
    $mdp = $mysqli->real_escape_string($_POST['mdp']);
    
    // Requête pour vérifier si l'utilisateur existe
    $query = "SELECT * FROM base WHERE pseudo = '$pseudo' AND mdp = '$mdp'";
    $result = $mysqli->query($query);
    
    if ($result->num_rows > 0) {
        // Connexion réussie
        $user = $result->fetch_assoc();
        $_SESSION['pseudo'] = $user['pseudo'];
        header("Location: menue.php");
        exit();
    } else {
        // Identifiants incorrects
        $_SESSION['error'] = "Pseudo ou mot de passe incorrect";
        header("Location: conexion.html");
        exit();
    }
}

$mysqli->close();
?>
