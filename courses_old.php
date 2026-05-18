<?php
// Page catalogue des cours en ligne - Architecture unifiée
// session_start() déjà appelée dans index.php
require_once 'config/config.php';

// Données de démonstration pour les cours
$courses = [
    [
        'id' => 1,
        'titre' => 'Élevage de poules biologiques',
        'description' => 'Formation complète sur l\'élevage de poules en agriculture biologique, de l\'alimentation à la production d\'œufs.',
        'categorie' => 'animal',
        'type' => 'video',
        'prix' => 15000,
        'duree' => '4 heures',
        'niveau' => 'débutant',
        'statut' => 'publie',
        'vues' => 245,
        'achats' => 89,
        'note_moyenne' => 4.8,
        'nombre_avis' => 23,
        'created_at' => '2024-01-15 10:30:00',
        'instructeur' => 'Dr. Jean Koffi',
        'image_couverture' => 'https://picsum.photos/seed/poules-bio/400/300.jpg',
        'modules' => [
            'Introduction à l\'élevage biologique',
            'Alimentation et nutrition',
            'Logement et environnement',
            'Santé et prévention',
            'Production et commercialisation'
        ],
        'objectifs' => [
            'Maîtriser les techniques d\'élevage biologique',
            'Optimiser la production d\'œufs',
            'Assurer la santé du troupeau',
            'Comprendre les normes de certification'
        ]
    ],
    [
        'id' => 2,
        'titre' => 'Culture de tomates BIO',
        'description' => 'Apprenez les techniques modernes de culture de tomates en agriculture biologique, du semis à la récolte.',
        'categorie' => 'vegetal',
        'type' => 'pdf',
        'prix' => 12000,
        'duree' => '50 pages',
        'niveau' => 'intermédiaire',
        'statut' => 'publie',
        'vues' => 189,
        'achats' => 67,
        'note_moyenne' => 4.6,
        'nombre_avis' => 18,
        'created_at' => '2024-01-20 14:15:00',
        'instructeur' => 'Marie Sossou',
        'image_couverture' => 'https://picsum.photos/seed/tomates-bio/400/300.jpg',
        'modules' => [
            'Préparation du sol',
            'Choix des variétés',
            'Plantation et entretien',
            'Lutte biologique contre les ravageurs',
            'Récolte et conservation'
        ],
        'objectifs' => [
            'Produire des tomates de qualité supérieure',
            'Maîtriser les techniques de culture BIO',
            'Optimiser le rendement',
            'Prévenir les maladies courantes'
        ]
    ],
    [
        'id' => 3,
        'titre' => 'Santé animale et prévention',
        'description' => 'Cours vidéo sur la santé des animaux d\'élevage, la prévention des maladies et les traitements naturels.',
        'categorie' => 'animal',
        'type' => 'video',
        'prix' => 18000,
        'duree' => '6 heures',
        'niveau' => 'avancé',
        'statut' => 'publie',
        'vues' => 156,
        'achats' => 45,
        'note_moyenne' => 4.9,
        'nombre_avis' => 12,
        'created_at' => '2024-01-25 09:45:00',
        'instructeur' => 'Dr. Paul Aho',
        'image_couverture' => 'https://picsum.photos/seed/sante-animale/400/300.jpg',
        'modules' => [
            'Introduction à la santé animale',
            'Anatomie et physiologie',
            'Maladies courantes et symptômes',
            'Méthodes de prévention',
            'Traitements naturels et alternatifs'
        ],
        'objectifs' => [
            'Identifier rapidement les symptômes',
            'Mettre en place des mesures préventives',
            'Utiliser des traitements naturels',
            'Assurer le bien-être animal'
        ]
    ],
    [
        'id' => 4,
        'titre' => 'Maraîchage urbain',
        'description' => 'Guide complet pour démarrer un maraîchage en milieu urbain, même avec peu d\'espace disponible.',
        'categorie' => 'vegetal',
        'type' => 'pdf',
        'prix' => 10000,
        'duree' => '80 pages',
        'niveau' => 'débutant',
        'statut' => 'publie',
        'vues' => 134,
        'achats' => 52,
        'note_moyenne' => 4.7,
        'nombre_avis' => 15,
        'created_at' => '2024-02-01 11:20:00',
        'instructeur' => 'Koffi Yao',
        'image_couverture' => 'https://picsum.photos/seed/maraichage-urbain/400/300.jpg',
        'modules' => [
            'Planification de l\'espace',
            'Choix des cultures adaptées',
            'Techniques de culture en conteneurs',
            'Gestion de l\'eau et fertilisation',
            'Récolte et commercialisation locale'
        ],
        'objectifs' => [
            'Optimiser les petits espaces',
            'Choisir les bonnes variétés',
            'Maîtriser la culture en conteneurs',
            'Développer un projet rentable'
        ]
    ],
    [
        'id' => 5,
        'titre' => 'Apiculture moderne',
        'description' => 'Formation complète sur l\'apiculture moderne, de l\'installation du rucher à la récolte du miel.',
        'categorie' => 'animal',
        'type' => 'video',
        'prix' => 22000,
        'duree' => '8 heures',
        'niveau' => 'intermédiaire',
        'statut' => 'publie',
        'vues' => 201,
        'achats' => 78,
        'note_moyenne' => 4.8,
        'nombre_avis' => 21,
        'created_at' => '2024-02-05 16:30:00',
        'instructeur' => 'Dr. Kouadio Yapo',
        'image_couverture' => 'https://picsum.photos/seed/apiculture/400/300.jpg',
        'modules' => [
            'Introduction à l\'apiculture',
            'Matériel et équipement',
            'Installation du rucher',
            'Gestion des colonies',
            'Récolte et traitement du miel'
        ],
        'objectifs' => [
            'Installer un rucher fonctionnel',
            'Gérer efficacement les colonies',
            'Produire du miel de qualité',
            'Développer une activité apicole'
        ]
    ]
];

