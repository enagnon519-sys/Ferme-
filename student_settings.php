<?php
// Page de paramètres étudiant
// session_start() déjà appelée dans index.php
require_once 'config/config.php';

// Vérifier si l'étudiant est connecté
if (!isset($_SESSION['student_logged_in']) || !$_SESSION['student_logged_in']) {
    header('Location: index.php?page=student-login');
    exit;
}

$student_data = $_SESSION['student_data'] ?? [];

// Traitement du formulaire de paramètres
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        $error = '';
        $success = '';
        
        // Validation
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = "Veuillez remplir tous les champs.";
        } elseif ($new_password !== $confirm_password) {
            $error = "Les nouveaux mots de passe ne correspondent pas.";
        } elseif (strlen($new_password) < 8) {
            $error = "Le mot de passe doit contenir au moins 8 caractères.";
        } else {
            // Simuler la mise à jour (en pratique, vérifieriez le mot de passe actuel)
            $_SESSION['success'] = "Mot de passe mis à jour avec succès!";
            header('Location: index.php?page=student-settings');
            exit;
        }
        
        if ($error) {
            $_SESSION['error'] = $error;
        }
    } elseif ($action === 'update_notifications') {
        $email_notifications = $_POST['email_notifications'] ?? 0;
        $sms_notifications = $_POST['sms_notifications'] ?? 0;
        $newsletter = $_POST['newsletter'] ?? 0;
        
        // Simuler la mise à jour
        $_SESSION['student_data']['notifications'] = [
            'email' => $email_notifications,
            'sms' => $sms_notifications,
            'newsletter' => $newsletter
        ];
        
        $_SESSION['success'] = "Préférences de notification mises à jour!";
        header('Location: index.php?page=student-settings');
        exit;
    }
}

