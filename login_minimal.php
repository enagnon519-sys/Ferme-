<?php
// CONNEXION ULTRA-MINIMALISTE - SÉPARATION COMPLÈTE TRAITEMENT/AFFICHAGE
session_start();

// TRAITEMENT UNIQUEMENT - PAS D'HTML ICI
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Debug simple
    error_log("POST reçu: email=$email, password=$password");
    
    if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_data'] = [
            'id' => 1,
            'full_name' => 'Étudiant Test',
            'email' => $email,
            'login_time' => date('Y-m-d H:i:s')
        ];
        
        error_log("Connexion réussie - redirection vers dashboard");
        header('Location: student_dashboard_final.php');
        exit;
    } else {
        error_log("Connexion échouée - redirection vers erreur");
        header('Location: login_minimal.php?error=1');
        exit;
    }
}

// AFFICHAGE SEULEMENT - SI PAS DE POST
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion Minimaliste</title>
    <style>
        body { font-family: Arial; background: #84cc16; padding: 50px; }
        .box { background: white; padding: 30px; max-width: 400px; margin: 0 auto; border-radius: 10px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #84cc16; color: white; padding: 15px; width: 100%; border: none; border-radius: 5px; cursor: pointer; }
        .error { color: red; margin: 10px 0; }
        .info { background: #f0f8f0; padding: 15px; margin: 15px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <h2 style="color: #84cc16; text-align: center;">🌱 Ferme Engnon</h2>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="error">❌ Email ou mot de passe incorrect</div>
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
        
        <div style="text-align: center; margin-top: 20px;">
            <small>
                <a href="index.php?page=accueil" style="color: #666;">← Retour accueil</a> | 
                <a href="student_dashboard_final.php" style="color: #666;">→ Dashboard</a>
            </small>
        </div>
    </div>
</body>
</html>