// Filtrage
$categorie_filtre = $_GET['categorie'] ?? 'all';
$type_filtre = $_GET['type'] ?? 'all';
$search = $_GET['search'] ?? '';

$courses_filtrees = $courses;

if ($categorie_filtre !== 'all') {
    $courses_filtrees = array_filter($courses_filtrees, function($course) use ($categorie_filtre) {
        return $course['categorie'] === $categorie_filtre;
    });
}

if ($type_filtre !== 'all') {
    $courses_filtrees = array_filter($courses_filtrees, function($course) use ($type_filtre) {
        return $course['type'] === $type_filtre;
    });
}

if (!empty($search)) {
    $courses_filtrees = array_filter($courses_filtrees, function($course) use ($search) {
        return stripos($course['titre'], $search) !== false || 
               stripos($course['description'], $search) !== false;
    });
}

// Variable pour contrôler l'affichage (pour éviter double inclusion)
$display_content = true;

// Afficher le contenu seulement si pas déjà affiché
if ($display_content && !defined('COURSES_CONTENT_DISPLAYED')) {
    define('COURSES_CONTENT_DISPLAYED', true);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formations en Ligne - <?php echo SITE_NAME; ?></title>
    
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
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #84cc16, #65a30d);
            color: white;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://picsum.photos/seed/farming/1920/600.jpg') center/cover;
            opacity: 0.2;
            z-index: 0;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .stats-bar {
            background: white;
            padding: 2rem 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .filter-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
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
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent, rgba(0,0,0,0.7));
            display: flex;
            align-items: flex-end;
            padding: 1rem;
        }
        
        .course-type-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }
        
        .course-type-badge.video {
            background: rgba(59, 130, 246, 0.9);
            color: white;
        }
        
        .course-type-badge.pdf {
            background: rgba(239, 68, 68, 0.9);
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
            margin-bottom: 0.5rem;
            color: #1f2937;
        }
        
        .course-description {
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            line-height: 1.5;
            flex: 1;
        }
        
        .course-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        .course-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .stars {
            color: #fbbf24;
        }
        
        .rating-text {
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        .course-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .category-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .category-badge.animal {
            background: rgba(16, 185, 129, 0.1);
            color: var(--animal-color);
        }
        
        .category-badge.vegetal {
            background: rgba(245, 158, 11, 0.1);
            color: var(--vegetal-color);
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background: #65a30d;
            transform: translateY(-1px);
        }
        
        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding-left: 3rem;
        }
        
        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }
        
        .feature-section {
            background: white;
            padding: 4rem 0;
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(132, 204, 22, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .course-meta {
                flex-direction: column;
                gap: 0.5rem;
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
                        <a class="nav-link active" href="index.php?page=courses">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=a-propos">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=contact">Contact</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>
                            Mon compte
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?page=student-login">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Se connecter
                            </a></li>
                            <li><a class="dropdown-item" href="index.php?page=student-register">
                                <i class="fas fa-user-plus me-2"></i>
                                Créer un compte
                            </a></li>
                            <li><a class="dropdown-item" href="index.php?page=student-dashboard">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Mes cours
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="admin/index.php">
                                <i class="fas fa-cog me-2"></i>
                                Administration
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="hero-title">Formations en Ligne</h1>
                <p class="hero-subtitle">Apprenez l'élevage et l'agriculture biologique avec nos experts</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="#courses" class="btn btn-light btn-lg">
                        <i class="fas fa-play me-2"></i>
                        Explorer les cours
                    </a>
                    <a href="#features" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-info-circle me-2"></i>
                        En savoir plus
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Stats Bar -->
    <section class="stats-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo count($courses); ?></div>
                        <div class="stat-label">Cours disponibles</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo array_sum(array_column($courses, 'achats')); ?></div>
                        <div class="stat-label">Étudiants satisfaits</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo array_sum(array_column($courses, 'vues')); ?></div>
                        <div class="stat-label">Vues totales</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">4.7<span style="font-size: 1.5rem;">/5</span></div>
                        <div class="stat-label">Note moyenne</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Filter Section -->
    <section id="courses" class="container my-5">
        <div class="filter-section">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control" placeholder="Rechercher un cours..." id="searchInput">
                    </div>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="categoryFilter">
                        <option value="">Toutes catégories</option>
                        <option value="animal" <?php echo $category_filter === 'animal' ? 'selected' : ''; ?>>Secteur Animal</option>
                        <option value="vegetal" <?php echo $category_filter === 'vegetal' ? 'selected' : ''; ?>>Secteur Végétal</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="typeFilter">
                        <option value="">Tous les types</option>
                        <option value="video" <?php echo $type_filter === 'video' ? 'selected' : ''; ?>>Vidéos</option>
                        <option value="pdf" <?php echo $type_filter === 'pdf' ? 'selected' : ''; ?>>PDF</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="levelFilter">
                        <option value="">Tous niveaux</option>
                        <option value="debutant">Débutant</option>
                        <option value="intermédiaire">Intermédiaire</option>
                        <option value="avancé">Avancé</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-primary w-100" onclick="applyFilters()">
                        <i class="fas fa-filter me-2"></i>
                        Filtrer
                    </button>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Courses Grid -->
    <section class="container mb-5">
        <div class="row g-4">
            <?php if (!empty($filtered_courses)): ?>
                <?php foreach ($filtered_courses as $course): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="course-card">
                            <div class="course-image" style="background-image: url('<?php echo $course['image_couverture']; ?>');">
                                <div class="course-type-badge <?php echo $course['type']; ?>">
                                    <i class="fas fa-<?php echo $course['type'] === 'video' ? 'video' : 'file-pdf'; ?> me-1"></i>
                                    <?php echo strtoupper($course['type']); ?>
                                </div>
                                <div class="course-overlay">
                                    <span class="category-badge <?php echo $course['categorie']; ?>">
                                        <?php echo $course['categorie'] === 'animal' ? 'Animal' : 'Végétal'; ?>
                                    </span>
                                </div>
                            </div>
                            <div class="course-body">
                                <h6 class="course-title"><?php echo htmlspecialchars($course['titre']); ?></h6>
                                <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>
                                
                                <div class="course-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span><?php echo $course['duree']; ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-signal"></i>
                                        <span><?php echo ucfirst($course['niveau']); ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-user-tie"></i>
                                        <span><?php echo htmlspecialchars($course['instructeur']); ?></span>
                                    </div>
                                </div>
                                
                                <div class="course-rating">
                                    <div class="stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?php echo $i <= $course['note_moyenne'] ? '' : 'text-muted'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="rating-text"><?php echo $course['note_moyenne']; ?>/5 (<?php echo $course['nombre_avis']; ?> avis)</span>
                                </div>
                                
                                <div class="course-price">
                                    <?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <a href="index.php?page=payment&course_id=<?php echo $course['id']; ?>" class="btn btn-primary flex-grow-1">
                                        <i class="fas fa-shopping-cart me-1"></i>
                                        Acheter
                                    </a>
                                    <a href="index.php?page=payment&course_id=<?php echo $course['id']; ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-info-circle"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-4x text-muted mb-3"></i>
                        <h4>Aucun cours trouvé</h4>
                        <p class="text-muted">Essayez de modifier vos filtres ou votre recherche.</p>
                        <button class="btn btn-primary" onclick="clearFilters()">
                            <i class="fas fa-times me-2"></i>
                            Effacer les filtres
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Features Section -->
    <section id="features" class="feature-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Pourquoi choisir nos formations ?</h2>
                <p class="lead text-muted">Apprenez avec des experts et transformez vos connaissances en compétences pratiques</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h5>Experts locaux</h5>
                        <p class="text-muted">Formations conçues par des professionnels du secteur agricole béninois</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h5>Certificat reconnu</h5>
                        <p class="text-muted">Obtenez un certificat à la fin de chaque formation validée</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h5>Accès illimité</h5>
                        <p class="text-muted">Consultez vos formations à vie sur tous vos appareils</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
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
            const level = document.getElementById('levelFilter').value;
            const search = document.getElementById('searchInput').value;
            
            const params = new URLSearchParams();
            if (category) params.append('category', category);
            if (type) params.append('type', type);
            if (level) params.append('level', level);
            if (search) params.append('search', search);
            
            window.location.href = 'courses.php?' + params.toString();
        }
        
        function clearFilters() {
            window.location.href = 'courses.php';
        }
        
        // Recherche en temps réel
        document.getElementById('searchInput')?.addEventListener('input', function(e) {
            if (e.target.value.length > 2 || e.target.value.length === 0) {
                clearTimeout(window.searchTimeout);
                window.searchTimeout = setTimeout(() => {
                    applyFilters();
                }, 500);
            }
        });
        
        // Auto-apply filters on change
        ['categoryFilter', 'typeFilter', 'levelFilter'].forEach(id => {
            document.getElementById(id)?.addEventListener('change', applyFilters);
        });
    </script>
</body>
</html>
