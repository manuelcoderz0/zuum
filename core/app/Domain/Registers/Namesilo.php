<?php

namespace App\Domain\Registers;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\AdminNotification;
use App\Models\Contact;
use App\Models\DomainRegister;
use App\Models\DomainSetup;
use Illuminate\Support\Facades\Http;

class Namesilo{

    public $ursl;
    public $tld;
    public $domain; 
    public $request;
    public $namesiloAcc;
    public $register;
    public $singleSearch;
    

    public function __construct($domain){	
		$this->domain = $domain;
        $this->register = DomainRegister::where('alias', 'Namesilo')->firstOrFail();
        $this->url = $this->register->test_mode ? 'https://sandbox namesilo.com' : 'https://sandbox.namesilo.com';
        $this->namesiloAcc = $this->register->params;
   
	} 

    protected function makeNameservers($request, $domain, $noChange = false){
  
        $nameservers = null;
        $server = @$domain->hosting->server;

        //When users try to change their nameservers
        if($request){
            $nameservers = $request->ns1.','.$request->ns2;
            
            if($request->ns3){
                $nameservers .= ','.$request->ns3;
            }
    
            if($request->ns4){
                $nameservers .= ','.$request->ns4;
            }

            return $nameservers;
        }

        //When admin try to change their nameservers
        if($noChange){
            $nameservers = $domain->ns1.','.$domain->ns2;

            if($domain->ns3){
                $nameservers .= ','.$domain->ns3;
            }
    
            if($domain->ns4){
                $nameservers .= ','.$domain->ns4;
            }

            return $nameservers;
        }

        //If a server available for the domain
        if(@$server){
            $nameservers = $server->ns1.','.$server->ns2;
   
            if($server->ns3){
                $nameservers .= ','.$server->ns3;
            }
    
            if($server->ns4){
                $nameservers .= ','.$server->ns4;
            }

            return $nameservers;
        }
        
        //If nameservers exist on the domain  
        if($domain->ns1 && $domain->ns2){
            $nameservers = $domain->ns1.','.$domain->ns2;

            if($domain->ns3){
                $nameservers .= ','.$domain->ns3;
            }
    
            if($domain->ns4){
                $nameservers .= ','.$domain->ns4;
            }

            return $nameservers;
        }

        //When there are no nameservers
        $nameservers = $this->register->ns1.','.$this->register->ns2;

        if($this->register->ns3){
            $nameservers .= ','.$this->register->ns3;
        }

        if($this->register->ns4){
            $nameservers .= ','.$this->register->ns4;
        }
        
        return $nameservers;
    }
             
    public function register(): array{
       
        $domain = $this->domain;
        $user = $domain->user;
        $request = $this->request;
        
        $contact = Contact::find($domain->contact_id);
        $source = $contact ?? $user;
    
        // Generate nameservers
        $nameservers = $this->makeNameservers($request, $domain);
    
        $array = explode(',', $nameservers);
        $ns1 = $array[0] ?? null;
        $ns2 = $array[1] ?? null;
        $ns3 = $array[2] ?? null;
        $ns4 = $array[3] ?? null;
    
        // Fetch country data and extract phone details
        $countryData = json_decode(file_get_contents(resource_path('views/partials/country.json')), true);
        $dialCode = $countryData[$source->country_code]['dial_code'] ?? '';
        $countCode = strlen($dialCode);
        $phoneWithoutCode = substr($source->mobile, $countCode);
    
        // Extract user details
        $fn = $source->firstname;
        $ln = $source->lastname;
        $ad = $source->address ?? 'N/A';
        $cy = $source->city ?? 'N/A';
        $st = $source->state ?? 'N/A';
        $ct = $source->country_code ?? 'N/A';
        $em = $source->email;
        $ph = $phoneWithoutCode;
    
        // Prepare API request
        $url = "https://www.namesilo.com/api/registerDomain?version=1&type=xml";
        $api = "3db3149f5056f6b0e481ca2";
        $domainName = $domain->domain;
        $years = "1";
        $renew = "0"; // Disable auto-renew
        $nst = http_build_query([
            'ns1' => $ns1,
            'ns2' => $ns2
        ]);
    
        $send_url = "$url&key=$api&domain=$domainName&years=$years&fn=$fn&ln=$ln&ad=$ad&cy=$cy&st=$st&ct=$ct&em=$em&ph=$ph&private=1&auto_renew=$renew&$nst";
    
        // Send request to the API
        $cURLConnection = curl_init($send_url);
        curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, false);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
    
