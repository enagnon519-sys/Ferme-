<?php
// Page de paiement moderne - Design inspiré Stripe/PayPal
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

// Récupérer les détails du cours
$course = null;
foreach ($courses as $c) {
    if ($c['id'] == $course_id) {
        $course = $c;
        break;
    }
}

if (!$course) {
    header('Location: index.php?page=courses');
    exit;
}

// Traitement du paiement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $email = $_POST['email'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $card_number = $_POST['card_number'] ?? '';
    $card_expiry = $_POST['card_expiry'] ?? '';
    $card_cvv = $_POST['card_cvv'] ?? '';
    $card_name = $_POST['card_name'] ?? '';
    
    $error = '';
    $success = '';
    
    // Validation
    if (empty($payment_method) || empty($email) || empty($full_name)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'adresse email n'est pas valide.";
    } elseif ($payment_method === 'card' && (empty($card_number) || empty($card_expiry) || empty($card_cvv) || empty($card_name))) {
        $error = "Veuillez remplir toutes les informations de la carte bancaire.";
    } elseif (in_array($payment_method, ['mtn', 'moov', 'orange']) && empty($phone_number)) {
        $error = "Veuillez fournir votre numéro de téléphone.";
    } else {
        // Simuler le traitement du paiement
        $_SESSION['payment_success'] = true;
        $_SESSION['purchased_course'] = $course;
        $_SESSION['payment_details'] = [
            'method' => $payment_method,
            'phone' => $phone_number,
            'email' => $email,
            'full_name' => $full_name,
            'card_number' => $card_number ? substr($card_number, -4) : null,
            'amount' => $course['prix'],
            'date' => date('Y-m-d H:i:s'),
            'transaction_id' => 'TXN' . time() . rand(1000, 9999),
            'status' => 'completed'
        ];
        
        header('Location: index.php?page=payment-success');
        exit;
    }
}

