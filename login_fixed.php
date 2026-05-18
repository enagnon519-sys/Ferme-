<?php
// CONNEXION ÉTUDIANT - VERSION CORRIGÉE AVEC DEBUG COMPLET
// session_start() déjà appelée dans index.php
require_once 'config/config.php';
require_once 'models/StudentModelFixed.php';

// Activer le debug pour cette page
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    
    // Récupérer les données du formulaire
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Journalisation complète pour débogage
    error_log("=== TENTATIVE DE CONNEXION ÉTUDIANT ===");
    error_log("Email reçu: '$email'");
    error_log("Password reçu: '" . (empty($password) ? 'VIDE' : 'NON VIDE') . "'");
    error_log("Timestamp: " . date('Y-m-d H:i:s'));
    
    // Validation des champs
    if (empty($email) || empty($password)) {
        $_SESSION['erreur'] = "Veuillez remplir tous les champs.";
        error_log("ERREUR: Champs vides");
    } else {
        // UTILISER LE MODÈLE ÉTUDIANT CORRIGÉ
        $studentModel = new StudentModelFixed();
        $student = $studentModel->login($email, $password);
        
        if ($student) {
            // CONNEXION RÉUSSIE - CRÉATION DE SESSION
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_full_name'] = $student['full_name'];
            $_SESSION['student_email'] = $student['email'];
            $_SESSION['student_data'] = [
                'id' => $student['id'],
                'full_name' => $student['full_name'],
                'email' => $student['email'],
                'login_time' => date('Y-m-d H:i:s'),
                'last_activity' => date('Y-m-d H:i:s')
            ];
            
            // Message de succès
            $_SESSION['succes'] = "Connexion réussie ! Bienvenue " . $student['full_name'];
            
            error_log("SUCCÈS: Connexion réussie pour Email='$email', Student ID=" . $student['id']);
            error_log("Session créée: " . json_encode($_SESSION));
            
            // REDIRECTION IMMÉDIATE VERS LE DASHBOARD
            header('Location: index.php?page=student-dashboard');
            exit;
            
        } else {
            // CONNEXION ÉCHOUÉE - IDENTIFIANTS INCORRECTS
            $_SESSION['erreur'] = "Email ou mot de passe incorrect.";
            error_log("ERREUR: Connexion échouée pour Email='$email'");
            error_log("Vérifiez les logs précédents pour plus de détails");
        }
    }
}

// Si déjà connecté, rediriger vers dashboard
if (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true) {
    header('Location: index.php?page=student-dashboard');
    exit;
}

