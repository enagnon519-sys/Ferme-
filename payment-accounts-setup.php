<?php
// Guide de configuration des comptes de paiement pour Ferme Engnon
// Configuration pour recevoir l'argent directement sur vos comptes

class PaymentAccountsSetup {
    
    /**
     * Guide complet pour configurer tous les comptes de paiement
     */
    public function getSetupGuide() {
        return [
            'mobile_money' => [
                'mtn' => [
                    'title' => 'MTN Mobile Money - Compte Business',
                    'steps' => [
                        '1. Allez dans une agence MTN avec votre pièce d\'identité',
                        '2. Demandez un compte MTN Mobile Money Business',
                        '3. Remplissez le formulaire d\'inscription entreprise',
                        '4. Fournissez: Pièce d\'identité, Justificatif de domicile, Registre de commerce',
                        '5. Choisissez le type de compte: "Marchand" ou "Entreprise"',
                        '6. Déposez un montant minimum (généralement 10,000 FCFA)',
                        '7. Activez le service de collecte d\'argent',
                        '8. Obtenez vos identifiants API (si nécessaire)'
                    ],
                    'requirements' => [
                        'Pièce d\'identité valide (CNI, passeport)',
                        'Justificatif de domicile (facture eau/électricité)',
                        'Registre de commerce ou statut juridique',
                        'Numéro de téléphone MTN actif',
                        'Email professionnel',
                        'Compte bancaire (optionnel mais recommandé)'
                    ],
                    'api_access' => [
                        'Contactez MTN Business: business@mtn.bj',
                        'Demandez l\'accès API Mobile Money',
                        'Obtenez: API Key, API Secret, Merchant ID',
                        'Configurez votre URL de callback'
                    ],
                    'fees' => '1.5% - 2.5% par transaction',
                    'daily_limit' => '5,000,000 FCFA (peut être augmenté)',
                    'support' => 'Tel: 132 (MTN Bénin)'
                ],
                'moov' => [
                    'title' => 'Moov Money - Compte Marchand',
                    'steps' => [
                        '1. Visitez une agence Moov avec vos documents',
                        '2. Demandez l\'activation Moov Money Marchand',
                        '3. Remplissez le formulaire d\'inscription',
                        '4. Fournissez les documents requis',
                        '5. Validez votre identité avec l\'agent',
                        '6. Déposez le montant minimum requis',
                        '7. Activez les services de réception et collecte',
                        '8. Configurez vos limites de transaction'
                    ],
                    'requirements' => [
                        'Pièce d\'identité nationale',
                        'Justificatif de domicile',
                        'Autorisation d\'exercice',
                        'Numéro Moov actif',
                        'Email de contact',
                        'RCCM (Registre du Commerce et du Crédit Mobilier)'
                    ],
                    'api_access' => [
                        'Contactez Moov Business: business@moov.bj',
                        'Demandez l\'intégration API',
                        'Obtenez vos clés d\'accès',
                        'Configurez les endpoints de callback'
                    ],
                    'fees' => '1.5% - 3% par transaction',
                    'daily_limit' => '2,500,000 FCFA',
                    'support' => 'Tel: 155 (Moov Bénin)'
                ],
                'orange' => [
                    'title' => 'Orange Money - Compte Entreprise',
                    'steps' => [
                        '1. Allez dans une agence Orange',
                        '2. Demandez un compte Orange Money Entreprise',
                        '3. Présentez vos documents d\'entreprise',
                        '4. Remplissez le formulaire d\'inscription',
                        '5. Validez votre statut juridique',
                        '6. Configurez les services de paiement',
                        '7. Activez l\'API si nécessaire',
                        '8. Testez une première transaction'
                    ],
                    'requirements' => [
                        'Pièce d\'identité du représentant',
                        'Documents juridiques de l\'entreprise',
                        'Justificatif d\'adresse',
                        'Autorisation de la BCEAO',
                        'Numéro Orange actif',
                        'Email professionnel'
                    ],
                    'api_access' => [
                        'Inscrivez-vous sur developper.orange.com',
                        'Créez un projet Orange Money',
                        'Obtenez vos clés API',
                        'Configurez les webhooks'
                    ],
                    'fees' => '2% - 3.5% par transaction',
                    'daily_limit' => '10,000,000 FCFA',
                    'support' => 'Tel: 900 (Orange Bénin)'
                ]
            ],
            'card_payments' => [
                'stripe' => [
                    'title' => 'Stripe - Cartes Bancaires Internationales',
                    'steps' => [
                        '1. Créez un compte sur stripe.com',
                        '2. Choisissez "Individual" ou "Company"',
                        '3. Remplissez vos informations personnelles/professionnelles',
                        '4. Vérifiez votre email et votre téléphone',
                        '5. Ajoutez votre compte bancaire pour recevoir les fonds',
                        '6. Configurez votre profil de business',
                        '7. Obtenez vos clés API (Publishable et Secret)',
                        '8. Configurez les webhooks pour les notifications'
                    ],
                    'requirements' => [
                        'Email professionnel',
                        'Compte bancaire dans votre pays',
                        'Pièce d\'identité',
                        'Justificatif d\'adresse',
                        'Informations de l\'entreprise (si applicable)',
                        'Site web professionnel'
                    ],
                    'api_keys' => [
                        'Clé Publique (pk_test_... pour test)',
                        'Clé Secrète (sk_test_... pour test)',
                        'Webhook Secret (whsec_...)',
                        'Endpoint: https://api.stripe.com'
                    ],
                    'fees' => '2.9% + 30¢ par transaction (international)',
                    'payout_schedule' => '7 jours (peut être réduit)',
                    'countries' => 'Supporte 135 pays dont le Bénin',
                    'support' => 'Support 24/7 disponible'
                ],
                'cinetpay' => [
                    'title' => 'CinetPay - Solution Africaine Unifiée',
                    'steps' => [
                        '1. Inscrivez-vous sur cinetpay.com',
                        '2. Choisissez "Compte Marchand"',
                        '3. Remplissez le formulaire d\'inscription',
                        '4. Téléchargez vos documents',
                        '5. Attendez la validation (24-48h)',
                        '6. Configurez vos méthodes de paiement',
                        '7. Obtenez votre Site ID et API Key',
                        '8. Testez l\'intégration'
                    ],
                    'requirements' => [
                        'Email valide',
                        'Pièce d\'identité',
                        'Justificatif de domicile',
                        'Registre de commerce',
                        'Autorisation bancaire',
                        'Logo de l\'entreprise'
                    ],
                    'api_keys' => [
                        'Site ID (fourni après validation)',
                        'API Key (fourni après validation)',
                        'Merchant ID',
                        'Endpoints: https://api.cinetpay.com'
                    ],
                    'fees' => '1.5% - 2.5% selon la méthode',
                    'payment_methods' => 'MTN, Moov, Orange, Wave, Cartes Visa/Mastercard',
                    'payout_schedule' => '24-48h',
                    'support' => 'Support WhatsApp et email disponible'
                ]
            ],
            'bank_account' => [
                'title' => 'Configuration Compte Bancaire',
                'recommended_banks' => [
                    'Ecobank Bénin - Meilleur pour les transactions internationales',
                    'Bank of Africa - Services mobile money intégrés',
                    'UBA Bénin - Support e-commerce',
                    'NSIA Banque - Solutions digitales avancées',
                    'Société Générale Bénin - Support PME'
                ],
                'requirements' => [
                    'Pièce d\'identité',
                    'Justificatif de domicile',
                    '2 photos d\'identité',
                    'Justificatif d\'activité professionnelle',
                    'Références bancaires',
                    'Statut juridique de l\'entreprise'
                ],
                'services_to_request' => [
                    'Compte professionnel ou entreprise',
                    'Services e-banking',
                    'API bancaire (si disponible)',
                    'Service de notification SMS',
                    'Carte de crédit professionnelle'
                ]
            ]
        ];
    }
    