// Variables pour le header
$page_title = 'Paiement sécurisé - ' . $course['titre'];
$page_description = 'Paiement 100% sécurisé pour votre formation';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $page_description; ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #635BFF;
            --primary-dark: #4F46E5;
            --primary-light: #818CF8;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --dark: #1F2937;
            --gray-50: #F9FAFB;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-300: #D1D5DB;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --gray-700: #374151;
            --gray-800: #1F2937;
            --gray-900: #111827;
            --white: #FFFFFF;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --radius-sm: 0.375rem;
            --radius: 0.5rem;
            --radius-md: 0.75rem;
            --radius-lg: 1rem;
            --radius-xl: 1.5rem;
            --radius-2xl: 2rem;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--gray-50);
            color: var(--gray-900);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Header */
        .payment-header {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        
        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--gray-900);
            text-decoration: none;
        }
        
        .logo i {
            color: var(--primary);
            font-size: 1.5rem;
        }
        
        .security-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--gray-50);
            border-radius: var(--radius-lg);
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--gray-600);
            border: 1px solid var(--gray-200);
        }
        
        .security-badge i {
            color: var(--success);
        }
        
        /* Progress Bar */
        .progress-section {
            background: var(--white);
            padding: 2rem 0;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .progress-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .progress-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .progress-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }
        
        .progress-subtitle {
            color: var(--gray-600);
            font-size: 1rem;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }
        
        .progress-line {
            position: absolute;
            top: 1.5rem;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--gray-200);
            z-index: 0;
        }
        
        .progress-line-fill {
            height: 100%;
            background: var(--primary);
            width: 66.67%;
            transition: width 0.3s ease;
        }
        
        .progress-step {
            position: relative;
            z-index: 1;
            text-align: center;
            flex: 1;
        }
        
        .step-circle {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        
        .step-circle.completed {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 0 0 4px rgba(99, 91, 255, 0.1);
        }
        
        .step-circle.active {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 0 0 8px rgba(99, 91, 255, 0.1);
            animation: pulse 2s infinite;
        }
        
        .step-circle.pending {
            background: var(--white);
            color: var(--gray-400);
            border: 2px solid var(--gray-300);
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 8px rgba(99, 91, 255, 0.1); }
            50% { box-shadow: 0 0 0 12px rgba(99, 91, 255, 0.1); }
            100% { box-shadow: 0 0 0 8px rgba(99, 91, 255, 0.1); }
        }
        
        .step-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--gray-600);
        }
        
        .step-circle.completed + .step-label,
        .step-circle.active + .step-label {
            color: var(--primary);
            font-weight: 600;
        }
        
        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 2rem 6rem;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
            min-height: calc(100vh - 200px);
        }
        
        /* Payment Form */
        .payment-form-section {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }
        
        .form-header {
            padding: 2rem 2rem 1rem;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .form-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }
        
        .form-subtitle {
            color: var(--gray-600);
            font-size: 0.875rem;
        }
        
        .form-body {
            padding: 2rem;
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .section-title i {
            color: var(--primary);
            font-size: 1rem;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--gray-700);
            font-size: 0.875rem;
        }
        
        .required {
            color: var(--danger);
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--gray-300);
            border-radius: var(--radius-md);
            font-size: 0.875rem;
            transition: all 0.2s ease;
            background: var(--white);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 91, 255, 0.1);
        }
        
        .form-input.error {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }
        
        .error-message {
            color: var(--danger);
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: none;
        }
        
        .form-input.error + .error-message {
            display: block;
        }
        
        /* Payment Methods */
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .payment-method {
            position: relative;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            background: var(--white);
        }
        
        .payment-method:hover {
            border-color: var(--primary-light);
            background: var(--gray-50);
        }
        
        .payment-method.selected {
            border-color: var(--primary);
            background: var(--gray-50);
            box-shadow: 0 0 0 3px rgba(99, 91, 255, 0.1);
        }
        
        .payment-method input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        
        .payment-method-content {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .payment-icon {
            width: 3rem;
            height: 3rem;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        
        .payment-icon.mtn { background: #FEF3C7; color: #F59E0B; }
        .payment-icon.moov { background: #DBEAFE; color: #3B82F6; }
        .payment-icon.orange { background: #FED7AA; color: #F97316; }
        .payment-icon.card { background: #D1FAE5; color: #10B981; }
        
        .payment-info {
            flex: 1;
        }
        
        .payment-name {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
            font-size: 0.875rem;
        }
        
        .payment-desc {
            color: var(--gray-500);
            font-size: 0.75rem;
        }
        
        .payment-check {
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 50%;
            border: 2px solid var(--gray-300);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        
        .payment-method.selected .payment-check {
            border-color: var(--primary);
            background: var(--primary);
        }
        
        .payment-check::after {
            content: '';
            width: 0.375rem;
            height: 0.375rem;
            background: var(--white);
            border-radius: 50%;
            opacity: 0;
            transform: scale(0);
            transition: all 0.2s ease;
        }
        
        .payment-method.selected .payment-check::after {
            opacity: 1;
            transform: scale(1);
        }
        
        /* Dynamic Fields */
        .dynamic-fields {
            display: none;
            padding: 1.5rem;
            background: var(--gray-50);
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-200);
            margin-top: 1rem;
        }
        
        .dynamic-fields.show {
            display: block;
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .card-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 1rem;
        }
        
        /* Checkbox */
        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        
        .checkbox-input {
            margin-top: 0.125rem;
            width: 1rem;
            height: 1rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--gray-300);
            cursor: pointer;
        }
        
        .checkbox-label {
            font-size: 0.875rem;
            color: var(--gray-600);
            line-height: 1.5;
            cursor: pointer;
        }
        
        .checkbox-label a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .checkbox-label a:hover {
            text-decoration: underline;
        }
        
        /* Submit Button */
        .submit-section {
            padding: 2rem;
            border-top: 1px solid var(--gray-200);
            background: var(--gray-50);
        }
        
        .submit-button {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: var(--radius-lg);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .submit-button:hover:not(:disabled) {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
        }
        
        .submit-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .submit-button.loading {
            background: var(--gray-400);
        }
        
        .submit-text {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .spinner {
            width: 1rem;
            height: 1rem;
            border: 2px solid var(--white);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            display: none;
        }
        
        .submit-button.loading .spinner {
            display: block;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .submit-note {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.75rem;
            color: var(--gray-500);
        }
        
        /* Order Summary */
        .order-summary {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            padding: 1.5rem;
            position: sticky;
            top: 6rem;
            height: fit-content;
        }
        
        .summary-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .summary-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--gray-900);
        }
        
        .summary-badge {
            background: var(--primary);
            color: var(--white);
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .course-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .course-image {
            width: 4rem;
            height: 4rem;
            border-radius: var(--radius-md);
            object-fit: cover;
            flex-shrink: 0;
        }
        
        .course-details {
            flex: 1;
        }
        
        .course-name {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
            font-size: 0.875rem;
            line-height: 1.4;
        }
        
        .course-meta {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .course-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.125rem 0.5rem;
            background: var(--gray-100);
            color: var(--gray-600);
            border-radius: var(--radius-sm);
            font-size: 0.625rem;
            font-weight: 500;
        }
        
        .price-section {
            background: var(--gray-50);
            padding: 1rem;
            border-radius: var(--radius-lg);
            margin-bottom: 1rem;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .price-row:last-child {
            margin-bottom: 0;
            padding-top: 0.5rem;
            border-top: 1px solid var(--gray-200);
            margin-top: 0.5rem;
        }
        
        .price-label {
            font-size: 0.875rem;
            color: var(--gray-600);
        }
        
        .price-value {
            font-weight: 600;
            color: var(--gray-900);
            font-size: 0.875rem;
        }
        
        .price-row:last-child .price-label {
            font-weight: 600;
            color: var(--gray-900);
        }
        
        .price-row:last-child .price-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .summary-footer {
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid var(--gray-200);
        }
        
        .summary-note {
            font-size: 0.75rem;
            color: var(--gray-500);
            margin-bottom: 1rem;
        }
        
        .summary-actions {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .summary-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .summary-link:hover {
            text-decoration: underline;
        }
        
        /* Footer */
        .payment-footer {
            background: var(--gray-900);
            color: var(--white);
            padding: 4rem 0 2rem;
            margin-top: 6rem;
        }
        
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .footer-brand {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
        }
        
        .footer-logo i {
            color: var(--primary);
        }
        
        .footer-description {
            color: var(--gray-400);
            line-height: 1.6;
            font-size: 0.875rem;
        }
        
        .footer-social {
            display: flex;
            gap: 1rem;
        }
        
        .social-link {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: var(--radius-md);
            background: var(--gray-800);
            color: var(--gray-400);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .social-link:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
        }
        
        .footer-column h4 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--white);
        }
        
        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .footer-link {
            color: var(--gray-400);
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.2s ease;
        }
        
        .footer-link:hover {
            color: var(--primary);
        }
        
        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid var(--gray-800);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .footer-copyright {
            color: var(--gray-400);
            font-size: 0.875rem;
        }
        
        .footer-legal {
            display: flex;
            gap: 2rem;
        }
        
        .footer-legal-link {
            color: var(--gray-400);
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.2s ease;
        }
        
        .footer-legal-link:hover {
            color: var(--primary);
        }
        
        /* Alert */
        .alert {
            padding: 1rem;
            border-radius: var(--radius-md);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .alert-danger {
            background: #FEF2F2;
            border: 1px solid #FEE2E2;
            color: var(--danger);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .order-summary {
                position: static;
                order: -1;
            }
            
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .header-container {
                padding: 1rem;
            }
            
            .payment-methods {
                grid-template-columns: 1fr;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .card-grid {
                grid-template-columns: 1fr;
            }
            
            .progress-steps {
                flex-direction: column;
                gap: 1rem;
            }
            
            .progress-line {
                display: none;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
            
            .footer-legal {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="payment-header">
        <div class="header-container">
            <a href="index.php?page=courses" class="logo">
                <i class="fas fa-leaf"></i>
                Ferme Engnon
            </a>
            <div class="security-badge">
                <i class="fas fa-lock"></i>
                Paiement 100% sécurisé
            </div>
        </div>
    </header>

    <!-- Progress Section -->
    <section class="progress-section">
        <div class="progress-container">
            <div class="progress-header">
                <h1 class="progress-title">Finaliser votre achat</h1>
                <p class="progress-subtitle">Vous êtes à quelques clics de votre formation</p>
            </div>
            <div class="progress-steps">
                <div class="progress-line">
                    <div class="progress-line-fill"></div>
                </div>
                <div class="progress-step">
                    <div class="step-circle completed">1</div>
                    <div class="step-label">Panier</div>
                </div>
                <div class="progress-step">
                    <div class="step-circle completed">2</div>
                    <div class="step-label">Informations</div>
                </div>
                <div class="progress-step">
                    <div class="step-circle active">3</div>
                    <div class="step-label">Paiement</div>
                </div>
                <div class="progress-step">
                    <div class="step-circle pending">4</div>
                    <div class="step-label">Confirmation</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Order Summary -->
        <aside class="order-summary">
            <div class="summary-header">
                <h2 class="summary-title">Récapitulatif</h2>
                <span class="summary-badge">1 article</span>
            </div>
            
            <div class="course-item">
                <img src="<?php echo $course['image_couverture']; ?>" alt="<?php echo $course['titre']; ?>" class="course-image">
                <div class="course-details">
                    <h3 class="course-name"><?php echo htmlspecialchars($course['titre']); ?></h3>
                    <div class="course-meta">
                        <span class="course-badge">
                            <i class="fas fa-<?php echo $course['type'] === 'video' ? 'video' : 'file-pdf'; ?>"></i>
                            <?php echo $course['type'] === 'video' ? 'Vidéo' : 'PDF'; ?>
                        </span>
                        <span class="course-badge">
                            <?php echo $course['categorie'] === 'animal' ? '🐄' : '🌱'; ?>
                            <?php echo ucfirst($course['categorie']); ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="price-section">
                <div class="price-row">
                    <span class="price-label">Sous-total</span>
                    <span class="price-value"><?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA</span>
                </div>
                <div class="price-row">
                    <span class="price-label">Frais de traitement</span>
                    <span class="price-value">0 FCFA</span>
                </div>
                <div class="price-row">
                    <span class="price-label">Total</span>
                    <span class="price-value"><?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA</span>
                </div>
            </div>
            
            <div class="summary-footer">
                <p class="summary-note">
                    <i class="fas fa-shield-alt me-1"></i>
                    Paiement sécurisé par cryptage SSL
                </p>
                <div class="summary-actions">
                    <a href="index.php?page=courses" class="summary-link">
                        <i class="fas fa-arrow-left"></i>
                        Continuer mes achats
                    </a>
                    <a href="#" class="summary-link">
                        <i class="fas fa-question-circle"></i>
                        Besoin d'aide ?
                    </a>
                </div>
            </div>
        </aside>

        <!-- Payment Form -->
        <section class="payment-form-section">
            <div class="form-header">
                <h2 class="form-title">Informations de paiement</h2>
                <p class="form-subtitle">Vos informations sont protégées et cryptées</p>
            </div>
            
            <div class="form-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" id="paymentForm">
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-user"></i>
                            Informations personnelles
                        </h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="full_name" class="form-label">
                                    Nom complet <span class="required">*</span>
                                </label>
                                <input type="text" id="full_name" name="full_name" class="form-input" 
                                       placeholder="Jean Koffi" required>
                                <span class="error-message">Veuillez entrer votre nom complet</span>
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label">
                                    Email <span class="required">*</span>
                                </label>
                                <input type="email" id="email" name="email" class="form-input" 
                                       placeholder="jean@example.com" required>
                                <span class="error-message">Veuillez entrer une adresse email valide</span>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="phone_number" class="form-label">
                                Téléphone <span class="required">*</span>
                            </label>
                            <input type="tel" id="phone_number" name="phone_number" class="form-input" 
                                   placeholder="+229 XX XX XX XX">
                            <span class="error-message">Veuillez entrer votre numéro de téléphone</span>
                        </div>
                    </div>
                    
                    <!-- Payment Methods -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-credit-card"></i>
                            Méthode de paiement <span class="required">*</span>
                        </h3>
                        <div class="payment-methods">
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="mtn" id="mtn">
                                <div class="payment-method-content">
                                    <div class="payment-icon mtn">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-name">MTN Mobile Money</div>
                                        <div class="payment-desc">Paiement instantané</div>
                                    </div>
                                </div>
                                <div class="payment-check"></div>
                            </label>
                            
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="moov" id="moov">
                                <div class="payment-method-content">
                                    <div class="payment-icon moov">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-name">Moov Money</div>
                                        <div class="payment-desc">Paiement rapide</div>
                                    </div>
                                </div>
                                <div class="payment-check"></div>
                            </label>
                            
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="orange" id="orange">
                                <div class="payment-method-content">
                                    <div class="payment-icon orange">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-name">Orange Money</div>
                                        <div class="payment-desc">Paiement sécurisé</div>
                                    </div>
                                </div>
                                <div class="payment-check"></div>
                            </label>
                            
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="card" id="card">
                                <div class="payment-method-content">
                                    <div class="payment-icon card">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-name">Carte bancaire</div>
                                        <div class="payment-desc">Visa/Mastercard</div>
                                    </div>
                                </div>
                                <div class="payment-check"></div>
                            </label>
                        </div>
                        
                        <!-- Mobile Payment Fields -->
                        <div class="dynamic-fields" id="mobileFields">
                            <div class="form-group">
                                <label for="mobile_phone" class="form-label">
                                    Numéro de téléphone mobile <span class="required">*</span>
                                </label>
                                <input type="tel" id="mobile_phone" name="phone_number" class="form-input" 
                                       placeholder="+229 XX XX XX XX" required>
                                <span class="error-message">Veuillez entrer votre numéro de téléphone</span>
                            </div>
                            <div class="form-group">
                                <label for="mobile_operator" class="form-label">Opérateur</label>
                                <select id="mobile_operator" class="form-input" disabled>
                                    <option value="">Sélectionnez d'abord une méthode</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Card Payment Fields -->
                        <div class="dynamic-fields" id="cardFields">
                            <div class="form-group">
                                <label for="card_name" class="form-label">
                                    Nom sur la carte <span class="required">*</span>
                                </label>
                                <input type="text" id="card_name" name="card_name" class="form-input" 
                                       placeholder="JEAN KOFFI" required>
                                <span class="error-message">Veuillez entrer le nom sur la carte</span>
                            </div>
                            <div class="form-group">
                                <label for="card_number" class="form-label">
                                    Numéro de carte <span class="required">*</span>
                                </label>
                                <input type="text" id="card_number" name="card_number" class="form-input" 
                                       placeholder="1234 5678 9012 3456" maxlength="19" required>
                                <span class="error-message">Veuillez entrer un numéro de carte valide</span>
                            </div>
                            <div class="card-grid">
                                <div class="form-group">
                                    <label for="card_expiry" class="form-label">
                                        Expiration <span class="required">*</span>
                                    </label>
                                    <input type="text" id="card_expiry" name="card_expiry" class="form-input" 
                                           placeholder="MM/AA" maxlength="5" required>
                                    <span class="error-message">Format: MM/AA</span>
                                </div>
                                <div class="form-group">
                                    <label for="card_cvv" class="form-label">
                                        CVV <span class="required">*</span>
                                    </label>
                                    <input type="text" id="card_cvv" name="card_cvv" class="form-input" 
                                           placeholder="123" maxlength="3" required>
                                    <span class="error-message">3 chiffres</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Terms -->
                    <div class="form-section">
                        <div class="checkbox-group">
                            <input type="checkbox" id="terms" name="terms" class="checkbox-input" required>
                            <label for="terms" class="checkbox-label">
                                J'accepte les <a href="#">conditions générales de vente</a> et la <a href="#">politique de confidentialité</a>
                            </label>
                        </div>
                        <div class="checkbox-group">
                            <input type="checkbox" id="newsletter" name="newsletter" class="checkbox-input">
                            <label for="newsletter" class="checkbox-label">
                                Je souhaite recevoir des offres spéciales et des nouvelles formations
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="submit-section">
                <button type="submit" form="paymentForm" class="submit-button" id="submitBtn">
                    <span class="submit-text">
                        <i class="fas fa-lock"></i>
                        Payer <?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA
                    </span>
                    <div class="spinner"></div>
                </button>
                <p class="submit-note">
                    <i class="fas fa-info-circle"></i>
                    Votre paiement sera traité immédiatement et de manière sécurisée
                </p>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="payment-footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="index.php?page=accueil" class="footer-logo">
                        <i class="fas fa-leaf"></i>
                        Ferme Engnon
                    </a>
                    <p class="footer-description">
                        Excellence dans l'élevage et l'agriculture moderne au Bénin. 
                        Formations de qualité pour transformer votre passion en profession.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-link">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h4>Formations</h4>
                    <div class="footer-links">
                        <a href="index.php?page=courses" class="footer-link">Toutes les formations</a>
                        <a href="#" class="footer-link">Élevage animal</a>
                        <a href="#" class="footer-link">Culture végétale</a>
                        <a href="#" class="footer-link">Certifications</a>
                        <a href="#" class="footer-link">Programme VIP</a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h4>Ressources</h4>
                    <div class="footer-links">
                        <a href="#" class="footer-link">Centre d'aide</a>
                        <a href="#" class="footer-link">FAQ</a>
                        <a href="#" class="footer-link">Témoignages</a>
                        <a href="#" class="footer-link">Blog</a>
                        <a href="#" class="footer-link">Carrières</a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h4>Entreprise</h4>
                    <div class="footer-links">
                        <a href="index.php?page=a-propos" class="footer-link">À propos</a>
                        <a href="#" class="footer-link">Partenaires</a>
                        <a href="#" class="footer-link">Presse</a>
                        <a href="#" class="footer-link">Contact</a>
                        <a href="#" class="footer-link">Recrutement</a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-copyright">
                    © 2024 Ferme Engnon. Tous droits réservés.
                </div>
                <div class="footer-legal">
                    <a href="#" class="footer-legal-link">Mentions légales</a>
                    <a href="#" class="footer-legal-link">CGV</a>
                    <a href="#" class="footer-legal-link">Politique de confidentialité</a>
                    <a href="#" class="footer-legal-link">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Payment method selection
        function selectPaymentMethod(method) {
            // Remove all selections
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            
            // Add selection to chosen method
            const selectedMethod = document.querySelector(`.payment-method:has(#${method})`);
            selectedMethod.classList.add('selected');
            document.getElementById(method).checked = true;
            
            // Show/hide relevant fields
            const mobileFields = document.getElementById('mobileFields');
            const cardFields = document.getElementById('cardFields');
            
            if (method === 'card') {
                mobileFields.classList.remove('show');
                cardFields.classList.add('show');
            } else {
                cardFields.classList.remove('show');
                mobileFields.classList.add('show');
                document.getElementById('mobile_operator').value = method.toUpperCase();
            }
        }
        
        // Payment method click handlers
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                const input = this.querySelector('input[type="radio"]');
                selectPaymentMethod(input.value);
            });
        });
        
        // Card number formatting
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });
        
        // Card expiry formatting
        document.getElementById('card_expiry').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            e.target.value = value;
        });
        
        // CVV validation
        document.getElementById('card_cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
        
        // Form validation
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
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
            
            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.classList.add('loading');
            submitBtn.querySelector('.submit-text').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement en cours...';
        });
        
        // Input validation
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('error');
                } else {
                    this.classList.remove('error');
                }
            });
        });
        
        // Email validation
        document.getElementById('email').addEventListener('blur', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value && !emailRegex.test(this.value)) {
                this.classList.add('error');
            } else {
                this.classList.remove('error');
            }
        });
        
        // Initialize with MTN selected
        document.addEventListener('DOMContentLoaded', function() {
            selectPaymentMethod('mtn');
        });
    </script>
</body>
</html>
