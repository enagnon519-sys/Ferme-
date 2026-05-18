<?php
// Script pour corriger tous les chemins d'inclusion dans les fichiers de vues

// Liste des fichiers à corriger
$files_to_fix = [
    'views/includes/header.php',
    'views/includes/footer.php',
    'views/a-propos.php',
    'views/galerie.php',
    'views/partenariat.php'
];

// Fonction pour corriger les chemins dans un fichier
function fixPathsInFile($filepath) {
    if (!file_exists($filepath)) {
        echo "File not found: $filepath\n";
        return false;
    }
    
    $content = file_get_contents($filepath);
    $original_content = $content;
    
    // Corrections à faire
    $replacements = [
        "require_once 'config/config.php';" => "require_once __DIR__ . '/../config/config.php';",
        "require_once 'config/database.php';" => "require_once __DIR__ . '/../config/database.php';",
        "require_once '../config/config.php';" => "require_once __DIR__ . '/../config/config.php';",
        "require_once '../config/database.php';" => "require_once __DIR__ . '/../config/database.php';",
        "require_once '../models/" => "require_once __DIR__ . '/../models/",
        "require_once '../controllers/" => "require_once __DIR__ . '/../controllers/"
    ];
    
    // Appliquer les remplacements
    foreach ($replacements as $old => $new) {
        $content = str_replace($old, $new, $content);
    }
    
    // Si le contenu a changé, sauvegarder le fichier
    if ($content !== $original_content) {
        file_put_contents($filepath, $content);
        echo "Fixed paths in: $filepath\n";
        return true;
    } else {
        echo "No changes needed for: $filepath\n";
        return false;
    }
}

// Appliquer les corrections
echo "Starting path fixes...\n\n";

$fixed_count = 0;
foreach ($files_to_fix as $file) {
    if (fixPathsInFile($file)) {
        $fixed_count++;
    }
}

echo "\nPath fixing completed!\n";
echo "Files modified: $fixed_count\n";
echo "All paths should now work correctly!\n";
?>