    /**
     * Instructions de configuration spécifiques pour le code
     */
    public function getCodeConfigurationInstructions() {
        return [
            'payment-gateway-config.php' => [
                'mtn' => [
                    'api_key' => 'Remplacez "YOUR_MTN_API_KEY" par votre vraie clé',
                    'api_secret' => 'Remplacez "YOUR_MTN_API_SECRET" par votre secret',
                    'environment' => 'Mettez "production" quand vous êtes prêt',
                    'callback_url' => 'https://votresite.com/payment-handler.php?action=callback&method=mtn'
                ],
                'moov' => [
                    'api_key' => 'Remplacez "YOUR_MOOV_API_KEY" par votre clé Moov',
                    'api_secret' => 'Remplacez "YOUR_MOOV_API_SECRET" par votre secret',
                    'callback_url' => 'https://votresite.com/payment-handler.php?action=callback&method=moov'
                ],
                'orange' => [
                    'api_key' => 'Remplacez "YOUR_ORANGE_API_KEY" par votre clé Orange',
                    'api_secret' => 'Remplacez "YOUR_ORANGE_API_SECRET" par votre secret',
                    'callback_url' => 'https://votresite.com/payment-handler.php?action=callback&method=orange'
                ],
                'stripe' => [
                    'publishable_key' => 'Remplacez "pk_test_..." par votre clé publique',
                    'secret_key' => 'Remplacez "sk_test_..." par votre clé secrète',
                    'success_url' => 'https://votresite.com/payment-handler.php?action=success',
                    'cancel_url' => 'https://votresite.com/payment-handler.php?action=cancel'
                ],
                'cinetpay' => [
                    'apikey' => 'Remplacez "YOUR_CINETPAY_API_KEY" par votre clé',
                    'site_id' => 'Remplacez "YOUR_CINETPAY_SITE_ID" par votre ID',
                    'notify_url' => 'https://votresite.com/payment-handler.php?action=cinetpay_callback'
                ]
            ]
        ];
    }
    
