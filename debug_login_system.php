<?php
// Debug final du système de connexion - Diagnostic complet
// Ferme Engnon - Trouver la cause exacte du problème de connexion

require_once 'config/config.php';
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Debug Final Connexion - Ferme Engnon</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .section { border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .section h3 { margin: 0 0 15px 0; color: #84cc16; }
        .status { padding: 10px; border-radius: 5px; margin: 10px 0; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .code { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; margin: 10px 0; overflow-x: auto; white-space: pre-wrap; }
        .btn { background: #84cc16; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn:hover { background: #65a30d; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .student-row { border: 1px solid #ddd; padding: 10px; margin: 5px 0; border-radius: 5px; background: #f9f9f9; }
        .test-result { padding: 10px; margin: 10px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Debug Final du Système de Connexion</h1>";

// Étape 1: Vérification de la base de données brute
echo "<div class='section'>
    <h3>🗄️ Étape 1: Vérification Base de Données Brute</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<div class='status success'>✅ Connexion DB réussie</div>";
        
        // Vérifier si la table existe
        $table_check = $conn->query("SHOW TABLES LIKE 'students'");
        if ($table_check->rowCount() > 0) {
            echo "<div class='status success'>✅ Table students existe</div>";
            
            // Compter les étudiants
            $count_query = $conn->query("SELECT COUNT(*) as count FROM students");
            $count = $count_query->fetch(PDO::FETCH_ASSOC)['count'];
            echo "<div class='status info'>ℹ️ Nombre d'étudiants: $count</div>";
            
            // Afficher tous les étudiants avec leurs données brutes
            $students_query = $conn->query("SELECT id, full_name, email, password, phone, status, created_at FROM students ORDER BY id");
            $students = $students_query->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<h4>📋 Données Brutes des Étudiants:</h4>";
            foreach ($students as $student) {
                echo "<div class='student-row'>
                    <strong>ID:</strong> {$student['id']}<br>
                    <strong>Nom:</strong> {$student['full_name']}<br>
                    <strong>Email:</strong> {$student['email']}<br>
                    <strong>Password Hash:</strong> " . substr($student['password'], 0, 20) . "...<br>
                    <strong>Status:</strong> {$student['status']}<br>
                    <strong>Créé:</strong> {$student['created_at']}
                </div>";
            }
            
        } else {
            echo "<div class='status error'>❌ Table students n'existe pas</div>";
        }
    }
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur DB: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 2: Test de hashage manuel
echo "<div class='section'>
    <h3>🔐 Étape 2: Test de Hashage Manuel</h3>";

$test_passwords = ['ferme2024', 'engnon2024', 'agriculture2024'];

foreach ($test_passwords as $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo "<div class='test-result'>
        <strong>Mot de passe:</strong> $password<br>
        <strong>Hash généré:</strong> $hash
    </div>";
}

echo "</div>";

// Étape 3: Test de vérification manuelle
echo "<div class='section'>
    <h3>🧪 Étape 3: Test de Vérification Manuel</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    $students_query = $conn->query("SELECT email, password FROM students");
    $students = $students_query->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($students as $student) {
        echo "<h4>Test pour: {$student['email']}</h4>";
        
        foreach ($test_passwords as $password) {
            $verify_result = password_verify($password, $student['password']);
            $status_class = $verify_result ? 'success' : 'error';
            $status_text = $verify_result ? '✅ VALIDE' : '❌ INVALIDE';
            
            echo "<div class='test-result $status_class'>
                <strong>Mot de passe test:</strong> $password<br>
                <strong>Résultat:</strong> $status_text
            </div>";
        }
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur test: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 4: Test du StudentModel
echo "<div class='section'>
    <h3>🔧 Étape 4: Test StudentModel</h3>";

try {
    require_once 'models/StudentModel.php';
    $studentModel = new StudentModel();
    
    echo "<div class='status success'>✅ StudentModel chargé</div>";
    
    // Tester chaque combinaison
    $test_combinations = [
        ['email' => 'jean.koffi@ferme-engnon.bj', 'password' => 'ferme2024'],
        ['email' => 'marie.aho@ferme-engnon.bj', 'password' => 'engnon2024'],
        ['email' => 'paul.tchabi@ferme-engnon.bj', 'password' => 'agriculture2024']
    ];
    
    foreach ($test_combinations as $combo) {
        echo "<h4>Test StudentModel: {$combo['email']}</h4>";
        
        $login_result = $studentModel->login($combo['email'], $combo['password']);
        
        if ($login_result) {
            echo "<div class='status success'>
                ✅ Connexion réussie<br>
                ID: {$login_result['id']}<br>
                Nom: {$login_result['full_name']}
            </div>";
        } else {
            echo "<div class='status error'>
                ❌ Connexion échouée
            </div>";
            
            // Debug: vérifier manuellement
            $database = new Database();
            $conn = $database->getConnection();
            $stmt = $conn->prepare("SELECT password FROM students WHERE email = :email");
            $stmt->bindParam(':email', $combo['email']);
            $stmt->execute();
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($student) {
                $manual_verify = password_verify($combo['password'], $student['password']);
                echo "<div class='code'>
                    Debug manuel pour {$combo['email']}:
                    Password verify: " . ($manual_verify ? 'TRUE' : 'FALSE') . "
                    Hash length: " . strlen($student['password']) . "
                    Hash: " . substr($student['password'], 0, 50) . "...
                </div>";
            }
        }
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur StudentModel: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 5: Test direct avec la base de données
echo "<div class='section'>
    <h3>🔍 Étape 5: Test Direct Base de Données</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    $test_combinations = [
        ['email' => 'jean.koffi@ferme-engnon.bj', 'password' => 'ferme2024'],
        ['email' => 'marie.aho@ferme-engnon.bj', 'password' => 'engnon2024'],
        ['email' => 'paul.tchabi@ferme-engnon.bj', 'password' => 'agriculture2024']
    ];
    
    foreach ($test_combinations as $combo) {
        echo "<h4>Test Direct DB: {$combo['email']}</h4>";
        
        // Requête directe
        $query = "SELECT id, full_name, email, password, status FROM students WHERE email = :email AND status = 'active' LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $combo['email']);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Test de mot de passe
            if (password_verify($combo['password'], $student['password'])) {
                echo "<div class='status success'>
                    ✅ Test direct réussi<br>
                    ID: {$student['id']}<br>
                    Nom: {$student['full_name']}<br>
                    Status: {$student['status']}
                </div>";
            } else {
                echo "<div class='status error'>
                    ❌ Mot de passe incorrect (test direct)<br>
                    Email trouvé mais mot de passe invalide
                </div>";
            }
        } else {
            echo "<div class='status error'>
                ❌ Email non trouvé (test direct)
            </div>";
        }
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur test direct: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 6: Solution alternative - Création d'un étudiant simple
echo "<div class='section'>
    <h3>🛠️ Étape 6: Solution Alternative</h3>";

echo "<div class='status warning'>
    <h4>⚠️ Création d'un étudiant test simple</h4>
    <p>Si les tests échouent, nous allons créer un étudiant avec un mot de passe simple pour tester.</p>
</div>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Supprimer les anciens étudiants
    $conn->exec("DELETE FROM students");
    
    // Créer un étudiant simple
    $simple_email = 'test@ferme-engnon.bj';
    $simple_password = 'test123';
    $simple_hash = password_hash($simple_password, PASSWORD_DEFAULT);
    
    $insert_query = $conn->prepare("
        INSERT INTO students (full_name, email, password, status) 
        VALUES ('Test Simple', :email, :password, 'active')
    ");
    
    $insert_query->bindParam(':email', $simple_email);
    $insert_query->bindParam(':password', $simple_hash);
    
    if ($insert_query->execute()) {
        echo "<div class='status success'>
            ✅ Étudiant simple créé<br>
            Email: $simple_email<br>
            Mot de passe: $simple_password
        </div>";
        
        // Test immédiat
        if (password_verify($simple_password, $simple_hash)) {
            echo "<div class='status success'>✅ Vérification du hash réussie</div>";
        } else {
            echo "<div class='status error'>❌ Vérification du hash échouée</div>";
        }
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur création simple: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

echo "<div class='section'>
    <h3>🔗 Actions</h3>
    <div style='text-align: center;'>
        <a href='../index.php?page=student-login' class='btn'>🔐 Tester la connexion</a>
        <a href='../index.php?page=register' class='btn'>📝 Créer un compte</a>
        <a href='reset_student_system.php' class='btn btn-danger'>🔄 Reset complet</a>
    </div>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
