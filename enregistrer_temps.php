<?php
session_start();

// Configuration du fuseau horaire
date_default_timezone_set('Europe/Paris');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['pseudo'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit();
}

// Connexion à la base de données
$mysqli = new mysqli("localhost", "root", "root", "base");

if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Erreur de connexion à la base de données']);
    exit();
}

// Récupérer les données POST
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $pseudo = $_SESSION['pseudo'];
    $niveau = $mysqli->real_escape_string($data['niveau']);
    $temps = $mysqli->real_escape_string($data['temps']);
    $minutes = intval($data['minutes']);
    $secondes = intval($data['secondes']);
    $centisecondes = intval($data['centisecondes']);
    
    // Insérer le temps dans la base de données
    $query = "INSERT INTO temps_escalade (pseudo, niveau, temps, minutes, secondes, centisecondes, date_enregistrement) 
              VALUES ('$pseudo', '$niveau', '$temps', $minutes, $secondes, $centisecondes, NOW())";
    
    if ($mysqli->query($query)) {
        echo json_encode(['success' => true, 'message' => 'Temps enregistré avec succès !']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement : ' . $mysqli->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
}

$mysqli->close();
?>