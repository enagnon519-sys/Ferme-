<?php
// Script pour télécharger automatiquement des images libres de droit depuis Unsplash
// Crée par l'assistant pour aider l'utilisateur à obtenir des vraies photos

// Configuration
$images = [
    [
        'url' => 'https://images.unsplash.com/photo-1557804506-669a14879b78?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80',
        'filename' => 'business-handshake-1.jpg',
        'title' => 'Poignée de main professionnelle',
        'description' => 'Deux hommes d\'affaires serrant la main dans une salle de conférence'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80',
        'filename' => 'business-meeting-1.jpg',
        'title' => 'Réunion d\'affaires',
        'description' => 'Professionnels en réunion autour d\'une table'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1515189385832-9e1a27f834c2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80',
        'filename' => 'contract-signing-1.jpg',
        'title' => 'Signature de contrat',
        'description' => 'Personne en train de signer un document important'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80',
        'filename' => 'business-team-1.jpg',
        'title' => 'Équipe collaborative',
        'description' 'Groupe de professionnels travaillant ensemble'
    ]
];

// Créer le dossier assets/images s'il n'existe pas
$targetDir = 'assets/images/';
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Téléchargement d'Images Libres de Droit</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .image-item { border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .image-item h3 { margin: 0 0 10px 0; color: #84cc16; }
        .image-item p { margin: 0 0 15px 0; color: #666; }
        .status { padding: 10px; border-radius: 5px; margin-top: 10px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .download-btn { background: #84cc16; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .download-btn:hover { background: #65a30d; }
        .instructions { background: #e8f5e8; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>📸 Téléchargement d'Images Libres de Droit</h1>
        
        <div class='instructions'>
            <h3>📋 Instructions</h3>
            <p>Ce script va télécharger automatiquement des images professionnelles depuis Unsplash pour votre page partenariat.</p>
            <p><strong>Important :</strong> Ces images sont libres de droit et peuvent être utilisées gratuitement pour des projets commerciaux.</p>
        </div>";

foreach ($images as $index => $image) {
    echo "<div class='image-item'>
        <h3>" . ($index + 1) . ". " . htmlspecialchars($image['title']) . "</h3>
        <p>" . htmlspecialchars($image['description']) . "</p>
        <p><strong>Fichier :</strong> " . htmlspecialchars($image['filename']) . "</p>";
    
    // Tenter de télécharger l'image
    $targetFile = $targetDir . $image['filename'];
    
    try {
        // Utiliser cURL pour télécharger l'image
        $ch = curl_init($image['url']);
        $fp = fopen($targetFile, 'wb');
        
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        
        $result = curl_exec($ch);
        
        if ($result) {
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($httpCode == 200) {
                $fileSize = filesize($targetFile);
                echo "<div class='status success'>
                    ✅ Image téléchargée avec succès !<br>
                    Taille : " . round($fileSize / 1024, 2) . " KB<br>
                    Chemin : " . htmlspecialchars($targetFile) . "
                </div>";
            } else {
                echo "<div class='status error'>
                    ❌ Erreur HTTP : " . $httpCode . "
                </div>";
            }
        } else {
            echo "<div class='status error'>
                ❌ Erreur lors du téléchargement : " . curl_error($ch) . "
            </div>";
        }
        
        curl_close($ch);
        fclose($fp);
        
    } catch (Exception $e) {
        echo "<div class='status error'>
            ❌ Exception : " . $e->getMessage() . "
        </div>";
    }
    
    echo "</div>";
}

echo "
        <div class='instructions'>
            <h3>🎉 Téléchargement Terminé !</h3>
            <p>Les images ont été téléchargées dans le dossier <code>assets/images/</code>.</p>
            <p>Vous pouvez maintenant utiliser ces images dans votre page partenariat.</p>
            <p><strong>Prochaines étapes :</strong></p>
            <ol>
                <li>Vérifiez que les images sont bien dans le dossier <code>assets/images/</code></li>
                <li>Mettez à jour le code dans <code>views/partenariat.php</code></li>
                <li>Remplacez les chemins d'images par les nouveaux fichiers</li>
                <li>Testez l'affichage sur votre site</li>
            </ol>
            <p><a href='business-partnership-real.html' class='download-btn'>Voir les options d'images</a></p>
            <p><a href='../index.php?page=partenariat' class='download-btn'>Voir la page partenariat</a></p>
        </div>
    </div>
</body>
</html>";
?>
