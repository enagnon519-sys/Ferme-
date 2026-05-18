<?php
// ANALYSE COMPLÈTE DU BACKEND D'AUTHENTIFICATION
// Identification du problème exact dans la logique backend

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 ANALYSE BACKEND AUTHENTIFICATION ÉTUDIANT</h1>";

// 1. Analyse du système de routing
echo "<h2>📋 ÉTAPE 1: Analyse du Système de Routing</h2>";

// Lire le fichier index.php pour comprendre la logique
$index_content = file_get_contents('index.php');
echo "<h3>Configuration du Router dans index.php:</h3>";
echo "<pre style='background: #f5f5f5; padding: 10px; font-size: 12px;'>";
echo htmlspecialchars(substr($index_content, 0, 2000)) . "...";
echo "</pre>";

// Extraire les routes importantes
preg_match_all("/'(\w+)' => '([^']+)'/", $index_content, $matches);
echo "<h4>Routes configurées:</h4>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Page</th><th>Fichier</th></tr>";
for ($i = 0; $i < count($matches[1]); $i++) {
    echo "<tr>";
    echo "<td>" . $matches[1][$i] . "</td>";
    echo "<td>" . $matches[2][$i] . "</td>";
    echo "</tr>";
}
echo "</table>";

// 2. Vérifier la page de login actuelle
echo "<h2>🔐 ÉTAPE 2: Analyse de la Page Login Actuelle</h2>";

