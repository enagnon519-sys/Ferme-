<?php
// Correction rapide de l'admin
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

// Supprimer et recréer l'admin correctement
$conn->exec("DELETE FROM admins WHERE email = 'admin@enagnon.bj'");

$correct_password = 'admin123';
$hashed_password = password_hash($correct_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO admins (nom, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->execute([
    'Administrateur ENAGNON',
    'admin@enagnon.bj',
    $hashed_password,
    'super_admin'
]);

echo "Admin recréé avec succès!\n";
echo "Email: admin@enagnon.bj\n";
echo "Mot de passe: admin123\n";
echo "Hash: $hashed_password\n";
echo "Test de connexion:\n";

$test_query = "SELECT * FROM admins WHERE email = ?";
$test_stmt = $conn->prepare($test_query);
$test_stmt->execute(['admin@enagnon.bj']);
$result = $test_stmt->fetch(PDO::FETCH_ASSOC);

if ($result && password_verify('admin123', $result['password'])) {
    echo "✅ CONNEXION ADMIN FONCTIONNELLE!\n";
    echo "Vous pouvez maintenant vous connecter avec admin@enagnon.bj / admin123\n";
} else {
    echo "❌ Problème persiste\n";
}
?>
