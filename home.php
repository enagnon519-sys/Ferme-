<?php
// Page d'accueil principale avec accès aux formations
session_start();
require_once 'config/config.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENAGNON - Excellence dans l'élevage et l'agriculture moderne</title>
    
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
            color: #1f2937;
        }
        
        /* Navigation */
        .navbar {
            background: white !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
        }
        
        .btn-primary:hover {
            background: #65a30d;
            transform: translateY(-1px);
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
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), #65a30d);
            color: white;
            padding: 6rem 0;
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
            background: url('https://picsum.photos/seed/farming-hero/1920/800.jpg') center/cover;
            opacity: 0.2;
            z-index: 0;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn-hero {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
        }
        
        /* Features Section */
        .features-section {
            padding: 5rem 0;
            background: #f8fafc;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: rgba(132, 204, 22, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--primary-color);
        }
        
        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: #6b7280;
            line-height: 1.6;
        }
        
        /* Courses Section */
        .courses-section {
            padding: 5rem 0;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #1f2937;
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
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
        
        .course-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }
        
        .course-badge.video {
            background: rgba(59, 130, 246, 0.9);
            color: white;
        }
        
        .course-badge.pdf {
            background: rgba(239, 68, 68, 0.9);
            color: white;
        }
        
        .course-body {
            padding: 1.5rem;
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
        }
        
        .course-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        .course-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #1f2937, #374151);
            color: white;
            padding: 5rem 0;
            text-align: center;
        }
        
        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .cta-subtitle {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        /* Access Section */
        .access-section {
            padding: 5rem 0;
            background: #f8fafc;
        }
        
        .access-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .access-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .access-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .access-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.5rem;
            color: white;
        }
        
        .access-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #1f2937;
        }
        
        .access-description {
            color: #6b7280;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .cta-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="home.php">
                <i class="fas fa-leaf text-success me-2"></i>
                ENAGNON
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="home.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="courses.php">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>
                            Espace étudiant
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="login.php">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Se connecter
                            </a></li>
                            <li><a class="dropdown-item" href="register.php">
                                <i class="fas fa-user-plus me-2"></i>
                                Créer un compte
                            </a></li>
                            <li><a class="dropdown-item" href="student_dashboard.php">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Mes cours
                            </a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="register.php">
                            <i class="fas fa-user-plus me-1"></i>
                            S'inscrire
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="hero-title">Apprenez l'Agriculture et l'Élevage Modernes</h1>
                        <p class="hero-subtitle">
                            Formations en ligne spécialisées pour les secteurs animal et végétal. 
                            Apprenez avec des experts locaux et transformez vos connaissances en compétences pratiques.
                        </p>
                        <div class="hero-buttons">
                            <a href="courses.php" class="btn btn-light btn-hero">
                                <i class="fas fa-play me-2"></i>
                                Explorer les formations
                            </a>
                            <a href="register.php" class="btn btn-outline-light btn-hero">
                                <i class="fas fa-user-plus me-2"></i>
                                Créer mon compte
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="text-center">
                            <i class="fas fa-graduation-cap" style="font-size: 15rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Access Section -->
    <section class="access-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Accès Rapide</h2>
                <p class="section-subtitle">Rejoignez notre communauté d'apprenants</p>
            </div>
            
            <div class="access-grid">
                <div class="access-card">
                    <div class="access-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3 class="access-title">Nouveau étudiant</h3>
                    <p class="access-description">
                        Créez votre compte gratuitement et accédez à notre catalogue de formations spécialisées.
                    </p>
                    <a href="register.php" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>
                        S'inscrire gratuitement
                    </a>
                </div>
                
                <div class="access-card">
                    <div class="access-icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <h3 class="access-title">Déjà inscrit</h3>
                    <p class="access-description">
                        Connectez-vous à votre espace personnel pour continuer votre apprentissage.
                    </p>
                    <a href="login.php" class="btn btn-outline-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Se connecter
                    </a>
                </div>
                
                <div class="access-card">
                    <div class="access-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="access-title">Mes cours</h3>
                    <p class="access-description">
                        Accédez directement à votre tableau de bord pour suivre vos formations.
                    </p>
                    <a href="student_dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Mon espace
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Pourquoi choisir ENAGNON ?</h2>
                <p class="section-subtitle">La meilleure plateforme de formation en ligne pour l'agriculture et l'élevage au Bénin</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h3 class="feature-title">Experts locaux</h3>
                        <p class="feature-description">
                            Formations conçues par des professionnels expérimentés du secteur agricole béninois.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-video"></i>
                        </div>
                        <h3 class="feature-title">Vidéos et PDF</h3>
                        <p class="feature-description">
                            Contenu riche avec vidéos HD et guides PDF détaillés pour un apprentissage complet.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h3 class="feature-title">Certificats</h3>
                        <p class="feature-description">
                            Obtenez des certificats reconnus à la fin de chaque formation validée.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="feature-title">Accès mobile</h3>
                        <p class="feature-description">
                            Apprenez où vous voulez, quand vous voulez sur tous vos appareils.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="feature-title">Communauté</h3>
                        <p class="feature-description">
                            Rejoignez une communauté active d'apprenants et partagez vos expériences.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="feature-title">Support</h3>
                        <p class="feature-description">
                            Assistance continue et accompagnement personnalisé tout au long de votre parcours.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Courses Preview -->
    <section class="courses-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Formations Populaires</h2>
                <p class="section-subtitle">Découvrez nos cours les plus appréciés par nos étudiants</p>
            </div>
            
            <div class="course-grid">
                <div class="course-card">
                    <div class="course-image" style="background-image: url('https://picsum.photos/seed/poules-bio/400/300.jpg');">
                        <span class="course-badge video">VIDÉO</span>
                    </div>
                    <div class="course-body">
                        <h5 class="course-title">Élevage de poules biologiques</h5>
                        <p class="course-description">Formation complète sur l'élevage de poules en agriculture biologique</p>
                        <div class="course-meta">
                            <span><i class="fas fa-clock"></i> 4 heures</span>
                            <span><i class="fas fa-signal"></i> Débutant</span>
                        </div>
                        <div class="course-price">15 000 FCFA</div>
                        <a href="courses.php" class="btn btn-primary w-100">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Acheter
                        </a>
                    </div>
                </div>
                
                <div class="course-card">
                    <div class="course-image" style="background-image: url('https://picsum.photos/seed/tomates-bio/400/300.jpg');">
                        <span class="course-badge pdf">PDF</span>
                    </div>
                    <div class="course-body">
                        <h5 class="course-title">Culture de tomates BIO</h5>
                        <p class="course-description">Guide détaillé sur la culture de tomates biologiques</p>
                        <div class="course-meta">
                            <span><i class="fas fa-file-pdf"></i> 50 pages</span>
                            <span><i class="fas fa-signal"></i> Intermédiaire</span>
                        </div>
                        <div class="course-price">7 500 FCFA</div>
                        <a href="courses.php" class="btn btn-primary w-100">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Acheter
                        </a>
                    </div>
                </div>
                
                <div class="course-card">
                    <div class="course-image" style="background-image: url('https://picsum.photos/seed/sante-animale/400/300.jpg');">
                        <span class="course-badge video">VIDÉO</span>
                    </div>
                    <div class="course-body">
                        <h5 class="course-title">Santé animale et prévention</h5>
                        <p class="course-description">Cours sur la santé des animaux d'élevage</p>
                        <div class="course-meta">
                            <span><i class="fas fa-clock"></i> 6 heures</span>
                            <span><i class="fas fa-signal"></i> Avancé</span>
                        </div>
                        <div class="course-price">20 000 FCFA</div>
                        <a href="courses.php" class="btn btn-primary w-100">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Acheter
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="text-center">
                <a href="courses.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-th-large me-2"></i>
                    Voir toutes les formations
                </a>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Prêt à commencer votre formation ?</h2>
            <p class="cta-subtitle">Rejoignez des centaines d'étudiants qui transforment déjà leur pratique agricole</p>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-light btn-lg">
                    <i class="fas fa-user-plus me-2"></i>
                    Créer mon compte gratuit
                </a>
                <a href="courses.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-search me-2"></i>
                    Explorer les formations
                </a>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-leaf text-success me-2"></i>ENAGNON</h5>
                    <p class="text-muted">Excellence dans l'élevage et l'agriculture moderne</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">© 2024 ENAGNON. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
