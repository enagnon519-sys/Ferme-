<?php
// Page de connexion avec débogage maximal
session_start();
require_once 'config/config.php';

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Débogage - afficher ce qu'on reçoit
    echo "<h2>🔍 Débogage POST</h2>";
    echo "<p>Méthode: " . $_SERVER['REQUEST_METHOD'] . "</p>";
    echo "<p>Données POST reçues:</p>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<p>Email: '$email'</p>";
    echo "<p>Mot de passe: '$password'</p>";
    
    // Validation
    if (empty($email) || empty($password)) {
        echo "<p style='color: red;'>❌ Champs vides!</p>";
        $_SESSION['error'] = "Veuillez remplir tous les champs.";
    } else {
        // Compte de test unique
        if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
            echo "<p style='color: green;'>✅ Identifiants corrects!</p>";
            
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_data'] = [
                'id' => 1,
                'full_name' => 'Étudiant Test',
                'email' => $email,
                'login_time' => date('Y-m-d H:i:s')
            ];
            
            $_SESSION['success'] = "Connexion réussie ! Bienvenue Étudiant Test";
            
            echo "<p>Session créée!</p>";
            echo "<pre>";
            print_r($_SESSION);
            echo "</pre>";
            
            echo "<p>Redirection vers dashboard...</p>";
            
            // Redirection avec JavaScript pour contourner les problèmes de headers
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'student_dashboard_simple.php';
                }, 2000);
            </script>";
            echo "<p><a href='student_dashboard_simple.php'>Cliquez ici si la redirection automatique ne fonctionne pas</a></p>";
            exit;
        } else {
            echo "<p style='color: red;'>❌ Identifiants incorrects!</p>";
            $_SESSION['error'] = "Email ou mot de passe incorrect.";
        }
    }
    
    // Afficher les erreurs et continuer
    if (isset($_SESSION['error'])) {
        echo "<p style='color: red;'>Erreur: " . $_SESSION['error'] . "</p>";
    }
}

// Afficher le formulaire
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Debug - Ferme Engnon</title>
    <style>
        body {
            background: linear-gradient(135deg, #84cc16, #65a30d);
            min-height: 100vh;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .login-container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .brand {
            text-align: center;
            margin-bottom: 30px;
        }
        .brand h2 {
            color: #000;
            margin: 10px 0;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input:focus {
            border-color: #84cc16;
            outline: none;
        }
        button {
            width: 100%;
            background: #84cc16;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #65a30d;
        }
        .debug-info {
            background: #f0f8ff;
            border: 1px solid #84cc16;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .error {
            background: #ffebee;
            border: 1px solid #f44336;
            color: #c62828;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="brand">
            <h2>🌱 Ferme Engnon</h2>
            <p>Connexion Debug</p>
        </div>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error">
                <?php echo htmlspecialchars($_SESSION['error']); ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="error" style="background: #e8f5e8; border-color: #4caf50; color: #2e7d32;">
                <?php echo htmlspecialchars($_SESSION['success']); ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <div class="debug-info">
            <strong><i class="fas fa-info-circle"></i> Identifiant de connexion:</strong><br>
            <strong>Email:</strong> etudiant@ferme-engnon.bj<br>
            <strong>Mot de passe:</strong> engnon2024
        </div>
        
        <form method="POST" action="" id="loginForm">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                       value="etudiant@ferme-engnon.bj" required 
                       autocomplete="email">
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe:</label>
                <input type="password" id="password" name="password" 
                       value="engnon2024" required 
                       autocomplete="current-password">
            </div>
            
            <button type="submit" name="submit" value="login">
                🔑 Se connecter
            </button>
        </form>
        
        <div style="margin-top: 20px; text-align: center; font-size: 14px;">
            <a href="test_form.php" style="color: #84cc16;">🔍 Test formulaire avancé</a> | 
            <a href="login_simple.php" style="color: #84cc16;">🏠 Connexion simple</a>
        </div>
    </div>
    
    <script>
        // Ajouter du débogage JavaScript
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            console.log('Formulaire soumis!');
            console.log('Email:', document.getElementById('email').value);
            console.log('Password:', document.getElementById('password').value);
            
            // Afficher un message de débogage
            var debugDiv = document.createElement('div');
            debugDiv.style.cssText = 'background: yellow; padding: 10px; margin: 10px 0; border-radius: 5px;';
            debugDiv.innerHTML = '🔄 Soumission en cours...';
            this.appendChild(debugDiv);
        });
    </script>
</body>
</html>
