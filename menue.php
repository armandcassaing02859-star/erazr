<?php
session_start();

// Vérifier si la personne est bien connecter
$pseudo = $_SESSION['pseudo'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Climber - Menu</title>
    <style>
        

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(#764ba2 100%);
           
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px 40px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 32px;
            color: #667eea;
            font-weight: 700;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .username {
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }

        .logout-btn {
            padding: 10px 25px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .welcome-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .welcome-card h2 {
            font-size: 36px;
            color: #333;
            margin-bottom: 20px;
        }

        .welcome-card p {
            font-size: 18px;
            color: #666;
            margin-bottom: 40px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .menu-item {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 40px 30px;
            border-radius: 15px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .menu-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .menu-item h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }

        .menu-item p {
            font-size: 14px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Climber</h1>
        <div class="user-info">
            <span class="username">👤 <?php echo htmlspecialchars($pseudo); ?></span>
            <button class="logout-btn" onclick="window.location.href='logout.php'"><i class="fa fa-sign-out" aria-hidden="true"></i></button>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h2>Bienvenue, <?php echo htmlspecialchars($pseudo); ?> !</h2>
            <p>Vous êtes maintenant connecté à Climber</p>

            <div class="menu-grid">
                <div class="menu-item" onclick="window.location.href='niveau.php'">
                    <h3>🏔️ Mon niveau</h3>
                    <p>Choisir un niveau</p>
                </div>
                <div class="menu-item" onclick="window.location.href='statistique.php'">
                    <h3>📊 Statistiques</h3>
                    <p>Suivez votre progression</p>
                </div>
                <div class="menu-item" onclick="window.location.href='parametres.php'">
                <div class="menu-item">
                    <h3>⚙️ Paramètres</h3>
                    <p>Gérez votre compte</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>