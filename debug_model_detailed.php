<?php
// DIAGNOSTIC RADICAL DU MODÈLE STUDENTMODEL
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/config.php';
require_once 'config/database.php';
require_once 'models/StudentModel.php';

echo "<h1>🔍 DIAGNOSTIC RADICAL DU MODÈLE STUDENTMODEL</h1>";

// ÉTAPE 1: Vérification base de données
echo "<h2>🗄️ ÉTAPE 1: Vérification Base de Données</h2>";
try {
    $database = new Database();
    $conn = $database->getConnection();
    echo "<p style='color: green;'>✅ Connexion DB réussie</p>";
    
    // Vérifier table students
    $table_check = $conn->query("SHOW TABLES LIKE 'students'");
    if ($table_check->rowCount() > 0) {
        echo "<p style='color: green;'>✅ Table students existe</p>";
    } else {
        echo "<p style='color: red;'>❌ Table students n'existe pas</p>";
        exit;
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur DB: " . $e->getMessage() . "</p>";
    exit;
}

// ÉTAPE 2: Vérification étudiant dans la base
echo "<h2>👤 ÉTAPE 2: Vérification Étudiant</h2>";
$email_test = 'etudiant@ferme-engnon.bj';
$password_test = 'engnon2024';

try {
    $query = "SELECT * FROM students WHERE email = :email";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $email_test);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p style='color: green;'>✅ Étudiant trouvé</p>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><td>" . $student['id'] . "</td></tr>";
        echo "<tr><th>Nom</th><td>" . htmlspecialchars($student['full_name']) . "</td></tr>";
        echo "<tr><th>Email</th><td>" . htmlspecialchars($student['email']) . "</td></tr>";
        echo "<tr><th>Status</th><td>" . $student['status'] . "</td></tr>";
        echo "<tr><th>Password</th><td><code style='font-size: 10px;'>" . $student['password'] . "</code></td></tr>";
        echo "</table>";
        
        // ÉTAPE 3: Test password_verify DIRECT
        echo "<h2>🔐 ÉTAPE 3: Test password_verify Direct</h2>";
        $direct_verify = password_verify($password_test, $student['password']);
        echo "<p><strong>password_verify('$password_test', hash):</strong> ";
        echo $direct_verify ? "<span style='color: green;'>✅ SUCCÈS</span>" : "<span style='color: red;'>❌ ÉCHEC</span>";
        echo "</p>";
        
        // Test avec différents formats
        echo "<h3>Tests Additionnels:</h3>";
        $test1 = password_verify('engnon2024', $student['password']);
        $test2 = password_verify('engnon2024', trim($student['password']));
        $test3 = password_verify(trim($password_test), trim($student['password']));
        
        echo "<p>Test 1 (exact): " . ($test1 ? "✅" : "❌") . "</p>";
        echo "<p>Test 2 (trim hash): " . ($test2 ? "✅" : "❌") . "</p>";
        echo "<p>Test 3 (trim both): " . ($test3 ? "✅" : "❌") . "</p>";
        
        // ÉTAPE 4: Recréer le hash si nécessaire
        if (!$direct_verify) {
            echo "<h2>🔧 ÉTAPE 4: Recréation du Hash</h2>";
            $new_hash = password_hash($password_test, PASSWORD_DEFAULT);
            echo "<p><strong>Nouveau hash:</strong> <code style='font-size: 10px;'>$new_hash</code></p>";
            
            // Test du nouveau hash
            $new_verify = password_verify($password_test, $new_hash);
            echo "<p><strong>Test nouveau hash:</strong> " . ($new_verify ? "✅" : "❌") . "</p>";
            
            // Mettre à jour
            $update_query = "UPDATE students SET password = :new_hash WHERE email = :email";
            $update_stmt = $conn->prepare($update_query);
            $update_stmt->bindParam(':new_hash', $new_hash);
            $update_stmt->bindParam(':email', $email_test);
            
            if ($update_stmt->execute()) {
                echo "<p style='color: green;'>✅ Hash mis à jour</p>";
                
                // Re-tester
                $student['password'] = $new_hash;
                $direct_verify = password_verify($password_test, $student['password']);
                echo "<p><strong>Test après mise à jour:</strong> " . ($direct_verify ? "✅" : "❌") . "</p>";
            }
        }
        
        // ÉTAPE 5: Test du StudentModel ÉTAPE PAR ÉTAPE
        echo "<h2>🔍 ÉTAPE 5: Test StudentModel Étape par Étape</h2>";
        
        // Créer une instance
        $studentModel = new StudentModel();
        echo "<p>✅ StudentModel instancié</p>";
        
        // Test direct de la méthode login avec débogage
        echo "<h3>Débogage méthode login():</h3>";
        
        // Simuler exactement ce que fait la méthode login
        try {
            // Étape 1: Validation des entrées
            echo "<p><strong>Étape 1 - Validation entrées:</strong></p>";
            if (empty($email_test) || empty($password_test)) {
                echo "<p style='color: red;'>❌ Champs vides</p>";
            } else {
                echo "<p style='color: green;'>✅ Champs valides</p>";
            }
            
            // Étape 2: Recherche de l'étudiant
            echo "<p><strong>Étape 2 - Recherche étudiant:</strong></p>";
            $query = "SELECT id, full_name, email, password, status FROM students WHERE email = :email AND status = 'active' LIMIT 1";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':email', $email_test, PDO::PARAM_STR);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                echo "<p style='color: red;'>❌ Aucun étudiant trouvé avec status='active'</p>";
                
                // Vérifier le status
                $status_query = "SELECT status FROM students WHERE email = :email";
                $status_stmt = $conn->prepare($status_query);
                $status_stmt->bindParam(':email', $email_test);
                $status_stmt->execute();
                $status_result = $status_stmt->fetch(PDO::FETCH_ASSOC);
                echo "<p><strong>Status réel:</strong> " . ($status_result ? $status_result['status'] : 'NULL') . "</p>";
            } else {
                echo "<p style='color: green;'>✅ Étudiant trouvé avec status='active'</p>";
                $student_data = $stmt->fetch(PDO::FETCH_ASSOC);
                echo "<pre>" . print_r($student_data, true) . "</pre>";
                
                // Étape 3: Vérification du mot de passe
                echo "<p><strong>Étape 3 - Vérification mot de passe:</strong></p>";
                if (password_verify($password_test, $student_data['password'])) {
                    echo "<p style='color: green;'>✅ password_verify réussi</p>";
                    echo "<p style='color: green;'>✅ La connexion devrait fonctionner!</p>";
                    
                    // Test final du modèle
                    echo "<h3>🎯 Test Final du Modèle:</h3>";
                    $model_result = $studentModel->login($email_test, $password_test);
                    
                    if ($model_result) {
                        echo "<p style='color: green;'>✅ StudentModel->login() réussit!</p>";
                        echo "<pre>" . print_r($model_result, true) . "</pre>";
                    } else {
                        echo "<p style='color: red;'>❌ StudentModel->login() échoue malgré password_verify réussi</p>";
                        
                        // Débogage supplémentaire
                        echo "<h4>🔍 Débogage supplémentaire:</h4>";
                        echo "<p>Il y a probablement une erreur dans la logique du modèle StudentModel</p>";
                        echo "<p>Vérifions le code du modèle...</p>";
                    }
                } else {
                    echo "<p style='color: red;'>❌ password_verify échoue</p>";
                }
            }
            
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Exception: " . $e->getMessage() . "</p>";
            echo "<p>Stack trace:</p>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Étudiant non trouvé</p>";
        
        // Créer l'étudiant
        echo "<h2>👤 Création de l'étudiant</h2>";
        $password = 'engnon2024';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $insert_query = "INSERT INTO students (full_name, email, password, status) 
                        VALUES ('Étudiant Test', 'etudiant@ferme-engnon.bj', :password, 'active')";
        
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bindParam(':password', $hashed_password);
        
        if ($insert_stmt->execute()) {
            echo "<p style='color: green;'>✅ Étudiant créé</p>";
        } else {
            echo "<p style='color: red;'>❌ Erreur création</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}

// ÉTAPE 6: Test final de connexion
echo "<h2>🎯 ÉTAPE 6: Test Final Complet</h2>";
try {
    $studentModel = new StudentModel();
    $final_result = $studentModel->login($email_test, $password_test);
    
    if ($final_result) {
        echo "<div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
        echo "<h3>✅ SUCCÈS TOTAL!</h3>";
        echo "<p>La connexion fonctionne maintenant!</p>";
        echo "<p><a href='index.php?page=student-login' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔐 Tester la connexion</a></p>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
        echo "<h3>❌ PROBLÈME IDENTIFIÉ</h3>";
        echo "<p>Le problème est dans le modèle StudentModel lui-même.</p>";
        echo "<p>Nous devons corriger le code du modèle.</p>";
        echo "</div>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur finale: " . $e->getMessage() . "</p>";
}
?>

<p><a href="index.php?page=accueil">🏠 Retour à l'accueil</a></p>
