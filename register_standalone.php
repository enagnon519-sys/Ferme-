<?php
// PAGE D'INSCRIPTION STANDALONE - Sans dépendances externes
// Ferme Engnon - Formulaire d'inscription autonome et fonctionnel

// Configuration de base
define('SITE_NAME', 'Ferme Engnon');

// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $interests = $_POST['interests'] ?? [];
    
    // Validation des données
    $errors = [];
    
    if (empty($full_name)) {
        $errors[] = "Le nom complet est obligatoire.";
    }
    
    if (empty($email)) {
        $errors[] = "L'email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
    
    if (empty($password)) {
        $errors[] = "Le mot de passe est obligatoire.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }
    
    if (empty($confirm_password)) {
        $errors[] = "La confirmation du mot de passe est obligatoire.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }
    
    // Si pas d'erreurs, traiter l'inscription
    if (empty($errors)) {
        try {
            // Connexion à la base de données
            $host = 'localhost';
            $dbname = 'ferme_engnon';
            $username = 'root';
            $db_password = '';
            
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $db_password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Vérifier si l'email existe déjà
            $check_stmt = $pdo->prepare("SELECT id FROM students WHERE email = :email");
            $check_stmt->bindParam(':email', $email);
            $check_stmt->execute();
            
            if ($check_stmt->rowCount() > 0) {
                $errors[] = "Cet email est déjà utilisé. Veuillez en choisir un autre.";
            } else {
                // Hasher le mot de passe
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insérer l'étudiant
                $insert_stmt = $pdo->prepare("
                    INSERT INTO students (full_name, email, password, phone, address, interests, status, created_at) 
                    VALUES (:full_name, :email, :password, :phone, :address, :interests, 'active', NOW())
                ");
                
                $interests_json = json_encode($interests);
                
                $insert_stmt->bindParam(':full_name', $full_name);
                $insert_stmt->bindParam(':email', $email);
                $insert_stmt->bindParam(':password', $hashed_password);
                $insert_stmt->bindParam(':phone', $phone);
                $insert_stmt->bindParam(':address', $address);
                $insert_stmt->bindParam(':interests', $interests_json);
                
                if ($insert_stmt->execute()) {
                    $success = "Votre compte a été créé avec succès ! Vous pouvez maintenant vous connecter.";
                    
                    // Redirection vers la page de connexion après 2 secondes
                    header("refresh:2;url=login.php");
                    exit();
                } else {
                    $errors[] = "Erreur lors de la création du compte. Veuillez réessayer.";
                }
            }
            
        } catch (PDOException $e) {
            $errors[] = "Erreur de base de données. Veuillez réessayer plus tard.";
            error_log("Erreur inscription: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - <?php echo SITE_NAME; ?></title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            min-height: 600px;
            display: flex;
            flex-direction: column;
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #84cc16, #65a30d);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        /* Main Content */
        .main-content {
            display: flex;
            flex: 1;
        }
        
        /* Left Panel */
        .left-panel {
            flex: 1;
            padding: 40px;
            background: #f8f9fa;
            border-right: 1px solid #e9ecef;
        }
        
        .features {
            margin-top: 20px;
        }
        
        .feature {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .feature i {
            font-size: 24px;
            color: #84cc16;
            margin-right: 15px;
            width: 30px;
        }
        
        .feature-content h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        
        .feature-content p {
            font-size: 14px;
            color: #666;
            margin: 0;
        }
        
        /* Right Panel - Form */
        .right-panel {
            flex: 1.2;
            padding: 40px;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        
        .form-header p {
            color: #666;
            font-size: 14px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-label .required {
            color: #dc3545;
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #84cc16;
            box-shadow: 0 0 0 3px rgba(132, 204, 22, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        /* Interest Tags */
        .interests-group {
            margin-bottom: 25px;
        }
        
        .interests-label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
            font-size: 14px;
        }
        
        .interests-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .interest-tag {
            position: relative;
        }
        
        .interest-tag input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }
        
        .interest-tag label {
            display: inline-block;
            padding: 8px 16px;
            border: 2px solid #e9ecef;
            border-radius: 20px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            color: #333;
            margin: 0;
        }
        
        .interest-tag input[type="checkbox"]:checked + label {
            background: #84cc16;
            color: white;
            border-color: #84cc16;
        }
        
        .interest-tag label:hover {
            border-color: #84cc16;
            background: rgba(132, 204, 22, 0.05);
        }
        
        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 14px 20px;
            background: linear-gradient(135deg, #84cc16, #65a30d);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 204, 22, 0.3);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        /* Alerts */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: none;
        }
        
        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }
        
        .alert-success {
            background: #f0fdf4;
            color: #16a34a;
            border-left: 4px solid #16a34a;
        }
        
        .alert ul {
            margin: 0;
            padding-left: 20px;
        }
        
        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        .login-link p {
            color: #666;
            font-size: 14px;
        }
        
        .login-link a {
            color: #84cc16;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        /* Success Message */
        .success-container {
            text-align: center;
            padding: 60px 40px;
        }
        
        .success-icon {
            font-size: 64px;
            color: #84cc16;
            margin-bottom: 20px;
        }
        
        .success-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        
        .success-message {
            color: #666;
            font-size: 16px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .main-content {
                flex-direction: column;
            }
            
            .left-panel,
            .right-panel {
                padding: 30px 20px;
            }
            
            .left-panel {
                border-right: none;
                border-bottom: 1px solid #e9ecef;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .form-header h2 {
                font-size: 22px;
            }
        }
        
        /* Loading */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }
        
        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🌾 Ferme Engnon</h1>
            <p>Excellence en élevage et agriculture moderne</p>
        </div>
        
        <?php if (isset($success)): ?>
            <!-- Success Message -->
            <div class="success-container">
                <div class="success-icon">✅</div>
                <h2 class="success-title">Inscription Réussie !</h2>
                <p class="success-message"><?php echo htmlspecialchars($success); ?></p>
                <p style="margin-top: 20px; color: #666;">Redirection vers la page de connexion...</p>
            </div>
        <?php else: ?>
            <!-- Main Content -->
            <div class="main-content">
                <!-- Left Panel -->
                <div class="left-panel">
                    <div class="features">
                        <div class="feature">
                            <i class="fas fa-graduation-cap"></i>
                            <div class="feature-content">
                                <h3>Formation Professionnelle</h3>
                                <p>Apprenez les techniques d'élevage modernes avec nos experts</p>
                            </div>
                        </div>
                        
                        <div class="feature">
                            <i class="fas fa-users"></i>
                            <div class="feature-content">
                                <h3>Communauté Active</h3>
                                <p>Échangez avec d'autres agriculteurs passionnés</p>
                            </div>
                        </div>
                        
                        <div class="feature">
                            <i class="fas fa-certificate"></i>
                            <div class="feature-content">
                                <h3>Certification Reconnue</h3>
                                <p>Obtenez des certificats valorisés sur le marché</p>
                            </div>
                        </div>
                        
                        <div class="feature">
                            <i class="fas fa-seedling"></i>
                            <div class="feature-content">
                                <h3>Agriculture Durable</h3>
                                <p>Pratiques respectueuses de l'environnement</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Panel - Form -->
                <div class="right-panel">
                    <div class="form-header">
                        <h2>Créer Votre Compte</h2>
                        <p>Rejoignez notre communauté d'agriculteurs</p>
                    </div>
                    
                    <!-- Error Messages -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error">
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Registration Form -->
                    <form method="POST" id="registrationForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    Nom Complet <span class="required">*</span>
                                </label>
                                <input type="text" 
                                       class="form-input" 
                                       name="full_name" 
                                       placeholder="Votre nom complet" 
                                       required 
                                       value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    Email <span class="required">*</span>
                                </label>
                                <input type="email" 
                                       class="form-input" 
                                       name="email" 
                                       placeholder="votre@email.com" 
                                       required 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    Mot de passe <span class="required">*</span>
                                </label>
                                <input type="password" 
                                       class="form-input" 
                                       name="password" 
                                       placeholder="Min. 8 caractères" 
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    Confirmer mot de passe <span class="required">*</span>
                                </label>
                                <input type="password" 
                                       class="form-input" 
                                       name="confirm_password" 
                                       placeholder="Répétez le mot de passe" 
                                       required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" 
                                       class="form-input" 
                                       name="phone" 
                                       placeholder="+229 XX XX XX XX" 
                                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Adresse</label>
                                <input type="text" 
                                       class="form-input" 
                                       name="address" 
                                       placeholder="Votre adresse" 
                                       value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                            </div>
                        </div>
                        
                        <!-- Interest Selection -->
                        <div class="interests-group">
                            <label class="interests-label">Centres d'intérêt</label>
                            <div class="interests-container">
                                <div class="interest-tag">
                                    <input type="checkbox" name="interests[]" value="élevage" id="interest-elevage">
                                    <label for="interest-elevage">🐄 Élevage</label>
                                </div>
                                <div class="interest-tag">
                                    <input type="checkbox" name="interests[]" value="cultures" id="interest-cultures">
                                    <label for="interest-cultures">🌾 Cultures</label>
                                </div>
                                <div class="interest-tag">
                                    <input type="checkbox" name="interests[]" value="permaculture" id="interest-permaculture">
                                    <label for="interest-permaculture">🌿 Permaculture</label>
                                </div>
                                <div class="interest-tag">
                                    <input type="checkbox" name="interests[]" value="santé-animale" id="interest-sante">
                                    <label for="interest-sante">🏥 Santé Animale</label>
                                </div>
                                <div class="interest-tag">
                                    <input type="checkbox" name="interests[]" value="agriculture-urbaine" id="interest-urbaine">
                                    <label for="interest-urbaine">🏙️ Agriculture Urbaine</label>
                                </div>
                                <div class="interest-tag">
                                    <input type="checkbox" name="interests[]" value="transformation" id="interest-transformation">
                                    <label for="interest-transformation">🏭 Transformation</label>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span id="btnText">Créer mon compte</span>
                        </button>
                    </form>
                    
                    <!-- Login Link -->
                    <div class="login-link">
                        <p>Déjà un compte ? <a href="login.php">Connectez-vous</a></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <script>
        // Form submission with loading state
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            
            // Show loading state
            submitBtn.classList.add('loading');
            btnText.innerHTML = '<span class="spinner"></span> Création en cours...';
            submitBtn.disabled = true;
            
            // Submit form after short delay
            setTimeout(() => {
                this.submit();
            }, 1000);
        });
        
        // Password confirmation validation
        const password = document.querySelector('input[name="password"]');
        const confirmPassword = document.querySelector('input[name="confirm_password"]');
        
        if (password && confirmPassword) {
            confirmPassword.addEventListener('input', function() {
                if (this.value && this.value !== password.value) {
                    this.style.borderColor = '#dc3545';
                } else if (this.value && this.value === password.value) {
                    this.style.borderColor = '#16a34a';
                } else {
                    this.style.borderColor = '#e9ecef';
                }
            });
        }
    </script>
</body>
</html>
