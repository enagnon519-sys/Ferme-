<?php
// CONNEXION SANS CACHE - SOLUTION DÉFINITIVE
// Contourne tous les problèmes de cache et de soumission
session_start();

// Si déjà connecté, rediriger directement
if (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true) {
    header('Location: student_dashboard_definitif.php');
    exit;
}

// Traitement du formulaire de connexion
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Journalisation pour débogage
    error_log("POST reçu: Email='$email', Timestamp=" . date('Y-m-d H:i:s'));
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        // Identifiants valides
        if ($email === 'etudiant@ferme-engnon.bj' && $password === 'engnon2024') {
            // Créer la session étudiant
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_data'] = [
                'id' => 1,
                'full_name' => 'Étudiant Test',
                'email' => $email,
                'login_time' => date('Y-m-d H:i:s'),
                'last_activity' => date('Y-m-d H:i:s')
            ];
            
            error_log("Connexion réussie: Email='$email'");
            $success = "Connexion réussie ! Redirection...";
            
            // Redirection JavaScript immédiate
            echo "<script>
                console.log('Redirection vers dashboard...');
                window.location.href = 'student_dashboard_definitif.php';
            </script>";
            
        } else {
            $error = "Email ou mot de passe incorrect.";
            error_log("Connexion échouée: Email='$email'");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Étudiant - Ferme Engnon</title>
    
    <!-- Anti-cache headers -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --green-primary: #84cc16;
            --green-primary-dark: #65a30d;
            --green-primary-light: #bef264;
            --black: #000000;
            --white: #ffffff;
            --gray-100: #f3f4f6;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--green-primary) 0%, var(--green-primary-dark) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
            margin: 0;
        }
        
        .login-container {
            background: var(--white);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            max-width: 480px;
            width: 100%;
            margin: 0 auto;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            color: var(--white);
            padding: 40px 30px;
            text-align: center;
        }
        
        .login-header h1 {
            font-size: 2rem;
            font-weight: 800;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        
        .login-header p {
            margin: 8px 0 0 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }
        
        .login-body {
            padding: 40px 30px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--gray-600);
            margin-bottom: 8px;
            display: block;
        }
        
        .form-control {
            border: 2px solid var(--gray-300);
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--white);
        }
        
        .form-control:focus {
            border-color: var(--green-primary);
            box-shadow: 0 0 0 4px rgba(132, 204, 22, 0.1);
            outline: none;
        }
        
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            color: var(--white);
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(132, 204, 22, 0.3);
        }
        
        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            padding: 16px;
            margin-bottom: 24px;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.05));
            color: #dc2626;
            border: 2px solid rgba(239, 68, 68, 0.2);
        }
        
        .alert-success {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(16, 185, 129, 0.05));
            color: #059669;
            border: 2px solid rgba(34, 197, 94, 0.2);
        }
        
        .credentials-info {
            background: linear-gradient(135deg, rgba(132, 204, 22, 0.05), rgba(34, 197, 94, 0.02));
            border: 2px solid var(--green-primary-light);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }
        
        .credentials-info h6 {
            color: var(--green-primary-dark);
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .credentials-info p {
            margin: 4px 0;
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        
        .credentials-info strong {
            color: var(--black);
        }
        
        .debug-info {
            background: var(--gray-100);
            border-radius: 8px;
            padding: 12px;
            margin-top: 20px;
            font-size: 0.8rem;
            color: var(--gray-600);
        }
        
        .back-link {
            text-align: center;
            margin-top: 24px;
        }
        
        .back-link a {
            color: var(--gray-600);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .back-link a:hover {
            color: var(--green-primary);
        }
        
        .cache-warning {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.1), rgba(234, 88, 12, 0.05));
            border: 2px solid rgba(249, 115, 22, 0.2);
            color: #ea580c;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>
                <i class="fas fa-seedling"></i>
                Ferme Engnon
            </h1>
            <p>Espace Étudiant</p>
        </div>
        
        <div class="login-body">
            <!-- Avertissement cache -->
            <div class="cache-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Important:</strong> Cette page contourne les problèmes de cache. Si vous rencontrez des problèmes, videz le cache de votre navigateur.
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <div class="credentials-info">
                <h6>
                    <i class="fas fa-info-circle"></i>
                    Identifiant de Connexion
                </h6>
                <p><strong>Email:</strong> etudiant@ferme-engnon.bj</p>
                <p><strong>Mot de passe:</strong> engnon2024</p>
            </div>
            
            <!-- Formulaire avec anti-cache -->
            <form method="POST" action="" id="loginForm" autocomplete="off">
                <!-- Champ caché pour éviter le cache -->
                <input type="hidden" name="timestamp" value="<?php echo time(); ?>">
                <input type="hidden" name="token" value="<?php echo md5(uniqid()); ?>">
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           value="etudiant@ferme-engnon.bj" 
                           required 
                           autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           value="engnon2024" 
                           required 
                           autocomplete="new-password">
                </div>
                
                <button type="submit" class="btn-login" id="submitBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    Se connecter
                </button>
            </form>
            
            <!-- Bouton de test alternatif -->
            <div style="margin-top: 20px; text-align: center;">
                <button onclick="testConnection()" class="btn btn-outline-success" style="border-radius: 12px; padding: 12px 24px;">
                    <i class="fas fa-play me-2"></i>
                    Test de connexion (si le formulaire ne marche pas)
                </button>
            </div>
            
            <div class="debug-info">
                <strong>Debug:</strong><br>
                Méthode: <?php echo $_SERVER['REQUEST_METHOD']; ?><br>
                Session ID: <?php echo session_id(); ?><br>
                Timestamp: <?php echo date('Y-m-d H:i:s'); ?><br>
                Connecté: <?php echo isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] ? 'OUI' : 'NON'; ?>
            </div>
            
            <div class="back-link">
                <a href="index.php?page=accueil">
                    <i class="fas fa-arrow-left me-1"></i>
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
    
    <script>
        // Désactiver le cache du navigateur
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
        
        // Vider le cache au chargement
        if ('caches' in window) {
            caches.keys().then(function(names) {
                names.forEach(function(name) {
                    caches.delete(name);
                });
            });
        }
        
        // Validation et soumission du formulaire
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            console.log('Soumission du formulaire détectée');
            
            var email = document.getElementById('email').value;
            var password = document.getElementById('password').value;
            var submitBtn = document.getElementById('submitBtn');
            
            console.log('Email:', email);
            console.log('Password:', password);
            
            if (!email || !password) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs.');
                return false;
            }
            
            // Ajouter un indicateur de chargement
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Connexion en cours...';
            submitBtn.disabled = true;
            
            // Forcer la soumission
            console.log('Formulaire soumis avec succès');
            return true;
        });
        
        // Fonction de test alternative
        function testConnection() {
            console.log('Test de connexion alternatif');
            
            var email = document.getElementById('email').value;
            var password = document.getElementById('password').value;
            
            if (email === 'etudiant@ferme-engnon.bj' && password === 'engnon2024') {
                // Créer une requête AJAX pour la connexion
                var formData = new FormData();
                formData.append('email', email);
                formData.append('password', password);
                formData.append('timestamp', Date.now());
                
                fetch(window.location.href, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    }
                })
                .then(response => response.text())
                .then(data => {
                    console.log('Réponse reçue:', data);
                    // Forcer la redirection
                    window.location.href = 'student_dashboard_definitif.php?' + Date.now();
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur de connexion. Veuillez réessayer.');
                });
            } else {
                alert('Identifiants incorrects');
            }
        }
        
        // Forcer le rechargement de la page si nécessaire
        if (performance.navigation.type === 2) {
            console.log('Page rechargée depuis le cache');
            window.location.reload(true);
        }
    </script>
</body>
</html>
