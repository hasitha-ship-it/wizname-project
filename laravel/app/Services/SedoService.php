<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SedoService
{
    protected $apiKey;
    protected $apiUrl;
    
    public function __construct()
    {
        // Configure Sedo API credentials
        // You'll need to get these from Sedo Brokerage Platform
        $this->apiKey = env('SEDO_API_KEY', '');
        $this->apiUrl = env('SEDO_API_URL', 'https://api.sedo.com/api/v1');
    }
    
    /**
     * Check if a domain is available for sale via Sedo
     *
     * @param string $domain
     * @return array|null
     */
    public function checkDomainAvailability($domain)
    {
        try {
            // Sedo API call to check domain availability
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . '/domains/check', [
                'domain' => $domain,
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                
                // Parse Sedo response
                return [
                    'domain' => $domain,
                    'forSale' => $data['available_for_sale'] ?? false,
                    'price' => $data['price'] ?? 'Contact for Price',
                    'minOffer' => $data['minimum_offer'] ?? null,
                    'type' => $data['domain_type'] ?? 'Premium',
                    'listingUrl' => $data['listing_url'] ?? null,
                    'source' => 'sedo'
                ];
            }
            
            Log::error('Sedo API Error: ' . $response->body());
            return null;
            
        } catch (\Exception $e) {
            Log::error('Sedo API Exception: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Submit an offer through Sedo
     *
     * @param string $domain
     * @param float $offerAmount
     * @param string $message
     * @param array $userInfo
     * @return array|null
     */
    public function submitOffer($domain, $offerAmount, $message, $userInfo)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . '/offers/submit', [
                'domain' => $domain,
                'offer_amount' => $offerAmount,
                'message' => $message,
                'buyer_name' => $userInfo['username'],
                'buyer_email' => $userInfo['email'],
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'offerId' => $data['offer_id'] ?? null,
                    'status' => $data['status'] ?? 'pending',
                    'message' => 'Offer submitted successfully'
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Failed to submit offer to Sedo'
            ];
            
        } catch (\Exception $e) {
            Log::error('Sedo Offer Submission Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Get domain details from Sedo
     *
     * @param string $domain
     * @return array|null
     */
    public function getDomainDetails($domain)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->get($this->apiUrl . '/domains/' . urlencode($domain));
            
            if ($response->successful()) {
                return $response->json();
            }
            
            return null;
            
        } catch (\Exception $e) {
            Log::error('Sedo Get Domain Details Exception: ' . $e->getMessage());
            return null;
        }
    }
}
