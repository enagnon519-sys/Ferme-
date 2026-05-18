<?php
// Script pour nettoyer complètement le système étudiant
// Supprimer tous les identifiants par défaut et préparer pour logique normale
// Ferme Engnon - Nettoyage complet

require_once 'config/config.php';
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Nettoyage Système Étudiant - Ferme Engnon</title>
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
    </style>
</head>
<body>
    <div class='container'>
        <h1>🧹 Nettoyage Complet du Système Étudiant</h1>";

// Étape 1: Suppression complète de tous les étudiants
echo "<div class='section'>
    <h3>🗑️ Étape 1: Suppression de Tous les Étudiants</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        // Compter avant suppression
        $count_query = $conn->query("SELECT COUNT(*) as count FROM students");
        $count_before = $count_query->fetch(PDO::FETCH_ASSOC)['count'];
        
        echo "<div class='status info'>ℹ️ Étudiants avant suppression: $count_before</div>";
        
        // Supprimer tous les étudiants
        $delete_query = $conn->exec("DELETE FROM students");
        
        // Réinitialiser l'auto-increment
        $conn->exec("ALTER TABLE students AUTO_INCREMENT = 1");
        
        echo "<div class='status success'>✅ Tous les étudiants supprimés</div>";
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
    <h3>🏗️ Étape 2: Recréation de la Table Propre</h3>";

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
    echo "<div class='status success'>✅ Structure optimisée pour la logique normale</div>";
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur recréation table: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 3: Vérification de la logique d'inscription
echo "<div class='section'>
    <h3>📝 Étape 3: Vérification de la Logique d'Inscription</h3>";

echo "<div class='status info'>
    <h4>🔍 Analyse du système d'inscription actuel:</h4>
    <p>Le système doit maintenant fonctionner comme suit:</p>
    <ol>
        <li><strong>Inscription:</strong> L'utilisateur remplit le formulaire d'inscription</li>
        <li><strong>Création:</strong> Un compte est créé en base de données avec les identifiants fournis</li>
        <li><strong>Connexion:</strong> L'utilisateur se connecte avec ses propres identifiants d'inscription</li>
        <li><strong>Accès:</strong> Accès à son espace personnel avec ses informations</li>
    </ol>
</div>";

// Vérifier le fichier register.php
$register_file = __DIR__ . '/register.php';
if (file_exists($register_file)) {
    echo "<div class='status success'>✅ Fichier register.php existe</div>";
    
    $register_content = file_get_contents($register_file);
    if (strpos($register_content, 'StudentModel') !== false) {
        echo "<div class='status success'>✅ StudentModel est utilisé dans register.php</div>";
    } else {
        echo "<div class='status warning'>⚠️ StudentModel non trouvé dans register.php</div>";
    }
    
    if (strpos($register_content, 'studentModel->create') !== false) {
        echo "<div class='status success'>✅ Création d'étudiant en base implémentée</div>";
    } else {
        echo "<div class='status error'>❌ Création d'étudiant en base non trouvée</div>";
    }
} else {
    echo "<div class='status error'>❌ Fichier register.php non trouvé</div>";
}

echo "</div>";

// Étape 4: Nettoyage du formulaire de connexion
echo "<div class='section'>
    <h3>🔐 Étape 4: Nettoyage du Formulaire de Connexion</h3>";

$login_file = __DIR__ . '/login.php';
if (file_exists($login_file)) {
    echo "<div class='status success'>✅ Fichier login.php existe</div>";
    
    // Lire le contenu actuel
    $login_content = file_get_contents($login_file);
    
    // Vérifier s'il y a des identifiants par défaut
    if (strpos($login_content, 'value="etudiant@ferme-engnon.bj"') !== false) {
        echo "<div class='status warning'>⚠️ Identifiants par défaut trouvés - Suppression nécessaire</div>";
        
        // Supprimer les identifiants par défaut
        $new_login_content = str_replace('value="etudiant@ferme-engnon.bj"', '', $login_content);
        $new_login_content = str_replace('value="engnon2024"', '', $new_login_content);
        $new_login_content = str_replace('value="jean.koffi@ferme-engnon.bj"', '', $new_login_content);
        $new_login_content = str_replace('value="ferme2024"', '', $new_login_content);
        $new_login_content = str_replace('value="marie.aho@ferme-engnon.bj"', '', $new_login_content);
        $new_login_content = str_replace('value="engnon2024"', '', $new_login_content);
        $new_login_content = str_replace('value="paul.tchabi@ferme-engnon.bj"', '', $new_login_content);
        $new_login_content = str_replace('value="agriculture2024"', '', $new_login_content);
        
        // Supprimer la section d'identifiants par défaut
        $new_login_content = preg_replace('/<div class="info-identifiants">.*?<\/div>/s', '', $new_login_content);
        
        if (file_put_contents($login_file, $new_login_content)) {
            echo "<div class='status success'>✅ Identifiants par défaut supprimés de login.php</div>";
        } else {
            echo "<div class='status error'>❌ Erreur lors de la modification de login.php</div>";
        }
    } else {
        echo "<div class='status success'>✅ Aucun identifiant par défaut trouvé</div>";
    }
} else {
    echo "<div class='status error'>❌ Fichier login.php non trouvé</div>";
}

