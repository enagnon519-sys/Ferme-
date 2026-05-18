<?php
// Script de test pour vérifier les redirections et les chemins
session_start();
echo "<h1>Test des Redirections et Chemins</h1>";

// Test 1: Vérifier que le router fonctionne
echo "<h2>1. Test du Router Principal</h2>";
$pages_autorisees = [
    'accueil' => 'views/accueil.php',
    'a-propos' => 'views/a-propos.php',
    'elevages' => 'views/elevages.php',
    'formations' => 'views/formations.php',
    'partenariat' => 'views/partenariat.php',
    'galerie' => 'views/galerie.php',
    'contact' => 'views/contact.php',
    'admin' => 'admin/index.php',
    // Pages e-learning
    'courses' => 'courses.php',
    'student-login' => 'login.php',
    'student-register' => 'register.php',
    'student-dashboard' => 'student_dashboard.php',
    'my-courses' => 'my_courses.php',
    'payment' => 'payment.php',
    'payment-success' => 'payment_success.php'
];

echo "<table border='1'>";
echo "<tr><th>Page</th><th>Fichier</th><th>Existe</th><th>URL Test</th></tr>";
foreach ($pages_autorisees as $page => $file) {
    $exists = file_exists($file);
    $url = "index.php?page=" . $page;
    echo "<tr>";
    echo "<td>$page</td>";
    echo "<td>$file</td>";
    echo "<td>" . ($exists ? "✅ OUI" : "❌ NON") . "</td>";
    echo "<td><a href='$url' target='_blank'>Tester</a></td>";
    echo "</tr>";
}
echo "</table>";

// Test 2: Vérifier les fichiers critiques
echo "<h2>2. Vérification des Fichiers Critiques</h2>";
$critical_files = [
    'index.php' => 'Router principal',
    'config/config.php' => 'Configuration',
    'courses.php' => 'Catalogue cours',
    'login.php' => 'Connexion étudiant',
    'register.php' => 'Inscription étudiant',
    'student_dashboard.php' => 'Dashboard étudiant',
    'my_courses.php' => 'Mes cours',
    'payment.php' => 'Paiement',
    'payment_success.php' => 'Confirmation paiement',
    'logout.php' => 'Déconnexion',
    'admin/index.php' => 'Connexion admin',
    'admin/dashboard_v2.php' => 'Dashboard admin v2',
    'admin/courses/index.php' => 'Gestion cours admin'
];

echo "<table border='1'>";
echo "<tr><th>Fichier</th><th>Description</th><th>Existe</th></tr>";
foreach ($critical_files as $file => $desc) {
    $exists = file_exists($file);
    echo "<tr>";
    echo "<td>$file</td>";
    echo "<td>$desc</td>";
    echo "<td>" . ($exists ? "✅ OUI" : "❌ NON") . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test 3: Vérifier les sessions
echo "<h2>3. Test des Sessions</h2>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? "Active ✅" : "Inactive ❌") . "</p>";

if (isset($_SESSION['student_logged_in'])) {
    echo "<p>Étudiant connecté: ✅</p>";
    echo "<p>Nom: " . ($_SESSION['student_data']['full_name'] ?? 'N/A') . "</p>";
} else {
    echo "<p>Étudiant connecté: ❌</p>";
}

// Test 4: Liens de navigation
echo "<h2>4. Test des Liens de Navigation</h2>";
$navigation_links = [
    'Accueil' => 'index.php?page=accueil',
    'Formations (public)' => 'index.php?page=formations',
    'Cours en ligne' => 'index.php?page=courses',
    'Connexion étudiant' => 'index.php?page=student-login',
    'Inscription étudiant' => 'index.php?page=student-register',
    'Dashboard étudiant' => 'index.php?page=student-dashboard',
    'Mes cours' => 'index.php?page=my-courses',
    'Admin login' => 'admin/index.php',
    'Dashboard admin' => 'admin/dashboard_v2.php'
];

echo "<table border='1'>";
echo "<tr><th>Description</th><th>URL</th><th>Test</th></tr>";
foreach ($navigation_links as $desc => $url) {
    echo "<tr>";
    echo "<td>$desc</td>";
    echo "<td>$url</td>";
    echo "<td><a href='$url' target='_blank'>Tester</a></td>";
    echo "</tr>";
}
echo "</table>";

// Test 5: Vérifier les constantes
echo "<h2>5. Vérification des Constantes</h2>";
if (defined('SITE_NAME')) {
    echo "<p>SITE_NAME: " . SITE_NAME . " ✅</p>";
} else {
    echo "<p>SITE_NAME: Non défini ❌</p>";
}

if (defined('SITE_URL')) {
    echo "<p>SITE_URL: " . SITE_URL . " ✅</p>";
} else {
    echo "<p>SITE_URL: Non défini ❌</p>";
}

echo "<h2>6. Actions Recommandées</h2>";
echo "<ul>";
echo "<li>✅ Corriger toutes les redirections pour utiliser le format ?page=xxx</li>";
echo "<li>✅ Ajouter les pages manquantes dans le router</li>";
echo "<li>✅ Mettre à jour les liens de navigation dans toutes les pages</li>";
echo "<li>✅ Tester les sessions et l'authentification</li>";
echo "<li>✅ Vérifier que tous les fichiers existent</li>";
echo "</ul>";

echo "<p><strong>Test terminé!</strong> Utilisez ce script pour diagnostiquer les problèmes.</p>";
?>
