<?php
// Traitement des paiements - Intégration avec la page de paiement existante
require_once 'payment-gateway-config.php';

class PaymentProcessor {
    private $gateway;
    
    public function __construct() {
        $this->gateway = new PaymentGateway();
    }
    
    /**
     * Traiter le paiement depuis le formulaire
     */
    public function processPayment($formData) {
        $paymentMethod = $formData['payment_method'] ?? '';
        $amount = $formData['amount'] ?? 0;
        $customerInfo = [
            'name' => $formData['full_name'] ?? '',
            'email' => $formData['email'] ?? '',
            'phone' => $formData['phone_number'] ?? ''
        ];
        $reference = 'COURSE_' . $formData['course_id'] ?? 'UNKNOWN';
        
        switch ($paymentMethod) {
            case 'mtn':
            case 'moov':
            case 'orange':
                return $this->processMobileMoney($paymentMethod, $formData, $amount, $customerInfo, $reference);
                
            case 'card':
                return $this->processCardPayment($formData, $amount, $customerInfo, $reference);
                
            default:
                return ['success' => false, 'message' => 'Méthode de paiement non valide'];
        }
    }
    
    /**
     * Traitement Mobile Money
     */
    private function processMobileMoney($method, $formData, $amount, $customerInfo, $reference) {
        $phone = $formData['phone_number'] ?? '';
        
        // Validation du numéro de téléphone
        if (!$this->validatePhoneNumber($phone, $method)) {
            return ['success' => false, 'message' => 'Numéro de téléphone invalide pour ' . strtoupper($method)];
        }
        
        // Initier le paiement
        $result = $this->gateway->initiateMobileMoneyPayment($method, $phone, $amount, $reference, $customerInfo);
        
        if ($result['success']) {
            // Stocker les informations en session pour le suivi
            $_SESSION['payment_pending'] = [
                'transaction_id' => $result['transaction_id'],
                'method' => $method,
                'amount' => $amount,
                'customer_info' => $customerInfo,
                'reference' => $reference
            ];
            
            return [
                'success' => true,
                'transaction_id' => $result['transaction_id'],
                'message' => $result['message'],
                'next_step' => $result['next_step'] ?? 'pending_confirmation',
                'instructions' => $this->getPaymentInstructions($method)
            ];
        }
        
        return $result;
    }
    
    /**
     * Traitement Carte Bancaire
     */
    private function processCardPayment($formData, $amount, $customerInfo, $reference) {
        $cardInfo = [
            'number' => $formData['card_number'] ?? '',
            'expiry' => $formData['card_expiry'] ?? '',
            'cvv' => $formData['card_cvv'] ?? '',
            'name' => $formData['card_name'] ?? ''
        ];
        
        // Validation des informations de carte
        if (!$this->validateCardInfo($cardInfo)) {
            return ['success' => false, 'message' => 'Informations de carte invalide'];
        }
        
        // Utiliser Stripe ou CinetPay
        $result = $this->gateway->initiateCardPayment($amount, $cardInfo, $customerInfo);
        
        if ($result['success']) {
            return [
                'success' => true,
                'client_secret' => $result['client_secret'] ?? null,
                'payment_intent_id' => $result['payment_intent_id'] ?? null,
                'message' => 'Paiement par carte en cours'
            ];
        }
        
        return $result;
    }
    
    /**
     * Vérifier le statut d'un paiement
     */
    public function checkPaymentStatus($transactionId) {
        $result = $this->gateway->checkTransactionStatus($transactionId);
        
        if ($result['success']) {
            $transaction = $result['transaction'];
            
            return [
                'success' => true,
                'status' => $transaction['status'],
                'amount' => $transaction['amount'],
                'method' => $transaction['method'],
                'created_at' => $transaction['created_at'],
                'updated_at' => $transaction['updated_at']
            ];
        }
        
        return $result;
    }
    
