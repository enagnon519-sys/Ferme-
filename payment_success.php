<?php
// Page de confirmation de paiement réussi
// session_start() déjà appelée dans index.php
require_once 'config/config.php';

// Vérifier si le paiement a été effectué
if (!isset($_SESSION['payment_success']) || !$_SESSION['payment_success']) {
    header('Location: index.php?page=courses');
    exit;
}

$course = $_SESSION['purchased_course'] ?? null;
$payment_details = $_SESSION['payment_details'] ?? null;

// Nettoyer la session après affichage
unset($_SESSION['payment_success']);
unset($_SESSION['purchased_course']);
unset($_SESSION['payment_details']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Réussi - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #84cc16;
            --success-color: #10b981;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        
        .success-header {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
            padding: 4rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .success-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://picsum.photos/seed/success/1920/600.jpg') center/cover;
            opacity: 0.1;
            z-index: 0;
        }
        
        .success-content {
            position: relative;
            z-index: 1;
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 3rem;
            backdrop-filter: blur(10px);
        }
        
        .success-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }
        
        .success-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .receipt-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .receipt-header {
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .receipt-logo {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .receipt-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }
        
        .receipt-subtitle {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .receipt-body {
            margin-bottom: 2rem;
        }
        
        .receipt-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .receipt-item:last-child {
            border-bottom: none;
        }
        
        .receipt-label {
            font-weight: 600;
            color: #374151;
        }
        
        .receipt-value {
            color: #6b7280;
        }
        
        .receipt-total {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
        }
        
        .receipt-total .receipt-item {
            border-bottom: none;
            font-size: 1.25rem;
            font-weight: 700;
        }
        
        .receipt-total .receipt-value {
            color: var(--success-color);
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.75rem 2rem;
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
        
        .next-steps {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .step-item {
            display: flex;
            align-items: start;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .step-icon {
            width: 40px;
            height: 40px;
            background: rgba(132, 204, 22, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            flex-shrink: 0;
        }
        
        .step-content h6 {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .step-content p {
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 0;
        }
        
        @media (max-width: 768px) {
            .success-title {
                font-size: 2rem;
            }
            
            .success-subtitle {
                font-size: 1rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .receipt-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.25rem;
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
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="courses.php">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my_courses.php">Mes cours</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="login.php">
                            <i class="fas fa-user me-1"></i>
                            Mon compte
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Success Header -->
    <div class="success-header">
        <div class="container">
            <div class="success-content">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h1 class="success-title">Paiement Réussi!</h1>
                <p class="success-subtitle">Votre formation a été achetée avec succès</p>
            </div>
        </div>
    </div>
    
    <!-- Receipt Section -->
    <section class="container my-5">
        <div class="receipt-section">
            <div class="receipt-header">
                <div class="receipt-logo">
                    <i class="fas fa-leaf"></i>
                </div>
                <h2 class="receipt-title">Reçu de paiement</h2>
                <p class="receipt-subtitle">Transaction #<?php echo $payment_details['transaction_id']; ?></p>
            </div>
            
            <div class="receipt-body">
                <div class="receipt-item">
                    <span class="receipt-label">Date de paiement</span>
                    <span class="receipt-value"><?php echo date('d/m/Y H:i', strtotime($payment_details['date'])); ?></span>
                </div>
                
                <div class="receipt-item">
                    <span class="receipt-label">Nom du client</span>
                    <span class="receipt-value"><?php echo htmlspecialchars($payment_details['full_name']); ?></span>
                </div>
                
                <div class="receipt-item">
                    <span class="receipt-label">Email</span>
                    <span class="receipt-value"><?php echo htmlspecialchars($payment_details['email']); ?></span>
                </div>
                
                <div class="receipt-item">
                    <span class="receipt-label">Téléphone</span>
                    <span class="receipt-value"><?php echo htmlspecialchars($payment_details['phone']); ?></span>
                </div>
                
                <div class="receipt-item">
                    <span class="receipt-label">Méthode de paiement</span>
                    <span class="receipt-value"><?php echo ucfirst($payment_details['method']); ?> Money</span>
                </div>
                
                <hr>
                
                <div class="receipt-item">
                    <span class="receipt-label">Formation achetée</span>
                    <span class="receipt-value"><?php echo htmlspecialchars($course['titre']); ?></span>
                </div>
                
                <div class="receipt-item">
                    <span class="receipt-label">Type</span>
                    <span class="receipt-value"><?php echo $course['type'] === 'video' ? 'Vidéo' : 'PDF'; ?></span>
                </div>
                
                <div class="receipt-item">
                    <span class="receipt-label">Durée</span>
                    <span class="receipt-value"><?php echo $course['duree']; ?></span>
                </div>
                
                <div class="receipt-item">
                    <span class="receipt-label">Instructeur</span>
                    <span class="receipt-value"><?php echo htmlspecialchars($course['instructeur']); ?></span>
                </div>
                
                <div class="receipt-total">
                    <div class="receipt-item">
                        <span class="receipt-label">Total payé</span>
                        <span class="receipt-value"><?php echo number_format($payment_details['amount'], 0, ',', ' '); ?> FCFA</span>
                    </div>
                </div>
            </div>
            
            <div class="text-center">
                <button class="btn btn-outline-primary" onclick="window.print()">
                    <i class="fas fa-print me-2"></i>
                    Imprimer le reçu
                </button>
                <button class="btn btn-outline-primary ms-2" onclick="downloadReceipt()">
                    <i class="fas fa-download me-2"></i>
                    Télécharger PDF
                </button>
            </div>
        </div>
    </section>
    
    <!-- Next Steps -->
    <section class="container mb-5">
        <div class="next-steps">
            <h4 class="mb-4">
                <i class="fas fa-rocket me-2"></i>
                Prochaines étapes
            </h4>
            
            <div class="step-item">
                <div class="step-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="step-content">
                    <h6>1. Vérifiez votre email</h6>
                    <p>Vous recevrez un email de confirmation avec les détails de votre achat et un lien d'accès à la formation.</p>
                </div>
            </div>
            
            <div class="step-item">
                <div class="step-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="step-content">
                    <h6>2. Créez votre compte étudiant</h6>
                    <p>Si vous n'avez pas encore de compte, créez-le rapidement pour accéder à votre formation.</p>
                </div>
            </div>
            
            <div class="step-item">
                <div class="step-icon">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="step-content">
                    <h6>3. Commencez votre formation</h6>
                    <p>Accédez à votre espace personnel et commencez à apprendre à votre rythme.</p>
                </div>
            </div>
            
            <div class="step-item">
                <div class="step-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="step-content">
                    <h6>4. Obtenez votre certificat</h6>
                    <p>À la fin de la formation, recevez un certificat de completion.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Action Buttons -->
    <section class="container mb-5">
        <div class="action-buttons">
            <a href="my_courses.php" class="btn btn-primary btn-lg">
                <i class="fas fa-graduation-cap me-2"></i>
                Accéder à ma formation
            </a>
            <a href="courses.php" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-search me-2"></i>
                Explorer d'autres cours
            </a>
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
        function downloadReceipt() {
            // Simuler le téléchargement du reçu PDF
            const receiptData = {
                transaction_id: '<?php echo $payment_details['transaction_id']; ?>',
                date: '<?php echo $payment_details['date']; ?>',
                customer: '<?php echo $payment_details['full_name']; ?>',
                email: '<?php echo $payment_details['email']; ?>',
                course: '<?php echo $course['titre']; ?>',
                amount: '<?php echo $payment_details['amount']; ?>',
                method: '<?php echo $payment_details['method']; ?>'
            };
            
            // Créer un blob avec les données du reçu
            const receiptContent = `
Reçu de paiement - <?php echo SITE_NAME; ?>
================================
Transaction: ${receiptData.transaction_id}
Date: ${receiptData.date}
Client: ${receiptData.customer}
Email: ${receiptData.email}
Formation: ${receiptData.course}
Montant: ${receiptData.amount} FCFA
Méthode: ${receiptData.method} Money
================================
Merci pour votre achat!
            `;
            
            const blob = new Blob([receiptContent], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `recu_${receiptData.transaction_id}.txt`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }
        
        // Confettis animation
        function createConfetti() {
            const colors = ['#84cc16', '#10b981', '#f59e0b', '#3b82f6', '#ef4444'];
            const confettiCount = 100;
            
            for (let i = 0; i < confettiCount; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    confetti.style.position = 'fixed';
                    confetti.style.width = '10px';
                    confetti.style.height = '10px';
                    confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.left = Math.random() * 100 + '%';
                    confetti.style.top = '-10px';
                    confetti.style.opacity = Math.random() + 0.5;
                    confetti.style.transform = `rotate(${Math.random() * 360}deg)`;
                    confetti.style.transition = 'all 2s ease-out';
                    document.body.appendChild(confetti);
                    
                    setTimeout(() => {
                        confetti.style.top = '100%';
                        confetti.style.transform = `rotate(${Math.random() * 720}deg)`;
                        confetti.style.opacity = '0';
                    }, 100);
                    
                    setTimeout(() => {
                        document.body.removeChild(confetti);
                    }, 2100);
                }, i * 30);
            }
        }
        
        // Lancer les confettis au chargement
        window.addEventListener('load', createConfetti);
    </script>
</body>
</html>
