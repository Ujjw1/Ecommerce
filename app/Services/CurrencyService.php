<?php

namespace App\Services;

class CurrencyService
{
    /**
     * Currency exchange rates (in production, fetch from API).
     */
    private $rates = [
        'USD' => 1.00,
        'NPR' => 133.50, // Nepalese Rupee
        'EUR' => 0.92,
        'GBP' => 0.79,
        'INR' => 83.30,
    ];

    /**
     * Get available currencies.
     */
    public function getCurrencies(): array
    {
        return [
            'USD' => ['name' => 'US Dollar', 'symbol' => '$'],
            'NPR' => ['name' => 'Nepalese Rupee', 'symbol' => 'Rs'],
            'EUR' => ['name' => 'Euro', 'symbol' => '€'],
            'GBP' => ['name' => 'British Pound', 'symbol' => '£'],
            'INR' => ['name' => 'Indian Rupee', 'symbol' => '₹'],
        ];
    }

    /**
     * Convert amount from one currency to another.
     */
    public function convert($amount, $fromCurrency, $toCurrency): float
    {
        if ($fromCurrency === $toCurrency) {
            return $amount;
        }

        $fromRate = $this->rates[$fromCurrency] ?? 1.0;
        $toRate = $this->rates[$toCurrency] ?? 1.0;

        // Convert to USD first, then to target currency
        $usdAmount = $amount / $fromRate;
        $convertedAmount = $usdAmount * $toRate;

        return round($convertedAmount, 2);
    }

    /**
     * Format amount with currency symbol.
     */
    public function format($amount, $currency = 'USD'): string
    {
        $currencies = $this->getCurrencies();
        $symbol = $currencies[$currency]['symbol'] ?? '$';
        
        return $symbol . number_format($amount, 2);
    }

    /**
     * Get exchange rate.
     */
    public function getRate($currency): float
    {
        return $this->rates[$currency] ?? 1.0;
    }
}

