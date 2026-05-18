<?php
// DÉBOGAGE COMPLET DE L'AUTHENTIFICATION ÉTUDIANT
// Analyse détaillée du processus de hashage et connexion

// Activer tous les rapports d'erreur
error_reporting(E_ALL);
ini_set('display_errors', 1);
error_log("=== DÉBUT DÉBOGAGE AUTH ÉTUDIANT ===");

require_once 'config/config.php';
require_once 'config/database.php';
require_once 'models/StudentModel.php';

echo "<h1>🔍 DÉBOGAGE COMPLET AUTHENTIFICATION ÉTUDIANT</h1>";

// 1. Vérification de la configuration de base
echo "<h2>📋 ÉTAPE 1: Configuration de Base</h2>";

// Vérifier les constantes de base de données
$db_constants = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];
echo "<h3>Constantes Base de Données:</h3>";
foreach ($db_constants as $const) {
    if (defined($const)) {
        $value = $const === 'DB_PASS' ? (empty(constant($const)) ? 'VIDE' : 'CONFIGURÉE') : constant($const);
        echo "<p style='color: green;'>✅ $const: $value</p>";
    } else {
        echo "<p style='color: red;'>❌ $const: NON DÉFINIE</p>";
    }
}

// 2. Test de connexion à la base de données
echo "<h2>🔌 ÉTAPE 2: Connexion Base de Données</h2>";
try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<p style='color: green;'>✅ Connexion réussie</p>";
        
        // Vérifier la version MySQL
        $version = $conn->query("SELECT VERSION() as version")->fetch(PDO::FETCH_ASSOC);
        echo "<p>📊 MySQL Version: " . $version['version'] . "</p>";
        
        // Vérifier le charset
        $charset = $conn->query("SELECT @@character_set_database as charset")->fetch(PDO::FETCH_ASSOC);
        echo "<p>🔤 Charset: " . $charset['charset'] . "</p>";
        
    } else {
        echo "<p style='color: red;'>❌ Connexion échouée</p>";
        exit;
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
    exit;
}

// 3. Vérification de la table students
echo "<h2>🗃️ ÉTAPE 3: Table Students</h2>";

