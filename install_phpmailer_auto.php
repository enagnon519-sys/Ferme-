<?php
// Installation automatique de PHPMailer pour Ferme Engnon
// Ce script va installer PHPMailer et créer la configuration nécessaire

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Installation PHPMailer - Ferme Engnon</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .step { border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .step h3 { margin: 0 0 10px 0; color: #84cc16; }
        .status { padding: 10px; border-radius: 5px; margin-top: 10px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .code { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; margin: 10px 0; }
        .btn { background: #84cc16; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn:hover { background: #65a30d; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #545b62; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>📧 Installation PHPMailer - Ferme Engnon</h1>";

// Étape 1: Vérifier si Composer est disponible
echo "<div class='step'>
    <h3>Étape 1: Vérification de Composer</h3>";

$composerAvailable = false;
$composerCommand = '';

// Tester différentes commandes Composer
$composerCommands = ['composer', 'composer.phar', 'php composer.phar'];

foreach ($composerCommands as $cmd) {
    $output = [];
    $return_var = 0;
    exec($cmd . ' --version 2>&1', $output, $return_var);
    
    if ($return_var === 0) {
        $composerAvailable = true;
        $composerCommand = $cmd;
        echo "<div class='status success'>✅ Composer trouvé: " . htmlspecialchars($output[0]) . "</div>";
        break;
    }
}

if (!$composerAvailable) {
    echo "<div class='status warning'>⚠️ Composer n'est pas trouvé. Installation manuelle requise.</div>";
    echo "<div class='code'>
        # Installation manuelle:<br>
        1. Téléchargez PHPMailer: https://github.com/PHPMailer/PHPMailer/releases<br>
        2. Extrayez dans vendor/phpmailer/<br>
        3. Ou utilisez: composer require phpmailer/phpmailer
    </div>";
} else {
    echo "<div class='status success'>✅ Composer est disponible</div>";
}

echo "</div>";

// Étape 2: Installation de PHPMailer
if ($composerAvailable) {
    echo "<div class='step'>
        <h3>Étape 2: Installation de PHPMailer</h3>";
    
    $composerJson = __DIR__ . '/composer.json';
    
    // Créer ou mettre à jour composer.json
    $composerContent = '{
    "require": {
        "phpmailer/phpmailer": "^6.8"
    },
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}';
    
    if (!file_exists($composerJson)) {
        if (file_put_contents($composerJson, $composerContent)) {
            echo "<div class='status success'>✅ composer.json créé</div>";
        } else {
            echo "<div class='status error'>❌ Impossible de créer composer.json</div>";
        }
    } else {
        echo "<div class='status success'>✅ composer.json existe déjà</div>";
    }
    
    // Exécuter composer install
    echo "<p>Installation de PHPMailer...</p>";
    
    $installCommand = $composerCommand . ' install --no-dev --optimize-autoloader';
    $output = [];
    $return_var = 0;
    
    // Changer vers le répertoire du projet
    $originalDir = getcwd();
    chdir(__DIR__);
    
    exec($installCommand . ' 2>&1', $output, $return_var);
    
    // Retourner au répertoire original
    chdir($originalDir);
    
    if ($return_var === 0) {
        echo "<div class='status success'>✅ PHPMailer installé avec succès</div>";
        echo "<div class='code'>" . htmlspecialchars(implode("\n", array_slice($output, -5))) . "</div>";
    } else {
        echo "<div class='status error'>❌ Erreur lors de l'installation</div>";
        echo "<div class='code'>" . htmlspecialchars(implode("\n", $output)) . "</div>";
    }
    
    echo "</div>";
}

// Étape 3: Vérification de l'installation
echo "<div class='step'>
    <h3>Étape 3: Vérification de l'installation</h3>";

$phpmailerAutoload = __DIR__ . '/vendor/autoload.php';
$phpmailerClass = __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';

if (file_exists($phpmailerAutoload)) {
    echo "<div class='status success'>✅ autoload.php trouvé</div>";
    
    try {
        require_once $phpmailerAutoload;
        
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            echo "<div class='status success'>✅ Classe PHPMailer trouvée</div>";
            
            // Créer une instance pour tester
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            echo "<div class='status success'>✅ PHPMailer est fonctionnel</div>";
            
            $installationSuccess = true;
        } else {
            echo "<div class='status error'>❌ Classe PHPMailer non trouvée</div>";
            $installationSuccess = false;
        }
    } catch (Exception $e) {
        echo "<div class='status error'>❌ Erreur lors du chargement: " . htmlspecialchars($e->getMessage()) . "</div>";
        $installationSuccess = false;
    }
} else {
    echo "<div class='status error'>❌ autoload.php non trouvé</div>";
    $installationSuccess = false;
}

echo "</div>";

// Étape 4: Test de configuration email
echo "<div class='step'>
    <h3>Étape 4: Test de configuration email</h3>";

if ($installationSuccess) {
    try {
        require_once __DIR__ . '/config/email_config.php';
        $sender = new EmailSender();
        
        echo "<div class='status success'>✅ EmailSender initialisé avec PHPMailer</div>";
        
        // Test de configuration
        $testResult = $sender->testConfiguration();
        
        if ($testResult) {
            echo "<div class='status success'>✅ Test d'envoi réussi</div>";
        } else {
            echo "<div class='status warning'>⚠️ Test d'envoi échoué (vérifiez la configuration SMTP)</div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='status error'>❌ Erreur EmailSender: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
} else {
    echo "<div class='status warning'>⚠️ PHPMailer non installé, utilisation de mail() natif</div>";
}

echo "</div>";

// Instructions finales
echo "<div class='step'>
    <h3>📋 Instructions finales</h3>";

if ($installationSuccess) {
    echo "<div class='status success'>
        <h4>✅ Installation réussie !</h4>
        <p>PHPMailer est maintenant installé et configuré.</p>
        <ol>
            <li>Votre système d'email utilisera PHPMailer pour l'envoi</li>
            <li>Les emails seront envoyés via SMTP Gmail</li>
            <li>Les erreurs seront loggées dans logs/email.log</li>
        </ol>
    </div>";
} else {
    echo "<div class='status warning'>
        <h4>⚠️ Installation partielle</h4>
        <p>PHPMailer n'a pas pu être installé automatiquement.</p>
        <p>Le système fonctionnera avec mail() natif mais PHPMailer est recommandé.</p>
    </div>";
}

echo "<div style='text-align: center; margin-top: 30px;'>
    <a href='../index.php?page=register' class='btn'>Tester l'inscription</a>
    <a href='test_email_config.php' class='btn'>Tester l'email</a>
    <a href='../index.php' class='btn btn-secondary'>Retour au site</a>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
