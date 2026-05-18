<?php
// Page de débogage pour la connexion
session_start();
require_once 'config/config.php';

echo "<h2>🔍 Débogage Connexion - Ferme Engnon</h2>";

echo "<h3>État actuel de la session:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>Test de connexion direct:</h3>";

// Simuler une connexion POST
if (isset($_GET['test_login'])) {
    $email = 'student@example.com';
    $password = 'password';
    
    echo "<p>Test avec: $email / $password</p>";
    
    $test_accounts = [
        'student@example.com' => [
            'password' => 'password',
            'full_name' => 'Jean Koffi',
            'id' => 1
        ]
    ];
    
    if (isset($test_accounts[$email]) && $test_accounts[$email]['password'] === $password) {
        $account = $test_accounts[$email];
        
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_data'] = [
            'id' => $account['id'],
            'full_name' => $account['full_name'],
            'email' => $email,
            'login_time' => date('Y-m-d H:i:s'),
            'last_activity' => date('Y-m-d H:i:s')
        ];
        
        $_SESSION['success'] = "Connexion test réussie !";
        
        echo "<p style='color: green;'>✅ Connexion simulée réussie</p>";
        echo "<p><a href='index.php?page=student-dashboard'>Aller au dashboard</a></p>";
    } else {
        echo "<p style='color: red;'>❌ Connexion simulée échouée</p>";
    }
}

echo "<h3>Actions disponibles:</h3>";
echo "<ul>";
echo "<li><a href='?test_login=1'>Tester la connexion directe</a></li>";
echo "<li><a href='index.php?page=student-login'>Page de connexion normale</a></li>";
echo "<li><a href='index.php?page=student-dashboard'>Dashboard étudiant</a></li>";
echo "<li><a href='logout.php'>Se déconnecter</a></li>";
echo "<li><a href='test_login.php'>Page de test originale</a></li>";
echo "</ul>";

echo "<h3>Vérification des headers:</h3>";
echo "<p>Headers sent: " . (headers_sent() ? 'OUI' : 'NON') . "</p>";

if (headers_sent()) {
    echo "<p style='color: orange;'>⚠️ Headers déjà envoyés, la redirection ne fonctionnera pas</p>";
} else {
    echo "<p style='color: green;'>✅ Headers non envoyés, redirection possible</p>";
}

echo "<h3>Informations système:</h3>";
echo "<p>Méthode requête: " . $_SERVER['REQUEST_METHOD'] . "</p>";
echo "<p>URL actuelle: " . $_SERVER['REQUEST_URI'] . "</p>";
echo "<p>Timestamp: " . date('Y-m-d H:i:s') . "</p>";

// Afficher les dernières informations de débogage si disponibles
if (isset($_SESSION['debug'])) {
    echo "<h3>Dernier débogage de connexion:</h3>";
    echo "<pre>";
    print_r($_SESSION['debug']);
    echo "</pre>";
}
?>
