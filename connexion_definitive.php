<?php
// CONNEXION DÉFINITIVE - SOLUTION ULTRA-MINIMALISTE QUI FONCTIONNE OBLIGATOIREMENT
session_start();

// SI DÉJÀ CONNECTÉ, REDIRIGER
if (isset($_SESSION['connecte']) && $_SESSION['connecte'] === true) {
    header('Location: dashboard_definitif.php');
    exit;
}

// TRAITEMENT POST - LOGIQUE ULTRA-SIMPLE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h2>🔍 TRAITEMENT POST</h2>";
    echo "<p>Email: '$email'</p>";
    echo "<p>Password: '$password'</p>";
    
    // VÉRIFICATION DIRECTE ET SIMPLE
    if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
        
        echo "<h3 style='color: green;'>✅ IDENTIFIANTS CORRECTS!</h3>";
        
        // CRÉER SESSION SIMPLIFIÉE
        $_SESSION['connecte'] = true;
        $_SESSION['nom'] = 'Étudiant Test';
        $_SESSION['email'] = $email;
        $_SESSION['heure'] = date('H:i:s');
        
        echo "<h3 style='color: green;'>✅ SESSION CRÉÉE!</h3>";
        echo "<pre>";
        print_r($_SESSION);
        echo "</pre>";
        
        // REDIRECTION AUTOMATIQUE
        echo "<h3>🔄 REDIRECTION...</h3>";
        echo "<script>
            setTimeout(function() {
                window.location.href = 'dashboard_definitif.php';
            }, 1000);
        </script>";
        
        echo "<p><a href='dashboard_definitif.php'>📊 Aller au dashboard</a></p>";
        
    } else {
        echo "<h3 style='color: red;'>❌ IDENTIFIANTS INCORRECTS!</h3>";
        echo "<p><strong>Attendu:</strong> etudiant@ferme-engnon.bj / engnon2024</p>";
        echo "<p><strong>Reçu:</strong> $email / $password</p>";
        echo "<p><a href='connexion_definitive.php'>🔄 Réessayer</a></p>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion Définitive</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #84cc16, #65a30d);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        h1 {
            color: #84cc16;
            margin-bottom: 30px;
            font-size: 2em;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
        }
        input:focus {
            outline: none;
            border-color: #84cc16;
        }
        button {
            width: 100%;
            padding: 18px;
            background: #84cc16;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        button:hover {
            background: #65a30d;
            transform: translateY(-2px);
        }
        .info {
            background: #f0f8f0;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #84cc16;
        }
        .info h3 {
            color: #65a30d;
            margin-bottom: 10px;
        }
        .info p {
            color: #666;
            margin: 5px 0;
        }
        .back-link {
            margin-top: 20px;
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
    <div class="container">
        <h1>🌱 Ferme Engnon</h1>
        
        <div class="info">
            <h3>📋 Identifiants de Test</h3>
            <p><strong>Email:</strong> etudiant@ferme-engnon.bj</p>
            <p><strong>Mot de passe:</strong> engnon2024</p>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="etudiant@ferme-engnon.bj" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" value="engnon2024" required>
            </div>
            
            <button type="submit">🔑 Se connecter</button>
        </form>
        
        <div class="back-link">
            <a href="index.php?page=accueil">← Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>