// Afficher le contenu seulement si pas déjà affiché
if (!defined('STUDENT_SETTINGS_CONTENT_DISPLAYED')) {
    define('STUDENT_SETTINGS_CONTENT_DISPLAYED', true);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #84cc16;
            --secondary-color: #000000;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        
        .settings-header {
            background: linear-gradient(135deg, var(--primary-color), #65a30d);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        
        .settings-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .settings-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .content-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #374151;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(132, 204, 22, 0.25);
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 8px;
        }
        
        .btn-primary:hover {
            background: #65a30d;
        }
        
        .nav-link {
            color: white !important;
        }
        
        .nav-link:hover {
            color: rgba(255, 255, 255, 0.8) !important;
        }
        
        .nav-link.active {
            color: white !important;
            font-weight: 600;
        }
        
        .dropdown-menu a {
            color: #374151 !important;
        }
        
        .dropdown-menu a:hover {
            color: var(--primary-color) !important;
        }
        
        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .password-strength {
            height: 4px;
            border-radius: 2px;
            margin-top: 0.5rem;
            background: #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .password-strength.weak {
            background: #ef4444;
            width: 33%;
        }
        
        .password-strength.medium {
            background: #f59e0b;
            width: 66%;
        }
        
        .password-strength.strong {
            background: #10b981;
            width: 100%;
        }
        
        .settings-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: all 0.2s ease;
        }
        
        .settings-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .settings-icon {
            width: 40px;
            height: 40px;
            background: rgba(132, 204, 22, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-leaf text-success me-2"></i>
                <?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=accueil">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=courses">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=student-dashboard">Mon espace</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>
                            <?php echo htmlspecialchars($student_data['full_name'] ?? 'Étudiant'); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?page=student-profile">
                                <i class="fas fa-user me-2"></i>
                                Mon profil
                            </a></li>
                            <li><a class="dropdown-item" href="index.php?page=student-settings">
                                <i class="fas fa-cog me-2"></i>
                                Paramètres
                            </a></li>
                            <li><a class="dropdown-item" href="index.php?page=my-courses">
                                <i class="fas fa-book me-2"></i>
                                Mes cours
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Déconnexion
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Settings Header -->
    <div class="settings-header">
        <div class="container">
            <div class="text-center">
                <h1 class="settings-title">Paramètres</h1>
                <p class="settings-subtitle">Gérez votre compte et vos préférences</p>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Messages -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo htmlspecialchars($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo htmlspecialchars($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                
                <!-- Change Password -->
                <div class="content-section">
                    <h3 class="section-title">
                        <i class="fas fa-lock"></i>
                        Changer le mot de passe
                    </h3>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="update_password">
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel *</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nouveau mot de passe *</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" 
                                   placeholder="Minimum 8 caractères" required onkeyup="checkPasswordStrength(this.value)">
                            <div id="passwordStrength" class="password-strength"></div>
                            <small class="text-muted">Le mot de passe doit contenir au moins 8 caractères</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirmer le nouveau mot de passe *</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required onkeyup="checkPasswordMatch()">
                            <div id="passwordMatch" class="mt-1"></div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-lock me-2"></i>
                            Mettre à jour le mot de passe
                        </button>
                    </form>
                </div>
                
                <!-- Notifications -->
                <div class="content-section">
                    <h3 class="section-title">
                        <i class="fas fa-bell"></i>
                        Notifications
                    </h3>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="update_notifications">
                        
                        <div class="settings-card">
                            <div class="settings-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6>Notifications par email</h6>
                                <p class="text-muted mb-2">Recevez des emails pour les nouveaux cours et mises à jour</p>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="email_notifications" 
                                           name="email_notifications" value="1" checked>
                                    <label class="form-check-label" for="email_notifications"></label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="settings-card">
                            <div class="settings-icon">
                                <i class="fas fa-sms"></i>
                            </div>
                            <div>
                                <h6>Notifications SMS</h6>
                                <p class="text-muted mb-2">Recevez des SMS pour les rappels de cours</p>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="sms_notifications" 
                                           name="sms_notifications" value="1">
                                    <label class="form-check-label" for="sms_notifications"></label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="settings-card">
                            <div class="settings-icon">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <div>
                                <h6>Newsletter</h6>
                                <p class="text-muted mb-2">Recevez notre newsletter avec des offres spéciales</p>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="newsletter" 
                                           name="newsletter" value="1" checked>
                                    <label class="form-check-label" for="newsletter"></label>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Enregistrer les préférences
                        </button>
                    </form>
                </div>
                
                <!-- Account Management -->
                <div class="content-section">
                    <h3 class="section-title">
                        <i class="fas fa-user-cog"></i>
                        Gestion du compte
                    </h3>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="settings-card">
                                <div class="settings-icon">
                                    <i class="fas fa-download"></i>
                                </div>
                                <div>
                                    <h6>Télécharger mes données</h6>
                                    <p class="text-muted mb-2">Téléchargez toutes vos données personnelles</p>
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-download me-1"></i>
                                        Télécharger
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="settings-card">
                                <div class="settings-icon">
                                    <i class="fas fa-trash"></i>
                                </div>
                                <div>
                                    <h6>Supprimer le compte</h6>
                                    <p class="text-muted mb-2">Supprimez définitivement votre compte</p>
                                    <button class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-trash me-1"></i>
                                        Supprimer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="content-section">
                    <h3 class="section-title">
                        <i class="fas fa-shield-alt"></i>
                        Sécurité
                    </h3>
                    
                    <div class="mb-4">
                        <h6 class="text-muted">Dernière connexion</h6>
                        <p><?php echo date('d/m/Y H:i', strtotime($student_data['login_time'] ?? 'now')); ?></p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="text-muted">Adresse IP</h6>
                        <p><?php echo $_SERVER['REMOTE_ADDR'] ?? 'Non disponible'; ?></p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="text-muted">Authentification à deux facteurs</h6>
                        <p class="text-muted mb-2">Non activée</p>
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-shield-alt me-1"></i>
                            Activer 2FA
                        </button>
                    </div>
                    
                    <div>
                        <h6 class="text-muted">Sessions actives</h6>
                        <p class="text-muted mb-2">1 session active</p>
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-sign-out-alt me-1"></i>
                            Déconnecter tout
                        </button>
                    </div>
                </div>
                
                <div class="content-section">
                    <h3 class="section-title">
                        <i class="fas fa-question-circle"></i>
                        Aide
                    </h3>
                    
                    <div class="mb-3">
                        <a href="#" class="d-block text-decoration-none mb-2">
                            <i class="fas fa-book me-2"></i>
                            Centre d'aide
                        </a>
                    </div>
                    
                    <div class="mb-3">
                        <a href="#" class="d-block text-decoration-none mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            Contacter le support
                        </a>
                    </div>
                    
                    <div class="mb-3">
                        <a href="#" class="d-block text-decoration-none mb-2">
                            <i class="fas fa-file-alt me-2"></i>
                            Conditions d'utilisation
                        </a>
                    </div>
                    
                    <div>
                        <a href="#" class="d-block text-decoration-none">
                            <i class="fas fa-shield-alt me-2"></i>
                            Politique de confidentialité
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-leaf text-success me-2"></i><?php echo SITE_NAME; ?></h5>
                    <p class="text-muted">Excellence dans l'élevage et l'agriculture moderne</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">© 2024 <?php echo SITE_NAME; ?>. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function checkPasswordStrength(password) {
            const strengthDiv = document.getElementById('passwordStrength');
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[$@#&!]+/)) strength++;
            
            strengthDiv.className = 'password-strength';
            
            if (strength <= 2) {
                strengthDiv.classList.add('weak');
            } else if (strength <= 4) {
                strengthDiv.classList.add('medium');
            } else {
                strengthDiv.classList.add('strong');
            }
        }
        
        function checkPasswordMatch() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const matchDiv = document.getElementById('passwordMatch');
            
            if (confirmPassword === '') {
                matchDiv.innerHTML = '';
            } else if (newPassword === confirmPassword) {
                matchDiv.innerHTML = '<small class="text-success"><i class="fas fa-check me-1"></i>Les mots de passe correspondent</small>';
            } else {
                matchDiv.innerHTML = '<small class="text-danger"><i class="fas fa-times me-1"></i>Les mots de passe ne correspondent pas</small>';
            }
        }
        
        // Validation des formulaires
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const action = this.querySelector('input[name="action"]')?.value;
                
                if (action === 'update_password') {
                    const newPassword = document.getElementById('new_password').value;
                    const confirmPassword = document.getElementById('confirm_password').value;
                    
                    if (newPassword !== confirmPassword) {
                        e.preventDefault();
                        alert('Les mots de passe ne correspondent pas');
                        return false;
                    }
                }
            });
        });
    </script>
</body>
</html>
<?php
} // Fermeture de la condition d'affichage
?>
