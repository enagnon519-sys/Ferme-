<?php
// Script pour déboguer le routing et vérifier l'accès au formulaire
// Ferme Engnon - Debug du système de routing

require_once 'config/config.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Debug Routing - Ferme Engnon</title>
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
        .file-list { max-height: 300px; overflow-y: auto; }
        .file-item { padding: 8px; border-bottom: 1px solid #eee; }
        .file-exists { color: #16a34a; }
        .file-missing { color: #dc2626; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Debug du Système de Routing</h1>";

// Étape 1: Vérifier les fichiers existants
echo "<div class='section'>
    <h3>📁 Étape 1: Vérification des Fichiers</h3>";

$files_to_check = [
    'index.php' => 'Fichier principal de routing',
    'register_new.php' => 'Nouveau formulaire d\'inscription',
    'register.php' => 'Ancien formulaire d\'inscription',
    'views/404.php' => 'Page 404',
    'login.php' => 'Page de connexion',
    'config/config.php' => 'Configuration principale',
    'models/StudentModel.php' => 'Modèle étudiant'
];

echo "<div class='file-list'>";
foreach ($files_to_check as $file => $description) {
    $exists = file_exists(__DIR__ . '/' . $file);
    $class = $exists ? 'file-exists' : 'file-missing';
    $icon = $exists ? '✅' : '❌';
    
    echo "<div class='file-item'>
        <span class='$class'>$icon $file</span> - $description
    </div>";
}
echo "</div>";

echo "</div>";

// Étape 2: Analyser le routing actuel
echo "<div class='section'>
    <h3>🛣️ Étape 2: Analyse du Routing</h3>";

// Lire le fichier index.php
$index_file = __DIR__ . '/index.php';
if (file_exists($index_file)) {
    $index_content = file_get_contents($index_file);
    
    echo "<div class='status success'>✅ Fichier index.php trouvé</div>";
    
    // Extraire les pages autorisées
    if (preg_match('/\$pages_autorisees\s*=\s*\[(.*?)\];/s', $index_content, $matches)) {
        echo "<div class='status info'>ℹ️ Pages autorisées trouvées</div>";
        echo "<div class='code'>" . htmlspecialchars($matches[1]) . "</div>";
    }
    
    // Vérifier si 'register' est dans les pages
    if (strpos($index_content, "'register' =>") !== false) {
        echo "<div class='status success'>✅ Page 'register' configurée dans le routing</div>";
        
        // Extraire la ligne spécifique
        if (preg_match("/'register'\s*=>\s*'([^']+)'/", $index_content, $matches)) {
            echo "<div class='status info'>ℹ️ Route register → {$matches[1]}</div>";
        }
    } else {
        echo "<div class='status error'>❌ Page 'register' non trouvée dans le routing</div>";
    }
    
} else {
    echo "<div class='status error'>❌ Fichier index.php non trouvé</div>";
}

echo "</div>";

// Étape 3: Vérifier les paramètres GET actuels
echo "<div class='section'>
    <h3>🔍 Étape 3: Paramètres Actuels</h3>";

echo "<div class='code'>";
echo "URL actuelle: " . $_SERVER['REQUEST_URI'] . "\n";
echo "Page demandée: " . (isset($_GET['page']) ? $_GET['page'] : 'non définie') . "\n";
echo "Méthode: " . $_SERVER['REQUEST_METHOD'] . "\n";
echo "Fichier exécuté: " . basename(__FILE__) . "\n";
echo "</div>";

echo "</div>";

// Étape 4: Test direct des fichiers
echo "<div class='section'>
    <h3>🧪 Étape 4: Test Direct des Fichiers</h3>";

$test_files = [
    'register_new.php' => 'Nouveau formulaire',
    'register.php' => 'Ancien formulaire'
];

foreach ($test_files as $file => $description) {
    $file_path = __DIR__ . '/' . $file;
    
    if (file_exists($file_path)) {
        echo "<div class='status success'>✅ $description: Fichier existe</div>";
        
        // Vérifier si le fichier est accessible
        $file_size = filesize($file_path);
        echo "<div class='info'>ℹ️ Taille: " . round($file_size / 1024, 2) . " KB</div>";
        
        // Vérifier le contenu de base
        $content = file_get_contents($file_path);
        if (strpos($content, '<!DOCTYPE html') !== false) {
            echo "<div class='status success'>✅ Contenu HTML valide</div>";
        } else {
            echo "<div class='status warning'>⚠️ Contenu HTML non détecté</div>";
        }
        
    } else {
        echo "<div class='status error'>❌ $description: Fichier manquant</div>";
    }
    
    echo "<br>";
}

echo "</div>";

// Étape 5: Solutions et liens directs
echo "<div class='section'>
    <h3>🔗 Étape 5: Solutions et Liens Directs</h3>";

echo "<div class='status info'>
    <h4>🔧 Actions recommandées:</h4>
    <ol>
        <li>Vérifier que le fichier register_new.php existe bien</li>
        <li>Confirmer que le routing pointe vers le bon fichier</li>
        <li>Tester l'accès direct au fichier</li>
        <li>Vérifier les permissions des fichiers</li>
    </ol>
</div>";

echo "<div style='text-align: center; margin-top: 30px;'>";
echo "<h4>🔗 Liens de test directs:</h4>";

// Générer les liens de test
$base_url = 'http://' . $_SERVER['HTTP_HOST'] . '/Enagnon/';
$test_links = [
    'index.php?page=register' => 'Formulaire via routing',
    'register_new.php' => 'Accès direct au nouveau formulaire',
    'register.php' => 'Accès direct à l\'ancien formulaire',
    'index.php?page=accueil' => 'Page d\'accueil'
];

foreach ($test_links as $url => $description) {
    echo "<div style='margin: 10px 0;'>";
    echo "<a href='$base_url$url' class='btn' target='_blank'>$description</a>";
    echo "</div>";
}

echo "</div>";

echo "</div>";

// Étape 6: Diagnostic du problème
echo "<div class='section'>
    <h3>🔍 Étape 6: Diagnostic du Problème</h3>";

$problem_found = false;

// Vérifier si register_new.php existe
if (!file_exists(__DIR__ . '/register_new.php')) {
    echo "<div class='status error'>
        <h4>❌ Problème identifié:</h4>
        <p>Le fichier register_new.php n'existe pas.</p>
        <p>Solution: Créer le fichier register_new.php avec le nouveau design.</p>
    </div>";
    $problem_found = true;
}

// Vérifier si le routing est correct
if (file_exists($index_file)) {
    $index_content = file_get_contents($index_file);
    if (strpos($index_content, "'register' => 'register_new.php'") === false) {
        echo "<div class='status error'>
            <h4>❌ Problème identifié:</h4>
            <p>Le routing ne pointe pas vers register_new.php.</p>
            <p>Solution: Mettre à jour le routing dans index.php.</p>
        </div>";
        $problem_found = true;
    }
}

if (!$problem_found) {
    echo "<div class='status success'>
        <h4>✅ Aucun problème détecté:</h4>
        <p>Le routing semble correctement configuré.</p>
        <p>Le problème pourrait venir d'ailleurs (cache, permissions, etc.).</p>
    </div>";
}

echo "</div>";

echo "</div>
    </div>
</body>
</html>";
?>
