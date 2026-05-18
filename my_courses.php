<?php
// Page "Mes cours" pour les étudiants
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
        'description' => 'Formation complète sur l\'élevage de poules en agriculture biologique',
        'type' => 'video',
        'categorie' => 'animal',
        'progression' => 75,
        'derniere_lecon' => 'Santé et prévention',
        'date_achat' => '2024-01-15',
        'certificat' => false,
        'duree_totale' => '4 heures',
        'duree_vue' => '3 heures',
        'image' => 'https://picsum.photos/seed/poules-bio/400/300.jpg',
        'instructeur' => 'Dr. Jean Koffi',
        'note' => 4.8,
        'modules' => [
            ['titre' => 'Introduction à l\'élevage biologique', 'duree' => '30 min', 'vu' => true],
            ['titre' => 'Alimentation et nutrition', 'duree' => '45 min', 'vu' => true],
            ['titre' => 'Logement et environnement', 'duree' => '40 min', 'vu' => true],
            ['titre' => 'Santé et prévention', 'duree' => '50 min', 'vu' => false],
            ['titre' => 'Production et commercialisation', 'duree' => '35 min', 'vu' => false]
        ]
    ],
    [
        'id' => 2,
        'titre' => 'Culture de tomates BIO',
        'description' => 'PDF détaillé sur la culture de tomates biologiques',
        'type' => 'pdf',
        'categorie' => 'vegetal',
        'progression' => 100,
        'derniere_lecon' => 'Récolte et conservation',
        'date_achat' => '2024-01-10',
        'certificat' => true,
        'duree_totale' => '50 pages',
        'duree_vue' => '50 pages',
        'image' => 'https://picsum.photos/seed/tomates-bio/400/300.jpg',
        'instructeur' => 'Marie Sossou',
        'note' => 4.6,
        'modules' => [
            ['titre' => 'Préparation du sol', 'pages' => '10', 'vu' => true],
            ['titre' => 'Choix des variétés', 'pages' => '8', 'vu' => true],
            ['titre' => 'Plantation et entretien', 'pages' => '15', 'vu' => true],
            ['titre' => 'Lutte biologique', 'pages' => '12', 'vu' => true],
            ['titre' => 'Récolte et conservation', 'pages' => '5', 'vu' => true]
        ]
    ],
    [
        'id' => 3,
        'titre' => 'Santé animale et prévention',
        'description' => 'Cours vidéo sur la santé des animaux d\'élevage',
        'type' => 'video',
        'categorie' => 'animal',
        'progression' => 30,
        'derniere_lecon' => 'Anatomie et physiologie',
        'date_achat' => '2024-01-20',
        'certificat' => false,
        'duree_totale' => '6 heures',
        'duree_vue' => '2 heures',
        'image' => 'https://picsum.photos/seed/sante-animale/400/300.jpg',
        'instructeur' => 'Dr. Paul Aho',
        'note' => 4.9,
        'modules' => [
            ['titre' => 'Introduction à la santé animale', 'duree' => '20 min', 'vu' => true],
            ['titre' => 'Anatomie et physiologie', 'duree' => '60 min', 'vu' => false],
            ['titre' => 'Maladies courantes', 'duree' => '45 min', 'vu' => false],
            ['titre' => 'Médecine naturelle', 'duree' => '40 min', 'vu' => false],
            ['titre' => 'Vaccination et prévention', 'duree' => '30 min', 'vu' => false]
        ]
    ]
];

// Filtres
$category_filter = $_GET['category'] ?? '';
$type_filter = $_GET['type'] ?? '';
$status_filter = $_GET['status'] ?? '';

