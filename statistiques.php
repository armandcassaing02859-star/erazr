<?php
session_start(); // Démarre la session pour accéder aux variables de session ($_SESSION)
date_default_timezone_set('Europe/Paris'); // Définit le fuseau horaire pour que les dates soient correctes en France

$pseudo = $_SESSION['pseudo']; // Récupère le pseudo de l'utilisateur connecté depuis la session

// Connexion à la base de données MySQL avec : serveur, utilisateur, mot de passe, nom de la BDD
$mysqli = new mysqli("localhost", "root", "root", "base");
if ($mysqli->connect_error) die("Erreur : " . $mysqli->connect_error); // Arrête tout si la connexion échoue

// Prépare une requête pour récupérer TOUS les temps de l'utilisateur, du plus récent au plus ancien
$stmt = $mysqli->prepare("SELECT * FROM temps_escalade WHERE pseudo = ? ORDER BY date_enregistrement DESC");
$stmt->bind_param("s", $pseudo); // Remplace le ? par le pseudo (type "s" = string)
$stmt->execute(); // Exécute la requête
$allTimes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Stocke tous les résultats dans un tableau associatif

// Récupère le meilleur temps pour chaque niveau (le plus long ici, à changer en ASC pour le plus court)
$bestTimes = []; // Tableau vide qui va stocker le meilleur temps par niveau
foreach (['Facile', 'Moyen', 'Difficile'] as $niveau) { // Boucle sur les 3 niveaux
    // Récupère uniquement le temps le plus grand pour ce niveau et cet utilisateur
    $stmt2 = $mysqli->prepare("SELECT * FROM temps_escalade WHERE pseudo = ? AND niveau = ? ORDER BY minutes DESC, secondes DESC, centisecondes DESC LIMIT 1");
    $stmt2->bind_param("ss", $pseudo, $niveau); // Remplace les 2 ? par pseudo et niveau (type "ss" = 2 strings)
    $stmt2->execute(); // Exécute la requête
    $row = $stmt2->get_result()->fetch_assoc(); // Récupère la ligne résultat
    if ($row) $bestTimes[$niveau] = $row; // Si un résultat existe, on le sauvegarde dans le tableau
}

$mysqli->close(); // Ferme la connexion à la BDD (bonne pratique, libère les ressources)

