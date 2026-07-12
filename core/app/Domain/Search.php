<?php

namespace App\Domain;

use Illuminate\Support\Facades\Http;
use App\Models\DomainSetup;

class Search
{
    /**
     * Search for a domain and get suggestions using WhoisFreaks API.
     *
     * @param string $domain
     * @param bool $single_search
     * @return array
     */
    public static function domain($domain, $single_search = false)
    {
        $sld = getSld($domain);
        $tld = getTld($domain);
        $domain_setup = DomainSetup::active()->with('pricing')->get(['id', 'extension', 'reg']);
        $is_supported = $tld && $domain_setup->where('extension', $tld)->first();

        try {
            $params = [
                'apiKey' => 'c7b9639629954d2f888a4c34763247d7',
                'domain' => $domain,
            ];
            
            if (!$single_search) {
                $params['sug'] = 'true';
                $params['count'] = 10;
            }

            //$http_response = Http::timeout(10)->get('https://api.whoisfreaks.com/v1.0/domain/availability', $params);
            //$response = $http_response->json();
            
            try {
                $http_response = Http::timeout(10)->get('https://api.whoisfreaks.com/v1.0/domain/availability', $params);
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                return ['success' => false, 'message' => 'Domain search timed out. Please try again.'];
            }
            
            $response = $http_response->json();
            
            if (@$response['status'] === 'ERROR') {
                //return ['success' => false, 'message' => $response['message'] ?? 'API Error'];
                return ['success' => false, 'message' => 'API error, please try again'];
            }
            
            $results = $response['domain_available_response'] ?? [$response];
            
            if ($single_search) {
                $result_tld = getTld($results[0]['domain']);
                $setup = $domain_setup->where('extension', $result_tld)->first();
                
                return [
                    'success'     => true,
                    'domain'      => $domain,
                    'sld'         => $sld,
                    'tld'         => $tld,
                    'isSupported' => (bool) $is_supported,
                    'setup'       => $setup,
                    'data'        => $results,
                ];
            }
            
            $final_results = [];
            $searched_domain_found = false;
            
            foreach ($results as $result) {
                $result_tld = getTld($result['domain']);
                $setup = $domain_setup->where('extension', $result_tld)->first();
                
                if (!$setup) {
                    continue;
                }
                
                $is_searched_domain = ($domain == $result['domain']);
                if ($is_searched_domain) {
                    $searched_domain_found = true;
                }
                
                $final_results[] = [
                    'match'     => $is_searched_domain ? 999 : 0,
                    'domain'    => $result['domain'],
                    'setup'     => $setup,
                    'available' => (bool) $result['domainAvailability'],
                ];
            }
            
            // Sort by match (searched domain first)
            usort($final_results, function($a, $b) {
                return $b['match'] - $a['match'];
            });
            
            return [
                'success'     => true,
                'domain'      => $domain,
                'sld'         => $sld,
                'tld'         => $tld,
                'isSupported' => (bool) $is_supported,
                'data'        => $final_results,
            ];
            
        } catch (\Exception $error) {
            return ['success' => false, 'message' => $error->getMessage()];
        }
    }
}
