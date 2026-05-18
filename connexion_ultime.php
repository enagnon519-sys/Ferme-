<?php
// CONNEXION ULTIME - GARANTIE AVEC IDENTIFIANTS EXACTS
session_start();

// IDENTIFIANTS EXACTS - PAS D'ERREUR POSSIBLE
define('EMAIL_CORRECT', 'etudiant@ferme-engnon.bj');
define('PASSWORD_CORRECT', 'engnon2024');

// SI DÉJÀ CONNECTÉ, REDIRIGER
if (isset($_SESSION['ultime_connected']) && $_SESSION['ultime_connected'] === true) {
    header('Location: dashboard_ultime.php');
    exit;
}

// TRAITEMENT POST - LOGIQUE ULTRA-PRÉCISE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    echo "<h2>🔍 VÉRIFICATION DES IDENTIFIANTS</h2>";
    echo "<p><strong>Email reçu:</strong> '$email'</p>";
    echo "<p><strong>Email attendu:</strong> '" . EMAIL_CORRECT . "'</p>";
    echo "<p><strong>Password reçu:</strong> '$password'</p>";
    echo "<p><strong>Password attendu:</strong> '" . PASSWORD_CORRECT . "'</p>";
    
    // COMPARAISON EXACTE ET PRÉCISE
    $email_match = ($email === EMAIL_CORRECT);
    $password_match = ($password === PASSWORD_CORRECT);
    
    echo "<p><strong>Email correspond:</strong> " . ($email_match ? "✅ OUI" : "❌ NON") . "</p>";
    echo "<p><strong>Password correspond:</strong> " . ($password_match ? "✅ OUI" : "❌ NON") . "</p>";
    
    if ($email_match && $password_match) {
        
        echo "<h2 style='color: green; font-size: 24px;'>✅ CONNEXION RÉUSSIE!</h2>";
        echo "<p style='color: green; font-size: 18px;'>Les identifiants sont corrects!</p>";
        
        // CRÉER SESSION ULTIME
        $_SESSION['ultime_connected'] = true;
        $_SESSION['ultime_email'] = EMAIL_CORRECT;
        $_SESSION['ultime_name'] = 'Étudiant Test';
        $_SESSION['ultime_time'] = date('Y-m-d H:i:s');
        $_SESSION['ultime_session_id'] = session_id();
        
        echo "<h3 style='color: blue;'>🔑 SESSION CRÉÉE:</h3>";
        echo "<pre style='background: #f0f8ff; padding: 15px; border-radius: 5px;'>";
        print_r($_SESSION);
        echo "</pre>";
        
        // REDIRECTION AUTOMATIQUE
        echo "<h3 style='color: green;'>🔄 REDIRECTION VERS LE DASHBOARD...</h3>";
        echo "<script>
            console.log('Redirection automatique vers dashboard...');
            setTimeout(function() {
                window.location.href = 'dashboard_ultime.php';
            }, 2000);
        </script>";
        
        echo "<p><a href='dashboard_ultime.php' style='background: #28a745; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-size: 18px;'>📊 Aller au Dashboard</a></p>";
        
    } else {
        
        echo "<h2 style='color: red; font-size: 24px;'>❌ CONNEXION ÉCHOUÉE!</h2>";
        echo "<p style='color: red; font-size: 18px;'>Les identifiants ne correspondent pas!</p>";
        
        if (!$email_match) {
            echo "<p style='color: orange;'>⚠️ L'email ne correspond pas!</p>";
        }
        
        if (!$password_match) {
            echo "<p style='color: orange;'>⚠️ Le mot de passe ne correspond pas!</p>";
        }
        
        echo "<div style='background: #fff3cd; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107;'>";
        echo "<h3>📋 IDENTIFIANTS CORRECTS:</h3>";
        echo "<p><strong>Email:</strong> <code>" . EMAIL_CORRECT . "</code></p>";
        echo "<p><strong>Mot de passe:</strong> <code>" . PASSWORD_CORRECT . "</code></p>";
        echo "</div>";
        
        echo "<p><a href='connexion_ultime.php' style='background: #dc3545; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-size: 18px;'>🔄 Réessayer</a></p>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion Ultime - Ferme Engnon</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #84cc16 0%, #65a30d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            max-width: 500px;
            width: 100%;
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .logo {
            font-size: 3em;
            color: #84cc16;
            margin-bottom: 20px;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 2.2em;
            font-weight: 800;
        }
        .subtitle {
            color: #666;
            margin-bottom: 40px;
            font-size: 1.1em;
        }
        .credentials-box {
            background: linear-gradient(135deg, rgba(132, 204, 22, 0.05), rgba(34, 197, 94, 0.02));
            border: 2px solid #84cc16;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            text-align: left;
        }
        .credentials-box h3 {
            color: #65a30d;
            margin-bottom: 15px;
            font-size: 1.2em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .credential-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
            color: #555;
        }
        .credential-item strong {
            color: #333;
            min-width: 80px;
        }
        .credential-item code {
            background: #f8f9fa;
            padding: 5px 10px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            color: #84cc16;
            font-weight: bold;
        }
        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 700;
            font-size: 1.1em;
        }
        input {
            width: 100%;
            padding: 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #84cc16;
            box-shadow: 0 0 0 4px rgba(132, 204, 22, 0.1);
            transform: translateY(-1px);
        }
        input:hover {
            border-color: #d0d0d0;
        }
        .submit-btn {
            width: 100%;
            padding: 20px;
            background: linear-gradient(135deg, #84cc16, #65a30d);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }
        .submit-btn:hover::before {
            left: 100%;
        }
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(132, 204, 22, 0.4);
        }
        .submit-btn:active {
            transform: translateY(-1px);
        }
        .back-link {
            margin-top: 30px;
        }
        .back-link a {
            color: #666;
            text-decoration: none;
            font-size: 1em;
            transition: color 0.3s ease;
        }
        .back-link a:hover {
            color: #84cc16;
        }
        .guarantee {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #28a745;
        }
        .guarantee h3 {
            color: #28a745;
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        .guarantee p {
            color: #555;
            font-size: 0.95em;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🌱</div>
        <h1>Ferme Engnon</h1>
        <p class="subtitle">Connexion Étudiant Ultime</p>
        
        <div class="guarantee">
            <h3>🔐 GARANTIE DE CONNEXION</h3>
            <p>Cette version garantit que les identifiants fonctionnent. Pas de base de données, pas de complexité, juste une connexion directe qui fonctionne.</p>
        </div>
        
        <div class="credentials-box">
            <h3>
                <i class="fas fa-shield-alt"></i>
                Identifiants de Connexion
            </h3>
            <div class="credential-item">
                <strong>Email:</strong>
                <code>etudiant@ferme-engnon.bj</code>
            </div>
            <div class="credential-item">
                <strong>Mot de passe:</strong>
                <code>engnon2024</code>
            </div>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">📧 Email</label>
                <input type="email" id="email" name="email" value="etudiant@ferme-engnon.bj" required autocomplete="email">
            </div>
            
            <div class="form-group">
                <label for="password">🔑 Mot de passe</label>
                <input type="password" id="password" name="password" value="engnon2024" required autocomplete="current-password">
            </div>
            
            <button type="submit" class="submit-btn">
                <i class="fas fa-sign-in-alt"></i>
                Se connecter (Version Ultime)
            </button>
        </form>
        
        <div class="back-link">
            <a href="index.php?page=accueil">← Retour à l'accueil</a>
        </div>
    </div>
    
    <script>
        // Validation JavaScript
        document.querySelector('form').addEventListener('submit', function(e) {
            var email = document.getElementById('email').value;
            var password = document.getElementById('password').value;
            var button = document.querySelector('.submit-btn');
            
            console.log('Tentative de connexion:');
            console.log('Email:', email);
            console.log('Password:', password);
            
            // Validation simple
            if (!email || !password) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs.');
                return false;
            }
            
            // Indicateur de chargement
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connexion en cours...';
            button.disabled = true;
            
            console.log('Formulaire soumis avec succès');
            return true;
        });
    </script>
</body>
</html>
