<?php
// DASHBOARD ADMIN DÉFINITIF - SYSTÈME COMPLET
session_start();

// Vérification admin (simulation)
$is_admin = true; // En pratique, vérifier $_SESSION['admin_logged_in']

if (!$is_admin) {
    header('Location: login_definitif.php');
    exit;
}

// Statistiques du système
$system_stats = [
    'total_students' => 1189,
    'active_students' => 892,
    'total_courses' => 6,
    'total_revenue' => 28450000,
    'monthly_revenue' => 2370833,
    'completion_rate' => 78.5,
    'satisfaction_rate' => 98.2,
    'support_tickets' => 23,
    'pending_registrations' => 45
];

// Activités récentes
$recent_activities = [
    [
        'type' => 'student_registration',
        'user' => 'Marie Sossou',
        'action' => 'Nouvelle inscription',
        'time' => 'Il y a 5 minutes',
        'icon' => 'fas fa-user-plus',
        'color' => 'green'
    ],
    [
        'type' => 'course_enrollment',
        'user' => 'Paul Koffi',
        'action' => 'Inscription au cours: Élevage de poules BIO',
        'time' => 'Il y a 15 minutes',
        'icon' => 'fas fa-graduation-cap',
        'color' => 'blue'
    ],
    [
        'type' => 'payment',
        'user' => 'Amina Traoré',
        'action' => 'Paiement de 25,000 FCFA',
        'time' => 'Il y a 1 heure',
        'icon' => 'fas fa-credit-card',
        'color' => 'green'
    ],
    [
        'type' => 'support',
        'user' => 'Jean Boko',
        'action' => 'Nouveau ticket de support',
        'time' => 'Il y a 2 heures',
        'icon' => 'fas fa-headset',
        'color' => 'orange'
    ]
];

// Étudiants récents
$recent_students = [
    ['name' => 'Marie Sossou', 'email' => 'marie@example.com', 'join_date' => '2024-05-04', 'status' => 'active'],
    ['name' => 'Paul Koffi', 'email' => 'paul@example.com', 'join_date' => '2024-05-03', 'status' => 'active'],
    ['name' => 'Amina Traoré', 'email' => 'amina@example.com', 'join_date' => '2024-05-02', 'status' => 'pending'],
    ['name' => 'Jean Boko', 'email' => 'jean@example.com', 'join_date' => '2024-05-01', 'status' => 'active']
];

