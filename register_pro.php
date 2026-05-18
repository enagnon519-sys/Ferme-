<?php
// PAGE D'INSCRIPTION ULTRA PROFESSIONNELLE
// Ferme Engnon - Design sophistiqué et moderne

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
    <title>Inscription Premium - <?php echo SITE_NAME; ?></title>
    
    <!-- Google Fonts Premium -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Pro -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #1a472a;
            --primary-light: #2d5f3f;
            --primary-dark: #0f2818;
            --accent: #84cc16;
            --accent-light: #bef264;
            --gold: #d4af37;
            --text-primary: #1a1a1a;
            --text-secondary: #666666;
            --text-light: #999999;
            --bg-primary: #ffffff;
            --bg-secondary: #f8f9fa;
            --bg-tertiary: #f0f1f2;
            --border: #e1e5e9;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.12);
            --shadow-xl: 0 16px 48px rgba(0,0,0,0.16);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Premium Background Pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(132, 204, 22, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(26, 71, 42, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(212, 175, 55, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
        }
        
        /* Premium Container */
        .premium-container {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        
        .registration-wrapper {
            background: var(--bg-primary);
            border-radius: 24px;
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            max-width: 1200px;
            width: 100%;
            min-height: 700px;
            display: flex;
            position: relative;
        }
        
        /* Left Panel - Premium Branding */
        .brand-panel {
            flex: 1;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        
        .brand-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-152374950332-4c8a0f2b8c3c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80') center/cover;
            opacity: 0.1;
            z-index: 0;
        }
        
        .brand-content {
            position: relative;
            z-index: 1;
            color: white;
        }
        
        .brand-header {
            margin-bottom: 40px;
        }
        
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }
        
        .brand-logo i {
            font-size: 48px;
            color: var(--accent);
            text-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        
        .brand-logo h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 900;
            margin: 0;
            letter-spacing: -0.5px;
        }
        
        .brand-tagline {
            font-size: 18px;
            font-weight: 300;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 40px;
        }
        
        .brand-features {
            margin-top: 60px;
        }
        
        .brand-feature {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 32px;
            padding: 24px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .brand-feature:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-2px);
        }
        
        .brand-feature i {
            font-size: 24px;
            color: var(--accent);
            margin-top: 4px;
        }
        
        .brand-feature-content h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .brand-feature-content p {
            font-size: 15px;
            opacity: 0.8;
            margin: 0;
            line-height: 1.5;
        }
        
        .brand-footer {
            margin-top: auto;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .brand-stats {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }
        
        .brand-stat {
            text-align: center;
        }
        
        .brand-stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--accent);
            display: block;
            margin-bottom: 4px;
        }
        
        .brand-stat-label {
            font-size: 14px;
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Right Panel - Premium Form */
        .form-panel {
            flex: 1.2;
            padding: 60px;
            background: var(--bg-primary);
            position: relative;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 48px;
        }
        
        .form-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }
        
        .form-header p {
            font-size: 16px;
            color: var(--text-secondary);
            line-height: 1.6;
            max-width: 400px;
            margin: 0 auto;
        }
        
        /* Premium Form Styles */
        .premium-form {
            max-width: 100%;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }
        
        .form-group {
            margin-bottom: 28px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-label {
            display: block;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 14px;
            color: var(--text-primary);
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }
        
        .form-label .required {
            color: #dc3545;
            margin-left: 2px;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            transition: all 0.3s ease;
            color: var(--text-primary);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(26, 71, 42, 0.1);
        }
        
        .form-input::placeholder {
            color: var(--text-light);
        }
        
        /* Interest Tags Premium */
        .interests-section {
            margin-bottom: 32px;
        }
        
        .interests-label {
            display: block;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 14px;
            color: var(--text-primary);
            margin-bottom: 16px;
            letter-spacing: 0.5px;
        }
        
        .interests-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
        }
        
        .interest-tag {
            position: relative;
            padding: 12px 16px;
            border: 2px solid var(--border);
            border-radius: 12px;
            background: var(--bg-primary);
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .interest-tag input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }
        
        .interest-tag span {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            transition: all 0.3s ease;
        }
        
        .interest-tag:hover {
            border-color: var(--primary);
            background: rgba(26, 71, 42, 0.02);
        }
        
        .interest-tag:hover span {
            color: var(--text-primary);
        }
        
        .interest-tag.selected {
            border-color: var(--primary);
            background: var(--primary);
        }
        
        .interest-tag.selected span {
            color: white;
        }
        
        /* Premium Submit Button */
        .submit-section {
            margin-top: 40px;
        }
        
        .submit-btn {
            width: 100%;
            padding: 18px 32px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(26, 71, 42, 0.3);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        .submit-btn.loading {
            opacity: 0.8;
            cursor: not-allowed;
        }
        
        /* Premium Alerts */
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 32px;
            border: none;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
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
        
        /* Premium Login Link */
        .login-section {
            text-align: center;
            margin-top: 40px;
            padding-top: 32px;
            border-top: 1px solid var(--border);
        }
        
        .login-text {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }
        
        .login-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            font-family: 'Space Grotesk', sans-serif;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .login-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }
        
        .login-link:hover::after {
            width: 100%;
        }
        
        /* Loading Spinner */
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
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .registration-wrapper {
                flex-direction: column;
                margin: 20px;
            }
            
            .brand-panel {
                padding: 40px;
                min-height: 400px;
            }
            
            .form-panel {
                padding: 40px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .brand-logo h1 {
                font-size: 28px;
            }
            
            .form-header h2 {
                font-size: 32px;
            }
        }
        
        @media (max-width: 640px) {
            .premium-container {
                padding: 20px 10px;
            }
            
            .brand-panel,
            .form-panel {
                padding: 30px 20px;
            }
            
            .interests-grid {
                grid-template-columns: 1fr;
            }
            
            .brand-stats {
                flex-direction: column;
                gap: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="premium-container">
        <div class="registration-wrapper" data-aos="fade-up" data-aos-duration="1000">
            <!-- Brand Panel -->
            <div class="brand-panel">
                <div class="brand-content">
                    <div class="brand-header" data-aos="fade-right" data-aos-delay="200">
                        <div class="brand-logo">
                            <i class="fas fa-seedling"></i>
                            <h1>Ferme Engnon</h1>
                        </div>
                        
                        <p class="brand-tagline">
                            Excellence en élevage et agriculture moderne. Rejoignez notre communauté d'agriculteurs passionnés.
                        </p>
                    </div>
                    
                    <div class="brand-features">
                        <div class="brand-feature" data-aos="fade-right" data-aos-delay="300">
                            <i class="fas fa-graduation-cap"></i>
                            <div class="brand-feature-content">
                                <h3>Formation Premium</h3>
                                <p>Apprenez des techniques d'élevage modernes avec nos experts.</p>
                            </div>
                        </div>
                        
                        <div class="brand-feature" data-aos="fade-right" data-aos-delay="400">
                            <i class="fas fa-users"></i>
                            <div class="brand-feature-content">
                                <h3>Communauté Exclusive</h3>
                                <p>Échangez avec des agriculteurs de haut niveau.</p>
                            </div>
                        </div>
                        
                        <div class="brand-feature" data-aos="fade-right" data-aos-delay="500">
                            <i class="fas fa-certificate"></i>
                            <div class="brand-feature-content">
                                <h3>Certification Reconnue</h3>
                                <p>Obtenez des certificats valorisés sur le marché.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="brand-footer">
                        <div class="brand-stats" data-aos="fade-up" data-aos-delay="600">
                            <div class="brand-stat">
                                <span class="brand-stat-number">500+</span>
                                <span class="brand-stat-label">Étudiants</span>
                            </div>
                            <div class="brand-stat">
                                <span class="brand-stat-number">50+</span>
                                <span class="brand-stat-label">Formations</span>
                            </div>
                            <div class="brand-stat">
                                <span class="brand-stat-number">98%</span>
                                <span class="brand-stat-label">Satisfaction</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Panel -->
            <div class="form-panel">
                <div class="form-header" data-aos="fade-left" data-aos-delay="200">
                    <h2>Créer Votre Compte</h2>
                    <p>Rejoignez l'excellence agricole et commencez votre formation premium dès aujourd'hui.</p>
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
                
                <!-- Premium Registration Form -->
                <form class="premium-form" method="POST" id="premiumForm" data-aos="fade-up" data-aos-delay="300">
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
                                Email Professionnel <span class="required">*</span>
                            </label>
                            <input type="email" 
                                   class="form-input" 
                                   name="email" 
                                   placeholder="professionnel@exemple.com" 
                                   required 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Mot de Passe Sécurisé <span class="required">*</span>
                            </label>
                            <input type="password" 
                                   class="form-input" 
                                   name="password" 
                                   placeholder="Min. 8 caractères" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                Confirmer Mot de Passe <span class="required">*</span>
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
                            <label class="form-label">Téléphone Professionnel</label>
                            <input type="tel" 
                                   class="form-input" 
                                   name="phone" 
                                   placeholder="+229 XX XX XX XX" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Adresse de Ferme</label>
                            <input type="text" 
                                   class="form-input" 
                                   name="address" 
                                   placeholder="Votre adresse" 
                                   value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                        </div>
                    </div>
                    
                    <!-- Premium Interest Selection -->
                    <div class="interests-section">
                        <label class="interests-label">Domaines d'Intérêt Premium</label>
                        <div class="interests-grid">
                            <label class="interest-tag">
                                <input type="checkbox" name="interests[]" value="élevage">
                                <span>🐄 Élevage Bovin</span>
                            </label>
                            <label class="interest-tag">
                                <input type="checkbox" name="interests[]" value="cultures">
                                <span>🌾 Cultures Bio</span>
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
                    
                    <div class="submit-section">
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span id="btnText">Créer Mon Compte Premium</span>
                        </button>
                    </div>
                </form>
                
                <!-- Premium Login Section -->
                <div class="login-section" data-aos="fade-up" data-aos-delay="400">
                    <p class="login-text">Déjà membre de notre communauté premium ?</p>
                    <a href="index.php?page=student-login" class="login-link">Connectez-vous à votre espace</a>
                </div>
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
        
        // Premium Interest Tags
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
        
        // Premium Form Submission
        document.getElementById('premiumForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            
            // Show premium loading state
            submitBtn.classList.add('loading');
            btnText.innerHTML = '<span class="spinner"></span> Création en cours...';
            submitBtn.disabled = true;
            
            // Submit form after premium delay
            setTimeout(() => {
                this.submit();
            }, 1500);
        });
        
        // Premium Password Validation
        const passwordInput = document.querySelector('input[name="password"]');
        const confirmPasswordInput = document.querySelector('input[name="confirm_password"]');
        
        if (passwordInput && confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function() {
                if (this.value && this.value !== passwordInput.value) {
                    this.style.borderColor = '#dc3545';
                } else if (this.value && this.value === passwordInput.value) {
                    this.style.borderColor = '#16a34a';
                } else {
                    this.style.borderColor = '';
                }
            });
        }
        
        // Premium Input Focus Effects
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>
<?php
}
?>
