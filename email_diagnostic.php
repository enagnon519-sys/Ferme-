<?php
// Script de diagnostic complet du système d'email
// Ferme Engnon - Dépannage des emails non reçus

require_once 'config/config.php';
require_once 'config/email_config.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Diagnostic Email - Ferme Engnon</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .section { border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .section h3 { margin: 0 0 15px 0; color: #84cc16; }
        .status { padding: 10px; border-radius: 5px; margin: 10px 0; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .code { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; margin: 10px 0; overflow-x: auto; }
        .btn { background: #84cc16; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn:hover { background: #65a30d; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .log-output { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; font-size: 12px; max-height: 300px; overflow-y: auto; white-space: pre-wrap; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 768px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Diagnostic Complet du Système Email</h1>";

// Section 1: Vérification des logs
echo "<div class='section'>
    <h3>📋 1. Analyse des Logs Email</h3>";

$logFile = EMAIL_LOG_FILE;
if (file_exists($logFile)) {
    $logs = file_get_contents($logFile);
    if (!empty($logs)) {
        echo "<div class='status warning'>
            <h4>⚠️ Logs trouvés - Analyse des erreurs</h4>
        </div>";
        echo "<div class='log-output'>" . htmlspecialchars($logs) . "</div>";
        
        // Analyser les erreurs
        if (strpos($logs, 'Erreur envoi mail()') !== false) {
            echo "<div class='status error'>
                <h4>❌ Problème identifié : Utilisation de mail() natif</h4>
                <p>Le système utilise mail() natif au lieu de PHPMailer. Cela explique pourquoi les emails ne sont pas envoyés.</p>
            </div>";
        }
    } else {
        echo "<div class='status info'>ℹ️ Fichier de log vide</div>";
    }
} else {
    echo "<div class='status warning'>⚠️ Fichier de log non trouvé</div>";
}

echo "</div>";

// Section 2: Vérification de PHPMailer
echo "<div class='section'>
    <h3>📦 2. Vérification de PHPMailer</h3>";

$phpmailerAvailable = class_exists('PHPMailer\PHPMailer\PHPMailer');
if ($phpmailerAvailable) {
    echo "<div class='status success'>✅ PHPMailer est disponible</div>";
    
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        echo "<div class='status success'>✅ PHPMailer peut être instancié</div>";
    } catch (Exception $e) {
        echo "<div class='status error'>❌ Erreur PHPMailer: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
} else {
    echo "<div class='status error'>
        <h4>❌ PHPMailer n'est pas disponible</h4>
        <p>C'est la raison principale pour laquelle les emails ne sont pas envoyés.</p>
    </div>";
    
    echo "<div class='code'>
        # Pour installer PHPMailer:<br>
        1. Exécutez: install_phpmailer_auto.php<br>
        2. Ou manuellement: composer require phpmailer/phpmailer
    </div>";
}

echo "</div>";

// Section 3: Test de configuration SMTP
echo "<div class='section'>
    <h3>🔧 3. Test de Configuration SMTP</h3>";

echo "<div class='grid'>
    <div>
        <h4>Configuration actuelle:</h4>
        <div class='code'>
            SMTP_HOST: " . SMTP_HOST . "<br>
            SMTP_PORT: " . SMTP_PORT . "<br>
            SMTP_USERNAME: " . SMTP_USERNAME . "<br>
            SMTP_FROM_EMAIL: " . SMTP_FROM_EMAIL . "<br>
            SMTP_ENCRYPTION: " . SMTP_ENCRYPTION . "<br>
            USE_NATIVE_MAIL: " . (USE_NATIVE_MAIL ? 'Oui' : 'Non') . "
        </div>
    </div>
    <div>
        <h4>Problèmes potentiels:</h4>
        <ul>";
        
if (USE_NATIVE_MAIL) {
    echo "<li style='color: red;'>❌ USE_NATIVE_MAIL est activé</li>";
}

if (SMTP_PASSWORD === 'votre_mot_de_passe_app') {
    echo "<li style='color: red;'>❌ Mot de passe par défaut non modifié</li>";
}

if (SMTP_USERNAME === 'ferme.engnon@gmail.com') {
    echo "<li style='color: orange;'>⚠️ Email par défaut (vérifiez si c'est correct)</li>";
}

echo "</ul>
    </div>
</div>";

echo "</div>";

// Section 4: Test d'envoi d'email
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_email'])) {
    $testEmail = $_POST['test_email'];
    
    echo "<div class='section'>
        <h3>📧 4. Test d'Envoi d'Email</h3>";
    
    try {
        $sender = new EmailSender();
        
        // Créer un email de test détaillé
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
                <p>Test de Diagnostic Email</p>
            </div>
            <div style='background: white; padding: 30px; border: 1px solid #ddd; border-radius: 0 0 10px 10px;'>
                <h2>Test de Configuration Email</h2>
                <p>Ceci est un email de test pour diagnostiquer le système d'envoi.</p>
                <p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>
                <p><strong>Méthode utilisée:</strong> " . ($phpmailerAvailable ? 'PHPMailer' : 'mail() natif') . "</p>
                <p><strong>Configuration SMTP:</strong> " . SMTP_HOST . ":" . SMTP_PORT . "</p>
                <hr style='margin: 20px 0;'>
                <p><em>Si vous recevez cet email, la configuration est correcte !</em></p>
            </div>
        </body>
        </html>";
        
        $subject = "🧪 Test Diagnostic Email - Ferme Engnon";
        $result = $sender->sendEmail($testEmail, $subject, $htmlBody);
        
        if ($result) {
            echo "<div class='status success'>
                <h4>✅ Email envoyé avec succès !</h4>
                <p>Vérifiez votre boîte de réception (y compris les spams).</p>
            </div>";
        } else {
            echo "<div class='status error'>
                <h4>❌ Échec de l'envoi d'email</h4>
                <p>Vérifiez les logs et la configuration SMTP.</p>
            </div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='status error'>
            <h4>❌ Exception: " . htmlspecialchars($e->getMessage()) . "</h4>
        </div>";
    }
    
    echo "</div>";
}

// Section 5: Solutions recommandées
echo "<div class='section'>
    <h3>🛠️ 5. Solutions Recommandées</h3>";

if (!$phpmailerAvailable) {
    echo "<div class='status error'>
        <h4>🚨 Action Prioritaire : Installer PHPMailer</h4>
        <p>PHPMailer n'est pas installé. C'est la raison principale pour laquelle les emails ne fonctionnent pas.</p>
        <a href='install_phpmailer_auto.php' class='btn'>Installer PHPMailer Maintenant</a>
    </div>";
}

echo "<div class='status info'>
    <h4>📋 Configuration Gmail Requise</h4>
    <ol>
        <li><strong>Activez l'authentification à deux facteurs</strong> sur votre compte Gmail</li>
        <li><strong>Générez un mot de passe d'application</strong> :
            <ul>
                <li>Allez dans les paramètres Google > Sécurité</li>
                <li>Cliquez sur "Mots de passe des applications"</li>
                <li>Générez un nouveau mot de passe pour "Ferme Engnon"</li>
            </ul>
        </li>
        <li><strong>Utilisez ce mot de passe</strong> dans la configuration SMTP</li>
    </ol>
</div>";

echo "</div>";

// Formulaire de test
echo "<div class='section'>
    <h3>🧪 6. Formulaire de Test</h3>
    
    <form method='POST'>
        <div class='form-group'>
            <label for='test_email'>Email de test:</label>
            <input type='email' id='test_email' name='test_email' required 
                   placeholder='votre.email@example.com' value='" . (isset($_POST['test_email']) ? htmlspecialchars($_POST['test_email']) : '') . "'>
        </div>
        <button type='submit' name='test_email' class='btn'>📧 Envoyer un email de test</button>
        <button type='button' onclick='window.location.href=\"install_phpmailer_auto.php\"' class='btn btn-danger'>🔧 Installer PHPMailer</button>
    </form>
</div>";

// Section 6: Actions rapides
echo "<div class='section'>
    <h3>⚡ 7. Actions Rapides</h3>
    <div style='text-align: center;'>
        <a href='install_phpmailer_auto.php' class='btn'>📦 Installer PHPMailer</a>
        <a href='test_email_config.php' class='btn'>🧪 Tester Configuration</a>
        <a href='../index.php?page=register' class='btn'>👤 Tester Inscription</a>
        <a href='../logs/email.log' class='btn' target='_blank'>📋 Voir Logs</a>
    </div>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
