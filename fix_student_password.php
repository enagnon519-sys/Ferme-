<?php
// Script pour corriger le mot de passe de l'étudiant de test
require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

echo "<h1>🔧 Correction du Mot de Passe Étudiant</h1>";

try {
    // Vérifier si la table students existe
    $check_table = "SHOW TABLES LIKE 'students'";
    $stmt = $conn->prepare($check_table);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        echo "<p style='color: red;'>❌ La table 'students' n'existe pas. Veuillez d'abord exécuter database_complete.sql</p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Table 'students' trouvée</p>";
    
    // Vérifier si l'étudiant de test existe
    $check_student = "SELECT * FROM students WHERE email = 'etudiant@ferme-engnon.bj'";
    $stmt = $conn->prepare($check_student);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        echo "<p style='color: orange;'>⚠️ L'étudiant de test n'existe pas. Création en cours...</p>";
        
        // Créer l'étudiant de test avec le bon hash
        $password = 'engnon2024';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $insert_query = "INSERT INTO students (full_name, email, password, status) 
                        VALUES ('Étudiant Test', 'etudiant@ferme-engnon.bj', :password, 'active')";
        
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bindParam(':password', $hashed_password);
        
        if ($insert_stmt->execute()) {
            echo "<p style='color: green;'>✅ Étudiant de test créé avec succès</p>";
        } else {
            echo "<p style='color: red;'>❌ Erreur lors de la création de l'étudiant</p>";
            exit;
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Étudiant de test trouvé. Mise à jour du mot de passe...</p>";
        
        // Mettre à jour le mot de passe avec le bon hash
        $password = 'engnon2024';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $update_query = "UPDATE students SET password = :password WHERE email = 'etudiant@ferme-engnon.bj'";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bindParam(':password', $hashed_password);
        
        if ($update_stmt->execute()) {
            echo "<p style='color: green;'>✅ Mot de passe mis à jour avec succès</p>";
        } else {
            echo "<p style='color: red;'>❌ Erreur lors de la mise à jour du mot de passe</p>";
            exit;
        }
    }
    
    // Vérifier les informations de l'étudiant
    $verify_query = "SELECT * FROM students WHERE email = 'etudiant@ferme-engnon.bj'";
    $verify_stmt = $conn->prepare($verify_query);
    $verify_stmt->execute();
    $student = $verify_stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<h2>📋 Informations de l'Étudiant:</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr><th>ID</th><td>" . $student['id'] . "</td></tr>";
    echo "<tr><th>Nom</th><td>" . htmlspecialchars($student['full_name']) . "</td></tr>";
    echo "<tr><th>Email</th><td>" . htmlspecialchars($student['email']) . "</td></tr>";
    echo "<tr><th>Status</th><td>" . $student['status'] . "</td></tr>";
    echo "<tr><th>Mot de passe (hash)</th><td><code style='font-size: 12px;'>" . $student['password'] . "</code></td></tr>";
    echo "</table>";
    
    // Tester la vérification du mot de passe
    $test_password = 'engnon2024';
    $is_valid = password_verify($test_password, $student['password']);
    
    echo "<h2>🧪 Test de Vérification:</h2>";
    echo "<p><strong>Mot de passe testé:</strong> <code>$test_password</code></p>";
    echo "<p><strong>Résultat:</strong> ";
    if ($is_valid) {
        echo "<span style='color: green; font-weight: bold;'>✅ VALIDATION RÉUSSIE!</span>";
    } else {
        echo "<span style='color: red; font-weight: bold;'>❌ VALIDATION ÉCHOUÉE!</span>";
    }
    echo "</p>";
    
    // Afficher le hash généré pour comparaison
    $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
    echo "<h2>🔐 Informations de Hash:</h2>";
    echo "<p><strong>Nouveau hash généré:</strong> <code style='font-size: 12px;'>$new_hash</code></p>";
    echo "<p><strong>Hash dans la base:</strong> <code style='font-size: 12px;'>" . $student['password'] . "</code></p>";
    
    if ($is_valid) {
        echo "<div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
        echo "<h3>✅ SUCCÈS!</h3>";
        echo "<p>Le mot de passe de l'étudiant a été correctement configuré.</p>";
        echo "<p><strong>Identifiants pour la connexion:</strong></p>";
        echo "<ul>";
        echo "<li>Email: <code>etudiant@ferme-engnon.bj</code></li>";
        echo "<li>Mot de passe: <code>engnon2024</code></li>";
        echo "</ul>";
        echo "<p><a href='index.php?page=student-login' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔐 Tester la connexion</a></p>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
        echo "<h3>❌ PROBLÈME!</h3>";
        echo "<p>Il y a encore un problème avec le mot de passe.</p>";
        echo "<p>Veuillez vérifier que la fonction password_hash() fonctionne correctement sur votre serveur.</p>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}
?>

<p><a href="index.php?page=accueil">🏠 Retour à l'accueil</a></p>
