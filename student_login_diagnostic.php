<?php
// Script de diagnostic complet pour la connexion étudiant
// Ferme Engnon - Dépannage des problèmes de connexion

require_once 'config/config.php';
require_once 'config/database.php';
require_once 'models/StudentModel.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Diagnostic Connexion Étudiant - Ferme Engnon</title>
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
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .student-list { max-height: 300px; overflow-y: auto; }
        .student-item { padding: 10px; border: 1px solid #ddd; margin-bottom: 5px; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Diagnostic Connexion Étudiant</h1>";

// Section 1: Vérification de la base de données
echo "<div class='section'>
    <h3>🗄️ 1. Vérification de la Base de Données</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<div class='status success'>✅ Connexion à la base de données réussie</div>";
        
        // Vérifier si la table students existe
        $table_check = $conn->query("SHOW TABLES LIKE 'students'");
        if ($table_check->rowCount() > 0) {
            echo "<div class='status success'>✅ Table 'students' existe</div>";
            
            // Compter les étudiants
            $count_query = $conn->query("SELECT COUNT(*) as count FROM students");
            $count = $count_query->fetch(PDO::FETCH_ASSOC)['count'];
            echo "<div class='status info'>ℹ️ Nombre d'étudiants dans la base: $count</div>";
            
            // Lister les étudiants
            $students_query = $conn->query("SELECT id, full_name, email, status, created_at FROM students ORDER BY created_at DESC");
            $students = $students_query->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($students)) {
                echo "<h4>👥 Liste des étudiants:</h4>";
                echo "<div class='student-list'>";
                foreach ($students as $student) {
                    $status_color = $student['status'] === 'active' ? 'success' : 'warning';
                    echo "<div class='student-item'>
                        <strong>ID: {$student['id']}</strong> - {$student['full_name']}<br>
                        📧 {$student['email']}<br>
                        📅 Créé: " . date('d/m/Y H:i', strtotime($student['created_at'])) . "<br>
                        🏷️ <span class='status $status_color'>{$student['status']}</span>
                    </div>";
                }
                echo "</div>";
            } else {
                echo "<div class='status warning'>⚠️ Aucun étudiant trouvé dans la base de données</div>";
            }
        } else {
            echo "<div class='status error'>❌ Table 'students' n'existe pas</div>";
        }
    }
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur base de données: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Section 2: Test du StudentModel
echo "<div class='section'>
    <h3>🔧 2. Test du StudentModel</h3>";