// Filtrer les cours
$filtered_courses = $purchased_courses;
if ($category_filter) {
    $filtered_courses = array_filter($filtered_courses, fn($c) => $c['categorie'] === $category_filter);
}
if ($type_filter) {
    $filtered_courses = array_filter($filtered_courses, fn($c) => $c['type'] === $type_filter);
}
if ($status_filter) {
    if ($status_filter === 'completed') {
        $filtered_courses = array_filter($filtered_courses, fn($c) => $c['progression'] === 100);
    } elseif ($status_filter === 'in_progress') {
        $filtered_courses = array_filter($filtered_courses, fn($c) => $c['progression'] > 0 && $c['progression'] < 100);
    } elseif ($status_filter === 'not_started') {
        $filtered_courses = array_filter($filtered_courses, fn($c) => $c['progression'] === 0);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Cours - <?php echo SITE_NAME; ?></title>
    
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
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color), #65a30d);
            color: white;
            padding: 3rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://picsum.photos/seed/my-courses/1920/400.jpg') center/cover;
            opacity: 0.1;
            z-index: 0;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
        }
        
        .header-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .header-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .stats-row {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .stat-item {
            text-align: center;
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
        
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }
        
        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .course-image {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .course-overlay {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: flex;
            gap: 0.5rem;
        }
        
        .course-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }
        
        .course-badge.type {
            background: rgba(59, 130, 246, 0.9);
            color: white;
        }
        
        .course-badge.category {
            background: rgba(16, 185, 129, 0.9);
            color: white;
        }
        
        .course-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .course-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }
        
        .course-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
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
            font-weight: 500;
        }
        
        .progress {
            height: 8px;
            border-radius: 4px;
            background: #e5e7eb;
        }
        
        .progress-bar {
            border-radius: 4px;
        }
        
        .course-modules {
            margin-bottom: 1rem;
        }
        
        .module-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f3f4f6;
            font-size: 0.875rem;
        }
        
        .module-item:last-child {
            border-bottom: none;
        }
        
        .module-title {
            color: #374151;
        }
        
        .module-info {
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .module-status {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }
        
        .module-status.completed {
            background: var(--success-color);
            color: white;
        }
        
        .module-status.pending {
            background: #e5e7eb;
            color: #6b7280;
        }
        
        .course-actions {
            margin-top: auto;
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
            flex: 1;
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
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }
        
        .empty-state h4 {
            color: #6b7280;
            margin-bottom: 1rem;
        }
        
        .empty-state p {
            color: #9ca3af;
            margin-bottom: 2rem;
        }
        
        @media (max-width: 768px) {
            .course-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-row {
                flex-direction: column;
                gap: 1rem;
            }
            
            .header-title {
                font-size: 2rem;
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
    
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="header-content">
                <h1 class="header-title">Mes Cours</h1>
                <p class="header-subtitle">Suivez votre progression et accédez à vos formations</p>
                
                <div class="stats-row">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo count($purchased_courses); ?></div>
                        <div class="stat-label">Cours achetés</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo count(array_filter($purchased_courses, fn($c) => $c['progression'] === 100)); ?></div>
                        <div class="stat-label">Cours terminés</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo round(array_sum(array_column($purchased_courses, 'progression')) / count($purchased_courses)); ?>%</div>
                        <div class="stat-label">Progression moyenne</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo count(array_filter($purchased_courses, fn($c) => $c['certificat'])); ?></div>
                        <div class="stat-label">Certificats obtenus</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container my-5">
        <!-- Filters -->
        <div class="filter-section">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <label class="form-label">Catégorie</label>
                    <select class="form-select" id="categoryFilter" onchange="applyFilters()">
                        <option value="">Toutes les catégories</option>
                        <option value="animal" <?php echo $category_filter === 'animal' ? 'selected' : ''; ?>>Animal</option>
                        <option value="vegetal" <?php echo $category_filter === 'vegetal' ? 'selected' : ''; ?>>Végétal</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select class="form-select" id="typeFilter" onchange="applyFilters()">
                        <option value="">Tous les types</option>
                        <option value="video" <?php echo $type_filter === 'video' ? 'selected' : ''; ?>>Vidéo</option>
                        <option value="pdf" <?php echo $type_filter === 'pdf' ? 'selected' : ''; ?>>PDF</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select class="form-select" id="statusFilter" onchange="applyFilters()">
                        <option value="">Tous les statuts</option>
                        <option value="not_started" <?php echo $status_filter === 'not_started' ? 'selected' : ''; ?>>Non commencé</option>
                        <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>En cours</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Terminé</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-outline-primary w-100" onclick="clearFilters()">
                        <i class="fas fa-times me-2"></i>
                        Effacer les filtres
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Courses Grid -->
        <?php if (!empty($filtered_courses)): ?>
            <div class="course-grid">
                <?php foreach ($filtered_courses as $course): ?>
                    <div class="course-card">
                        <div class="course-image" style="background-image: url('<?php echo $course['image']; ?>');">
                            <div class="course-overlay">
                                <span class="course-badge type">
                                    <i class="fas fa-<?php echo $course['type'] === 'video' ? 'video' : 'file-pdf'; ?> me-1"></i>
                                    <?php echo $course['type'] === 'video' ? 'Vidéo' : 'PDF'; ?>
                                </span>
                                <span class="course-badge category">
                                    <?php echo $course['categorie'] === 'animal' ? 'Animal' : 'Végétal'; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="course-body">
                            <h5 class="course-title"><?php echo htmlspecialchars($course['titre']); ?></h5>
                            
                            <div class="course-meta">
                                <span>
                                    <i class="fas fa-user-tie"></i>
                                    <?php echo htmlspecialchars($course['instructeur']); ?>
                                </span>
                                <span>
                                    <i class="fas fa-clock"></i>
                                    <?php echo $course['duree_totale']; ?>
                                </span>
                                <span>
                                    <i class="fas fa-star"></i>
                                    <?php echo $course['note']; ?>
                                </span>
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
                            
                            <div class="course-modules">
                                <h6 class="text-muted small mb-2">Modules</h6>
                                <?php foreach (array_slice($course['modules'], 0, 3) as $module): ?>
                                    <div class="module-item">
                                        <span class="module-title"><?php echo htmlspecialchars($module['titre']); ?></span>
                                        <div class="module-info">
                                            <span><?php echo $module['duree'] ?? $module['pages'] . ' pages'; ?></span>
                                            <div class="module-status <?php echo $module['vu'] ? 'completed' : 'pending'; ?>">
                                                <i class="fas fa-<?php echo $module['vu'] ? 'check' : 'circle'; ?>"></i>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (count($course['modules']) > 3): ?>
                                    <small class="text-muted">+<?php echo count($course['modules']) - 3; ?> autres modules</small>
                                <?php endif; ?>
                            </div>
                            
                            <div class="course-actions">
                                <?php if ($course['progression'] < 100): ?>
                                    <a href="course_view.php?id=<?php echo $course['id']; ?>" class="btn btn-primary">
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
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h4>Aucun cours trouvé</h4>
                <p>Essayez de modifier vos filtres ou découvrez nos nouvelles formations.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="courses.php" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>
                        Explorer les cours
                    </a>
                    <button class="btn btn-outline-primary" onclick="clearFilters()">
                        <i class="fas fa-times me-2"></i>
                        Effacer les filtres
                    </button>
                </div>
            </div>
        <?php endif; ?>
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
        function applyFilters() {
            const category = document.getElementById('categoryFilter').value;
            const type = document.getElementById('typeFilter').value;
            const status = document.getElementById('statusFilter').value;
            
            const params = new URLSearchParams();
            if (category) params.append('category', category);
            if (type) params.append('type', type);
            if (status) params.append('status', status);
            
            window.location.href = 'my_courses.php?' + params.toString();
        }
        
        function clearFilters() {
            window.location.href = 'my_courses.php';
        }
    </script>
</body>
</html>
