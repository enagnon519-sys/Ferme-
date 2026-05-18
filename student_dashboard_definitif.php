<?php
// DASHBOARD ÉTUDIANT DÉFINITIF - SOLUTION COMPLÈTE
session_start();

// Vérification stricte de la connexion
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: login_definitif.php');
    exit;
}

// Récupérer les données de l'étudiant
$student_data = $_SESSION['student_data'] ?? [];

// Traitement de la déconnexion
if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    session_destroy();
    header('Location: login_definitif.php');
    exit;
}

// Mettre à jour la dernière activité
$_SESSION['student_data']['last_activity'] = date('Y-m-d H:i:s');

// Données de démonstration pour le dashboard
$courses_data = [
    [
        'id' => 1,
        'title' => 'Élevage de poules BIO',
        'description' => 'Formation complète sur l\'élevage biologique moderne',
        'icon' => 'fas fa-egg',
        'progress' => 75,
        'status' => 'active',
        'duration' => '12h',
        'certificate' => false
    ],
    [
        'id' => 2,
        'title' => 'Culture de tomates',
        'description' => 'Techniques modernes de culture hydroponique',
        'icon' => 'fas fa-carrot',
        'progress' => 100,
        'status' => 'completed',
        'duration' => '8h',
        'certificate' => true
    ],
    [
        'id' => 3,
        'title' => 'Santé animale',
        'description' => 'Prévention et traitements vétérinaires',
        'icon' => 'fas fa-heartbeat',
        'progress' => 30,
        'status' => 'active',
        'duration' => '15h',
        'certificate' => false
    ]
];

$stats = [
    'total_courses' => count($courses_data),
    'completed_courses' => count(array_filter($courses_data, fn($c) => $c['progress'] === 100)),
    'certificates' => count(array_filter($courses_data, fn($c) => $c['certificate'])),
    'total_hours' => array_sum(array_column($courses_data, 'duration'))
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Ferme Engnon</title>
    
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
        
        .user-info {
            text-align: right;
        }
        
        .user-name {
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            font-size: 1rem;
        }
        
        .user-email {
            color: var(--gray-500);
            margin: 0;
            font-size: 0.85rem;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            color: var(--white);
            padding: 60px 0;
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .dashboard-content {
            position: relative;
            z-index: 1;
        }
        
        .welcome-title {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 16px;
        }
        
        .welcome-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 32px;
        }
        
        .stats-container {
            background: var(--white);
            border-radius: 20px;
            padding: 40px;
            margin-top: -40px;
            position: relative;
            z-index: 2;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card {
            background: var(--white);
            border: 2px solid var(--gray-100);
            border-radius: 16px;
            padding: 32px;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(132, 204, 22, 0.15);
            border-color: var(--green-primary-light);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 900;
            color: var(--green-primary);
            margin-bottom: 12px;
            line-height: 1;
        }
        
        .stat-label {
            color: var(--gray-600);
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .section-container {
            background: var(--white);
            border-radius: 20px;
            padding: 40px;
            margin: 40px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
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
        
        .course-card {
            background: var(--white);
            border: 2px solid var(--gray-100);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
            border-color: var(--green-primary-light);
        }
        
        .course-header {
            height: 120px;
            background: linear-gradient(135deg, var(--green-primary), var(--green-emerald));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 3rem;
        }
        
        .course-body {
            padding: 24px;
        }
        
        .course-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 12px;
        }
        
        .course-description {
            color: var(--gray-600);
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .progress-container {
            margin-bottom: 20px;
        }
        
        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: var(--gray-600);
        }
        
        .progress {
            height: 8px;
            background: var(--gray-200);
            border-radius: 4px;
            overflow: hidden;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--green-primary), var(--green-emerald));
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        .btn-action {
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            color: var(--white);
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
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
            padding: 12px 24px;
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
        
        .badge-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-active {
            background: rgba(34, 197, 94, 0.1);
            color: var(--green-emerald);
        }
        
        .badge-completed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--green-emerald);
        }
        
        .actions-container {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 32px;
        }
        
        .alert-success {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(16, 185, 129, 0.05));
            border: 2px solid var(--green-emerald);
            color: var(--green-emerald);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 32px;
        }
        
        @media (max-width: 768px) {
            .welcome-title {
                font-size: 2rem;
            }
            
            .stats-container {
                padding: 24px;
                margin-top: -20px;
            }
            
            .section-container {
                padding: 24px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .actions-container {
                flex-direction: column;
            }
            
            .btn-action, .btn-outline-action {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php?page=accueil" class="navbar-brand">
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

    <!-- Header -->
    <section class="dashboard-header">
        <div class="container">
            <div class="dashboard-content">
                <h1 class="welcome-title">
                    Bonjour <?php echo htmlspecialchars($student_data['full_name'] ?? 'Étudiant'); ?> !
                </h1>
                <p class="welcome-subtitle">
                    Bienvenue dans votre espace d'apprentissage
                </p>
            </div>
        </div>
    </section>

    <!-- Statistiques -->
    <section class="container">
        <div class="stats-container">
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['total_courses']; ?></div>
                        <div class="stat-label">Cours achetés</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['completed_courses']; ?></div>
                        <div class="stat-label">Cours terminés</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['certificates']; ?></div>
                        <div class="stat-label">Certificats</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['total_hours']; ?>h</div>
                        <div class="stat-label">Temps d'étude</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Message de succès -->
    <?php if (isset($_SESSION['success'])): ?>
        <section class="container">
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo htmlspecialchars($_SESSION['success']); ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        </section>
    <?php endif; ?>

    <!-- Mes cours -->
    <section class="container">
        <div class="section-container">
            <h2 class="section-title">Mes cours</h2>
            <div class="row">
                <?php foreach ($courses_data as $course): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-header">
                            <i class="<?php echo $course['icon']; ?>"></i>
                        </div>
                        <div class="course-body">
                            <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge badge-<?php echo $course['status']; ?>">
                                    <?php echo $course['status'] === 'completed' ? 'Terminé' : 'En cours'; ?>
                                </span>
                                <small class="text-muted"><?php echo $course['duration']; ?></small>
                            </div>
                            
                            <div class="progress-container">
                                <div class="progress-label">
                                    <span>Progression</span>
                                    <strong><?php echo $course['progress']; ?>%</strong>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" style="width: <?php echo $course['progress']; ?>%"></div>
                                </div>
                            </div>
                            
                            <?php if ($course['status'] === 'completed' && $course['certificate']): ?>
                                <a href="#" class="btn-action">
                                    <i class="fas fa-certificate me-2"></i>
                                    Télécharger certificat
                                </a>
                            <?php else: ?>
                                <a href="#" class="btn-action">
                                    <i class="fas fa-play me-2"></i>
                                    Continuer
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Actions rapides -->
    <section class="container">
        <div class="section-container">
            <h2 class="section-title">Actions rapides</h2>
            <div class="actions-container">
                <a href="index.php?page=courses" class="btn-action">
                    <i class="fas fa-book me-2"></i>
                    Explorer plus de cours
                </a>
                <a href="#" class="btn-outline-action">
                    <i class="fas fa-user me-2"></i>
                    Mon profil
                </a>
                <a href="#" class="btn-outline-action">
                    <i class="fas fa-cog me-2"></i>
                    Paramètres
                </a>
                <a href="?logout=1" class="btn-outline-action">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Se déconnecter
                </a>
            </div>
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
