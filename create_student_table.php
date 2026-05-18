<?php
// Créer la table étudiants et insérer l'étudiant de test
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

try {
    // Créer la table étudiants
    $sql_students = "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        bio TEXT,
        status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $conn->exec($sql_students);
    echo "✅ Table 'students' créée avec succès<br>";
    
    // Vérifier si l'étudiant de test existe déjà
    $check_query = "SELECT id FROM students WHERE email = 'etudiant@ferme-engnon.bj'";
    $stmt = $conn->prepare($check_query);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        // Insérer l'étudiant de test avec mot de passe hashé
        $password = 'engnon2024';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $insert_query = "INSERT INTO students (full_name, email, password, status) 
                        VALUES ('Étudiant Test', 'etudiant@ferme-engnon.bj', :password, 'active')";
        
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bindParam(':password', $hashed_password);
        $insert_stmt->execute();
        
        echo "✅ Étudiant de test créé avec succès<br>";
        echo "📧 Email: etudiant@ferme-engnon.bj<br>";
        echo "🔑 Mot de passe: engnon2024<br>";
        echo "🔐 Hash: " . $hashed_password . "<br>";
    } else {
        echo "ℹ️ L'étudiant de test existe déjà<br>";
    }
    
    // Vérifier que l'étudiant peut se connecter
    $test_query = "SELECT * FROM students WHERE email = 'etudiant@ferme-engnon.bj'";
    $test_stmt = $conn->prepare($test_query);
    $test_stmt->execute();
    $student = $test_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($student && password_verify('engnon2024', $student['password'])) {
        echo "✅ Vérification de connexion réussie!<br>";
        echo "👤 Nom: " . htmlspecialchars($student['full_name']) . "<br>";
        echo "📧 Email: " . htmlspecialchars($student['email']) . "<br>";
        echo "📅 Créé le: " . $student['created_at'] . "<br>";
    } else {
        echo "❌ Problème de vérification de connexion<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Erreur: " . $e->getMessage() . "<br>";
}
?>

<p><a href="index.php?page=student-login">🔐 Tester la connexion</a></p>
<p><a href="index.php?page=accueil">🏠 Retour à l'accueil</a></p>