    /**
     * Script de test pour vérifier la configuration
     */
    public function createTestScript() {
        return '
<?php
// Test de configuration des comptes de paiement
require_once "payment-gateway-config.php";

$gateway = new PaymentGateway();

// Test MTN
$testData = [
    "method" => "mtn",
    "phone" => "+229XXXXXXXX",
    "amount" => 1000,
    "customer" => [
        "name" => "Test Client",
        "email" => "test@example.com"
    ]
];

echo "Test de configuration MTN...\n";
$result = $gateway->initiateMobileMoneyPayment(
    $testData["method"],
    $testData["phone"], 
    $testData["amount"],
    "TEST_" . time(),
    $testData["customer"]
);

if ($result["success"]) {
    echo "✅ MTN configuré correctement\n";
} else {
    echo "❌ Erreur MTN: " . $result["message"] . "\n";
}

// Test Stripe
echo "\nTest de configuration Stripe...\n";
$cardData = [
    "number" => "4242424242424242", // Carte de test Stripe
    "expiry" => "12/25",
    "cvv" => "123",
    "name" => "Test User"
];

$stripeResult = $gateway->initiateCardPayment(1000, $cardData, $testData["customer"]);
if ($stripeResult["success"]) {
    echo "✅ Stripe configuré correctement\n";
} else {
    echo "❌ Erreur Stripe: " . $stripeResult["message"] . "\n";
}

echo "\nConfiguration terminée!\n";
?>
        ';
    }
    
    /**
     * Checklist de déploiement
     */
    public function getDeploymentChecklist() {
        return [
            'pre_deployment' => [
                '✅ Créer tous les comptes de paiement',
                '✅ Obtenir les clés API',
                '✅ Configurer les webhooks',
                '✅ Tester en environnement de test',
                '✅ Valider les certificats SSL',
                '✅ Configurer les domaines'
            ],
            'deployment' => [
                '✅ Mettre à jour les clés API en production',
                '✅ Configurer les URLs de callback',
                '✅ Activer les webhooks',
                '✅ Tester une transaction réelle (petit montant)',
                '✅ Vérifier la réception des fonds',
                '✅ Configurer les notifications email'
            ],
            'post_deployment' => [
                '✅ Monitor les premières transactions',
                '✅ Configurer les alertes',
                '✅ Mettre en place les sauvegardes',
                '✅ Documenter la configuration',
                '✅ Former l\'équipe de support'
            ]
        ];
    }
    
