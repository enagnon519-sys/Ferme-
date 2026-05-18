<?php
// Script de test et correction de connexion admin
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

echo "=== CORRECTION CONNEXION ADMIN ===\n\n";

// 1. Vérifier l'admin actuel
$query = "SELECT id, nom, email, password, role FROM admins WHERE email = :email";
$stmt = $conn->prepare($query);
$stmt->bindParam(':email', 'admin@enagnon.bj');
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin) {
    echo "Admin trouvé dans la base:\n";
    echo "- ID: " . $admin['id'] . "\n";
    echo "- Nom: " . $admin['nom'] . "\n";
    echo "- Email: " . $admin['email'] . "\n";
    echo "- Hash actuel: " . $admin['password'] . "\n";
    echo "- Longueur hash: " . strlen($admin['password']) . "\n\n";
    
    // 2. Tester avec le mot de passe "admin123"
    $test_password = 'admin123';
    echo "Test avec mot de passe: '$test_password'\n";
    
    if (password_verify($test_password, $admin['password'])) {
        echo "✅ SUCCESS: password_verify fonctionne avec '$test_password'\n\n";
    } else {
        echo "❌ FAILED: password_verify ne fonctionne pas avec '$test_password'\n";
        echo "Le hash dans la base ne correspond pas au mot de passe attendu\n\n";
        
        // 3. Créer le bon hash et mettre à jour
        echo "Création du bon hash pour '$test_password'...\n";
        $correct_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "Nouveau hash: $correct_hash\n";
        echo "Longueur nouveau hash: " . strlen($correct_hash) . "\n\n";
        
        // 4. Mettre à jour dans la base
        echo "Mise à jour du hash dans la base...\n";
        $update = "UPDATE admins SET password = :password WHERE email = :email";
        $stmt2 = $conn->prepare($update);
        $stmt2->bindParam(':password', $correct_hash);
        $stmt2->bindParam(':email', 'admin@enagnon.bj');
        
        if ($stmt2->execute()) {
            echo "✅ SUCCESS: Hash mis à jour dans la base\n\n";
            
            // 5. Vérifier après mise à jour
            echo "Vérification après mise à jour...\n";
            $stmt3 = $conn->prepare($query);
            $stmt3->bindParam(':email', 'admin@enagnon.bj');
            $stmt3->execute();
            $admin_updated = $stmt3->fetch(PDO::FETCH_ASSOC);
            
            if ($admin_updated) {
                echo "Hash après mise à jour: " . $admin_updated['password'] . "\n";
                
                if (password_verify($test_password, $admin_updated['password'])) {
                    echo "✅ CONFIRMÉ: password_verify fonctionne maintenant avec '$test_password'\n\n";
                    echo "🎉 CONNEXION ADMIN CORRIGÉE AVEC SUCCÈS!\n\n";
                    echo "Vous pouvez maintenant vous connecter avec:\n";
                    echo "Email: admin@enagnon.bj\n";
                    echo "Mot de passe: admin123\n";
                    echo "URL: http://localhost/enagnon/admin/\n";
                } else {
                    echo "❌ ERREUR: Le problème persiste après mise à jour\n";
                }
            } else {
                echo "❌ ERREUR: Impossible de vérifier après mise à jour\n";
            }
        } else {
            echo "❌ ERREUR: Échec de mise à jour du hash\n";
        }
    }
} else {
    echo "❌ ERREUR: Admin non trouvé dans la base\n";
}
?>
