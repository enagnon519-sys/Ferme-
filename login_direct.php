<?php
// CONNEXION DIRECTE - CONTOURNE TOUTE LA COMPLEXITÉ
session_start();

// Traitement POST ultra-simple
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    echo "<h2>🔍 TRAITEMENT DIRECT</h2>";
    echo "<p>Email reçu: '$email'</p>";
    echo "<p>Password reçu: '$password'</p>";
    
    // Vérification DIRECTE et SIMPLE
    if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
        
        echo "<h3 style='color: green;'>✅ IDENTIFIANTS CORRECTS!</h3>";
        
        // Créer session DIRECTEMENT
        $_SESSION['etudiant_connecte'] = true;
        $_SESSION['nom'] = 'Étudiant Test';
        $_SESSION['email'] = $email;
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        
        echo "<h3 style='color: green;'>✅ SESSION CRÉÉE!</h3>";
        echo "<pre>";
        print_r($_SESSION);
        echo "</pre>";
        
        // Redirection DIRECTE
        echo "<h3>🔄 Redirection vers dashboard...</h3>";
        echo "<p><a href='dashboard_direct.php'>📊 Aller au dashboard</a></p>";
        echo "<script>
            console.log('Redirection automatique...');
            setTimeout(function() {
                window.location.href = 'dashboard_direct.php';
            }, 2000);
        </script>";
        
    } else {
        echo "<h3 style='color: red;'>❌ IDENTIFIANTS INCORRECTS!</h3>";
        echo "<p><strong>Attendu:</strong> etudiant@ferme-engnon.bj / engnon2024</p>";
        echo "<p><strong>Reçu:</strong> $email / $password</p>";
        echo "<p><a href='login_direct.php'>🔄 Réessayer</a></p>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion Directe</title>
    <style>
        body { font-family: Arial; background: #84cc16; padding: 50px; }
        .box { 
            background: white; 
            padding: 40px; 
            max-width: 400px; 
            margin: 0 auto; 
            border-radius: 10px; 
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        input { 
            width: 100%; 
            padding: 15px; 
            margin: 10px 0; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            box-sizing: border-box;
            font-size: 16px;
        }
        input:focus { border-color: #84cc16; outline: none; }
        button { 
            background: #84cc16; 
            color: white; 
            padding: 15px; 
            width: 100%; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 16px;
            font-weight: bold;
        }
        button:hover { background: #65a30d; }
        .info { 
            background: #f0f8f0; 
            padding: 20px; 
            margin: 20px 0; 
            border-radius: 8px;
            border-left: 4px solid #84cc16;
        }
        .debug {
            background: #fff3cd;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            text-align: left;
            font-size: 14px;
        }
        h1 { color: #84cc16; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>🌱 Connexion Directe</h1>
        
        <div class="info">
            <strong>📋 IDENTIFIANTS DE TEST:</strong><br>
            Email: <code>etudiant@ferme-engnon.bj</code><br>
            Mot de passe: <code>engnon2024</code>
        </div>
        
        <div class="debug">
            <strong>🔍 Mode Debug:</strong><br>
            • Pas de base de données<br>
            • Pas de modèle complexe<br>
            • Vérification directe<br>
            • Session immédiate
        </div>
        
        <form method="POST">
            <input type="email" name="email" value="etudiant@ferme-engnon.bj" placeholder="Email" required>
            <input type="password" name="password" value="engnon2024" placeholder="Mot de passe" required>
            <button type="submit">🔑 Se connecter (Mode Direct)</button>
        </form>
        
        <p style="margin-top: 30px;">
            <a href="index.php?page=accueil" style="color: #666; text-decoration: none;">← Retour accueil</a>
        </p>
    </div>
</body>
</html>