    /**
     * Solutions alternatives si vous ne pouvez pas obtenir tous les comptes
     */
    public function getAlternativeSolutions() {
        return [
            'solution_1' => [
                'title' => 'Solution CinetPay Unifiée',
                'description' => 'Utilisez uniquement CinetPay qui gère tous les Mobile Money',
                'advantages' => [
                    'Un seul compte à configurer',
                    'Supporte MTN, Moov, Orange, Wave',
                    'Intégration cartes bancaires',
                    'Tableau de bord unifié',
                    'Support local disponible'
                ],
                'setup_time' => '1-2 jours',
                'cost' => '1.5% - 2.5% par transaction'
            ],
            'solution_2' => [
                'title' => 'Solution PayPal + Mobile Money',
                'description' => 'PayPal pour les cartes, Mobile Money pour le local',
                'advantages' => [
                    'PayPal accepté mondialement',
                    'Mobile Money pour le marché local',
                    'Conversion automatique des devises',
                    'Réputation PayPal'
                ],
                'setup_time' => '3-5 jours',
                'cost' => '2.9% + 30¢ (PayPal) + frais Mobile Money'
            ],
            'solution_3' => [
                'title' => 'Solution Wave + Banque',
                'description' => 'Wave pour Mobile Money, virement bancaire pour gros montants',
                'advantages' => [
                    'Wave très populaire au Bénin',
                    'Frais très bas (0.8%)',
                    'Virement bancaire sécurisé',
                    'Pas besoin de compte marchand'
                ],
                'setup_time' => '1 jour',
                'cost' => '0.8% (Wave) + frais bancaires'
            ]
        ];
    }
}

// Afficher le guide complet
$setup = new PaymentAccountsSetup();
$guide = $setup->getSetupGuide();
$codeConfig = $setup->getCodeConfigurationInstructions();
$checklist = $setup->getDeploymentChecklist();
$alternatives = $setup->getAlternativeSolutions();

echo "<h1>🏦 Guide Complet de Configuration des Comptes de Paiement</h1>\n";

echo "<h2>📱 Mobile Money - Configuration Étape par Étape</h2>\n";
foreach ($guide['mobile_money'] as $operator => $config) {
    echo "<h3>{$config['title']}</h3>\n";
    echo "<h4>Étapes de Configuration:</h4>\n";
    echo "<ol>\n";
    foreach ($config['steps'] as $step) {
        echo "<li>$step</li>\n";
    }
    echo "</ol>\n";
    
    echo "<h4>Documents Requis:</h4>\n";
    echo "<ul>\n";
    foreach ($config['requirements'] as $req) {
        echo "<li>$req</li>\n";
    }
    echo "</ul>\n";
    
    echo "<h4>Accès API:</h4>\n";
    echo "<ul>\n";
    foreach ($config['api_access'] as $access) {
        echo "<li>$access</li>\n";
    }
    echo "</ul>\n";
    
    echo "<p><strong>Frais:</strong> {$config['fees']}</p>\n";
    echo "<p><strong>Limite quotidienne:</strong> {$config['daily_limit']}</p>\n";
    echo "<p><strong>Support:</strong> {$config['support']}</p>\n";
    echo "<hr>\n";
}

echo "<h2>💳 Cartes Bancaires - Configuration</h2>\n";
foreach ($guide['card_payments'] as $provider => $config) {
    echo "<h3>{$config['title']}</h3>\n";
    echo "<h4>Étapes de Configuration:</h4>\n";
    echo "<ol>\n";
    foreach ($config['steps'] as $step) {
        echo "<li>$step</li>\n";
    }
    echo "</ol>\n";
    
    echo "<h4>Clés API:</h4>\n";
    echo "<ul>\n";
    foreach ($config['api_keys'] as $key => $value) {
        echo "<li><strong>$key:</strong> $value</li>\n";
    }
    echo "</ul>\n";
    
    echo "<p><strong>Frais:</strong> {$config['fees']}</p>\n";
    echo "<p><strong>Payout:</strong> {$config['payout_schedule']}</p>\n";
    echo "<hr>\n";
}

