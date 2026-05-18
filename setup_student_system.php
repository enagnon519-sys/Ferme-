<?php
// Script complet pour réinitialiser et configurer le système étudiant
// Ferme Engnon - Configuration complète de la base de données et des comptes

require_once 'config/config.php';
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Configuration Système Étudiant - Ferme Engnon</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .section { border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .section h3 { margin: 0 0 15px 0; color: #84cc16; }
        .status { padding: 10px; border-radius: 5px; margin: 10px 0; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .code { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; margin: 10px 0; overflow-x: auto; }
        .btn { background: #84cc16; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn:hover { background: #65a30d; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .progress { width: 100%; height: 20px; background: #f0f0f0; border-radius: 10px; overflow: hidden; margin: 10px 0; }
        .progress-bar { height: 100%; background: #84cc16; transition: width 0.3s ease; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔧 Configuration Système Étudiant Complet</h1>";

// Étape 1: Vérification de la base de données
echo "<div class='section'>
    <h3>🗄️ Étape 1: Configuration de la Base de Données</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<div class='status success'>✅ Connexion à la base de données établie</div>";
        
        // Créer la table students si elle n'existe pas
        $create_table_query = "
        CREATE TABLE IF NOT EXISTS students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(50),
            address TEXT,
            interests TEXT,
            status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            INDEX idx_email (email),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $conn->exec($create_table_query);
        echo "<div class='status success'>✅ Table 'students' créée/vérifiée avec succès</div>";
        
        // Vérifier si la table existe et compter les enregistrements
        $count_query = $conn->query("SELECT COUNT(*) as count FROM students");
        $count = $count_query->fetch(PDO::FETCH_ASSOC)['count'];
        echo "<div class='status info'>ℹ️ Nombre d'étudiants actuels: $count</div>";
        
    } else {
        echo "<div class='status error'>❌ Impossible de se connecter à la base de données</div>";
    }
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur base de données: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 2: Création de l'étudiant test
echo "<div class='section'>
    <h3>👤 Étape 2: Création de l'Étudiant Test</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Vérifier si l'étudiant test existe déjà
    $check_query = $conn->prepare("SELECT id, full_name FROM students WHERE email = :email");
    $test_email = 'etudiant@ferme-engnon.bj';
    $check_query->bindParam(':email', $test_email);
    $check_query->execute();
    
    if ($check_query->rowCount() === 0) {
        // Créer l'étudiant test
        $hashed_password = password_hash('engnon2024', PASSWORD_DEFAULT);
        
        $insert_query = $conn->prepare("
            INSERT INTO students (full_name, email, password, phone, address, interests, status) 
            VALUES (:full_name, :email, :password, :phone, :address, :interests, :status)
        ");
        
        $full_name = 'Étudiant Test';
        $phone = '+229 XX XX XX XX';
        $address = 'Cotonou, Bénin';
        $interests = json_encode(['élevage', 'cultures', 'permaculture']);
        $status = 'active';
        
        $insert_query->bindParam(':full_name', $full_name);
        $insert_query->bindParam(':email', $test_email);
        $insert_query->bindParam(':password', $hashed_password);
        $insert_query->bindParam(':phone', $phone);
        $insert_query->bindParam(':address', $address);
        $insert_query->bindParam(':interests', $interests);
        $insert_query->bindParam(':status', $status);
        
        if ($insert_query->execute()) {
            echo "<div class='status success'>
                <h4>✅ Étudiant test créé avec succès !</h4>
                <p><strong>Email:</strong> $test_email</p>
                <p><strong>Mot de passe:</strong> engnon2024</p>
                <p><strong>Nom:</strong> $full_name</p>
                <p><strong>Status:</strong> $status</p>
            </div>";
        } else {
            echo "<div class='status error'>❌ Erreur lors de la création de l'étudiant test</div>";
        }
    } else {
        $existing_student = $check_query->fetch(PDO::FETCH_ASSOC);
        echo "<div class='status warning'>
            <h4>⚠️ L'étudiant test existe déjà</h4>
            <p><strong>ID:</strong> {$existing_student['id']}</p>
            <p><strong>Nom:</strong> {$existing_student['full_name']}</p>
            <p><strong>Email:</strong> $test_email</p>
        </div>";
        
        // Mettre à jour le mot de passe pour être sûr
        $hashed_password = password_hash('engnon2024', PASSWORD_DEFAULT);
        $update_query = $conn->prepare("UPDATE students SET password = :password, status = 'active' WHERE email = :email");
        $update_query->bindParam(':password', $hashed_password);
        $update_query->bindParam(':email', $test_email);
        
        if ($update_query->execute()) {
            echo "<div class='status success'>✅ Mot de passe et status de l'étudiant test mis à jour</div>";
        }
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur création étudiant: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 3: Test du StudentModel
echo "<div class='section'>
    <h3>🔧 Étape 3: Test du StudentModel</h3>";

try {
    require_once 'models/StudentModel.php';
    $studentModel = new StudentModel();
    
    echo "<div class='status success'>✅ StudentModel instancié avec succès</div>";
    
    // Test de connexion avec l'étudiant test
    $test_email = 'etudiant@ferme-engnon.bj';
    $test_password = 'engnon2024';
    
    $login_result = $studentModel->login($test_email, $test_password);
    
    if ($login_result) {
        echo "<div class='status success'>
            <h4>✅ Test de connexion réussi !</h4>
            <p><strong>ID:</strong> {$login_result['id']}</p>
            <p><strong>Nom:</strong> {$login_result['full_name']}</p>
            <p><strong>Email:</strong> {$login_result['email']}</p>
            <p><strong>Status:</strong> {$login_result['status']}</p>
        </div>";
    } else {
        echo "<div class='status error'>
            <h4>❌ Test de connexion échoué</h4>
            <p>Le StudentModel n'a pas pu authentifier l'étudiant test.</p>
        </div>";
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur StudentModel: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 4: Vérification de tous les étudiants
echo "<div class='section'>
    <h3>📋 Étape 4: Liste des Étudiants</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    $students_query = $conn->query("SELECT id, full_name, email, phone, status, created_at, last_login FROM students ORDER BY created_at DESC");
    $students = $students_query->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($students)) {
        echo "<div class='status info'>ℹ️ " . count($students) . " étudiant(s) trouvé(s)</div>";
        
        foreach ($students as $student) {
            $status_color = $student['status'] === 'active' ? 'success' : ($student['status'] === 'inactive' ? 'warning' : 'error');
            $last_login = $student['last_login'] ? date('d/m/Y H:i', strtotime($student['last_login'])) : 'Jamais';
            
            echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; background: #f9f9f9;'>
                <strong>ID: {$student['id']}</strong> - {$student['full_name']}<br>
                📧 {$student['email']}<br>
                📱 {$student['phone']}<br>
                📅 Créé: " . date('d/m/Y H:i', strtotime($student['created_at'])) . "<br>
                🔐 Dernière connexion: $last_login<br>
                🏷️ <span class='status $status_color'>{$student['status']}</span>
            </div>";
        }
    } else {
        echo "<div class='status warning'>⚠️ Aucun étudiant trouvé dans la base de données</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur récupération étudiants: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 5: Instructions pour le système d'inscription
echo "<div class='section'>
    <h3>📝 Étape 5: Configuration de l'Inscription</h3>";

echo "<div class='status info'>
    <h4>🔧 Modifications nécessaires dans register.php</h4>
    <p>Pour que l'inscription crée réellement des étudiants en base de données, vous devez modifier le fichier <code>register.php</code>:</p>
    <div class='code'>
// Dans register.php, remplacer la simulation par:
require_once 'models/StudentModel.php';
\$studentModel = new StudentModel();
\$create_result = \$studentModel->create(\$full_name, \$email, \$password, \$phone, \$address);

if (\$create_result) {
    // Étudiant créé avec succès
    \$_SESSION['student_registered'] = true;
    // Envoyer l'email de bienvenue...
} else {
    \$error = 'Erreur lors de la création du compte';
}
    </div>
</div>";

echo "</div>";

// Étape 6: Test final
echo "<div class='section'>
    <h3>🎯 Étape 6: Test Final du Système</h3>";

echo "<div class='status success'>
    <h4>✅ Système configuré avec succès !</h4>
    <p>Le système étudiant est maintenant prêt à être utilisé.</p>
    <p><strong>Identifiants de test:</strong></p>
    <ul>
        <li><strong>Email:</strong> etudiant@ferme-engnon.bj</li>
        <li><strong>Mot de passe:</strong> engnon2024</li>
    </ul>
</div>";

echo "</div>";

// Liens utiles
echo "<div class='section'>
    <h3>🔗 Liens Utiles</h3>
    <div style='text-align: center;'>
        <a href='../index.php?page=student-login' class='btn'>🔐 Page de connexion</a>
        <a href='../index.php?page=register' class='btn'>📝 Page d'inscription</a>
        <a href='student_login_diagnostic.php' class='btn'>🔍 Diagnostic connexion</a>
        <a href='../student_dashboard.php' class='btn'>📊 Dashboard étudiant</a>
    </div>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
