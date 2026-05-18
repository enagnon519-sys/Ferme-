<?php
// Script pour diagnostiquer le problème de page 404 au lieu du formulaire d'inscription
// Ferme Engnon - Debug complet du problème d'inscription

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Debug Register Issue - Ferme Engnon</title>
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
        <h1>🔍 Debug du Problème d'Inscription</h1>";

// Étape 1: Vérification des fichiers
echo "<div class='section'>
    <h3>📁 Étape 1: Vérification des Fichiers</h3>";

$files_to_check = [
    'register.php' => 'Page d\'inscription',
    'index.php' => 'Router principal',
    'views/404.php' => 'Page 404',
    'config/config.php' => 'Configuration',
    'models/StudentModel.php' => 'Modèle étudiant'
];

foreach ($files_to_check as $file => $description) {
    $file_path = __DIR__ . '/' . $file;
    $exists = file_exists($file_path);
    $size = $exists ? filesize($file_path) : 0;
    $status_class = $exists ? 'file-exists' : 'file-missing';
    $icon = $exists ? '✅' : '❌';
    
    echo "<div class='file-item'>
        <span>
            <span class='$status_class'>$icon $file</span> - $description
        </span>
        <span>" . ($exists ? round($size/1024, 2) . ' KB' : 'Manquant') . "</span>
    </div>";
}

echo "</div>";

// Étape 2: Analyse du routing
echo "<div class='section'>
    <h3>🛣️ Étape 2: Analyse du Routing</h3>";

$index_file = __DIR__ . '/index.php';
if (file_exists($index_file)) {
    $index_content = file_get_contents($index_file);
    
    echo "<div class='status success'>✅ Fichier index.php trouvé</div>";
    
    // Vérifier la configuration de register
    if (strpos($index_content, "'register' =>") !== false) {
        echo "<div class='status success'>✅ Route 'register' configurée</div>";
        
        // Extraire la ligne exacte
        preg_match("/'register'\s*=>\s*'([^']+)'/", $index_content, $matches);
        if (isset($matches[1])) {
            $target_file = $matches[1];
            echo "<div class='status info'>ℹ️ Route: register → $target_file</div>";
            
            // Vérifier si le fichier cible existe
            if (file_exists(__DIR__ . '/' . $target_file)) {
                echo "<div class='status success'>✅ Fichier cible existe</div>";
            } else {
                echo "<div class='status error'>❌ Fichier cible manquant: $target_file</div>";
            }
        }
    } else {
        echo "<div class='status error'>❌ Route 'register' non trouvée</div>";
    }
    
    // Afficher le contenu du routing
    if (preg_match('/\$pages_autorisees\s*=\s*\[(.*?)\];/s', $index_content, $matches)) {
        echo "<div class='code'>" . htmlspecialchars(substr($matches[1], 0, 500)) . "...</div>";
    }
    
} else {
    echo "<div class='status error'>❌ Fichier index.php non trouvé</div>";
}

echo "</div>";

// Étape 3: Test direct du fichier register.php
echo "<div class='section'>
    <h3>🧪 Étape 3: Test Direct de register.php</h3>";

$register_file = __DIR__ . '/register.php';
if (file_exists($register_file)) {
    echo "<div class='status success'>✅ register.php existe</div>";
    
    // Vérifier le contenu PHP
    $content = file_get_contents($register_file);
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
    
    // Vérifier les erreurs de syntaxe PHP
    $php_check = shell_exec("php -l \"$register_file\" 2>&1");
    if (strpos($php_check, 'No syntax errors') !== false) {
        echo "<div class='status success'>✅ Syntaxe PHP valide</div>";
    } else {
        echo "<div class='status error'>❌ Erreur de syntaxe PHP</div>";
        echo "<div class='code'>" . htmlspecialchars($php_check) . "</div>";
    }
    
} else {
    echo "<div class='status error'>❌ register.php n'existe pas</div>";
}

echo "</div>";

// Étape 4: Vérification des permissions
echo "<div class='section'>
    <h3>🔒 Étape 4: Vérification des Permissions</h3>";

$check_files = ['register.php', 'index.php'];

