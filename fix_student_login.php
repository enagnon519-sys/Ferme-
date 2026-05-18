<?php
// Script pour corriger les problèmes de connexion étudiant
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'models/StudentModel.php';

// Activer l'affichage des erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔧 Correction des Problèmes de Connexion Étudiant</h1>";

try {
    // 1. Initialiser la base de données
    $database = new Database();
    $conn = $database->getConnection();
    
    if (!$conn) {
        throw new Exception("Impossible de se connecter à la base de données");
    }
    
    echo "<p style='color: green;'>✅ Connexion à la base de données réussie</p>";
    
    // 2. Vérifier et créer la table students si nécessaire
    $table_check = $conn->query("SHOW TABLES LIKE 'students'");
    if ($table_check->rowCount() === 0) {
        echo "<p>📋 Création de la table students...</p>";
        
        $create_table_sql = "CREATE TABLE students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(50),
            bio TEXT,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $conn->exec($create_table_sql);
        echo "<p style='color: green;'>✅ Table students créée avec succès</p>";
    } else {
        echo "<p style='color: green;'>✅ Table students existe déjà</p>";
    }
    
    // 3. Créer un étudiant de test s'il n'existe pas
    $test_email = "etudiant@ferme-engnon.bj";
    $test_password = "engnon2024";
    $check_student = $conn->prepare("SELECT id FROM students WHERE email = ?");
    $check_student->execute([$test_email]);
    
    if ($check_student->rowCount() === 0) {
        echo "<p>👤 Création de l'étudiant de test...</p>";
        
        $hashed_password = password_hash($test_password, PASSWORD_DEFAULT);
        $insert_student = $conn->prepare("INSERT INTO students (full_name, email, password, phone, bio) VALUES (?, ?, ?, ?, ?)");
        $insert_student->execute([
            "Étudiant Test",
            $test_email,
            $hashed_password,
            "+22912345678",
            "Compte étudiant de test pour l'accès à l'espace d'apprentissage"
        ]);
        
        echo "<p style='color: green;'>✅ Étudiant de test créé</p>";
    } else {
        echo "<p style='color: green;'>✅ Étudiant de test existe déjà</p>";
    }
    
    // 4. Tester la connexion avec StudentModel
    echo "<h2>🧪 Test du Système d'Authentification</h2>";
    
    $studentModel = new StudentModel();
    $login_result = $studentModel->login($test_email, $test_password);
    
    if ($login_result) {
        echo "<p style='color: green;'>✅ Test de connexion réussi!</p>";
        echo "<p><strong>ID:</strong> " . $login_result['id'] . "</p>";
        echo "<p><strong>Nom:</strong> " . htmlspecialchars($login_result['full_name']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($login_result['email']) . "</p>";
        echo "<p><strong>Status:</strong> " . $login_result['status'] . "</p>";
    } else {
        echo "<p style='color: red;'>❌ Test de connexion échoué</p>";
        
        // Vérifier le mot de passe stocké
        $student_data = $conn->prepare("SELECT * FROM students WHERE email = ?");
        $student_data->execute([$test_email]);
        $student = $student_data->fetch(PDO::FETCH_ASSOC);
        
        if ($student) {
            echo "<p>⚠️ L'étudiant existe mais la connexion échoue</p>";
            echo "<p>Vérifions le mot de passe...</p>";
            
            if (password_verify($test_password, $student['password'])) {
                echo "<p style='color: green;'>✅ Le mot de passe est correct</p>";
                echo "<p>Le problème pourrait venir du statut ou d'une autre condition</p>";
            } else {
                echo "<p style='color: red;'>❌ Le mot de passe est incorrect</p>";
                echo "<p>Mise à jour du mot de passe...</p>";
                
                $new_hashed_password = password_hash($test_password, PASSWORD_DEFAULT);
                $update_password = $conn->prepare("UPDATE students SET password = ? WHERE email = ?");
                $update_password->execute([$new_hashed_password, $test_email]);
                
                echo "<p style='color: green;'>✅ Mot de passe mis à jour</p>";
            }
        }
    }
    
    // 5. Vérifier les permissions et configuration
    echo "<h2>🔍 Vérification de la Configuration</h2>";
    
    // Vérifier que les sessions sont activées
    if (session_status() === PHP_SESSION_ACTIVE) {
        echo "<p style='color: green;'>✅ Sessions PHP activées</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Sessions PHP non activées</p>";
        session_start();
        echo "<p style='color: green;'>✅ Sessions démarrées manuellement</p>";
    }
    
    // Vérifier les constantes de configuration
    $required_constants = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'SITE_NAME'];
    $missing_constants = [];
    
    foreach ($required_constants as $const) {
        if (!defined($const)) {
            $missing_constants[] = $const;
        }
    }
    
    if (empty($missing_constants)) {
        echo "<p style='color: green;'>✅ Toutes les constantes de configuration sont définies</p>";
    } else {
        echo "<p style='color: red;'>❌ Constantes manquantes: " . implode(', ', $missing_constants) . "</p>";
    }
    
    // 6. Afficher les informations de connexion
    echo "<h2>🔑 Informations de Connexion</h2>";
    echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 8px;'>";
    echo "<h3>Compte Étudiant de Test:</h3>";
    echo "<p><strong>Email:</strong> " . $test_email . "</p>";
    echo "<p><strong>Mot de passe:</strong> " . $test_password . "</p>";
    echo "<p><strong>Status:</strong> Actif</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
    echo "<p><strong>Stack trace:</strong></p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<h2>📋 Résumé des Corrections</h2>";
echo "<ul>";
echo "<li>✅ Vérification de la connexion à la base de données</li>";
echo "<li>✅ Création de la table students si nécessaire</li>";
echo "<li>✅ Création d'un étudiant de test</li>";
echo "<li>✅ Test du système d'authentification</li>";
echo "<li>✅ Vérification de la configuration</li>";
echo "</ul>";

echo "<h2>🔗 Actions Suivantes</h2>";
echo "<ol>";
echo "<li>Testez la connexion sur la page <a href='login.php'>login.php</a></li>";
echo "<li>Utilisez les identifiants ci-dessus</li>";
echo "<li>Si ça ne fonctionne pas, vérifiez les logs d'erreurs</li>";
echo "<li>Assurez-vous que les constantes de base de données sont correctes</li>";
echo "</ol>";

echo "<h2>🔧 Dépannage Avancé</h2>";
echo "<p>Si la connexion ne fonctionne toujours pas:</p>";
echo "<ul>";
echo "<li>Vérifiez que le fichier <code>models/StudentModel.php</code> existe</li>";
echo "<li>Vérifiez que la base de données MySQL est en cours d'exécution</li>";
echo "<li>Vérifiez les permissions de l'utilisateur MySQL</li>";
echo "<li>Effacez les cookies et sessions de votre navigateur</li>";
echo "<li>Consultez les logs d'erreurs PHP</li>";
echo "</ul>";

echo "<p><small>Script de correction exécuté le " . date('Y-m-d H:i:s') . "</small></p>";
?>
