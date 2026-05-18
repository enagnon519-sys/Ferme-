<?php
// PAGE DE TEST ULTRA-SIMPLE POUR DÉBOGAGE
session_start();

echo "<h1>🔍 PAGE DE TEST CONNEXION - DÉBOGAGE COMPLET</h1>";

// Afficher toutes les informations de débogage
echo "<h2>📊 État actuel:</h2>";
echo "<p><strong>Méthode:</strong> " . $_SERVER['REQUEST_METHOD'] . "</p>";
echo "<p><strong>Timestamp:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "<p><strong>URL:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";

echo "<h2>📤 Données POST reçues:</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Récupérer les données
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h2>🔍 Traitement:</h2>";
    echo "<p><strong>Email reçu:</strong> '$email'</p>";
    echo "<p><strong>Mot de passe reçu:</strong> '$password'</p>";
    
    // Validation
    if (empty($email) || empty($password)) {
        echo "<p style='color: red; font-weight: bold;'>❌ CHAMPS VIDES!</p>";
    } else {
        echo "<p style='color: green; font-weight: bold;'>✅ Champs reçus!</p>";
        
        // Vérification des identifiants
        $valid_email = 'etudiant@ferme-engnon.bj';
        $valid_password = 'engnon2024';
        
        if ($email === $valid_email && $password === $valid_password) {
            echo "<p style='color: green; font-size: 1.2em; font-weight: bold;'>✅ IDENTIFIANTS CORRECTS!</p>";
            
            // Créer la session
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_data'] = [
                'id' => 1,
                'full_name' => 'Étudiant Test',
                'email' => $email,
                'login_time' => date('Y-m-d H:i:s')
            ];
            
            echo "<p style='color: green; font-weight: bold;'>✅ SESSION CRÉÉE!</p>";
            echo "<pre>";
            print_r($_SESSION);
            echo "</pre>";
            
            echo "<h2>🎯 Redirection vers dashboard...</h2>";
            echo "<p>Si vous n'êtes pas redirigé automatiquement, <a href='student_dashboard_final.php'>cliquez ici</a></p>";
            
            // Redirection JavaScript
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'student_dashboard_final.php';
                }, 2000);
            </script>";
            
        } else {
            echo "<p style='color: red; font-size: 1.2em; font-weight: bold;'>❌ IDENTIFIANTS INCORRECTS!</p>";
            echo "<p><strong>Attendu:</strong> $valid_email / $valid_password</p>";
            echo "<p><strong>Reçu:</strong> $email / $password</p>";
        }
    }
} else {
    echo "<p style='color: orange;'>Aucune donnée POST reçue</p>";
}

echo "<h2>🗂️ État de la session:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>🔗 Actions disponibles:</h2>";
echo "<ul>";
echo "<li><a href='login_test_debug.php'>🔄 Recharger cette page</a></li>";
echo "<li><a href='student_login_fixed.php'>🔐 Page de connexion normale</a></li>";
echo "<li><a href='student_dashboard_final.php'>📊 Dashboard étudiant</a></li>";
echo "<li><a href='logout.php'>🚪 Se déconnecter</a></li>";
echo "</ul>";

// Afficher le formulaire de test
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Connexion</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-container { 
            background: #f8fafc; 
            padding: 30px; 
            border-radius: 12px; 
            max-width: 400px; 
            margin: 20px auto;
            border: 2px solid #84cc16;
        }
        .form-group { margin: 15px 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input[type="email"], input[type="password"] { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            font-size: 16px;
            box-sizing: border-box;
        }
        input:focus { border-color: #84cc16; outline: none; }
        button { 
            background: #84cc16; 
            color: white; 
            padding: 15px 30px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 16px;
            width: 100%;
        }
        button:hover { background: #65a30d; }
        .credentials { 
            background: #e8f5e8; 
            padding: 15px; 
            border-radius: 8px; 
            margin-bottom: 20px;
            border-left: 4px solid #84cc16;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2 style="color: #84cc16; text-align: center;">🔐 Test de Connexion</h2>
        
        <div class="credentials">
            <strong>📋 Identifiants de test:</strong><br>
            Email: <code>etudiant@ferme-engnon.bj</code><br>
            Mot de passe: <code>engnon2024</code>
        </div>
        
        <form method="POST" action="">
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
        
        <div style="text-align: center; margin-top: 20px;">
            <small>
                <a href="student_login_fixed.php" style="color: #84cc16;">← Retour à la connexion normale</a>
            </small>
        </div>
    </div>
</body>
</html>
<?php
}
?>
