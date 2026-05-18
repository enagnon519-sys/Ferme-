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

// Styles spécifiques à la page avec thème vert citron, blanc et noir
?>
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
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: var(--gris-clair);
        color: var(--noir);
        margin: 0;
        padding: 0;
        line-height: 1.6;
    }
    
    .hero-section {
        background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
        color: var(--blanc);
        padding: 6rem 0;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    
    .hero-section::before {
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
    
    .hero-content {
        position: relative;
        z-index: 1;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        line-height: 1.2;
    }
    
    .hero-subtitle {
        font-size: 1.3rem;
        opacity: 0.95;
        margin-bottom: 2.5rem;
        font-weight: 500;
    }
    
    .hero-buttons {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-hero {
        display: inline-block;
        padding: 1rem 2.5rem;
        border: none;
        border-radius: 25px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 1.1rem;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    
    .btn-hero-light {
        background: var(--blanc);
        color: var(--vert-citron);
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
    }
    
    .btn-hero-light:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.4);
    }
    
    .btn-hero-outline {
        background: transparent;
        color: var(--blanc);
        border: 2px solid var(--blanc);
    }
    
    .btn-hero-outline:hover {
        background: var(--blanc);
        color: var(--vert-citron);
        transform: translateY(-2px);
    }
    
    .stats-section {
        padding: 5rem 0;
        background: var(--blanc);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
        font-size: 3rem;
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
    
    .filter-section {
        background: var(--blanc);
        padding: 3.5rem 0;
        border-bottom: 1px solid var(--gris-clair);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .search-box {
        position: relative;
        max-width: 400px;
    }
    
    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gris-moyen);
        z-index: 1;
    }
    
    .search-box input {
        padding-left: 45px;
        border: 2px solid var(--gris-clair);
        border-radius: 25px;
        transition: all 0.3s ease;
    }
    
    .search-box input:focus {
        border-color: var(--vert-citron);
        box-shadow: 0 0 0 4px rgba(154, 205, 50, 0.1);
    }
    
    .form-select {
        border: 2px solid var(--gris-clair);
        border-radius: 25px;
        padding: 12px 20px;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    
    .form-select:focus {
        border-color: var(--vert-citron);
        box-shadow: 0 0 0 4px rgba(154, 205, 50, 0.1);
    }
    
    .course-section {
        padding: 5rem 0;
        background: var(--gris-clair);
    }
    
    .course-grid {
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
    
    .course-type {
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
    
    .course-meta span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .course-meta i {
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
    
    .btn {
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
        flex: 1;
    }
    
    .btn-success {
        background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
        color: var(--blanc);
        box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(154, 205, 50, 0.4);
        background: linear-gradient(135deg, var(--vert-citron-fonce), var(--vert-citron));
    }
    
    .btn-outline-success {
        background: transparent;
        color: var(--vert-citron);
        border: 2px solid var(--vert-citron);
        flex: 0 0 auto;
        min-width: 50px;
    }
    
    .btn-outline-success:hover {
        background: var(--vert-citron);
        color: var(--blanc);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
    }
    
    .feature-section {
        background: var(--blanc);
        padding: 5rem 0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
    
    .no-courses {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--blanc);
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid var(--gris-clair);
    }
    
    .no-courses i {
        font-size: 4rem;
        color: var(--gris-moyen);
        margin-bottom: 2rem;
    }
    
    .no-courses h4 {
        color: var(--gris-fonce);
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .no-courses p {
        color: var(--gris-moyen);
        font-size: 1rem;
    }
    
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
        }
        
        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .btn-hero {
            width: 100%;
            max-width: 300px;
        }
        
        .course-grid {
            grid-template-columns: 1fr;
        }
        
        .stat-card {
            margin-bottom: 2rem;
        }
        
        .filter-section .row {
            gap: 1rem;
        }
        
        .filter-section .col-md-4 {
            flex: 1 1 100%;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Formations en Ligne</h1>
            <p class="hero-subtitle">Apprenez à votre rythme avec nos cours vidéo et guides PDF</p>
            <div class="hero-buttons">
                <a href="#courses" class="btn-hero btn-hero-light">
                    <i class="fas fa-search me-2"></i>
                    Explorer les cours
                </a>
                <a href="index.php?page=student-register" class="btn-hero btn-hero-outline">
                    <i class="fas fa-user-plus me-2"></i>
                    S'inscrire
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Cours disponibles</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">1,200+</div>
                    <div class="stat-label">Étudiants inscrits</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">4.8</div>
                    <div class="stat-label">Note moyenne</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">95%</div>
                    <div class="stat-label">Satisfaction</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Rechercher un cours..." 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           onchange="window.location.href='?page=courses&search=' + this.value">
                </div>
            </div>
            <div class="col-md-4">
                <select class="form-select" onchange="window.location.href='?page=courses&categorie=' + this.value">
                    <option value="all" <?php echo $categorie_filtre === 'all' ? 'selected' : ''; ?>>Toutes les catégories</option>
                    <option value="animal" <?php echo $categorie_filtre === 'animal' ? 'selected' : ''; ?>>Élevage animal</option>
                    <option value="vegetal" <?php echo $categorie_filtre === 'vegetal' ? 'selected' : ''; ?>>Culture végétale</option>
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" onchange="window.location.href='?page=courses&type=' + this.value">
                    <option value="all" <?php echo $type_filtre === 'all' ? 'selected' : ''; ?>>Tous les types</option>
                    <option value="video" <?php echo $type_filtre === 'video' ? 'selected' : ''; ?>>Cours vidéo</option>
                    <option value="pdf" <?php echo $type_filtre === 'pdf' ? 'selected' : ''; ?>>Guides PDF</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section id="courses" class="course-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="course-grid">
                    <?php foreach ($courses_filtrees as $course): ?>
                        <div class="course-card">
                            <div class="course-image" style="background-image: url('<?php echo $course['image_couverture']; ?>')">
                                <span class="course-type">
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
                                    <span><i class="fas fa-clock"></i> <?php echo $course['duree']; ?></span>
                                    <span><i class="fas fa-signal"></i> <?php echo $course['niveau']; ?></span>
                                    <span><i class="fas fa-eye"></i> <?php echo $course['vues']; ?> vues</span>
                                </div>
                                <div class="course-price">
                                    <?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="index.php?page=payment&course_id=<?php echo $course['id']; ?>" class="btn btn-success flex-grow-1">
                                        <i class="fas fa-credit-card me-1"></i>
                                        Payer la formation
                                    </a>
                                    <a href="index.php?page=course-details&id=<?php echo $course['id']; ?>" class="btn btn-outline-success">
                                        <i class="fas fa-eye me-1"></i>
                                        Voir
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (empty($courses_filtrees)): ?>
                    <div class="no-courses">
                        <i class="fas fa-search"></i>
                        <h4>Aucun cours trouvé</h4>
                        <p>Essayez de modifier vos filtres ou votre recherche.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="feature-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Pourquoi choisir nos formations ?</h2>
            <p class="lead">Apprenez avec des experts et transformez vos connaissances en compétences pratiques</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h5 class="feature-title">Experts locaux</h5>
                    <p class="feature-description">Formés par des professionnels avec une expérience concrète du terrain africain</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h5 class="feature-title">Certification</h5>
                    <p class="feature-description">Obtenez des certificats reconnus pour valoriser vos compétences</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h5 class="feature-title">Accès mobile</h5>
                    <p class="feature-description">Apprenez où que vous soyez avec notre plateforme responsive</p>
                </div>
            </div>
        </div>
    </div>
</section>
