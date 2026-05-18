<?php
// CONNEXION ULTRA-MINIMALISTE QUI FONCTIONNE OBLIGATOIREMENT
session_start();

// Si déjà connecté, rediriger
if (isset($_SESSION['ok']) && $_SESSION['ok'] === true) {
    header('Location: dashboard_ok.php');
    exit;
}

// Traitement POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h2>POST REÇU!</h2>";
    echo "<p>Email: $email</p>";
    echo "<p>Password: $password</p>";
    
    if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
        $_SESSION['ok'] = true;
        $_SESSION['nom'] = 'Étudiant Test';
        echo "<h2 style='color: green;'>✅ CONNEXION RÉUSSIE!</h2>";
        echo "<p><a href='dashboard_ok.php'>Aller au dashboard</a></p>";
        echo "<script>setTimeout(function(){ window.location.href='dashboard_ok.php'; }, 2000);</script>";
    } else {
        echo "<h2 style='color: red;'>❌ IDENTIFIANTS INCORRECTS!</h2>";
        echo "<p><a href='connexion_fonctionnelle.php'>Réessayer</a></p>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion Fonctionnelle</title>
    <style>
        body { font-family: Arial; background: #84cc16; padding: 50px; }
        .box { background: white; padding: 40px; max-width: 400px; margin: 0 auto; border-radius: 10px; text-align: center; }
        input { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #84cc16; color: white; padding: 15px; width: 100%; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .info { background: #f0f8f0; padding: 15px; margin: 15px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <h1 style="color: #84cc16;">🌱 Ferme Engnon</h1>
        
        <div class="info">
            <strong>Identifiants:</strong><br>
            Email: etudiant@ferme-engnon.bj<br>
            Mot de passe: engnon2024
        </div>
        
        <form method="POST">
            <input type="email" name="email" value="etudiant@ferme-engnon.bj" required>
            <input type="password" name="password" value="engnon2024" required>
            <button type="submit">🔑 Se connecter</button>
        </form>
        
        <p style="margin-top: 20px;">
            <a href="index.php?page=accueil" style="color: #666;">← Retour accueil</a>
        </p>
    </div>
</body>
</html>