try {
    $studentModel = new StudentModel();
    echo "<div class='status success'>✅ StudentModel instancié avec succès</div>";
    
    // Test avec les identifiants par défaut
    $test_email = 'etudiant@ferme-engnon.bj';
    $test_password = 'engnon2024';
    
    echo "<div class='info'>
        <h4>🧪 Test de connexion avec identifiants par défaut:</h4>
        <p><strong>Email:</strong> $test_email</p>
        <p><strong>Mot de passe:</strong> $test_password</p>
    </div>";
    
    $login_result = $studentModel->login($test_email, $test_password);
    
    if ($login_result) {
        echo "<div class='status success'>
            <h4>✅ Connexion réussie !</h4>
            <p><strong>Nom:</strong> {$login_result['full_name']}</p>
            <p><strong>Email:</strong> {$login_result['email']}</p>
            <p><strong>ID:</strong> {$login_result['id']}</p>
            <p><strong>Status:</strong> {$login_result['status']}</p>
        </div>";
    } else {
        echo "<div class='status error'>
            <h4>❌ Connexion échouée</h4>
            <p>Possibles causes:</p>
            <ul>
                <li>L'étudiant n'existe pas dans la base de données</li>
                <li>Le mot de passe ne correspond pas</li>
                <li>Le compte n'est pas actif</li>
            </ul>
        </div>";
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur StudentModel: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Section 3: Création automatique de l'étudiant test
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_student'])) {
    echo "<div class='section'>
        <h3>👤 3. Création de l'Étudiant Test</h3>";
    
    try {
        $studentModel = new StudentModel();
        
        // Vérifier si l'étudiant existe déjà
        $check_query = $conn->query("SELECT id FROM students WHERE email = 'etudiant@ferme-engnon.bj'");
        
        if ($check_query->rowCount() === 0) {
            // Créer l'étudiant test
            $full_name = 'Étudiant Test';
            $email = 'etudiant@ferme-engnon.bj';
            $password = 'engnon2024';
            $phone = '+229 XX XX XX XX';
            
            $create_result = $studentModel->create($full_name, $email, $password, $phone);
            
            if ($create_result) {
                echo "<div class='status success'>
                    <h4>✅ Étudiant test créé avec succès !</h4>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Mot de passe:</strong> $password</p>
                    <p>Vous pouvez maintenant vous connecter avec ces identifiants.</p>
                </div>";
                
                // Tester la connexion immédiatement
                $login_result = $studentModel->login($email, $password);
                if ($login_result) {
                    echo "<div class='status success'>✅ Test de connexion réussi après création !</div>";
                }
            } else {
                echo "<div class='status error'>❌ Erreur lors de la création de l'étudiant test</div>";
            }
        } else {
            echo "<div class='status warning'>⚠️ L'étudiant test existe déjà</div>";
            
            // Mettre à jour le mot de passe si nécessaire
            $update_password = $conn->prepare("UPDATE students SET password = :password WHERE email = :email");
            $hashed_password = password_hash('engnon2024', PASSWORD_DEFAULT);
            $update_password->bindParam(':password', $hashed_password);
            $update_password->bindParam(':email', $email);
            
            if ($update_password->execute()) {
                echo "<div class='status success'>✅ Mot de passe de l'étudiant test mis à jour</div>";
            }
        }
        
    } catch (Exception $e) {
        echo "<div class='status error'>❌ Erreur: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    echo "</div>";
}

// Section 4: Test de connexion personnalisé
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_login'])) {
    $test_email = $_POST['test_email'];
    $test_password = $_POST['test_password'];
    
    echo "<div class='section'>
        <h3>🧪 4. Test de Connexion Personnalisé</h3>";
    
    try {
        $studentModel = new StudentModel();
        $login_result = $studentModel->login($test_email, $test_password);
        
        if ($login_result) {
            echo "<div class='status success'>
                <h4>✅ Connexion réussie !</h4>
                <p><strong>Nom:</strong> {$login_result['full_name']}</p>
                <p><strong>Email:</strong> {$login_result['email']}</p>
                <p><strong>ID:</strong> {$login_result['id']}</p>
                <p><strong>Status:</strong> {$login_result['status']}</p>
            </div>";
        } else {
            echo "<div class='status error'>
                <h4>❌ Connexion échouée</h4>
                <p>Vérifiez que l'email et le mot de passe sont corrects.</p>
            </div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='status error'>❌ Erreur: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    echo "</div>";
}

// Section 5: Solutions recommandées
echo "<div class='section'>
    <h3>🛠️ 5. Solutions et Actions</h3>";

// Vérifier si l'étudiant test existe
$student_exists = false;
try {
    $check_query = $conn->query("SELECT id FROM students WHERE email = 'etudiant@ferme-engnon.bj'");
    $student_exists = $check_query->rowCount() > 0;
} catch (Exception $e) {
    // Ignorer les erreurs
}

if (!$student_exists) {
    echo "<div class='status warning'>
        <h4>⚠️ Action Requise : Créer l'étudiant test</h4>
        <p>L'étudiant de test n'existe pas dans la base de données.</p>
        <p>Utilisez le formulaire ci-dessous pour le créer.</p>
    </div>";
}

echo "<div class='status info'>
    <h4>📋 Étapes pour résoudre les problèmes de connexion:</h4>
    <ol>
        <li><strong>Créer l'étudiant test</strong> si nécessaire</li>
        <li><strong>Vérifier les identifiants</strong> (email et mot de passe)</li>
        <li><strong>Tester la connexion</strong> avec le formulaire de test</li>
        <li><strong>Vérifier les logs</strong> pour les erreurs détaillées</li>
    </ol>
</div>";

echo "</div>";

// Formulaires d'action
echo "<div class='section'>
    <h3>⚡ 6. Actions Rapides</h3>
    
    <form method='POST' style='margin-bottom: 20px;'>
        <h4>Créer l'étudiant test par défaut:</h4>
        <p>Email: etudiant@ferme-engnon.bj | Mot de passe: engnon2024</p>
        <button type='submit' name='create_student' class='btn'>👤 Créer l'étudiant test</button>
    </form>
    
    <form method='POST'>
        <h4>Tester une connexion personnalisée:</h4>
        <div class='form-group'>
            <label for='test_email'>Email:</label>
            <input type='email' id='test_email' name='test_email' required 
                   placeholder='etudiant@ferme-engnon.bj' value='etudiant@ferme-engnon.bj'>
        </div>
        <div class='form-group'>
            <label for='test_password'>Mot de passe:</label>
            <input type='password' id='test_password' name='test_password' required 
                   placeholder='engnon2024' value='engnon2024'>
        </div>
        <button type='submit' name='test_login' class='btn'>🧪 Tester la connexion</button>
    </form>
</div>";

// Liens utiles
echo "<div class='section'>
    <h3>🔗 Liens Utiles</h3>
    <div style='text-align: center;'>
        <a href='../index.php?page=student-login' class='btn'>🔐 Page de connexion</a>
        <a href='../index.php?page=register' class='btn'>📝 Page d'inscription</a>
        <a href='../student_dashboard.php' class='btn'>📊 Dashboard étudiant</a>
    </div>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
