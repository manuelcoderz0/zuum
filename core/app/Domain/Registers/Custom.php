<?php

namespace App\Domain\Registers;

use App\Models\Admin;
use App\Models\DomainSetup;
use App\Models\AdminNotification;
use App\Models\DomainRegister;
use Illuminate\Support\Facades\Http;

class Custom{

    public $url;
    public $tld;
    public $domain; 
    public $request;
    public $username;
    public $requestIP; 
    public $customAcc;
    public $register;
    public $singleSearch;

    public function __construct($domain){		
		$this->domain = $domain;
        $this->requestIP  = getRealIP(); 
        
        $this->register = DomainRegister::where('alias', 'Custom')->firstOrFail();
        $this->url = $this->register->test_mode ? 'https://api.sandbox.namecheap.com/xml.response' : 'https://api.namecheap.com/xml.response';
      
        $this->namecheapAcc = $this->register->params;
        $this->username = $this->register->test_mode ? $this->namecheapAcc->sandbox_username->value : $this->namecheapAcc->username->value;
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

    
  
        
        
        
   public function register() {
          
    $domain = $this->domain;
    $user = $domain->user;
    $request = $this->request;
    
    $nameservers = $this->makeNameservers($request, $domain);
       
    $array = explode(',', $nameservers);
    $ns1 = @$array[0];
    $ns2 = @$array[1];
    $ns3 = @$array[2];
    $ns4 = @$array[3];
    
    
    $countryData = (array)json_decode(file_get_contents(resource_path('views/partials/country.json')));
    $dialCode = @$countryData[@$user->country_code]->dial_code;
    $countCode = strlen($dialCode);
    
    $withoutCode = substr($user->mobile, $countCode);
    $phone = '+'.@$dialCode.'.'.$withoutCode;

    
    
    
    $endpoint = "https://clients.domainking.ng/modules/addons/DomainsReseller/api/index.php";
    $action = "/order/domains/register";
    
    // Define the API request parameters
    $params = [
        "domain" => $domain->domain,
        
        "regperiod" => $domain->reg_period,
        "nameservers" => $nameservers,
        "contacts" => [
            "registrant" => [
                "firstname" => $user->firstname,
                "lastname" => $user->lastname,
                "fullname" => $user->fullname,
         "companyname"  => "CompanyName",
         "email"  => $user->email,
         "address1"  => @$user->address->address ?? 'N/A',
         "address2"  => "",
         "city"  => @$user->address->city ?? 'N/A',
         "state"  => @$user->address->state ?? 'N/A',
         "zipcode"  => @$user->address->zip ?? 'N/A',
         "country"  => @$user->country_code ?? 'N/A',
         "phonenumber" => $phone,
                // Add other contact details here
            ],
            "tech" => [
                "firstname" => $user->firstname,
                "lastname" => $user->lastname,
                "fullname" => $user->fullname,
         "companyname"  => "CompanyName",
         "email"  => $user->email,
         "address1"  => @$user->address->address ?? 'N/A',
         "address2"  => "",
         "city"  => @$user->address->city ?? 'N/A',
         "state"  => @$user->address->state ?? 'N/A',
         "zipcode"  => @$user->address->zip ?? 'N/A',
         "country"  => @$user->country_code ?? 'N/A',
         "phonenumber" => $phone,
                // Add other contact details here
            ],
            "billing" => [
                "firstname" => $user->firstname,
                "lastname" => $user->lastname,
                "fullname" => $user->fullname,
         "companyname"  => "CompanyName",
         "email"  => $user->email,
         "address1"  => @$user->address->address ?? 'N/A',
         "address2"  => "",
         "city"  => @$user->address->city ?? 'N/A',
         "state"  => @$user->address->state ?? 'N/A',
         "zipcode"  => @$user->address->zip ?? 'N/A',
         "country"  => @$user->country_code ?? 'N/A',
         "phonenumber" => $phone,
                // Add other contact details here
            ],
            "admin" => [
                "firstname" => $user->firstname,
                "lastname" => $user->lastname,
                "fullname" => $user->fullname,
         "companyname"  => "CompanyName",
         "email"  => $user->email,
         "address1"  => @$user->address->address ?? 'N/A',
         "address2"  => "",
         "city"  => @$user->address->city ?? 'N/A',
         "state"  => @$user->address->state ?? 'N/A',
         "zipcode"  => @$user->address->zip ?? 'N/A',
         "country"  => @$user->country_code ?? 'N/A',
         "phonenumber" => $phone,
                // Add other contact details here
            ],
            // Add other contact types (tech, billing, admin) here
        ],
        
    ];

    // Define the API headers with your email and token
    $headers = [
        "username: manuelcoderz0@gmail.com",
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
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($httpCode === 200) {
        return ['success' => true, 'message' => 'Domain registered successfully'];
    } else {
        return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
    }

}




public function renew(){

        $domain = $this->domain;
        $request = $this->request;
      
        $endpoint ="https://clients.domainking.ng/modules/addons/DomainsReseller/api/index.php";
        $action = "/order/domains/renew";
  
        $params = [
            "domain"    => $domain->domain,
            "regperiod" => "1",
        ];
        
        $headers = [
            "username: manuelcoderz0@gmail.com",
            "token: ". base64_encode(hash_hmac("sha256", "vmcBdqNwyoDpLpS0vqrXcsszdUIK0fOQ", "manuelcoderz0@gmail.com:".gmdate("y-m-d H")))
        ];
        
        
        $curl = curl_init();
        
        curl_setopt($curl, CURLOPT_URL, "{$endpoint}{$action}");
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    
        curl_close($curl);
    
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'Domain renewed successfully'];
        } else {
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
    }



 public function getContact(){

        $domain = $this->domain;
        $request = $this->request;
      
        $endpoint ="https://clients.domainking.ng/modules/addons/DomainsReseller/api/index.php";
        $action = "/domains/{$domain->domain}/contact";
  
        $params = [
            "domain"    => $domain->domain,
        ];
        
        $headers = [
            "username: manuelcoderz0@gmail.com",
            "token: ". base64_encode(hash_hmac("sha256", "vmcBdqNwyoDpLpS0vqrXcsszdUIK0fOQ", "manuelcoderz0@gmail.com:".gmdate("y-m-d H")))
        ];
        
        
        $curl = curl_init();
        
        curl_setopt($curl, CURLOPT_URL, "{$endpoint}{$action}");
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    
        curl_close($curl);
    
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'Whois successfully'];
        } else {
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
    }
    
    
    
    
    
    
public function setContact(){

       
        $domain = $this->domain;
        $request = $this->request;
      
        $endpoint ="https://clients.domainking.ng/modules/addons/DomainsReseller/api/index.php";
        $action = "/domains/{$domain->domain}/contact";
  
        $params = [
            "domain"    => $domain->domain,
            "contacts" => [
            "registrant" => [
                "firstname" => $user->firstname,
                "lastname" => $user->lastname,
                "fullname" => $user->fullname,
         "companyname"  => "CompanyName",
         "email"  => $user->email,
         "address1"  => @$user->address->address ?? 'N/A',
         "address2"  => "",
         "city"  => @$user->address->city ?? 'N/A',
         "state"  => @$user->address->state ?? 'N/A',
         "zipcode"  => @$user->address->zip ?? 'N/A',
         "country"  => @$user->country_code ?? 'N/A',
         "phonenumber" => $phone,
                // Add other contact details here
            ],
            "tech" => [
                "firstname" => $user->firstname,
                "lastname" => $user->lastname,
                "fullname" => $user->fullname,
         "companyname"  => "CompanyName",
         "email"  => $user->email,
         "address1"  => @$user->address->address ?? 'N/A',
         "address2"  => "",
         "city"  => @$user->address->city ?? 'N/A',
         "state"  => @$user->address->state ?? 'N/A',
         "zipcode"  => @$user->address->zip ?? 'N/A',
         "country"  => @$user->country_code ?? 'N/A',
         "phonenumber" => $phone,
                // Add other contact details here
            ],
            "billing" => [
                "firstname" => $user->firstname,
                "lastname" => $user->lastname,
                "fullname" => $user->fullname,
         "companyname"  => "CompanyName",
         "email"  => $user->email,
         "address1"  => @$user->address->address ?? 'N/A',
         "address2"  => "",
         "city"  => @$user->address->city ?? 'N/A',
         "state"  => @$user->address->state ?? 'N/A',
         "zipcode"  => @$user->address->zip ?? 'N/A',
         "country"  => @$user->country_code ?? 'N/A',
         "phonenumber" => $phone,
                // Add other contact details here
            ],
            "admin" => [
                "firstname" => $user->firstname,
                "lastname" => $user->lastname,
                "fullname" => $user->fullname,
         "companyname"  => "CompanyName",
         "email"  => $user->email,
         "address1"  => @$user->address->address ?? 'N/A',
         "address2"  => "",
         "city"  => @$user->address->city ?? 'N/A',
         "state"  => @$user->address->state ?? 'N/A',
         "zipcode"  => @$user->address->zip ?? 'N/A',
         "country"  => @$user->country_code ?? 'N/A',
         "phonenumber" => $phone,
                // Add other contact details here
            ],
            
         ],
        ];
        
        $headers = [
            "username: manuelcoderz0@gmail.com",
            "token: ". base64_encode(hash_hmac("sha256", "vmcBdqNwyoDpLpS0vqrXcsszdUIK0fOQ", "manuelcoderz0@gmail.com:".gmdate("y-m-d H")))
        ];
        
        
        $curl = curl_init();
        
        curl_setopt($curl, CURLOPT_URL, "{$endpoint}{$action}");
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    
        curl_close($curl);
    
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'Whois successfully'];
        } else {
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
    }
    
    
    



