<?php

namespace App\Domain\Registers;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\DomainSetup;
use App\Models\AdminNotification;
use App\Models\Contact;
use App\Models\DomainRegister;
use App\Lib\NetEppClient;
use App\Lib\NetEppProtocol;
use DOMDocument;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;
use Exception;

class CoCCA{

    public $url;
    public $tld;
    public $domain; 
    public $request;
    public $requestIP; 
    public $customAcc;
    public $register;
    public $singleSearch;

    public function __construct($domain){		
		$this->domain = $domain;
        $this->requestIP  = getRealIP(); 
        
        $this->register = DomainRegister::where('alias', 'CoCCA')->firstOrFail();
        $this->url = $this->register->test_mode ? 'https://api.sandbox.namecheap.com/xml.response' : 'https://api.namecheap.com/xml.response';
      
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
  
    function COCCAeppClient() {
 
        
        // Define EPP connection parameters
        $usernames = "zuumhost";
        $passwords = "ZuumHost@0005";
        $host = "registry.nic.net.ng";
        $port = "700";
        
        

        // Create SSL context (optional, adjust as per your security requirements)
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ]
        ]);
        
        // Connect to EPP server
        $use_ssl = true; // Adjust based on your server configuration
        
        

        // Instantiate EPP client (assuming NetEppClient class exists and is correctly defined)
        $client = new NetEppClient();

        
        $res = $client->connect($host, $port, 60, $use_ssl, $context);

        if (!$res) {
            throw new Exception("Failed to connect to EPP server");
        }

        // Perform EPP login
        $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
            <command>
                <login>
                    <clID>' . $usernames . '</clID>
                    <pw>' . $passwords . '</pw>
                    <options>
                        <version>1.0</version>
                        <lang>en</lang>
                    </options>
                    <svcs>
                        <objURI>urn:ietf:params:xml:ns:obj1</objURI>
                        <objURI>urn:ietf:params:xml:ns:obj2</objURI>
                        <objURI>urn:ietf:params:xml:ns:obj3</objURI>
                        <svcExtension>
                            <extURI>http://custom/obj1ext-1.0</extURI>
                        </svcExtension>
                    </svcs>
                </login>
                <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
            </command>
        </epp>');


        // Handle login response
        // Example: check if login was successful
        $doc = new DOMDocument();
        $doc->loadXML($request);
        
        // Extract status code and message
        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;

        
        if (!$this->eppSuccess($coderes)) { // '1000' is the standard EPP response code for successful login
            return ['success' => false, 'message' => "EPP login failed. Response code: $coderes. Message: $msg"];
        }
        
     
        // Return initialized client
        return $client;
    
    }

    function eppSuccess($code) {
    	if ($code >= 1000 && $code < 2000) {
                return true;
            }
    	return false;
    }
  
    public function generateHandle() {
        $stamp = time();
        $shuffled = str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ");
        $randStr = substr($shuffled, mt_rand(0, 45), 5);
        $handle = "$stamp$randStr";
        return $handle;
    }

    public function authKey() {
            $chars = "a0Zb1Yc2Xd3We4Vf5Ug6Th7Si8Rj9Qk8Pl7Om6Nn5Mo4Lp3Kq2Jr1Is0Ht1Gu2Fv3Ew4Dx5Cy6Bz7A";
            $max = strlen($chars) - 1;
            $eppKey = null;
            $i = 0;
            while ($i < 10) {
                    $eppKey .= $chars[mt_rand(0, $max)];
                    ++$i;
            }
            return $eppKey;
    }
    
    function array_empty($a) {
        foreach($a as $e)
            if(!empty($e))
                return false;
    
        return true;
    }
    
    function array_push_assoc($array, $key, $value){
    	$array[$key] = $value;
    	return $array;
    }
    
    public function changeNameservers() {
    # Grab variables
    $domain = $this->domain;
    $request = $this->request;

    # Generate nameservers array
    $nameserversString = $this->makeNameservers($request, $domain);
    $nameserversArray = explode(',', $nameserversString);

    # Generate array of new nameservers
    $nameservers = array_filter(array_slice($nameserversArray, 0, 5));

    # Get client instance
    try {
        $client = $this->COCCAeppClient();

        foreach ($nameservers as $nameserver) {
            # Get list of nameservers for domain
            $result = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
                <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                    <command>
                        <info>
                            <host:info xmlns:host="urn:ietf:params:xml:ns:host-1.0">
                                <host:name>' . $nameserver . '</host:name>
                            </host:info>
                        </info>
                        <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
                    </command>
                </epp>');

            # Parse XML result
            $doc = new DOMDocument();
            $doc->preserveWhiteSpace = false;
            $doc->loadXML($result);

            # Pull off status
            $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
            $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;

            # Check if the nameserver exists in the registry...if not, add it
            if ($coderes == '2303') {
                $createRequest = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
                    <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                        <command>
                            <create>
                                <host:create xmlns:host="urn:ietf:params:xml:ns:host-1.0">
                                    <host:name>' . $nameserver . '</host:name>
                                </host:create>
                            </create>
                            <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
                        </command>
                    </epp>');

                # Parse XML result
                $doc = new DOMDocument();
                $doc->loadXML($createRequest);

                # Pull off status
                $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
                $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;

                # Check if result is ok
                if (!$this->eppSuccess($coderes)) {
                    return ['success' => false, 'message' => "Could not create host ($nameserver): Code ($coderes) $msg"];
                }
            }
        }

        # Generate XML for nameservers to add
        $addhosts = '';
        foreach ($nameservers as $nameserver) {
            $addhosts .= '<domain:hostObj>' . $nameserver . '</domain:hostObj>' . "\n";
        }

        # Grab list of current nameservers
        $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
            <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                <command>
                    <info>
                        <domain:info xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
                            <domain:name hosts="all">' . $domain->domain . '</domain:name>
                        </domain:info>
                    </info>
                    <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
                </command>
            </epp>');

        # Parse XML result
        $doc = new DOMDocument();
        $doc->loadXML($request);

        # Pull off status
        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;

        # Check if result is ok
        if (!$this->eppSuccess($coderes)) {
            return ['success' => false, 'message' => "SaveNameservers/domain-info($domain->domain): Code ($coderes) $msg"];
        }

        # Generate list of nameservers to remove
        $hostlist = $doc->getElementsByTagName('hostObj');
        $remhosts = '';
        foreach ($hostlist as $host) {
            $remhosts .= '<domain:hostObj>' . $host->nodeValue . '</domain:hostObj>' . "\n";
        }

        # Build request
        $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
            <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                <command>
                    <update>
                        <domain:update xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
                            <domain:name>' . $domain->domain . '</domain:name>
                            <domain:add>
                                <domain:ns>' . $addhosts . '</domain:ns>
                            </domain:add>
                            <domain:rem>
                                <domain:ns>' . $remhosts . '</domain:ns>
                            </domain:rem>
                        </domain:update>
                    </update>
                    <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
                </command>
            </epp>');

        # Parse XML result
        $doc = new DOMDocument();
        $doc->loadXML($request);

        # Pull off status
        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;

        # Check if result is ok
        if (!$this->eppSuccess($coderes)) {
            return ['success' => false, 'message' => "SaveNameservers/domain-update($domain->domain): Code ($coderes) $msg"];
        }

        return ['success' => true, 'message' => 'OK'];
    } catch (\Exception $error) {
        return ['success' => false, 'message' => $error->getMessage()];
    }
}

    public function registrarLock(){   
        $domain = $this->domain;
        $request = $this->request;
        
        if ($domain->registrar_lock == 0) {
            try {
                $client = $this->COCCAeppClient();
    
                # Lock Domain
                $request = $client->request('<?xml version="1.0" encoding="UTF-8" standalone="no"?>
                    <epp xmlns="urn:ietf:params:xml:ns:epp-1.0" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
                      <command>
                        <update>
                          <domain:update xmlns:domain="urn:ietf:params:xml:ns:domain-1.0" xsi:schemaLocation="urn:ietf:params:xml:ns:domain-1.0 domain-1.0.xsd">
                            <domain:name>' . $domain->domain . '</domain:name>
                            <domain:add>
                              <domain:status s="clientDeleteProhibited"/>
                              <domain:status s="clientTransferProhibited"/>
                            </domain:add>
                          </domain:update>
                        </update>
                        <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
                      </command>
                    </epp>');
    
                # Parse XML result
                $doc = new \DOMDocument();
                $doc->loadXML($request);
                    
                $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
                $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
    
                # Check result
                if (!$this->eppSuccess($coderes)) {
                    return ['success' => false, 'message' => "Lock Domain($domain->domain): Code ($coderes) $msg"];
                }
                // Update the registrar lock status in the database
                $domain->registrar_lock = $domain->registrar_lock ? 0 : 1; // Toggle the lock status
                $domain->save();
    
                return ['success' => true, 'message' => "Domain ($domain->domain) locked successfully"];
    
            } catch (\Exception $error) {
                return ['success' => false, 'message' => $error->getMessage()];
            }
        }else{
            try {
				$client = $this->COCCAeppClient();

				# Lift Update Prohibited Lock
				$request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        		<epp xmlns="urn:ietf:params:xml:ns:epp-1.0" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
        		  <command>
        			<update>
        			  <domain:update xmlns:domain="urn:ietf:params:xml:ns:domain-1.0" xsi:schemaLocation="urn:ietf:params:xml:ns:domain-1.0 domain-1.0.xsd">
        				<domain:name>'.$domain->domain.'</domain:name>
        				<domain:rem>
        				<domain:status s="clientUpdateProhibited"/>
        				</domain:rem>
        			  </domain:update>
        			</update>
        			<clTRID>'.mt_rand().mt_rand().'</clTRID>
        		  </command>
        		</epp>
        		');
        		# Parse XML result
				$doc= new DOMDocument();
				$doc->loadXML($request);
        
        		$request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        		<epp xmlns="urn:ietf:params:xml:ns:epp-1.0" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
        		  <command>
        			<update>
        			  <domain:update xmlns:domain="urn:ietf:params:xml:ns:domain-1.0" xsi:schemaLocation="urn:ietf:params:xml:ns:domain-1.0 domain-1.0.xsd">
        				<domain:name>'.$domain->domain.'</domain:name>
        				<domain:rem>
        				  <domain:status s="clientDeleteProhibited"/>
        				  <domain:status s="clientTransferProhibited"/>
        				  <domain:status s="clientRenewProhibited"/>
        				</domain:rem>
        			  </domain:update>
        			</update>
        			<clTRID>'.mt_rand().mt_rand().'</clTRID>
        		  </command>
        		</epp>
        		');
				# Parse XML result
				$doc= new DOMDocument();
				$doc->loadXML($request);

				$coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
				$msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
				# Check result
				if (!$this->eppSuccess($coderes)) {
                    return ['success' => false, 'message' => "Unlock Domain($domain->domain): Code ($coderes) $msg"];
                }
                // Update the registrar lock status in the database
                $domain->registrar_lock = $domain->registrar_lock ? 0 : 1; // Toggle the lock status
                $domain->save();
    
                return ['success' => true, 'message' => "Domain ($domain->domain) unlocked successfully"];
                
            } catch (\Exception $error) {
                return ['success' => false, 'message' => $error->getMessage()];
            }
        }
    
        return ['success' => false, 'message' => "Domain lock is not enabled for ($domain->domain)"];
    }
    
    public function register() {
        
        $domain = $this->domain;
        
        $request = $this->request;
       
        $nameservers = $this->makeNameservers($request, $domain);
       
        $array = explode(',', $nameservers);
        $ns1 = @$array[0];
        $ns2 = @$array[1];
        $ns3 = @$array[2];
        $ns4 = @$array[3];
        $ns5 = @$array[3];
        
        $user = $domain->user;
        
         
        $contact = Contact::find($domain->contact_id);
        $source = $contact ?? $user;
    
    
        $countryData = (array)json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $dialCode = @$countryData[$source->country_code]->dial_code;
        $countCode = strlen($dialCode);
    
        $withoutCode = substr($source->mobile, $countCode);
        $phone = @$dialCode.'.'.$withoutCode;
        
              
    	$regperiod = $domain->reg_period;
    	//dd($source->country_code);
    	
    	# Get registrant details
    	$RegistrantFirstName = $source->firstname;
    	$RegistrantLastName = $source->lastname;
    	$RegistrantAddress1 = $source->address ?? 'N/A';
    	$RegistrantAddress2 = $source->address ?? 'N/A';
    	$RegistrantCity = $source->city ?? 'N/A';
    	$RegistrantStateProvince = $source->state ?? 'N/A';
    	$RegistrantPostalCode = $source->zip ?? 'N/A';
    	$RegistrantCountry = $source->country_code ?? 'N/A';
    	$RegistrantEmailAddress = $source->email;
    	$RegistrantPhone = $phone;
    	
    
        #Generate Handle
    	$regHandle = $this->generateHandle();
    	# Get admin details
    	$AdminFirstName = $source->firstname;
    	$AdminLastName = $source->lastname;
    	$AdminAddress1 = $source->address ?? 'N/A';
    	$AdminAddress2 = $source->address ?? 'N/A';
    	$AdminCity = $source->city ?? 'N/A';
    	$AdminStateProvince = $source->state ?? 'N/A';
    	$AdminPostalCode = $source->zip ?? 'N/A';
    	$AdminCountry = $source->country_code ?? 'N/A';
    	$AdminEmailAddress = $source->email;
    	$AdminPhone = $phone;
        $RegistrantOrganizationName = "Company";
    	#Generate Handle
    	$admHandle = $this->generateHandle();
    	
        
        
        $nameservers=array();
        if(!empty($ns1))
            array_push($nameservers,$ns1);
        if(!empty($ns2))
            array_push($nameservers,$ns2);
        if(!empty($ns3))
            array_push($nameservers,$ns3);
        if(!empty($ns4))
            array_push($nameservers,$ns4);
        if(!empty($ns5))
            array_push($nameservers,$ns5);
    
    	
    
        # Get client instance
        try {
        $client = $this->COCCAeppClient();
        
        $domainName = $this->domain;
        
        // Iterate over nameservers
        for ($i = 0; $i < count($nameservers); $i++) {
            // Get info about the nameserver
            $result = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
            <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                <command>
                    <info>
                        <host:info xmlns:host="urn:ietf:params:xml:ns:host-1.0">
                            <host:name>' . $nameservers[$i] . '</host:name>
                        </host:info>
                    </info>
                    <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
                </command>
            </epp>');
    
    
    
            // Parse XML result
            $doc = new DOMDocument();
            $doc->preserveWhiteSpace = false;
            $doc->loadXML($result);
    
            // Extract status code and message
            $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
            $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
    
            // Check if the nameserver exists (status code 2303)
            if ($coderes == '2303') {
                // Create the nameserver
                $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
                <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                    <command>
                        <create>
                            <host:create xmlns:host="urn:ietf:params:xml:ns:host-1.0">
                                <host:name>' . $nameservers[$i] . '</host:name>
                            </host:create>
                        </create>
                        <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
                    </command>
                </epp>');
    
    
                // Parse XML result
                $doc = new DOMDocument();
                $doc->loadXML($request);
    
                // Extract status code and message
                $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
                $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
    
                // Check if creation was successful
                if (!eppSuccess($coderes)) {
                    return ['success' => false, 'message' => "Could not Create host($nameservers[$i]): Code ($coderes) $msg"];
                    return $values;
                }
                
            }
        }
    
       
    
    
    
    
    // End create nameservers  /////////
    
         # Generate XML for nameservers
            if ($nameserver1 = $ns1) {
                $add_hosts = '
            <domain:hostObj>'.$nameserver1.'</domain:hostObj>
        ';
            }
            if ($nameserver2 = $ns2) {
                $add_hosts .= '
            <domain:hostObj>'.$nameserver2.'</domain:hostObj>
        ';
            }
            if ($nameserver3 = $ns3) {
                $add_hosts .= '
            <domain:hostObj>'.$nameserver3.'</domain:hostObj>
        ';
            }
            if ($nameserver4 = $ns4) {
                $add_hosts .= '
            <domain:hostObj>'.$nameserver4.'</domain:hostObj>
        ';
            }
            if ($nameserver5 = $ns5) {
                $add_hosts .= '
            <domain:hostObj>'.$nameserver5.'</domain:hostObj>
        ';
            }
    
    
    
        $eppKey = $this->authKey();
        
        
        
    	# Create Registrant
        $request = $client->request($xml ='<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
            <command>
                <create>
                    <contact:create xmlns:contact="urn:ietf:params:xml:ns:contact-1.0">
                            <contact:id>'.$regHandle.'</contact:id>
                            <contact:postalInfo type="int">
                                    <contact:name>'.$RegistrantFirstName.' '.$RegistrantLastName.'</contact:name>
                                    <contact:org>'.$RegistrantOrganizationName.'</contact:org>
                                    <contact:addr>
                                        <contact:street>'.$RegistrantAddress1.'</contact:street>
                                        <contact:street>'.$RegistrantAddress2.'</contact:street>
                                        <contact:city>'.$RegistrantCity.'</contact:city>
                                        <contact:sp>'.$RegistrantStateProvince.'</contact:sp>
                                        <contact:pc>'.$RegistrantPostalCode.'</contact:pc>
                                        <contact:cc>'.$RegistrantCountry.'</contact:cc>
                                    </contact:addr>
                            </contact:postalInfo>
                            <contact:voice x="">'.$phone.'</contact:voice>
                            <contact:fax></contact:fax>
                            <contact:email>'.$RegistrantEmailAddress.'</contact:email>
                            <contact:authInfo>
                                    <contact:pw>CoCCA'.$eppKey.'</contact:pw>
                            </contact:authInfo>
                    </contact:create>
                </create>
                <clTRID>'.mt_rand().mt_rand().'</clTRID>
            </command>
        </epp>
        ');
    
    
            # Parse XML result
            $doc= new DOMDocument();
            $doc->loadXML($request);
            # Pull off status
            $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
            $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
            if ($this->eppSuccess($coderes)) {
            $values['contact'] = 'Contact Created';
            } elseif ($coderes == '2302') {
                $values['contact'] = 'Contact Already exists';
            } else {
                return ['success' => false, 'message' => "RegisterDomain/Reg-create($regHandle): Code ($coderes) $msg"];
                return $values;
            }
            $values["status"] = $msg;
            $eppKey =  $this->authKey();
            // Create Domain Admin
        $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
            <command>
                <create>
                    <contact:create xmlns:contact="urn:ietf:params:xml:ns:contact-1.0">
                        <contact:id>' . $admHandle . '</contact:id>
                        <contact:postalInfo type="int">
                            <contact:name>' . $AdminFirstName . ' ' . $AdminLastName . '</contact:name>
                            <contact:addr>
                                <contact:street>' . $AdminAddress1 . '</contact:street>
                                <contact:street>' . $AdminAddress2 . '</contact:street>
                                <contact:city>' . $AdminCity . '</contact:city>
                                <contact:sp>' . $AdminStateProvince . '</contact:sp>
                                <contact:pc>' . $AdminPostalCode . '</contact:pc>
                                <contact:cc>' . $AdminCountry . '</contact:cc>
                            </contact:addr>
                        </contact:postalInfo>
                        <contact:voice>' . $AdminPhone . '</contact:voice>
                        <contact:fax></contact:fax>
                        <contact:email>' . $AdminEmailAddress . '</contact:email>
                        <contact:authInfo>
                            <contact:pw>CoCCA' . $eppKey . '</contact:pw>
                        </contact:authInfo>
                    </contact:create>
                </create>
                <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
            </command>
        </epp>');
    
        $doc = new DOMDocument();
        $doc->loadXML($request);
    
        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
        
        if($this->eppSuccess($coderes)) {
            $values['contact'] = 'Contact Created';
        } else if($coderes == '2302') {
            $values['contact'] = 'Contact Already exists';
        } else {
            return ['success' => false, 'message' => "RegisterDomain/Admin Contact-create($admHandle): Code ($coderes) $msg"];
            return $values;
        }
        
        $eppKey = $this->authKey();
        $values["status"] = $msg;
        // Create the Domain
        $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
            <command>
                <create>
                    <domain:create xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
                        <domain:name>'.$domain->domain.'</domain:name>
                        <domain:period unit="y">' . $regperiod . '</domain:period>
                        <domain:ns>'.$add_hosts.'</domain:ns>
                        <domain:registrant>' . $regHandle . '</domain:registrant>
                        <domain:contact type="admin">' . $admHandle . '</domain:contact>
                        <domain:contact type="tech">' . $admHandle . '</domain:contact>
                        <domain:contact type="billing">' . $admHandle . '</domain:contact>
                        <domain:authInfo>
                            <domain:pw>CoCCA' . $eppKey . '</domain:pw>
                        </domain:authInfo>
                    </domain:create>
                </create>
                <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
            </command>
        </epp>');
    
        $doc = new DOMDocument();
        $doc->loadXML($request);
    
        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
        if (!$this->eppSuccess($coderes)) {
            return ['success' => false, 'message' => "RegisterDomain/domain-create($domain): Code ($coderes) $msg"];
            
        }
    
        
    
        }catch(\Exception  $error){
            return ['success'=>false, 'message'=>$error->getMessage()];
        }
        
        return ['success'=>true, 'message'=>'OK'];
    }

    public function renew(){

        $domain = $this->domain;
        $request = $this->request;
      
        # Grab variables
        $regperiod = $domain->reg_period;
        # Get client instance
        try {
                $client = $this->COCCAeppClient();

                # Send renewal request
                $request = $client->request($xml='<?xml version="1.0" encoding="UTF-8" standalone="no"?>
                                            <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                                            <command>
                                              <info>
                                                <domain:info
                                                 xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
                                                 <domain:name>'.$domain->domain.'</domain:name>
                                                </domain:info>
                                              </info>
                                              <clTRID>'.mt_rand().mt_rand().'</clTRID>
                                           </command>
                                                    </epp>');

                # Parse XML result
                $doc= new DOMDocument();
                $doc->loadXML($request);

                $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
                $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
                if(!$this->eppSuccess($coderes)) {
                        return ['success' => false, 'message' => "RenewDomain/domain-info($domain)): Code ($coderes) $msg"];
                }
                  // check domain status

                  if ($doc->getElementsByTagName('status')->item(0)) {
                        $statusres = $doc->getElementsByTagName('status')->item(0)->getAttribute('s');
                        $requestedby = $doc->getElementsByTagName('status')->item(0)->nodeValue;
                        $createdate = substr($doc->getElementsByTagName('crDate')->item(0)->nodeValue,0,10);
                        $nextduedate = substr($doc->getElementsByTagName('exDate')->item(0)->nodeValue,0,10);
                        $deldate= $doc->getElementsByTagName('upDate')->item(0)->nodeValue;
                        $currdate1 = date("Y-m-d");
                        $currdate2 = date("H:i:s");
                } else {
                        return ['success' => false, 'message' => "RenewDomain/domain-info($domain): Domain not found"];
                }
                # Sanitize expiry date
                $expdate = substr($doc->getElementsByTagName('exDate')->item(0)->nodeValue,0,10);
                if (empty($expdate)) {
                        return ['success' => false, 'message' => "RenewDomain/domain-info($domain): Domain info not available"];
                }

                # Check if domain in pendingdelete state then send a restore command with resotore report
                  if ($statusres == "pendingDelete") {
                       // $values['error'] = "RenewDomain/domain-info($domain): Domain Status :pendingDelete";
                    // here will send restore command
                     $restore_request = $client->request($xml='<?xml version="1.0" encoding="UTF-8" standalone="no"?>
                                           <epp xmlns="urn:ietf:params:xml:ns:epp-1.0"
                                                        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
                                                        xsi:schemaLocation="urn:ietf:params:xml:ns:epp-1.0
                                                        epp-1.0.xsd">
                                                 <command>
                                                   <update>
                                                         <domain:update
                                                          xmlns:domain="urn:ietf:params:xml:ns:domain-1.0"
                                                          xsi:schemaLocation="urn:ietf:params:xml:ns:domain-1.0
                                                          domain-1.0.xsd">
                                                           <domain:name>'.$domain->domain.'</domain:name>
                                                           <domain:chg/>
                                                         </domain:update>
                                                   </update>
                                                   <extension>
                                                         <rgp:update xmlns:rgp="urn:ietf:params:xml:ns:rgp-1.0"
                                                          xsi:schemaLocation="urn:ietf:params:xml:ns:rgp-1.0
                                                          rgp-1.0.xsd">
                                                           <rgp:restore op="report">
                                                                 <rgp:report>
                                                                   <rgp:preData>Registrant did not Renew domain name
                                                                   in Renewal Grace Period.</rgp:preData>
                                                                   <rgp:postData>I am not restoring this domain name
                                                                   in order to assume the rights to use or sell the
                                                                   domain name for myself or for any third party.The
                                                                   domain name will be returned to the control of its
                                                                   former registrant.</rgp:postData>
                                                                   <rgp:delTime>'.$deldate.'</rgp:delTime>
                                                                   <rgp:resTime>'.$currdate1.'T'.$currdate2.'.675Z</rgp:resTime>
                                                                   <rgp:resReason>Registrant error.</rgp:resReason>
                                                                   <rgp:statement>This registrar has not restored the
                                                                   Registered Name in order to assume the rights to use
                                                                   or sell the Registered Name for itself or for any
                                                                   third party.</rgp:statement>
                                                                   <rgp:statement>The information in this report is
                                                                   true to best of this registrars knowledge, and this
                                                                   registrar acknowledges that intentionally supplying
                                                                   false information in this report shall constitute an
                                                                   incurable material breach of the
                                                                   Registry-Registrar Agreement.</rgp:statement>
                                                                   <rgp:other>Supporting information goes
                                                                   here.</rgp:other>
                                                                 </rgp:report>
                                                           </rgp:restore>
                                                         </rgp:update>
                                                   </extension>
                                                   <clTRID>'.mt_rand().mt_rand().'</clTRID>
                                                 </command>
                                           </epp>');
                      # Parse XML restore result
                        $doc= new DOMDocument();
                        $doc->loadXML($request);
                        
                        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
                        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
                         if(!$this->eppSuccess($coderes)) {
                            return ['success' => false, 'message' => "RenewDomain/domain-info($domain): Code ($coderes) $msg"];
                            }
                    }
                //
                $values['status'] = $msg;
                # Send request to renew
                $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
                   <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                         <command>
                           <renew>
                               <domain:renew
                                  xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
                                  <domain:name>'.$domain->domain.'</domain:name>
                                  <domain:curExpDate>'.$expdate.'</domain:curExpDate>
                                  <domain:period unit="y">'.$regperiod.'</domain:period>
                                </domain:renew>
                            </renew>
                          </command>
                          <clTRID>'.mt_rand().mt_rand().'</clTRID>
                        </epp>');
                # Parse XML result
                $doc= new DOMDocument();
                $doc->loadXML($request);
                
                $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
                $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
                if(!$this->eppSuccess($coderes)) {
                        return ['success' => false, 'message' => "RenewDomain/domain-info($domain,$expdate): Code ($coderes) $msg"];
                }

                return ['success'=>true, 'message'=>'OK'];

    }catch(\Exception  $error){
        return ['success'=>false, 'message'=>$error->getMessage()];
    }
}

    public function sync(){
        
        $domain = $this->domain;
    
        try {
            // Default values
            $errorMsg = '';
    
            // Create EPP client and send request
            $client = $this->COCCAeppClient();
            $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
            <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                <command>
                    <info>
                        <domain:info xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
                            <domain:name>' . $domain->domain . '</domain:name>
                        </domain:info>
                    </info>
                    <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
                </command>
            </epp>');
    
            $doc = new DOMDocument();
            $doc->loadXML($request);
    
            $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
            $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
    
            // Handle response errors
            if (!$this->eppSuccess($coderes)) {
                return [
                    'success' => false,
                    'message' => "EPP Error (Code: $coderes): $msg",
                ];
            }
    
            if ($coderes === '1000') {
                // Extract domain information
                $statusres = $doc->getElementsByTagNameNS('urn:ietf:params:xml:ns:domain-1.0', 'status')->item(0)->getAttribute('s') ?? '';
                $createdate = substr($doc->getElementsByTagNameNS('urn:ietf:params:xml:ns:domain-1.0', 'crDate')->item(0)->nodeValue ?? '', 0, 10);
                $nextduedate = substr($doc->getElementsByTagNameNS('urn:ietf:params:xml:ns:domain-1.0', 'exDate')->item(0)->nodeValue ?? '', 0, 10);
                $nextinvoicedate = Carbon::parse($doc->getElementsByTagNameNS('urn:ietf:params:xml:ns:domain-1.0', 'exDate')->item(0)->nodeValue)->subMonth();


                // Map domain status
                $statusMapping = [
                    "ok" => 1,           // Active
                    "expired" => 4,      // Expired
                    "pendingCreate" => 3,// Pending Delete
                    "inactive" => 2,     // Inactive
                ];
                $domain->status = $statusMapping[$statusres] ?? 0; // Default to 0 if status is unknown
                
                $ns = $doc->getElementsByTagName('hostObj');
                # Extract nameservers & build return result
                $i = 1;	$values = array();
                foreach ($ns as $nn) {
                    $values["ns{$i}"] = $nn->nodeValue;
                    $i++;
                }
                //dd($statusres);
                
                $domain->ns1 = $values['ns1'] ?? null;
                $domain->ns2 = $values['ns2'] ?? null;
                $domain->ns3 = $values['ns3'] ?? null;
                $domain->ns4 = $values['ns4'] ?? null;
                
                $domain->reg_date = $createdate;
                $domain->expiry_date = $nextduedate;
                $domain->next_due_date = $nextduedate;
                $domain->next_invoice_date = $nextinvoicedate;
    
                // Save the domain
                $domain->save();
    
                return [
                    'success' => true,
                    'message' => "Domain synced successfully.",
                ];
            }
    
            return [
                'success' => false,
                'message' => "Unexpected rensponse: $msg",
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage(),
            ];
        }
    }

    public function getContact(){

        $domain = $this->domain;
        $request = $this->request;
        
        try {
    		
    		$client = $this->COCCAeppClient();
    		
    
    		# Grab domain info
    		$result = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
            <epp xmlns="urn:ietf:params:xml:ns:epp-1.0" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
              <command>
                <info>
                  <domain:info xmlns:domain="urn:ietf:params:xml:ns:domain-1.0" xsi:schemaLocation="urn:ietf:params:xml:ns:domain-1.0 domain-1.0.xsd">
                    <domain:name>' . $domain->domain . '</domain:name>
                  </domain:info>
                </info>
                <clTRID>'.mt_rand().mt_rand().'</clTRID>
              </command>
            </epp>');
    
            # Parse XML result
            $doc= new DOMDocument();
            $doc->loadXML($result);
    
            $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
            $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
    
            # Check result
            if(!$this->eppSuccess($coderes)) {
                $values["error"] = "GetContactDetails/domain-info($domain): Code (".$coderes.") ".$msg;
                return $values;
            }
    
            # Grab contact Handles
            $registrant = $doc->getElementsByTagName('registrant')->item(0)->nodeValue;
            if (empty($registrant)) {
                $values["error"] = "GetContactDetails/domain-info($domain): Registrant info not available";
                return $values;
            }
    
            $domaininfo=array();
            for ($i=0; $i<=2; $i++) {
                $x=$doc->getElementsByTagName('contact')->item($i);
                if(!empty($x)){
                    $domaininfo[$doc->getElementsByTagName('contact')->item($i)->getAttribute('type')]=$doc->getElementsByTagName('contact')->item($i)->nodeValue;
                }
                else{
                    break;
                }
            }
    
            $contactIDs[$registrant] = array();
            foreach($domaininfo as $id) {
                if($id != '')
                    $contactIDs[$id] = array();
            }
            foreach($contactIDs as $id => $k) {
                $contactIDs[$id] = $this->getContactDetail($client, $id);
            }
    
            $Contacts["Admin"]=$domaininfo["admin"];
            $Contacts["Tech"]=$domaininfo["tech"];
            $Contacts["Billing"]=$domaininfo["billing"];
    
            # Grab Registrant Contact
            $values["Registrant"] = $contactIDs[$registrant];
    
            #Get Admin, Tech and Billing Contacts
            foreach ($Contacts as $type => $value) {
                if ($value!=""){
                    $values["$type"] = $contactIDs[$value];
                }else{
                    $values["$type"]["Contact Name"] = "";
                    $values["$type"]["Company Name"] = "";
                    $values["$type"]["Address 1"] = "";
                    $values["$type"]["Address 2"] = "";
                    $values["$type"]["City"] = "";
                    $values["$type"]["State"] = "";
                    $values["$type"]["ZIP code"] = "";
                    $values["$type"]["Country"] = "";
                    $values["$type"]["Phone"] = "";
                    $values["$type"]["Email"] = "";
                }
            }
    
            $response = $values;
    
        } catch (Exception $e) {
    		return ['success' => false, 'message' => 'GetContactDetails/EPP:: ' . $e->getMessage()];
    	}
    	//dd($response);
        return ['success'=>true, 'response'=>$response];
    }
    
    function getContactDetail($client, $contactID) {
        $request =  $client->request($xml ='<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
         <command>
           <info>
             <contact:info
              xmlns:contact="urn:ietf:params:xml:ns:contact-1.0">
              <contact:id>'.$contactID.'</contact:id>
             </contact:info>
           </info>
        <clTRID>'.mt_rand().mt_rand().'</clTRID>
        </command>
        </epp>');

        # Parse XML result
        $doc= new DOMDocument();
        $doc->loadXML($request);
    
        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
    
        # Check results
        if(!$this->eppSuccess($coderes)) {
            throw new Exception("contact-info($contactID): Code (".$coderes.") ".$msg);
        }
        
        // Check and assign values if the node exists
        $nameNode = $doc->getElementsByTagName('name')->item(0);
        $contact["Contact Name"] = $nameNode ? $nameNode->nodeValue : '';
    
        $orgNode = $doc->getElementsByTagName('org')->item(0);
        $contact["Company Name"] = $orgNode ? $orgNode->nodeValue : '';
    
        $streetNode = $doc->getElementsByTagName('street')->item(0);
        $contact["Address 1"] = $streetNode ? $streetNode->nodeValue : '';
    
        $streetNode2 = $doc->getElementsByTagName('street')->item(1);
        $contact["Address 2"] = $streetNode2 ? $streetNode2->nodeValue : '';
    
        $cityNode = $doc->getElementsByTagName('city')->item(0);
        $contact["City"] = $cityNode ? $cityNode->nodeValue : '';
    
        $stateNode = $doc->getElementsByTagName('sp')->item(0);
        $contact["State"] = $stateNode ? $stateNode->nodeValue : '';
    
        $zipNode = $doc->getElementsByTagName('pc')->item(0);
        $contact["ZIP code"] = $zipNode ? $zipNode->nodeValue : '';
        
        $countryNode = $doc->getElementsByTagName('cc')->item(0);
        $contact["Country"] = $countryNode ? $countryNode->nodeValue : '';
    
        $phoneNode = $doc->getElementsByTagName('voice')->item(0);
        $contact["Phone"] = $phoneNode ? $phoneNode->nodeValue : '';
    
        $emailNode = $doc->getElementsByTagName('email')->item(0);
        $contact["Email"] = $emailNode ? $emailNode->nodeValue : '';

        return $contact;
    }
    
    public function setContact(){

       
    $domain = $this->domain;
    $request = $this->request;
    
    $details = [
        'Registrant' => [
            'Contact Name' => $request->name,
            'Company Name' => $request->company_name ?? '', // Optional field
            'Address 1' => $request->address1,
            'Address 2' => $request->address2 ?? '', // Optional field
            'City' => $request->city,
            'State' => $request->state,
            'ZIP code' => $request->zip,
            'Country' => $request->country,
            'Phone' => $request->phone,
            'Email' => $request->email,
        ],
        'Admin' => [
            'Contact Name' => $request->name ?? '',
            'Company Name' => $request->company_name ?? '',
            'Address 1' => $request->address1 ?? '',
            'Address 2' => $request->address2 ?? '',
            'City' => $request->city ?? '',
            'State' => $request->state ?? '',
            'ZIP code' => $request->zip ?? '',
            'Country' => $request->country ?? '',
            'Phone' => $request->phone ?? '',
            'Email' => $request->email ?? '',
        ],
        'Tech' => [
            'Contact Name' => $request->name ?? '',
            'Company Name' => $request->company_name ?? '',
            'Address 1' => $request->address1 ?? '',
            'Address 2' => $request->address2 ?? '',
            'City' => $request->city ?? '',
            'State' => $request->state ?? '',
            'ZIP code' => $request->zip ?? '',
            'Country' => $request->country ?? '',
            'Phone' => $request->phone ?? '',
            'Email' => $request->email ?? '',
        ],
        'Billing' => [
            'Contact Name' => $request->name ?? '',
            'Company Name' => $request->company_name ?? '',
            'Address 1' => $request->address1 ?? '',
            'Address 2' => $request->address2 ?? '',
            'City' => $request->city ?? '',
            'State' => $request->state ?? '',
            'ZIP code' => $request->zip ?? '',
            'Country' => $request->country ?? '',
            'Phone' => $request->phone ?? '',
            'Email' => $request->email ?? '',
        ],
    ];

        
        
	# Get client instance
	try {
        
        $client = $this->COCCAeppClient();

        # Grab domain info
        $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        <epp:epp xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:epp="urn:ietf:params:xml:ns:epp-1.0"
        		xmlns:domain="urn:ietf:params:xml:ns:domain-1.0" xsi:schemaLocation="urn:ietf:params:xml:ns:epp-1.0 epp-1.0.xsd">
        	<epp:command>
        		<epp:info>
        			<domain:info xsi:schemaLocation="urn:ietf:params:xml:ns:domain-1.0 domain-1.0.xsd">
        				<domain:name hosts="all">'.$domain->domain.'</domain:name>
        			</domain:info>
        		</epp:info>
        	</epp:command>
        </epp:epp>');

        # Parse XML	result
        $doc = new DOMDocument();
        $doc->loadXML($request);
        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
        if (!$this->eppSuccess($coderes)) {
            $values["error"] = "SaveContactDetails/domain-info($domain): Code (" . $coderes . ") " . $msg;
            return $values;
        }

        $values["status"] = $msg;
        # Grab Registrant contact Handles
        $registrantHandle = $doc->getElementsByTagName('registrant')->item(0)->nodeValue;
        if (empty($registrantHandle)) {
            $values["error"] = "GetContactDetails/domain-info($domain): Registrant info not available";
            return $values;
        }
        $domaininfo = array();
        for ($i = 0; $i <= 2; $i++) {
            $x = $doc->getElementsByTagName('contact')->item($i);
            if (!empty($x)) {
                $domaininfo[$doc->getElementsByTagName('contact')->item($i)->getAttribute('type')] = $doc->getElementsByTagName('contact')->item($i)->nodeValue;
            } else {
                break;
            }
        }

        $Contacts["Admin"] = $domaininfo["admin"];
        $Contacts["Tech"] = $domaininfo["tech"];
        $Contacts["Billing"] = $domaininfo["billing"];

        $cIDs[$registrantHandle] = 'Registrant';
        foreach($Contacts as $type => $handle) {
            if(isset($handle))
                if(!array_key_exists($handle, $cIDs)) {
                    $cIDs[$handle] = $type;
                }
                else {
                    $removeContact[$type] = $handle;
                    $Contacts[$type] = null;
                }
        }

        foreach ($Contacts as $type => $handle) {
            if (isset($handle)) {
                if (!$this->array_empty($details[$type]))
                    $this->changeContact($client, $details[$type], $handle, $type);
                else
                    $removeContact[$type] = $handle;
            } else {
                if (!$this->array_empty($details[$type]))
                    $addContact[$type] = $this->createContact($client, $details[$type], $type);
            }
        }

        $xmlAddContact = '';
        if(isset($addContact)) {
            $xmlAddContact = "<domain:add>\n";
            foreach ($addContact as $type => $handle) {
                $xmlAddContact .= '<domain:contact type="'.strtolower($type).'">'.$handle.'</domain:contact>'."\n";
            }
            $xmlAddContact .= "</domain:add>\n";
        }

        $xmlRemContact = '';
        if(isset($removeContact)) {
            $xmlRemContact = "<domain:rem>\n";
            foreach ($removeContact as $type => $handle) {
                $xmlRemContact .= '<domain:contact type="'.strtolower($type).'">'.$handle.'</domain:contact>'."\n";
            }
            $xmlRemContact .= "</domain:rem>\n";
        }

        # Save Registrant contact details
        $this->changeContact($client, $details['Registrant'], $registrantHandle, "Registrant");

        # change the domain contacts
        if(!empty($xmlAddContact) || !empty($xmlRemContact)) {
            $request = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
            <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
                <command>
                  <update>
                    <domain:update xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
                     <domain:name>'.$domain->domain.'</domain:name>' .
                            $xmlAddContact .
                            $xmlRemContact . '
                    </domain:update>
                   </update>
                   <clTRID>' . mt_rand() . mt_rand() . '</clTRID>
                </command>
            </epp>');

            $doc = new DOMDocument();
            $doc->loadXML($request);

            $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
            $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
            if (!$this->eppSuccess($coderes)) {
                $values["error"] = "Domain contact update error: Code ($coderes) $msg";
                return $values;
            }

            $values["status"] = $msg;
        }
        else {
            $values["status"] = 'OK';
        }

    } catch (Exception $e) {
		return ['success' => false, 'message' => 'SaveContactDetails/EPP:: ' . $e->getMessage()];
	}

	return ['success'=>true, 'message'=>'OK'];
     
    }
    
    function createContact($client, $data, $type = "") {
        //Create Billing Contacts
        $handle = $this->generateHandle();
        $eppKey = $this->authKey();
        $result = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
            <command>
              <create>
                <contact:create xmlns:contact="urn:ietf:params:xml:ns:contact-1.0">
                  <contact:id>'.$handle.'</contact:id>
                  <contact:postalInfo type="int">
                    <contact:name>'.$data["Contact Name"].' </contact:name>
                    <contact:org>'.$data["Company Name"].'</contact:org>
                    <contact:addr>
                      <contact:street>'.$data["Address 1"].'</contact:street>
                      <contact:street>'.$data["Address 2"].'</contact:street>
                      <contact:city>'.$data["City"].'</contact:city>
                      <contact:sp>'.$data["State"].'</contact:sp>
                      <contact:pc>'.$data["ZIP code"].'</contact:pc>
                      <contact:cc>'.$data["Country"].'</contact:cc>
                    </contact:addr>
                  </contact:postalInfo>
                  <contact:voice>'.$data["Phone"].'</contact:voice>
                  <contact:email>'.$data["Email"].'</contact:email>
                  <contact:authInfo>
                    <contact:pw>CoCCA'.$eppKey.'</contact:pw>
                  </contact:authInfo>
                </contact:create>
              </create>
              <clTRID>'.mt_rand().mt_rand().'</clTRID>
        	</command>
        </epp>');
    
        # Parse XML result
        $doc = new DOMDocument();
        $doc->loadXML($result);
    
        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
        if(!$this->eppSuccess($coderes)) {
            throw new Exception("contact-create($handle) $type: Code ($coderes) $msg");
        }
    
        return $handle;
    }
    
    function changeContact($client, $newdata, $handle, $type = "") {
        $result = $client->request($xml = '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
        <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
            <command>
              <update>
                <contact:update xmlns:contact="urn:ietf:params:xml:ns:contact-1.0">
                  <contact:id>'.$handle.'</contact:id>
                  <contact:chg>
                    <contact:postalInfo type="int">
                      <contact:name>'.$newdata["Contact Name"].' </contact:name>
                      <contact:org>'.$newdata["Company Name"].'</contact:org>
                      <contact:addr>
                        <contact:street>'.$newdata["Address 1"].'</contact:street>
                        <contact:street>'.$newdata["Address 2"].'</contact:street>
                        <contact:city>'.$newdata["City"].'</contact:city>
                        <contact:sp>'.$newdata["State"].'</contact:sp>
                        <contact:pc>'.$newdata["ZIP code"].'</contact:pc>
                        <contact:cc>'.$newdata["Country"].'</contact:cc>
                      </contact:addr>
                    </contact:postalInfo>
                    <contact:voice>'.$newdata["Phone"].'</contact:voice>
                    <contact:email>'.$newdata["Email"].'</contact:email>
                  </contact:chg>
                </contact:update>
              </update>
              <clTRID>'.mt_rand().mt_rand().'</clTRID>
        	</command>
        </epp>');
    
        # Parse XML result
        $doc = new DOMDocument();
        $doc->loadXML($result);
    
        $coderes = $doc->getElementsByTagName('result')->item(0)->getAttribute('code');
        $msg = $doc->getElementsByTagName('msg')->item(0)->nodeValue;
        if(!$this->eppSuccess($coderes)) {
            throw new Exception("contact-create($handle) $type: Code ($coderes) $msg");
        }
    
        return $handle;
    }
    
    public function enableIdProtection() {
        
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