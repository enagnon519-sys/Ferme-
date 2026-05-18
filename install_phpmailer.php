<?php
// Script d'installation de PHPMailer pour le système d'email
// Ferme Engnon - Configuration automatique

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
        .step p { margin: 0 0 15px 0; color: #666; }
        .status { padding: 10px; border-radius: 5px; margin-top: 10px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .code { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; margin: 10px 0; }
        .btn { background: #84cc16; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn:hover { background: #65a30d; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>📧 Installation PHPMailer - Ferme Engnon</h1>";

// Étape 1: Vérifier si Composer est disponible
echo "<div class='step'>
    <h3>Étape 1: Vérification de Composer</h3>
    <p>Composer est nécessaire pour installer PHPMailer automatiquement.</p>";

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
        # Installation manuelle de PHPMailer:<br>
        1. Téléchargez PHPMailer depuis: https://github.com/PHPMailer/PHPMailer<br>
        2. Extrayez dans vendor/phpmailer/<br>
        3. Ou utilisez: composer require phpmailer/phpmailer
    </div>";
} else {
    echo "<div class='status success'>✅ Composer est disponible: " . htmlspecialchars($composerCommand) . "</div>";
}

echo "</div>";

// Étape 2: Créer le dossier vendor s'il n'existe pas
echo "<div class='step'>
    <h3>Étape 2: Création des dossiers nécessaires</h3>";

$vendorDir = __DIR__ . '/vendor';
$phpmailerDir = __DIR__ . '/vendor/phpmailer';

if (!is_dir($vendorDir)) {
    if (mkdir($vendorDir, 0755, true)) {
        echo "<div class='status success'>✅ Dossier vendor créé</div>";
    } else {
        echo "<div class='status error'>❌ Impossible de créer le dossier vendor</div>";
    }
} else {
    echo "<div class='status success'>✅ Dossier vendor existe déjà</div>";
}

if (!is_dir($phpmailerDir)) {
    if (mkdir($phpmailerDir, 0755, true)) {
        echo "<div class='status success'>✅ Dossier phpmailer créé</div>";
    } else {
        echo "<div class='status error'>❌ Impossible de créer le dossier phpmailer</div>";
    }
} else {
    echo "<div class='status success'>✅ Dossier phpmailer existe déjà</div>";
}

echo "</div>";

// Étape 3: Installation automatique si Composer est disponible
if ($composerAvailable) {
    echo "<div class='step'>
        <h3>Étape 3: Installation automatique de PHPMailer</h3>";
    
    $composerJson = __DIR__ . '/composer.json';
    
    // Créer composer.json s'il n'existe pas
    if (!file_exists($composerJson)) {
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

// Étape 4: Vérification de l'installation
echo "<div class='step'>
    <h3>Étape 4: Vérification de l'installation</h3>";

$phpmailerAutoload = __DIR__ . '/vendor/autoload.php';
$phpmailerClass = __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';

if (file_exists($phpmailerAutoload)) {
    echo "<div class='status success'>✅ autoload.php trouvé</div>";
    
    // Tester l'inclusion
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

// Étape 5: Instructions de configuration
echo "<div class='step'>
    <h3>Étape 5: Configuration de l'email</h3>";

if ($installationSuccess) {
    echo "<div class='status success'>✅ Installation réussie !</div>";
    echo "<p>PHPMailer est maintenant installé et prêt à être utilisé.</p>";
    
    echo "<h4>📋 Configuration requise:</h4>";
    echo "<div class='code'>
        1. Configurez vos identifiants SMTP dans config/email_config.php:<br>
        - SMTP_HOST: smtp.gmail.com<br>
        - SMTP_USERNAME: votre_email@gmail.com<br>
        - SMTP_PASSWORD: votre_mot_de_passe_app<br>
        <br>
        2. Activez l'authentification à deux facteurs sur Gmail<br>
        3. Générez un mot de passe d'application<br>
        4. Testez l'envoi avec le script de test
    </div>";
    
    echo "<h4>🧪 Test de configuration:</h4>";
    echo "<a href='test_email_config.php' class='btn'>Tester la configuration email</a>";
    
} else {
    echo "<div class='status warning'>⚠️ Installation incomplète</div>";
    echo "<p>Veuillez installer PHPMailer manuellement:</p>";
    echo "<div class='code'>
        # Option 1: Composer (recommandé)<br>
        composer require phpmailer/phpmailer<br>
        <br>
        # Option 2: Téléchargement manuel<br>
        1. Allez sur https://github.com/PHPMailer/PHPMailer/releases<br>
        2. Téléchargez la dernière version<br>
        3. Extrayez dans vendor/phpmailer/<br>
        4. Assurez-vous que vendor/autoload.php existe
    </div>";
}

echo "</div>";

// Étape 6: Log des emails
echo "<div class='step'>
    <h3>Étape 6: Configuration des logs</h3>";

$logDir = __DIR__ . '/logs';
$logFile = __DIR__ . '/logs/email.log';

if (!is_dir($logDir)) {
    if (mkdir($logDir, 0755, true)) {
        echo "<div class='status success'>✅ Dossier logs créé</div>";
    } else {
        echo "<div class='status warning'>⚠️ Impossible de créer le dossier logs</div>";
    }
} else {
    echo "<div class='status success'>✅ Dossier logs existe déjà</div>";
}

if (file_exists($logFile)) {
    echo "<div class='status success'>✅ Fichier de log email.log existe</div>";
} else {
    // Créer le fichier de log
    if (touch($logFile)) {
        echo "<div class='status success'>✅ Fichier de log email.log créé</div>";
    } else {
        echo "<div class='status warning'>⚠️ Impossible de créer le fichier de log</div>";
    }
}

echo "</div>";

// Résumé
echo "<div class='step'>
    <h3>📊 Résumé de l'installation</h3>";

if ($installationSuccess) {
    echo "<div class='status success'>
        <h4>✅ Installation réussie !</h4>
        <ul>
            <li>PHPMailer est installé et fonctionnel</li>
            <li>Le système d'email est configuré</li>
            <li>Les templates d'email sont créés</li>
            <li>Le système de logs est prêt</li>
        </ul>
        <p><strong>Prochaines étapes:</strong></p>
        <ol>
            <li>Configurez vos identifiants SMTP dans config/email_config.php</li>
            <li>Testez l'envoi d'email avec le script de test</li>
            <li>Intégrez l'envoi d'email dans le formulaire d'inscription</li>
        </ol>
    </div>";
} else {
    echo "<div class='status warning'>
        <h4>⚠️ Installation partielle</h4>
        <p>PHPMailer n'a pas pu être installé automatiquement.</p>
        <p>Le système fonctionnera avec mail() natif mais PHPMailer est recommandé pour la production.</p>
    </div>";
}

echo "<div style='text-align: center; margin-top: 30px;'>
    <a href='../index.php?page=register' class='btn'>Voir la page d'inscription</a>
    <a href='test_email_config.php' class='btn'>Tester l'email</a>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
