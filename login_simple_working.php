<?php
// CONNEXION ÉTUDIANT ULTRA-SIMPLE - QUI FONCTIONNE À COUP SÛR
session_start();

// Si déjà connecté, rediriger
if (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true) {
    header('Location: student_dashboard_final.php');
    exit;
}

// Traitement POST simple et direct
if ($_POST) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h2>🔍 Traitement de la connexion</h2>";
    echo "<p>Email reçu: <strong>$email</strong></p>";
    echo "<p>Mot de passe reçu: <strong>$password</strong></p>";
    
    // Identifiants corrects
    if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
        echo "<p style='color: green; font-size: 1.5em;'>✅ CONNEXION RÉUSSIE!</p>";
        
        // Créer session
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_data'] = [
            'id' => 1,
            'full_name' => 'Étudiant Test',
            'email' => $email,
            'login_time' => date('Y-m-d H:i:s')
        ];
        
        echo "<p>Session créée avec succès!</p>";
        echo "<p>Redirection vers le dashboard dans 2 secondes...</p>";
        
        // Redirection JavaScript
        echo "<script>
            setTimeout(function() {
                window.location.href = 'student_dashboard_final.php';
            }, 2000);
        </script>";
        
        echo "<p><a href='student_dashboard_final.php'>Cliquez ici si la redirection automatique ne fonctionne pas</a></p>";
        
    } else {
        echo "<p style='color: red; font-size: 1.2em;'>❌ IDENTIFIANTS INCORRECTS!</p>";
        echo "<p><a href='login_simple_working.php'>Réessayer</a></p>";
    }
    
    exit; // Arrêter le script ici
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion Simple - Ferme Engnon</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #84cc16, #65a30d);
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
        }
        .title {
            text-align: center;
            color: #84cc16;
            margin-bottom: 30px;
        }
        .title h1 {
            margin: 0;
            font-size: 2rem;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input {
            width: 100%;
            padding: 15px;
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
            padding: 18px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #65a30d;
        }
        .info {
            background: #f0f8f0;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #84cc16;
        }
        .info h3 {
            margin: 0 0 10px 0;
            color: #84cc16;
        }
        .info p {
            margin: 5px 0;
            color: #666;
        }
        .back-link {
            text-align: center;
            margin-top: 25px;
        }
        .back-link a {
            color: #666;
            text-decoration: none;
        }
        .back-link a:hover {
            color: #84cc16;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="title">
            <h1>🌱 Ferme Engnon</h1>
            <p>Connexion Étudiant</p>
        </div>
        
        <div class="info">
            <h3>📋 Identifiants de connexion</h3>
            <p><strong>Email:</strong> etudiant@ferme-engnon.bj</p>
            <p><strong>Mot de passe:</strong> engnon2024</p>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="etudiant@ferme-engnon.bj" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe:</label>
                <input type="password" id="password" name="password" value="engnon2024" required>
            </div>
            
            <button type="submit">
                🔑 Se connecter
            </button>
        </form>
        
        <div class="back-link">
            <a href="index.php?page=accueil">← Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>
