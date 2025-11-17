<?php

namespace App\Services;

class TaxShippingService
{
    /**
     * Calculate tax based on location and subtotal.
     */
    public function calculateTax($subtotal, $country = 'Nepal', $state = null): float
    {
        // Default tax rates (can be configured in config file)
        $taxRates = [
            'Nepal' => 13, // 13% VAT in Nepal
            'USA' => 8,
            'UK' => 20,
            'default' => 10,
        ];

        $rate = $taxRates[$country] ?? $taxRates['default'];
        
        // State-specific rates (example)
        if ($state && isset($taxRates[$state])) {
            $rate = $taxRates[$state];
        }

        return round(($subtotal * $rate) / 100, 2);
    }

    /**
     * Calculate shipping cost based on weight, distance, and order value.
     */
    public function calculateShipping($subtotal, $country = 'Nepal', $weight = 0): float
    {
        // Free shipping for orders above certain amount
        if ($subtotal >= 100) {
            return 0;
        }

        // Base shipping rates by country
        $baseRates = [
            'Nepal' => 5.00,
            'USA' => 15.00,
            'UK' => 12.00,
            'default' => 10.00,
        ];

        $baseRate = $baseRates[$country] ?? $baseRates['default'];

        // Add weight-based cost (if weight is provided)
        $weightCost = $weight > 0 ? ($weight * 0.5) : 0;

        return round($baseRate + $weightCost, 2);
    }

    /**
     * Estimate delivery time in days.
     */
    public function estimateDelivery($country = 'Nepal', $shippingMethod = 'standard'): string
    {
        $deliveryDays = [
            'Nepal' => [
                'standard' => '3-5',
                'express' => '1-2',
            ],
            'USA' => [
                'standard' => '7-10',
                'express' => '3-5',
            ],
            'UK' => [
                'standard' => '5-7',
                'express' => '2-3',
            ],
            'default' => [
                'standard' => '7-14',
                'express' => '3-7',
            ],
        ];

        $countryData = $deliveryDays[$country] ?? $deliveryDays['default'];
        $days = $countryData[$shippingMethod] ?? $countryData['standard'];

        return $days . ' business days';
    }
}