// Afficher le contenu de la page de connexion
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Étudiant - Ferme Engnon</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --vert-principal: #84cc16;
            --vert-fonce: #65a30d;
            --vert-clair: #bef264;
            --noir: #000000;
            --blanc: #ffffff;
            --gris-clair: #f3f4f6;
            --gris-moyen: #6b7280;
            --gris-fonce: #374151;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--vert-principal) 0%, var(--vert-fonce) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
        }
        
        .conteneur-connexion {
            background: var(--blanc);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            max-width: 480px;
            width: 100%;
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .en-tete-connexion {
            background: linear-gradient(135deg, var(--vert-principal), var(--vert-fonce));
            color: var(--blanc);
            padding: 50px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .en-tete-connexion::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .en-tete-connexion h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        
        .en-tete-connexion p {
            margin: 12px 0 0 0;
            opacity: 0.95;
            font-size: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .corps-connexion {
            padding: 50px 40px;
        }
        
        .groupe-champ {
            margin-bottom: 28px;
        }
        
        .etiquette {
            font-weight: 700;
            color: var(--gris-fonce);
            margin-bottom: 12px;
            display: block;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }
        
        .champ-saisie {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background: var(--blanc);
        }
        
        .champ-saisie:focus {
            border-color: var(--vert-principal);
            outline: none;
            box-shadow: 0 0 0 4px rgba(132, 204, 22, 0.1);
            transform: translateY(-1px);
        }
        
        .champ-saisie:hover {
            border-color: #d1d5db;
        }
        
        .bouton-connexion {
            width: 100%;
            background: linear-gradient(135deg, var(--vert-principal), var(--vert-fonce));
            color: var(--blanc);
            border: none;
            border-radius: 12px;
            padding: 18px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        
        .bouton-connexion::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .bouton-connexion:hover::before {
            left: 100%;
        }
        
        .bouton-connexion:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(132, 204, 22, 0.4);
        }
        
        .bouton-connexion:active {
            transform: translateY(-1px);
        }
        
        .alerte {
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 20px;
            border: none;
        }
        
        .alerte-erreur {
            background: #fef2f2;
            color: #dc2626;
            border: 2px solid #fecaca;
        }
        
        .alerte-succes {
            background: #f0fdf4;
            color: #16a34a;
            border: 2px solid #bbf7d0;
        }
        
        .info-identifiants {
            background: linear-gradient(135deg, rgba(132, 204, 22, 0.05), rgba(34, 197, 94, 0.02));
            border: 2px solid var(--vert-clair);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 28px;
            position: relative;
        }
        
        .info-identifiants::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--vert-principal), var(--vert-fonce));
            border-radius: 16px 16px 0 0;
        }
        
        .info-identifiants h6 {
            color: var(--vert-fonce);
            font-weight: 800;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }
        
        .info-identifiants p {
            margin: 8px 0;
            color: var(--gris-moyen);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-identifiants strong {
            color: var(--gris-fonce);
            font-weight: 600;
        }
        
        .info-identifiants i {
            color: var(--vert-principal);
            width: 20px;
            text-align: center;
        }
        
        .lien-retour {
            text-align: center;
            margin-top: 20px;
        }
        
        .lien-retour a {
            color: var(--gris-moyen);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .lien-retour a:hover {
            color: var(--vert-principal);
        }
        
        .debug-info {
            background: #f0f9ff;
            border: 2px solid #0ea5e9;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
            text-align: center;
            color: #0369a1;
            font-size: 0.9rem;
        }
        
        @media (max-width: 640px) {
            .conteneur-connexion {
                margin: 0 20px;
            }
            
            .en-tete-connexion {
                padding: 30px 20px;
            }
            
            .corps-connexion {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="conteneur-connexion">
        <div class="en-tete-connexion">
            <h1>
                <i class="fas fa-seedling"></i>
                Ferme Engnon
            </h1>
            <p>Espace Étudiant</p>
        </div>
        
        <div class="corps-connexion">
            <!-- Messages d'erreur ou de succès -->
            <?php if (isset($_SESSION['erreur'])): ?>
                <div class="alerte alerte-erreur">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['erreur']); ?>
                </div>
                <?php unset($_SESSION['erreur']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['succes'])): ?>
                <div class="alerte alerte-succes">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['succes']); ?>
                </div>
                <?php unset($_SESSION['succes']); ?>
            <?php endif; ?>
            
            <!-- Informations de débogage -->
            <div class="debug-info">
                <i class="fas fa-bug me-2"></i>
                <strong>Mode Debug Activé</strong> - Consultez les logs PHP pour plus de détails
            </div>
            
            <!-- Informations d'identification -->
            <div class="info-identifiants">
                <h6>
                    <i class="fas fa-shield-alt"></i>
                    Identifiant de Connexion
                </h6>
                <p><i class="fas fa-envelope"></i> <strong>Email:</strong> etudiant@ferme-engnon.bj</p>
                <p><i class="fas fa-lock"></i> <strong>Mot de passe:</strong> engnon2024</p>
            </div>
            
            <!-- FORMULAIRE DE CONNEXION - VERSION CORRIGÉE -->
            <form method="POST" action="" id="formulaire-connexion">
                <!-- Champ caché pour action -->
                <input type="hidden" name="action" value="login">
                
                <div class="groupe-champ">
                    <label for="email" class="etiquette">Email</label>
                    <input type="email" 
                           class="champ-saisie" 
                           id="email" 
                           name="email" 
                           value="etudiant@ferme-engnon.bj" 
                           required 
                           autocomplete="email">
                </div>
                
                <div class="groupe-champ">
                    <label for="password" class="etiquette">Mot de passe</label>
                    <input type="password" 
                           class="champ-saisie" 
                           id="password" 
                           name="password" 
                           value="engnon2024" 
                           required 
                           autocomplete="current-password">
                </div>
                
                <button type="submit" class="bouton-connexion" id="bouton-connexion">
                    <i class="fas fa-sign-in-alt"></i>
                    Se connecter
                </button>
            </form>
            
            <div class="lien-retour">
                <a href="index.php?page=accueil">
                    <i class="fas fa-arrow-left me-1"></i>
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
    
    <script>
        // JavaScript pour débogage et validation
        document.getElementById('formulaire-connexion').addEventListener('submit', function(e) {
            console.log('=== SOUMISSION FORMULAIRE CONNEXION ===');
            
            var email = document.getElementById('email').value;
            var password = document.getElementById('password').value;
            var bouton = document.getElementById('bouton-connexion');
            
            console.log('Email:', email);
            console.log('Password:', password ? 'NON VIDE' : 'VIDE');
            console.log('Action:', document.querySelector('input[name="action"]').value);
            console.log('Timestamp:', new Date().toISOString());
            
            // Validation simple
            if (!email || !password) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs.');
                return false;
            }
            
            // Indicateur de chargement
            bouton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Connexion en cours...';
            bouton.disabled = true;
            
            console.log('FORMULAIRE SOUMIS - En attente de réponse serveur');
            
            // Laisser le formulaire se soumettre normalement
            return true;
        });
        
        // Détecter si le formulaire a été soumis
        window.addEventListener('load', function() {
            console.log('PAGE CHARGÉE');
            console.log('Méthode:', '<?php echo $_SERVER['REQUEST_METHOD']; ?>');
            console.log('Session ID:', '<?php echo session_id(); ?>');
            
            // Afficher les messages de session
            <?php if (isset($_SESSION['erreur'])): ?>
                console.error('Message erreur:', '<?php echo addslashes($_SESSION['erreur']); ?>');
            <?php endif; ?>
            
            <?php if (isset($_SESSION['succes'])): ?>
                console.log('Message succès:', '<?php echo addslashes($_SESSION['succes']); ?>');
            <?php endif; ?>
        });
    </script>
</body>
</html>
