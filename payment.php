<?php
// Page de paiement pour les cours en ligne
// session_start() déjà appelée dans index.php
require_once 'config/config.php';

// Vérifier si un cours est sélectionné
$course_id = $_GET['course_id'] ?? 0;
if ($course_id <= 0) {
    header('Location: index.php?page=courses');
    exit;
}

// Données de démonstration pour les cours
$courses = [
    [
        'id' => 1,
        'titre' => 'Élevage de poules biologiques',
        'description' => 'Formation complète sur l\'élevage de poules en agriculture biologique',
        'categorie' => 'animal',
        'type' => 'video',
        'prix' => 15000,
        'duree' => '4 heures',
        'niveau' => 'débutant',
        'instructeur' => 'Dr. Jean Koffi',
        'image_couverture' => 'https://picsum.photos/seed/poules-bio/400/300.jpg'
    ],
    [
        'id' => 2,
        'titre' => 'Culture de tomates BIO - Guide complet',
        'description' => 'PDF détaillé sur la culture de tomates biologiques',
        'categorie' => 'vegetal',
        'type' => 'pdf',
        'prix' => 7500,
        'duree' => '50 pages',
        'niveau' => 'intermédiaire',
        'instructeur' => 'Marie Sossou',
        'image_couverture' => 'https://picsum.photos/seed/tomates-bio/400/300.jpg'
    ]
];

// Récupérer les détails du cours
$course = null;
foreach ($courses as $c) {
    if ($c['id'] == $course_id) {
        $course = $c;
        break;
    }
}

if (!$course) {
    header('Location: courses.php');
    exit;
}

// Traitement du paiement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $email = $_POST['email'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    
    $error = '';
    $success = '';
    
    // Validation
    if (empty($payment_method) || empty($phone_number) || empty($email) || empty($full_name)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'adresse email n'est pas valide.";
    } else {
        // Simuler le traitement du paiement
        $_SESSION['payment_success'] = true;
        $_SESSION['purchased_course'] = $course;
        $_SESSION['payment_details'] = [
            'method' => $payment_method,
            'phone' => $phone_number,
            'email' => $email,
            'full_name' => $full_name,
            'amount' => $course['prix'],
            'date' => date('Y-m-d H:i:s'),
            'transaction_id' => 'TXN' . time() . rand(1000, 9999)
        ];
        
        header('Location: index.php?page=payment-success');
        exit;
    }
}

// Variable pour contrôler l'affichage
$display_content = true;

