<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    protected $baseCurrency = 'USD';
    protected $apiUrl;
    protected $apiKey;
    
    public function __construct()
    {
        // Using exchangerate-api.com (free tier available)
        $this->apiUrl = 'https://v6.exchangerate-api.com/v6/';
        $this->apiKey = env('EXCHANGE_RATE_API_KEY', 'YOUR_API_KEY');
    }
    
    /**
     * Get exchange rates for a currency
     *
     * @param string $currency
     * @return array|null
     */
    public function getExchangeRates($currency = 'USD')
    {
        try {
            // Cache exchange rates for 24 hours
            return Cache::remember('exchange_rates_' . $currency, 86400, function() use ($currency) {
                $response = Http::get($this->apiUrl . $this->apiKey . '/latest/' . $currency);
                
                if ($response->successful()) {
                    $data = $response->json();
                    return $data['conversion_rates'] ?? null;
                }
                
                return null;
            });
        } catch (\Exception $e) {
            Log::error('Exchange Rate API Error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Convert amount from one currency to another
     *
     * @param float $amount
     * @param string $from
     * @param string $to
     * @return float
     */
    public function convert($amount, $from = 'USD', $to = 'USD')
    {
        if ($from === $to) {
            return $amount;
        }
        
        // Get rates from base currency (USD)
        $rates = $this->getExchangeRates($from);
        
        if (!$rates || !isset($rates[$to])) {
            // Fallback: return original amount if conversion fails
            return $amount;
        }
        
        return round($amount * $rates[$to], 2);
    }
    
    /**
     * Format currency amount with symbol
     *
     * @param float $amount
     * @param string $currency
     * @return string
     */
    public function format($amount, $currency = 'USD')
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'CHF' => 'Fr',
            'CNY' => '¥',
            'INR' => '₹',
        ];
        
        $symbol = $symbols[$currency] ?? $currency . ' ';
        $formattedAmount = number_format($amount, 2);
        
        // EUR and some currencies show symbol after amount
        if (in_array($currency, ['EUR'])) {
            return $formattedAmount . ' ' . $symbol;
        }
        
        return $symbol . $formattedAmount;
    }
    
    /**
     * Get all supported currencies
     *
     * @return array
     */
    public function getSupportedCurrencies()
    {
        return [
            'USD' => 'US Dollar',
            'EUR' => 'Euro',
            'GBP' => 'British Pound',
            'JPY' => 'Japanese Yen',
            'CAD' => 'Canadian Dollar',
            'AUD' => 'Australian Dollar',
            'CHF' => 'Swiss Franc',
            'CNY' => 'Chinese Yuan',
            'INR' => 'Indian Rupee',
        ];
    }
}
