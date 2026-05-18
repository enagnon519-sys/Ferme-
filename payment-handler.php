<?php
// Handler pour les callbacks et webhooks de paiement
require_once 'payment-gateway-config.php';

class PaymentHandler {
    private $gateway;
    
    public function __construct() {
        $this->gateway = new PaymentGateway();
    }
    
    /**
     * Handler pour les callbacks Mobile Money
     */
    public function handleMobileMoneyCallback($method) {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        // Log pour débogage
        error_log("Callback $method: " . $input);
        
        // Valider la signature si nécessaire
        if (!$this->validateCallbackSignature($method, $data)) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Signature invalide']);
            exit;
        }
        
        // Traiter le callback
        $result = $this->gateway->handleCallback($method, $data);
        
        if ($result['success']) {
            echo json_encode(['status' => 'success', 'transaction_status' => $result['status']]);
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $result['message']]);
        }
    }
    
    /**
     * Handler pour les webhooks Stripe
     */
    public function handleStripeWebhook() {
        $input = file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        
        try {
            $event = \Stripe\Webhook::constructEvent(
                $input, $sig_header, $this->gateway->config['stripe']['webhook_secret']
            );
        } catch (\UnexpectedValueException $e) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid payload']);
            exit;
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid signature']);
            exit;
        }
        
        // Traiter l'événement
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handleStripeSuccess($event->data->object);
                break;
            case 'payment_intent.payment_failed':
                $this->handleStripeFailure($event->data->object);
                break;
            default:
                echo json_encode(['status' => 'received']);
        }
    }
    
    /**
     * Handler pour les callbacks CinetPay
     */
    public function handleCinetPayCallback() {
        $data = $_POST;
        
        // Valider la signature CinetPay
        if (!$this->validateCinetPaySignature($data)) {
            http_response_code(401);
            echo 'INVALID_SIGNATURE';
            exit;
        }
        
        $transactionId = $data['transaction_id'] ?? '';
        $status = $data['status'] ?? '';
        
        // Mettre à jour le statut
        $this->gateway->updateTransactionStatus($transactionId, $status, $data);
        
        echo 'OK';
    }
    
    /**
     * Page de statut de paiement pour le polling
     */
    public function getPaymentStatus() {
        $transactionId = $_GET['transaction_id'] ?? '';
        
        if (empty($transactionId)) {
            echo json_encode(['success' => false, 'message' => 'ID de transaction manquant']);
            exit;
        }
        
        $result = $this->gateway->checkTransactionStatus($transactionId);
        echo json_encode($result);
    }
    
    /**
     * Page de succès de paiement
     */
    public function showPaymentSuccess($transactionId) {
        $result = $this->gateway->checkTransactionStatus($transactionId);
        
        if ($result['success'] && $result['transaction']['status'] === 'completed') {
            // Afficher la page de succès
            include 'payment-success.php';
        } else {
            // Rediriger vers la page d'échec
            header('Location: payment-failed.php');
        }
    }
    
    /**
     * Page d'échec de paiement
     */
    public function showPaymentFailed($transactionId) {
        $result = $this->gateway->checkTransactionStatus($transactionId);
        
        // Afficher la page d'échec avec les détails
        include 'payment-failed.php';
    }
    
    /**
     * Validation des signatures de callback
     */
    private function validateCallbackSignature($method, $data) {
        switch ($method) {
            case 'mtn':
                return $this->validateMTNSignature($data);
            case 'moov':
                return $this->validateMoovSignature($data);
            case 'orange':
                return $this->validateOrangeSignature($data);
            default:
                return true; // Pas de validation pour le moment
        }
    }
    
    private function validateMTNSignature($data) {
        // Implémenter la validation de signature MTN
        return true;
    }
    
    private function validateMoovSignature($data) {
        // Implémenter la validation de signature Moov
        return true;
    }
    
    private function validateOrangeSignature($data) {
        // Implémenter la validation de signature Orange
        return true;
    }
    
    private function validateCinetPaySignature($data) {
        // Implémenter la validation de signature CinetPay
        return true;
    }
    
    /**
     * Handlers spécifiques Stripe
     */
    private function handleStripeSuccess($paymentIntent) {
        $transactionId = $paymentIntent->metadata->transaction_id ?? $paymentIntent->id;
        
        $this->gateway->updateTransactionStatus($transactionId, 'completed', [
            'payment_intent_id' => $paymentIntent->id,
            'amount' => $paymentIntent->amount / 100,
            'currency' => $paymentIntent->currency,
            'customer' => $paymentIntent->customer
        ]);
        
        // Envoyer la confirmation
        $this->sendPaymentConfirmationEmail($transactionId);
    }
    
    private function handleStripeFailure($paymentIntent) {
        $transactionId = $paymentIntent->metadata->transaction_id ?? $paymentIntent->id;
        
        $this->gateway->updateTransactionStatus($transactionId, 'failed', [
            'payment_intent_id' => $paymentIntent->id,
            'error' => $paymentIntent->last_payment_error->message ?? 'Payment failed'
        ]);
    }
    
    /**
     * Envoi d'email de confirmation
     */
    private function sendPaymentConfirmationEmail($transactionId) {
        // Implémenter l'envoi d'email
        // Utiliser PHPMailer ou autre service
    }
}

// Router pour les callbacks
if (isset($_GET['action'])) {
    $handler = new PaymentHandler();
    
    switch ($_GET['action']) {
        case 'callback':
            $method = $_GET['method'] ?? '';
            $handler->handleMobileMoneyCallback($method);
            break;
            
        case 'stripe_webhook':
            $handler->handleStripeWebhook();
            break;
            
        case 'cinetpay_callback':
            $handler->handleCinetPayCallback();
            break;
            
        case 'status':
            $handler->getPaymentStatus();
            break;
            
        case 'success':
            $transactionId = $_GET['transaction_id'] ?? '';
            $handler->showPaymentSuccess($transactionId);
            break;
            
        case 'failed':
            $transactionId = $_GET['transaction_id'] ?? '';
            $handler->showPaymentFailed($transactionId);
            break;
            
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Action non trouvée']);
    }
}
?>
