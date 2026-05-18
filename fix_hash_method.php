<?php
// CORRECTION DU PROBLÈME DE HASHAGE
require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

echo "<h1>🔧 CORRECTION DU PROBLÈME DE HASHAGE</h1>";

// ÉTAPE 1: Vérifier l'étudiant actuel
echo "<h2>📋 ÉTAPE 1: Vérification Étudiant Actuel</h2>";
$query = "SELECT * FROM students WHERE email = 'etudiant@ferme-engnon.bj'";
$stmt = $conn->prepare($query);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if ($student) {
    echo "<p style='color: green;'>✅ Étudiant trouvé</p>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>ID</th><td>" . $student['id'] . "</td></tr>";
    echo "<tr><th>Nom</th><td>" . htmlspecialchars($student['full_name']) . "</td></tr>";
    echo "<tr><th>Email</th><td>" . htmlspecialchars($student['email']) . "</td></tr>";
    echo "<tr><th>Password Hash</th><td><code style='font-size: 10px;'>" . $student['password'] . "</code></td></tr>";
    echo "</table>";
    
    // ÉTAPE 2: Tester le hash actuel
    echo "<h2>🧪 ÉTAPE 2: Test Hash Actuel</h2>";
    $password_test = 'engnon2024';
    
    echo "<p><strong>Mot de passe testé:</strong> <code>$password_test</code></p>";
    
    // Test avec password_verify
    $is_valid = password_verify($password_test, $student['password']);
    echo "<p><strong>password_verify() résultat:</strong> ";
    echo $is_valid ? "<span style='color: green;'>✅ VALIDE</span>" : "<span style='color: red;'>❌ INVALIDE</span>";
    echo "</p>";
    
    // ÉTAPE 3: Générer un nouveau hash correct
    echo "<h2>🔐 ÉTAPE 3: Génération Nouveau Hash</h2>";
    
    $correct_hash = password_hash($password_test, PASSWORD_DEFAULT);
    echo "<p><strong>Nouveau hash généré:</strong> <code style='font-size: 10px;'>$correct_hash</code></p>";
    
    // Tester le nouveau hash
    $new_hash_valid = password_verify($password_test, $correct_hash);
    echo "<p><strong>Test nouveau hash:</strong> ";
    echo $new_hash_valid ? "<span style='color: green;'>✅ VALIDE</span>" : "<span style='color: red;'>❌ INVALIDE</span>";
    echo "</p>";
    
    // ÉTAPE 4: Mettre à jour la base de données
    echo "<h2>💾 ÉTAPE 4: Mise à Jour Base de Données</h2>";
    
    if (!$is_valid) {
        echo "<p style='color: orange;'>⚠️ Le hash actuel est invalide. Mise à jour en cours...</p>";
        
        $update_query = "UPDATE students SET password = :new_password WHERE email = :email";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bindParam(':new_password', $correct_hash);
        $update_stmt->bindParam(':email', $student['email']);
        
        if ($update_stmt->execute()) {
            echo "<p style='color: green;'>✅ Hash mis à jour avec succès!</p>";
            
            // Vérifier la mise à jour
            $verify_query = "SELECT password FROM students WHERE email = 'etudiant@ferme-engnon.bj'";
            $verify_stmt = $conn->prepare($verify_query);
            $verify_stmt->execute();
            $updated_student = $verify_stmt->fetch(PDO::FETCH_ASSOC);
            
            echo "<p><strong>Nouveau hash dans la base:</strong> <code style='font-size: 10px;'>" . $updated_student['password'] . "</code></p>";
            
            // Test final
            $final_test = password_verify($password_test, $updated_student['password']);
            echo "<p><strong>Test final:</strong> ";
            echo $final_test ? "<span style='color: green;'>✅ SUCCÈS!</span>" : "<span style='color: red;'>❌ ÉCHEC!</span>";
            echo "</p>";
            
        } else {
            echo "<p style='color: red;'>❌ Erreur lors de la mise à jour</p>";
        }
    } else {
        echo "<p style='color: green;'>✅ Le hash actuel est déjà valide!</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Étudiant non trouvé. Création en cours...</p>";
    
    // Créer l'étudiant avec le bon hash
    $password = 'engnon2024';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $insert_query = "INSERT INTO students (full_name, email, password, status) 
                    VALUES ('Étudiant Test', 'etudiant@ferme-engnon.bj', :password, 'active')";
    
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bindParam(':password', $hashed_password);
    
    if ($insert_stmt->execute()) {
        echo "<p style='color: green;'>✅ Étudiant créé avec hash correct!</p>";
        
        // Test immédiat
        $test_query = "SELECT password FROM students WHERE email = 'etudiant@ferme-engnon.bj'";
        $test_stmt = $conn->prepare($test_query);
        $test_stmt->execute();
        $test_student = $test_stmt->fetch(PDO::FETCH_ASSOC);
        
        $test_result = password_verify($password, $test_student['password']);
        echo "<p><strong>Test création:</strong> ";
        echo $test_result ? "<span style='color: green;'>✅ SUCCÈS!</span>" : "<span style='color: red;'>❌ ÉCHEC!</span>";
        echo "</p>";
    } else {
        echo "<p style='color: red;'>❌ Erreur lors de la création</p>";
    }
}

// ÉTAPE 5: Test du modèle StudentModel
echo "<h2>🔍 ÉTAPE 5: Test du Modèle StudentModel</h2>";
require_once 'models/StudentModel.php';
$studentModel = new StudentModel();

$test_email = 'etudiant@ferme-engnon.bj';
$test_password = 'engnon2024';

echo "<p><strong>Test StudentModel->login():</strong></p>";
$model_result = $studentModel->login($test_email, $test_password);

if ($model_result) {
    echo "<p style='color: green;'>✅ StudentModel fonctionne!</p>";
    echo "<pre>" . print_r($model_result, true) . "</pre>";
} else {
    echo "<p style='color: red;'>❌ StudentModel échoue encore...</p>";
    
    // Débogage du modèle
    echo "<h3>🔍 Débogage du modèle:</h3>";
    
    // Test direct dans le modèle
    try {
        $query = "SELECT id, full_name, email, password, status FROM students WHERE email = :email AND status = 'active' LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $test_email, PDO::PARAM_STR);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            echo "<p style='color: red;'>❌ Aucun étudiant trouvé dans le modèle</p>";
        } else {
            $student_data = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "<p style='color: blue;'>ℹ️ Étudiant trouvé dans le modèle:</p>";
            echo "<pre>" . print_r($student_data, true) . "</pre>";
            
            // Test password_verify
            $verify_result = password_verify($test_password, $student_data['password']);
            echo "<p><strong>password_verify dans modèle:</strong> ";
            echo $verify_result ? "<span style='color: green;'>✅ SUCCÈS</span>" : "<span style='color: red;'>❌ ÉCHEC</span>";
            echo "</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Erreur dans le modèle: " . $e->getMessage() . "</p>";
    }
}

// ÉTAPE 6: Test final de connexion
echo "<h2>🎯 ÉTAPE 6: Test Final de Connexion</h2>";
if ($model_result) {
    echo "<div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3>✅ SUCCÈS TOTAL!</h3>";
    echo "<p>Le problème de hashage est résolu!</p>";
    echo "<p><strong>Identifiants valides:</strong></p>";
    echo "<ul>";
    echo "<li>Email: <code>etudiant@ferme-engnon.bj</code></li>";
    echo "<li>Mot de passe: <code>engnon2024</code></li>";
    echo "</ul>";
    echo "<p><a href='index.php?page=student-login' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔐 Tester la connexion normale</a></p>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3>❌ PROBLÈME PERSISTE</h3>";
    echo "<p>Le problème de hashage n'est pas encore résolu.</p>";
    echo "<p>Vérifiez les logs d'erreurs PHP.</p>";
    echo "</div>";
}
?>

<p><a href="index.php?page=accueil">🏠 Retour à l'accueil</a></p>