echo "</div>";

// Étape 5: Instructions pour le flux normal
echo "<div class='section'>
    <h3>📋 Étape 5: Instructions pour le Flux Normal</h3>";

echo "<div class='status info'>
    <h4>🔄 Flux Normal d'Utilisation:</h4>
    <div class='code'>
1. INSCRIPTION
   - Aller sur: index.php?page=register
   - Remplir le formulaire avec:
     * Nom complet
     * Email (sera l'identifiant de connexion)
     * Mot de passe (sera utilisé pour la connexion)
     * Téléphone, adresse, centres d'intérêt
   - Cliquer sur "Créer mon compte"

2. CRÉATION DU COMPTE
   - Le système crée un enregistrement dans la table students
   - Le mot de passe est hashé avec password_hash()
   - Un email de bienvenue est envoyé
   - Redirection vers la page de connexion

3. CONNEXION
   - Aller sur: index.php?page=student-login
   - Utiliser l'email et le mot de passe de l'inscription
   - Le système vérifie avec password_verify()
   - Si valide: création de session et redirection vers dashboard

4. ACCÈS AU DASHBOARD
   - L'utilisateur accède à son espace personnel
   - Affichage de ses informations
   - Possibilité de modifier son profil
    </div>
</div>";

echo "</div>";

// Étape 6: Test de création d'un compte
echo "<div class='section'>
    <h3>🧪 Étape 6: Test de Création d'un Compte</h3>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_test_account'])) {
    try {
        require_once 'models/StudentModel.php';
        $studentModel = new StudentModel();
        
        $test_data = [
            'full_name' => 'Utilisateur Test',
            'email' => 'test.user@ferme-engnon.bj',
            'password' => 'testpass123',
            'phone' => '+229 01 23 45 67 89',
            'address' => 'Cotonou, Bénin'
        ];
        
        $create_result = $studentModel->create(
            $test_data['full_name'],
            $test_data['email'],
            $test_data['password'],
            $test_data['phone'],
            $test_data['address']
        );
        
        if ($create_result) {
            echo "<div class='status success'>
                <h4>✅ Compte test créé avec succès!</h4>
                <p><strong>Email:</strong> {$test_data['email']}</p>
                <p><strong>Mot de passe:</strong> {$test_data['password']}</p>
                <p>Vous pouvez maintenant tester la connexion avec ces identifiants.</p>
            </div>";
            
            // Test de connexion immédiat
            $login_result = $studentModel->login($test_data['email'], $test_data['password']);
            
            if ($login_result) {
                echo "<div class='status success'>
                    ✅ Test de connexion réussi!<br>
                    ID: {$login_result['id']} | Nom: {$login_result['full_name']}
                </div>";
            } else {
                echo "<div class='status error'>
                    ❌ Test de connexion échoué malgré la création
                </div>";
            }
        } else {
            echo "<div class='status error'>
                ❌ Erreur lors de la création du compte test
            </div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='status error'>
            ❌ Exception: " . htmlspecialchars($e->getMessage()) . "
        </div>";
    }
} else {
    echo "<form method='POST'>
        <p>Créer un compte test pour vérifier que le système fonctionne:</p>
        <button type='submit' name='create_test_account' class='btn'>🧪 Créer un compte test</button>
    </form>";
}

echo "</div>";

// Liens utiles
echo "<div class='section'>
    <h3>🔗 Actions Suivantes</h3>
    <div style='text-align: center;'>
        <a href='../index.php?page=register' class='btn'>📝 S'inscrire</a>
        <a href='../index.php?page=student-login' class='btn'>🔐 Se connecter</a>
        <a href='../student_dashboard.php' class='btn'>📊 Dashboard</a>
        <a href='debug_login_system.php' class='btn'>🔍 Debug</a>
    </div>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
