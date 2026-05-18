<?php
// Script de correction du mot de passe admin
require_once 'config/database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    echo "=== CORRECTION DU MOT DE PASSE ADMIN ===\n";
    
    // Supprimer l'ancien admin s'il existe
    $delete = "DELETE FROM admins WHERE email = 'admin@enagnon.bj'";
    $conn->exec($delete);
    echo "Ancien admin supprimé\n";
    
    // Insérer le nouvel admin avec le bon hash
    $correct_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $insert = "INSERT INTO admins (nom, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert);
    
    $result = $stmt->execute([
        'Administrateur ENAGNON',
        'admin@enagnon.bj', 
        $correct_hash,
        'super_admin'
    ]);
    
    if ($result) {
        echo "✅ NOUVEL ADMIN CRÉÉ AVEC SUCCÈS\n";
        echo "Email: admin@enagnon.bj\n";
        echo "Mot de passe: admin123\n";
        echo "Hash: $correct_hash\n";
        
        // Test de connexion
        $test_query = "SELECT id, nom, email, password, role FROM admins WHERE email = ?";
        $test_stmt = $conn->prepare($test_query);
        $test_stmt->execute(['admin@enagnon.bj']);
        $admin_data = $test_stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin_data && password_verify('admin123', $admin_data['password'])) {
            echo "✅ TEST DE CONNEXION RÉUSSI\n";
            echo "✅ LA CONNEXION ADMIN EST MAINTENANT FONCTIONNELLE\n";
        } else {
            echo "❌ TEST DE CONNEXION ÉCHOUÉ\n";
        }
    } else {
        echo "❌ ERREUR LORS DE LA CRÉATION DE L'ADMIN\n";
        print_r($stmt->errorInfo());
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}
?>
