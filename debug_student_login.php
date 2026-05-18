<?php
// Script de débogage pour la connexion étudiant
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'models/StudentModel.php';

// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Débogage Connexion Étudiant</h1>";

// 1. Vérifier la configuration de la base de données
echo "<h2>📋 Configuration Base de Données</h2>";
echo "<p><strong>DB_HOST:</strong> " . (defined('DB_HOST') ? DB_HOST : 'NON DÉFINI') . "</p>";
echo "<p><strong>DB_NAME:</strong> " . (defined('DB_NAME') ? DB_NAME : 'NON DÉFINI') . "</p>";
echo "<p><strong>DB_USER:</strong> " . (defined('DB_USER') ? DB_USER : 'NON DÉFINI') . "</p>";
echo "<p><strong>DB_PASS:</strong> " . (defined('DB_PASS') ? (empty(DB_PASS) ? 'VIDE' : 'CONFIGURÉ') : 'NON DÉFINI') . "</p>";

// 2. Tester la connexion à la base de données
echo "<h2>🔌 Test Connexion Base de Données</h2>";
try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<p style='color: green;'>✅ Connexion à la base de données réussie</p>";
        
        // Vérifier si la table students existe
        $table_check = $conn->query("SHOW TABLES LIKE 'students'");
        if ($table_check->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Table 'students' existe</p>";
            
            // Compter les étudiants
            $count_query = $conn->query("SELECT COUNT(*) as count FROM students");
            $count = $count_query->fetch(PDO::FETCH_ASSOC);
            echo "<p>📊 Nombre d'étudiants dans la base: " . $count['count'] . "</p>";
            
            // Afficher les étudiants existants
            if ($count['count'] > 0) {
                echo "<h3>👥 Étudiants existants:</h3>";
                $students_query = $conn->query("SELECT id, full_name, email, status, created_at FROM students ORDER BY id");
                echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
                echo "<tr><th>ID</th><th>Nom</th><th>Email</th><th>Status</th><th>Créé le</th></tr>";
                while ($student = $students_query->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . $student['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($student['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($student['email']) . "</td>";
                    echo "<td>" . $student['status'] . "</td>";
                    echo "<td>" . $student['created_at'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            
        } else {
            echo "<p style='color: red;'>❌ Table 'students' n'existe pas</p>";
            echo "<p>Création de la table students...</p>";
            
            // Créer la table students
            $create_table_sql = "CREATE TABLE IF NOT EXISTS students (
                id INT AUTO_INCREMENT PRIMARY KEY,
                full_name VARCHAR(255) NOT NULL,
                email VARCHAR(255) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                phone VARCHAR(50),
                bio TEXT,
                status ENUM('active', 'inactive') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )";
            
            try {
                $conn->exec($create_table_sql);
                echo "<p style='color: green;'>✅ Table 'students' créée avec succès</p>";
            } catch (Exception $e) {
                echo "<p style='color: red;'>❌ Erreur création table: " . $e->getMessage() . "</p>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>❌ Échec de connexion à la base de données</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}

// 3. Tester le modèle StudentModel
echo "<h2>🧪 Test StudentModel</h2>";
try {
    $studentModel = new StudentModel();
    echo "<p style='color: green;'>✅ StudentModel initialisé</p>";
    
    // Test de connexion avec les identifiants par défaut
    $test_email = "etudiant@ferme-engnon.bj";
    $test_password = "engnon2024";
    
    echo "<h3>🔐 Test de connexion avec:</h3>";
    echo "<p><strong>Email:</strong> " . $test_email . "</p>";
    echo "<p><strong>Password:</strong> " . $test_password . "</p>";
    
    $result = $studentModel->login($test_email, $test_password);
    
    if ($result) {
        echo "<p style='color: green;'>✅ Connexion réussie!</p>";
        echo "<pre>";
        print_r($result);
        echo "</pre>";
    } else {
        echo "<p style='color: red;'>❌ Connexion échouée</p>";
        echo "<p>Vérifions si l'étudiant existe dans la base...</p>";
        
        // Vérifier si l'étudiant existe
        $database = new Database();
        $conn = $database->getConnection();
        $check_student = $conn->prepare("SELECT * FROM students WHERE email = ?");
        $check_student->execute([$test_email]);
        
        if ($check_student->rowCount() > 0) {
            $student_data = $check_student->fetch(PDO::FETCH_ASSOC);
            echo "<p>⚠️ L'étudiant existe mais le mot de passe est incorrect</p>";
            echo "<pre>";
            print_r($student_data);
            echo "</pre>";
            
            // Tester password_verify
            echo "<h4>🔍 Test password_verify:</h4>";
            if (password_verify($test_password, $student_data['password'])) {
                echo "<p style='color: green;'>✅ password_verify réussi</p>";
            } else {
                echo "<p style='color: red;'>❌ password_verify échoué</p>";
                echo "<p>Mot de passe stocké: " . $student_data['password'] . "</p>";
                echo "<p>Hash du test: " . password_hash($test_password, PASSWORD_DEFAULT) . "</p>";
            }
        } else {
            echo "<p>❌ L'étudiant n'existe pas dans la base de données</p>";
            echo "<p>Création de l'étudiant de test...</p>";
            
            // Créer l'étudiant de test
            $create_result = $studentModel->create(
                "Étudiant Test",
                $test_email,
                $test_password,
                "+229XXXXXXXX",
                "Étudiant de test pour le débogage"
            );
            
            if ($create_result) {
                echo "<p style='color: green;'>✅ Étudiant de test créé avec succès</p>";
                echo "<p>Essayez de vous connecter maintenant avec:</p>";
                echo "<ul>";
                echo "<li>Email: " . $test_email . "</li>";
                echo "<li>Mot de passe: " . $test_password . "</li>";
                echo "</ul>";
            } else {
                echo "<p style='color: red;'>❌ Erreur lors de la création de l'étudiant de test</p>";
            }
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur StudentModel: " . $e->getMessage() . "</p>";
}

// 4. Vérifier les sessions
echo "<h2>🔄 Vérification Sessions</h2>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Session status:</strong> " . (session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . "</p>";

if (isset($_SESSION)) {
    echo "<h3>Contenu de la session:</h3>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
} else {
    echo "<p>Aucune session active</p>";
}

// 5. Vérifier les logs d'erreurs
echo "<h2>📋 Vérification Logs</h2>";
$log_file = ini_get('error_log');
echo "<p><strong>Fichier de log:</strong> " . $log_file . "</p>";

if (file_exists($log_file)) {
    echo "<p><strong>Taille du fichier:</strong> " . filesize($log_file) . " octets</p>";
    
    // Lire les dernières lignes du log
    $log_content = file_get_contents($log_file);
    $log_lines = explode("\n", $log_content);
    $recent_logs = array_slice($log_lines, -10); // Dernières 10 lignes
    
    echo "<h4>Dernières entrées de log:</h4>";
    echo "<pre style='background: #f5f5f5; padding: 10px; font-size: 12px;'>";
    foreach ($recent_logs as $line) {
        if (!empty(trim($line)) {
            echo htmlspecialchars($line) . "\n";
        }
    }
    echo "</pre>";
} else {
    echo "<p>Fichier de log non trouvé</p>";
}

// 6. Test de création d'étudiant avec mot de passe connu
echo "<h2>👤 Test Création Étudiant</h2>";
try {
    $studentModel = new StudentModel();
    
    // Supprimer l'étudiant de test s'il existe
    $database = new Database();
    $conn = $database->getConnection();
    $delete_test = $conn->prepare("DELETE FROM students WHERE email = ?");
    $delete_test->execute([$test_email]);
    
    // Recréer avec un mot de passe connu
    $create_result = $studentModel->create(
        "Étudiant Débogage",
        $test_email,
        $test_password,
        "+22912345678",
        "Compte créé pour débogage"
    );
    
    if ($create_result) {
        echo "<p style='color: green;'>✅ Étudiant de débogage créé</p>";
        
        // Tester la connexion immédiatement
        $login_result = $studentModel->login($test_email, $test_password);
        if ($login_result) {
            echo "<p style='color: green;'>✅ Connexion test réussie!</p>";
        } else {
            echo "<p style='color: red;'>❌ Connexion test échouée</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Erreur création étudiant</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}

// 7. Instructions pour l'utilisateur
echo "<h2>📝 Instructions de Dépannage</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-left: 4px solid #007bff;'>";
echo "<h3>Si la connexion ne fonctionne toujours pas:</h3>";
echo "<ol>";
echo "<li><strong>Vérifiez que la table 'students' existe</strong> - Le script ci-dessus la créera automatiquement si nécessaire</li>";
echo "<li><strong>Créez un étudiant de test</strong> - Le script crée automatiquement 'etudiant@ferme-engnon.bj' avec le mot de passe 'engnon2024'</li>";
echo "<li><strong>Vérifiez les permissions de la base de données</strong> - L'utilisateur MySQL doit avoir les droits SELECT, INSERT, UPDATE</li>";
echo "<li><strong>Vérifiez la configuration</strong> - Assurez-vous que DB_HOST, DB_NAME, DB_USER, DB_PASS sont corrects dans config/config.php</li>";
echo "<li><strong>Effacez les sessions</strong> - Effacez les cookies et sessions de votre navigateur</li>";
echo "<li><strong>Vérifiez les logs d'erreurs</strong> - Consultez les logs ci-dessus pour plus de détails</li>";
echo "</ol>";
echo "</div>";

echo "<h2>🔗 Liens Utiles</h2>";
echo "<ul>";
echo "<li><a href='login.php'>🔐 Page de connexion</a></li>";
echo "<li><a href='index.php?page=student-dashboard'>📊 Dashboard étudiant</a></li>";
echo "<li><a href='index.php?page=accueil'>🏠 Retour à l'accueil</a></li>";
echo "</ul>";

echo "<hr>";
echo "<p><small>Script de débogage créé le " . date('Y-m-d H:i:s') . "</small></p>";
?>