public function changeNameservers() {
    $domain = $this->domain;
    $request = $this->request;
    $nameservers = $this->makeNameservers($request, $domain, true);

    $array = explode(',', $nameservers);
    $ns1 = @$array[0];
    $ns2 = @$array[1];
    $ns3 = @$array[2];
    $ns4 = @$array[3];
    
    $endpoint = "https://clients.domainking.ng/modules/addons/DomainsReseller/api/index.php";
    $action = "/domains/{$domain->domain}/nameservers/register";  // Replace with the actual action
    $params     = [
    "domain"    => $domain->domain,
    "ipaddress" => $this->requestIP,
    "nameservers" => [
      "ns1.zuumservers.com", #nameserver1
      "ns2.zuumservers.com",
      ],
    "ns1" => "ns1.zuumservers.com",
    "ns2" => "ns2.zuumservers.com",
  ];

    $headers = [
    "username: manuelcoderz0@gmail.com",
    "token: ". base64_encode(hash_hmac("sha256", "vmcBdqNwyoDpLpS0vqrXcsszdUIK0fOQ", "manuelcoderz0@gmail.com:".gmdate("y-m-d H")))
];

    $curl = curl_init();

    curl_setopt($curl, CURLOPT_URL, "{$endpoint}{$action}");
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($params));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($httpCode === 200) {
        
        $domain->ns1 = @$ns1; 
        $domain->ns2 = @$ns2; 
        $domain->ns3 = @$ns3; 
        $domain->ns4 = @$ns4; 
        $domain->save();
            
        return ['success' => true, 'message' => 'Domain nameservers changed successfully'];
    } else {
        return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
    }
}






