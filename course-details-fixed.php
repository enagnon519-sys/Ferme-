<?php
// Page détails d'un cours - Version avec thème vert citron, blanc et noir
// session_start() déjà appelée dans index.php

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

// Récupérer l'ID du cours
$course_id = $_GET['id'] ?? 0;

// Trouver le cours correspondant
$course = null;
foreach ($courses as $c) {
    if ($c['id'] == $course_id) {
        $course = $c;
        break;
    }
}

// Si le cours n'existe pas, rediriger
if (!$course) {
    header('Location: index.php?page=courses');
    exit;
}

// Variables pour le header
$page_title = $course['titre'] . ' - Détails du cours';
$page_description = $course['description'];

// Styles CSS pour le thème vert citron, blanc et noir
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
    
    .course-hero {
        background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
        color: var(--blanc);
        padding: 5rem 0;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    
    .course-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?php echo $course['image_couverture']; ?>') center/cover;
        opacity: 0.3;
        z-index: 0;
    }
    
    .course-hero-content {
        position: relative;
        z-index: 1;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .course-breadcrumb {
        background: rgba(255, 255, 255, 0.15);
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        display: inline-block;
        margin-bottom: 2rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .course-breadcrumb a {
        color: var(--blanc);
        text-decoration: none;
        transition: opacity 0.3s ease;
    }
    
    .course-breadcrumb a:hover {
        opacity: 0.8;
    }
    
    .course-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        line-height: 1.2;
    }
    
    .course-meta-hero {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
        margin-bottom: 2.5rem;
        font-size: 1.1rem;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        backdrop-filter: blur(5px);
    }
    
    .course-instructor {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: rgba(255, 255, 255, 0.15);
        padding: 1.5rem;
        border-radius: 20px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .instructor-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: var(--vert-citron);
        border: 2px solid var(--blanc);
    }
    
    .course-content {
        padding: 4rem 0;
        background: var(--blanc);
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .main-content {
        background: var(--blanc);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid var(--gris-clair);
        margin-bottom: 2rem;
    }
    
    .section-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 2.5rem;
        color: var(--noir);
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
        padding-bottom: 1rem;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 4px;
        background: var(--vert-citron);
        border-radius: 2px;
    }
    
    .section-title i {
        color: var(--vert-citron);
        font-size: 1.8rem;
    }
    
    .course-description {
        font-size: 1.2rem;
        line-height: 1.8;
        color: var(--gris-fonce);
        margin-bottom: 2rem;
        text-align: justify;
    }
    
    .modules-list {
        list-style: none;
        padding: 0;
    }
    
    .module-item {
        background: linear-gradient(135deg, var(--gris-clair), var(--blanc));
        padding: 1.5rem 2rem;
        border-radius: 15px;
        margin-bottom: 1rem;
        border-left: 5px solid var(--vert-citron);
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .module-item:hover {
        transform: translateX(10px);
        box-shadow: 0 5px 20px rgba(154, 205, 50, 0.2);
        background: linear-gradient(135deg, var(--vert-citron-clair), var(--blanc));
    }
    
    .module-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: var(--vert-citron);
        color: var(--blanc);
        font-weight: 700;
        border-radius: 50%;
        flex-shrink: 0;
        font-size: 1.1rem;
        box-shadow: 0 2px 8px rgba(154, 205, 50, 0.3);
    }
    
    .module-text {
        font-weight: 600;
        color: var(--noir);
        font-size: 1.1rem;
    }
    
    .objectives-list {
        list-style: none;
        padding: 0;
    }
    
    .objective-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 1.5rem;
        background: var(--gris-clair);
        border-radius: 15px;
        transition: all 0.3s ease;
        border: 1px solid var(--vert-citron-clair);
    }
    
    .objective-item:hover {
        background: var(--vert-citron-clair);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(154, 205, 50, 0.15);
    }
    
    .objective-item i {
        color: var(--vert-citron);
        font-size: 1.5rem;
        margin-top: 0.25rem;
        flex-shrink: 0;
    }
    
    .objective-text {
        font-weight: 500;
        color: var(--gris-fonce);
        font-size: 1.05rem;
    }
    
    .rating-section {
        background: var(--blanc);
        border-radius: 20px;
        padding: 2.5rem;
        margin-top: 2rem;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid var(--gris-clair);
    }
    
    .rating-display {
        display: flex;
        align-items: center;
        gap: 3rem;
        margin-bottom: 2rem;
        padding: 2rem;
        background: linear-gradient(135deg, var(--gris-clair), var(--blanc));
        border-radius: 15px;
    }
    
    .rating-score {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--vert-citron);
        text-shadow: 2px 2px 4px rgba(154, 205, 50, 0.2);
    }
    
    .rating-stars {
        font-size: 2rem;
        color: #FFD700;
        margin-bottom: 0.5rem;
    }
    
    .course-sidebar {
        background: var(--blanc);
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid var(--gris-clair);
        position: sticky;
        top: 2rem;
    }
    
    .price-box {
        background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
        color: var(--blanc);
        padding: 2.5rem;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 2.5rem;
        box-shadow: 0 8px 25px rgba(154, 205, 50, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .price-box::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transform: rotate(45deg);
        animation: shine 3s infinite;
    }
    
    @keyframes shine {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }
    
    .price-amount {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 1;
    }
    
    .course-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }
    
    .info-item {
        padding: 1.5rem;
        background: linear-gradient(135deg, var(--gris-clair), var(--blanc));
        border-radius: 15px;
        text-align: center;
        transition: all 0.3s ease;
        border: 1px solid var(--vert-citron-clair);
    }
    
    .info-item:hover {
        background: var(--vert-citron-clair);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(154, 205, 50, 0.2);
    }
    
    .info-item i {
        font-size: 2rem;
        color: var(--vert-citron);
        margin-bottom: 1rem;
        display: block;
    }
    
    .info-label {
        font-weight: 700;
        color: var(--noir);
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }
    
    .info-value {
        color: var(--gris-moyen);
        font-size: 0.95rem;
    }
    
    .btn {
        display: inline-block;
        padding: 1rem 2rem;
        border: none;
        border-radius: 15px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 1.1rem;
        cursor: pointer;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .btn-success {
        background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
        color: var(--blanc);
        box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
    }
    
    .btn-success:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(154, 205, 50, 0.4);
        background: linear-gradient(135deg, var(--vert-citron-fonce), var(--vert-citron));
    }
    
    .btn-outline-success {
        background: transparent;
        color: var(--vert-citron);
        border: 2px solid var(--vert-citron);
    }
    
    .btn-outline-success:hover {
        background: var(--vert-citron);
        color: var(--blanc);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
    }
    
    .btn-lg {
        padding: 1.25rem 2.5rem;
        font-size: 1.2rem;
    }
    
    .d-grid {
        display: grid;
        gap: 1rem;
    }
    
    .guarantee-box {
        margin-top: 2rem;
        padding: 2rem;
        background: linear-gradient(135deg, var(--gris-clair), var(--blanc));
        border-radius: 15px;
        border: 1px solid var(--vert-citron-clair);
    }
    
    .guarantee-title {
        color: var(--noir);
        margin-bottom: 1rem;
        font-size: 1.3rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .guarantee-title i {
        color: var(--vert-citron);
    }
    
    .guarantee-text {
        color: var(--gris-fonce);
        margin-bottom: 1.5rem;
        font-size: 1rem;
    }
    
    .guarantee-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .guarantee-list li {
        color: var(--gris-moyen);
        margin-bottom: 0.8rem;
        padding-left: 1.5rem;
        position: relative;
        font-size: 0.95rem;
    }
    
    .guarantee-list li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: var(--vert-citron);
        font-weight: bold;
    }
    
    .text-center {
        text-align: center;
    }
    
    .row {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
    }
    
    .col-lg-8 {
        flex: 2;
        min-width: 300px;
    }
    
    .col-lg-4 {
        flex: 1;
        min-width: 300px;
    }
    
    @media (max-width: 768px) {
        .course-title {
            font-size: 2.5rem;
        }
        
        .course-meta-hero {
            gap: 1rem;
        }
        
        .course-info-grid {
            grid-template-columns: 1fr;
        }
        
        .main-content {
            padding: 2rem 1.5rem;
        }
        
        .rating-display {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .row {
            flex-direction: column;
        }
        
        .course-sidebar {
            position: static;
        }
    }
</style>

<!-- Course Hero Section -->
<section class="course-hero">
    <div class="container">
        <div class="course-hero-content">
            <div class="course-breadcrumb">
                <a href="index.php?page=accueil">Accueil</a>
                <span>/</span>
                <a href="index.php?page=courses">Cours</a>
                <span>/</span>
                <span><?php echo htmlspecialchars($course['titre']); ?></span>
            </div>
            
            <h1 class="course-title"><?php echo htmlspecialchars($course['titre']); ?></h1>
            
            <div class="course-meta-hero">
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span><?php echo $course['duree']; ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-signal"></i>
                    <span><?php echo ucfirst($course['niveau']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-eye"></i>
                    <span><?php echo $course['vues']; ?> vues</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span><?php echo $course['achats']; ?> achats</span>
                </div>
            </div>
            
            <div class="course-instructor">
                <div class="instructor-avatar">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <div class="instructor-name"><?php echo htmlspecialchars($course['instructeur']); ?></div>
                    <div class="instructor-role">Instructeur principal</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Course Content -->
<section class="course-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="main-content">
                    <h2 class="section-title">
                        <i class="fas fa-book-open"></i>
                        Description du cours
                    </h2>
                    <p class="course-description">
                        <?php echo htmlspecialchars($course['description']); ?>
                    </p>
                    
                    <h2 class="section-title">
                        <i class="fas fa-list-ul"></i>
                        Programme du cours
                    </h2>
                    <ul class="modules-list">
                        <?php foreach ($course['modules'] as $index => $module): ?>
                            <li class="module-item">
                                <span class="module-number"><?php echo $index + 1; ?></span>
                                <span class="module-text"><?php echo htmlspecialchars($module); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <h2 class="section-title">
                        <i class="fas fa-bullseye"></i>
                        Objectifs pédagogiques
                    </h2>
                    <ul class="objectives-list">
                        <?php foreach ($course['objectifs'] as $objective): ?>
                            <li class="objective-item">
                                <i class="fas fa-check-circle"></i>
                                <span class="objective-text"><?php echo htmlspecialchars($objective); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <div class="rating-section">
                        <h2 class="section-title">
                            <i class="fas fa-star"></i>
                            Avis des étudiants
                        </h2>
                        <div class="rating-display">
                            <div class="rating-score"><?php echo $course['note_moyenne']; ?></div>
                            <div>
                                <div class="rating-stars">
                                    <?php
                                    $full_stars = floor($course['note_moyenne']);
                                    $has_half_star = ($course['note_moyenne'] - $full_stars) >= 0.5;
                                    for ($i = 0; $i < $full_stars; $i++) {
                                        echo '<i class="fas fa-star"></i>';
                                    }
                                    if ($has_half_star) {
                                        echo '<i class="fas fa-star-half-alt"></i>';
                                    }
                                    for ($i = $full_stars + ($has_half_star ? 1 : 0); $i < 5; $i++) {
                                        echo '<i class="far fa-star"></i>';
                                    }
                                    ?>
                                </div>
                                <div><?php echo $course['nombre_avis']; ?> avis</div>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <p>Les avis sont basés sur les retours de nos étudiants</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="course-sidebar">
                    <div class="price-box">
                        <div class="price-amount">
                            <?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA
                        </div>
                        <div>Paiement unique</div>
                    </div>
                    
                    <div class="course-info-grid">
                        <div class="info-item">
                            <i class="fas fa-video"></i>
                            <div class="info-label">Type</div>
                            <div class="info-value">
                                <?php echo $course['type'] === 'video' ? 'Cours vidéo' : 'Guide PDF'; ?>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-layer-group"></i>
                            <div class="info-label">Modules</div>
                            <div class="info-value">
                                <?php echo count($course['modules']); ?> modules
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-certificate"></i>
                            <div class="info-label">Certificat</div>
                            <div class="info-value">Inclus</div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-infinity"></i>
                            <div class="info-label">Accès</div>
                            <div class="info-value">À vie</div>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <a href="index.php?page=payment&course_id=<?php echo $course['id']; ?>" class="btn btn-success btn-lg">
                            <i class="fas fa-credit-card me-2"></i>
                            Payer la formation
                        </a>
                        <a href="index.php?page=courses" class="btn btn-outline-success">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour aux cours
                        </a>
                    </div>
                    
                    <div class="guarantee-box">
                        <h5 class="guarantee-title">
                            <i class="fas fa-shield-alt me-2"></i>
                            Garantie de satisfaction
                        </h5>
                        <p class="guarantee-text">
                            Satisfait ou remboursé sous 30 jours
                        </p>
                        <ul class="guarantee-list">
                            <li>Accès immédiat après paiement</li>
                            <li>Support technique inclus</li>
                            <li>Mises à jour gratuites</li>
                            <li>Certificat de completion</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
