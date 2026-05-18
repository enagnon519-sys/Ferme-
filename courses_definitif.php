<?php
// COURS DÉFINITIF - SYSTÈME E-LEARNING COMPLET
session_start();

// Données de démonstration pour les cours
$courses = [
    [
        'id' => 1,
        'title' => 'Élevage de poules BIO',
        'description' => 'Formation complète sur l\'élevage biologique moderne des poules, de l\'alimentation à la production.',
        'category' => 'Élevage',
        'price' => 25000,
        'duration' => '12h',
        'level' => 'Débutant',
        'image' => 'poules-bio',
        'instructor' => 'Dr. Marie Koffi',
        'rating' => 4.8,
        'students' => 234,
        'lessons' => 24,
        'certificate' => true,
        'featured' => true,
        'topics' => ['Alimentation BIO', 'Santé animale', 'Production', 'Commercialisation']
    ],
    [
        'id' => 2,
        'title' => 'Culture de tomates hydroponique',
        'description' => 'Apprenez les techniques modernes de culture hydroponique pour une production maximale.',
        'category' => 'Agriculture',
        'price' => 18000,
        'duration' => '8h',
        'level' => 'Intermédiaire',
        'image' => 'tomatoes-hydro',
        'instructor' => 'Prof. Paul Assaba',
        'rating' => 4.9,
        'students' => 189,
        'lessons' => 16,
        'certificate' => true,
        'featured' => true,
        'topics' => ['Systèmes hydroponiques', 'Nutrition', 'Éclairage', 'Récolte']
    ],
    [
        'id' => 3,
        'title' => 'Santé et bien-être animal',
        'description' => 'Maîtrisez les techniques vétérinaires essentielles pour le bien-être de vos animaux.',
        'category' => 'Santé',
        'price' => 35000,
        'duration' => '15h',
        'level' => 'Avancé',
        'image' => 'animal-health',
        'instructor' => 'Dr. Jean Boko',
        'rating' => 4.7,
        'students' => 156,
        'lessons' => 30,
        'certificate' => true,
        'featured' => false,
        'topics' => ['Prévention', 'Diagnostic', 'Traitements', 'Urgences']
    ],
    [
        'id' => 4,
        'title' => 'Gestion financière agricole',
        'description' => 'Optimisez la rentabilité de votre ferme avec une gestion financière efficace.',
        'category' => 'Gestion',
        'price' => 22000,
        'duration' => '10h',
        'level' => 'Intermédiaire',
        'image' => 'financial-management',
        'instructor' => 'Mme. Amina Traoré',
        'rating' => 4.6,
        'students' => 98,
        'lessons' => 20,
        'certificate' => true,
        'featured' => false,
        'topics' => ['Budget', 'Comptabilité', 'Investissements', 'Rentabilité']
    ],
    [
        'id' => 5,
        'title' => 'Irrigation intelligente',
        'description' => 'Systèmes d\'irrigation modernes pour une agriculture durable et productive.',
        'category' => 'Technologie',
        'price' => 28000,
        'duration' => '14h',
        'level' => 'Intermédiaire',
        'image' => 'smart-irrigation',
        'instructor' => 'Ing. Marc Kodjo',
        'rating' => 4.8,
        'students' => 145,
        'lessons' => 28,
        'certificate' => true,
        'featured' => true,
        'topics' => ['Goutte-à-goutte', 'Capteurs', 'Automatisation', 'Maintenance']
    ],
    [
        'id' => 6,
        'title' => 'Commercialisation des produits agricoles',
        'description' => 'Développez votre marché et optimisez la vente de vos produits agricoles.',
        'category' => 'Marketing',
        'price' => 15000,
        'duration' => '6h',
        'level' => 'Débutant',
        'image' => 'agricultural-marketing',
        'instructor' => 'M. Yves Sossou',
        'rating' => 4.5,
        'students' => 267,
        'lessons' => 12,
        'certificate' => false,
        'featured' => false,
        'topics' => ['Branding', 'Canaux de vente', 'Pricing', 'Relations clients']
    ]
];

// Catégories uniques
$categories = array_unique(array_column($courses, 'category'));

// Filtrage
$category_filter = $_GET['category'] ?? '';
$search_filter = $_GET['search'] ?? '';
$level_filter = $_GET['level'] ?? '';

$courses_filtered = $courses;

if ($category_filter) {
    $courses_filtered = array_filter($courses_filtered, fn($c) => $c['category'] === $category_filter);
}

if ($search_filter) {
    $courses_filtered = array_filter($courses_filtered, fn($c) => 
        stripos($c['title'], $search_filter) !== false || 
        stripos($c['description'], $search_filter) !== false
    );
}

if ($level_filter) {
    $courses_filtered = array_filter($courses_filtered, fn($c) => $c['level'] === $level_filter);
}

