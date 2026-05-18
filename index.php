<?php
// Router principal - session_start() déjà appelée
require_once 'config/config.php';
require_once 'views/includes/unified_header.php';
require_once 'config/database.php';

// Router unifié professionnel
$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';

// Pages autorisées avec architecture unifiée
$pages_autorisees = [
    // Pages publiques principales
    'accueil' => 'views/accueil.php',
    'a-propos' => 'views/a-propos.php',
    'elevages' => 'views/elevages.php',
    'formations' => 'views/formations.php',
    'partenariat' => 'views/partenariat.php',
    'galerie' => 'views/galerie.php',
    'contact' => 'views/contact.php',
    
    // Espace e-learning (étudiants)
    'courses' => 'courses-new.php',                // Catalogue cours en ligne (structure révisée)
    'course-details' => 'course-details-fixed.php',      // Détails d'un cours (version corrigée)
    'student-login' => 'login.php',                // Connexion étudiant
    'register' => 'register.php',                    // Inscription étudiant
    'student-dashboard' => 'student_dashboard.php', // Dashboard étudiant
    'student-profile' => 'student_profile.php',    // Profil étudiant
    'student-settings' => 'student_settings.php',  // Paramètres étudiant
    'my-courses' => 'my_courses.php',              // Mes cours
    'payment' => 'payment-final-functional.php',  // Paiement (fonctionnel avec intégration réelle)
    'payment-success' => 'payment-success-new.php', // Confirmation paiement (version améliorée)
    
    // Administration
    'admin' => 'admin/index.php',                 // Connexion admin
];

// Pages nécessitant un traitement spécial (redirections possibles)
$special_pages = [
    'student-login', 
    'student-register', 
    'payment',
    'student-dashboard', 
    'my-courses', 
    'student-profile', 
    'student-settings',
    'payment-success'
];

// Vérifier si la page existe
if (array_key_exists($page, $pages_autorisees)) {
    $page_file = $pages_autorisees[$page];
    
    // Pour les pages avec traitement POST, inclure avant le header
    if (in_array($page, $special_pages)) {
        // Inclure la page pour le traitement (peut faire des redirections)
        include $page_file;
        
        // Inclure le header et footer seulement si pas de redirection
        if (!headers_sent()) {
            displayUnifiedHeader();
            include 'views/includes/unified_footer.php';
        }
    } else {
        // Pages normales : inclure le header puis le contenu puis le footer
        displayUnifiedHeader();
        include $page_file;
        include 'views/includes/unified_footer.php';
    }
} else {
    // Page 404
    displayUnifiedHeader();
    include 'views/404.php';
    include 'views/includes/unified_footer.php';
}?>
