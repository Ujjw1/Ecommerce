<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EsewaService
{
    private $merchantId;
    private $secretKey;
    private $baseUrl;
    private $isTestMode;

    public function __construct()
    {
        // Get from .env file
        $this->merchantId = config('services.esewa.merchant_id', env('ESEWA_MERCHANT_ID', ''));
        $this->secretKey = config('services.esewa.secret_key', env('ESEWA_SECRET_KEY', ''));
        $this->isTestMode = config('services.esewa.test_mode', env('ESEWA_TEST_MODE', true));
        
        // eSewa URLs
        if ($this->isTestMode) {
            $this->baseUrl = 'https://uat.esewa.com.np';
        } else {
            $this->baseUrl = 'https://esewa.com.np';
        }
    }

    /**
     * Generate payment form data for eSewa
     */
    public function generatePaymentData($orderId, $amount, $productName, $successUrl, $failureUrl)
    {
        $data = [
            'amt' => $amount,
            'pdc' => 0, // Product delivery charge
            'psc' => 0, // Product service charge
            'txAmt' => 0, // Tax amount
            'tAmt' => $amount, // Total amount
            'pid' => $orderId, // Product ID (order number)
            'scd' => $this->merchantId, // Merchant code
            'su' => $successUrl, // Success URL
            'fu' => $failureUrl, // Failure URL
        ];

        return $data;
    }

    /**
     * Verify payment from eSewa callback
     */
    public function verifyPayment($data)
    {
        try {
            $url = $this->baseUrl . '/epay/transrec';
            
            $response = Http::asForm()->post($url, [
                'amt' => $data['amt'],
                'rid' => $data['refId'],
                'pid' => $data['oid'],
                'scd' => $this->merchantId,
            ]);

            $responseBody = $response->body();
            
            // eSewa returns XML response
            if (strpos($responseBody, 'Success') !== false || strpos($responseBody, 'success') !== false) {
                return [
                    'success' => true,
                    'ref_id' => $data['refId'],
                    'message' => 'Payment verified successfully',
                ];
            }

            return [
                'success' => false,
                'message' => 'Payment verification failed',
            ];
        } catch (\Exception $e) {
            Log::error('eSewa payment verification error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error verifying payment: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get payment form URL
     */
    public function getPaymentUrl()
    {
        return $this->baseUrl . '/epay/main';
    }
}

