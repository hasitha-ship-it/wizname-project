<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\DomainPrice;

class DomainCheckController extends Controller
{
    /**
     * Show domain check page
     */
    public function index(Request $request)
    {
        $domainName = $request->get('domain_name', '');
        
        // Get cart domains for marking already-added domains
        $cartDomains = \App\Models\Cart::query()
            ->where(function($query) {
                $userId = \Illuminate\Support\Facades\Auth::id();
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', session()->getId());
                }
            })
            ->pluck('domain')
            ->toArray();
        
        return view('domain-check', [
            'domain' => $domainName,
            'section' => 'search',
            'cartDomains' => $cartDomains
        ]);
    }

    /**
     * Show price list page
     */
    public function priceList()
    {
        return view('domain-check', [
            'section' => 'price-list'
        ]);
    }

    /**
     * Show name generator page  
     */
    public function nameGenerator()
    {
        return view('domain-check', [
            'section' => 'name-generator'
        ]);
    }

    /**
     * Get pricing list for all TLDs
     */
    public function getPricingList()
    {
        $prices = DomainPrice::active()
            ->orderByRaw("
                CASE category 
                    WHEN 'popular' THEN 1
                    WHEN 'premium' THEN 2
                    WHEN 'new_gtld' THEN 3
                    WHEN 'country' THEN 4
                    ELSE 5
                END
            ")
            ->orderBy('tld', 'asc')
            ->get()
            ->groupBy('category');

        return response()->json([
            'success' => true,
            'prices' => $prices,
            'total' => DomainPrice::active()->count()
        ])->header('Cache-Control', 'no-cache, no-store, must-revalidate')
          ->header('Pragma', 'no-cache')
          ->header('Expires', '0');
    }

    /**
     * Check domain availability using Namesilo API
     */
    public function check(Request $request)
    {
        // If no domain parameter, just show the page
        if (!$request->has('domain_name')) {
            return view('domain-check');
        }

        // Validate the domain_name parameter
        $request->validate([
            'domain_name' => 'required|string|max:255'
        ]);

        $domainName = $request->input('domain_name');
        
        // Sanitize and normalize domain name
        $domainName = strtolower(trim($domainName));
        
        // Remove http://, https://, and www. if present
        $domainName = preg_replace('#^https?://(www\.)?#', '', $domainName);
        
        // Remove trailing slash
        $domainName = rtrim($domainName, '/');
        
        // Check if user entered just a name without extension
        $parts = explode('.', $domainName);
        if (count($parts) === 1 || strlen(end($parts)) > 10) {
            // User entered just a name (e.g., "techstartup")
            // Try the first 5 TLDs from config (optimized order: .com, .org, .net, .info, .biz)
            $allTlds = config('tlds', []);
            $commonTLDs = array_slice($allTlds, 0, 5);
            
            foreach ($commonTLDs as $tld) {
                $testDomain = $domainName . $tld;
                
                try {
                    $result = $this->checkDomainAvailability($testDomain);
                    
                    // If available, use this domain
                    if ($result['available']) {
                        $domainName = $testDomain;
                        break;
                    }
                    
                    // If .com is not available, continue checking
                    // But if it's the first one (.com), we'll still use it to show it's taken
                    if ($tld === '.com') {
                        $domainName = $testDomain;
                        break;
                    }
                    
                } catch (\Exception $e) {
                    continue;
                }
            }
            
            // If no common TLD worked, default to .com
            if (count(explode('.', $domainName)) === 1) {
                $domainName = $domainName . '.com';
            }
        }
        
        // Validate domain format
        if (!$this->isValidDomain($domainName)) {
            return view('domain-check', [
                'error' => 'Please enter a valid domain name (e.g., example.com)',
                'domain' => $domainName
            ]);
        }

        try {
            // Call Namesilo API
            $result = $this->checkDomainAvailability($domainName);
            
            return view('domain-check', [
                'domain' => $domainName,
                'available' => $result['available'],
                'price' => $result['price'] ?? null,
                'suggestions' => [], // Suggestions loaded via AJAX
                'error' => null
            ]);
            
        } catch (\Exception $e) {
            Log::error('Domain check error: ' . $e->getMessage());
            
            return view('domain-check', [
                'error' => 'Unable to check domain availability. Please try again later.',
                'domain' => $domainName
            ]);
        }
    }

    /**
     * Check domain availability via Namesilo API
     */
    private function checkDomainAvailability($domain)
    {
        $apiKey = env('NAMESILO_API_KEY');
        
        if (!$apiKey) {
            Log::error('Namesilo API key not configured');
            throw new \Exception('Namesilo API key not configured');
        }

        $url = 'https://www.namesilo.com/api/checkRegisterAvailability';
        
        try {
            // Reduced timeout to 5 seconds for faster response
            $response = Http::timeout(5)->get($url, [
                'version' => '1',
                'type' => 'json',
                'key' => $apiKey,
                'domains' => $domain
            ]);

            // Log the raw response for debugging
            $data = $response->json();
            Log::info("Domain check for {$domain}", [
                'status' => $response->status(),
                'response' => $data
            ]);

            // Check if we got a valid response structure
            if (!isset($data['reply']['code'])) {
                Log::error("Invalid API response structure for {$domain}", ['response' => $data]);
                return [
                    'available' => false,
                    'price' => null,
                    'error' => 'Invalid API response'
                ];
            }

            $code = $data['reply']['code'];
            
            // Code 300 = success, domain checked
            if ($code == '300') {
                $available = isset($data['reply']['available']['domain']);
                $price = $data['reply']['price'] ?? null;
                
                return [
                    'available' => $available,
                    'price' => $price
                ];
            }
            
            // Code 210 means TLD not supported by Namesilo
            if ($code == '210') {
                Log::warning("TLD not supported for {$domain}");
                return [
                    'available' => false,
                    'price' => null,
                    'error' => 'TLD not supported'
                ];
            }
            
            // Other error codes
            $errorMessage = $data['reply']['detail'] ?? 'Unknown error';
            Log::warning("API returned error code {$code} for {$domain}: {$errorMessage}");
            
            return [
                'available' => false,
                'price' => null,
                'error' => $errorMessage
            ];
            
        } catch (\Exception $e) {
            Log::error("Exception checking {$domain}: " . $e->getMessage());
            return [
                'available' => false,
                'price' => null,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Validate domain name format
     */
    private function isValidDomain($domain)
    {
        // Basic domain validation
        $pattern = '/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i';
        return preg_match($pattern, $domain) === 1;
    }

    /**
     * Check domain availability via AJAX for real-time search
     */
    public function checkApi(Request $request)
    {
        try {
            // Validate the domain_name parameter
            $validated = $request->validate([
                'domain_name' => 'required|string|max:255'
            ]);

            $domainName = $validated['domain_name'];
            
            // Sanitize and normalize domain name
            $domainName = strtolower(trim($domainName));
            
            // Remove http://, https://, and www. if present
            $domainName = preg_replace('#^https?://(www\.)?#', '', $domainName);
            
            // Remove trailing slash
            $domainName = rtrim($domainName, '/');
            
            // Check if user entered just a name without extension (for real-time search)
            $parts = explode('.', $domainName);
            if (count($parts) === 1 || strlen(end($parts)) > 10) {
                // User entered just a name (e.g., "techstartup")
                // Try the first 5 TLDs from config (optimized order: .com, .org, .net, .info, .biz)
                $allTlds = config('tlds', []);
                $commonTLDs = array_slice($allTlds, 0, 5);
                
                foreach ($commonTLDs as $tld) {
                    $testDomain = $domainName . $tld;
                    
                    try {
                        $result = $this->checkDomainAvailability($testDomain);
                        
                        // If available, use this domain
                        if ($result['available']) {
                            $domainName = $testDomain;
                            break;
                        }
                        
                        // If .com is not available, continue checking
                        // But if it's the first one (.com), we'll still use it to show it's taken
                        if ($tld === '.com') {
                            $domainName = $testDomain;
                            break;
                        }
                        
                    } catch (\Exception $e) {
                        continue;
                    }
                }
                
                // If no common TLD worked, default to .com
                if (count(explode('.', $domainName)) === 1) {
                    $domainName = $domainName . '.com';
                }
            }
            
            // Validate domain format
            if (!$this->isValidDomain($domainName)) {
                return response()->json([
                    'error' => 'Please enter a valid domain name (e.g., example.com)',
                    'domain' => $domainName
                ], 400);
            }

            // Validate TLD against database (check if we support this extension)
            $parts = explode('.', $domainName);
            $tldWithoutDot = end($parts); // e.g., "com" instead of ".com"
            
            // Check if TLD exists in our database (database stores TLDs without dot)
            $tldExists = DomainPrice::where('tld', $tldWithoutDot)->exists();
            
            if (!$tldExists) {
                return response()->json([
                    'error' => 'Invalid domain extension. Please use a valid TLD (e.g., .com, .net, .org)',
                    'domain' => $domainName,
                    'invalid_tld' => '.' . $tldWithoutDot,
                    'message' => "The extension '.{$tldWithoutDot}' is not supported. Please choose from our 1400+ available extensions."
                ], 400);
            }

            // Call Namesilo API
        $result = $this->checkDomainAvailability($domainName);
        
        // Get real price from database
        $priceInfo = $this->getRealPrice($domainName);
        
        $response = [
            'domain' => $domainName,
            'available' => $result['available'],
            'price' => $priceInfo['price'],
            'renewal' => $priceInfo['renewal'],
            'icann_fee' => $priceInfo['icann_fee'],
            'total_first_year' => $priceInfo['total_first_year'],
            'suggestions' => [], // Will be loaded separately via lazy loading
            'total_tlds' => DomainPrice::active()->count()
        ];
            // If domain is not available, always fetch WHOIS data
            if (!$result['available']) {
                try {
                    $whoisData = $this->getWhoisData($domainName);
                    $response['whois'] = $whoisData;
                    Log::info('WHOIS data retrieved for ' . $domainName, ['whois' => $whoisData]);
                } catch (\Exception $e) {
                    // WHOIS lookup failed, but still return the availability result
                    Log::warning('WHOIS lookup failed for ' . $domainName . ': ' . $e->getMessage());
                    $response['whois'] = null;
                }
            }
            
            return response()->json($response)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Return validation errors as JSON
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Domain check error: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Unable to check domain availability. Please try again later.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get paginated domain suggestions (5 at a time for faster loading) with pricing
     * Uses TLD order from config file for optimized bulk search performance
     */
    public function getSuggestions(Request $request)
    {
        try {
            $validated = $request->validate([
                'domain_name' => 'required|string|max:255',
                'offset' => 'required|integer|min:0',
                'limit' => 'integer|min:1|max:50'
            ]);

            $domainName = strtolower(trim($validated['domain_name']));
            $offset = $validated['offset'];
            // Reduced from 10 to 5 for faster loading
            $limit = $validated['limit'] ?? 5;

            // Extract base domain
            $parts = explode('.', $domainName);
            if (count($parts) < 2) {
                // If just a name, use it as is
                $baseDomain = $domainName;
            } else {
                array_pop($parts);
                $baseDomain = implode('.', $parts);
            }

            // Get all TLDs in the optimized order from config (popular TLDs first)
            // This order is specifically designed for faster bulk domain search
            $allTlds = config('tlds', []);
            $totalTlds = count($allTlds);

            // Get slice of TLDs for this page - preserving the config order
            $tldSlice = array_slice($allTlds, $offset, $limit);

            // Create domain list to check in the exact order
            $domainsToCheck = [];
            foreach ($tldSlice as $tld) {
                $fullDomain = $baseDomain . $tld;
                if ($fullDomain !== $domainName) {
                    $domainsToCheck[] = $fullDomain;
                }
            }

            // Check availability for this batch with prices
            // Results will maintain the order from domainsToCheck
            $availableDomains = $this->checkBulkAvailabilityWithPrices($domainsToCheck);

            return response()->json([
                'suggestions' => $availableDomains,
                'offset' => $offset,
                'limit' => $limit,
                'total' => $totalTlds,
                'has_more' => ($offset + $limit) < $totalTlds
            ]);

        } catch (\Exception $e) {
            Log::error('Domain suggestions error: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Unable to load suggestions',
                'suggestions' => [],
                'has_more' => false
            ], 500);
        }
    }

    /**
     * Sort TLDs by priority (premium TLDs first)
     */
    private function sortTLDsByPriority($tlds)
    {
        usort($tlds, function($a, $b) {
            $priorityA = $this->getTLDPriority($a);
            $priorityB = $this->getTLDPriority($b);
            
            // Lower number = higher priority
            if ($priorityA === $priorityB) {
                // Same priority, sort alphabetically
                return strcmp($a, $b);
            }
            
            return $priorityA - $priorityB;
        });
        
        return $tlds;
    }

    /**
     * Get priority level for a TLD (lower number = higher priority)
     */
    private function getTLDPriority($tld)
    {
        // Priority 1: Top premium TLDs
        $tier1 = ['.com', '.org', '.net'];
        if (in_array($tld, $tier1)) return 1;
        
        // Priority 2: Popular business TLDs
        $tier2 = ['.io', '.co', '.ai', '.biz', '.info'];
        if (in_array($tld, $tier2)) return 2;
        
        // Priority 3: Modern popular TLDs
        $tier3 = ['.app', '.dev', '.tech', '.online', '.store', '.site', '.shop'];
        if (in_array($tld, $tier3)) return 3;
        
        // Priority 4: Country code TLDs (popular ones)
        $tier4 = ['.us', '.uk', '.ca', '.au', '.de', '.fr', '.in', '.cn', '.jp'];
        if (in_array($tld, $tier4)) return 4;
        
        // Priority 5: Industry specific TLDs
        $tier5 = ['.edu', '.gov', '.cloud', '.digital', '.agency', '.marketing', '.design', '.studio'];
        if (in_array($tld, $tier5)) return 5;
        
        // Priority 6: All other TLDs (alphabetically)
        return 6;
    }

    /**
     * Get WHOIS data for a domain
     */
    private function getWhoisData($domain)
    {
        try {
            $whoisData = $this->performWhoisLookup($domain);
            
            if (!$whoisData || strlen($whoisData) < 50) {
                Log::warning('WHOIS data too short or empty for ' . $domain);
                throw new \Exception('Could not retrieve sufficient WHOIS information');
            }

            $parsedData = $this->parseWhoisData($whoisData);
            
            // Return data even if some fields are missing
            // This allows partial WHOIS data to be displayed
            Log::info('Parsed WHOIS data for ' . $domain, [
                'has_registrar' => isset($parsedData['registrar']),
                'has_created' => isset($parsedData['created']),
                'has_expires' => isset($parsedData['expires']),
                'has_nameservers' => isset($parsedData['nameservers']),
            ]);
            
            return $parsedData;
            
        } catch (\Exception $e) {
            Log::error('WHOIS lookup error for ' . $domain . ': ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Parse WHOIS data to extract key information
     * Enhanced to handle multiple WHOIS response formats from different ccTLDs
     */
    private function parseWhoisData($rawData)
    {
        $info = [];
        
        // Parse registrar (multiple formats)
        $registrarPatterns = [
            '/Registrar:\\s*(.+)/i',
            '/Registrar Name:\\s*(.+)/i',
            '/Sponsoring Registrar:\\s*(.+)/i',
            '/Registrar Organization:\\s*(.+)/i',
            '/registrar:\s*(.+)/i',
        ];
        
        foreach ($registrarPatterns as $pattern) {
            if (preg_match($pattern, $rawData, $matches)) {
                $info['registrar'] = trim($matches[1]);
                break;
            }
        }
        
        // Parse creation date (multiple formats)
        $creationPatterns = [
            '/Creation Date:\\s*(.+)/i',
            '/Created:\\s*(.+)/i',
            '/Created Date:\\s*(.+)/i',
            '/Registration Time:\\s*(.+)/i',
            '/Registered:\\s*(.+)/i',
            '/Registered Date:\\s*(.+)/i',
            '/created:\\s*(.+)/i',
            '/Domain Create Date:\\s*(.+)/i',
            '/Record created:\\s*(.+)/i',
        ];
        
        foreach ($creationPatterns as $pattern) {
            if (preg_match($pattern, $rawData, $matches)) {
                $dateStr = trim($matches[1]);
                $info['created'] = $this->formatDate($dateStr);
                $info['created_raw'] = $dateStr;
                break;
            }
        }
        
        // Parse expiration date (multiple formats)
        $expiryPatterns = [
            '/Expir(?:ation|y) Date:\\s*(.+)/i',
            '/Expires:\\s*(.+)/i',
            '/Expiration Time:\\s*(.+)/i',
            '/Registry Expiry Date:\\s*(.+)/i',
            '/Registrar Registration Expiration Date:\\s*(.+)/i',
            '/expires:\\s*(.+)/i',
            '/Domain Expiration Date:\\s*(.+)/i',
            '/Record expires:\\s*(.+)/i',
            '/Renewal date:\\s*(.+)/i',
        ];
        
        foreach ($expiryPatterns as $pattern) {
            if (preg_match($pattern, $rawData, $matches)) {
                $dateStr = trim($matches[1]);
                $info['expires'] = $this->formatDate($dateStr);
                $info['expires_raw'] = $dateStr;
                break;
            }
        }
        
        // Parse updated date (multiple formats)
        $updatedPatterns = [
            '/Updated Date:\\s*(.+)/i',
            '/Last Updated:\\s*(.+)/i',
            '/Modified:\\s*(.+)/i',
            '/updated:\\s*(.+)/i',
            '/Last Modified:\\s*(.+)/i',
            '/Record last updated:\\s*(.+)/i',
        ];
        
        foreach ($updatedPatterns as $pattern) {
            if (preg_match($pattern, $rawData, $matches)) {
                $dateStr = trim($matches[1]);
                $info['updated'] = $this->formatDate($dateStr);
                break;
            }
        }
        
        // Parse status (multiple formats)
        $statusPatterns = [
            '/(?:Domain )?Status:\\s*(.+)/i',
            '/status:\\s*(.+)/i',
            '/Domain Status:\\s*(.+)/i',
        ];
        
        foreach ($statusPatterns as $pattern) {
            if (preg_match($pattern, $rawData, $matches)) {
                $info['status'] = trim($matches[1]);
                break;
            }
        }
        
        // Parse nameservers (multiple formats)
        $nameservers = [];
        
        $nsPatterns = [
            '/Name Server:\\s*(.+)/i',
            '/Nameserver:\\s*(.+)/i',
            '/nserver:\\s*(.+)/i',
            '/Name servers:\\s*(.+)/i',
            '/DNS:\\s*(.+)/i',
        ];
        
        foreach ($nsPatterns as $pattern) {
            preg_match_all($pattern, $rawData, $matches);
            if (!empty($matches[1])) {
                foreach ($matches[1] as $ns) {
                    $nameservers[] = strtolower(trim($ns));
                }
            }
        }
        
        // Remove duplicates and store
        if (!empty($nameservers)) {
            $info['nameservers'] = array_unique($nameservers);
        }
        
        return $info;
    }

    /**
     * Format date string to readable format
     */
    private function formatDate($dateStr)
    {
        try {
            $date = new \DateTime($dateStr);
            return $date->format('Y-m-d');
        } catch (\Exception $e) {
            return $dateStr;
        }
    }

    /**
     * Perform WHOIS lookup
     */
    private function performWhoisLookup($domain)
    {
        // Extract TLD
        $parts = explode('.', $domain);
        $tld = end($parts);

        // WHOIS servers for common TLDs and country codes
        $whoisServers = [
            // Generic TLDs
            'com' => 'whois.verisign-grs.com',
            'net' => 'whois.verisign-grs.com',
            'org' => 'whois.pir.org',
            'info' => 'whois.afilias.net',
            'biz' => 'whois.biz',
            
            // Popular new TLDs
            'io' => 'whois.nic.io',
            'co' => 'whois.nic.co',
            'ai' => 'whois.nic.ai',
            'app' => 'whois.nic.google',
            'dev' => 'whois.nic.google',
            'tech' => 'whois.nic.tech',
            'online' => 'whois.nic.online',
            'store' => 'whois.nic.store',
            'site' => 'whois.nic.site',
            'shop' => 'whois.nic.shop',
            'cloud' => 'whois.nic.cloud',
            'digital' => 'whois.nic.digital',
            
            // Country code TLDs - North America
            'us' => 'whois.nic.us',
            'ca' => 'whois.cira.ca',
            'mx' => 'whois.mx',
            
            // Country code TLDs - Europe
            'uk' => 'whois.nic.uk',
            'de' => 'whois.denic.de',
            'fr' => 'whois.nic.fr',
            'it' => 'whois.nic.it',
            'es' => 'whois.nic.es',
            'nl' => 'whois.domain-registry.nl',
            'be' => 'whois.dns.be',
            'ch' => 'whois.nic.ch',
            'at' => 'whois.nic.at',
            'se' => 'whois.iis.se',
            'no' => 'whois.norid.no',
            'dk' => 'whois.dk-hostmaster.dk',
            'fi' => 'whois.fi',
            'pl' => 'whois.dns.pl',
            'cz' => 'whois.nic.cz',
            'pt' => 'whois.dns.pt',
            'gr' => 'whois.ics.forth.gr',
            'ie' => 'whois.iedr.ie',
            'ru' => 'whois.tcinet.ru',
            'eu' => 'whois.eu',
            
            // Country code TLDs - Asia Pacific
            'au' => 'whois.aunic.net',
            'nz' => 'whois.srs.net.nz',
            'jp' => 'whois.jprs.jp',
            'cn' => 'whois.cnnic.cn',
            'kr' => 'whois.kr',
            'in' => 'whois.registry.in',
            'sg' => 'whois.sgnic.sg',
            'hk' => 'whois.hkirc.hk',
            'tw' => 'whois.twnic.net.tw',
            'my' => 'whois.mynic.my',
            'th' => 'whois.thnic.co.th',
            'vn' => 'whois.vnnic.vn',
            'ph' => 'whois.dot.ph',
            'id' => 'whois.id',
            
            // Country code TLDs - South America
            'br' => 'whois.registro.br',
            'ar' => 'whois.nic.ar',
            'cl' => 'whois.nic.cl',
            'co' => 'whois.nic.co',
            've' => 'whois.nic.ve',
            
            // Country code TLDs - Middle East & Africa
            'za' => 'whois.registry.net.za',
            'il' => 'whois.isoc.org.il',
            'ae' => 'whois.aeda.net.ae',
            'sa' => 'whois.nic.net.sa',
            'eg' => 'whois.ripe.net',
            'ke' => 'whois.kenic.or.ke',
            'ng' => 'whois.nic.net.ng',
        ];

        $whoisServer = $whoisServers[$tld] ?? 'whois.iana.org';

        // Perform WHOIS lookup
        $result = $this->queryWhoisServer($whoisServer, $domain);

        // Check if we need to follow to another server
        if (preg_match('/Whois Server: (.+)/', $result, $matches)) {
            $newServer = trim($matches[1]);
            $result = $this->queryWhoisServer($newServer, $domain);
        }

        return $result;
    }

    /**
     * Query WHOIS server
     */
    private function queryWhoisServer($server, $domain, $port = 43)
    {
        // Increased timeout from 10 to 20 seconds for reliable ccTLD queries
        $fp = @fsockopen($server, $port, $errno, $errstr, 20);
        
        if (!$fp) {
            Log::warning("WHOIS connection failed to {$server}: {$errstr} ({$errno})");
            throw new \Exception("Connection failed: $errstr ($errno)");
        }

        fputs($fp, $domain . "\r\n");
        
        $result = '';
        // Set stream timeout to 20 seconds
        stream_set_timeout($fp, 20);
        
        while (!feof($fp)) {
            $result .= fgets($fp, 128);
        }
        
        fclose($fp);
        
        // Log raw WHOIS data for debugging
        Log::info("WHOIS data retrieved from {$server} for {$domain}", [
            'length' => strlen($result),
            'preview' => substr($result, 0, 200)
        ]);
        
        return $result;
    }


    /**
     * Check availability for multiple domains via Namesilo
     * Checks individually due to Namesilo API limitations
     */
    private function checkBulkAvailability($domains)
    {
        if (empty($domains)) {
            return [];
        }

        $apiKey = env('NAMESILO_API_KEY');
        
        if (!$apiKey) {
            throw new \Exception('Namesilo API key not configured');
        }

        $availableDomains = [];
        
        // Check each domain individually (Namesilo API limitations)
        foreach ($domains as $domain) {
            try {
                $isAvailable = $this->checkSingleDomainAvailability($domain, $apiKey);
                
                if ($isAvailable) {
                    $availableDomains[] = $domain;
                }
                
                // Reduced delay for faster loading
                usleep(30000); // 0.03 second delay (even faster!)
                
            } catch (\Exception $e) {
                Log::warning("Failed to check {$domain}: " . $e->getMessage());
                // Continue checking other domains
                continue;
            }
        }
        
        return $availableDomains;
    }

    /**
     * Check a single domain's availability
     */
    private function checkSingleDomainAvailability($domain, $apiKey)
    {
        // Now checking all TLDs including country codes
        // Increased timeout to accommodate slower ccTLD responses
        
        $url = 'https://www.namesilo.com/api/checkRegisterAvailability';
        
        // Increased timeout from 3s to 5s to handle ccTLD checks
        $response = Http::timeout(5)->get($url, [
            'version' => '1',
            'type' => 'json',
            'key' => $apiKey,
            'domains' => $domain
        ]);

        if (!$response->successful()) {
            return false; // Assume not available if check fails
        }

        $data = $response->json();
        
        // Parse response
        if (isset($data['reply']['code']) && $data['reply']['code'] == '300') {
            if (isset($data['reply']['available']['domain'])) {
                return true; // Domain is available
            }
        }
        
        return false; // Domain is not available or check failed
    }

    /**
     * Check availability with pricing information
     * Preserves the input domain order in the results
     */
    private function checkBulkAvailabilityWithPrices($domains)
    {
        if (empty($domains)) {
            return [];
        }

        $apiKey = env('NAMESILO_API_KEY');
        
        if (!$apiKey) {
            return [];
        }

        $availableDomains = [];
        
        // Check each domain and get price
        // Results maintain the same order as input domains array
        foreach ($domains as $domain) {
            try {
                $result = $this->checkDomainAvailability($domain);
                
                if ($result['available']) {
                    $priceData = $this->getRealPrice($domain);
                    
                    $availableDomains[] = [
                        'domain' => $domain,
                        'price' => $priceData['total_first_year']
                    ];
                }
                
                // Minimal delay to prevent API rate limiting
                usleep(10000); // 0.01 second delay (optimized!)
                
            } catch (\Exception $e) {
                Log::warning("Failed to check {$domain}: " . $e->getMessage());
                continue;
            }
        }
        
        return $availableDomains;
    }

    /**
     * Get real price from database for a domain
     */
    private function getRealPrice($domainName)
    {
        // Extract TLD from domain name
        $parts = explode('.', $domainName);
        if (count($parts) < 2) {
            return ['price' => 0, 'renewal' => 0, 'icann_fee' => 0, 'total_first_year' => 0];
        }
        
        $tld = end($parts);
        
        // Fetch price from database
        $priceData = DomainPrice::where('tld', $tld)
            ->where('is_active', true)
            ->first();
        
        if ($priceData) {
            $registration = floatval($priceData->registration_price);
            $icann = floatval($priceData->icann_fee);
            
            return [
                'price' => $registration,
                'renewal' => floatval($priceData->renewal_price),
                'icann_fee' => $icann,
                'total_first_year' => $registration + $icann
            ];
        }
        
        // Fallback if TLD not in database
        return [
            'price' => 14.99,
            'renewal' => 14.99,
            'icann_fee' => 0.18,
            'total_first_year' => 15.17
        ];
    }
}