echo "<h2>🔧 Configuration du Code</h2>\n";
echo "<h3>Fichier: payment-gateway-config.php</h3>\n";
foreach ($codeConfig['payment-gateway-config.php'] as $method => $configs) {
    echo "<h4>$method:</h4>\n";
    echo "<ul>\n";
    foreach ($configs as $key => $value) {
        echo "<li><strong>$key:</strong> $value</li>\n";
    }
    echo "</ul>\n";
}

echo "<h2>✅ Checklist de Déploiement</h2>\n";
echo "<h3>Pré-Déploiement:</h3>\n";
echo "<ul>\n";
foreach ($checklist['pre_deployment'] as $item) {
    echo "<li>$item</li>\n";
}
echo "</ul>\n";

echo "<h3>Déploiement:</h3>\n";
echo "<ul>\n";
foreach ($checklist['deployment'] as $item) {
    echo "<li>$item</li>\n";
}
echo "</ul>\n";

echo "<h3>Post-Déploiement:</h3>\n";
echo "<ul>\n";
foreach ($checklist['post_deployment'] as $item) {
    echo "<li>$item</li>\n";
}
echo "</ul>\n";

echo "<h2>🔄 Solutions Alternatives</h2>\n";
foreach ($alternatives as $key => $solution) {
    echo "<h3>{$solution['title']}</h3>\n";
    echo "<p>{$solution['description']}</p>\n";
    echo "<h4>Avantages:</h4>\n";
    echo "<ul>\n";
    foreach ($solution['advantages'] as $advantage) {
        echo "<li>$advantage</li>\n";
    }
    echo "</ul>\n";
    echo "<p><strong>Temps de configuration:</strong> {$solution['setup_time']}</p>\n";
    echo "<p><strong>Coût:</strong> {$solution['cost']}</p>\n";
    echo "<hr>\n";
}

echo "<h2>🚀 Actions Immédiates Recommandées</h2>\n";
echo "<ol>\n";
echo "<li>Commencez par <strong>CinetPay</strong> - c\'est la solution la plus rapide et complète</li>\n";
echo "<li>Ouvrez un compte <strong>MTN Mobile Money Business</strong> (priorité au Bénin)</li>\n";
echo "<li>Configurez <strong>Stripe</strong> pour les cartes bancaires internationales</li>\n";
echo "<li>Testez avec de petits montants (1000-5000 FCFA)</li>\n";
echo "<li>Mettez en place les webhooks et notifications</li>\n";
echo "</ol>\n";

echo "<h2>⚠️ Points Importants</h2>\n";
echo "<ul>\n";
echo "<li><strong>Commencez par un seul moyen de paiement</strong> (CinetPay recommandé)</li>\n";
echo "<li><strong>Testez en environnement de test</strong> avant la production</li>\n";
echo "<li><strong>Gardez vos clés API secrètes</strong> et ne les partagez jamais</li>\n";
echo "<li><strong>Configurez HTTPS</strong> sur votre site (obligatoire pour les paiements)</li>\n";
echo "<li><strong>Surveillez les transactions</strong> les premiers jours</li>\n";
echo "</ul>\n";

echo "<h2>📞 Support Technique</h2>\n";
echo "<p>Pour obtenir de l\'aide pendant la configuration:</p>\n";
echo "<ul>\n";
echo "<li><strong>Support CinetPay:</strong> WhatsApp +225 07 77 77 77 77</li>\n";
echo "<li><strong>Support MTN Business:</strong> business@mtn.bj</li>\n";
echo "<li><strong>Support Moov:</strong> business@moov.bj</li>\n";
echo "<li><strong>Support Stripe:</strong> support@stripe.com</li>\n";
echo "</ul>\n";

echo "<h3>📝 Script de Test</h3>\n";
echo "<pre>{$setup->createTestScript()}</pre>\n";
?>