try {
    $table_check = $conn->query("SHOW TABLES LIKE 'students'");
    
    if ($table_check->rowCount() > 0) {
        echo "<p style='color: green;'>✅ Table students existe</p>";
        
        // Afficher la structure de la table
        $structure = $conn->query("DESCRIBE students");
        echo "<h4>Structure de la table:</h4>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Key</th></tr>";
        while ($row = $structure->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Compter les étudiants
        $count = $conn->query("SELECT COUNT(*) as count FROM students")->fetch(PDO::FETCH_ASSOC);
        echo "<p>📊 Nombre d'étudiants: " . $count['count'] . "</p>";
        
        // Afficher tous les étudiants
        if ($count['count'] > 0) {
            echo "<h4>Étudiants existants:</h4>";
            $students = $conn->query("SELECT id, full_name, email, status, created_at FROM students ORDER BY id");
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>Nom</th><th>Email</th><th>Status</th><th>Créé le</th></tr>";
            while ($student = $students->fetch(PDO::FETCH_ASSOC)) {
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
        echo "<p style='color: red;'>❌ Table students n'existe pas</p>";
        echo "<p>Création de la table...</p>";
        
        $create_sql = "CREATE TABLE students (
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
        
        $conn->exec($create_sql);
        echo "<p style='color: green;'>✅ Table students créée</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur table: " . $e->getMessage() . "</p>";
}

// 4. Test du hashage de mot de passe
echo "<h2>🔐 ÉTAPE 4: Test Hashage Mot de Passe</h2>";

$test_password = "engnon2024";
$test_email = "etudiant@ferme-engnon.bj";

echo "<h3>Test de hashage:</h3>";
echo "<p>Mot de passe original: '$test_password'</p>";

// Test avec différentes méthodes de hashage
$hash_methods = [
    'PASSWORD_DEFAULT' => PASSWORD_DEFAULT,
    'PASSWORD_BCRYPT' => PASSWORD_BCRYPT,
    'PASSWORD_ARGON2ID' => PASSWORD_ARGON2ID,
    'PASSWORD_ARGON2I' => PASSWORD_ARGON2I
];

foreach ($hash_methods as $name => $algo) {
    if (defined($name)) {
        $hash = password_hash($test_password, $algo);
        echo "<p><strong>$name:</strong></p>";
        echo "<p style='font-family: monospace; font-size: 12px; word-break: break-all;'>$hash</p>";
        
        // Test de vérification
        $verify = password_verify($test_password, $hash);
        echo "<p style='color: " . ($verify ? 'green' : 'red') . ";'>✅ Vérification: " . ($verify ? 'RÉUSSIE' : 'ÉCHOUÉE') . "</p>";
        echo "<hr>";
    }
}

// 5. Création/Mise à jour de l'étudiant de test
echo "<h2>👤 ÉTAPE 5: Création/Mise à Jour Étudiant Test</h2>";

try {
    // Supprimer l'étudiant de test s'il existe
    $delete = $conn->prepare("DELETE FROM students WHERE email = ?");
    $delete->execute([$test_email]);
    echo "<p>🗑️ Ancien étudiant de test supprimé</p>";
    
    // Créer le nouvel étudiant avec un hashage propre
    $hashed_password = password_hash($test_password, PASSWORD_DEFAULT);
    echo "<p>🔐 Nouveau hash généré: " . substr($hashed_password, 0, 20) . "...</p>";
    
    $insert = $conn->prepare("INSERT INTO students (full_name, email, password, phone, bio, status) VALUES (?, ?, ?, ?, ?, ?)");
    $result = $insert->execute([
        "Étudiant Test Auth",
        $test_email,
        $hashed_password,
        "+22912345678",
        "Compte créé pour tester l'authentification",
        "active"
    ]);
    
    if ($result) {
        echo "<p style='color: green;'>✅ Étudiant de test créé avec succès</p>";
        
        // Vérifier l'insertion
        $verify_insert = $conn->prepare("SELECT * FROM students WHERE email = ?");
        $verify_insert->execute([$test_email]);
        $student_data = $verify_insert->fetch(PDO::FETCH_ASSOC);
        
        echo "<h4>Données insérées:</h4>";
        echo "<pre>";
        print_r($student_data);
        echo "</pre>";
        
    } else {
        echo "<p style='color: red;'>❌ Erreur lors de la création</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur création étudiant: " . $e->getMessage() . "</p>";
}

// 6. Test du modèle StudentModel
echo "<h2>🧪 ÉTAPE 6: Test StudentModel</h2>";

try {
    $studentModel = new StudentModel();
    echo "<p style='color: green;'>✅ StudentModel initialisé</p>";
    
    // Test de connexion
    echo "<h3>Test de connexion avec StudentModel:</h3>";
    echo "<p>Email: '$test_email'</p>";
    echo "<p>Password: '$test_password'</p>";
    
    $login_result = $studentModel->login($test_email, $test_password);
    
    if ($login_result) {
        echo "<p style='color: green;'>✅ CONNEXION RÉUSSIE!</p>";
        echo "<h4>Résultat:</h4>";
        echo "<pre>";
        print_r($login_result);
        echo "</pre>";
    } else {
        echo "<p style='color: red;'>❌ CONNEXION ÉCHOUÉE</p>";
        
        // Debug détaillé
        echo "<h4>Debug détaillé:</h4>";
        
        // Vérifier si l'étudiant existe
        $check_query = $conn->prepare("SELECT * FROM students WHERE email = ? AND status = 'active'");
        $check_query->execute([$test_email]);
        
        if ($check_query->rowCount() > 0) {
            $student = $check_query->fetch(PDO::FETCH_ASSOC);
            echo "<p>✅ Étudiant trouvé dans la base</p>";
            echo "<p>ID: " . $student['id'] . "</p>";
            echo "<p>Email: " . $student['email'] . "</p>";
            echo "<p>Status: " . $student['status'] . "</p>";
            
            // Test de password_verify directement
            echo "<h4>Test direct de password_verify:</h4>";
            $direct_verify = password_verify($test_password, $student['password']);
            echo "<p>Password verify direct: " . ($direct_verify ? 'RÉUSSI' : 'ÉCHOUÉ') . "</p>";
            
            if (!$direct_verify) {
                echo "<p style='color: orange;'>⚠️ Le problème vient du hashage/verification</p>";
                
                // Informations sur le hash stocké
                $hash_info = password_get_info($student['password']);
                echo "<h4>Informations sur le hash stocké:</h4>";
                echo "<pre>";
                print_r($hash_info);
                echo "</pre>";
                
                // Recréer le hash et comparer
                $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
                echo "<p>Nouveau hash généré: " . substr($new_hash, 0, 20) . "...</p>";
                
                // Mettre à jour le hash
                $update_hash = $conn->prepare("UPDATE students SET password = ? WHERE email = ?");
                $update_result = $update_hash->execute([$new_hash, $test_email]);
                
                if ($update_result) {
                    echo "<p style='color: green;'>✅ Hash mis à jour</p>";
                    
                    // Retester la connexion
                    $retry_login = $studentModel->login($test_email, $test_password);
                    if ($retry_login) {
                        echo "<p style='color: green;'>✅ Connexion réussie après mise à jour!</p>";
                    } else {
                        echo "<p style='color: red;'>❌ Toujours échec après mise à jour</p>";
                    }
                }
            }
            
        } else {
            echo "<p style='color: red;'>❌ Étudiant non trouvé ou inactif</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur StudentModel: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// 7. Test du processus de connexion complet
echo "<h2>🔄 ÉTAPE 7: Test Processus Connexion Complet</h2>";

// Simuler une soumission de formulaire
echo "<h3>Simulation de soumission POST:</h3>";

$_POST['action'] = 'login';
$_POST['email'] = $test_email;
$_POST['password'] = $test_password;

echo "<p>Simulation des données POST:</p>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

// Exécuter le même code que login.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    echo "<h4>Traitement du formulaire:</h4>";
    echo "<p>Email reçu: '$email'</p>";
    echo "<p>Password reçu: '$password'</p>";
    
    if (empty($email) || empty($password)) {
        echo "<p style='color: red;'>❌ Champs vides</p>";
    } else {
        try {
            $studentModel = new StudentModel();
            $student = $studentModel->login($email, $password);
            
            if ($student) {
                echo "<p style='color: green;'>✅ Connexion simulée réussie!</p>";
                echo "<h4>Session qui serait créée:</h4>";
                $session_data = [
                    'student_logged_in' => true,
                    'student_id' => $student['id'],
                    'student_full_name' => $student['full_name'],
                    'student_email' => $student['email'],
                    'student_data' => [
                        'id' => $student['id'],
                        'full_name' => $student['full_name'],
                        'email' => $student['email'],
                        'login_time' => date('Y-m-d H:i:s'),
                        'last_activity' => date('Y-m-d H:i:s')
                    ]
                ];
                echo "<pre>";
                print_r($session_data);
                echo "</pre>";
            } else {
                echo "<p style='color: red;'>❌ Connexion simulée échouée</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Exception: " . $e->getMessage() . "</p>";
        }
    }
}

// 8. Recommandations
echo "<h2>💡 RECOMMANDATIONS FINALES</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 8px;'>";
echo "<h3>Solutions possibles:</h3>";
echo "<ol>";
echo "<li><strong>Vérifiez que la table students utilise bien VARCHAR(255) pour le password</strong></li>";
echo "<li><strong>Assurez-vous que le charset est utf8mb4_unicode_ci</strong></li>";
echo "<li><strong>Recréez l'étudiant de test avec le script ci-dessus</strong></li>";
echo "<li><strong>Vérifiez que password_verify() fonctionne avec le hash stocké</strong></li>";
echo "<li><strong>Testez avec une connexion directe à la base de données</strong></li>";
echo "</ol>";
echo "</div>";

echo "<h2>🔗 LIENS UTILES</h2>";
echo "<ul>";
echo "<li><a href='login.php'>🔐 Page de connexion normale</a></li>";
echo "<li><a href='fix_student_login.php'>🔧 Script de correction</a></li>";
echo "<li><a href='index.php?page=student-dashboard'>📊 Dashboard étudiant</a></li>";
echo "</ul>";

echo "<hr>";
echo "<p><small>Débogage terminé le " . date('Y-m-d H:i:s') . "</small></p>";
error_log("=== FIN DÉBOGAGE AUTH ÉTUDIANT ===");
?>
