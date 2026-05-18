<?php
// Test direct de la page d'inscription standalone
// Ferme Engnon - Test d'accès direct

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Test Direct Register - Ferme Engnon</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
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
        .file-item { padding: 8px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .file-exists { color: #16a34a; font-weight: bold; }
        .file-missing { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🧪 Test Direct Register Standalone</h1>";

// Étape 1: Vérification du fichier register_standalone.php
echo "<div class='section'>
    <h3>📁 Étape 1: Vérification du Fichier</h3>";

$file_to_check = 'register_standalone.php';
$file_path = __DIR__ . '/' . $file_to_check;

if (file_exists($file_path)) {
    $size = filesize($file_path);
    $readable = is_readable($file_path);
    
    echo "<div class='status success'>✅ $file_to_check existe</div>";
    echo "<div class='info'>ℹ️ Taille: " . round($size/1024, 2) . " KB</div>";
    echo "<div class='info'>ℹ️ Readable: " . ($readable ? 'Oui' : 'Non') . "</div>";
    
    // Vérifier le contenu
    $content = file_get_contents($file_path);
    if (strpos($content, '<?php') !== false) {
        echo "<div class='status success'>✅ Contenu PHP valide</div>";
    } else {
        echo "<div class='status error'>❌ Pas de PHP détecté</div>";
    }
    
    if (strpos($content, '<!DOCTYPE html') !== false) {
        echo "<div class='status success'>✅ Structure HTML valide</div>";
    } else {
        echo "<div class='status error'>❌ Structure HTML non détectée</div>";
    }
    
    // Vérifier la syntaxe PHP
    $php_check = shell_exec("php -l \"$file_path\" 2>&1");
    if (strpos($php_check, 'No syntax errors') !== false) {
        echo "<div class='status success'>✅ Syntaxe PHP valide</div>";
    } else {
        echo "<div class='status error'>❌ Erreur de syntaxe PHP</div>";
        echo "<div class='code'>" . htmlspecialchars($php_check) . "</div>";
    }
    
} else {
    echo "<div class='status error'>❌ $file_to_check n'existe pas</div>";
}

echo "</div>";

// Étape 2: Vérification du routing dans index.php
echo "<div class='section'>
    <h3>🛣️ Étape 2: Vérification du Routing</h3>";

$index_file = __DIR__ . '/index.php';
if (file_exists($index_file)) {
    $index_content = file_get_contents($index_file);
    
    echo "<div class='status success'>✅ index.php existe</div>";
    
    // Vérifier la configuration de register
    if (strpos($index_content, "'register' =>") !== false) {
        echo "<div class='status success'>✅ Route 'register' configurée</div>";
        
        // Extraire la ligne exacte
        preg_match("/'register'\s*=>\s*'([^']+)'/", $index_content, $matches);
        if (isset($matches[1])) {
            $target_file = $matches[1];
            echo "<div class='status info'>ℹ️ Route: register → $target_file</div>";
            
            if ($target_file === 'register_standalone.php') {
                echo "<div class='status success'>✅ Routing pointe vers register_standalone.php</div>";
            } else {
                echo "<div class='status warning'>⚠️ Routing pointe vers: $target_file</div>";
            }
        }
    } else {
        echo "<div class='status error'>❌ Route 'register' non trouvée</div>";
    }
    
} else {
    echo "<div class='status error'>❌ index.php n'existe pas</div>";
}

echo "</div>";

// Étape 3: Test des liens directs
echo "<div class='section'>
    <h3>🔗 Étape 3: Test des Liens Directs</h3>";

$base_url = 'http://' . $_SERVER['HTTP_HOST'] . '/Enagnon/';

echo "<div class='status info'>
    <h4>🔗 Liens de test:</h4>
</div>";

$test_links = [
    'register_standalone.php' => 'Accès direct au formulaire standalone',
    'index.php?page=register' => 'Formulaire via routing',
    'register_new.php' => 'Accès direct au formulaire moderne',
    'register_pro.php' => 'Accès direct au formulaire premium',
    'debug_register_pro.php' => 'Debug du register pro'
];

foreach ($test_links as $url => $description) {
    echo "<div style='margin: 10px 0;'>
        <a href='$base_url$url' class='btn' target='_blank'>$description</a>
    </div>";
}

echo "</div>";

// Étape 4: Diagnostic du problème
echo "<div class='section'>
    <h3>🔍 Étape 4: Diagnostic du Problème</h3>";

// Vérifier si register_standalone.php existe
if (!file_exists($file_path)) {
    echo "<div class='status error'>
        <h4>❌ Problème identifié:</h4>
        <p>Le fichier register_standalone.php n'existe pas.</p>
        <p>Solution: Le fichier n'a pas été créé correctement.</p>
    </div>";
} else {
    echo "<div class='status success'>
        <h4>✅ Le fichier existe</h4>
        <p>Le problème pourrait venir du routing ou du cache.</p>
    </div>";
    
    // Vérifier le routing
    if (file_exists($index_file)) {
        $index_content = file_get_contents($index_file);
        if (strpos($index_content, "'register' => 'register_standalone.php'") === false) {
            echo "<div class='status error'>
                <h4>❌ Problème de routing:</h4>
                <p>Le routing ne pointe pas vers register_standalone.php.</p>
            </div>";
        }
    }
}

echo "</div>";

// Étape 5: Solution immédiate
echo "<div class='section'>
    <h3>⚡ Étape 5: Solution Immédiate</h3>";

echo "<div class='status info'>
    <h4>🔧 Actions recommandées:</h4>
    <ol>
        <li><strong>Test direct:</strong> Cliquez sur le lien direct register_standalone.php</li>
        <li><strong>Vider le cache:</strong> Videz le cache navigateur (Ctrl+F5)</li>
        <li><strong>Vérifier l'URL:</strong> Assurez-vous d'utiliser la bonne URL</li>
        <li><strong>Test alternatif:</strong> Essayez register_new.php si standalone ne fonctionne pas</li>
    </ol>
</div>";

echo "<div class='status warning'>
    <h4>⚡ Solution rapide:</h4>
    <p>Si le routing ne fonctionne pas, utilisez directement:</p>
    <div class='code'>
    http://localhost/Enagnon/register_standalone.php
    </div>
</div>";

echo "</div>";

echo "</div>
    </div>
</body>
</html>";
?>
