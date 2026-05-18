<?php
// Configuration spécifique pour recevoir l'argent sur vos comptes personnels
// Adaptez ce fichier avec VOS informations réelles

class PaymentReceiverConfig {
    
    /**
     * VOS INFORMATIONS PERSONNELLES - À MODIFIER
     */
    private $personalInfo = [
        'name' => 'VOTRE NOM COMPLET', // Ex: Jean Koffi
        'business_name' => 'Ferme Engnon', // Votre nom d'entreprise
        'email' => 'votre-email@exemple.com', // Votre email professionnel
        'phone' => '+229XXXXXXXX', // Votre numéro principal
        'address' => 'Votre adresse complète', // Ex: Cotonou, Bénin
        'account_holder' => 'VOTRE NOM SUR LE COMPTE', // Nom tel que sur les documents
        'id_document' => 'CNI/Passeport N°', // Votre numéro de pièce d'identité
    ];
    
    /**
     * Configuration pour recevoir directement sur vos comptes
     */
    private $receiverAccounts = [
        'mtn' => [
            'account_type' => 'Business', // 'Business' ou 'Personal'
            'account_name' => 'Ferme Engnon', // Nom sur le compte MTN
            'account_number' => '+229XXXXXXXX', // Votre numéro MTN
            'business_id' => 'VOTRE_BUSINESS_ID', // ID marchand MTN
            'api_user' => 'votre-api-user@mtn.com', // Utilisateur API MTN
            'collection_wallet' => 'VOTRE_WALLET_ID', // Wallet pour la collecte
            'disbursement_wallet' => 'VOTRE_WALLET_ID', // Wallet pour les retraits
            'daily_limit' => 5000000, // Limite quotidienne en FCFA
            'verification_code' => 'XXXX', // Code de vérification MTN
        ],
        'moov' => [
            'account_type' => 'Merchant', // 'Merchant' ou 'Personal'
            'account_name' => 'Ferme Engnon', // Nom sur le compte Moov
            'account_number' => '+229XXXXXXXX', // Votre numéro Moov
            'merchant_id' => 'VOTRE_MERCHANT_ID', // ID marchand Moov
            'api_key' => 'votre-api-key-moov', // Clé API Moov
            'collection_account' => 'VOTRE_COLLECTION_ACCOUNT', // Compte de collecte
            'daily_limit' => 2500000, // Limite quotidienne en FCFA
            'pin' => 'XXXX', // Votre PIN Moov (ne jamais stocker en production)
        ],
        'orange' => [
            'account_type' => 'Enterprise', // 'Enterprise' ou 'Personal'
            'account_name' => 'Ferme Engnon', // Nom sur le compte Orange
            'account_number' => '+225XXXXXXXX', // Votre numéro Orange
            'merchant_id' => 'VOTRE_ORANGE_MERCHANT_ID', // ID marchand Orange
            'api_user' => 'votre-api-user@orange.com', // Utilisateur API Orange
            'collection_wallet' => 'VOTRE_WALLET_ID', // Wallet de collecte
            'daily_limit' => 10000000, // Limite quotidienne en FCFA
        ],
        'cinetpay' => [
            'merchant_id' => 'VOTRE_CINETPAY_MERCHANT_ID', // Votre ID CinetPay
            'api_key' => 'votre-cinetpay-api-key', // Clé API CinetPay
            'site_id' => 'VOTRE_SITE_ID', // ID du site
            'secret_key' => 'votre-secret-key', // Clé secrète
            'notification_url' => 'https://votresite.com/payment-notify.php',
            'return_url' => 'https://votresite.com/payment-success.php',
            'cancel_url' => 'https://votresite.com/payment-cancel.php',
            'mode' => 'production', // 'test' ou 'production'
        ],
        'stripe' => [
            'account_id' => 'acct_VOTRE_STRIPE_ACCOUNT_ID', // Votre ID de compte Stripe
            'publishable_key' => 'pk_live_VOTRE_PUBLISHABLE_KEY', // Clé publique
            'secret_key' => 'sk_live_VOTRE_SECRET_KEY', // Clé secrète
            'webhook_secret' => 'whsec_VOTRE_WEBHOOK_SECRET', // Secret webhook
            'bank_account' => [
                'country' => 'BJ', // Code pays Bénin
                'currency' => 'XOF', // FCFA
                'account_holder_name' => 'VOTRE NOM BANCAIRE',
                'account_number' => 'VOTRE_NUMERO_COMPTE',
                'routing_number' => 'VOTRE_CODE_BANCAIRE', // Code banque
                'bank_name' => 'VOTRE_BANQUE', // Nom de votre banque
            ]
        ],
        'wave' => [
            'account_name' => 'Ferme Engnon', // Nom sur le compte Wave
            'account_number' => '+225XXXXXXXX', // Votre numéro Wave
            'business_id' => 'VOTRE_WAVE_BUSINESS_ID', // ID business Wave
            'api_key' => 'votre-wave-api-key', // Clé API Wave
            'daily_limit' => 5000000, // Limite quotidienne
        ]
    ];
    