$is_student_logged_in = isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cours en Ligne - Ferme Engnon</title>
    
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
        
        .hero-section {
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            color: var(--white);
            padding: 80px 0;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 40px;
        }
        
        .search-section {
            background: var(--white);
            padding: 40px 0;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .filter-card {
            background: var(--white);
            border: 2px solid var(--gray-100);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 30px;
        }
        
        .filter-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .category-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .category-pill {
            background: var(--gray-100);
            color: var(--gray-700);
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .category-pill:hover {
            background: var(--green-primary-light);
            color: var(--green-primary-dark);
        }
        
        .category-pill.active {
            background: var(--green-primary);
            color: var(--white);
            border-color: var(--green-primary-dark);
        }
        
        .search-box {
            position: relative;
            margin-bottom: 30px;
        }
        
        .search-input {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid var(--gray-300);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            border-color: var(--green-primary);
            box-shadow: 0 0 0 4px rgba(132, 204, 22, 0.1);
            outline: none;
        }
        
        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 1.2rem;
        }
        
        .courses-section {
            padding: 60px 0;
        }
        
        .course-card {
            background: var(--white);
            border: 2px solid var(--gray-100);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
            border-color: var(--green-primary-light);
        }
        
        .course-image {
            height: 200px;
            background: linear-gradient(135deg, var(--green-primary), var(--green-emerald));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 3rem;
            position: relative;
        }
        
        .course-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            background: var(--white);
            color: var(--green-primary);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        
        .course-body {
            padding: 24px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .course-category {
            color: var(--green-primary);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
        
        .course-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 12px;
            line-height: 1.3;
        }
        
        .course-description {
            color: var(--gray-600);
            margin-bottom: 20px;
            line-height: 1.6;
            flex: 1;
        }
        
        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .course-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        
        .course-rating .stars {
            color: #fbbf24;
        }
        
        .course-duration {
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        
        .course-instructor {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 16px;
        }
        
        .course-topics {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .topic-tag {
            background: var(--gray-100);
            color: var(--gray-700);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .course-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid var(--gray-200);
        }
        
        .course-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--green-primary);
        }
        
        .btn-enroll {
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
        
        .btn-enroll:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(132, 204, 22, 0.3);
            color: var(--white);
        }
        
        .featured-courses {
            background: linear-gradient(135deg, rgba(132, 204, 22, 0.05), rgba(34, 197, 94, 0.02));
            padding: 60px 0;
            margin-bottom: 0;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 40px;
            text-align: center;
        }
        
        .stats-container {
            background: var(--white);
            border-radius: 20px;
            padding: 40px;
            margin: 40px auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            max-width: 1200px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 900;
            color: var(--green-primary);
            margin-bottom: 8px;
        }
        
        .stat-label {
            color: var(--gray-600);
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray-600);
        }
        
        .no-results i {
            font-size: 4rem;
            color: var(--gray-300);
            margin-bottom: 20px;
        }
        
        .no-results h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .course-footer {
                flex-direction: column;
                gap: 16px;
                align-items: stretch;
            }
            
            .btn-enroll {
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
            
            <div class="d-flex align-items-center gap-3">
                <?php if ($is_student_logged_in): ?>
                    <a href="student_dashboard_definitif.php" class="btn btn-outline-success">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        Dashboard
                    </a>
                <?php else: ?>
                    <a href="login_definitif.php" class="btn btn-success">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Connexion
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Cours en Ligne Excellence</h1>
                <p class="hero-subtitle">
                    Formations professionnelles en élevage moderne et agriculture durable
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#courses" class="btn btn-light btn-lg">
                        <i class="fas fa-book-open me-2"></i>
                        Explorer les cours
                    </a>
                    <a href="#search" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-search me-2"></i>
                        Rechercher
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistiques -->
    <section class="container">
        <div class="stats-container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">6</div>
                    <div class="stat-label">Cours disponibles</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1,189</div>
                    <div class="stat-label">Étudiants inscrits</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Taux de satisfaction</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4.7</div>
                    <div class="stat-label">Note moyenne</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Recherche -->
    <section class="search-section" id="search">
        <div class="container">
            <div class="filter-card">
                <h3 class="filter-title">
                    <i class="fas fa-filter"></i>
                    Filtrer les cours
                </h3>
                
                <!-- Recherche -->
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           class="search-input" 
                           placeholder="Rechercher un cours..." 
                           value="<?php echo htmlspecialchars($search_filter); ?>"
                           id="searchInput">
                </div>
                
                <!-- Catégories -->
                <div class="mb-3">
                    <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 16px;">Catégories</h4>
                    <div class="category-pills">
                        <a href="courses_definitif.php" class="category-pill <?php echo !$category_filter ? 'active' : ''; ?>">
                            Toutes
                        </a>
                        <?php foreach ($categories as $category): ?>
                            <a href="courses_definitif.php?category=<?php echo urlencode($category); ?>" 
                               class="category-pill <?php echo $category_filter === $category ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Niveau -->
                <div>
                    <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 16px;">Niveau</h4>
                    <div class="category-pills">
                        <a href="courses_definitif.php" class="category-pill <?php echo !$level_filter ? 'active' : ''; ?>">
                            Tous
                        </a>
                        <a href="courses_definitif.php?level=Débutant" 
                           class="category-pill <?php echo $level_filter === 'Débutant' ? 'active' : ''; ?>">
                            Débutant
                        </a>
                        <a href="courses_definitif.php?level=Intermédiaire" 
                           class="category-pill <?php echo $level_filter === 'Intermédiaire' ? 'active' : ''; ?>">
                            Intermédiaire
                        </a>
                        <a href="courses_definitif.php?level=Avancé" 
                           class="category-pill <?php echo $level_filter === 'Avancé' ? 'active' : ''; ?>">
                            Avancé
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cours en Vedette -->
    <section class="featured-courses">
        <div class="container">
            <h2 class="section-title">Cours en Vedette</h2>
            <div class="row">
                <?php 
                $featured_courses = array_filter($courses_filtered, fn($c) => $c['featured']);
                foreach (array_slice($featured_courses, 0, 3) as $course): 
                ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-graduation-cap"></i>
                            <span class="course-badge">VED</span>
                        </div>
                        <div class="course-body">
                            <div class="course-category"><?php echo htmlspecialchars($course['category']); ?></div>
                            <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>
                            
                            <div class="course-meta">
                                <div class="course-rating">
                                    <span class="stars">
                                        <?php echo str_repeat('★', floor($course['rating'])); ?>
                                    </span>
                                    <?php echo $course['rating']; ?>
                                </div>
                                <div class="course-duration">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo $course['duration']; ?>
                                </div>
                            </div>
                            
                            <div class="course-instructor">
                                <i class="fas fa-user-tie me-2"></i>
                                <?php echo htmlspecialchars($course['instructor']); ?>
                            </div>
                            
                            <div class="course-topics">
                                <?php foreach (array_slice($course['topics'], 0, 3) as $topic): ?>
                                    <span class="topic-tag"><?php echo htmlspecialchars($topic); ?></span>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="course-footer">
                                <div class="course-price">
                                    <?php echo number_format($course['price'], 0, '.', ' '); ?> FCFA
                                </div>
                                <?php if ($is_student_logged_in): ?>
                                    <a href="#" class="btn-enroll">
                                        <i class="fas fa-shopping-cart me-2"></i>
                                        S'inscrire
                                    </a>
                                <?php else: ?>
                                    <a href="login_definitif.php" class="btn-enroll">
                                        <i class="fas fa-sign-in-alt me-2"></i>
                                        Se connecter
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Tous les Cours -->
    <section class="courses-section" id="courses">
        <div class="container">
            <h2 class="section-title">Tous les Cours</h2>
            
            <?php if (empty($courses_filtered)): ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>Aucun cours trouvé</h3>
                    <p>Essayez de modifier vos filtres ou votre recherche.</p>
                    <a href="courses_definitif.php" class="btn btn-success mt-3">
                        <i class="fas fa-redo me-2"></i>
                        Réinitialiser les filtres
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($courses_filtered as $course): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="course-card">
                            <div class="course-image">
                                <i class="fas fa-book"></i>
                                <?php if ($course['certificate']): ?>
                                    <span class="course-badge">CERT</span>
                                <?php endif; ?>
                            </div>
                            <div class="course-body">
                                <div class="course-category"><?php echo htmlspecialchars($course['category']); ?></div>
                                <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                                <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>
                                
                                <div class="course-meta">
                                    <div class="course-rating">
                                        <span class="stars">
                                            <?php echo str_repeat('★', floor($course['rating'])); ?>
                                        </span>
                                        <?php echo $course['rating']; ?>
                                    </div>
                                    <div class="course-duration">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo $course['duration']; ?>
                                    </div>
                                </div>
                                
                                <div class="course-instructor">
                                    <i class="fas fa-user-tie me-2"></i>
                                    <?php echo htmlspecialchars($course['instructor']); ?>
                                </div>
                                
                                <div class="course-topics">
                                    <?php foreach (array_slice($course['topics'], 0, 3) as $topic): ?>
                                        <span class="topic-tag"><?php echo htmlspecialchars($topic); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="course-footer">
                                    <div class="course-price">
                                        <?php echo number_format($course['price'], 0, '.', ' '); ?> FCFA
                                    </div>
                                    <?php if ($is_student_logged_in): ?>
                                        <a href="#" class="btn-enroll">
                                            <i class="fas fa-shopping-cart me-2"></i>
                                            S'inscrire
                                        </a>
                                    <?php else: ?>
                                        <a href="login_definitif.php" class="btn-enroll">
                                            <i class="fas fa-sign-in-alt me-2"></i>
                                            Se connecter
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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
    <script>
        // Recherche en temps réel
        document.getElementById('searchInput').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchValue = this.value;
                const url = new URL(window.location);
                if (searchValue) {
                    url.searchParams.set('search', searchValue);
                } else {
                    url.searchParams.delete('search');
                }
                window.location.href = url.toString();
            }
        });
    </script>
</body>
</html>
