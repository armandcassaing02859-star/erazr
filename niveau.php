<?php 
// Démarrer la session
session_start();  

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['pseudo'])) {     
    header("Location: conexion.html");     
    exit(); 
}  

// Récupérer le pseudo
$pseudo = $_SESSION['pseudo']; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>

    <!-- Lecteur Spotify -->
    <iframe src="https://open.spotify.com/embed/playlist/1WumR9TXe8TpULP4I8LKUm?si=O0z873wLRF2Ihq4OhTK8aA&pi=5C0h5CKAQxe50" width="300" height="380" frameborder="0" allowtransparency="true" allow="encrypted-media"></iframe>

    <!-- Icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous"/>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Climber - Niveau</title>

    <style>

    /* Style général de la page */
    body{
        font-family:'Segoe UI',sans-serif;
        background:linear-gradient(135deg,#667eea,#764ba2);
        display:flex;
        flex-direction:column;
        align-items:center;
        padding:40px 20px;
    }

    /* Titre */
    h1{
        font-size:72px;
        color:white;
        margin-bottom:20px;
    }

    /* Bloc principal */
    .container{
        background:rgba(255,255,255,0.95);
        padding:50px 60px;
        border-radius:25px;
        box-shadow:0 20px 60px rgba(0,0,0,0.4);
        text-align:center;
        max-width:500px;
        width:100%;
    }

    /* Boutons */
    button{
        border:none;
        border-radius:12px;
        transition:0.3s;
        color:white;
    }

    button:hover{
        transform:translateY(-5px);
    }

    button:active{
        transform:translateY(0);
    }

    /* Bouton connexion */
    .wifi-btn{
        margin-bottom:30px;
        padding:15px 35px;
        font-size:20px;
        background:linear-gradient(135deg,#3498db,#2980b9);
    }

    /* Boutons niveaux */
    .level-buttons{
        display:flex;
        flex-direction:column;
        gap:25px;
        margin-bottom:50px;
    }

    .level-btn{
        padding:20px 40px;
        font-size:24px;
        text-transform:uppercase;
    }

    /* Couleurs des niveaux */
    .facile{background:linear-gradient(135deg,#52c234,#61d345);}
    .moyen{background:linear-gradient(135deg,#f39c12,#f1c40f);}
    .difficile{background:linear-gradient(135deg,#e74c3c,#c0392b);}

    /* Chronomètre */
    .chrono-container{
        background:#f8f9fa;
        padding:30px;
        border-radius:15px;
        margin-top:20px;
    }

    .chrono-display{
        font-size:48px;
        color:#667eea;
        font-family:'Courier New',monospace;
        margin-bottom:20px;
    }

    .chrono-controls{
        display:flex;
        gap:15px;
        justify-content:center;
    }

    .chrono-btn{
        padding:12px 30px;
        font-size:16px;
        border-radius:8px;
    }

    .start-btn{background:#52c234;}
    .stop-btn{background:#e74c3c;}
    .reset-btn{background:#95a5a6;}

    /* Bouton retour */
    .back-btn{
        margin-top:30px;
        padding:12px 30px;
        font-size:16px;
        background:#667eea;
    }

    </style>
</head>

<body>

    <!-- Titre -->
    <h1>CLIMBER</h1>

    <!-- Bouton connexion -->
    <button class="wifi-btn" onclick="connect()">Connexion WiFi / Bluetooth</button>

    <div class="container">

        <!-- Choix du niveau -->
        <div class="level-buttons">
            <button class="level-btn facile" onclick="selectLevel('Facile', 1)">Facile</button>
            <button class="level-btn moyen" onclick="selectLevel('Moyen', 2)">Moyen</button>
            <button class="level-btn difficile" onclick="selectLevel('Difficile', 3)">Difficile</button>
        </div>

        <!-- Chronomètre -->
        <div class="chrono-container">

            <div class="chrono-display" id="chronoDisplay">00:00:00</div>

            <div class="chrono-controls">
                <button class="chrono-btn start-btn" onclick="startChrono()"><i class="fa fa-play"></i></button>
                <button class="chrono-btn stop-btn" onclick="stopChrono()"><i class="fa fa-pause"></i></button>
                <button class="chrono-btn reset-btn" onclick="resetChrono()"><i class="fa fa-refresh"></i></button>
                <button class="chrono-btn" onclick="enregistrerTemps()"><i class="fa fa-save"></i></button>
            </div>

        </div>

        <!-- Bouton retour -->
        <button class="back-btn" onclick="window.location.href='menue.php'">
            <i class="fa fa-home"></i>
        </button>

    </div>

<script>

// Objet du chronomètre
let chrono = {
    startTime:null,
    interval:null,
    isRunning:false,
    elapsedTime:0
};

// Niveau sélectionné
let currentLevel = '';

// Met à jour l'affichage du temps
function updateDisplay(){
    const elapsed = Date.now() - chrono.startTime + chrono.elapsedTime;

    const totalSeconds = Math.floor(elapsed/1000);
    const minutes = Math.floor(totalSeconds/60);
    const seconds = totalSeconds % 60;
    const centiseconds = Math.floor((elapsed % 1000)/10);

    document.getElementById('chronoDisplay').textContent =
        `${String(minutes).padStart(2,'0')}:${String(seconds).padStart(2,'0')}:${String(centiseconds).padStart(2,'0')}`;
}

// Démarrer le chronomètre
function startChrono(){
    if(!chrono.isRunning){
        chrono.isRunning=true;
        chrono.startTime=Date.now();
        chrono.interval=setInterval(updateDisplay,10);
    }
}

// Mettre en pause
function stopChrono(){
    if(chrono.isRunning){
        clearInterval(chrono.interval);
        chrono.elapsedTime += Date.now() - chrono.startTime;
        chrono.isRunning=false;
    }
}

// Réinitialiser le chronomètre
function resetChrono(){
    stopChrono();
    chrono.startTime=null;
    chrono.elapsedTime=0;
    document.getElementById('chronoDisplay').textContent='00:00:00';
}

// Connexion Bluetooth
let characteristic;

async function connect(){
    try{
        const device = await navigator.bluetooth.requestDevice({
            filters:[{name:'Arduino UNO R4'}],
            optionalServices:['12345678-1234-5678-1234-56789abcdef0']
        });

        const server = await device.gatt.connect();
        const service = await server.getPrimaryService('12345678-1234-5678-1234-56789abcdef0');
        characteristic = await service.getCharacteristic('12345678-1234-5678-1234-56789abcdef1');

        alert("Connexion réussie");
    }catch(error){
        alert("Connexion échouée");
    }
}

// Envoyer une valeur à l'Arduino
function send(value){
    if(!characteristic){
        alert("Pas connecté");
        return;
    }

    const data = new Uint8Array([value]);
    characteristic.writeValue(data);
}

// Sélection du niveau
function selectLevel(level, servoValue){
    currentLevel = level;
    alert('Niveau sélectionné : '+level);
    send(servoValue);
}

// Enregistrer le temps
async function enregistrerTemps(){

    if(!currentLevel){
        alert("Choisir un niveau");
        return;
    }

    const displayText = document.getElementById('chronoDisplay').textContent;
    const [minutes, secondes, centisecondes] = displayText.split(':').map(Number);

    if(minutes === 0 && secondes === 0 && centisecondes === 0){
        alert("Démarrer le chronomètre");
        return;
    }

    const data = {
        niveau: currentLevel,
        temps: displayText,
        minutes,
        secondes,
        centisecondes
    };

    try{
        const response = await fetch('enregistrer_temps.php',{
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify(data)
        });

        const result = await response.json();

        if(result.success){
            alert("Temps enregistré");
            resetChrono();
        }else{
            alert("Erreur");
        }

    }catch(error){
        alert("Erreur serveur");
    }
}

</script>

</body>
</html>