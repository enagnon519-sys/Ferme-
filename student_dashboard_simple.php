<?php
// Dashboard étudiant simple - sans router
session_start();
require_once 'config/config.php';

// Vérifier si l'étudiant est connecté
if (!isset($_SESSION['student_logged_in']) || !$_SESSION['student_logged_in']) {
    header('Location: login_simple.php');
    exit;
}

$student_data = $_SESSION['student_data'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Ferme Engnon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #84cc16;
            --primary-dark: #65a30d;
            --secondary-color: #000000;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        
        .navbar-brand {
            font-weight: 800;
            color: var(--secondary-color) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .navbar-brand i {
            color: var(--primary-color);
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 3rem 0;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
        }
        
        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
        }
        
        .course-image {
            height: 150px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php?page=accueil">
                <i class="fas fa-seedling"></i>
                Ferme Engnon
            </a>
            
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="user-avatar me-2">
                            <?php echo strtoupper(substr($student_data['full_name'], 0, 1)); ?>
                        </div>
                        <?php echo htmlspecialchars($student_data['full_name']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-user me-2"></i>
                            Mon profil
                        </a></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-cog me-2"></i>
                            Paramètres
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            Déconnexion
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 fw-bold">
                        Bonjour <?php echo htmlspecialchars($student_data['full_name']); ?> !
                    </h1>
                    <p class="lead mb-0">
                        Bienvenue dans votre espace d'apprentissage
                    </p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="user-avatar mx-auto" style="width: 80px; height: 80px; font-size: 2rem;">
                        <?php echo strtoupper(substr($student_data['full_name'], 0, 1)); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu -->
    <div class="container my-5">
        <!-- Statistiques -->
        <div class="row mb-5">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-number">3</div>
                    <div class="text-muted">Cours achetés</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-number">1</div>
                    <div class="text-muted">Cours terminés</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-number">2</div>
                    <div class="text-muted">Certificats</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-number">12h</div>
                    <div class="text-muted">Temps d'étude</div>
                </div>
            </div>
        </div>

        <!-- Message de succès -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo htmlspecialchars($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <!-- Mes cours -->
        <h2 class="mb-4">Mes cours</h2>
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="course-card">
                    <div class="course-image">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <div class="p-3">
                        <h5>Élevage de poules BIO</h5>
                        <p class="text-muted small">Formation complète sur l'élevage biologique</p>
                        <div class="progress mb-2" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: 75%"></div>
                        </div>
                        <small class="text-muted">75% complété</small>
                        <div class="mt-2">
                            <button class="btn btn-primary btn-sm w-100">
                                <i class="fas fa-play me-1"></i>
                                Continuer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="course-card">
                    <div class="course-image">
                        <i class="fas fa-carrot"></i>
                    </div>
                    <div class="p-3">
                        <h5>Culture de tomates</h5>
                        <p class="text-muted small">Techniques modernes de culture</p>
                        <div class="progress mb-2" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: 100%"></div>
                        </div>
                        <small class="text-muted">100% complété</small>
                        <div class="mt-2">
                            <button class="btn btn-success btn-sm w-100">
                                <i class="fas fa-certificate me-1"></i>
                                Certificat
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="course-card">
                    <div class="course-image">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div class="p-3">
                        <h5>Santé animale</h5>
                        <p class="text-muted small">Prévention et traitements</p>
                        <div class="progress mb-2" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: 30%"></div>
                        </div>
                        <small class="text-muted">30% complété</small>
                        <div class="mt-2">
                            <button class="btn btn-primary btn-sm w-100">
                                <i class="fas fa-play me-1"></i>
                                Continuer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="text-center">
            <a href="index.php?page=courses" class="btn btn-outline-primary me-2">
                <i class="fas fa-book me-2"></i>
                Explorer plus de cours
            </a>
            <a href="logout.php" class="btn btn-outline-danger">
                <i class="fas fa-sign-out-alt me-2"></i>
                Se déconnecter
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
