<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['pseudo'])) {
    header("Location: conexion.html");
    exit();
}

$pseudo = $_SESSION['pseudo'];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($confirm_password === 'gmt') {
        // Si le mot de passe est "gmt", rediriger vers le jeu
        header("Location:jeu.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Mon Compte</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous"/>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
            color: #fff;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        h1 {
            font-size: 36px;
            margin-bottom: 20px;
            text-align: center;
        }
        .param-form {
            display: grid;
            gap: 20px;
        }
        .param-form label {
            font-size: 16px;
        }
        .param-form input[type="text"], .param-form input[type="email"], .param-form input[type="password"] {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .param-form button {
            background-color: #52c234;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .param-form button:hover {
            background-color: #45a229;
        }
        .back-btn {
            background-color: #667eea;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            margin-top: 20px;
            transition: background-color 0.3s;
        }
        .back-btn:hover {
            background-color: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fa fa-cogs"></i> Paramètres de Compte</h1>

        <form class="param-form" action="parametre.php" method="POST">
            <div>
                <label for="pseudo">Pseudo</label>
                <input type="text" id="pseudo" name="pseudo" value="<?php echo htmlspecialchars($pseudo); ?>" disabled />
            </div>

            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>" required />
            </div>

            <div>
                <label for="password">Nouveau Mot de Passe</label>
                <input type="password" id="password" name="password" placeholder="Entrez un nouveau mot de passe" />
            </div>

            <div>
                <label for="confirm_password">Confirmer Mot de Passe</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirmez le mot de passe" />
            </div>

            <button type="submit" name="update_settings">Mettre à jour</button>
        </form>

        <a href="menue.php" class="back-btn"><i class="fa fa-arrow-left"></i> Retour à l'accueil</a>
    </div>

</body>
</html>