$login_file = 'login.php';
if (file_exists($login_file)) {
    $login_content = file_get_contents($login_file);
    
    echo "<h3>Contenu de login.php:</h3>";
    
    // Analyser les imports
    preg_match_all("/require_once\s+'([^']+)'/", $login_content, $imports);
    echo "<h4>Imports dans login.php:</h4>";
    foreach ($imports[1] as $import) {
        echo "<p>• " . $import . " - " . (file_exists($import) ? "✅ Existe" : "❌ Manquant") . "</p>";
    }
    
    // Analyser le traitement POST
    if (strpos($login_content, 'StudentModel') !== false) {
        echo "<p style='color: green;'>✅ Utilise StudentModel</p>";
    } else {
        echo "<p style='color: red;'>❌ N'utilise pas StudentModel</p>";
    }
    
    // Analyser la gestion des sessions
    if (strpos($login_content, '$_SESSION') !== false) {
        echo "<p style='color: green;'>✅ Gère les sessions</p>";
    } else {
        echo "<p style='color: red;'>❌ Ne gère pas les sessions</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Fichier login.php introuvable</p>";
}

// 3. Analyser le StudentModel
echo "<h2>🧪 ÉTAPE 3: Analyse du StudentModel</h2>";

$student_model_file = 'models/StudentModel.php';
if (file_exists($student_model_file)) {
    $student_model_content = file_get_contents($student_model_file);
    
    echo "<h3>Analyse de StudentModel.php:</h3>";
    
    // Vérifier les imports
    if (strpos($student_model_content, 'database.php') !== false) {
        echo "<p style='color: green;'>✅ Importe database.php</p>";
    } else {
        echo "<p style='color: red;'>❌ N'importe pas database.php</p>";
    }
    
    // Vérifier la méthode login
    if (strpos($student_model_content, 'public function login') !== false) {
        echo "<p style='color: green;'>✅ Méthode login présente</p>";
        
        // Extraire la méthode login
        preg_match('/public function login\([^{]*\{([^}]*(\{[^}]*\}[^}]*)*)\}/', $student_model_content, $login_method);
        if (!empty($login_method[1])) {
            echo "<h4>Méthode login:</h4>";
            echo "<pre style='background: #f5f5f5; padding: 10px; font-size: 12px;'>";
            echo htmlspecialchars($login_method[1]);
            echo "</pre>";
        }
    } else {
        echo "<p style='color: red;'>❌ Méthode login absente</p>";
    }
    
    // Vérifier password_verify
    if (strpos($student_model_content, 'password_verify') !== false) {
        echo "<p style='color: green;'>✅ Utilise password_verify</p>";
    } else {
        echo "<p style='color: red;'>❌ N'utilise pas password_verify</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Fichier StudentModel.php introuvable</p>";
}

// 4. Analyser la configuration de la base de données
echo "<h2>🗄️ ÉTAPE 4: Analyse Configuration Base de Données</h2>";

$config_file = 'config/config.php';
if (file_exists($config_file)) {
    $config_content = file_get_contents($config_file);
    
    echo "<h3>Configuration dans config.php:</h3>";
    
    // Vérifier les constantes de base de données
    $db_constants = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];
    foreach ($db_constants as $const) {
        if (strpos($config_content, $const) !== false) {
            echo "<p style='color: green;'>✅ $const défini</p>";
        } else {
            echo "<p style='color: red;'>❌ $const non défini</p>";
        }
    }
    
    // Vérifier session_start
    if (strpos($config_content, 'session_start') !== false) {
        echo "<p style='color: green;'>✅ session_start() appelé</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ session_start() non appelé dans config.php</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Fichier config.php introuvable</p>";
}

// 5. Analyser la base de données
echo "<h2>🔌 ÉTAPE 5: Test Connexion Base de Données</h2>";

try {
    require_once 'config/config.php';
    require_once 'config/database.php';
    
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<p style='color: green;'>✅ Connexion à la base de données réussie</p>";
        
        // Vérifier la table students
        $table_check = $conn->query("SHOW TABLES LIKE 'students'");
        if ($table_check->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Table students existe</p>";
            
            // Compter les étudiants
            $count = $conn->query("SELECT COUNT(*) as count FROM students")->fetch(PDO::FETCH_ASSOC);
            echo "<p>📊 Nombre d'étudiants: " . $count['count'] . "</p>";
            
            // Afficher la structure
            $structure = $conn->query("DESCRIBE students");
            echo "<h4>Structure de la table students:</h4>";
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
            while ($row = $structure->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $row['Field'] . "</td>";
                echo "<td>" . $row['Type'] . "</td>";
                echo "<td>" . $row['Null'] . "</td>";
                echo "<td>" . $row['Key'] . "</td>";
                echo "<td>" . $row['Default'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Vérifier l'étudiant de test
            $test_email = "etudiant@ferme-engnon.bj";
            $student_check = $conn->prepare("SELECT * FROM students WHERE email = ?");
            $student_check->execute([$test_email]);
            
            if ($student_check->rowCount() > 0) {
                $student = $student_check->fetch(PDO::FETCH_ASSOC);
                echo "<p style='color: green;'>✅ Étudiant de test trouvé</p>";
                echo "<h4>Détails de l'étudiant de test:</h4>";
                echo "<pre>";
                print_r($student);
                echo "</pre>";
                
                // Test de password_verify
                $test_password = "engnon2024";
                $password_check = password_verify($test_password, $student['password']);
                echo "<h4>Test password_verify:</h4>";
                echo "<p>Mot de passe test: '$test_password'</p>";
                echo "<p>Hash stocké: " . substr($student['password'], 0, 30) . "...</p>";
                echo "<p style='color: " . ($password_check ? 'green' : 'red') . ";'>Résultat: " . ($password_check ? '✅ VALIDE' : '❌ INVALIDE') . "</p>";
                
                if (!$password_check) {
                    echo "<p style='color: orange;'>⚠️ Le hashage du mot de passe semble incorrect</p>";
                    
                    // Recréer le hash
                    $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
                    echo "<p>Nouveau hash correct: " . substr($new_hash, 0, 30) . "...</p>";
                    
                    // Mettre à jour
                    $update = $conn->prepare("UPDATE students SET password = ? WHERE email = ?");
                    $update_result = $update->execute([$new_hash, $test_email]);
                    
                    if ($update_result) {
                        echo "<p style='color: green;'>✅ Hash mis à jour avec succès</p>";
                    } else {
                        echo "<p style='color: red;'>❌ Erreur lors de la mise à jour du hash</p>";
                    }
                }
                
            } else {
                echo "<p style='color: red;'>❌ Étudiant de test non trouvé</p>";
                echo "<p>Création de l'étudiant de test...</p>";
                
                $hashed_password = password_hash($test_password, PASSWORD_DEFAULT);
                $insert = $conn->prepare("INSERT INTO students (full_name, email, password, status) VALUES (?, ?, ?, 'active')");
                $insert_result = $insert->execute(["Étudiant Test", $test_email, $hashed_password]);
                
                if ($insert_result) {
                    echo "<p style='color: green;'>✅ Étudiant de test créé</p>";
                } else {
                    echo "<p style='color: red;'>❌ Erreur lors de la création</p>";
                }
            }
            
        } else {
            echo "<p style='color: red;'>❌ Table students n'existe pas</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Connexion à la base de données échouée</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}

// 6. Test du processus d'authentification complet
echo "<h2>🔄 ÉTAPE 6: Test Processus Authentification Complet</h2>";

try {
    require_once 'models/StudentModel.php';
    $studentModel = new StudentModel();
    
    echo "<p style='color: green;'>✅ StudentModel initialisé</p>";
    
    // Test de connexion
    $test_email = "etudiant@ferme-engnon.bj";
    $test_password = "engnon2024";
    
    echo "<h3>Test de connexion:</h3>";
    echo "<p>Email: '$test_email'</p>";
    echo "<p>Password: '$test_password'</p>";
    
    $login_result = $studentModel->login($test_email, $test_password);
    
    if ($login_result) {
        echo "<p style='color: green;'>✅ CONNEXION RÉUSSIE!</p>";
        echo "<h4>Résultat:</h4>";
        echo "<pre>";
        print_r($login_result);
        echo "</pre>";
        
        // Simuler la création de session
        echo "<h3>Simulation de session:</h3>";
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_id'] = $login_result['id'];
        $_SESSION['student_full_name'] = $login_result['full_name'];
        $_SESSION['student_email'] = $login_result['email'];
        $_SESSION['student_data'] = [
            'id' => $login_result['id'],
            'full_name' => $login_result['full_name'],
            'email' => $login_result['email'],
            'login_time' => date('Y-m-d H:i:s'),
            'last_activity' => date('Y-m-d H:i:s')
        ];
        
        echo "<p style='color: green;'>✅ Session créée avec succès</p>";
        echo "<pre>";
        print_r($_SESSION);
        echo "</pre>";
        
    } else {
        echo "<p style='color: red;'>❌ CONNEXION ÉCHOUÉE</p>";
        
        // Debug détaillé
        echo "<h4>Debug détaillé:</h4>";
        
        $conn = $database->getConnection();
        $check_query = $conn->prepare("SELECT * FROM students WHERE email = ?");
        $check_query->execute([$test_email]);
        
        if ($check_query->rowCount() > 0) {
            $student = $check_query->fetch(PDO::FETCH_ASSOC);
            echo "<p>✅ Étudiant trouvé en base</p>";
            
            // Test direct de password_verify
            $direct_check = password_verify($test_password, $student['password']);
            echo "<p>Test direct password_verify: " . ($direct_check ? '✅ RÉUSSI' : '❌ ÉCHOUÉ') . "</p>";
            
            if (!$direct_check) {
                echo "<p style='color: orange;'>⚠️ Le problème est dans password_verify</p>";
                
                // Informations sur le hash
                $hash_info = password_get_info($student['password']);
                echo "<h4>Informations sur le hash:</h4>";
                echo "<pre>";
                print_r($hash_info);
                echo "</pre>";
            }
            
        } else {
            echo "<p>❌ Étudiant non trouvé en base</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur StudentModel: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// 7. Analyse des sessions
echo "<h2>🔄 ÉTAPE 7: Analyse des Sessions</h2>";

echo "<h3>Configuration des sessions:</h3>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session status: " . session_status() . "</p>";
echo "<p>Session save path: " . session_save_path() . "</p>";

echo "<h3>Contenu actuel de la session:</h3>";
if (!empty($_SESSION)) {
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
} else {
    echo "<p>Session vide</p>";
}

// 8. Recommandations
echo "<h2>💡 RECOMMANDATIONS FINALES</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 8px;'>";
echo "<h3>Problèmes identifiés et solutions:</h3>";
echo "<ol>";
echo "<li><strong>Vérifiez que la table students existe</strong> - Le script la créera si nécessaire</li>";
echo "<li><strong>Vérifiez le hashage du mot de passe</strong> - Le script corrigera automatiquement</li>";
echo "<li><strong>Assurez-vous que StudentModel est bien importé</strong> - Dans login.php</li>";
echo "<li><strong>Vérifiez la gestion des sessions</strong> - session_start() doit être appelé</li>";
echo "<li><strong>Testez le processus complet</strong> - Utilisez le script de test ci-dessus</li>";
echo "</ol>";
echo "</div>";

echo "<h2>🔗 LIENS DE TEST</h2>";
echo "<ul>";
echo "<li><a href='login.php'>🔐 Page de connexion normale</a></li>";
echo "<li><a href='auth_debug_complete.php'>🔍 Script de débogage complet</a></li>";
echo "<li><a href='fix_student_login.php'>🔧 Script de correction</a></li>";
echo "<li><a href='login_fixed.php'>🔧 Page de connexion corrigée</a></li>";
echo "</ul>";

echo "<hr>";
echo "<p><small>Analyse terminée le " . date('Y-m-d H:i:s') . "</small></p>";
?>
