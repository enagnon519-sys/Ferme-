<?php
// Script de test pour la configuration email
// Ferme Engnon - Système d'envoi d'emails

require_once 'config/config.php';
require_once 'config/email_config.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Test Email - Ferme Engnon</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .test-section { border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .test-section h3 { margin: 0 0 15px 0; color: #84cc16; }
        .status { padding: 10px; border-radius: 5px; margin: 10px 0; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group textarea { height: 100px; }
        .btn { background: #84cc16; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn:hover { background: #65a30d; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #545b62; }
        .log-output { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; font-size: 12px; max-height: 300px; overflow-y: auto; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>📧 Test de Configuration Email - Ferme Engnon</h1>";

// Test 1: Vérification de la configuration
echo "<div class='test-section'>
    <h3>Test 1: Vérification de la configuration</h3>";

$configChecks = [
    'SMTP_HOST' => SMTP_HOST,
    'SMTP_PORT' => SMTP_PORT,
    'SMTP_USERNAME' => SMTP_USERNAME,
    'SMTP_FROM_EMAIL' => SMTP_FROM_EMAIL,
    'USE_NATIVE_MAIL' => USE_NATIVE_MAIL ? 'Oui' : 'Non',
    'ADMIN_EMAIL' => ADMIN_EMAIL,
    'EMAIL_DEBUG' => EMAIL_DEBUG ? 'Oui' : 'Non'
];

foreach ($configChecks as $key => $value) {
    echo "<div class='info'><strong>{$key}:</strong> " . htmlspecialchars($value) . "</div>";
}

echo "</div>";

// Test 2: Vérification de PHPMailer
echo "<div class='test-section'>
    <h3>Test 2: Vérification de PHPMailer</h3>";

$phpmailerAvailable = class_exists('PHPMailer\PHPMailer\PHPMailer');
if ($phpmailerAvailable) {
    echo "<div class='status success'>✅ PHPMailer est disponible</div>";
} else {
    echo "<div class='status warning'>⚠️ PHPMailer n'est pas disponible, utilisation de mail() natif</div>";
}

echo "</div>";

// Test 3: Test de connexion SMTP
echo "<div class='test-section'>
    <h3>Test 3: Test de connexion SMTP</h3>";

if ($phpmailerAvailable) {
    try {
        $sender = new EmailSender();
        echo "<div class='status success'>✅ EmailSender initialisé avec PHPMailer</div>";
    } catch (Exception $e) {
        echo "<div class='status error'>❌ Erreur EmailSender: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
} else {
    echo "<div class='status info'>ℹ️ Utilisation de mail() natif (pas de test SMTP)</div>";
}

echo "</div>";

// Formulaire de test
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_email'])) {
    $testEmail = $_POST['test_email'];
    $testSubject = $_POST['test_subject'] ?? 'Test de configuration email';
    $testMessage = $_POST['test_message'] ?? 'Ceci est un email de test pour vérifier que le système fonctionne correctement.';
    
    echo "<div class='test-section'>
        <h3>Test 4: Envoi d'email de test</h3>";
    
    try {
        $sender = new EmailSender();
        
        // Créer le contenu HTML
        $htmlBody = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Email de Test</title>
        </head>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background: #84cc16; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0;'>
                <h1>🌱 Ferme Engnon</h1>
                <p>Email de Test</p>
            </div>
            <div style='background: white; padding: 30px; border: 1px solid #ddd; border-radius: 0 0 10px 10px;'>
                <h2>Test de Configuration Email</h2>
                <p>Ceci est un email de test pour vérifier que le système d'envoi d'emails fonctionne correctement.</p>
                <p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>
                <p><strong>Configuration:</strong> " . ($phpmailerAvailable ? 'PHPMailer' : 'mail() natif') . "</p>
                <hr style='margin: 20px 0;'>
                <p><em>Cet email a été envoyé automatiquement par le système de Ferme Engnon.</em></p>
            </div>
        </body>
        </html>";
        
        $result = $sender->sendEmail($testEmail, $testSubject, $htmlBody);
        
        if ($result) {
            echo "<div class='status success'>✅ Email envoyé avec succès à " . htmlspecialchars($testEmail) . "</div>";
        } else {
            echo "<div class='status error'>❌ Échec de l'envoi d'email</div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='status error'>❌ Exception: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    echo "</div>";
}

// Formulaire de test d'email de bienvenue
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_welcome'])) {
    $testEmail = $_POST['welcome_email'];
    
    echo "<div class='test-section'>
        <h3>Test 5: Email de bienvenue</h3>";
    
    try {
        require_once 'email_templates/welcome_email.php';
        
        $userData = [
            'full_name' => 'Utilisateur Test',
            'email' => $testEmail,
            'phone' => '+229 XX XX XX XX',
            'address' => 'Cotonou, Bénin',
            'interests' => ['Élevage', 'Cultures'],
            'registration_date' => date('Y-m-d H:i:s')
        ];
        
        $result = sendWelcomeEmail($userData);
        
        if ($result) {
            echo "<div class='status success'>✅ Email de bienvenue envoyé avec succès à " . htmlspecialchars($testEmail) . "</div>";
        } else {
            echo "<div class='status error'>❌ Échec de l'envoi de l'email de bienvenue</div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='status error'>❌ Exception: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    echo "</div>";
}

// Affichage des logs
echo "<div class='test-section'>
    <h3>Logs du système</h3>";

$logFile = EMAIL_LOG_FILE;
if (file_exists($logFile)) {
    $logs = file_get_contents($logFile);
    if (!empty($logs)) {
        echo "<div class='log-output'>" . htmlspecialchars($logs) . "</div>";
    } else {
        echo "<div class='status info'>ℹ️ Aucun log trouvé</div>";
    }
} else {
    echo "<div class='status warning'>⚠️ Fichier de log non trouvé</div>";
}

echo "</div>";

// Formulaire de test
echo "<div class='test-section'>
    <h3>📝 Formulaire de test</h3>
    
    <form method='POST'>
        <h4>Test d'email simple</h4>
        <div class='form-group'>
            <label for='test_email'>Email de destination:</label>
            <input type='email' id='test_email' name='test_email' required 
                   placeholder='votre.email@example.com' value='" . (isset($_POST['test_email']) ? htmlspecialchars($_POST['test_email']) : '') . "'>
        </div>
        <div class='form-group'>
            <label for='test_subject'>Sujet:</label>
            <input type='text' id='test_subject' name='test_subject' 
                   value='Test de configuration email - Ferme Engnon'>
        </div>
        <div class='form-group'>
            <label for='test_message'>Message:</label>
            <textarea id='test_message' name='test_message'>Ceci est un email de test pour vérifier que le système fonctionne correctement.</textarea>
        </div>
        <button type='submit' name='test_email' class='btn'>📧 Envoyer l'email de test</button>
    </form>
    
    <hr style='margin: 30px 0;'>
    
    <form method='POST'>
        <h4>Test d'email de bienvenue</h4>
        <div class='form-group'>
            <label for='welcome_email'>Email de destination:</label>
            <input type='email' id='welcome_email' name='welcome_email' required 
                   placeholder='votre.email@example.com' value='" . (isset($_POST['welcome_email']) ? htmlspecialchars($_POST['welcome_email']) : '') . "'>
        </div>
        <button type='submit' name='test_welcome' class='btn'>🎉 Envoyer l'email de bienvenue</button>
    </form>
</div>";

// Instructions de configuration
echo "<div class='test-section'>
    <h3>📋 Instructions de configuration</h3>";
    
if (!$phpmailerAvailable) {
    echo "<div class='status warning'>
        <h4>⚠️ PHPMailer n'est pas installé</h4>
        <p>Pour installer PHPMailer:</p>
        <ol>
            <li>Exécutez: <code>composer require phpmailer/phpmailer</code></li>
            <li>Ou visitez: <a href='install_phpmailer.php'>Installation automatique</a></li>
        </ol>
    </div>";
}

echo "<div class='status info'>
    <h4>📧 Configuration SMTP recommandée (Gmail)</h4>
    <ol>
        <li>Activez l'authentification à deux facteurs sur votre compte Gmail</li>
        <li>Allez dans les paramètres Google > Sécurité > Mots de passe des applications</li>
        <li>Générez un nouveau mot de passe d'application</li>
        <li>Configurez les constantes dans config/email_config.php:</li>
    </ol>
    <div style='background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; margin: 10px 0;'>
        define('SMTP_HOST', 'smtp.gmail.com');<br>
        define('SMTP_USERNAME', 'votre_email@gmail.com');<br>
        define('SMTP_PASSWORD', 'votre_mot_de_passe_app');<br>
        define('SMTP_FROM_EMAIL', 'votre_email@gmail.com');
    </div>
</div>";

echo "</div>";

// Liens utiles
echo "<div style='text-align: center; margin-top: 30px;'>
    <a href='install_phpmailer.php' class='btn btn-secondary'>Installer PHPMailer</a>
    <a href='../index.php?page=register' class='btn'>Voir l'inscription</a>
    <a href='../index.php' class='btn btn-secondary'>Retour au site</a>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