// Afficher le contenu seulement si pas déjà affiché
if ($display_content && !defined('PAYMENT_CONTENT_DISPLAYED')) {
    define('PAYMENT_CONTENT_DISPLAYED', true);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - <?php echo $course['titre']; ?> - <?php echo SITE_NAME; ?></title>
    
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
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        
        .payment-header {
            background: linear-gradient(135deg, var(--primary-color), #65a30d);
            color: white;
            padding: 2rem 0;
        }
        
        .payment-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .course-summary {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .course-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        
        .payment-form {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .payment-method {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .payment-method:hover {
            border-color: var(--primary-color);
            background: rgba(132, 204, 22, 0.05);
        }
        
        .payment-method.selected {
            border-color: var(--primary-color);
            background: rgba(132, 204, 22, 0.1);
        }
        
        .payment-method i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #6b7280;
        }
        
        .payment-method.selected i {
            color: var(--primary-color);
        }
        
        .payment-method.mtn i { color: #f59e0b; }
        .payment-method.moov i { color: #3b82f6; }
        .payment-method.orange i { color: #f97316; }
        .payment-method.card i { color: #10b981; }
        
        .form-label {
            font-weight: 600;
            color: #374151;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(132, 204, 22, 0.25);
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
        
        .security-badges {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .security-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: #f8fafc;
            border-radius: 8px;
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        .price-display {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 1rem 0;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        
        .step {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
        }
        
        .step.active .step-number {
            background: var(--primary-color);
            color: white;
        }
        
        .step.completed .step-number {
            background: var(--success-color);
            color: white;
        }
        
        .step-line {
            width: 50px;
            height: 2px;
            background: #e5e7eb;
        }
        
        .step.completed .step-line {
            background: var(--success-color);
        }
        
        @media (max-width: 768px) {
            .payment-methods {
                grid-template-columns: 1fr;
            }
            
            .security-badges {
                flex-direction: column;
            }
            
            .price-display {
                font-size: 2rem;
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
        </div>
    </nav>
    
    <!-- Payment Header -->
    <div class="payment-header">
        <div class="payment-container">
            <div class="text-center">
                <h1 class="h3 mb-2">Finaliser votre achat</h1>
                <p class="mb-0">Paiement sécurisé pour votre formation</p>
            </div>
        </div>
    </div>
    
    <!-- Step Indicator -->
    <div class="container mt-4">
        <div class="step-indicator">
            <div class="step completed">
                <div class="step-number">1</div>
                <span>Panier</span>
            </div>
            <div class="step-line"></div>
            <div class="step completed">
                <div class="step-number">2</div>
                <span>Informations</span>
            </div>
            <div class="step-line"></div>
            <div class="step active">
                <div class="step-number">3</div>
                <span>Paiement</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-number">4</div>
                <span>Confirmation</span>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container my-5">
        <div class="row">
            <!-- Course Summary -->
            <div class="col-lg-5">
                <div class="course-summary">
                    <h5 class="mb-4">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Récapitulatif de la commande
                    </h5>
                    
                    <img src="<?php echo $course['image_couverture']; ?>" alt="<?php echo $course['titre']; ?>" class="course-image">
                    
                    <h6><?php echo htmlspecialchars($course['titre']); ?></h6>
                    
                    <div class="d-flex gap-3 mb-3">
                        <span class="badge bg-info">
                            <i class="fas fa-<?php echo $course['type'] === 'video' ? 'video' : 'file-pdf'; ?> me-1"></i>
                            <?php echo $course['type'] === 'video' ? 'Vidéo' : 'PDF'; ?>
                        </span>
                        <span class="badge bg-<?php echo $course['categorie'] === 'animal' ? 'success' : 'warning'; ?>">
                            <?php echo $course['categorie'] === 'animal' ? 'Animal' : 'Végétal'; ?>
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Instructeur:</small><br>
                        <strong><?php echo htmlspecialchars($course['instructeur']); ?></strong>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Durée:</small><br>
                        <strong><?php echo $course['duree']; ?></strong>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Niveau:</small><br>
                        <strong><?php echo ucfirst($course['niveau']); ?></strong>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total à payer</small>
                        </div>
                        <div class="price-display">
                            <?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA
                        </div>
                    </div>
                    
                    <div class="security-badges">
                        <div class="security-badge">
                            <i class="fas fa-lock"></i>
                            <span>Paiement sécurisé</span>
                        </div>
                        <div class="security-badge">
                            <i class="fas fa-shield-alt"></i>
                            <span>SSL protégé</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Payment Form -->
            <div class="col-lg-7">
                <div class="payment-form">
                    <h5 class="mb-4">
                        <i class="fas fa-credit-card me-2"></i>
                        Informations de paiement
                    </h5>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <!-- Personal Information -->
                        <div class="mb-4">
                            <h6 class="mb-3">Informations personnelles</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="full_name" class="form-label">Nom complet *</label>
                                        <input type="text" class="form-control" id="full_name" name="full_name" 
                                               placeholder="Jean Koffi" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               placeholder="jean@example.com" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="phone_number" class="form-label">Téléphone *</label>
                                <input type="tel" class="form-control" id="phone_number" name="phone_number" 
                                       placeholder="+229 XX XX XX XX" required>
                            </div>
                        </div>
                        
                        <!-- Payment Methods -->
                        <div class="mb-4">
                            <h6 class="mb-3">Méthode de paiement *</h6>
                            <div class="payment-methods">
                                <div class="payment-method mtn" onclick="selectPaymentMethod('mtn')">
                                    <input type="radio" name="payment_method" value="mtn" id="mtn" class="d-none">
                                    <i class="fas fa-mobile-alt"></i>
                                    <h6>MTN Mobile Money</h6>
                                    <p class="text-muted small mb-0">Paiement instantané</p>
                                </div>
                                <div class="payment-method moov" onclick="selectPaymentMethod('moov')">
                                    <input type="radio" name="payment_method" value="moov" id="moov" class="d-none">
                                    <i class="fas fa-mobile-alt"></i>
                                    <h6>Moov Money</h6>
                                    <p class="text-muted small mb-0">Paiement rapide</p>
                                </div>
                                <div class="payment-method orange" onclick="selectPaymentMethod('orange')">
                                    <input type="radio" name="payment_method" value="orange" id="orange" class="d-none">
                                    <i class="fas fa-mobile-alt"></i>
                                    <h6>Orange Money</h6>
                                    <p class="text-muted small mb-0">Paiement sécurisé</p>
                                </div>
                                <div class="payment-method card" onclick="selectPaymentMethod('card')">
                                    <input type="radio" name="payment_method" value="card" id="card" class="d-none">
                                    <i class="fas fa-credit-card"></i>
                                    <h6>Carte Bancaire</h6>
                                    <p class="text-muted small mb-0">Visa/Mastercard</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Additional Information -->
                        <div class="mb-4">
                            <h6 class="mb-3">Informations additionnelles</h6>
                            <div class="mb-3">
                                <label for="address" class="form-label">Adresse (optionnel)</label>
                                <input type="text" class="form-control" id="address" name="address" 
                                       placeholder="Cotonou, Bénin">
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter">
                                <label class="form-check-label" for="newsletter">
                                    Recevoir des offres spéciales et des nouvelles formations
                                </label>
                            </div>
                        </div>
                        
                        <!-- Terms -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    J'accepte les <a href="#" class="text-primary">conditions générales de vente</a> et la <a href="#" class="text-primary">politique de confidentialité</a>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-lock me-2"></i>
                                Payer <?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA
                            </button>
                        </div>
                        
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Votre paiement sera traité de manière sécurisée
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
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
        function selectPaymentMethod(method) {
            // Réinitialiser toutes les sélections
            document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('selected'));
            
            // Sélectionner la méthode choisie
            const selectedMethod = document.querySelector(`.payment-method:has(#${method})`);
            selectedMethod.classList.add('selected');
            document.getElementById(method).checked = true;
        }
        
        // Validation du formulaire
        document.querySelector('form').addEventListener('submit', function(e) {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentMethod) {
                e.preventDefault();
                alert('Veuillez sélectionner une méthode de paiement');
                return false;
            }
            
            const terms = document.getElementById('terms').checked;
            if (!terms) {
                e.preventDefault();
                alert('Veuillez accepter les conditions générales de vente');
                return false;
            }
            
            // Afficher un message de traitement
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement en cours...';
        });
        
        // Sélection automatique du premier moyen de paiement
        document.addEventListener('DOMContentLoaded', function() {
            selectPaymentMethod('mtn');
        });
    </script>
</body>
</html>
<?php
} // Fermeture de la condition d'affichage
?>