    /**
     * Instructions de paiement pour chaque méthode
     */
    private function getPaymentInstructions($method) {
        switch ($method) {
            case 'mtn':
                return [
                    'title' => 'Instructions MTN Mobile Money',
                    'steps' => [
                        '1. Vous recevrez une notification sur votre téléphone MTN',
                        '2. Entrez votre code PIN MTN pour confirmer',
                        '3. Attendez la confirmation de paiement',
                        '4. La page se rafraîchira automatiquement'
                    ],
                    'ussd' => '*126#',
                    'app' => 'MTN Mobile Money App'
                ];
                
            case 'moov':
                return [
                    'title' => 'Instructions Moov Money',
                    'steps' => [
                        '1. Vous recevrez une notification sur votre téléphone Moov',
                        '2. Confirmez le paiement avec votre code PIN',
                        '3. Patientez pendant le traitement',
                        '4. Vous serez redirigé automatiquement'
                    ],
                    'ussd' => '*155#',
                    'app' => 'Moov Money App'
                ];
                
            case 'orange':
                return [
                    'title' => 'Instructions Orange Money',
                    'steps' => [
                        '1. Vous serez redirigé vers Orange Money',
                        '2. Connectez-vous avec votre numéro Orange',
                        '3. Confirmez le paiement',
                        '4. Retournez sur notre site après paiement'
                    ],
                    'ussd' => '#144#',
                    'app' => 'Orange Money App'
                ];
                
            default:
                return [];
        }
    }
    
    /**
     * Validation du numéro de téléphone
     */
    private function validatePhoneNumber($phone, $method) {
        // Supprimer les espaces et caractères spéciaux
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        
        // Validation basique pour les numéros africains
        if (strlen($phone) < 10) {
            return false;
        }
        
        // Validation spécifique par pays si nécessaire
        switch ($method) {
            case 'mtn':
                return $this->isValidMTNNumber($phone);
            case 'moov':
                return $this->isValidMoovNumber($phone);
            case 'orange':
                return $this->isValidOrangeNumber($phone);
            default:
                return true;
        }
    }
    
    private function isValidMTNNumber($phone) {
        // Logique spécifique pour les numéros MTN
        return preg_match('/^(\+229|00979|979)/', $phone) || 
               preg_match('/^(\+225|07|05)/', $phone);
    }
    
    private function isValidMoovNumber($phone) {
        // Logique spécifique pour les numéros Moov
        return preg_match('/^(\+229|00968|968)/', $phone) || 
               preg_match('/^(\+225|01|07)/', $phone);
    }
    
    private function isValidOrangeNumber($phone) {
        // Logique spécifique pour les numéros Orange
        return preg_match('/^(\+225|07|05)/', $phone);
    }
    
    /**
     * Validation des informations de carte
     */
    private function validateCardInfo($cardInfo) {
        // Validation numéro de carte (algorithme de Luhn)
        if (!$this->validateCardNumber($cardInfo['number'])) {
            return false;
        }
        
        // Validation date d'expiration
        if (!$this->validateCardExpiry($cardInfo['expiry'])) {
            return false;
        }
        
        // Validation CVV
        if (!preg_match('/^[0-9]{3,4}$/', $cardInfo['cvv'])) {
            return false;
        }
        
        // Validation nom
        if (empty(trim($cardInfo['name']))) {
            return false;
        }
        
        return true;
    }
    
    private function validateCardNumber($number) {
        // Algorithme de Luhn pour la validation des cartes
        $number = preg_replace('/[^0-9]/', '', $number);
        
        if (strlen($number) < 13 || strlen($number) > 19) {
            return false;
        }
        
        $sum = 0;
        $alternate = false;
        
        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = $number[$i];
            
            if ($alternate) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }
            
            $sum += $digit;
            $alternate = !$alternate;
        }
        
        return ($sum % 10) === 0;
    }
    
    private function validateCardExpiry($expiry) {
        // Format MM/AA
        if (!preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2})$/', $expiry, $matches)) {
            return false;
        }
        
        $month = (int)$matches[1];
        $year = 2000 + (int)$matches[2];
        
        $currentYear = (int)date('Y');
        $currentMonth = (int)date('m');
        
        if ($year < $currentYear || ($year == $currentYear && $month < $currentMonth)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Créer la table des transactions si elle n'existe pas
     */
    public function createTransactionsTable() {
        $sql = "
        CREATE TABLE IF NOT EXISTS transactions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            transaction_id VARCHAR(50) UNIQUE NOT NULL,
            method VARCHAR(20) NOT NULL,
            phone VARCHAR(20),
            amount DECIMAL(10,2) NOT NULL,
            currency VARCHAR(3) DEFAULT 'XOF',
            reference VARCHAR(100),
            customer_info TEXT,
            status ENUM('pending', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
            response_data TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_transaction_id (transaction_id),
            INDEX idx_status (status),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ";
        
        try {
            $this->gateway->db->exec($sql);
            return true;
        } catch (Exception $e) {
            error_log("Erreur création table: " . $e->getMessage());
            return false;
        }
    }
}
?>
