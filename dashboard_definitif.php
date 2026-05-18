<?php
// DASHBOARD DÉFINITIF - SOLUTION ULTRA-SIMPLE
session_start();

// VÉRIFICATION SIMPLE
if (!isset($_SESSION['connecte']) || $_SESSION['connecte'] !== true) {
    header('Location: connexion_definitive.php');
    exit;
}

$nom = $_SESSION['nom'] ?? '';
$email = $_SESSION['email'] ?? '';
$heure = $_SESSION['heure'] ?? '';

// DÉCONNEXION
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: connexion_definitive.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Définitif</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        .header {
            background: linear-gradient(135deg, #84cc16, #65a30d);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        .logout {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .logout:hover {
            background: rgba(255,255,255,0.3);
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .success-box {
            background: #d4edda;
            color: #155724;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #28a745;
            text-align: center;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid #84cc16;
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #84cc16;
        }
        .courses {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .course {
            background: white;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .course h3 {
            color: #333;
            margin-bottom: 10px;
        }
        .progress {
            background: #e0e0e0;
            height: 10px;
            border-radius: 5px;
            margin: 10px 0;
            overflow: hidden;
        }
        .progress-bar {
            background: #84cc16;
            height: 100%;
            transition: width 0.3s;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #84cc16;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #65a30d;
        }
        .session-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="?logout=1" class="logout">🚪 Déconnexion</a>
        <h1>🌱 Ferme Engnon</h1>
        <p>Dashboard Étudiant</p>
    </div>
    
    <div class="container">
        <div class="success-box">
            <h2>✅ CONNEXION RÉUSSIE!</h2>
            <p>Bienvenue <?php echo htmlspecialchars($nom); ?> dans votre espace étudiant</p>
        </div>
        
        <div class="session-info">
            <strong>🔍 Informations de Session:</strong><br>
            • Nom: <?php echo htmlspecialchars($nom); ?><br>
            • Email: <?php echo htmlspecialchars($email); ?><br>
            • Heure de connexion: <?php echo $heure; ?><br>
            • Session ID: <?php echo session_id(); ?>
        </div>
        
        <div class="card">
            <h2>📊 Vos Statistiques</h2>
            <div class="stats">
                <div class="stat">
                    <div class="stat-number">3</div>
                    <div>Cours disponibles</div>
                </div>
                <div class="stat">
                    <div class="stat-number">1</div>
                    <div>Cours en cours</div>
                </div>
                <div class="stat">
                    <div class="stat-number">85%</div>
                    <div>Progression</div>
                </div>
                <div class="stat">
                    <div class="stat-number">12h</div>
                    <div>Temps d'étude</div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>📚 Vos Cours</h2>
            <div class="courses">
                <div class="course">
                    <h3>🐔 Élevage de poules BIO</h3>
                    <p>Formation complète sur l'élevage biologique moderne</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 75%"></div>
                    </div>
                    <p>Progression: 75%</p>
                    <a href="#" class="btn">Continuer</a>
                </div>
                
                <div class="course">
                    <h3>🍅 Culture de tomates</h3>
                    <p>Techniques modernes de culture hydroponique</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <p>Progression: 100% ✅</p>
                    <a href="#" class="btn">Certificat</a>
                </div>
                
                <div class="course">
                    <h3>🏥 Santé animale</h3>
                    <p>Prévention et traitements vétérinaires</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 30%"></div>
                    </div>
                    <p>Progression: 30%</p>
                    <a href="#" class="btn">Continuer</a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>🎯 Actions Rapides</h2>
            <a href="#" class="btn">📖 Voir tous les cours</a>
            <a href="#" class="btn">👤 Mon profil</a>
            <a href="#" class="btn">💬 Support</a>
            <a href="index.php?page=accueil" class="btn">🏠 Retour accueil</a>
        </div>
        
        <div class="card">
            <h2>🔧 Mode Définitif</h2>
            <p>Ce dashboard fonctionne en mode définitif ultra-simple. Pas de base de données, pas de modèles complexes, juste une connexion directe qui fonctionne.</p>
            <p><strong>Avantages:</strong></p>
            <ul>
                <li>✅ Connexion garantie et immédiate</li>
                <li>✅ Pas de dépendances externes</li>
                <li>✅ Session simple et fiable</li>
                <li>✅ Interface moderne et professionnelle</li>
            </ul>
        </div>
    </div>
</body>
</html>
