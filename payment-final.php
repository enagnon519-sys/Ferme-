<?php
// Page de paiement finale - Thème vert citron/blanc/noir avec footer unifié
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
            --primary-color: var(--vert-citron);
            --accent-color: var(--vert-citron-fonce);
            --bg-white: var(--blanc);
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
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        .payment-header {
            background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
            color: var(--blanc);
            padding: 3rem 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .payment-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://picsum.photos/seed/payment-secure/1920/400.jpg') center/cover;
            opacity: 0.3;
            z-index: 0;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }
        
        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .page-subtitle {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-bottom: 1.5rem;
        }
        
        .security-badges {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        .security-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 25px;
            font-size: 0.9rem;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Steps */
        .steps-section {
            background: var(--blanc);
            padding: 2rem 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .steps-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        .step {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .step.completed .step-number {
            background: var(--vert-citron);
            color: var(--blanc);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
        }
        
        .step.active .step-number {
            background: var(--vert-citron-fonce);
            color: var(--blanc);
            box-shadow: 0 4px 15px rgba(124, 179, 66, 0.3);
            animation: pulse 2s infinite;
        }
        
        .step.pending .step-number {
            background: var(--gris-clair);
            color: var(--gris-moyen);
            border: 2px solid var(--gris-moyen);
        }
        
        .step-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gris-fonce);
        }
        
        .step.completed .step-label {
            color: var(--vert-citron);
        }
        
        .step.active .step-label {
            color: var(--vert-citron-fonce);
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        /* Main Content */
        .main-content {
            padding: 3rem 0;
            min-height: 60vh;
        }
        
        .payment-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 2rem;
            align-items: start;
        }
        
        /* Order Summary */
        .order-summary {
            background: var(--blanc);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gris-clair);
            position: sticky;
            top: 2rem;
        }
        
        .summary-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gris-clair);
        }
        
        .summary-header i {
            font-size: 1.5rem;
            color: var(--vert-citron);
        }
        
        .summary-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--noir);
        }
        
        .course-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .course-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 15px;
            flex-shrink: 0;
        }
        
        .course-details {
            flex: 1;
        }
        
        .course-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--noir);
            margin-bottom: 0.5rem;
        }
        
        .course-meta {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 0.5rem;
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
        
        .course-instructor {
            font-size: 0.9rem;
            color: var(--gris-moyen);
        }
        
        .price-section {
            background: linear-gradient(135deg, var(--vert-citron-clair), var(--blanc));
            padding: 1.5rem;
            border-radius: 15px;
            border: 1px solid var(--vert-citron-clair);
            margin-bottom: 1.5rem;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .price-row:last-child {
            margin-bottom: 0;
            padding-top: 1rem;
            border-top: 1px solid var(--gris-clair);
            margin-top: 1rem;
        }
        
        .price-label {
            color: var(--gris-fonce);
            font-size: 0.9rem;
        }
        
        .price-value {
            font-weight: 600;
            color: var(--gris-fonce);
            font-size: 0.9rem;
        }
        
        .price-row:last-child .price-label {
            font-weight: 700;
            color: var(--noir);
        }
        
        .price-row:last-child .price-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--vert-citron);
        }
        
        /* Payment Form */
        .payment-form {
            background: var(--blanc);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gris-clair);
        }
        
        .form-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gris-clair);
        }
        
        .form-header i {
            font-size: 1.5rem;
            color: var(--vert-citron);
        }
        
        .form-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--noir);
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--gris-fonce);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .section-title i {
            color: var(--vert-citron);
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
            font-weight: 600;
            color: var(--gris-fonce);
            font-size: 0.9rem;
        }
        
        .required {
            color: #DC3545;
        }
        
        .form-input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid var(--gris-clair);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--blanc);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--vert-citron);
            box-shadow: 0 0 0 4px rgba(154, 205, 50, 0.1);
        }
        
        /* Payment Methods */
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .payment-method {
            border: 2px solid var(--gris-clair);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .payment-method:hover {
            border-color: var(--vert-citron);
            background: rgba(154, 205, 50, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.1);
        }
        
        .payment-method.selected {
            border-color: var(--vert-citron);
            background: rgba(154, 205, 50, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.2);
        }
        
        .payment-method input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        
        .payment-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--gris-moyen);
            transition: color 0.3s ease;
        }
        
        .payment-method.selected .payment-icon {
            color: var(--vert-citron);
        }
        
        .payment-method.mtn .payment-icon { color: #F59E0B; }
        .payment-method.moov .payment-icon { color: #3B82F6; }
        .payment-method.orange .payment-icon { color: #F97316; }
        .payment-method.card .payment-icon { color: #10B981; }
        
        .payment-name {
            font-weight: 700;
            color: var(--gris-fonce);
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
        }
        
        .payment-desc {
            font-size: 0.8rem;
            color: var(--gris-moyen);
        }
        
        /* Dynamic Fields */
        .dynamic-fields {
            display: none;
            padding: 1.5rem;
            background: var(--gris-clair);
            border-radius: 15px;
            margin-top: 1rem;
            border: 1px solid var(--vert-citron-clair);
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
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .checkbox-input {
            margin-top: 0.2rem;
        }
        
        .checkbox-label {
            font-size: 0.9rem;
            color: var(--gris-fonce);
            line-height: 1.5;
        }
        
        .checkbox-label a {
            color: var(--vert-citron);
            text-decoration: none;
            font-weight: 600;
        }
        
        .checkbox-label a:hover {
            text-decoration: underline;
        }
        
        /* Submit Button */
        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--vert-citron), var(--vert-citron-fonce));
            color: var(--blanc);
            box-shadow: 0 4px 15px rgba(154, 205, 50, 0.3);
            width: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(154, 205, 50, 0.4);
            background: linear-gradient(135deg, var(--vert-citron-fonce), var(--vert-citron));
        }
        
        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        /* Alerts */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .alert-danger {
            background: #FEE;
            border: 1px solid #FCC;
            color: #DC3545;
        }
        
        /* Footer Unifié - Styles complets */
        .footer-main {
            background: linear-gradient(135deg, #000000, #1a1a1a);
            color: #ffffff;
            padding: 4rem 0 2rem;
            margin-top: 4rem;
            position: relative;
        }
        
        .footer-main::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--vert-citron), var(--vert-citron-fonce), var(--vert-citron));
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .footer-section {
            display: flex;
            flex-direction: column;
        }
        
        .footer-brand-section {
            max-width: 300px;
        }
        
        .footer-brand {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--vert-citron);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .footer-brand i {
            font-size: 1.3rem;
        }
        
        .footer-description {
            color: #9ca3af;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
        }
        
        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(154, 205, 50, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--vert-citron);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-link:hover {
            background: var(--vert-citron);
            color: var(--blanc);
            transform: translateY(-2px);
        }
        
        .footer-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--vert-citron);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        
        .footer-link {
            color: #9ca3af;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .footer-link:hover {
            color: var(--vert-citron);
            transform: translateX(3px);
        }
        
        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
            color: #9ca3af;
        }
        
        .footer-contact li {
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            font-size: 0.9rem;
        }
        
        .footer-contact i {
            color: var(--vert-citron);
            width: 16px;
            flex-shrink: 0;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            margin-top: 2rem;
        }
        
        .footer-bottom-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .copyright {
            color: #9ca3af;
            margin: 0;
            font-size: 0.9rem;
        }
        
        .footer-legal {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        .footer-legal-link {
            color: #9ca3af;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .footer-legal-link:hover {
            color: var(--vert-citron);
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .payment-grid {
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
            .page-title {
                font-size: 2rem;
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
            
            .steps-container {
                flex-direction: column;
                gap: 1rem;
            }
            
            .course-item {
                flex-direction: column;
                text-align: center;
            }
            
            .course-image {
                width: 80px;
                height: 80px;
                margin: 0 auto;
            }
            
            .security-badges {
                flex-direction: column;
                gap: 1rem;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .footer-bottom-content {
                flex-direction: column;
                text-align: center;
            }
            
            .footer-legal {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }
            
            .payment-form,
            .order-summary {
                padding: 1.5rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .form-header,
            .summary-header {
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
            }
            
            .footer-main {
                padding: 3rem 0 1.5rem;
            }
            
            .footer-brand {
                font-size: 1.25rem;
            }
            
            .social-links {
                gap: 0.75rem;
            }
            
            .social-link {
                width: 35px;
                height: 35px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="payment-header">
        <div class="container">
            <div class="header-content">
                <h1 class="page-title">Finaliser votre achat</h1>
                <p class="page-subtitle">Paiement 100% sécurisé pour votre formation</p>
                <div class="security-badges">
                    <div class="security-badge">
                        <i class="fas fa-lock"></i>
                        <span>Paiement sécurisé</span>
                    </div>
                    <div class="security-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>SSL 256-bit</span>
                    </div>
                    <div class="security-badge">
                        <i class="fas fa-check-circle"></i>
                        <span>Garantie de remboursement</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Steps -->
    <section class="steps-section">
        <div class="container">
            <div class="steps-container">
                <div class="step completed">
                    <div class="step-number">1</div>
                    <span class="step-label">Panier</span>
                </div>
                <div class="step completed">
                    <div class="step-number">2</div>
                    <span class="step-label">Informations</span>
                </div>
                <div class="step active">
                    <div class="step-number">3</div>
                    <span class="step-label">Paiement</span>
                </div>
                <div class="step pending">
                    <div class="step-number">4</div>
                    <span class="step-label">Confirmation</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="payment-grid">
                <!-- Order Summary -->
                <aside class="order-summary">
                    <div class="summary-header">
                        <i class="fas fa-shopping-cart"></i>
                        <h2 class="summary-title">Récapitulatif</h2>
                    </div>
                    
                    <div class="course-item">
                        <img src="<?php echo $course['image_couverture']; ?>" alt="<?php echo $course['titre']; ?>" class="course-image">
                        <div class="course-details">
                            <h3 class="course-title"><?php echo htmlspecialchars($course['titre']); ?></h3>
                            <div class="course-meta">
                                <span class="course-badge badge-<?php echo $course['type']; ?>">
                                    <i class="fas fa-<?php echo $course['type'] === 'video' ? 'video' : 'file-pdf'; ?>"></i>
                                    <?php echo $course['type'] === 'video' ? 'Vidéo' : 'PDF'; ?>
                                </span>
                                <span class="course-badge badge-<?php echo $course['categorie']; ?>">
                                    <?php echo $course['categorie'] === 'animal' ? '🐄' : '🌱'; ?>
                                    <?php echo ucfirst($course['categorie']); ?>
                                </span>
                            </div>
                            <p class="course-instructor">
                                <i class="fas fa-user-tie me-1"></i>
                                <?php echo htmlspecialchars($course['instructeur']); ?>
                            </p>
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
                    
                    <div style="text-align: center; padding-top: 1rem; border-top: 1px solid var(--gris-clair);">
                        <small style="color: var(--gris-moyen);">
                            <i class="fas fa-shield-alt me-1"></i>
                            Paiement sécurisé par cryptage SSL
                        </small>
                    </div>
                </aside>

                <!-- Payment Form -->
                <section class="payment-form">
                    <div class="form-header">
                        <i class="fas fa-credit-card"></i>
                        <h2 class="form-title">Informations de paiement</h2>
                    </div>
                    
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
                                </div>
                                <div class="form-group">
                                    <label for="email" class="form-label">
                                        Email <span class="required">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" class="form-input" 
                                           placeholder="jean@example.com" required>
                                </div>
                            </div>
                            <div class="form-group full-width">
                                <label for="phone_number" class="form-label">
                                    Téléphone <span class="required">*</span>
                                </label>
                                <input type="tel" id="phone_number" name="phone_number" class="form-input" 
                                       placeholder="+229 XX XX XX XX">
                            </div>
                        </div>
                        
                        <!-- Payment Methods -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="fas fa-wallet"></i>
                                Méthode de paiement <span class="required">*</span>
                            </h3>
                            <div class="payment-methods">
                                <div class="payment-method mtn" onclick="selectPaymentMethod('mtn')">
                                    <input type="radio" name="payment_method" value="mtn" id="mtn">
                                    <div class="payment-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="payment-name">MTN Mobile Money</div>
                                    <div class="payment-desc">Paiement instantané</div>
                                </div>
                                <div class="payment-method moov" onclick="selectPaymentMethod('moov')">
                                    <input type="radio" name="payment_method" value="moov" id="moov">
                                    <div class="payment-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="payment-name">Moov Money</div>
                                    <div class="payment-desc">Paiement rapide</div>
                                </div>
                                <div class="payment-method orange" onclick="selectPaymentMethod('orange')">
                                    <input type="radio" name="payment_method" value="orange" id="orange">
                                    <div class="payment-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="payment-name">Orange Money</div>
                                    <div class="payment-desc">Paiement sécurisé</div>
                                </div>
                                <div class="payment-method card" onclick="selectPaymentMethod('card')">
                                    <input type="radio" name="payment_method" value="card" id="card">
                                    <div class="payment-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="payment-name">Carte Bancaire</div>
                                    <div class="payment-desc">Visa/Mastercard</div>
                                </div>
                            </div>
                            
                            <!-- Mobile Payment Fields -->
                            <div class="dynamic-fields" id="mobileFields">
                                <div class="form-group">
                                    <label for="mobile_phone" class="form-label">
                                        Numéro de téléphone mobile <span class="required">*</span>
                                    </label>
                                    <input type="tel" id="mobile_phone" name="phone_number" class="form-input" 
                                           placeholder="+229 XX XX XX XX" required>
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
                                </div>
                                <div class="form-group">
                                    <label for="card_number" class="form-label">
                                        Numéro de carte <span class="required">*</span>
                                    </label>
                                    <input type="text" id="card_number" name="card_number" class="form-input" 
                                           placeholder="1234 5678 9012 3456" maxlength="19" required>
                                </div>
                                <div class="card-grid">
                                    <div class="form-group">
                                        <label for="card_expiry" class="form-label">
                                            Expiration <span class="required">*</span>
                                        </label>
                                        <input type="text" id="card_expiry" name="card_expiry" class="form-input" 
                                               placeholder="MM/AA" maxlength="5" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="card_cvv" class="form-label">
                                            CVV <span class="required">*</span>
                                        </label>
                                        <input type="text" id="card_cvv" name="card_cvv" class="form-input" 
                                               placeholder="123" maxlength="3" required>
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
                        
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-lock"></i>
                            Payer <?php echo number_format($course['prix'], 0, ',', ' '); ?> FCFA
                        </button>
                        
                        <div style="text-align: center; margin-top: 1rem;">
                            <small style="color: var(--gris-moyen);">
                                <i class="fas fa-info-circle me-1"></i>
                                Votre paiement sera traité de manière sécurisée
                            </small>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <!-- Footer Unifié -->
    <footer class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- Ferme Engnon -->
                <div class="footer-section footer-brand-section">
                    <h5 class="footer-brand">
                        <i class="fas fa-seedling"></i>
                        Ferme Engnon
                    </h5>
                    <p class="footer-description">
                        Excellence en élevage et agriculture moderne. 
                        Formations professionnelles et cours en ligne pour transformer votre passion en compétence.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <!-- Formations -->
                <div class="footer-section">
                    <h6 class="footer-title">Formations</h6>
                    <ul class="footer-links">
                        <li>
                            <a href="index.php?page=formations" class="footer-link">
                                <i class="fas fa-chalkboard-teacher me-2"></i>
                                Formations en présentiel
                            </a>
                        </li>
                        <li>
                            <a href="index.php?page=courses" class="footer-link">
                                <i class="fas fa-video me-2"></i>
                                Cours en ligne
                            </a>
                        </li>
                        <li>
                            <a href="index.php?page=elevages" class="footer-link">
                                <i class="fas fa-horse me-2"></i>
                                Élevages
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div class="footer-section">
                    <h6 class="footer-title">Services</h6>
                    <ul class="footer-links">
                        <li>
                            <a href="index.php?page=partenariat" class="footer-link">
                                <i class="fas fa-handshake me-2"></i>
                                Partenariat
                            </a>
                        </li>
                        <li>
                            <a href="index.php?page=galerie" class="footer-link">
                                <i class="fas fa-images me-2"></i>
                                Galerie
                            </a>
                        </li>
                        <li>
                            <a href="index.php?page=contact" class="footer-link">
                                <i class="fas fa-envelope me-2"></i>
                                Contact
                            </a>
                        </li>
                        <li>
                            <a href="index.php?page=a-propos" class="footer-link">
                                <i class="fas fa-info-circle me-2"></i>
                                À propos
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Espace étudiant -->
                <div class="footer-section">
                    <h6 class="footer-title">Espace étudiant</h6>
                    <ul class="footer-links">
                        <li>
                            <a href="index.php?page=student-login" class="footer-link">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Connexion
                            </a>
                        </li>
                        <li>
                            <a href="index.php?page=student-register" class="footer-link">
                                <i class="fas fa-user-plus me-2"></i>
                                Inscription
                            </a>
                        </li>
                        <li>
                            <a href="index.php?page=courses" class="footer-link">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Mes cours
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Contact rapide -->
                <div class="footer-section">
                    <h6 class="footer-title">Contact</h6>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-phone me-2"></i>
                            +225 XX XX XX XX XX
                        </li>
                        <li>
                            <i class="fas fa-envelope me-2"></i>
                            contact@enagnon.com
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Abidjan, Côte d'Ivoire
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p class="copyright">
                        &copy; <?php echo date('Y'); ?> Ferme Engnon. Tous droits réservés.
                    </p>
                    <div class="footer-legal">
                        <a href="#" class="footer-legal-link">
                            <i class="fas fa-shield-alt me-1"></i>
                            Confidentialité
                        </a>
                        <a href="#" class="footer-legal-link">
                            <i class="fas fa-file-alt me-1"></i>
                            Conditions
                        </a>
                    </div>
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
            }
        }
        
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
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement en cours...';
        });
        
        // Initialize with MTN selected
        document.addEventListener('DOMContentLoaded', function() {
            selectPaymentMethod('mtn');
        });
    </script>
</body>
</html>
