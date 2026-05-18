<?php
// Page détails d'un cours - Architecture unifiée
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
?>

<!-- Course Hero Section -->
<section class="course-hero">
    <div class="container">
        <div class="course-hero-content">
            <div class="course-breadcrumb">
                <a href="index.php?page=accueil" style="color: white; text-decoration: none;">Accueil</a>
                <span style="margin: 0 0.5rem;">/</span>
                <a href="index.php?page=courses" style="color: white; text-decoration: none;">Cours</a>
                <span style="margin: 0 0.5rem;">/</span>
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
                    <div style="font-weight: 600;"><?php echo htmlspecialchars($course['instructeur']); ?></div>
                    <div style="opacity: 0.9;">Instructeur principal</div>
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
                    <p style="font-size: 1.1rem; line-height: 1.8; color: #4b5563;">
                        <?php echo htmlspecialchars($course['description']); ?>
                    </p>
                    
                    <h2 class="section-title" style="margin-top: 3rem;">
                        <i class="fas fa-list-ul"></i>
                        Programme du cours
                    </h2>
                    <ul class="modules-list">
                        <?php foreach ($course['modules'] as $index => $module): ?>
                            <li class="module-item">
                                <span class="module-number"><?php echo $index + 1; ?></span>
                                <span><?php echo htmlspecialchars($module); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <h2 class="section-title" style="margin-top: 3rem;">
                        <i class="fas fa-bullseye"></i>
                        Objectifs pédagogiques
                    </h2>
                    <ul class="objectives-list">
                        <?php foreach ($course['objectifs'] as $objective): ?>
                            <li class="objective-item">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo htmlspecialchars($objective); ?></span>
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
                            <p style="color: #6b7280;">Les avis sont basés sur les retours de nos étudiants</p>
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
                            <div style="font-weight: 600;">Type</div>
                            <div style="font-size: 0.9rem; color: #6b7280;">
                                <?php echo $course['type'] === 'video' ? 'Cours vidéo' : 'Guide PDF'; ?>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-layer-group"></i>
                            <div style="font-weight: 600;">Modules</div>
                            <div style="font-size: 0.9rem; color: #6b7280;">
                                <?php echo count($course['modules']); ?> modules
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-certificate"></i>
                            <div style="font-weight: 600;">Certificat</div>
                            <div style="font-size: 0.9rem; color: #6b7280;">Inclus</div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-infinity"></i>
                            <div style="font-weight: 600;">Accès</div>
                            <div style="font-size: 0.9rem; color: #6b7280;">À vie</div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="index.php?page=payment&course_id=<?php echo $course['id']; ?>" class="btn btn-success btn-lg">
                            <i class="fas fa-credit-card me-2"></i>
                            Payer la formation
                        </a>
                        <a href="index.php?page=courses" class="btn btn-outline-success">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour aux cours
                        </a>
                    </div>
                    
                    <div style="margin-top: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 10px;">
                        <h5 style="margin-bottom: 1rem; color: #1f2937;">
                            <i class="fas fa-shield-alt me-2"></i>
                            Garantie de satisfaction
                        </h5>
                        <p style="font-size: 0.9rem; color: #6b7280; margin-bottom: 1rem;">
                            Satisfait ou remboursé sous 30 jours
                        </p>
                        <ul style="font-size: 0.85rem; color: #6b7280; padding-left: 1.5rem;">
                            <li style="margin-bottom: 0.5rem;">Accès immédiat après paiement</li>
                            <li style="margin-bottom: 0.5rem;">Support technique inclus</li>
                            <li style="margin-bottom: 0.5rem;">Mises à jour gratuites</li>
                            <li>Certificat de completion</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
