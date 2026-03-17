<?php
session_start();

// Initialiser le score
if (!isset($_SESSION['score'])) {
    $_SESSION['score'] = 0;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeu - Cliquez sur les cercles</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 20px;
        }
        .circle {
            width: 50px;
            height: 50px;
            background-color: #52c234;
            border-radius: 50%;
            position: absolute;
            cursor: pointer;
        }
        .score {
            font-size: 24px;
            margin-top: 20px;
        }
        .video-container {
            display: none;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h1>Jeu : Cliquez sur les cercles !</h1>

    <div class="score">Score: <span id="score"><?php echo $_SESSION['score']; ?></span></div>

    <div class="video-container" id="video-container">
        <h2>Félicitations ! Vous avez gagné !</h2>
        <iframe width="100%" height="400px" src="https://www.youtube.com/embed/Kf-ZLqxb_-0" frameborder="0" allowfullscreen></iframe>
    </div>

    <script>
        const circlesContainer = document.body;
        let score = <?php echo $_SESSION['score']; ?>;

        // Fonction pour générer des cercles aléatoirement
        function createCircle() {
            const circle = document.createElement('div');
            circle.classList.add('circle');
            circle.style.left = Math.random() * (window.innerWidth - 50) + 'px';
            circle.style.top = Math.random() * (window.innerHeight - 50) + 'px';

            circle.onclick = () => {
                score += 5;
                document.getElementById('score').innerText = score;
                if (score >= 67) {
                    document.getElementById('video-container').style.display = 'block';
                    sessionStorage.setItem('score', score);
                    setTimeout(() => {
                        alert("Vous avez gagné !");
                    }, 500);
                }
                circle.remove();
            };

            circlesContainer.appendChild(circle);
        }

        // Créer des cercles toutes les 2 secondes
        setInterval(createCircle, 2000);
    </script>
</body>
</html>
