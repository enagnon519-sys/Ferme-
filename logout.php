<?php
// Page de déconnexion pour les étudiants et administrateurs
session_start();

// Détruire toutes les variables de session
$_SESSION = array();

// Détruire la session
session_destroy();

// Redirection vers l'accueil
header('Location: index.php?page=accueil');
exit;
?>
