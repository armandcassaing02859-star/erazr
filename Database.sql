-- =====================================================
-- BASE DE DONNÉES CLIMBER - STRUCTURE
-- =====================================================

-- Table pour stocker tous les temps enregistrés
-- Chaque ligne = une session d'escalade
CREATE TABLE IF NOT EXISTS temps_escalade (
    id INT AUTO_INCREMENT PRIMARY KEY,              -- ID unique pour chaque enregistrement
    pseudo VARCHAR(50) NOT NULL,                     -- Le pseudo de l'utilisateur (lié à la session)
    niveau VARCHAR(20) NOT NULL,                     -- Le niveau choisi : Facile, Moyen ou Difficile
    temps_secondes DECIMAL(10,2) NOT NULL,          -- Le temps en secondes (ex: 125.45 secondes)
    temps_affichage VARCHAR(20) NOT NULL,           -- Le temps formaté (ex: "02:05:45")
    date_enregistrement TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Date et heure de l'enregistrement
    INDEX idx_pseudo (pseudo),                       -- Index pour accélérer les recherches par pseudo
    INDEX idx_niveau (niveau),                       -- Index pour accélérer les recherches par niveau
    INDEX idx_date (date_enregistrement)            -- Index pour trier par date
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- EXPLICATION DE LA STRUCTURE
-- =====================================================

-- id : Clé primaire auto-incrémentée, chaque temps a un numéro unique
-- pseudo : Le nom d'utilisateur (récupéré depuis $_SESSION['pseudo'])
-- niveau : Le niveau de difficulté choisi avant de lancer le chrono
-- temps_secondes : Le temps converti en secondes pour faciliter les calculs et comparaisons
-- temps_affichage : Le format lisible MM:SS:CS pour l'affichage
-- date_enregistrement : Timestamp automatique pour savoir quand le temps a été enregistré
-- Les INDEX permettent d'optimiser les requêtes SQL (recherches plus rapides)