    /**
     * Configuration bancaire pour retraits
     */
    private $bankAccounts = [
        'primary' => [
            'bank_name' => 'Ecobank Bénin',
            'account_holder' => 'VOTRE NOM COMPLET',
            'account_number' => 'VOTRE_NUMERO_COMPTE',
            'rib' => 'VOTRE_RIB',
            'swift' => 'ECOCBJBJ',
            'currency' => 'XOF',
            'branch' => 'Agence principale Cotonou',
        ],
        'secondary' => [
            'bank_name' => 'Bank of Africa Bénin',
            'account_holder' => 'VOTRE NOM COMPLET',
            'account_number' => 'VOTRE_NUMERO_COMPTE_2',
            'rib' => 'VOTRE_RIB_2',
            'swift' => 'BAOGBJBJ',
            'currency' => 'XOF',
            'branch' => 'Agence Porto-Novo',
        ]
    ];
    
    /**
     * Obtenir la configuration pour un moyen de paiement spécifique
     */
    public function getReceiverConfig($method) {
        $method = strtolower($method);
        
        if (!isset($this->receiverAccounts[$method])) {
            throw new Exception("Méthode de paiement non configurée: $method");
        }
        
        return $this->receiverAccounts[$method];
    }
    
    /**
     * Obtenir toutes les configurations
     */
    public function getAllConfigs() {
        return $this->receiverAccounts;
    }
    
    /**
     * Obtenir les informations personnelles
     */
    public function getPersonalInfo() {
        return $this->personalInfo;
    }
    
    /**
     * Obtenir les comptes bancaires
     */
    public function getBankAccounts() {
        return $this->bankAccounts;
    }
    
    /**
     * Valider que la configuration est complète
     */
    public function validateConfiguration() {
        $errors = [];
        
        foreach ($this->receiverAccounts as $method => $config) {
            $required = ['account_name', 'account_number'];
            
            foreach ($required as $field) {
                if (empty($config[$field]) || $config[$field] === 'VOTRE_' . strtoupper($field)) {
                    $errors[] = "Configuration $method incomplète: $field doit être configuré";
                }
            }
        }
        
        foreach ($this->personalInfo as $field => $value) {
            if (strpos($value, 'VOTRE') === 0 || strpos($value, 'votre') === 0) {
                $errors[] = "Information personnelle manquante: $field";
            }
        }
        
        return $errors;
    }
    
    /**
     * Générer le fichier de configuration final
     */
    public function generateConfigFile() {
        $config = [
            'personal_info' => $this->personalInfo,
            'receiver_accounts' => $this->receiverAccounts,
            'bank_accounts' => $this->bankAccounts,
            'generated_at' => date('Y-m-d H:i:s'),
            'version' => '1.0'
        ];
        
        return "<?php\n// Configuration des comptes de paiement pour Ferme Engnon\n// Généré le " . date('Y-m-d H:i:s') . "\n\nreturn " . var_export($config, true) . ";\n?>";
    }
    