        $response = curl_exec($cURLConnection);
        $httpCode = curl_getinfo($cURLConnection, CURLINFO_HTTP_CODE);
    
        if (curl_errno($cURLConnection)) {
            $errorMessage = curl_error($cURLConnection);
            curl_close($cURLConnection);
            return ['success' => false, 'message' => "Curl error: $errorMessage"];
        }
    
        curl_close($cURLConnection);
    
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'Domain registered successfully'];
        } else {
            return ['success' => false, 'message' => "HTTP error: $httpCode"];
        }
    }
    
    public function registrarLock(){
        
        $domain = $this->domain;
        $domainStatus = ($domain->registrar_lock == 0) ? 'domainLock' : 'domainUnlock';
    
        $url = "https://www.namesilo.com/api/$domainStatus?version=1&type=xml";
        $api = "3db3149f5056f6b0e481ca2";
        $domainName = $domain->domain; // domain to register
    
        $send_url = $url . "&key=" . $api . "&domain=" . $domainName;
    
        $cURLConnection = curl_init($send_url);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
    
        $apiResponse = curl_exec($cURLConnection);
        $httpCode = curl_getinfo($cURLConnection, CURLINFO_HTTP_CODE);
        curl_close($cURLConnection);
    
        // Check for curl errors
        if ($apiResponse === false) {
            return ['success' => false, 'message' => 'CURL error: ' . curl_error($cURLConnection)];
        }
    
        // Toggle the lock status
        $domain->registrar_lock = !$domain->registrar_lock;
        $domain->save();
    
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'Domain updated successfully'];
        } else {
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
    }

    public function renew(){
        $domain = $this->domain;
        $request = $this->request;

        $url = "https://www.namesilo.com/api/renewDomain?version=1&type=xml";
        $api = "3db3149f5056f6b0e481ca2";
        $domain = $domain->domain; #domain to register
        $years = "1";
        
        $send_url = $url."&key=".$api."&domain=".$domain."&years=".$years;
        
        
        $cURLConnection = curl_init($send_url);
        curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, false);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
        
        $apiResponse = curl_exec($cURLConnection);
        
        
        $response = curl_exec($cURLConnection);
        $httpCode = curl_getinfo($cURLConnection, CURLINFO_HTTP_CODE);
    
        curl_close($cURLConnection);
    
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'Domain renewed successfully'];
        } else {
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }

    }
    
    public function getContact(){
      
        try{
        
            $domain = $this->domain;
            
            if(!$domain->contact_id){
            
                $url = 'https://www.namesilo.com/api/getDomainInfo';
                $params = [
                    'version' => '1',
                    'type' => 'json',
                    'key' => '3db3149f5056f6b0e481ca2',
                    'domain' => $domain->domain,
                ];
        
                // Make a GET request to the API
                $response = Http::get($url, $params);
        
                // Decode the JSON response
                $details = $response->json();
        
                // Check if the response contains the expected data
                if (isset($details['reply']['contact_ids']['registrant'])) {
                    $registrantContactId = $details['reply']['contact_ids']['registrant'];
        
                    // Save the contact_id in the database
                    $domain->contact_id = $registrantContactId;
                    $domain->save();
        
                }
            }
            
            $url = 'https://www.namesilo.com/api/contactList';
            $params = [
                'version' => '1',
                'type' => 'json',
                'key' => '3db3149f5056f6b0e481ca2',
                'domain' => $domain->domain,
                'contact_id' => $domain->contact_id
            ];
    
            // Make a GET request to the API
            $response = Http::get($url, $params);
            
            $response = json_decode($response,true);
            
        }catch(\Exception  $error){
            return ['success'=>false, 'message'=>$error->getMessage()];
        }

        return ['success'=>true, 'response'=>$response];
        
        
    }

    public function setContact(){
      
        $domain = $this->domain;
        $request = $this->request;
    
    
        // Extract user details
        $fn = $request->first_name;
        $ln = $request->last_name;
        $ad = $request->address;
        $ad2 = $request->address2;
        $cy = $request->city;
        $zp = $request->zip;
        $st = $request->state;
        $ct = $request->country;
        $em = $request->email;
        $ph = $request->phone;
    
        // Prepare API request
        $url = "https://www.namesilo.com/api/contactUpdate?version=1&type=xml";
        $api = "3db3149f5056f6b0e481ca2";
        $contact_id = $domain->contact_id;
        
    
        $send_url = "$url&key=$api&contact_id=$contact_id&fn=$fn&ln=$ln&ad=$ad&ad2=$ad2&cy=$cy&st=$st&ct=$ct&em=$em&ph=$ph";
    
        // Send request to the API
        $cURLConnection = curl_init($send_url);
        curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, false);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
    
        $response = curl_exec($cURLConnection);
        $httpCode = curl_getinfo($cURLConnection, CURLINFO_HTTP_CODE);
    
        if (curl_errno($cURLConnection)) {
            $errorMessage = curl_error($cURLConnection);
            curl_close($cURLConnection);
            return ['success' => false, 'message' => "Curl error: $errorMessage"];
        }
    
        curl_close($cURLConnection);
    
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'Domain registered successfully'];
        } else {
            return ['success' => false, 'message' => "HTTP error: $httpCode"];
        }
    }

    public function authCode() {
        $domain = $this->domain;
        $request = $this->request;
        
        $url = "https://www.namesilo.com/api/retrieveAuthCode?version=1&type=xml";
        $api = "3db3149f5056f6b0e481ca2";
        
        $send_url = "$url&key=$api&domain={$domain->domain}";
        
        $cURLConnection = curl_init($send_url);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($cURLConnection);
        $httpCode = curl_getinfo($cURLConnection, CURLINFO_HTTP_CODE);
        
        if (curl_errno($cURLConnection)) {
            $errorMessage = curl_error($cURLConnection);
            curl_close($cURLConnection);
            return ['success' => false, 'message' => "Curl error: $errorMessage"];
        }
        
        curl_close($cURLConnection);
        
        if ($httpCode === 200) {
            // Parse the XML response
            $xmlResponse = simplexml_load_string($response);
            if ($xmlResponse->reply->code == '300') { // Check if the code is a success (e.g., 300)
                return ['success' => true, 'message' => 'Authcode sent to email successfully'];
            } else {
                return ['success' => false, 'message' => (string)$xmlResponse->reply->detail];
            }
        } else {
            return ['success' => false, 'message' => "HTTP error: $httpCode"];
        }
    }
    
    public function sync(){
      
        try{
        
            $domain = $this->domain;
            
            $url = 'https://www.namesilo.com/api/getDomainInfo';
            $params = [
                'version' => '1',
                'type' => 'json',
                'key' => '3db3149f5056f6b0e481ca2',
                'domain' => $domain->domain,
            ];
    
            // Make a GET request to the API
            $response = Http::get($url, $params);
            
            //dd($response->json());
    
            // Decode the JSON response
            $details = $response->json();
    
            // Check if the response contains the expected data
            if (isset($details['reply'])) {
                $status = $details["reply"]["status"];
                $regdate = $details["reply"]["created"];
                $expdate = $details["reply"]["expires"];
                $private = $details["reply"]["private"];
                $locked = $details["reply"]["locked"];
                $nameservers = $details['reply']['nameservers'];
    
                // Loop through the first 4 nameservers and save them
                foreach ($nameservers as $index => $ns) {
                    if ($index < 4) {
                        $domain->{"ns" . ($index + 1)} = $ns['nameserver']; // Saving ns1, ns2, ns3, ns4
                    }
                }
        
                $domain->reg_date = Carbon::parse($regdate);
                $domain->expiry_date = Carbon::parse($expdate);
                $domain->next_due_date = Carbon::parse($expdate);
                $domain->next_invoice_date = Carbon::parse($expdate)->subMonth();
                $domain->status = ['Active' => 1, 'Pending' => 2, 'Expired' => 4][$status] ?? 0;
                $domain->id_protection = $private === 'Yes' ? 1 : 0;
                $domain->registrar_lock = $locked === 'Yes' ? 1 : 0;
                $domain->save();
    
            }
            
            
        }catch(\Exception  $error){
            return ['success'=>false, 'message'=>$error->getMessage()];
        }

        return ['success' => true, 'message' => 'ok'];
        
    }

    public function changeNameservers(): array {
        $domain = $this->domain;
        $request = $this->request;
        $nameservers = $this->makeNameservers($request, $domain, true);
    
        $array = explode(',', $nameservers);
        $ns1 = $array[0] ?? null;
        $ns2 = $array[1] ?? null;
        $ns3 = $array[2] ?? null;
        $ns4 = $array[3] ?? null;
        
        $url = "https://www.namesilo.com/api/changeNameServers?version=1&type=xml";
        $api = "3db3149f5056f6b0e481ca2";
        $renew = "0"; // Disable auto-renew
        $nst = http_build_query([
            'ns1' => $ns1,
            'ns2' => $ns2,
            'ns3' => $ns3,
            'ns4' => $ns4
        ]);
    
        $send_url = "$url&key=$api&domain={$domain->domain}&$nst";
    
        $cURLConnection = curl_init($send_url);
        curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, false);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
    
        $response = curl_exec($cURLConnection);
        $httpCode = curl_getinfo($cURLConnection, CURLINFO_HTTP_CODE);
    
        if (curl_errno($cURLConnection)) {
            $errorMessage = curl_error($cURLConnection);
            curl_close($cURLConnection);
            return ['success' => false, 'message' => "Curl error: $errorMessage"];
        }
    
        curl_close($cURLConnection);
    
        if ($httpCode === 200) {
            $domain->ns1 = $ns1;
            $domain->ns2 = $ns2;
            $domain->ns3 = $ns3;
            $domain->ns4 = $ns4;
            $domain->save();
            
            return ['success' => true, 'message' => 'Domain nameservers changed successfully'];
        } else {
            return ['success' => false, 'message' => "HTTP error: $httpCode"];
        }
    }

    public function enableIdProtection(){

        $domain = $this->domain;

        $url = "https://www.namesilo.com/api/addPrivacy?version=1&type=xml";
        $api = "3db3149f5056f6b0e481ca2";
        $domain = $domain->domain; #domain to register
        
        $send_url = $url."&key=".$api."&domain=".$domain;
        
        
        $cURLConnection = curl_init($send_url);
        curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, false);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
        
        $apiResponse = curl_exec($cURLConnection);
        
        
        $response = curl_exec($cURLConnection);
        $httpCode = curl_getinfo($cURLConnection, CURLINFO_HTTP_CODE);
    
        curl_close($cURLConnection);
    
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'Domain privacy enabled successfully'];
        } else {
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }

    }

    public function disableIdProtection(){

        $domain = $this->domain;

        $url = "https://www.namesilo.com/api/removePrivacy?version=1&type=xml";
        $api = "3db3149f5056f6b0e481ca2";
        $domain = $domain->domain; #domain to register
        
        $send_url = $url."&key=".$api."&domain=".$domain;
        
        
        $cURLConnection = curl_init($send_url);
        curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, false);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
        
        $apiResponse = curl_exec($cURLConnection);
        
        
        $response = curl_exec($cURLConnection);
        $httpCode = curl_getinfo($cURLConnection, CURLINFO_HTTP_CODE);
    
        curl_close($cURLConnection);
    
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'Domain privacy disabled successfully'];
        } else {
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }

    }
    
    protected function adminNotification($data, $message){
        
        $adminNotification = new AdminNotification();
        $adminNotification->user_id = $data->user_id;
        $adminNotification->title = gettype($message) == 'array' ? implode('. ', $message) : $message;
        $adminNotification->api_response = 1;
        $adminNotification->click_url = urlPath('admin.order.domain.details', $data->id);
        $adminNotification->save();
    }    
  
    public function searchDomain(){
    

        $domain = $this->domain;

        $isSupported = true;
        $tlds = null;
        $domains = null;

        $sld = getSld($domain);
        $tld = getTld($domain);

        $domainSetup = DomainSetup::active()->with('pricing')->get(['id', 'extension']);
        if($tld && !$domainSetup->where('extension', $tld)->first()){
            $isSupported = false;
            
        }
        
        
            if($this->singleSearch){
            $tlds = substr($tld, 1);
        }else{
            $lastIndex = count($domainSetup) - 1;
            foreach ($domainSetup as $index => $data) {
                $tlds .= substr($data->extension, 1);
            
                // Append '&tlds=' only if the current element is not the last one
                if ($index !== $lastIndex) {
                    $tlds .= '&tlds=';
                }
            }
        }

        
            
    
    
        $endpoint = "https://clients.domainking.ng/modules/addons/DomainsReseller/api/index.php";
        $action = "/domains/lookup";
    
        $params = [
            "searchTerm" => $this->domain, // Replace with the domain you want to check
            "tldsToInclude" => ['com','net','org','com.ng','info','ng','top','biz','online','site','website','xyz','pro'], // Customize the TLDs you want to check
            
    
        ];
    
        $headers = [
            "username: manuelcoderz0@gmail.com", // Replace with your email
            "token: " . base64_encode(hash_hmac("sha256", "vmcBdqNwyoDpLpS0vqrXcsszdUIK0fOQ", "manuelcoderz0@gmail.com:" . gmdate("y-m-d H"))),
        ];
    
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, "{$endpoint}{$action}");
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    
        $response = curl_exec($curl);
 
            $response = json_decode(@$response, true); 
            if(@$response['status'] == 'ERROR'){
                return ['success'=>false ,'message'=>@$response['message']];
            }

            if($this->singleSearch){
                
                
                $dataDomain = @$data['domainName'];
                $dataTld = getTld($dataDomain);
                $getSetup = $domainSetup->where('extension', $dataTld)->first();

                return [
                    'success'=>true, 
                    'regster_name'=>'custom', 
                    'domain'=>$domain, 
                    'sld'=>$sld, 
                    'tld'=>$tld, 
                    'isSupported'=>$isSupported, 
                    'setup'=>$getSetup, 
                    'data'=>$response
                ];
            }

            $result = [];

            foreach ($response as $dataDomain => $data) {
                $dataDomain = @$data['domainName'];
                $dataTld = getTld($dataDomain);
                $getSetup = $domainSetup->where('extension', $dataTld)->first();
            
                // Check if the domain already exists in the result array
                $existingIndex = array_search($dataDomain, array_column($result, 'domain'));
            
                if ($existingIndex !== false) {
                    // Update the existing entry
                    $result[$existingIndex]['tld'] = $data['tldNoDots'];
                    $result[$existingIndex]['available'] = $data['legacyStatus'] == "available" ? true : false;
                    // ... update other fields as needed
                } else {
                    // Add a new entry
                    $result[] = [
                        'match' => 0,
                        'domain' => $data['domainName'],
                        'setup' => $getSetup,
                        'tld' => $data['tldNoDots'],
                        'available' => $data['legacyStatus'] == "available" ? true : false,
                    ];
            
                    // Increment $index only if the current domain matches the input domain
                    if ($domain == $dataDomain) {
                        $result[count($result) - 1]['match'] = 999;
                    }
                }
            }
            
            return [
                'success' => true,
                'regster_name' => 'custom',
                'domain' => $domain,
                'sld' => $sld,
                'tld' => $tld,
                'isSupported' => $isSupported,
                'data' => $result,
            ];
            
            

            
            curl_close($curl);
        }
            
   }