// Répartit tous les temps dans 3 sous-tableaux, un par niveau
$parNiveau = ['Facile' => [], 'Moyen' => [], 'Difficile' => []]; // Initialise les 3 tableaux vides
foreach ($allTimes as $t) { // Parcourt chaque temps récupéré
    if (isset($parNiveau[$t['niveau']])) // Vérifie que le niveau est bien Facile, Moyen ou Difficile
        $parNiveau[$t['niveau']][] = $t; // Ajoute le temps dans le bon sous-tableau
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"> <!-- Encodage UTF-8 pour les accents et caractères spéciaux -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Rend la page responsive sur mobile -->
    <title>Climber - Statistiques</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; } /* Supprime les marges/paddings par défaut sur tous les éléments */

        body {
            font-family: 'Segoe UI', sans-serif; /* Police principale */
            background: linear-gradient(135deg, #667eea, #764ba2); /* Fond dégradé violet */
            min-height: 100vh; /* La page occupe au minimum toute la hauteur de l'écran */
            padding: 40px 20px; /* Espace intérieur : 40px en haut/bas, 20px gauche/droite */
        }

        h1 { color: white; text-align: center; font-size: 2.5rem; margin-bottom: 30px; } /* Titre principal blanc et centré */

        /* --- SECTION MEILLEURS TEMPS (rangée du haut) --- */
        .best-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 colonnes égales */
            gap: 20px; /* Espace entre les cartes */
            margin-bottom: 30px;
        }

        .best-card {
            background: white;
            border-radius: 15px; /* Coins arrondis */
            padding: 20px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2); /* Ombre portée pour l'effet de relief */
        }

        .best-card h3 { font-size: 1rem; color: #888; margin-bottom: 8px; } /* Sous-titre gris */
        .best-card .time { font-size: 2rem; font-family: monospace; font-weight: 700; } /* Temps en gros, police monospace pour aligner les chiffres */
        .best-card .date { font-size: 0.8rem; color: #aaa; margin-top: 6px; } /* Date en petit et gris clair */

        /* Bordure colorée en haut de chaque carte selon le niveau */
        .facile    { border-top: 5px solid #52c234; } /* Vert pour Facile */
        .moyen     { border-top: 5px solid #f39c12; } /* Orange pour Moyen */
        .difficile { border-top: 5px solid #e74c3c; } /* Rouge pour Difficile */

        /* Couleur du temps affiché selon le niveau */
        .facile    .time { color: #52c234; }
        .moyen     .time { color: #f39c12; }
        .difficile .time { color: #e74c3c; }

        /* --- SECTION HISTORIQUE (3 colonnes du bas) --- */
        .columns {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 colonnes égales */
            gap: 20px;
            margin-bottom: 30px;
        }

        .col {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .col h2 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 3px solid; /* Ligne de séparation colorée sous le titre */
        }

        /* Couleur du titre et de la ligne selon le niveau */
        .facile    h2 { border-color: #52c234; color: #52c234; }
        .moyen     h2 { border-color: #f39c12; color: #f39c12; }
        .difficile h2 { border-color: #e74c3c; color: #e74c3c; }

        /* Chaque ligne de l'historique (temps + date sur la même ligne) */
        .entry {
            display: flex;
            justify-content: space-between; /* Temps à gauche, date à droite */
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0; /* Ligne séparatrice légère entre chaque entrée */
            font-size: 0.9rem;
        }

        .entry:last-child { border-bottom: none; } /* Pas de bordure sur la dernière entrée */
        .entry .t { font-family: monospace; font-weight: 700; font-size: 1rem; } /* Temps en gras */
        .entry .d { color: #aaa; font-size: 0.8rem; } /* Date en gris clair et petit */

        .empty { color: #ccc; text-align: center; padding: 20px; } /* Message affiché si aucun essai */

        /* --- BOUTON RETOUR AU MENU --- */
        .back-btn {
            display: block;
            width: fit-content; /* La largeur s'adapte au contenu */
            margin: 0 auto; /* Centré horizontalement */
            padding: 12px 35px;
            background: white;
            color: #667eea;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none; /* Supprime le soulignement du lien */
            font-size: 1rem;
            transition: transform 0.2s; /* Animation douce au survol */
        }
        .back-btn:hover { transform: translateY(-2px); } /* Légère remontée au survol */

        /* --- RESPONSIVE MOBILE --- */
        @media (max-width: 700px) {
            .best-row, .columns { grid-template-columns: 1fr; } /* Sur mobile : 1 seule colonne au lieu de 3 */
        }
    </style>
</head>
<body>
    <!-- Titre avec le pseudo de l'utilisateur connecté -->
    <h1>📊 Mes Statistiques — <?php echo htmlspecialchars($pseudo); /* htmlspecialchars évite les injections HTML */ ?></h1>

    <?php if (empty($allTimes)): /* Si le tableau est vide, l'utilisateur n'a aucun temps enregistré */ ?>
        <p style="color:white;text-align:center;font-size:1.2rem;">Aucun temps enregistré. Commencez à grimper ! 🧗</p>
    <?php else: /* Sinon on affiche les stats */ ?>

    <!-- Rangée des meilleurs temps (1 carte par niveau) -->
    <div class="best-row">
        <?php foreach (['Facile' => 'facile', 'Moyen' => 'moyen', 'Difficile' => 'difficile'] as $niveau => $cls): ?>
        <!-- $niveau = "Facile"/"Moyen"/"Difficile", $cls = la classe CSS correspondante en minuscule -->
        <div class="best-card <?php echo $cls; ?>">
            <h3>🏆 Meilleur — <?php echo $niveau; ?></h3>
            <?php if (isset($bestTimes[$niveau])): /* Vérifie qu'un meilleur temps existe pour ce niveau */ ?>
                <div class="time"><?php echo htmlspecialchars($bestTimes[$niveau]['temps']); ?></div>
                <div class="date"><?php echo date('d/m/Y à H:i', strtotime($bestTimes[$niveau]['date_enregistrement'])); /* Formate la date lisiblement */ ?></div>
            <?php else: ?>
                <div class="empty">—</div> <!-- Tiret si aucun temps pour ce niveau -->
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- 3 colonnes avec l'historique complet par niveau -->
    <div class="columns">
        <?php foreach (['Facile' => 'facile', 'Moyen' => 'moyen', 'Difficile' => 'difficile'] as $niveau => $cls): ?>
        <div class="col <?php echo $cls; ?>">
            <!-- Titre de la colonne avec le nombre d'essais entre parenthèses -->
            <h2><?php echo $niveau; ?> (<?php echo count($parNiveau[$niveau]); ?>)</h2>

            <?php if (empty($parNiveau[$niveau])): /* Aucun temps pour ce niveau */ ?>
                <div class="empty">Aucun essai</div>
            <?php else: ?>
                <?php foreach ($parNiveau[$niveau] as $t): /* Boucle sur chaque temps de ce niveau */ ?>
                <div class="entry">
                    <span class="t"><?php echo htmlspecialchars($t['temps']); /* Affiche le temps ex: 01:23:45 */ ?></span>
                    <span class="d"><?php echo date('d/m/Y H:i', strtotime($t['date_enregistrement'])); /* Affiche la date formatée */ ?></span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>

    <!-- Lien de retour vers le menu principal -->
    <a href="menue.php" class="back-btn">⬅ Retour au menu</a>
</body>
</html>