// Performance des cours
$course_performance = [
    ['title' => 'Élevage de poules BIO', 'students' => 234, 'completion' => 85, 'revenue' => 5850000],
    ['title' => 'Culture de tomates', 'students' => 189, 'completion' => 92, 'revenue' => 3402000],
    ['title' => 'Santé animale', 'students' => 156, 'completion' => 78, 'revenue' => 5460000]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Ferme Engnon</title>
    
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
            --blue-primary: #3b82f6;
            --blue-primary-dark: #2563eb;
            --orange-primary: #f97316;
            --red-primary: #ef4444;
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
        
        .sidebar {
            background: var(--white);
            border-right: 1px solid var(--gray-200);
            min-height: calc(100vh - 76px);
            padding: 0;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-item {
            border-bottom: 1px solid var(--gray-100);
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 24px;
            color: var(--gray-700);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .sidebar-link:hover {
            background: var(--gray-50);
            color: var(--green-primary);
        }
        
        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(132, 204, 22, 0.1), transparent);
            color: var(--green-primary);
            border-left: 4px solid var(--green-primary);
        }
        
        .main-content {
            padding: 40px;
        }
        
        .page-header {
            margin-bottom: 40px;
        }
        
        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 8px;
        }
        
        .page-subtitle {
            color: var(--gray-600);
            font-size: 1.1rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: var(--white);
            border: 2px solid var(--gray-100);
            border-radius: 16px;
            padding: 32px;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-color: var(--green-primary-light);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        
        .stat-icon.green {
            background: linear-gradient(135deg, rgba(132, 204, 22, 0.1), rgba(34, 197, 94, 0.05));
            color: var(--green-primary);
        }
        
        .stat-icon.blue {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(37, 99, 235, 0.05));
            color: var(--blue-primary);
        }
        
        .stat-icon.orange {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.1), rgba(234, 88, 12, 0.05));
            color: var(--orange-primary);
        }
        
        .stat-icon.red {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.05));
            color: var(--red-primary);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--black);
            margin-bottom: 8px;
        }
        
        .stat-label {
            color: var(--gray-600);
            font-weight: 600;
            font-size: 1rem;
        }
        
        .stat-change {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 12px;
        }
        
        .stat-change.positive {
            background: rgba(34, 197, 94, 0.1);
            color: var(--green-emerald);
        }
        
        .stat-change.negative {
            background: rgba(239, 68, 68, 0.1);
            color: var(--red-primary);
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 32px;
        }
        
        .card {
            background: var(--white);
            border: 2px solid var(--gray-100);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            padding: 24px;
            border-bottom: 1px solid var(--gray-100);
        }
        
        .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .card-body {
            padding: 24px;
        }
        
        .activity-item {
            display: flex;
            align-items: start;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--gray-100);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        
        .activity-icon.green {
            background: rgba(34, 197, 94, 0.1);
            color: var(--green-emerald);
        }
        
        .activity-icon.blue {
            background: rgba(59, 130, 246, 0.1);
            color: var(--blue-primary);
        }
        
        .activity-icon.orange {
            background: rgba(249, 115, 22, 0.1);
            color: var(--orange-primary);
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-user {
            font-weight: 600;
            color: var(--black);
            margin-bottom: 4px;
        }
        
        .activity-action {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 4px;
        }
        
        .activity-time {
            color: var(--gray-400);
            font-size: 0.8rem;
        }
        
        .student-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--gray-100);
        }
        
        .student-item:last-child {
            border-bottom: none;
        }
        
        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--green-primary), var(--green-primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            flex-shrink: 0;
        }
        
        .student-info {
            flex: 1;
        }
        
        .student-name {
            font-weight: 600;
            color: var(--black);
            margin-bottom: 4px;
        }
        
        .student-email {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 4px;
        }
        
        .student-date {
            color: var(--gray-400);
            font-size: 0.8rem;
        }
        
        .student-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .student-status.active {
            background: rgba(34, 197, 94, 0.1);
            color: var(--green-emerald);
        }
        
        .student-status.pending {
            background: rgba(249, 115, 22, 0.1);
            color: var(--orange-primary);
        }
        
        .performance-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .performance-table th {
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid var(--gray-200);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .performance-table td {
            padding: 16px 12px;
            border-bottom: 1px solid var(--gray-100);
        }
        
        .performance-table tr:hover {
            background: var(--gray-50);
        }
        
        .progress-bar {
            height: 8px;
            background: var(--gray-200);
            border-radius: 4px;
            overflow: hidden;
            width: 100px;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--green-primary), var(--green-emerald));
            border-radius: 4px;
        }
        
        .revenue {
            font-weight: 700;
            color: var(--green-primary);
        }
        
        @media (max-width: 1200px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container-fluid">
            <a href="index.php?page=accueil" class="navbar-brand">
                <i class="fas fa-seedling"></i>
                Ferme Engnon Admin
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-shield me-2"></i>
                        Administrateur
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Paramètres</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 p-0">
                <div class="sidebar">
                    <ul class="sidebar-menu">
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link active">
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-users"></i>
                                Étudiants
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-book"></i>
                                Cours
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-credit-card"></i>
                                Paiements
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-certificate"></i>
                                Certificats
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-headset"></i>
                                Support
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-chart-line"></i>
                                Rapports
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-cog"></i>
                                Paramètres
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Page Header -->
                    <div class="page-header">
                        <h1 class="page-title">Tableau de Bord</h1>
                        <p class="page-subtitle">Vue d'ensemble de votre plateforme d'e-learning</p>
                    </div>

                    <!-- Stats Grid -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-number"><?php echo number_format($system_stats['total_students'], 0, '.', ' '); ?></div>
                            <div class="stat-label">Total Étudiants</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +12.5% ce mois
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon blue">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-number"><?php echo $system_stats['total_courses']; ?></div>
                            <div class="stat-label">Cours Actifs</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +2 nouveaux
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon orange">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="stat-number"><?php echo number_format($system_stats['monthly_revenue'], 0, '.', ' '); ?></div>
                            <div class="stat-label">Revenu Mensuel</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +8.3% ce mois
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon red">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div class="stat-number"><?php echo $system_stats['support_tickets']; ?></div>
                            <div class="stat-label">Tickets Support</div>
                            <div class="stat-change negative">
                                <i class="fas fa-arrow-up"></i>
                                +5 en attente
                            </div>
                        </div>
                    </div>

                    <!-- Content Grid -->
                    <div class="content-grid">
                        <!-- Recent Activities -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-clock"></i>
                                    Activités Récentes
                                </h3>
                            </div>
                            <div class="card-body">
                                <?php foreach ($recent_activities as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-icon <?php echo $activity['color']; ?>">
                                        <i class="<?php echo $activity['icon']; ?>"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-user"><?php echo htmlspecialchars($activity['user']); ?></div>
                                        <div class="activity-action"><?php echo htmlspecialchars($activity['action']); ?></div>
                                        <div class="activity-time"><?php echo htmlspecialchars($activity['time']); ?></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Recent Students -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-user-graduate"></i>
                                    Étudiants Récents
                                </h3>
                            </div>
                            <div class="card-body">
                                <?php foreach ($recent_students as $student): ?>
                                <div class="student-item">
                                    <div class="student-avatar">
                                        <?php echo strtoupper(substr($student['name'], 0, 1)); ?>
                                    </div>
                                    <div class="student-info">
                                        <div class="student-name"><?php echo htmlspecialchars($student['name']); ?></div>
                                        <div class="student-email"><?php echo htmlspecialchars($student['email']); ?></div>
                                        <div class="student-date">Inscription: <?php echo $student['join_date']; ?></div>
                                    </div>
                                    <span class="student-status <?php echo $student['status']; ?>">
                                        <?php echo $student['status'] === 'active' ? 'Actif' : 'En attente'; ?>
                                    </span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Course Performance -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar"></i>
                                Performance des Cours
                            </h3>
                        </div>
                        <div class="card-body">
                            <table class="performance-table">
                                <thead>
                                    <tr>
                                        <th>Cours</th>
                                        <th>Étudiants</th>
                                        <th>Taux de complétion</th>
                                        <th>Revenus</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($course_performance as $course): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($course['title']); ?></td>
                                        <td><?php echo $course['students']; ?></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <div class="progress-bar">
                                                    <div class="progress-fill" style="width: <?php echo $course['completion']; ?>%"></div>
                                                </div>
                                                <span><?php echo $course['completion']; ?>%</span>
                                            </div>
                                        </td>
                                        <td class="revenue"><?php echo number_format($course['revenue'], 0, '.', ' '); ?> FCFA</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
