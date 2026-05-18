<?php
// PROFIL ÉTUDIANT DÉFINITIF - FONCTIONNALITÉS COMPLÈTES
session_start();

// Vérification stricte de la connexion
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: login_definitif.php');
    exit;
}

// Récupérer les données de l'étudiant
$student_data = $_SESSION['student_data'] ?? [];

// Traitement du formulaire de mise à jour du profil
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    
    if (empty($full_name)) {
        $error = "Le nom complet est requis.";
    } else {
        // Mettre à jour les données (en pratique, ce serait dans une base de données)
        $_SESSION['student_data']['full_name'] = $full_name;
        $_SESSION['student_data']['phone'] = $phone;
        $_SESSION['student_data']['bio'] = $bio;
        $_SESSION['student_data']['updated_at'] = date('Y-m-d H:i:s');
        
        $success = "Profil mis à jour avec succès !";
    }
}

// Données de démonstration pour les certificats
$certificates = [
    [
        'id' => 1,
        'title' => 'Certificat - Culture de Tomates',
        'issue_date' => '2024-03-15',
        'status' => 'completed',
        'download_url' => '#'
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Ferme Engnon</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --green-primary: #84cc16;
            --green-primary-dark: #65a30d;
            --green-primary-light: #bef264;
            --green-emerald: #10b981;
            --green-mint: #34d399;
            --black: #000000;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--gray-50);
            margin: 0;
            padding: 0;
        }
        
        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 16px 0;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--black) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .navbar-brand i {
            color: var(--green-primary);
            font-size: 1.8rem;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .user-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 1.2rem;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .user-avatar:hover {
            transform: scale(1.05);
        }
        
        .profile-header {
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            color: var(--white);
            padding: 60px 0;
            position: relative;
            overflow: hidden;
        }
        
        .profile-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .profile-content {
            position: relative;
            z-index: 1;
        }
        
        .profile-avatar-large {
            width: 120px;
            height: 120px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green-primary);
            font-weight: 800;
            font-size: 3rem;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .profile-name {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 8px;
            text-align: center;
        }
        
        .profile-email {
            font-size: 1.1rem;
            opacity: 0.9;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .profile-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 30px;
        }
        
        .profile-stat {
            text-align: center;
        }
        
        .profile-stat-number {
            font-size: 2rem;
            font-weight: 800;
            display: block;
        }
        
        .profile-stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .section-container {
            background: var(--white);
            border-radius: 20px;
            padding: 40px;
            margin: 40px auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            max-width: 800px;
        }
        
        .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 32px;
            position: relative;
            padding-left: 20px;
        }
        
        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 30px;
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            border-radius: 3px;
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
        
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }
        
        .btn-action {
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            color: var(--white);
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(132, 204, 22, 0.3);
            color: var(--white);
        }
        
        .btn-outline-action {
            background: transparent;
            color: var(--green-primary);
            border: 2px solid var(--green-primary);
            border-radius: 12px;
            padding: 14px 28px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-outline-action:hover {
            background: var(--green-primary);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(132, 204, 22, 0.3);
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            padding: 16px;
            margin-bottom: 24px;
        }
        
        .alert-success {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(16, 185, 129, 0.05));
            color: #059669;
            border: 2px solid rgba(34, 197, 94, 0.2);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.05));
            color: #dc2626;
            border: 2px solid rgba(239, 68, 68, 0.2);
        }
        
        .certificate-card {
            background: var(--white);
            border: 2px solid var(--gray-100);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .certificate-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-color: var(--green-primary-light);
        }
        
        .certificate-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 12px;
        }
        
        .certificate-date {
            color: var(--gray-600);
            margin-bottom: 16px;
        }
        
        .certificate-badge {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(16, 185, 129, 0.05));
            color: var(--green-emerald);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 16px;
            display: inline-block;
        }
        
        .nav-tabs {
            border-bottom: 2px solid var(--gray-200);
            margin-bottom: 30px;
        }
        
        .nav-tabs .nav-link {
            color: var(--gray-600);
            border: none;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .nav-tabs .nav-link:hover {
            color: var(--green-primary);
            background: transparent;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--green-primary);
            background: transparent;
            border-bottom: 3px solid var(--green-primary);
        }
        
        .back-link {
            text-align: center;
            margin-top: 40px;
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
        
        @media (max-width: 768px) {
            .profile-header {
                padding: 40px 0;
            }
            
            .section-container {
                padding: 24px;
                margin: 20px;
            }
            
            .profile-stats {
                gap: 20px;
            }
            
            .profile-stat-number {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="student_dashboard_definitif.php" class="navbar-brand">
                <i class="fas fa-seedling"></i>
                Ferme Engnon
            </a>
            
            <div class="user-menu">
                <div class="user-info">
                    <p class="user-name"><?php echo htmlspecialchars($student_data['full_name'] ?? 'Étudiant'); ?></p>
                    <p class="user-email"><?php echo htmlspecialchars($student_data['email'] ?? ''); ?></p>
                </div>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($student_data['full_name'] ?? 'E', 0, 1)); ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header Profil -->
    <section class="profile-header">
        <div class="container">
            <div class="profile-content">
                <div class="profile-avatar-large">
                    <?php echo strtoupper(substr($student_data['full_name'] ?? 'E', 0, 1)); ?>
                </div>
                <h1 class="profile-name"><?php echo htmlspecialchars($student_data['full_name'] ?? 'Étudiant'); ?></h1>
                <p class="profile-email"><?php echo htmlspecialchars($student_data['email'] ?? ''); ?></p>
                
                <div class="profile-stats">
                    <div class="profile-stat">
                        <span class="profile-stat-number">3</span>
                        <span class="profile-stat-label">Cours</span>
                    </div>
                    <div class="profile-stat">
                        <span class="profile-stat-number">1</span>
                        <span class="profile-stat-label">Certificat</span>
                    </div>
                    <div class="profile-stat">
                        <span class="profile-stat-number">35h</span>
                        <span class="profile-stat-label">Formation</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contenu du profil -->
    <section class="container">
        <div class="section-container">
            <!-- Messages -->
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Onglets -->
            <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                        <i class="fas fa-user me-2"></i>Informations
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="certificates-tab" data-bs-toggle="tab" data-bs-target="#certificates" type="button" role="tab">
                        <i class="fas fa-certificate me-2"></i>Certificats
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">
                        <i class="fas fa-cog me-2"></i>Paramètres
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="profileTabContent">
                <!-- Onglet Informations -->
                <div class="tab-pane fade show active" id="info" role="tabpanel">
                    <h2 class="section-title">Informations personnelles</h2>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label for="full_name" class="form-label">Nom complet</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="full_name" 
                                   name="full_name" 
                                   value="<?php echo htmlspecialchars($student_data['full_name'] ?? ''); ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   value="<?php echo htmlspecialchars($student_data['email'] ?? ''); ?>" 
                                   disabled>
                            <small class="text-muted">L'email ne peut pas être modifié.</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" 
                                   class="form-control" 
                                   id="phone" 
                                   name="phone" 
                                   value="<?php echo htmlspecialchars($student_data['phone'] ?? ''); ?>" 
                                   placeholder="+229 XX XX XX XX">
                        </div>
                        
                        <div class="form-group">
                            <label for="bio" class="form-label">Biographie</label>
                            <textarea class="form-control" 
                                      id="bio" 
                                      name="bio" 
                                      placeholder="Parlez-nous de vous..."><?php echo htmlspecialchars($student_data['bio'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn-action">
                            <i class="fas fa-save me-2"></i>
                            Enregistrer les modifications
                        </button>
                    </form>
                </div>

                <!-- Onglet Certificats -->
                <div class="tab-pane fade" id="certificates" role="tabpanel">
                    <h2 class="section-title">Mes certificats</h2>
                    
                    <?php if (empty($certificates)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-certificate" style="font-size: 4rem; color: var(--gray-300); margin-bottom: 20px;"></i>
                            <h4 style="color: var(--gray-600);">Aucun certificat</h4>
                            <p style="color: var(--gray-500);">Terminez vos cours pour obtenir vos certificats.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($certificates as $certificate): ?>
                        <div class="certificate-card">
                            <h3 class="certificate-title">
                                <i class="fas fa-certificate me-2" style="color: var(--green-primary);"></i>
                                <?php echo htmlspecialchars($certificate['title']); ?>
                            </h3>
                            <p class="certificate-date">
                                <i class="fas fa-calendar me-2"></i>
                                Délivré le <?php echo date('d/m/Y', strtotime($certificate['issue_date'])); ?>
                            </p>
                            <span class="certificate-badge">
                                <i class="fas fa-check-circle me-1"></i>
                                Disponible
                            </span>
                            <a href="<?php echo $certificate['download_url']; ?>" class="btn-action">
                                <i class="fas fa-download me-2"></i>
                                Télécharger
                            </a>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Onglet Paramètres -->
                <div class="tab-pane fade" id="settings" role="tabpanel">
                    <h2 class="section-title">Paramètres du compte</h2>
                    
                    <div class="mb-4">
                        <h4 style="color: var(--gray-700); margin-bottom: 16px;">
                            <i class="fas fa-lock me-2" style="color: var(--green-primary);"></i>
                            Sécurité
                        </h4>
                        <p style="color: var(--gray-600); margin-bottom: 20px;">
                            Gérez la sécurité de votre compte.
                        </p>
                        <a href="#" class="btn-outline-action">
                            <i class="fas fa-key me-2"></i>
                            Changer le mot de passe
                        </a>
                    </div>
                    
                    <div class="mb-4">
                        <h4 style="color: var(--gray-700); margin-bottom: 16px;">
                            <i class="fas fa-bell me-2" style="color: var(--green-primary);"></i>
                            Notifications
                        </h4>
                        <p style="color: var(--gray-600); margin-bottom: 20px;">
                            Configurez vos préférences de notification.
                        </p>
                        <a href="#" class="btn-outline-action">
                            <i class="fas fa-cog me-2"></i>
                            Gérer les notifications
                        </a>
                    </div>
                    
                    <div class="mb-4">
                        <h4 style="color: var(--gray-700); margin-bottom: 16px;">
                            <i class="fas fa-trash-alt me-2" style="color: var(--red-500);"></i>
                            Zone dangereuse
                        </h4>
                        <p style="color: var(--gray-600); margin-bottom: 20px;">
                            Actions irréversibles sur votre compte.
                        </p>
                        <a href="#" class="btn-outline-action" style="border-color: var(--red-500); color: var(--red-500);">
                            <i class="fas fa-user-times me-2"></i>
                            Supprimer mon compte
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="back-link">
            <a href="student_dashboard_definitif.php">
                <i class="fas fa-arrow-left me-1"></i>
                Retour au tableau de bord
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="container-fluid py-4 mt-5" style="background: var(--gray-900); color: var(--white);">
        <div class="container text-center">
            <p class="mb-0">
                <i class="fas fa-seedling me-2" style="color: var(--green-primary);"></i>
                Ferme Engnon © 2024 - Tous droits réservés
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