public function enableIdProtection(){
        
         $domain = $this->domain;

         $endpoint = "https://clients.domainking.ng/modules/addons/DomainsReseller/api/index.php";
    $action = "/domains/{$domain->domain}/protectid
";  // Replace with the actual action
    $params     = [
    "domain"    => $domain->domain,
    "status" => "1",
  ];

    $headers = [
    "username: manuelcoderz0@gmail.com",
    "token: ". base64_encode(hash_hmac("sha256", "vmcBdqNwyoDpLpS0vqrXcsszdUIK0fOQ", "manuelcoderz0@gmail.com:".gmdate("y-m-d H")))
];

    $curl = curl_init();

    curl_setopt($curl, CURLOPT_URL, "{$endpoint}{$action}");
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($params));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($httpCode === 200) {
        return ['success' => true, 'message' => 'ID protection enabled successfully'];
        $domain->id_protection = 1; 
        $domain->save();
    } else {
        return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
    }

    }
    
    
    
    
    

    

public function disableIdProtection(){
        
          $domain = $this->domain;

         $endpoint = "https://clients.domainking.ng/modules/addons/DomainsReseller/api/index.php";
    $action = "/domains/{$domain->domain}/protectid
";  // Replace with the actual action
    $params     = [
    "domain"    => $domain->domain,
    "status" => "2",
  ];

    $headers = [
    "username: manuelcoderz0@gmail.com",
    "token: ". base64_encode(hash_hmac("sha256", "vmcBdqNwyoDpLpS0vqrXcsszdUIK0fOQ", "manuelcoderz0@gmail.com:".gmdate("y-m-d H")))
];

    $curl = curl_init();

    curl_setopt($curl, CURLOPT_URL, "{$endpoint}{$action}");
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($params));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($httpCode === 200) {
        return ['success' => true, 'message' => 'ID protection disabled successfully'];
        $domain->id_protection = 0; 
        $domain->save();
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
        "tldsToInclude" => ["$tld"], // Customize the TLDs you want to check
        "isIdnDomain" => true,
        "premiumEnabled" => true,
        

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
            $index = 0;

            foreach($response as $dataDomain => $data){
                $dataDomain = @$data['domainName'];
                $dataTld = getTld($dataDomain);
                $getSetup = $domainSetup->where('extension', $dataTld)->first();

                $result[] = [
                    'match' => 0,
                    'domain' => $data['domainName'],
                    'setup' => $getSetup,
                    'tld' => $data['tldNoDots'],
                    'available' => $data['legacyStatus'] == "available" ? true : false,

                ];

                if($domain == $dataDomain){
                    $result[$index]['match'] = 999;
                }
                
                $index++;

            }

            return [
                'success'=>true, 
                'regster_name'=>'custom', 
                'domain'=>$domain, 
                'sld'=>$sld, 
                'tld'=>$tld, 
                'isSupported'=>$isSupported, 
                'data'=>$result
            ];

        
        curl_close($curl);
    }
        
   }