<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WhoisController extends Controller
{
    public function index()
    {
        return view('admin.whois');
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'domain' => 'required|string|max:255',
        ]);

        $domain = strtolower(trim($request->domain));
        
        // Remove http://, https://, www.
        $domain = preg_replace('#^https?://(www\.)?#i', '', $domain);
        $domain = preg_replace('#/.*$#', '', $domain);

        try {
            $whoisData = $this->performWhoisLookup($domain);
            
            if (!$whoisData) {
                return back()->withErrors(['domain' => 'Could not retrieve WHOIS information for this domain.']);
            }

            // Parse the WHOIS data
            $parsedData = $this->parseWhoisData($whoisData);

            return view('admin.whois', [
                'domain' => $domain,
                'whoisData' => $whoisData,
                'rawData' => $whoisData,
                'parsedInfo' => $parsedData
            ]);

        } catch (\Exception $e) {
            return back()->withErrors(['domain' => 'Error: ' . $e->getMessage()]);
        }
    }

    private function parseWhoisData($rawData)
    {
        $info = [];
        
        // Parse registrar
        if (preg_match('/Registrar:\s*(.+)/i', $rawData, $matches)) {
            $info['registrar'] = trim($matches[1]);
        }
        
        // Parse dates
        if (preg_match('/Creation Date:\s*(.+)/i', $rawData, $matches)) {
            $info['created'] = trim($matches[1]);
        }
        if (preg_match('/Expir(?:ation|y) Date:\s*(.+)/i', $rawData, $matches)) {
            $info['expires'] = trim($matches[1]);
        }
        if (preg_match('/Updated Date:\s*(.+)/i', $rawData, $matches)) {
            $info['updated'] = trim($matches[1]);
        }
        
        // Parse status
        if (preg_match('/(?:Domain )?Status:\s*(.+)/i', $rawData, $matches)) {
            $info['status'] = trim($matches[1]);
        }
        
        // Parse nameservers
        preg_match_all('/Name Server:\s*(.+)/i', $rawData, $matches);
        if (!empty($matches[1])) {
            $info['nameservers'] = array_map('trim', $matches[1]);
        }
        
        return $info;
    }

    private function performWhoisLookup($domain)
    {
        // Extract TLD
        $parts = explode('.', $domain);
        $tld = end($parts);

        // WHOIS servers for common TLDs
        $whoisServers = [
            'com' => 'whois.verisign-grs.com',
            'net' => 'whois.verisign-grs.com',
            'org' => 'whois.pir.org',
            'info' => 'whois.afilias.net',
            'biz' => 'whois.biz',
            'us' => 'whois.nic.us',
            'uk' => 'whois.nic.uk',
            'ca' => 'whois.cira.ca',
            'au' => 'whois.aunic.net',
            'de' => 'whois.denic.de',
            'fr' => 'whois.nic.fr',
            'io' => 'whois.nic.io',
            'co' => 'whois.nic.co',
            'me' => 'whois.nic.me',
            'tv' => 'whois.nic.tv',
            'cc' => 'whois.nic.cc',
            'ws' => 'whois.website.ws',
            'mobi' => 'whois.dotmobiregistry.net',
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

    private function queryWhoisServer($server, $domain, $port = 43)
    {
        $fp = @fsockopen($server, $port, $errno, $errstr, 10);
        
        if (!$fp) {
            throw new \Exception("Connection failed: $errstr ($errno)");
        }

        fputs($fp, $domain . "\r\n");
        
        $result = '';
        while (!feof($fp)) {
            $result .= fgets($fp, 128);
        }
        
        fclose($fp);
        
        return $result;
    }
}