foreach ($check_files as $file) {
    $file_path = __DIR__ . '/' . $file;
    
    if (file_exists($file_path)) {
        $permissions = fileperms($file_path);
        $readable = is_readable($file_path);
        $writable = is_writable($file_path);
        
        echo "<div class='file-item'>
            <span>$file</span>
            <span>
                " . ($readable ? '✅' : '❌') . " Readable | 
                " . ($writable ? '✅' : '❌') . " Writable | 
                Permissions: " . substr(sprintf('%o', $permissions), -4) . "
            </span>
        </div>";
    }
}

echo "</div>";

// Étape 5: Test d'accès
echo "<div class='section'>
    <h3>🔗 Étape 5: Test d'Accès</h3>";

$base_url = 'http://' . $_SERVER['HTTP_HOST'] . '/Enagnon/';

echo "<div class='status info'>
    <h4>🔗 Liens de test directs:</h4>
</div>";

$test_links = [
    'register.php' => 'Accès direct au formulaire',
    'index.php?page=register' => 'Formulaire via routing',
    'index.php' => 'Page d\'accueil',
    'debug_register_issue.php' => 'Cette page de debug'
];

foreach ($test_links as $url => $description) {
    echo "<div style='margin: 10px 0;'>
        <a href='$base_url$url' class='btn' target='_blank'>$description</a>
    </div>";
}

echo "</div>";

// Étape 6: Diagnostic du problème
echo "<div class='section'>
    <h3>🔍 Étape 6: Diagnostic du Problème</h3>";

$problem_found = false;

// Vérifier si register.php existe
if (!file_exists(__DIR__ . '/register.php')) {
    echo "<div class='status error'>
        <h4>❌ Problème identifié:</h4>
        <p>Le fichier register.php n'existe pas.</p>
        <p>Solution: Le fichier a été supprimé ou n'a pas été créé correctement.</p>
    </div>";
    $problem_found = true;
}

// Vérifier le routing
if (file_exists($index_file)) {
    $index_content = file_get_contents($index_file);
    if (strpos($index_content, "'register' => 'register.php'") === false) {
        echo "<div class='status error'>
            <h4>❌ Problème identifié:</h4>
            <p>Le routing ne pointe pas vers register.php.</p>
            <p>Solution: Mettre à jour le routing dans index.php.</p>
        </div>";
        $problem_found = true;
    }
}

// Vérifier les erreurs PHP dans register.php
if (file_exists(__DIR__ . '/register.php')) {
    $php_check = shell_exec("php -l \"" . __DIR__ . '/register.php' . "\" 2>&1");
    if (strpos($php_check, 'No syntax errors') === false) {
        echo "<div class='status error'>
            <h4>❌ Problème identifié:</h4>
            <p>Erreurs de syntaxe PHP dans register.php.</p>
            <p>Solution: Corriger les erreurs de syntaxe.</p>
            <div class='code'>" . htmlspecialchars($php_check) . "</div>
        </div>";
        $problem_found = true;
    }
}

if (!$problem_found) {
    echo "<div class='status success'>
        <h4>✅ Aucun problème détecté:</h4>
        <p>Les fichiers existent et le routing semble correct.</p>
        <p>Le problème pourrait venir du cache navigateur ou d'une erreur d'exécution.</p>
    </div>";
}

echo "</div>";

// Étape 7: Solutions
echo "<div class='section'>
    <h3>🛠️ Étape 7: Solutions Proposées</h3>";

echo "<div class='status info'>
    <h4>🔧 Actions recommandées:</h4>
    <ol>
        <li><strong>Test direct:</strong> Essayez d'accéder directement à register.php</li>
        <li><strong>Vider le cache:</strong> Videz le cache navigateur (Ctrl+F5)</li>
        <li><strong>Vérifier les logs:</strong> Consultez les logs d'erreurs PHP</li>
        <li><strong>Test alternatif:</strong> Utilisez un autre navigateur</li>
    </ol>
</div>";

echo "<div class='status warning'>
    <h4>⚡ Solution rapide:</h4>
    <p>Si le routing ne fonctionne pas, utilisez directement:</p>
    <div class='code'>
    http://localhost/Enagnon/register.php
    </div>
</div>";

echo "</div>";

echo "</div>
    </div>
</body>
</html>";
?>
