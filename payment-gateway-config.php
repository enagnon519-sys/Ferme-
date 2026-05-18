<?php
// Configuration des passerelles de paiement pour Ferme Engnon
// Support pour Mobile Money (MTN, Moov, Orange) et Cartes Bancaires

class PaymentGateway {
    private $config;
    private $db;
    
    public function __construct() {
        $this->config = [
            // Configuration Mobile Money
            'mtn' => [
                'api_key' => 'YOUR_MTN_API_KEY',
                'api_secret' => 'YOUR_MTN_API_SECRET',
                'environment' => 'sandbox', // 'production' pour la production
                'collection_url' => 'https://sandbox.mtn.com/collection/v1_0/requesttopay',
                'disbursement_url' => 'https://sandbox.mtn.com/disbursement/v1_0/transfer',
                'callback_url' => 'https://votresite.com/payment-callback/mtn',
                'currency' => 'XOF'
            ],
            'moov' => [
                'api_key' => 'YOUR_MOOV_API_KEY',
                'api_secret' => 'YOUR_MOOV_API_SECRET',
                'environment' => 'sandbox',
                'collection_url' => 'https://api.moov.bj/collection/v1/request',
                'callback_url' => 'https://votresite.com/payment-callback/moov',
                'currency' => 'XOF'
            ],
            'orange' => [
                'api_key' => 'YOUR_ORANGE_API_KEY',
                'api_secret' => 'YOUR_ORANGE_API_SECRET',
                'environment' => 'sandbox',
                'collection_url' => 'https://api.orange.com/orange-money/money/v1/payments',
                'callback_url' => 'https://votresite.com/payment-callback/orange',
                'currency' => 'XOF'
            ],
            // Configuration Carte Bancaire (Stripe/Floa)
            'stripe' => [
                'publishable_key' => 'pk_test_...', // Clé de test Stripe
                'secret_key' => 'sk_test_...', // Clé secrète Stripe
                'webhook_secret' => 'whsec_...', // Webhook secret
                'success_url' => 'https://votresite.com/payment-success',
                'cancel_url' => 'https://votresite.com/payment-cancel'
            ],
            'cinetpay' => [
                'apikey' => 'YOUR_CINETPAY_API_KEY',
                'site_id' => 'YOUR_CINETPAY_SITE_ID',
                'notify_url' => 'https://votresite.com/payment-notify',
                'return_url' => 'https://votresite.com/payment-return',
                'cancel_url' => 'https://votresite.com/payment-cancel'
            ]
        ];
        
        // Connexion base de données
        try {
            $this->db = new PDO('mysql:host=localhost;dbname=ferme_engnon', 'username', 'password');
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log("Erreur de connexion DB: " . $e->getMessage());
        }
    }
    
