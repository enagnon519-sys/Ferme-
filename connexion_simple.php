<?php
session_start();

// Traitement POST
if ($_POST) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
        $_SESSION['connecte'] = true;
        $_SESSION['nom'] = 'Étudiant Test';
        header('Location: dashboard.php');
        exit;
    } else {
        $erreur = "Identifiants incorrects";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion Simple</title>
    <style>
        body { font-family: Arial; background: #84cc16; padding: 50px; }
        .box { background: white; padding: 40px; max-width: 400px; margin: 0 auto; border-radius: 10px; text-align: center; }
        input { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #84cc16; color: white; padding: 15px; width: 100%; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .erreur { color: red; margin: 10px 0; }
        .info { background: #f0f8f0; padding: 15px; margin: 15px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <h1 style="color: #84cc16;">🌱 Ferme Engnon</h1>
        
        <?php if (isset($erreur)): ?>
            <div class="erreur"><?php echo $erreur; ?></div>
        <?php endif; ?>
        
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
