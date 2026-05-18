<?php
// NOUVEAU DESIGN MODERNE ET PROFESSIONNEL POUR L'INSCRIPTION
// Ferme Engnon - Formulaire d'inscription moderne

require_once 'config/config.php';
require_once 'models/StudentModel.php';

// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $interests = $_POST['interests'] ?? [];
    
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
        // Créer l'étudiant en base de données
        $studentModel = new StudentModel();
        
        // Convertir les intérêts en JSON pour la base de données
        $interests_json = json_encode($interests);
        
        // Créer l'étudiant
        $create_result = $studentModel->create($full_name, $email, $password, $phone, $address);
        
        if ($create_result) {
            // Préparer les données utilisateur pour l'email
            $userData = [
                'full_name' => $full_name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'interests' => $interests,
                'registration_date' => date('Y-m-d H:i:s')
            ];
            
            // Sauvegarder en session
            $_SESSION['student_registered'] = true;
            $_SESSION['student_data'] = $userData;
        
            // Envoyer l'email de bienvenue
            try {
                require_once 'email_templates/welcome_email.php';
                $email_result = sendWelcomeEmail($userData);
                
                if ($email_result) {
                    $email_sent = true;
                    $success = "Votre compte a été créé avec succès ! Un email de bienvenue a été envoyé à votre adresse email.";
                    error_log("Email de bienvenue envoyé avec succès à: " . $email);
                } else {
                    $success = "Votre compte a été créé avec succès ! (L'email de bienvenue n'a pas pu être envoyé, mais votre inscription est valide.)";
                    error_log("Échec de l'envoi de l'email de bienvenue à: " . $email);
                }
            } catch (Exception $e) {
                $success = "Votre compte a été créé avec succès ! (Une erreur est survenue lors de l'envoi de l'email, mais votre inscription est valide.)";
                error_log("Exception lors de l'envoi de l'email: " . $e->getMessage());
            }
            
            // Redirection après un court délai
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'index.php?page=student-login&registered=true&email_sent=" . ($email_sent ? '1' : '0') . "';
                }, 2000);
            </script>";
            echo "<div style='text-align: center; padding: 50px; font-family: Arial, sans-serif;'>
                <h2 style='color: #84cc16;'>✅ Inscription réussie !</h2>
                <p>" . htmlspecialchars($success) . "</p>
                <p>Redirection vers la page de connexion...</p>
                <p><a href='index.php?page=student-login&registered=true&email_sent=" . ($email_sent ? '1' : '0') . "' style='color: #84cc16;'>Cliquez ici si vous n'êtes pas redirigé automatiquement</a></p>
            </div>";
            exit;
            
        } else {
            $error = "Erreur lors de la création de votre compte. Veuillez réessayer.";
            error_log("Erreur création étudiant: " . $email);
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
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #84cc16;
            --primary-dark: #65a30d;
            --primary-light: #bef264;
            --secondary-color: #000000;
            --accent-color: #10b981;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f9fafb;
            --bg-white: #ffffff;
            --border-color: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Background Animation */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
            animation: float 20s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        /* Main Container */
        .registration-container {
            background: var(--bg-white);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            max-width: 1200px;
            width: 100%;
            min-height: 600px;
            display: flex;
            position: relative;
            z-index: 1;
        }
        
        /* Left Panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .left-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1505907488312-fb5e6c2b9a6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80') center/cover;
            opacity: 0.15;
            z-index: 0;
        }
        
        .left-content {
            position: relative;
            z-index: 1;
            color: white;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .logo i {
            font-size: 48px;
            color: var(--primary-light);
        }
        
        .logo h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            font-weight: 700;
            margin: 0;
        }
        
        .tagline {
            font-size: 18px;
            opacity: 0.9;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .features {
            margin-top: 40px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }
        
        .feature-item i {
            font-size: 24px;
            color: var(--primary-light);
        }
        
        .feature-text h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .feature-text p {
            font-size: 14px;
            opacity: 0.8;
            margin: 0;
        }
        
        /* Right Panel */
        .right-panel {
            flex: 1.2;
            padding: 60px 50px;
            background: var(--bg-white);
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .form-header h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        
        .form-header p {
            color: var(--text-light);
            font-size: 16px;
            line-height: 1.6;
        }
        
        /* Form Styles */
        .registration-form {
            max-width: 100%;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-label .required {
            color: #ef4444;
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: var(--bg-white);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(132, 204, 22, 0.1);
        }
        
        .form-input::placeholder {
            color: var(--text-light);
        }
        
        /* Interest Tags */
        .interests-group {
            margin-bottom: 30px;
        }
        
        .interests-label {
            display: block;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .interests-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .interest-tag {
            padding: 8px 16px;
            border: 2px solid var(--border-color);
            border-radius: 20px;
            background: var(--bg-white);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            color: var(--text-dark);
        }
        
        .interest-tag:hover {
            border-color: var(--primary-color);
            background: rgba(132, 204, 22, 0.05);
        }
        
        .interest-tag.selected {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .interest-tag input[type="checkbox"] {
            display: none;
        }
        
        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(132, 204, 22, 0.3);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        .submit-btn.loading {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        /* Alert Messages */
        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .alert-success {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        
        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }
        
        .login-link p {
            color: var(--text-light);
            font-size: 14px;
        }
        
        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .login-link a:hover {
            color: var(--primary-dark);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .registration-container {
                flex-direction: column;
                margin: 20px;
            }
            
            .left-panel {
                padding: 40px 30px;
                min-height: 300px;
            }
            
            .right-panel {
                padding: 40px 30px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            .logo h1 {
                font-size: 24px;
            }
            
            .form-header h2 {
                font-size: 24px;
            }
        }
        
        /* Loading Animation */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="registration-container" data-aos="fade-up">
        <!-- Left Panel -->
        <div class="left-panel">
            <div class="left-content">
                <div class="logo" data-aos="fade-right">
                    <i class="fas fa-seedling"></i>
                    <h1>Ferme Engnon</h1>
                </div>
                
                <p class="tagline" data-aos="fade-right" data-aos-delay="100">
                    Rejoignez notre communauté d'agriculteurs et formez-vous aux techniques modernes d'élevage et d'agriculture durable.
                </p>
                
                <div class="features">
                    <div class="feature-item" data-aos="fade-right" data-aos-delay="200">
                        <i class="fas fa-graduation-cap"></i>
                        <div class="feature-text">
                            <h3>Formations Professionnelles</h3>
                            <p>Apprenez des techniques d'élevage modernes</p>
                        </div>
                    </div>
                    
                    <div class="feature-item" data-aos="fade-right" data-aos-delay="300">
                        <i class="fas fa-users"></i>
                        <div class="feature-text">
                            <h3>Communauté Active</h3>
                            <p>Échangez avec d'autres agriculteurs</p>
                        </div>
                    </div>
                    
                    <div class="feature-item" data-aos="fade-right" data-aos-delay="400">
                        <i class="fas fa-certificate"></i>
                        <div class="feature-text">
                            <h3>Certification</h3>
                            <p>Obtenez des certificats reconnus</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Panel -->
        <div class="right-panel">
            <div class="form-header" data-aos="fade-left">
                <h2>Créer votre compte</h2>
                <p>Rejoignez-nous et commencez votre formation agricole dès aujourd'hui</p>
            </div>
            
            <!-- Alert Messages -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error" data-aos="fade-down">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['error']); ?></span>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" data-aos="fade-down">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['success']); ?></span>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <!-- Registration Form -->
            <form class="registration-form" method="POST" id="registrationForm" data-aos="fade-up">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            Nom complet <span class="required">*</span>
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
                
                <!-- Interests Selection -->
                <div class="interests-group">
                    <label class="interests-label">Centres d'intérêt (sélectionnez vos préférences)</label>
                    <div class="interests-container">
                        <label class="interest-tag">
                            <input type="checkbox" name="interests[]" value="élevage">
                            <span>🐄 Élevage</span>
                        </label>
                        <label class="interest-tag">
                            <input type="checkbox" name="interests[]" value="cultures">
                            <span>🌾 Cultures</span>
                        </label>
                        <label class="interest-tag">
                            <input type="checkbox" name="interests[]" value="permaculture">
                            <span>🌿 Permaculture</span>
                        </label>
                        <label class="interest-tag">
                            <input type="checkbox" name="interests[]" value="santé-animale">
                            <span>🏥 Santé Animale</span>
                        </label>
                        <label class="interest-tag">
                            <input type="checkbox" name="interests[]" value="agriculture-urbaine">
                            <span>🏙️ Agriculture Urbaine</span>
                        </label>
                        <label class="interest-tag">
                            <input type="checkbox" name="interests[]" value="transformation">
                            <span>🏭 Transformation</span>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn" id="submitBtn">
                    <span id="btnText">Créer mon compte</span>
                </button>
            </form>
            
            <!-- Login Link -->
            <div class="login-link" data-aos="fade-up">
                <p>Déjà un compte ? <a href="index.php?page=student-login">Connectez-vous</a></p>
            </div>
        </div>
    </div>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
        
        // Interest Tags Selection
        document.querySelectorAll('.interest-tag input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const tag = this.closest('.interest-tag');
                if (this.checked) {
                    tag.classList.add('selected');
                } else {
                    tag.classList.remove('selected');
                }
            });
        });
        
        // Form Submission with Loading State
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            
            // Show loading state
            submitBtn.classList.add('loading');
            btnText.innerHTML = '<span class="spinner"></span> Création en cours...';
            submitBtn.disabled = true;
            
            // Submit form after a short delay for UX
            setTimeout(() => {
                this.submit();
            }, 1000);
        });
        
        // Password Strength Indicator (optional enhancement)
        const passwordInput = document.querySelector('input[name="password"]');
        const confirmPasswordInput = document.querySelector('input[name="confirm_password"]');
        
        if (passwordInput && confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function() {
                if (this.value && this.value !== passwordInput.value) {
                    this.style.borderColor = '#ef4444';
                } else if (this.value && this.value === passwordInput.value) {
                    this.style.borderColor = '#10b981';
                } else {
                    this.style.borderColor = '';
                }
            });
        }
    </script>
</body>
</html>
<?php
}
?>
