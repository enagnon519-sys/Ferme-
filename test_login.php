<?php
// Page de test pour vérifier la connexion
session_start();
require_once 'config/config.php';

// Afficher les informations de session actuelles
echo "<h2>Test de Connexion - Ferme Engnon</h2>";

echo "<h3>État de la session:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>Pages de test disponibles:</h3>";
echo "<ul>";
echo "<li><a href='index.php?page=student-login'>Page de connexion</a></li>";
echo "<li><a href='index.php?page=student-dashboard'>Dashboard étudiant</a></li>";
echo "<li><a href='index.php?page=courses'>Catalogue des cours</a></li>";
echo "<li><a href='index.php?page=accueil'>Accueil</a></li>";
echo "</ul>";

echo "<h3>Comptes de test:</h3>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Email</th><th>Mot de passe</th><th>Nom</th></tr>";
echo "<tr><td>student@example.com</td><td>password</td><td>Jean Koffi</td></tr>";
echo "<tr><td>test@test.com</td><td>test</td><td>Marie Sossou</td></tr>";
echo "<tr><td>demo@ferme-engnon.bj</td><td>demo</td><td>Paul Aho</td></tr>";
echo "<tr><td>admin@etudiant.com</td><td>admin123</td><td>Administrateur Test</td></tr>";
echo "<tr><td>etudiant@ferme.com</td><td>ferme2024</td><td>Étudiant Demo</td></tr>";
echo "</table>";

if (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in']) {
    echo "<h3 style='color: green;'>✅ Connecté en tant que: " . htmlspecialchars($_SESSION['student_data']['full_name']) . "</h3>";
    echo "<p><a href='logout.php'>Se déconnecter</a></p>";
} else {
    echo "<h3 style='color: red;'>❌ Non connecté</h3>";
}
?>
