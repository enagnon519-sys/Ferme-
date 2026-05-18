<?php
// DASHBOARD DIRECT - CONTOURNE TOUTE LA COMPLEXITÉ
session_start();

// Vérification SIMPLE
if (!isset($_SESSION['etudiant_connecte']) || $_SESSION['etudiant_connecte'] !== true) {
    header('Location: login_direct.php');
    exit;
}

$nom = $_SESSION['nom'] ?? 'Étudiant';
$email = $_SESSION['email'] ?? '';
$login_time = $_SESSION['login_time'] ?? '';

// Traitement déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login_direct.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Direct</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; margin: 0; padding: 20px; }
        .header { 
            background: linear-gradient(135deg, #84cc16, #65a30d); 
            color: white; 
            padding: 30px; 
            text-align: center; 
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        .card { 
            background: white; 
            padding: 30px; 
            margin: 20px 0; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .stats { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; 
        }
        .stat { 
            background: #f8f8f8; 
            padding: 20px; 
            text-align: center; 
            border-radius: 8px;
            border-left: 4px solid #84cc16;
        }
        .stat-number { 
            font-size: 2em; 
            font-weight: bold; 
            color: #84cc16; 
        }
        .btn { 
            background: #84cc16; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            text-decoration: none; 
            display: inline-block; 
            margin: 5px; 
        }
        .btn:hover { background: #65a30d; }
        .logout { float: right; }
        .success { 
            background: #f0fdf4; 
            color: #16a34a; 
            padding: 20px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            text-align: center;
            border-left: 4px solid #16a34a;
        }
        .session-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>🌱 Ferme Engnon - Dashboard Direct</h1>
            <p>Bonjour <?php echo htmlspecialchars($nom); ?>!</p>
            <a href="?logout=1" class="btn logout">🚪 Déconnexion</a>
        </div>
    </div>
    
    <div class="container">
        <div class="success">
            ✅ CONNEXION RÉUSSIE! Vous êtes connecté en mode direct (sans base de données).
        </div>
        
        <div class="session-info">
            <strong>🔍 Informations de Session:</strong><br>
            • Nom: <?php echo htmlspecialchars($nom); ?><br>
            • Email: <?php echo htmlspecialchars($email); ?><br>
            • Heure de connexion: <?php echo $login_time; ?><br>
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
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <div style="border: 1px solid #ddd; padding: 20px; border-radius: 8px;">
                    <h3>🐔 Élevage de poules BIO</h3>
                    <p>Formation complète sur l'élevage biologique moderne</p>
                    <div style="background: #e0e0e0; height: 10px; border-radius: 5px; margin: 10px 0;">
                        <div style="background: #84cc16; height: 10px; border-radius: 5px; width: 75%;"></div>
                    </div>
                    <p>Progression: 75%</p>
                    <a href="#" class="btn">Continuer</a>
                </div>
                
                <div style="border: 1px solid #ddd; padding: 20px; border-radius: 8px;">
                    <h3>🍅 Culture de tomates</h3>
                    <p>Techniques modernes de culture hydroponique</p>
                    <div style="background: #e0e0e0; height: 10px; border-radius: 5px; margin: 10px 0;">
                        <div style="background: #84cc16; height: 10px; border-radius: 5px; width: 100%;"></div>
                    </div>
                    <p>Progression: 100% ✅</p>
                    <a href="#" class="btn">Certificat</a>
                </div>
                
                <div style="border: 1px solid #ddd; padding: 20px; border-radius: 8px;">
                    <h3>🏥 Santé animale</h3>
                    <p>Prévention et traitements vétérinaires</p>
                    <div style="background: #e0e0e0; height: 10px; border-radius: 5px; margin: 10px 0;">
                        <div style="background: #84cc16; height: 10px; border-radius: 5px; width: 30%;"></div>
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
            <h2>🔧 Mode Direct</h2>
            <p>Ce dashboard fonctionne en mode direct, sans base de données. C'est une solution de contournement pour garantir que la connexion étudiant fonctionne.</p>
            <p><strong>Avantages:</strong></p>
            <ul>
                <li>✅ Connexion garantie</li>
                <li>✅ Pas de dépendance base de données</li>
                <li>✅ Session simple et fiable</li>
                <li>✅ Redirection immédiate</li>
            </ul>
        </div>
    </div>
</body>
</html>
