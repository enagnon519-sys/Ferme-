<?php
// PAGE D'INSCRIPTION NORMALE ET STANDARD
// Ferme Engnon - Formulaire d'inscription simple et fonctionnel

require_once 'config/config.php';
require_once 'models/StudentModel.php';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    // Validation
    if (empty($full_name) || empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'adresse email n'est pas valide.";
    } elseif (strlen($password) < 8) {
        $error = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        // Créer l'étudiant
        $studentModel = new StudentModel();
        $create_result = $studentModel->create($full_name, $email, $password, $phone, $address);
        
        if ($create_result) {
            $success = "Votre compte a été créé avec succès ! Vous pouvez maintenant vous connecter.";
            header("Location: index.php?page=student-login&success=1");
            exit;
        } else {
            $error = "Erreur lors de la création de votre compte. Veuillez réessayer.";
        }
    }
    
    if ($error) {
        $_SESSION['error'] = $error;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .registration-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .registration-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            display: flex;
        }
        
        .left-panel {
            background: linear-gradient(135deg, #84cc16, #65a30d);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }
        
        .right-panel {
            padding: 40px;
            flex: 1;
        }
        
        .logo {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        
        .tagline {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .features {
            text-align: left;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }
        
        .feature-item i {
            margin-right: 15px;
            font-size: 1.2rem;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-header h2 {
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .form-header p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
        
        .form-group label .required {
            color: #dc3545;
        }
        
        .form-control {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #84cc16;
            box-shadow: 0 0 0 0.2rem rgba(132, 204, 22, 0.25);
        }
        
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #84cc16, #65a30d);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .login-link a {
            color: #84cc16;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .registration-card {
                flex-direction: column;
                margin: 20px;
            }
            
            .left-panel {
                padding: 30px;
            }
            
            .right-panel {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <div class="registration-card">
            <!-- Left Panel -->
            <div class="left-panel">
                <div class="logo">
                    <i class="fas fa-seedling"></i>
                </div>
                <h2>Ferme Engnon</h2>
                <p class="tagline">Excellence en élevage et agriculture moderne</p>
                
                <div class="features">
                    <div class="feature-item">
                        <i class="fas fa-graduation-cap"></i>
                        <div>Formations professionnelles</div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-users"></i>
                        <div>Communauté active</div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-certificate"></i>
                        <div>Certification reconnue</div>
                    </div>
                </div>
            </div>
            
            <!-- Right Panel -->
            <div class="right-panel">
                <div class="form-header">
                    <h2>Créer votre compte</h2>
                    <p>Rejoignez notre communauté d'agriculteurs</p>
                </div>
                
                <!-- Alert Messages -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($_SESSION['error']); ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                
                <!-- Registration Form -->
                <form method="POST">
                    <div class="form-group">
                        <label>Nom complet <span class="required">*</span></label>
                        <input type="text" class="form-control" name="full_name" required 
                               value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                               placeholder="Votre nom complet">
                    </div>
                    
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" class="form-control" name="email" required 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                               placeholder="votre@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Mot de passe <span class="required">*</span></label>
                        <input type="password" class="form-control" name="password" required 
                               placeholder="Min. 8 caractères">
                    </div>
                    
                    <div class="form-group">
                        <label>Confirmer mot de passe <span class="required">*</span></label>
                        <input type="password" class="form-control" name="confirm_password" required 
                               placeholder="Répétez le mot de passe">
                    </div>
                    
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="tel" class="form-control" name="phone" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                               placeholder="+229 XX XX XX XX">
                    </div>
                    
                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" class="form-control" name="address" 
                               value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>"
                               placeholder="Votre adresse">
                    </div>
                    
                    <button type="submit" class="btn-submit">S'inscrire</button>
                </form>
                
                <div class="login-link">
                    <p>Déjà un compte ? <a href="index.php?page=student-login">Connectez-vous</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
