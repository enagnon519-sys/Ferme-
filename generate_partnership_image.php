<?php
// Générateur d'image Noir et Blanc pour Partenariat
// Crée une image élégante représentant des contrats de partenariat

header('Content-Type: image/png');

// Dimensions de l'image
$width = 1200;
$height = 600;

// Créer l'image
$image = imagecreatetruecolor($width, $height);

// Définir les couleurs noir et blanc
$black = imagecolorallocate($image, 0, 0, 0);
$white = imagecolorallocate($image, 255, 255, 255);
$gray = imagecolorallocate($image, 128, 128, 128);
$light_gray = imagecolorallocate($image, 200, 200, 200);

// Fond blanc
imagefill($image, 0, 0, $white);

// Fonction pour dessiner un document de contrat stylisé
function drawContract($image, $x, $y, $width, $height, $rotation = 0) {
    global $black, $gray, $light_gray;
    
    // Sauvegarder le contexte
    $temp_image = imagecreatetruecolor($width, $height);
    $white_bg = imagecolorallocate($temp_image, 255, 255, 255);
    imagefill($temp_image, 0, 0, $white_bg);
    
    // Dessiner le cadre du contrat
    imagerectangle($temp_image, 10, 10, $width-10, $height-10, $black);
    imagerectangle($temp_image, 20, 20, $width-20, $height-20, $gray);
    
    // Dessiner les lignes de texte
    $line_height = 15;
    $start_y = 40;
    
    for ($i = 0; $i < 8; $i++) {
        $line_y = $start_y + ($i * $line_height);
        imageline($temp_image, 30, $line_y, $width-30, $line_y, $light_gray);
    }
    
    // Dessiner une signature
    imageline($temp_image, $width-150, $height-40, $width-30, $height-40, $black);
    imagestring($temp_image, 2, $width-140, $height-35, "Signature", $black);
    
    // Dessiner un sceau/cachet
    imagefilledellipse($temp_image, 60, $height-60, 40, 40, $light_gray);
    imageellipse($temp_image, 60, $height-60, 40, 40, $black);
    imagestring($temp_image, 1, 45, $height-65, "SEAL", $black);
    
    // Appliquer la rotation si nécessaire
    if ($rotation != 0) {
        $temp_image = imagerotate($temp_image, $rotation, $white);
    }
    
    // Copier sur l'image principale
    imagecopy($image, $temp_image, $x, $y, 0, 0, $width, $height);
    
    imagedestroy($temp_image);
}

// Fonction pour dessiner une poignée de main
function drawHandshake($image, $x, $y, $size) {
    global $black;
    
    // Dessiner une poignée de main stylisée
    // Main gauche
    imageline($image, $x, $y + $size/2, $x + $size/3, $y + $size/2, $black);
    imageline($image, $x, $y + $size/3, $x + $size/3, $y + $size/3, $black);
    imageline($image, $x, $y + $size*2/3, $x + $size/3, $y + $size*2/3, $black);
    
    // Main droite
    imageline($image, $x + $size*2/3, $y + $size/2, $x + $size, $y + $size/2, $black);
    imageline($image, $x + $size*2/3, $y + $size/3, $x + $size, $y + $size/3, $black);
    imageline($image, $x + $size*2/3, $y + $size*2/3, $x + $size, $y + $size*2/3, $black);
    
    // Lien central
    imageline($image, $x + $size/3, $y + $size/2, $x + $size*2/3, $y + $size/2, $black);
    
    // Cercle central pour symboliser l'accord
    imagefilledellipse($image, $x + $size/2, $y + $size/2, 20, 20, $black);
}

// Dessiner plusieurs contrats en arrière-plan avec différentes positions
drawContract($image, 50, 50, 300, 400, -15);
drawContract($image, 850, 100, 280, 380, 10);
drawContract($image, 450, 200, 320, 350, -5);

// Dessiner des éléments de partenariat au centre
drawHandshake($image, 500, 250, 100);

// Ajouter du texte
$title_font = 5;
$subtitle_font = 3;

// Titre principal
$title = "PARTENARIAT";
$title_width = imagefontwidth($title_font) * strlen($title);
$title_x = ($width - $title_width) / 2;
imagestring($image, $title_font, $title_x, 80, $title, $black);

// Sous-titre
$subtitle = "CONTRATS D'AFFAIRES";
$subtitle_width = imagefontwidth($subtitle_font) * strlen($subtitle);
$subtitle_x = ($width - $subtitle_width) / 2;
imagestring($image, $subtitle_font, $subtitle_x, 120, $subtitle, $black);

// Ajouter des éléments décoratifs
// Lignes de connexion
imageline($image, 200, 300, 400, 280, $gray);
imageline($image, 600, 280, 800, 300, $gray);
imageline($image, 350, 400, 500, 350, $gray);
imageline($image, 600, 350, 750, 400, $gray);

// Points de connexion
imagefilledellipse($image, 200, 300, 8, 8, $black);
imagefilledellipse($image, 400, 280, 8, 8, $black);
imagefilledellipse($image, 600, 280, 8, 8, $black);
imagefilledellipse($image, 800, 300, 8, 8, $black);
imagefilledellipse($image, 350, 400, 8, 8, $black);
imagefilledellipse($image, 500, 350, 8, 8, $black);
imagefilledellipse($image, 600, 350, 8, 8, $black);
imagefilledellipse($image, 750, 400, 8, 8, $black);

// Ajouter un cadre élégant
imagerectangle($image, 20, 20, $width-20, $height-20, $black);
imagerectangle($image, 30, 30, $width-30, $height-30, $gray);

// Texte en bas
$bottom_text = "FERME ENGNON - PARTENARIATS STRATEGIQUES";
$bottom_width = imagefontwidth($subtitle_font) * strlen($bottom_text);
$bottom_x = ($width - $bottom_width) / 2;
imagestring($image, $subtitle_font, $bottom_x, $height - 60, $bottom_text, $black);

// Date
$date = date("Y");
$date_text = "EST. " . $date;
$date_width = imagefontwidth(2) * strlen($date_text);
$date_x = ($width - $date_width) / 2;
imagestring($image, 2, $date_x, $height - 30, $date_text, $black);

// Appliquer un léger effet de texture (points aléatoires pour effet papier)
for ($i = 0; $i < 500; $i++) {
    $px = rand(0, $width);
    $py = rand(0, $height);
    $color = rand(0, 1) ? $light_gray : $gray;
    imagesetpixel($image, $px, $py, $color);
}

// Output l'image
imagepng($image);
imagedestroy($image);
?>
