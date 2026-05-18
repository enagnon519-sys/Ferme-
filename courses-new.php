<?php
// Page catalogue des cours en ligne - Structure révisée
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
        'statut' => 'publié',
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
        'statut' => 'publié',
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
        'statut' => 'publié',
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

// Variables pour le header
$page_title = 'Formations en Ligne - Ferme Engnon';
$page_description = 'Découvrez nos cours vidéo et guides PDF pour l\'élevage et la culture biologique';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $page_description; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --vert-citron: #9ACD32;
            --vert-citron-fonce: #7CB342;
            --vert-citron-clair: #C5E1A5;
            --blanc: #FFFFFF;
            --noir: #000000;
            --gris-clair: #F5F5F5;
            --gris-moyen: #757575;
            --gris-fonce: #424242;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--gris-clair);
            color: var(--noir);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        .page-header {
            background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
            color: var(--blanc);
            padding: 8rem 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://picsum.photos/seed/online-learning/1920/600.jpg') center/cover;
            opacity: 0.3;
            z-index: 0;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .page-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            line-height: 1.2;
        }
        
        .page-subtitle {
            font-size: 1.4rem;
            opacity: 0.95;
            margin-bottom: 2.5rem;
            font-weight: 500;
        }
        
        .header-actions {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-primary {
            background: var(--blanc);
            color: var(--vert-citron);
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 25px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.4);
        }
        
        .btn-secondary {
            background: transparent;
            color: var(--blanc);
            border: 2px solid var(--blanc);
            padding: 1rem 2.5rem;
            border-radius: 25px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-secondary:hover {
            background: var(--blanc);
            color: var(--vert-citron);
            transform: translateY(-2px);
        }
        
        /* Stats Section */
        .stats-section {
            padding: 5rem 0;
            background: var(--blanc);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .stat-card {
            text-align: center;
            padding: 2.5rem;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--gris-clair), var(--blanc));
            transition: all 0.3s ease;
            border: 1px solid var(--vert-citron-clair);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--vert-citron), var(--vert-citron-fonce));
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(154, 205, 50, 0.15);
            background: linear-gradient(135deg, var(--vert-citron-clair), var(--blanc));
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--vert-citron);
            margin-bottom: 0.5rem;
            text-shadow: 1px 1px 2px rgba(154, 205, 50, 0.2);
        }
        
        .stat-label {
            font-weight: 600;
            color: var(--gris-fonce);
            font-size: 1.1rem;
        }
        
        /* Filters Section */
        .filters-section {
            padding: 3rem 0;
            background: var(--blanc);
            border-bottom: 1px solid var(--gris-clair);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .filters-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            align-items: end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .filter-label {
            font-weight: 600;
            color: var(--gris-fonce);
            font-size: 0.9rem;
        }
        
        .search-input {
            position: relative;
        }
        
        .search-input i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gris-moyen);
            z-index: 1;
        }
        
        .search-input input,
        .filter-select {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid var(--gris-clair);
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 1rem;
        }
        
        .search-input input {
            padding-left: 45px;
        }
        
        .search-input input:focus,
        .filter-select:focus {
            border-color: var(--vert-citron);
            box-shadow: 0 0 0 4px rgba(154, 205, 50, 0.1);
            outline: none;
        }
        
        /* Courses Section */
        .courses-section {
            padding: 5rem 0;
            background: var(--gris-clair);
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--noir);
            margin-bottom: 1rem;
        }
        
        .section-description {
            font-size: 1.2rem;
            color: var(--gris-fonce);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2.5rem;
        }
        
        .course-card {
            background: var(--blanc);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--gris-clair);
            position: relative;
        }
        
        .course-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--vert-citron), var(--vert-citron-fonce));
        }
        
        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(154, 205, 50, 0.2);
        }
        
        .course-image {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }
        
        .course-type-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--vert-citron);
            color: var(--blanc);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
            backdrop-filter: blur(5px);
        }
        
        .course-content {
            padding: 2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .course-category {
            display: inline-block;
            background: linear-gradient(135deg, var(--vert-citron-clair), var(--blanc));
            color: var(--vert-citron-fonce);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            border: 1px solid var(--vert-citron-clair);
        }
        
        .course-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--noir);
            margin-bottom: 1rem;
            line-height: 1.4;
            transition: color 0.3s ease;
        }
        
        .course-title:hover {
            color: var(--vert-citron);
        }
        
        .course-description {
            color: var(--gris-fonce);
            margin-bottom: 1.5rem;
            flex: 1;
            line-height: 1.7;
            font-size: 1rem;
        }
        
        .course-meta {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            font-size: 0.9rem;
            color: var(--gris-moyen);
        }
        
        .course-meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .course-meta-item i {
            color: var(--vert-citron);
        }
        
        .course-price {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--vert-citron);
            margin-bottom: 1.5rem;
            text-shadow: 1px 1px 2px rgba(154, 205, 50, 0.2);
        }
        
        .course-actions {
            display: flex;
            gap: 1rem;
            margin-top: auto;
        }
        
        .btn-course {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1rem;
            cursor: pointer;
            text-align: center;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-buy {
            background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
            color: var(--blanc);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
            flex: 1;
        }
        
        .btn-buy:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(154, 205, 50, 0.4);
            background: linear-gradient(135deg, var(--vert-citron-fonce), var(--vert-citron));
        }
        
        .btn-view {
            background: transparent;
            color: var(--vert-citron);
            border: 2px solid var(--vert-citron);
            padding: 0.8rem;
            min-width: 50px;
        }
        
        .btn-view:hover {
            background: var(--vert-citron);
            color: var(--blanc);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
        }
        
        /* No Courses */
        .no-courses {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--blanc);
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gris-clair);
        }
        
        .no-courses-icon {
            font-size: 4rem;
            color: var(--gris-moyen);
            margin-bottom: 2rem;
        }
        
        .no-courses-title {
            color: var(--gris-fonce);
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .no-courses-text {
            color: var(--gris-moyen);
            font-size: 1rem;
        }
        
        /* Features Section */
        .features-section {
            padding: 5rem 0;
            background: var(--blanc);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .features-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .features-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--noir);
            margin-bottom: 1rem;
        }
        
        .features-description {
            font-size: 1.2rem;
            color: var(--gris-fonce);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .feature-card {
            text-align: center;
            padding: 2rem;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--gris-clair), var(--blanc));
            border: 1px solid var(--vert-citron-clair);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(154, 205, 50, 0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--vert-citron-clair), var(--blanc));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 2rem;
            color: var(--vert-citron);
            border: 2px solid var(--vert-citron-clair);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.2);
            transition: all 0.3s ease;
        }
        
        .feature-icon:hover {
            transform: scale(1.1);
            background: var(--vert-citron);
            color: var(--blanc);
        }
        
        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--noir);
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: var(--gris-fonce);
            line-height: 1.7;
            font-size: 1rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2.5rem;
            }
            
            .page-subtitle {
                font-size: 1.1rem;
            }
            
            .header-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-primary,
            .btn-secondary {
                width: 100%;
                max-width: 300px;
            }
            
            .courses-grid {
                grid-template-columns: 1fr;
            }
            
            .filters-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="page-header">
        <div class="container">
            <div class="header-content">
                <h1 class="page-title">Formations en Ligne</h1>
                <p class="page-subtitle">Apprenez à votre rythme avec nos cours vidéo et guides PDF spécialisés</p>
                <div class="header-actions">
                    <a href="#courses" class="btn-primary">
                        <i class="fas fa-search"></i>
                        Explorer les cours
                    </a>
                    <a href="index.php?page=student-register" class="btn-secondary">
                        <i class="fas fa-user-plus"></i>
                        S'inscrire
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Cours disponibles</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">1,200+</div>
                    <div class="stat-label">Étudiants inscrits</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">4.8</div>
                    <div class="stat-label">Note moyenne</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">95%</div>
                    <div class="stat-label">Satisfaction</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="filters-section">
        <div class="container">
            <div class="filters-container">
                <div class="filter-group">
                    <label class="filter-label">Recherche</label>
                    <div class="search-input">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Rechercher un cours..." 
                               value="<?php echo htmlspecialchars($search); ?>" 
                               onchange="window.location.href='?page=courses&search=' + this.value">
                    </div>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Catégorie</label>
                    <select class="filter-select" onchange="window.location.href='?page=courses&categorie=' + this.value">
                        <option value="all" <?php echo $categorie_filtre === 'all' ? 'selected' : ''; ?>>Toutes les catégories</option>
                        <option value="animal" <?php echo $categorie_filtre === 'animal' ? 'selected' : ''; ?>>Élevage animal</option>
                        <option value="vegetal" <?php echo $categorie_filtre === 'vegetal' ? 'selected' : ''; ?>>Culture végétale</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Type</label>
                    <select class="filter-select" onchange="window.location.href='?page=courses&type=' + this.value">
                        <option value="all" <?php echo $type_filtre === 'all' ? 'selected' : ''; ?>>Tous les types</option>
                        <option value="video" <?php echo $type_filtre === 'video' ? 'selected' : ''; ?>>Cours vidéo</option>
                        <option value="pdf" <?php echo $type_filtre === 'pdf' ? 'selected' : ''; ?>>Guides PDF</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section id="courses" class="courses-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nos Formations</h2>
                <p class="section-description">Découvrez notre catalogue de cours conçus par des experts pour vous former efficacement</p>
            </div>
            
            <?php if (!empty($courses_filtrees)): ?>
                <div class="courses-grid">
                    <?php foreach ($courses_filtrees as $course): ?>
                        <article class="course-card">
                            <div class="course-image" style="background-image: url('<?php echo $course['image_couverture']; ?>')">
                                <span class="course-type-badge">
                                    <?php echo $course['type'] === 'video' ? '📹 Vidéo' : '📄 PDF'; ?>
                                </span>
                            </div>
                            <div class="course-content">
                                <span class="course-category">
                                    <?php echo $course['categorie'] === 'animal' ? '🐄 Élevage animal' : '🌱 Culture végétale'; ?>
                                </span>
                                <h3 class="course-title"><?php echo htmlspecialchars($course['titre']); ?></h3>
                                <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>
                                <div class="course-meta">
                                    <div class="course-meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span><?php echo $course['duree']; ?></span>
                                    </div>
                                    <div class="course-meta-item">
                                        <i class="fas fa-signal"></i>
                                        <span><?php echo ucfirst($course['niveau']); ?></span>
                                    </div>
                                    <div class="course-meta-item">
                                        <i class="fas fa-eye"></i>
                                        <span><?php echo $course['vues']; ?> vues</span>
                                    </div>
                                </div>
                                <div class="course-price">
                                    <?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA
                                </div>
                                <div class="course-actions">
                                    <a href="index.php?page=payment&course_id=<?php echo $course['id']; ?>" class="btn-course btn-buy">
                                        <i class="fas fa-credit-card"></i>
                                        Payer la formation
                                    </a>
                                    <a href="index.php?page=course-details&id=<?php echo $course['id']; ?>" class="btn-course btn-view">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-courses">
                    <div class="no-courses-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="no-courses-title">Aucun cours trouvé</h3>
                    <p class="no-courses-text">Essayez de modifier vos filtres ou votre recherche.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="features-header">
                <h2 class="features-title">Pourquoi choisir nos formations ?</h2>
                <p class="features-description">Apprenez avec des experts et transformez vos connaissances en compétences pratiques</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="feature-title">Experts locaux</h3>
                    <p class="feature-description">Formés par des professionnels avec une expérience concrète du terrain africain</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3 class="feature-title">Certification</h3>
                    <p class="feature-description">Obtenez des certificats reconnus pour valoriser vos compétences</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="feature-title">Accès mobile</h3>
                    <p class="feature-description">Apprenez où que vous soyez avec notre plateforme responsive</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
