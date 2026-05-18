<?php
// Script pour supprimer tous les étudiants et recréer un système propre
// Ferme Engnon - Reset complet du système étudiant

require_once 'config/config.php';
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Reset Système Étudiant - Ferme Engnon</title>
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
        .btn { background: #84cc16; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn:hover { background: #65a30d; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .code { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; margin: 10px 0; overflow-x: auto; }
        .student-card { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; background: #f9f9f9; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔄 Reset Complet du Système Étudiant</h1>";

// Étape 1: Suppression complète de la table
echo "<div class='section'>
    <h3>🗑️ Étape 1: Suppression Complète</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        // Compter les étudiants avant suppression
        $count_query = $conn->query("SELECT COUNT(*) as count FROM students");
        $count_before = $count_query->fetch(PDO::FETCH_ASSOC)['count'];
        
        echo "<div class='status info'>ℹ️ Étudiants avant suppression: $count_before</div>";
        
        // Supprimer tous les étudiants
        $delete_query = $conn->exec("DELETE FROM students");
        
        // Réinitialiser l'auto-increment
        $conn->exec("ALTER TABLE students AUTO_INCREMENT = 1");
        
        echo "<div class='status success'>✅ Tous les étudiants supprimés avec succès</div>";
        echo "<div class='status success'>✅ Auto-increment réinitialisé</div>";
        
        // Vérifier après suppression
        $count_query = $conn->query("SELECT COUNT(*) as count FROM students");
        $count_after = $count_query->fetch(PDO::FETCH_ASSOC)['count'];
        
        echo "<div class='status info'>ℹ️ Étudiants après suppression: $count_after</div>";
        
    } else {
        echo "<div class='status error'>❌ Impossible de se connecter à la base de données</div>";
    }
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur suppression: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 2: Recréation de la table propre
echo "<div class='section'>
    <h3>🏗️ Étape 2: Recréation de la Table</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Supprimer et recréer la table
    $conn->exec("DROP TABLE IF EXISTS students");
    
    $create_table_query = "
    CREATE TABLE students (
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
    
    echo "<div class='status success'>✅ Table 'students' recréée avec succès</div>";
    echo "<div class='status success'>✅ Structure optimisée appliquée</div>";
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur recréation table: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 3: Création de nouveaux identifiants de test
echo "<div class='section'>
    <h3>👤 Étape 3: Création des Nouveaux Identifiants</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Nouveaux identifiants de test
    $test_students = [
        [
            'full_name' => 'Jean Koffi',
            'email' => 'jean.koffi@ferme-engnon.bj',
            'password' => 'ferme2024',
            'phone' => '+229 01 23 45 67 89',
            'address' => 'Cotonou, Bénin',
            'interests' => json_encode(['élevage', 'cultures'])
        ],
        [
            'full_name' => 'Marie Aho',
            'email' => 'marie.aho@ferme-engnon.bj',
            'password' => 'engnon2024',
            'phone' => '+229 02 34 56 78 90',
            'address' => 'Porto-Novo, Bénin',
            'interests' => json_encode(['permaculture', 'santé-animale'])
        ],
        [
            'full_name' => 'Paul Tchabi',
            'email' => 'paul.tchabi@ferme-engnon.bj',
            'password' => 'agriculture2024',
            'phone' => '+229 03 45 67 89 01',
            'address' => 'Abomey-Calavi, Bénin',
            'interests' => json_encode(['élevage', 'permaculture', 'cultures'])
        ]
    ];
    
    foreach ($test_students as $student) {
        $hashed_password = password_hash($student['password'], PASSWORD_DEFAULT);
        
        $insert_query = $conn->prepare("
            INSERT INTO students (full_name, email, password, phone, address, interests, status) 
            VALUES (:full_name, :email, :password, :phone, :address, :interests, 'active')
        ");
        
        $insert_query->bindParam(':full_name', $student['full_name']);
        $insert_query->bindParam(':email', $student['email']);
        $insert_query->bindParam(':password', $hashed_password);
        $insert_query->bindParam(':phone', $student['phone']);
        $insert_query->bindParam(':address', $student['address']);
        $insert_query->bindParam(':interests', $student['interests']);
        
        if ($insert_query->execute()) {
            echo "<div class='student-card'>
                <h4>✅ Étudiant créé: {$student['full_name']}</h4>
                <p><strong>Email:</strong> {$student['email']}</p>
                <p><strong>Mot de passe:</strong> {$student['password']}</p>
                <p><strong>Téléphone:</strong> {$student['phone']}</p>
                <p><strong>Adresse:</strong> {$student['address']}</p>
            </div>";
        }
    }
    
    echo "<div class='status success'>✅ " . count($test_students) . " nouveaux étudiants créés</div>";
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur création étudiants: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 4: Test du système
echo "<div class='section'>
    <h3>🧪 Étape 4: Test du Système</h3>";

try {
    require_once 'models/StudentModel.php';
    $studentModel = new StudentModel();
    
    echo "<div class='status success'>✅ StudentModel instancié</div>";
    
    // Tester chaque étudiant
    $test_credentials = [
        ['email' => 'jean.koffi@ferme-engnon.bj', 'password' => 'ferme2024'],
        ['email' => 'marie.aho@ferme-engnon.bj', 'password' => 'engnon2024'],
        ['email' => 'paul.tchabi@ferme-engnon.bj', 'password' => 'agriculture2024']
    ];
    
    foreach ($test_credentials as $creds) {
        $login_result = $studentModel->login($creds['email'], $creds['password']);
        
        if ($login_result) {
            echo "<div class='status success'>
                ✅ Connexion réussie pour {$creds['email']}<br>
                Nom: {$login_result['full_name']} | ID: {$login_result['id']}
            </div>";
        } else {
            echo "<div class='status error'>
                ❌ Échec connexion pour {$creds['email']}
            </div>";
        }
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur test système: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 5: Mise à jour du formulaire de connexion
echo "<div class='section'>
    <h3>📝 Étape 5: Identifiants pour le Formulaire</h3>";

echo "<div class='status info'>
    <h4>🔐 Nouveaux Identifiants de Test:</h4>
    <div class='code'>
1. Jean Koffi
   Email: jean.koffi@ferme-engnon.bj
   Mot de passe: ferme2024

2. Marie Aho
   Email: marie.aho@ferme-engnon.bj
   Mot de passe: engnon2024

3. Paul Tchabi
   Email: paul.tchabi@ferme-engnon.bj
   Mot de passe: agriculture2024
    </div>
</div>";

echo "</div>";

// Liens utiles
echo "<div class='section'>
    <h3>🔗 Actions Suivantes</h3>
    <div style='text-align: center;'>
        <a href='../index.php?page=student-login' class='btn'>🔐 Tester la connexion</a>
        <a href='../index.php?page=register' class='btn'>📝 Tester l'inscription</a>
        <a href='student_login_diagnostic.php' class='btn'>🔍 Diagnostic</a>
        <a href='../student_dashboard.php' class='btn'>📊 Dashboard</a>
    </div>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
