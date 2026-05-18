<?php
// Page de connexion simple et directe - sans passer par le router
session_start();
require_once 'config/config.php';

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Validation
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Veuillez remplir tous les champs.";
    } else {
        // Compte de test unique et fiable
        $test_accounts = [
            'etudiant@ferme-engnon.bj' => [
                'password' => 'engnon2024',
                'full_name' => 'Étudiant Test',
                'id' => 1
            ]
        ];
        
        // Vérifier les identifiants
        if (isset($test_accounts[$email]) && $test_accounts[$email]['password'] === $password) {
            $account = $test_accounts[$email];
            
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_data'] = [
                'id' => $account['id'],
                'full_name' => $account['full_name'],
                'email' => $email,
                'login_time' => date('Y-m-d H:i:s')
            ];
            
            $_SESSION['success'] = "Connexion réussie ! Bienvenue " . $account['full_name'];
            
            // Redirection directe vers le dashboard
            header('Location: student_dashboard.php');
            exit;
        } else {
            $_SESSION['error'] = "Email ou mot de passe incorrect.";
        }
    }
    
    // Redirection pour afficher les erreurs
    header('Location: login_simple.php');
    exit;
}

// Afficher le formulaire de connexion
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Ferme Engnon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #84cc16, #65a30d);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            max-width: 400px;
            margin: 0 auto;
        }
        .brand {
            text-align: center;
            margin-bottom: 2rem;
        }
        .brand i {
            color: #84cc16;
            font-size: 3rem;
        }
        .brand h2 {
            color: #000;
            font-weight: 800;
            margin-top: 0.5rem;
        }
        .btn-primary {
            background: #84cc16;
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-primary:hover {
            background: #65a30d;
        }
        .demo-info {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="brand">
                <i class="fas fa-seedling"></i>
                <h2>Ferme Engnon</h2>
                <p class="text-muted">Espace étudiant</p>
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo htmlspecialchars($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo htmlspecialchars($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <div class="demo-info">
                <strong><i class="fas fa-info-circle"></i> Identifiant de connexion:</strong><br>
                <strong>Email:</strong> etudiant@ferme-engnon.bj<br>
                <strong>Mot de passe:</strong> engnon2024
            </div>
            
            <form method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="etudiant@ferme-engnon.bj" required>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           value="engnon2024" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Se connecter
                </button>
            </form>
            
            <div class="text-center mt-3">
                <small class="text-muted">
                    Pas encore de compte ? 
                    <a href="register.php" style="color: #84cc16;">S'inscrire</a>
                </small>
            </div>
            
            <div class="text-center mt-2">
                <small>
                    <a href="index.php?page=accueil" style="color: #6b7280;">
                        <i class="fas fa-arrow-left me-1"></i>
                        Retour à l'accueil
                    </a>
                </small>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