    /**
     * Initier un paiement Mobile Money
     */
    public function initiateMobileMoneyPayment($method, $phone, $amount, $reference, $customerInfo) {
        $method = strtolower($method);
        
        if (!isset($this->config[$method])) {
            return ['success' => false, 'message' => 'Méthode de paiement non supportée'];
        }
        
        $transactionId = $this->generateTransactionId();
        
        // Enregistrer la transaction en base de données
        $this->saveTransaction([
            'transaction_id' => $transactionId,
            'method' => $method,
            'phone' => $phone,
            'amount' => $amount,
            'reference' => $reference,
            'customer_info' => json_encode($customerInfo),
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        switch ($method) {
            case 'mtn':
                return $this->initiateMTNPayment($transactionId, $phone, $amount, $customerInfo);
            case 'moov':
                return $this->initiateMoovPayment($transactionId, $phone, $amount, $customerInfo);
            case 'orange':
                return $this->initiateOrangePayment($transactionId, $phone, $amount, $customerInfo);
            default:
                return ['success' => false, 'message' => 'Méthode non implémentée'];
        }
    }
    
    /**
     * Paiement MTN Mobile Money
     */
    private function initiateMTNPayment($transactionId, $phone, $amount, $customerInfo) {
        $config = $this->config['mtn'];
        
        $payload = [
            'amount' => $amount,
            'currency' => $config['currency'],
            'externalId' => $transactionId,
            'payer' => [
                'partyIdType' => 'MSISDN',
                'partyId' => $phone
            ],
            'payerMessage' => 'Paiement formation Ferme Engnon',
            'payeeNote' => 'Transaction: ' . $transactionId
        ];
        
        $headers = [
            'Authorization: Bearer ' . $this->getMTNAccessToken(),
            'Content-Type: application/json',
            'X-Reference-Id: ' . $transactionId,
            'X-Target-Environment: ' . $config['environment']
        ];
        
        $response = $this->makeHttpRequest($config['collection_url'], 'POST', $payload, $headers);
        
        if ($response['http_code'] === 202) {
            return [
                'success' => true,
                'transaction_id' => $transactionId,
                'message' => 'Veuillez confirmer le paiement sur votre téléphone MTN',
                'next_step' => 'pending_confirmation'
            ];
        }
        
        return ['success' => false, 'message' => 'Erreur lors de l\'initiation du paiement MTN'];
    }
    
    /**
     * Paiement Moov Money
     */
    private function initiateMoovPayment($transactionId, $phone, $amount, $customerInfo) {
        $config = $this->config['moov'];
        
        $payload = [
            'amount' => $amount,
            'currency' => $config['currency'],
            'reference' => $transactionId,
            'customer' => [
                'phone' => $phone,
                'name' => $customerInfo['name'] ?? '',
                'email' => $customerInfo['email'] ?? ''
            ],
            'description' => 'Paiement formation Ferme Engnon',
            'callback_url' => $config['callback_url']
        ];
        
        $headers = [
            'Authorization: Bearer ' . $this->getMoovAccessToken(),
            'Content-Type: application/json'
        ];
        
        $response = $this->makeHttpRequest($config['collection_url'], 'POST', $payload, $headers);
        
        if ($response['http_code'] === 200 && isset($response['data']['transaction_id'])) {
            return [
                'success' => true,
                'transaction_id' => $response['data']['transaction_id'],
                'message' => 'Veuillez confirmer le paiement sur votre téléphone Moov',
                'next_step' => 'pending_confirmation'
            ];
        }
        
        return ['success' => false, 'message' => 'Erreur lors de l\'initiation du paiement Moov'];
    }
    
    /**
     * Paiement Orange Money
     */
    private function initiateOrangePayment($transactionId, $phone, $amount, $customerInfo) {
        $config = $this->config['orange'];
        
        $payload = [
            'amount' => $amount,
            'currency' => $config['currency'],
            'order_id' => $transactionId,
            'customer' => [
                'phone_number' => $phone,
                'name' => $customerInfo['name'] ?? '',
                'email' => $customerInfo['email'] ?? ''
            ],
            'description' => 'Paiement formation Ferme Engnon',
            'return_url' => $config['callback_url']
        ];
        
        $headers = [
            'Authorization: Bearer ' . $this->getOrangeAccessToken(),
            'Content-Type: application/json'
        ];
        
        $response = $this->makeHttpRequest($config['collection_url'], 'POST', $payload, $headers);
        
        if ($response['http_code'] === 200 && isset($response['data']['payment_url'])) {
            return [
                'success' => true,
                'payment_url' => $response['data']['payment_url'],
                'transaction_id' => $transactionId,
                'message' => 'Redirection vers Orange Money',
                'next_step' => 'redirect'
            ];
        }
        
        return ['success' => false, 'message' => 'Erreur lors de l\'initiation du paiement Orange'];
    }
    
    /**
     * Paiement par carte bancaire (Stripe)
     */
    public function initiateCardPayment($amount, $cardInfo, $customerInfo) {
        require_once 'vendor/autoload.php';
        
        \Stripe\Stripe::setApiKey($this->config['stripe']['secret_key']);
        
        try {
            // Créer un customer Stripe si nécessaire
            $customer = \Stripe\Customer::create([
                'email' => $customerInfo['email'],
                'name' => $customerInfo['name'],
                'phone' => $customerInfo['phone'] ?? null
            ]);
            
            // Créer une intention de paiement
            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => $amount * 100, // Stripe utilise les centimes
                'currency' => 'xof',
                'customer' => $customer->id,
                'payment_method_types' => ['card'],
                'description' => 'Paiement formation Ferme Engnon',
                'metadata' => [
                    'customer_name' => $customerInfo['name'],
                    'customer_email' => $customerInfo['email']
                ]
            ]);
            
            return [
                'success' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
                'message' => 'Paiement par carte bancaire initié'
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Erreur Stripe: ' . $e->getMessage()];
        }
    }
    
    /**
     * Paiement via CinetPay (Solution africaine multi-moyens)
     */
    public function initiateCinetPayPayment($amount, $customerInfo, $reference) {
        $config = $this->config['cinetpay'];
        
        $payload = [
            'apikey' => $config['apikey'],
            'site_id' => $config['site_id'],
            'transaction_id' => $reference,
            'amount' => $amount,
            'currency' => 'XOF',
            'description' => 'Paiement formation Ferme Engnon',
            'customer_name' => $customerInfo['name'],
            'customer_surname' => $customerInfo['name'],
            'customer_email' => $customerInfo['email'],
            'customer_phone_number' => $customerInfo['phone'],
            'notify_url' => $config['notify_url'],
            'return_url' => $config['return_url'],
            'cancel_url' => $config['cancel_url'],
            'metadata' => json_encode(['course_id' => $reference]),
            'channels' => 'ALL' // UMOBI, OM, WAVE, CARD, etc.
        ];
        
        $response = $this->makeHttpRequest('https://api.cinetpay.com/v1/?method=generationToken', 'POST', $payload);
        
        if ($response['http_code'] === 200 && isset($response['data']['token'])) {
            return [
                'success' => true,
                'payment_url' => 'https://secure.cinetpay.com/' . $response['data']['token'],
                'token' => $response['data']['token'],
                'message' => 'Redirection vers CinetPay'
            ];
        }
        
        return ['success' => false, 'message' => 'Erreur CinetPay'];
    }
    
    /**
     * Vérifier le statut d'une transaction
     */
    public function checkTransactionStatus($transactionId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM transactions WHERE transaction_id = ?");
            $stmt->execute([$transactionId]);
            $transaction = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$transaction) {
                return ['success' => false, 'message' => 'Transaction non trouvée'];
            }
            
            return ['success' => true, 'transaction' => $transaction];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erreur base de données'];
        }
    }
    
    /**
     * Mettre à jour le statut d'une transaction
     */
    public function updateTransactionStatus($transactionId, $status, $response = null) {
        try {
            $stmt = $this->db->prepare("
                UPDATE transactions 
                SET status = ?, response_data = ?, updated_at = NOW() 
                WHERE transaction_id = ?
            ");
            $stmt->execute([$status, json_encode($response), $transactionId]);
            
            return ['success' => true];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erreur mise à jour'];
        }
    }
    
    /**
     * Traiter les callbacks des opérateurs
     */
    public function handleCallback($method, $data) {
        $transactionId = $data['transaction_id'] ?? $data['externalId'] ?? $data['reference'] ?? null;
        
        if (!$transactionId) {
            return ['success' => false, 'message' => 'ID de transaction manquant'];
        }
        
        // Vérifier et mettre à jour le statut
        $status = $this->determineStatus($data);
        $this->updateTransactionStatus($transactionId, $status, $data);
        
        // Envoyer une notification au client
        if ($status === 'completed') {
            $this->sendPaymentConfirmation($transactionId);
        }
        
        return ['success' => true, 'status' => $status];
    }
    
    /**
     * Fonctions utilitaires
     */
    private function generateTransactionId() {
        return 'TXN' . date('YmdHis') . rand(1000, 9999);
    }
    
    private function saveTransaction($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO transactions 
                (transaction_id, method, phone, amount, reference, customer_info, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['transaction_id'],
                $data['method'],
                $data['phone'],
                $data['amount'],
                $data['reference'],
                $data['customer_info'],
                $data['status'],
                $data['created_at']
            ]);
            
            return true;
        } catch (PDOException $e) {
            error_log("Erreur sauvegarde transaction: " . $e->getMessage());
            return false;
        }
    }
    
    private function makeHttpRequest($url, $method, $data = null, $headers = []) {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);
        
        if ($error) {
            return ['success' => false, 'error' => $error];
        }
        
        return [
            'success' => true,
            'http_code' => $http_code,
            'data' => json_decode($response, true)
        ];
    }
    
    private function getMTNAccessToken() {
        // Implémenter la logique pour obtenir le token MTN
        return 'mtn_access_token';
    }
    
    private function getMoovAccessToken() {
        // Implémenter la logique pour obtenir le token Moov
        return 'moov_access_token';
    }
    
    private function getOrangeAccessToken() {
        // Implémenter la logique pour obtenir le token Orange
        return 'orange_access_token';
    }
    
    private function determineStatus($data) {
        // Logique pour déterminer le statut basé sur la réponse de l'opérateur
        if (isset($data['status'])) {
            switch ($data['status']) {
                case 'SUCCESSFUL':
                case 'COMPLETED':
                case 'SUCCESS':
                    return 'completed';
                case 'FAILED':
                case 'CANCELLED':
                    return 'failed';
                case 'PENDING':
                    return 'pending';
                default:
                    return 'unknown';
            }
        }
        return 'pending';
    }
    
    private function sendPaymentConfirmation($transactionId) {
        // Envoyer un email de confirmation
        // Implémenter la logique d'envoi d'email
    }
}
?>
