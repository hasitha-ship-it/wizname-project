<?php

use App\Services\CurrencyService;

if (!function_exists('formatPrice')) {
    /**
     * Format price with user's currency
     *
     * @param float $amount
     * @param string|null $currency
     * @return string
     */
    function formatPrice($amount, $currency = null)
    {
        $currencyService = app(CurrencyService::class);
        
        // Use user's currency if logged in and no currency specified
        if (!$currency && auth()->check()) {
            $currency = auth()->user()->currency ?? session('currency', 'USD');
        }
        
        $currency = $currency ?? 'USD';
        
        // Convert from USD to user's currency
        if ($currency !== 'USD') {
            $amount = $currencyService->convert($amount, 'USD', $currency);
        }
        
        return $currencyService->format($amount, $currency);
    }
}

if (!function_exists('convertPrice')) {
    /**
     * Convert price from one currency to another
     *
     * @param float $amount
     * @param string $from
     * @param string|null $to
     * @return float
     */
    function convertPrice($amount, $from = 'USD', $to = null)
    {
        $currencyService = app(CurrencyService::class);
        
        // Use user's currency if logged in and no currency specified
        if (!$to && auth()->check()) {
            $to = auth()->user()->currency ?? session('currency', 'USD');
        }
        
        $to = $to ?? 'USD';
        
        return $currencyService->convert($amount, $from, $to);
    }
}

if (!function_exists('getUserCurrency')) {
    /**
     * Get current user's currency
     *
     * @return string
     */
    function getUserCurrency()
    {
        if (auth()->check()) {
            return auth()->user()->currency ?? 'USD';
        }
        
        return session('currency', 'USD');
    }
}
