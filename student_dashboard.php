<?php
// Tableau de bord étudiant
// session_start() déjà appelée dans index.php
require_once 'config/config.php';

// Vérifier si l'étudiant est connecté
if (!isset($_SESSION['student_logged_in']) || !$_SESSION['student_logged_in']) {
    header('Location: index.php?page=student-login');
    exit;
}

$student_data = $_SESSION['student_data'] ?? [];

// Données de démonstration pour les cours achetés
$purchased_courses = [
    [
        'id' => 1,
        'titre' => 'Élevage de poules biologiques',
        'type' => 'video',
        'categorie' => 'animal',
        'progression' => 75,
        'derniere_lecon' => 'Santé et prévention',
        'date_achat' => '2024-01-15',
        'certificat' => false,
        'duree_totale' => '4 heures',
        'duree_vue' => '3 heures',
        'image' => 'https://picsum.photos/seed/poules-bio/300/200.jpg'
    ],
    [
        'id' => 2,
        'titre' => 'Culture de tomates BIO',
        'type' => 'pdf',
        'categorie' => 'vegetal',
        'progression' => 100,
        'derniere_lecon' => 'Récolte et conservation',
        'date_achat' => '2024-01-10',
        'certificat' => true,
        'duree_totale' => '50 pages',
        'duree_vue' => '50 pages',
        'image' => 'https://picsum.photos/seed/tomates-bio/300/200.jpg'
    ]
];

