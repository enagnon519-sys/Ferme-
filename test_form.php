<?php
// Page de test ultra-simple pour diagnostiquer le problème de formulaire
session_start();
require_once 'config/config.php';

echo "<h2>🔍 Test de Soumission de Formulaire</h2>";

// Afficher toutes les informations de débogage
echo "<h3>Informations de la requête:</h3>";
echo "<p>Méthode: " . $_SERVER['REQUEST_METHOD'] . "</p>";
echo "<p>Timestamp: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>URL: " . $_SERVER['REQUEST_URI'] . "</p>";

echo "<h3>Données POST reçues:</h3>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Traiter la connexion
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h3>Traitement de la connexion:</h3>";
    echo "<p>Email reçu: '$email'</p>";
    echo "<p>Mot de passe reçu: '$password'</p>";
    
    if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
        echo "<p style='color: green; font-weight: bold;'>✅ Identifiants corrects!</p>";
        
        // Créer la session
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_data'] = [
            'id' => 1,
            'full_name' => 'Étudiant Test',
            'email' => $email,
            'login_time' => date('Y-m-d H:i:s')
        ];
        
        echo "<p style='color: green;'>✅ Session créée avec succès!</p>";
        echo "<p>Redirection vers dashboard dans 2 secondes...</p>";
        
        // Redirection avec meta refresh pour éviter les problèmes de headers
        echo "<meta http-equiv='refresh' content='2;url=student_dashboard_simple.php'>";
        
    } else {
        echo "<p style='color: red; font-weight: bold;'>❌ Identifiants incorrects!</p>";
        echo "<p>Attendu: etudiant@ferme-engnon.bj / engnon2024</p>";
    }
} else {
    echo "<p>Aucune donnée POST reçue</p>";
}

echo "<h3>État de la session:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>Formulaire de test:</h3>";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Formulaire</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin: 10px 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="email"], input[type="password"] { 
            width: 300px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; 
        }
        button { 
            background: #84cc16; color: white; padding: 10px 20px; border: none; 
            border-radius: 4px; cursor: pointer; font-weight: bold; 
        }
        button:hover { background: #65a30d; }
        .debug { background: #f8fafc; padding: 10px; margin: 10px 0; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="debug">
        <strong>Instructions:</strong><br>
        1. Remplissez le formulaire ci-dessous<br>
        2. Cliquez sur "Se connecter"<br>
        3. Regardez les résultats ci-dessus<br>
        <br>
        <strong>Identifiants corrects:</strong><br>
        Email: etudiant@ferme-engnon.bj<br>
        Mot de passe: engnon2024
    </div>
    
    <?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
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
            <i class="fas fa-sign-in-alt"></i>
            Se connecter
        </button>
    </form>
    <?php endif; ?>
    
    <hr>
    
    <h3>Liens de test:</h3>
    <ul>
        <li><a href="login_simple.php">Page de connexion simple</a></li>
        <li><a href="student_dashboard_simple.php">Dashboard étudiant</a></li>
        <li><a href="logout.php">Se déconnecter</a></li>
        <li><a href="index.php?page=student-login">Connexion via router</a></li>
    </ul>
</body>
</html>
