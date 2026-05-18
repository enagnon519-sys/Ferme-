<?php
// Page de succès de paiement améliorée
// session_start() déjà appelée dans index.php
require_once 'config/config.php';

// Vérifier si le paiement a été effectué
if (!isset($_SESSION['payment_success']) || $_SESSION['payment_success'] !== true) {
    header('Location: index.php?page=courses');
    exit;
}

// Récupérer les détails du paiement et du cours
$payment_details = $_SESSION['payment_details'] ?? [];
$course = $_SESSION['purchased_course'] ?? [];

// Nettoyer la session après affichage
unset($_SESSION['payment_success']);
unset($_SESSION['payment_details']);
unset($_SESSION['purchased_course']);

// Variables pour le header
$page_title = 'Paiement réussi - Ferme Engnon';
$page_description = 'Votre paiement a été traité avec succès';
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
            --vert-success: #10B981;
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
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Success Header */
        .success-header {
            background: linear-gradient(135deg, var(--vert-success), #059669);
            color: var(--blanc);
            padding: 6rem 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .success-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://picsum.photos/seed/payment-success/1920/600.jpg') center/cover;
            opacity: 0.3;
            z-index: 0;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }
        
        .success-icon {
            font-size: 5rem;
            margin-bottom: 2rem;
            animation: bounceIn 1s ease-out;
        }
        
        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .page-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .page-subtitle {
            font-size: 1.3rem;
            opacity: 0.95;
            margin-bottom: 2rem;
        }
        
        .transaction-id {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Main Content */
        .main-content {
            padding: 4rem 0;
        }
        
        .success-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        /* Course Details */
        .course-details {
            background: var(--blanc);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gris-clair);
        }
        
        .section-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gris-clair);
        }
        
        .section-header i {
            font-size: 1.5rem;
            color: var(--vert-citron);
        }
        
        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--noir);
        }
        
        .course-info {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .course-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 15px;
            flex-shrink: 0;
        }
        
        .course-meta {
            flex: 1;
        }
        
        .course-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--noir);
            margin-bottom: 0.5rem;
        }
        
        .course-badges {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }
        
        .course-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-video {
            background: var(--vert-citron-clair);
            color: var(--vert-citron-fonce);
        }
        
        .badge-pdf {
            background: #FFE4B5;
            color: #FF8C00;
        }
        
        .badge-animal {
            background: #E8F5E8;
            color: #2E7D32;
        }
        
        .badge-vegetal {
            background: #FFF3E0;
            color: #F57C00;
        }
        
        .course-details-list {
            display: grid;
            gap: 0.8rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--gris-clair);
        }
        
        .detail-label {
            color: var(--gris-moyen);
            font-size: 0.9rem;
        }
        
        .detail-value {
            font-weight: 600;
            color: var(--gris-fonce);
        }
        
        /* Payment Details */
        .payment-details {
            background: var(--blanc);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gris-clair);
        }
        
        .payment-info {
            display: grid;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .payment-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            background: var(--gris-clair);
            border-radius: 10px;
            border: 1px solid var(--vert-citron-clair);
        }
        
        .payment-label {
            font-weight: 600;
            color: var(--gris-fonce);
        }
        
        .payment-value {
            font-weight: 700;
            color: var(--vert-citron);
        }
        
        .payment-method-icon {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }
        
        .payment-method-icon.mtn { color: #F59E0B; }
        .payment-method-icon.moov { color: #3B82F6; }
        .payment-method-icon.orange { color: #F97316; }
        .payment-method-icon.card { color: #10B981; }
        
        .amount-section {
            background: linear-gradient(135deg, var(--vert-citron-clair), var(--blanc));
            padding: 1.5rem;
            border-radius: 15px;
            border: 1px solid var(--vert-citron-clair);
            margin-bottom: 2rem;
        }
        
        .amount-label {
            font-size: 0.9rem;
            color: var(--gris-fonce);
            margin-bottom: 0.5rem;
        }
        
        .amount-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--vert-citron);
            text-shadow: 1px 1px 2px rgba(154, 205, 50, 0.2);
        }
        
        /* Next Steps */
        .next-steps {
            background: var(--blanc);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gris-clair);
            margin-bottom: 3rem;
        }
        
        .steps-list {
            display: grid;
            gap: 1.5rem;
        }
        
        .step-item {
            display: flex;
            gap: 1rem;
            padding: 1.5rem;
            background: var(--gris-clair);
            border-radius: 15px;
            border: 1px solid var(--vert-citron-clair);
            transition: all 0.3s ease;
        }
        
        .step-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.1);
            background: var(--vert-citron-clair);
        }
        
        .step-number {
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
        
        .step-content {
            flex: 1;
        }
        
        .step-title {
            font-weight: 700;
            color: var(--gris-fonce);
            margin-bottom: 0.3rem;
        }
        
        .step-description {
            color: var(--gris-moyen);
            font-size: 0.9rem;
        }
        
        /* Actions */
        .actions-section {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
            color: var(--blanc);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(154, 205, 50, 0.4);
            background: linear-gradient(135deg, var(--vert-citron-fonce), var(--vert-citron));
        }
        
        .btn-secondary {
            background: var(--blanc);
            color: var(--vert-citron);
            border: 2px solid var(--vert-citron);
        }
        
        .btn-secondary:hover {
            background: var(--vert-citron);
            color: var(--blanc);
            transform: translateY(-2px);
        }
        
        /* Support */
        .support-section {
            background: var(--blanc);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gris-clair);
            text-align: center;
        }
        
        .support-content {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .support-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--noir);
            margin-bottom: 1rem;
        }
        
        .support-description {
            color: var(--gris-fonce);
            margin-bottom: 2rem;
        }
        
        .contact-methods {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        .contact-method {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.5rem;
            background: var(--gris-clair);
            border-radius: 25px;
            border: 1px solid var(--vert-citron-clair);
            text-decoration: none;
            color: var(--gris-fonce);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .contact-method:hover {
            background: var(--vert-citron-clair);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.1);
        }
        
        .contact-method i {
            color: var(--vert-citron);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .success-grid {
                grid-template-columns: 1fr;
            }
            
            .course-info {
                flex-direction: column;
                text-align: center;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
            }
            
            .contact-methods {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <!-- Success Header -->
    <header class="success-header">
        <div class="container">
            <div class="header-content">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1 class="page-title">Paiement réussi !</h1>
                <p class="page-subtitle">Votre formation a été achetée avec succès</p>
                <div class="transaction-id">
                    <i class="fas fa-receipt me-2"></i>
                    Transaction #<?php echo htmlspecialchars($payment_details['transaction_id'] ?? 'N/A'); ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="success-grid">
                <!-- Course Details -->
                <section class="course-details">
                    <div class="section-header">
                        <i class="fas fa-graduation-cap"></i>
                        <h2 class="section-title">Formation achetée</h2>
                    </div>
                    
                    <div class="course-info">
                        <img src="<?php echo $course['image_couverture'] ?? 'https://picsum.photos/seed/course/120/120.jpg'; ?>" 
                             alt="<?php echo $course['titre'] ?? 'Formation'; ?>" class="course-image">
                        <div class="course-meta">
                            <h3 class="course-title"><?php echo htmlspecialchars($course['titre'] ?? 'Formation'); ?></h3>
                            <div class="course-badges">
                                <span class="course-badge badge-<?php echo $course['type'] ?? 'video'; ?>">
                                    <i class="fas fa-<?php echo $course['type'] === 'video' ? 'video' : 'file-pdf'; ?>"></i>
                                    <?php echo $course['type'] === 'video' ? 'Vidéo' : 'PDF'; ?>
                                </span>
                                <span class="course-badge badge-<?php echo $course['categorie'] ?? 'animal'; ?>">
                                    <?php echo $course['categorie'] === 'animal' ? '🐄 Animal' : '🌱 Végétal'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="course-details-list">
                        <div class="detail-item">
                            <span class="detail-label">Instructeur:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($course['instructeur'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Durée:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($course['duree'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Niveau:</span>
                            <span class="detail-value"><?php echo ucfirst($course['niveau'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Modules:</span>
                            <span class="detail-value"><?php echo count($course['modules'] ?? []); ?></span>
                        </div>
                    </div>
                </section>

                <!-- Payment Details -->
                <section class="payment-details">
                    <div class="section-header">
                        <i class="fas fa-receipt"></i>
                        <h2 class="section-title">Détails du paiement</h2>
                    </div>
                    
                    <div class="payment-info">
                        <div class="payment-item">
                            <span class="payment-label">Méthode:</span>
                            <span class="payment-value">
                                <span class="payment-method-icon <?php echo $payment_details['method'] ?? 'card'; ?>">
                                    <?php
                                    $method = $payment_details['method'] ?? 'card';
                                    if ($method === 'mtn') echo '<i class="fas fa-mobile-alt"></i> MTN Mobile Money';
                                    elseif ($method === 'moov') echo '<i class="fas fa-mobile-alt"></i> Moov Money';
                                    elseif ($method === 'orange') echo '<i class="fas fa-mobile-alt"></i> Orange Money';
                                    else echo '<i class="fas fa-credit-card"></i> Carte Bancaire';
                                    ?>
                                </span>
                            </span>
                        </div>
                        <div class="payment-item">
                            <span class="payment-label">Email:</span>
                            <span class="payment-value"><?php echo htmlspecialchars($payment_details['email'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="payment-item">
                            <span class="payment-label">Nom:</span>
                            <span class="payment-value"><?php echo htmlspecialchars($payment_details['full_name'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="payment-item">
                            <span class="payment-label">Date:</span>
                            <span class="payment-value"><?php echo date('d/m/Y H:i', strtotime($payment_details['date'] ?? 'now')); ?></span>
                        </div>
                    </div>
                    
                    <div class="amount-section">
                        <div class="amount-label">Montant payé</div>
                        <div class="amount-value">
                            <?php echo number_format($payment_details['amount'] ?? 0, 0, ',', ' '); ?> FCFA
                        </div>
                    </div>
                </section>
            </div>

            <!-- Next Steps -->
            <section class="next-steps">
                <div class="section-header">
                    <i class="fas fa-tasks"></i>
                    <h2 class="section-title">Prochaines étapes</h2>
                </div>
                
                <div class="steps-list">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h3 class="step-title">Vérifiez votre email</h3>
                            <p class="step-description">Vous recevrez un email de confirmation avec les détails de votre achat et les instructions d'accès.</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h3 class="step-title">Accédez à votre formation</h3>
                            <p class="step-description">Connectez-vous à votre espace étudiant pour commencer immédiatement votre formation.</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h3 class="step-title">Téléchargez votre certificat</h3>
                            <p class="step-description">Après avoir terminé la formation, obtenez votre certificat de completion.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Actions -->
            <section class="actions-section">
                <div class="actions-grid">
                    <a href="index.php?page=student-login" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Accéder à ma formation
                    </a>
                    <a href="index.php?page=courses" class="btn btn-secondary">
                        <i class="fas fa-plus-circle"></i>
                        Explorer d'autres formations
                    </a>
                </div>
            </section>

            <!-- Support -->
            <section class="support-section">
                <div class="support-content">
                    <div class="section-header">
                        <i class="fas fa-headset"></i>
                        <h2 class="section-title">Besoin d'aide ?</h2>
                    </div>
                    <p class="support-description">
                        Notre équipe de support est disponible 24/7 pour vous accompagner dans votre parcours d'apprentissage.
                    </p>
                    <div class="contact-methods">
                        <a href="mailto:support@ferme-engnon.bj" class="contact-method">
                            <i class="fas fa-envelope"></i>
                            Email
                        </a>
                        <a href="tel:+229XXXXXXXX" class="contact-method">
                            <i class="fas fa-phone"></i>
                            Téléphone
                        </a>
                        <a href="https://wa.me/229XXXXXXXX" class="contact-method">
                            <i class="fab fa-whatsapp"></i>
                            WhatsApp
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
