<?php
// Script pour diagnostiquer les erreurs d'inscription
// Ferme Engnon - Débogage complet du processus d'inscription

require_once 'config/config.php';
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Debug Erreur Inscription - Ferme Engnon</title>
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
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Debug Erreur d'Inscription</h1>";

// Étape 1: Vérification de la base de données
echo "<div class='section'>
    <h3>🗄️ Étape 1: Vérification Base de Données</h3>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<div class='status success'>✅ Connexion DB réussie</div>";
        
        // Vérifier si la table students existe
        $table_check = $conn->query("SHOW TABLES LIKE 'students'");
        if ($table_check->rowCount() > 0) {
            echo "<div class='status success'>✅ Table students existe</div>";
            
            // Vérifier la structure de la table
            $structure_query = $conn->query("DESCRIBE students");
            $columns = $structure_query->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<h4>📋 Structure de la table students:</h4>";
            foreach ($columns as $column) {
                echo "<div style='padding: 5px; border-bottom: 1px solid #eee;'>
                    <strong>{$column['Field']}</strong>: {$column['Type']} ({$column['Null']}, {$column['Key']})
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

// Étape 2: Test du StudentModel
echo "<div class='section'>
    <h3>🔧 Étape 2: Test StudentModel</h3>";

try {
    require_once 'models/StudentModel.php';
    $studentModel = new StudentModel();
    
    echo "<div class='status success'>✅ StudentModel instancié</div>";
    
    // Test de création d'un étudiant
    $test_data = [
        'full_name' => 'Test Debug',
        'email' => 'debug.test@ferme-engnon.bj',
        'password' => 'debugpass123',
        'phone' => '+229 01 23 45 67 89',
        'address' => 'Cotonou, Bénin'
    ];
    
    echo "<h4>🧪 Test de création d'étudiant:</h4>";
    echo "<div class='code'>
        Nom: {$test_data['full_name']}<br>
        Email: {$test_data['email']}<br>
        Mot de passe: {$test_data['password']}<br>
        Téléphone: {$test_data['phone']}<br>
        Adresse: {$test_data['address']}
    </div>";
    
    $create_result = $studentModel->create(
        $test_data['full_name'],
        $test_data['email'],
        $test_data['password'],
        $test_data['phone'],
        $test_data['address']
    );
    
    if ($create_result) {
        echo "<div class='status success'>✅ Création réussie</div>";
        
        // Test de connexion immédiat
        $login_result = $studentModel->login($test_data['email'], $test_data['password']);
        
        if ($login_result) {
            echo "<div class='status success'>✅ Connexion test réussie</div>";
            echo "<div class='code'>
                ID: {$login_result['id']}<br>
                Nom: {$login_result['full_name']}<br>
                Email: {$login_result['email']}
            </div>";
        } else {
            echo "<div class='status error'>❌ Connexion test échouée</div>";
        }
        
        // Supprimer le test
        $database = new Database();
        $conn = $database->getConnection();
        $delete_query = $conn->prepare("DELETE FROM students WHERE email = :email");
        $delete_query->bindParam(':email', $test_data['email']);
        $delete_query->execute();
        
        echo "<div class='status info'>ℹ️ Test supprimé</div>";
        
    } else {
        echo "<div class='status error'>❌ Création échouée</div>";
        
        // Analyser les raisons possibles
        echo "<h4>🔍 Analyse des erreurs possibles:</h4>";
        
        // Vérifier si l'email existe déjà
        $database = new Database();
        $conn = $database->getConnection();
        $check_query = $conn->prepare("SELECT id FROM students WHERE email = :email");
        $check_query->bindParam(':email', $test_data['email']);
        $check_query->execute();
        
        if ($check_query->rowCount() > 0) {
            echo "<div class='status warning'>⚠️ Email déjà existant (problème de nettoyage)</div>";
        } else {
            echo "<div class='status error'>❌ Erreur inconnue dans la création</div>";
        }
    }
    
} catch (Exception $e) {
    echo "<div class='status error'>❌ Exception StudentModel: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div>";

// Étape 3: Analyse du fichier register.php
echo "<div class='section'>
    <h3>📝 Étape 3: Analyse de register.php</h3>";

$register_file = __DIR__ . '/register.php';
if (file_exists($register_file)) {
    echo "<div class='status success'>✅ Fichier register.php existe</div>";
    
    $register_content = file_get_contents($register_file);
    
    // Vérifier les éléments importants
    $checks = [
        'StudentModel' => strpos($register_content, 'StudentModel'),
        'studentModel->create' => strpos($register_content, 'studentModel->create'),
        '$_SESSION[\'error\']' => strpos($register_content, '$_SESSION[\'error\']'),
        'display_message()' => strpos($register_content, 'display_message()'),
        'Erreur lors de la création' => strpos($register_content, 'Erreur lors de la création')
    ];
    
    echo "<h4>🔍 Vérification des éléments:</h4>";
    foreach ($checks as $element => $position) {
        $status = $position !== false ? 'success' : 'error';
        $text = $position !== false ? '✅ Trouvé' : '❌ Non trouvé';
        echo "<div class='status $status'>$element: $text</div>";
    }
    
    // Compter les occurrences du message d'erreur
    $error_count = substr_count($register_content, 'Erreur lors de la création de votre compte');
    echo "<div class='status info'>ℹ️ Nombre d'occurrences du message d'erreur: $error_count</div>";
    
    if ($error_count > 1) {
        echo "<div class='status warning'>⚠️ Le message d'erreur apparaît plusieurs fois - Possible duplication</div>";
    }
    
} else {
    echo "<div class='status error'>❌ Fichier register.php non trouvé</div>";
}

echo "</div>";

// Étape 4: Test du formulaire d'inscription
echo "<div class='section'>
    <h3>📋 Étape 4: Test Formulaire d'Inscription</h3>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_registration'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    
    echo "<h4>🧪 Test d'inscription avec:</h4>";
    echo "<div class='code'>
        Nom: $full_name<br>
        Email: $email<br>
        Mot de passe: $password<br>
        Confirmation: $confirm_password<br>
        Téléphone: $phone<br>
        Adresse: $address
    </div>";
    
    // Validation
    $errors = [];
    
    if (empty($full_name) || empty($email) || empty($password)) {
        $errors[] = "Veuillez remplir tous les champs obligatoires.";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
    
    if (strlen($password) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }
    
    if (!empty($errors)) {
        echo "<div class='status error'>
            <h4>❌ Erreurs de validation:</h4>
            <ul>";
        foreach ($errors as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul></div>";
    } else {
        // Test de création
        try {
            require_once 'models/StudentModel.php';
            $studentModel = new StudentModel();
            
            $create_result = $studentModel->create($full_name, $email, $password, $phone, $address);
            
            if ($create_result) {
                echo "<div class='status success'>
                    <h4>✅ Inscription test réussie!</h4>
                    <p>Le compte a été créé avec succès.</p>
                </div>";
                
                // Supprimer le test
                $database = new Database();
                $conn = $database->getConnection();
                $delete_query = $conn->prepare("DELETE FROM students WHERE email = :email");
                $delete_query->bindParam(':email', $email);
                $delete_query->execute();
                
            } else {
                echo "<div class='status error'>
                    <h4>❌ Échec de la création</h4>
                    <p>Le StudentModel->create() a retourné false.</p>
                </div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='status error'>
                <h4>❌ Exception:</h4>
                <p>" . htmlspecialchars($e->getMessage()) . "</p>
            </div>";
        }
    }
} else {
    echo "<form method='POST'>
        <div class='form-group'>
            <label>Nom complet:</label>
            <input type='text' name='full_name' value='Test Utilisateur' required>
        </div>
        <div class='form-group'>
            <label>Email:</label>
            <input type='email' name='email' value='test.user@ferme-engnon.bj' required>
        </div>
        <div class='form-group'>
            <label>Mot de passe:</label>
            <input type='password' name='password' value='testpass123' required>
        </div>
        <div class='form-group'>
            <label>Confirmer mot de passe:</label>
            <input type='password' name='confirm_password' value='testpass123' required>
        </div>
        <div class='form-group'>
            <label>Téléphone:</label>
            <input type='text' name='phone' value='+229 01 23 45 67 89'>
        </div>
        <div class='form-group'>
            <label>Adresse:</label>
            <input type='text' name='address' value='Cotonou, Bénin'>
        </div>
        <button type='submit' name='test_registration' class='btn'>🧪 Tester l'inscription</button>
    </form>";
}

echo "</div>";

// Étape 5: Solutions recommandées
echo "<div class='section'>
    <h3>🛠️ Étape 5: Solutions Recommandées</h3>";

echo "<div class='status info'>
    <h4>🔍 Causes possibles de l'erreur double:</h4>
    <ol>
        <li><strong>StudentModel->create() retourne false</strong> - Problème de base de données</li>
        <li><strong>Email déjà existant</strong> - Conflit d'unicité</li>
        <li><strong>Message d'erreur dupliqué</strong> - Affichage multiple</li>
        <li><strong>Exception non capturée</strong> - Erreur silencieuse</li>
    </ol>
</div>";

echo "<div class='status warning'>
    <h4>⚡ Actions correctives:</h4>
    <ul>
        <li>Vérifier que la table students est correctement créée</li>
        <li>S'assurer que StudentModel->create() fonctionne</li>
        <li>Nettoyer les étudiants existants pour éviter les conflits</li>
        <li>Ajouter plus de logs pour identifier l'erreur exacte</li>
    </ul>
</div>";

echo "</div>";

// Liens utiles
echo "<div class='section'>
    <h3>🔗 Actions</h3>
    <div style='text-align: center;'>
        <a href='../index.php?page=register' class='btn'>📝 Page d'inscription</a>
        <a href='clean_student_system.php' class='btn'>🧹 Nettoyer le système</a>
        <a href='debug_login_system.php' class='btn'>🔍 Debug connexion</a>
    </div>
</div>";

echo "</div>
    </div>
</body>
</html>";
?>
