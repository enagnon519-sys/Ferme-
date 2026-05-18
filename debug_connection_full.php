<?php
// DIAGNOSTIC COMPLET DE LA CONNEXION ÉTUDIANT
session_start();
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'models/StudentModel.php';

echo "<h1>🔍 DIAGNOSTIC COMPLET DE CONNEXION ÉTUDIANT</h1>";

// ÉTAPE 1: Vérifier la configuration de base
echo "<h2>📋 ÉTAPE 1: Configuration de Base</h2>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Méthode HTTP:</strong> " . $_SERVER['REQUEST_METHOD'] . "</p>";
echo "<p><strong>Timestamp:</strong> " . date('Y-m-d H:i:s') . "</p>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    echo "<p><strong>Email reçu:</strong> '$email'</p>";
    echo "<p><strong>Mot de passe reçu:</strong> '$password'</p>";
    echo "<p><strong>POST data:</strong></p>";
    echo "<pre>" . print_r($_POST, true) . "</pre>";
}

// ÉTAPE 2: Vérifier la connexion à la base de données
echo "<h2>🗄️ ÉTAPE 2: Connexion Base de Données</h2>";
try {
    $database = new Database();
    $conn = $database->getConnection();
    echo "<p style='color: green;'>✅ Connexion à la base de données réussie</p>";
    
    // Vérifier si la table students existe
    $table_check = $conn->query("SHOW TABLES LIKE 'students'");
    if ($table_check->rowCount() > 0) {
        echo "<p style='color: green;'>✅ Table 'students' existe</p>";
    } else {
        echo "<p style='color: red;'>❌ Table 'students' n'existe pas</p>";
        exit;
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur de connexion DB: " . $e->getMessage() . "</p>";
    exit;
}

// ÉTAPE 3: Vérifier l'étudiant dans la base de données
echo "<h2>👤 ÉTAPE 3: Vérification Étudiant</h2>";
try {
    if (!empty($email)) {
        $query = "SELECT * FROM students WHERE email = :email AND status = 'active' LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "<p style='color: green;'>✅ Étudiant trouvé dans la base de données</p>";
            echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
            echo "<tr><th>ID</th><td>" . $student['id'] . "</td></tr>";
            echo "<tr><th>Nom</th><td>" . htmlspecialchars($student['full_name']) . "</td></tr>";
            echo "<tr><th>Email</th><td>" . htmlspecialchars($student['email']) . "</td></tr>";
            echo "<tr><th>Status</th><td>" . $student['status'] . "</td></tr>";
            echo "<tr><th>Password Hash</th><td><code style='font-size: 10px;'>" . $student['password'] . "</code></td></tr>";
            echo "</table>";
            
            // ÉTAPE 4: Tester la vérification du mot de passe
            echo "<h2>🔐 ÉTAPE 4: Vérification Mot de Passe</h2>";
            
            if (!empty($password)) {
                echo "<p><strong>Mot de passe à vérifier:</strong> '$password'</p>";
                
                // Test direct avec password_verify
                $direct_verify = password_verify($password, $student['password']);
                echo "<p><strong>password_verify() direct:</strong> ";
                echo $direct_verify ? "<span style='color: green;'>✅ RÉUSSI</span>" : "<span style='color: red;'>❌ ÉCHOUÉ</span>";
                echo "</p>";
                
                // Test avec le modèle
                $studentModel = new StudentModel();
                $model_result = $studentModel->login($email, $password);
                
                echo "<p><strong>StudentModel->login():</strong> ";
                if ($model_result) {
                    echo "<span style='color: green;'>✅ RÉUSSI</span>";
                    echo "<pre>" . print_r($model_result, true) . "</pre>";
                } else {
                    echo "<span style='color: red;'>❌ ÉCHOUÉ</span>";
                }
                
                // Générer un nouveau hash pour comparaison
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                echo "<p><strong>Nouveau hash généré:</strong> <code style='font-size: 10px;'>$new_hash</code></p>";
                
                // Comparaison des hashes
                echo "<p><strong>Hash en DB:</strong> <code style='font-size: 10px;'>" . $student['password'] . "</code></p>";
                
            } else {
                echo "<p style='color: orange;'>⚠️ Mot de passe vide</p>";
            }
            
        } else {
            echo "<p style='color: red;'>❌ Étudiant non trouvé dans la base de données</p>";
            
            // Afficher tous les étudiants pour débogage
            $all_students = $conn->query("SELECT id, full_name, email, status FROM students")->fetchAll(PDO::FETCH_ASSOC);
            echo "<p><strong>Tous les étudiants dans la base:</strong></p>";
            echo "<pre>" . print_r($all_students, true) . "</pre>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ Email vide</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur lors de la vérification: " . $e->getMessage() . "</p>";
}

// ÉTAPE 5: Tester la création de session
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($email) && !empty($password)) {
    echo "<h2>🔑 ÉTAPE 5: Test Session</h2>";
    
    $studentModel = new StudentModel();
    $student = $studentModel->login($email, $password);
    
    if ($student) {
        echo "<p style='color: green;'>✅ Connexion réussie, création de la session...</p>";
        
        // Créer la session manuellement pour tester
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_full_name'] = $student['full_name'];
        $_SESSION['student_email'] = $student['email'];
        
        echo "<p><strong>Session créée:</strong></p>";
        echo "<pre>" . print_r($_SESSION, true) . "</pre>";
        
        echo "<p><a href='student_dashboard_test.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>📊 Tester le Dashboard</a></p>";
        
    } else {
        echo "<p style='color: red;'>❌ Échec de la connexion, pas de session créée</p>";
    }
}

// Formulaire de test
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Diagnostic Connexion</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .form-container { 
            background: #f8f9fa; 
            padding: 20px; 
            border-radius: 8px; 
            max-width: 400px; 
            margin: 20px 0;
        }
        input { width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
    </style>
</head>
<body>
    <div class="form-container">
        <h3>🧪 Formulaire de Test</h3>
        <form method="POST">
            <input type="email" name="email" value="etudiant@ferme-engnon.bj" placeholder="Email" required>
            <input type="password" name="password" value="engnon2024" placeholder="Mot de passe" required>
            <button type="submit">🔍 Lancer le Diagnostic</button>
        </form>
    </div>
</body>
</html>
<?php
}
?>

<p><a href="index.php?page=accueil">🏠 Retour à l'accueil</a></p>
<p><a href="index.php?page=student-login">🔐 Page de connexion normale</a></p>
