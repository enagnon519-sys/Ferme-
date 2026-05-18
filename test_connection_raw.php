<?php
// TEST DE CONNEXION BRUT - PAS DE CSS, PAS DE COMPLEXITÉ
session_start();

if ($_POST) {
    echo "<h1>🔍 POST REÇU!</h1>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h2>Email: '$email'</h2>";
    echo "<h2>Password: '$password'</h2>";
    
    if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
        echo "<h1 style='color: green;'>✅ CONNEXION RÉUSSIE!</h1>";
        
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_data'] = [
            'id' => 1,
            'full_name' => 'Étudiant Test',
            'email' => $email,
            'login_time' => date('Y-m-d H:i:s')
        ];
        
        echo "<h2>Session créée!</h2>";
        echo "<pre>";
        print_r($_SESSION);
        echo "</pre>";
        
        echo "<h2><a href='student_dashboard_final.php'>Aller au dashboard</a></h2>";
        
    } else {
        echo "<h1 style='color: red;'>❌ CONNEXION ÉCHOUÉE!</h1>";
        echo "<p><a href='test_connection_raw.php'>Réessayer</a></p>";
    }
    
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Brut</title>
</head>
<body>
    <h1>🔐 TEST DE CONNEXION BRUT</h1>
    
    <form method="POST">
        <p>Email: <input type="email" name="email" value="etudiant@ferme-engnon.bj"></p>
        <p>Password: <input type="password" name="password" value="engnon2024"></p>
        <p><button type="submit">TESTER</button></p>
    </form>
    
    <hr>
    
    <h2>📊 Debug Info:</h2>
    <p>Méthode: <?php echo $_SERVER['REQUEST_METHOD']; ?></p>
    <p>Timestamp: <?php echo date('Y-m-d H:i:s'); ?></p>
    <p>Session ID: <?php echo session_id(); ?></p>
    
    <h2>🗂️ Session actuelle:</h2>
    <pre>
<?php print_r($_SESSION); ?>
    </pre>
    
    <h2>🔗 Liens utiles:</h2>
    <p><a href="login_minimal.php">→ Login minimal</a></p>
    <p><a href="student_dashboard_final.php">→ Dashboard</a></p>
    <p><a href="index.php?page=accueil">→ Accueil</a></p>
</body>
</html>