// Statistiques de l'étudiant
$stats = [
    'courses_purchased' => count($purchased_courses),
    'courses_completed' => count(array_filter($purchased_courses, fn($c) => $c['progression'] === 100)),
    'certificates_earned' => count(array_filter($purchased_courses, fn($c) => $c['certificat'])),
    'total_study_time' => '7 heures',
    'average_progress' => array_sum(array_column($purchased_courses, 'progression')) / count($purchased_courses)
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <      <title>Mon Espace - <?php echo SITE_NAME; ?></title>
    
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
            --animal-color: #10b981;
            --vegetal-color: #f59e0b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary-color), #65a30d);
            color: white;
            padding: 2rem 0;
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
            background: url('https://picsum.photos/seed/student-dashboard/1920/400.jpg') center/cover;
            opacity: 0.1;
            z-index: 0;
        }
        
        .dashboard-content {
            position: relative;
            z-index: 1;
        }
        
        .welcome-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .welcome-info h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .welcome-info p {
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            backdrop-filter: blur(10px);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            backdrop-filter: blur(10px);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.25rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            font-size: 0.875rem;
            opacity: 0.9;
        }
        
        .content-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
        }
        
        .course-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.2s ease;
        }
        
        .course-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .course-header {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .course-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .course-info {
            flex: 1;
        }
        
        .course-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }
        
        .course-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        .course-meta span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .progress-section {
            margin-bottom: 1rem;
        }
        
        .progress-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .progress {
            height: 8px;
            border-radius: 4px;
            background: #e5e7eb;
        }
        
        .progress-bar {
            border-radius: 4px;
        }
        
        .course-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.5rem 1rem;
            font-weight: 600;
            border-radius: 8px;
        }
        
        .btn-primary:hover {
            background: #65a30d;
        }
        
        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
            border-radius: 8px;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-success {
            background: var(--success-color);
            border: none;
            border-radius: 8px;
        }
        
        .btn-success:hover {
            background: #059669;
        }
        
        .achievement-card {
            background: linear-gradient(135deg, #f8fafc, #e5e7eb);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .achievement-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: white;
        }
        
        .achievement-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }
        
        .achievement-description {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .sidebar {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            height: fit-content;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            color: #6b7280;
            transition: all 0.2s ease;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(132, 204, 22, 0.1);
            color: var(--primary-color);
        }
        
        .sidebar-menu a.active {
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .welcome-section {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .course-header {
                flex-direction: column;
            }
            
            .course-image {
                width: 100%;
                height: 200px;
            }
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
                        <a class="nav-link active" href="index.php?page=student-dashboard">Mon espace</a>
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
    
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="dashboard-content">
                <div class="welcome-section">
                    <div class="welcome-info">
                        <h1>Bonjour, <?php echo htmlspecialchars($student_data['full_name'] ?? 'Étudiant'); ?> !</h1>
                        <p>Bienvenue dans votre espace d'apprentissage</p>
                    </div>
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['courses_purchased']; ?></div>
                        <div class="stat-label">Cours achetés</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['courses_completed']; ?></div>
                        <div class="stat-label">Cours terminés</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['certificates_earned']; ?></div>
                        <div class="stat-label">Certificats obtenus</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_study_time']; ?></div>
                        <div class="stat-label">Temps d'étude</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container my-5">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Mes Cours -->
                <div class="content-section">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="fas fa-book me-2"></i>
                            Mes cours
                        </h3>
                        <a href="courses.php" class="btn btn-outline-primary">
                            <i class="fas fa-plus me-1"></i>
                            Découvrir plus de cours
                        </a>
                    </div>
                    
                    <?php if (!empty($purchased_courses)): ?>
                        <?php foreach ($purchased_courses as $course): ?>
                            <div class="course-card">
                                <div class="course-header">
                                    <img src="<?php echo $course['image']; ?>" alt="<?php echo $course['titre']; ?>" class="course-image">
                                    <div class="course-info">
                                        <h5 class="course-title"><?php echo htmlspecialchars($course['titre']); ?></h5>
                                        <div class="course-meta">
                                            <span>
                                                <i class="fas fa-<?php echo $course['type'] === 'video' ? 'video' : 'file-pdf'; ?>"></i>
                                                <?php echo $course['type'] === 'video' ? 'Vidéo' : 'PDF'; ?>
                                            </span>
                                            <span>
                                                <i class="fas fa-<?php echo $course['categorie'] === 'animal' ? 'horse' : 'seedling'; ?>"></i>
                                                <?php echo $course['categorie'] === 'animal' ? 'Animal' : 'Végétal'; ?>
                                            </span>
                                            <span>
                                                <i class="fas fa-calendar"></i>
                                                <?php echo date('d/m/Y', strtotime($course['date_achat'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="progress-section">
                                    <div class="progress-label">
                                        <span>Progression</span>
                                        <span><?php echo $course['progression']; ?>%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-<?php echo $course['progression'] === 100 ? 'success' : 'primary'; ?>" 
                                             style="width: <?php echo $course['progression']; ?>%"></div>
                                    </div>
                                    <small class="text-muted">
                                        Dernière leçon : <?php echo htmlspecialchars($course['derniere_lecon']); ?>
                                    </small>
                                </div>
                                
                                <div class="course-actions">
                                    <?php if ($course['progression'] < 100): ?>
                                        <a href="index.php?page=my-courses" class="btn btn-primary flex-grow-1">
                                            <i class="fas fa-play me-1"></i>
                                            Continuer
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-success" disabled>
                                            <i class="fas fa-check me-1"></i>
                                            Terminé
                                        </button>
                                    <?php endif; ?>
                                    
                                    <?php if ($course['certificat']): ?>
                                        <a href="#" class="btn btn-outline-primary">
                                            <i class="fas fa-download me-1"></i>
                                            Certificat
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="index.php?page=my-courses" class="btn btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>
                                        Voir
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                            <h4>Vous n'avez pas encore de cours</h4>
                            <p class="text-muted">Découvrez nos formations et commencez votre apprentissage.</p>
                            <a href="index.php?page=courses" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>
                                Explorer les cours
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Réalisations -->
                <div class="content-section">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="fas fa-trophy me-2"></i>
                            Mes réalisations
                        </h3>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="achievement-card">
                                <div class="achievement-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <h6 class="achievement-title">Premier cours</h6>
                                <p class="achievement-description">Acheté votre première formation</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="achievement-card">
                                <div class="achievement-icon">
                                    <i class="fas fa-fire"></i>
                                </div>
                                <h6 class="achievement-title">Étudiant assidu</h6>
                                <p class="achievement-description">7 jours consécutifs d'étude</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="achievement-card">
                                <div class="achievement-icon">
                                    <i class="fas fa-medal"></i>
                                </div>
                                <h6 class="achievement-title">Certifié</h6>
                                <p class="achievement-description">Obtenu votre premier certificat</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar">
                    <h5 class="mb-3">
                        <i class="fas fa-compass me-2"></i>
                        Navigation rapide
                    </h5>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="student_dashboard.php" class="active">
                                <i class="fas fa-home"></i>
                                Tableau de bord
                            </a>
                        </li>
                        <li>
                            <a href="my_courses.php">
                                <i class="fas fa-book"></i>
                                Mes cours
                            </a>
                        </li>
                        <li>
                            <a href="my_certificates.php">
                                <i class="fas fa-certificate"></i>
                                Mes certificats
                            </a>
                        </li>
                        <li>
                            <a href="student_profile.php">
                                <i class="fas fa-user"></i>
                                Mon profil
                            </a>
                        </li>
                        <li>
                            <a href="student_settings.php">
                                <i class="fas fa-cog"></i>
                                Paramètres
                            </a>
                        </li>
                        <li>
                            <a href="help.php">
                                <i class="fas fa-question-circle"></i>
                                Aide
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Recommandations -->
                <div class="sidebar mt-4">
                    <h5 class="mb-3">
                        <i class="fas fa-lightbulb me-2"></i>
                        Recommandé pour vous
                    </h5>
                    <div class="mb-3">
                        <h6 class="text-primary">Permaculture avancée</h6>
                        <p class="text-muted small">Basé sur vos intérêts</p>
                        <a href="course_detail.php?id=4" class="btn btn-sm btn-outline-primary">
                            Voir le cours
                        </a>
                    </div>
                    <div>
                        <h6 class="text-primary">Santé des animaux</h6>
                        <p class="text-muted small">Populaire chez les étudiants</p>
                        <a href="course_detail.php?id=3" class="btn btn-sm btn-outline-primary">
                            Voir le cours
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
</body>
</html>
