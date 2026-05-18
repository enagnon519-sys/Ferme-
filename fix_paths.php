<?php
// Script pour corriger tous les chemins d'inclusion
$files_to_fix = [
    'views/a-propos.php',
    'views/galerie.php', 
    'views/partenariat.php',
    'views/includes/header.php',
    'views/includes/footer.php'
];

foreach ($files_to_fix as $file) {
    if (file_exists($file)) {
        echo "Checking $file...\n";
        $content = file_get_contents($file);
        
        // Remplacer les chemins relatifs par des chemins absolus
        $content = str_replace("require_once '../config/config.php';", "require_once __DIR__ . '/../config/config.php';", $content);
        $content = str_replace("require_once '../models/", "require_once __DIR__ . '/../models/", $content);
        $content = str_replace("require_once '../controllers/", "require_once __DIR__ . '/../controllers/", $content);
        
        file_put_contents($file, $content);
        echo "Fixed $file\n";
    }
}

echo "All paths fixed!\n";
?>