    /**
     * Instructions de configuration étape par étape
     */
    public function getConfigurationInstructions() {
        return [
            'etape_1' => [
                'title' => 'Préparation des Documents',
                'actions' => [
                    'Scannez votre pièce d\'identité (CNI ou passeport)',
                    'Préparez votre justificatif de domicile (facture eau/électricité)',
                    'Obtenez votre registre de commerce ou statut juridique',
                    'Préparez 2 photos d\'identité récentes',
                    'Ayez votre numéro de téléphone actif et votre email'
                ]
            ],
            'etape_2' => [
                'title' => 'Configuration MTN Mobile Money',
                'actions' => [
                    'Allez à l\'agence MTN la plus proche',
                    'Demandez un compte MTN Mobile Money Business',
                    'Présentez vos documents',
                    'Remplissez le formulaire d\'inscription marchand',
                    'Déposez 10,000 FCFA minimum',
                    'Demandez l\'accès API pour votre site web',
                    'Notez vos identifiants: Business ID, API Key, API Secret'
                ]
            ],
            'etape_3' => [
                'title' => 'Configuration Moov Money',
                'actions' => [
                    'Visitez une agence Moov',
                    'Demandez l\'activation Moov Money Marchand',
                    'Remplissez le formulaire avec vos documents',
                    'Validez votre statut juridique',
                    'Activez les services de collecte',
                    'Demandez l\'accès API si nécessaire',
                    'Notez vos identifiants: Merchant ID, API Key'
                ]
            ],
            'etape_4' => [
                'title' => 'Configuration CinetPay (Recommandé)',
                'actions' => [
                    'Inscrivez-vous sur cinetpay.com',
                    'Choisissez "Compte Marchand"',
                    'Téléchargez vos documents scannés',
                    'Attendez la validation (24-48h)',
                    'Configurez vos méthodes de paiement',
                    'Obtenez votre Site ID et API Key',
                    'Configurez les URLs de callback'
                ]
            ],
            'etape_5' => [
                'title' => 'Configuration du Site Web',
                'actions' => [
                    'Installez un certificat SSL (HTTPS obligatoire)',
                    'Mettez à jour le fichier payment-gateway-config.php',
                    'Remplacez les clés de test par vos vraies clés',
                    'Configurez les URLs de callback',
                    'Testez avec de petits montants',
                    'Vérifiez que l\'argent arrive sur vos comptes'
                ]
            ],
            'etape_6' => [
                'title' => 'Test et Validation',
                'actions' => [
                    'Faites un test de 1,000 FCFA via MTN',
                    'Vérifiez la réception sur votre compte MTN',
                    'Testez 1,000 FCFA via Moov',
                    'Vérifiez la réception sur votre compte Moov',
                    'Testez 5,000 FCFA via CinetPay',
                    'Vérifiez la réception sur votre compte bancaire',
                    'Testez une carte bancaire si configuré'
                ]
            ]
        ];
    }
    
    /**
     * Messages d'erreur et solutions
     */
    public function getTroubleshootingGuide() {
        return [
            'erreur_api' => [
                'problem' => 'Erreur API - Clés invalides',
                'solution' => 'Vérifiez que vos clés API sont correctes. Copiez-collez depuis le dashboard de l\'opérateur.'
            ],
            'erreur_callback' => [
                'problem' => 'Callback non reçu',
                'solution' => 'Vérifiez que votre URL de callback est accessible publiquement et utilise HTTPS.'
            ],
            'erreur_transaction' => [
                'problem' => 'Transaction échouée',
                'solution' => 'Vérifiez que le client a validé le paiement. Contactez le support de l\'opérateur.'
            ],
            'erreur_reception' => [
                'problem' => 'Argent pas reçu',
                'solution' => 'Vérifiez votre solde. Contactez le support de l\'opérateur avec l\'ID de transaction.'
            ],
            'erreur_compte' => [
                'problem' => 'Compte non validé',
                'solution' => 'Patientez 24-48h après la soumission. Contactez l\'opérateur si nécessaire.'
            ]
        ];
    }
    
    /**
     * Support et contacts
     */
    public function getSupportContacts() {
        return [
            'mtn' => [
                'phone' => '132',
                'email' => 'business@mtn.bj',
                'website' => 'https://mtn.bj',
                'address' => 'Agence MTN principale, Cotonou'
            ],
            'moov' => [
                'phone' => '155',
                'email' => 'business@moov.bj',
                'website' => 'https://moov.bj',
                'address' => 'Agence Moov principale, Cotonou'
            ],
            'orange' => [
                'phone' => '900',
                'email' => 'business@orange.bj',
                'website' => 'https://orange.bj',
                'address' => 'Agence Orange principale, Cotonou'
            ],
            'cinetpay' => [
                'phone' => '+225 07 77 77 77 77',
                'email' => 'support@cinetpay.com',
                'website' => 'https://cinetpay.com',
                'whatsapp' => '+225 07 77 77 77 77'
            ],
            'stripe' => [
                'email' => 'support@stripe.com',
                'website' => 'https://stripe.com',
                'help_center' => 'https://stripe.com/help'
            ]
        ];
    }
}

// Exemple d'utilisation
$config = new PaymentReceiverConfig();

// Vérifier la configuration
$errors = $config->validateConfiguration();
if (!empty($errors)) {
    echo "❌ Erreurs de configuration:\n";
    foreach ($errors as $error) {
        echo "- $error\n";
    }
} else {
    echo "✅ Configuration valide!\n";
}

// Afficher les instructions
echo "\n📋 Instructions de Configuration:\n";
$instructions = $config->getConfigurationInstructions();
foreach ($instructions as $etape => $config) {
    echo "\n{$config['title']}:\n";
    foreach ($config['actions'] as $i => $action) {
        echo "  " . ($i + 1) . ". $action\n";
    }
}

// Afficher les contacts de support
echo "\n📞 Contacts Support:\n";
$support = $config->getSupportContacts();
foreach ($support as $operator => $contacts) {
    echo "\n$operator:\n";
    foreach ($contacts as $type => $value) {
        echo "  $type: $value\n";
    }
}
?>
