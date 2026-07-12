<?php

namespace App\Domain\Registers;

use Carbon\Carbon;
use App\Lib\CurlRequest;
use App\Models\Admin;
use App\Models\Contact;
use App\Models\DomainSetup;
use App\Models\AdminNotification;
use App\Models\DomainRegister;
use Illuminate\Support\Facades\Http;

class Connect{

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
    
    public function register(){
       
        $domain = $this->domain;
        $user = $domain->user;
        $request = $this->request;
        
        //$contact = Contact::find($domain->contact_id);
        $source = $contact ?? $user;
        
        $nameservers = $this->makeNameservers($request, $domain);
           
        $array = explode(',', $nameservers);
        $ns1 = @$array[0];
        $ns2 = @$array[1];
        $ns3 = @$array[2];
        $ns4 = @$array[3];
        
        
        $countryData = (array)json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $dialCode = $countryData[$source->country_code]->dial_code;
        $countCode = strlen($dialCode);
        $phoneWithoutCode = substr($source->mobile, $countCode);
    
    
        
        $ApiKey = 'GdS48uW29F1A4tV';
        $BrandId = '9705';
        $websitename = $domain->domain;
        $regperiod = $domain->reg_period;
        $nameserver1 = @$ns1;
        $nameserver2 = @$ns2;
        $nameserver3 = @$ns3;
        $nameserver4 = @$ns4;
        $CouponCode = 'CouponCode';
        $IsWhoisProtection = 'true';
        $RegistrantEmailAddress = $source->email;
        $query = 'APIKey='.$ApiKey.'&UserName='.$RegistrantEmailAddress;
        $viewClienturl = "https://api.connectreseller.com/ConnectReseller/ESHOP/ViewClient/?".$query;
        $viewClienturl = trim($viewClienturl);
        $viewClienturl = str_replace ( ' ', '%20', $viewClienturl);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $viewClienturl);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
        $response = curl_exec($ch);
        if($errno = curl_errno($ch)) {
            $error_message = curl_strerror($errno);
            $values["error"] = $errno ."-".$error_message;
        }    
        curl_close($ch);
        $res =json_decode($response, true);
        $msgResult = array_key_exists ( "responseMsg" ,$res );
        if($msgResult){
            
            if($res['responseMsg']['statusCode']!='200'){
                $UserName = $source->email;
                $str ="cr123456";
                $Password =str_shuffle($str);
                $companyname = $user->companyname ?? 'N/A';
                $firstname = $source->firstname;
                $lastname = $source->lastname;
                $Gender='male';  
                $DOB='10-21-1987';   
                $address1 = $source->address ?? 'N/A';
                $address2 = $source->address ?? 'N/A'; 
                $countryname = $source->country ?? 'N/A';
                $state = $source->state ?? 'N/A';
                $city = $source->city ?? 'N/A';
                $postcode = $source->zip ?? 'N/A';
                $phonecc = $dialCode;
                $phonenumber = $phoneWithoutCode;
                $MobileNo_cc = $phonecc; 
                $MobileNo = $phonenumber;  
                $AccountEmailAddress = $source->email;
                $Faxno_cc = '';  
                $FaxNo = '';
                $Size_Of_Org = ''; // need to verify 
                $Number_Of_Computers = ''; // need to verify 
                $Industry_Type = ''; // need to verify 
                $Signup_Newsletter = 'false'; // need to verify 
                $OutPutType = 'XML';
                $accountingcurrencysymbol = 'USD';
                $query="APIKey=".urlencode($ApiKey);
                $query.="&UserName=".urlencode($RegistrantEmailAddress);
                $query.="&Password=".urlencode($Password)."&CompanyName=".urlencode($companyname)."&FirstName=".urlencode($firstname)."&Address1=".urlencode($address1.$address2)."&City=".urlencode($city) ."&StateName=".$state."&CountryName=".$countryname ."&Zip=".$postcode."&PhoneNo_cc=".$phonecc."&PhoneNo=".$phonenumber;
                $addClienturl ="https://api.connectreseller.com/ConnectReseller/ESHOP/AddClient?".trim($query);
                $addClienturl = trim($addClienturl);
                $addClienturl = str_replace ( ' ', '%20', $addClienturl);
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $addClienturl);
                curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
                $addClientResponse = curl_exec($ch);
                if($errno = curl_errno($ch)) {
                    $error_message = curl_strerror($errno);
                    $values["error"] = $errno ."-".$error_message;
                }
                $addClientRes=json_decode($addClientResponse,true);
                if($addClientRes['responseMsg']['statusCode']!=200){
                    $values["error"] ="Domain Registration Failure: Unable to add client.";
                } else {
                    $res = json_decode($addClientResponse);
                    $UserName = $addClientRes['responseData']['userName'];
                    $CustomerID = $addClientRes['responseData']['clientId'];
                    $query = 'APIKey='.$ApiKey.'&Id='.$CustomerID;
                    $defaultRegistranturl = "https://api.connectreseller.com/ConnectReseller/ESHOP/DefaultRegistrantContact/?".$query;
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $defaultRegistranturl);
                    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
                    $defaultRegistrantResponse = curl_exec($ch);
                    if($errno = curl_errno($ch)) {
                        $error_message = curl_strerror($errno);
                        $values["error"] = $errno ."-".$error_message;
                    }
                    curl_close($ch);
                    $defaultRegistrantRes = json_decode($defaultRegistrantResponse,true);
                    if($defaultRegistrantRes['responseMsg']['statusCode']!=200){
                        $values["error"] = $defaultRegistrantRes['responseMsg']['statusCode']." - ".$defaultRegistrantRes['responseMsg']['message'];
                    } else {
                        $ContactId = $defaultRegistrantRes['responseData']['registrantContactId'];
                    }
                    $regperiod=$domain->reg_period;
                    $websitename= $domain->domain;
                    
                    $query = 'APIKey='.$ApiKey.'&Id='.$CustomerID.'&ProductType=1&Websitename='.$websitename.'&Duration='.$regperiod.'&IsWhoisProtection='.$IsWhoisProtection;
                    if($nameserver1 != "") $query .='&ns1='.$nameserver1;
                    if($nameserver2 != "") $query .='&ns2='.$nameserver2;
                    if($nameserver3 != "") $query .='&ns3='.$nameserver3;
                    if($nameserver4 != "") $query .='&ns4='.$nameserver4;
                
                    
                    $orderUrl ="https://api.connectreseller.com/ConnectReseller/ESHOP/domainorder/?".$query;
                    $orderUrl = trim($orderUrl);
                    $orderUrl = str_replace ( ' ', '%20', $orderUrl);
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $orderUrl);
                    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
                    $orderResponse = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    if($errno = curl_errno($ch)) {
                        $error_message = curl_strerror($errno);
                        $values["error"] = $errno ."-".$error_message;
                    }
                    curl_close($ch);
                    $orderRes = json_decode($orderResponse,true);
                    if ($httpCode === 200) {
                    return ['success' => true, 'message' => 'Domain registered successfully'];
                    } else {
                        return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
                    }
                }
            }else{
                $UserName = $res['responseData']['userName'];
                $CustomerID = $res['responseData']['clientId'];
                $query = 'APIKey='.$ApiKey.'&Id='.$CustomerID;           
                $regperiod=$domain->reg_period;
                $websitename= $domain->domain;
                
                $query = 'APIKey='.$ApiKey.'&Id='.$CustomerID.'&ProductType=1&Websitename='.$websitename.'&Duration='.$regperiod.'&IsWhoisProtection='.$IsWhoisProtection;
                if($nameserver1 != "") $query .='&ns1='.$nameserver1;
                if($nameserver2 != "") $query .='&ns2='.$nameserver2;
                if($nameserver3 != "") $query .='&ns3='.$nameserver3;
                if($nameserver4 != "") $query .='&ns4='.$nameserver4;
                
                $orderUrl ="https://api.connectreseller.com/ConnectReseller/ESHOP/domainorder/?".$query;
                $orderUrl = trim($orderUrl);
                $orderUrl = str_replace ( ' ', '%20', $orderUrl);
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $orderUrl);
                curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
                $orderResponse = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                if($errno = curl_errno($ch)) {
                    $error_message = curl_strerror($errno);
                   $values["error"] = $errno ."-".$error_message;
                }
                curl_close($ch);        
                $orderRes = json_decode($orderResponse,true);
                if ($httpCode === 200) {
                    return ['success' => true, 'message' => 'Domain registered successfully'];
                } else {
                    return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
                }
            }
        }else{
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
        return $values;
    }

    public function transfer(){
       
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
        $dialCode = $countryData[@$user->country_code]->dial_code;
        $countCode = strlen($dialCode);
        $phoneWithoutCode = substr($user->mobile, $countCode);
        
    
        
        $ApiKey = 'GdS48uW29F1A4tV';
        $BrandId = '9705';
        $websitename = $domain->domain;
        $regperiod = $domain->reg_period;
        $nameserver1 = @$ns1;
        $nameserver2 = @$ns2;
        $nameserver3 = @$ns3;
        $nameserver4 = @$ns4;
        $CouponCode = 'CouponCode';
        $IsWhoisProtection = 'true';
        $RegistrantEmailAddress = $user->email;
        $authCode = $domain->auth_code;
        $query = 'APIKey='.$ApiKey.'&UserName='.$RegistrantEmailAddress;
        $viewClienturl = "https://api.connectreseller.com/ConnectReseller/ESHOP/ViewClient/?".$query;
        $viewClienturl = trim($viewClienturl);
        $viewClienturl = str_replace ( ' ', '%20', $viewClienturl);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $viewClienturl);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
        $response = curl_exec($ch);
        if($errno = curl_errno($ch)) {
            $error_message = curl_strerror($errno);
            $values["error"] = $errno ."-".$error_message;
        }    
        curl_close($ch);
        $res =json_decode($response, true);
        $msgResult = array_key_exists ( "responseMsg" ,$res );
        if($msgResult){
            if($res['responseMsg']['statusCode']!='200'){
                $UserName = $user->email;
                $str ="cr123456";
                $Password =str_shuffle($str);
                $companyname = $user->companyname ?? 'N/A';
                $firstname = $user->firstname;
                $lastname = $user->lastname;
                $Gender='male';  
                $DOB='10-21-1987';   
                $address1 = @$user->address ?? 'N/A';
                $address2 = @$user->address ?? 'N/A';   
                $countryname = @$user->country_code ?? 'N/A';
                $state = @$user->state ?? 'N/A';
                $city = @$user->city ?? 'N/A';
                $postcode = @$user->zip ?? 'N/A';
                $phonecc = $dialCode;
                $phonenumber = $phoneWithoutCode;
                $MobileNo_cc=$phonecc; 
                $MobileNo=$phonenumber;  
                $AccountEmailAddress=$user->email;
                $Faxno_cc='';  
                $FaxNo='';
                $Size_Of_Org=''; // need to verify 
                $Number_Of_Computers=''; // need to verify 
                $Industry_Type=''; // need to verify 
                $Signup_Newsletter='false'; // need to verify 
                $OutPutType='XML';
                $accountingcurrencysymbol='USD';
                $query="APIKey=".urlencode($ApiKey);
                $query.="&UserName=".urlencode($RegistrantEmailAddress);
                $query.="&Password=".urlencode($Password)."&CompanyName=".urlencode($companyname)."&FirstName=".urlencode($firstname)."&Address1=".urlencode($address1.$address2)."&City=".urlencode($city) ."&StateName=".$state."&CountryName=".$countryname ."&Zip=".$postcode."&PhoneNo_cc=".$phonecc."&PhoneNo=".$phonenumber;
                $addClienturl ="https://api.connectreseller.com/ConnectReseller/ESHOP/AddClient?".trim($query);
                $addClienturl = trim($addClienturl);
                $addClienturl = str_replace ( ' ', '%20', $addClienturl);
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $addClienturl);
                curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
                $addClientResponse = curl_exec($ch);
                if($errno = curl_errno($ch)) {
                    $error_message = curl_strerror($errno);
                    $values["error"] = $errno ."-".$error_message;
                }
                $addClientRes=json_decode($addClientResponse,true);
                if($addClientRes['responseMsg']['statusCode']!=200){
                    $values["error"] ="Domain Registration Failure: Unable to add client.";
                } else {
                    $res = json_decode($addClientResponse);
                    $UserName = $addClientRes['responseData']['userName'];
                    $CustomerID = $addClientRes['responseData']['clientId'];
                    $query = 'APIKey='.$ApiKey.'&Id='.$CustomerID;
                    $defaultRegistranturl = "https://api.connectreseller.com/ConnectReseller/ESHOP/DefaultRegistrantContact/?".$query;
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $defaultRegistranturl);
                    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
                    $defaultRegistrantResponse = curl_exec($ch);
                    if($errno = curl_errno($ch)) {
                        $error_message = curl_strerror($errno);
                        $values["error"] = $errno ."-".$error_message;
                    }
                    curl_close($ch);
                    $defaultRegistrantRes = json_decode($defaultRegistrantResponse,true);
                    if($defaultRegistrantRes['responseMsg']['statusCode']!=200){
                        $values["error"] = $defaultRegistrantRes['responseMsg']['statusCode']." - ".$defaultRegistrantRes['responseMsg']['message'];
                    } else {
                        $ContactId = $defaultRegistrantRes['responseData']['registrantContactId'];
                    }
                    $websitename= $domain->domain;
                    
                    $query = 'APIKey='.$ApiKey.'&Id='.$CustomerID.'&OrderType=4&Websitename='.$websitename.'&AuthCode='.$authCode.'&IsWhoisProtection='.$IsWhoisProtection;
                    if($nameserver1 != "") $query .='&ns1='.$nameserver1;
                    if($nameserver2 != "") $query .='&ns2='.$nameserver2;
                    if($nameserver3 != "") $query .='&ns3='.$nameserver3;
                    if($nameserver4 != "") $query .='&ns4='.$nameserver4;
                
                    
                    $orderUrl ="https://api.connectreseller.com/ConnectReseller/ESHOP/TransferOrder/?".$query;
                    $orderUrl = trim($orderUrl);
                    $orderUrl = str_replace ( ' ', '%20', $orderUrl);
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $orderUrl);
                    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
                    $orderResponse = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    if($errno = curl_errno($ch)) {
                        $error_message = curl_strerror($errno);
                        $values["error"] = $errno ."-".$error_message;
                    }
                    curl_close($ch);
                    $orderRes = json_decode($orderResponse,true);
                    if ($httpCode === 200) {
                    return ['success' => true, 'message' => 'Domain added successfully'];
                    } else {
                        return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
                    }
                }
            }else{
                $UserName = $res['responseData']['userName'];
                $CustomerID = $res['responseData']['clientId'];     
                $websitename= $domain->domain;
                
                $query = 'APIKey='.$ApiKey.'&Id='.$CustomerID.'&OrderType=4&Websitename='.$websitename.'&AuthCode='.$authCode.'&IsWhoisProtection='.$IsWhoisProtection;
                if($nameserver1 != "") $query .='&ns1='.$nameserver1;
                if($nameserver2 != "") $query .='&ns2='.$nameserver2;
                if($nameserver3 != "") $query .='&ns3='.$nameserver3;
                if($nameserver4 != "") $query .='&ns4='.$nameserver4;
                
                $orderUrl ="https://api.connectreseller.com/ConnectReseller/ESHOP/TransferOrder/?".$query;
                $orderUrl = trim($orderUrl);
                $orderUrl = str_replace ( ' ', '%20', $orderUrl);
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $orderUrl);
                curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
                $orderResponse = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                if($errno = curl_errno($ch)) {
                    $error_message = curl_strerror($errno);
                   $values["error"] = $errno ."-".$error_message;
                }
                curl_close($ch);        
                $orderRes = json_decode($orderResponse,true);
                if ($httpCode === 200) {
                    return ['success' => true, 'message' => 'Domain added successfully'];
                } else {
                    return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
                }
            }
        }else{
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
        return $values;
    }

    public function registrarLock(){
        
        $domain = $this->domain;
        $websiteName = $domain->domain;
        $apiKey = 'GdS48uW29F1A4tV';
    
        // Determine lock status
        $domainLockStatus = ($domain->registrar_lock == 1) ? 'true' : 'false';
        $brandId = '9705';
    
        // Get the domainNameId from URL
        $query = 'APIKey=' . $apiKey . '&websiteName=' . $websiteName;
        $viewDomainUrl = "https://api.connectreseller.com/ConnectReseller/ESHOP/ViewDomain/?" . $query;
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $viewDomainUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
        $response = curl_exec($ch);
        if ($errno = curl_errno($ch)) {
            $error_message = curl_strerror($errno);
            return ['success' => false, 'message' => $errno . " - " . $error_message];
        }
        curl_close($ch);
    
        $res = json_decode($response, true);
        if (!isset($res["responseData"]['domainNameId'])) {
            return ['success' => false, 'message' => 'Domain not found'];
        }
    
        $domainNameId = $res["responseData"]['domainNameId'];
    
        // Manage domain lock status
        $query = 'APIKey=' . $apiKey . '&websiteName=' . $websiteName . '&domainNameId=' . $domainNameId . '&isTheftProtection=' . $domainLockStatus;
        $manageUrl = "https://api.connectreseller.com/ConnectReseller/ESHOP/ManageTheftProtection?" . $query;
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $manageUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
        $manageResponse = curl_exec($ch);
        if ($errno = curl_errno($ch)) {
            $error_message = curl_strerror($errno);
            return ['success' => false, 'message' => $errno . " - " . $error_message];
        }
        curl_close($ch);
    
        $manageRes = json_decode($manageResponse, true);
        if ($manageRes["responseMsg"]['statusCode'] != '200') {
            return ['success' => false, 'message' => $manageRes['responseMsg']['statusCode'] . " - " . $manageRes['responseMsg']['message']];
        }
    
        // Update the registrar lock status in the database
        $domain->registrar_lock = $domain->registrar_lock ? 0 : 1; // Toggle the lock status
        $domain->save();
    
        return ['success' => true, 'message' => 'Domain lock status updated successfully'];
    }

    public function renew(){
    
        $domain = $this->domain;
        $request = $this->request;

        $ApiKey = 'GdS48uW29F1A4tV';
        $BrandId = '9705';
        $websitename = $domain->domain;
        $regperiod = $domain->reg_period;
        $CouponCode = 'CouponCode';
        $IsWhoisProtection = 'true';
        $query = 'APIKey='.$ApiKey.'&websiteName='.$websitename;
        $viewDomainurl = "https://api.connectreseller.com/ConnectReseller/ESHOP/ViewDomain/?".$query;
        $viewDomainurl = trim($viewDomainurl);
        $viewDomainurl = str_replace ( ' ', '%20', $viewDomainurl);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $viewDomainurl);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
        $response = curl_exec($ch);
        if($errno = curl_errno($ch)) {
            $error_message = curl_strerror($errno);
            $values["error"] = $errno ."-".$error_message;
        }
        curl_close($ch);
        $res =json_decode($response, true);
        $msgResult = array_key_exists ( "responseMsg" ,$res );
        if($msgResult){
            if($res["responseMsg"]['statusCode']!='200'){
                $values["error"] = $res["responseMsg"]['message'];  
            }else{ 
                $CustomerId = $res["responseData"]['customerId'];
                $query = 'APIKey='.$ApiKey.'&Websitename='.$websitename.'&OrderType=2&Duration='.$regperiod.'&Id='.$CustomerId.'&IsWhoisProtection='.$IsWhoisProtection;
                
                $renewDomainurl = "https://api.connectreseller.com/ConnectReseller/ESHOP/renewalorder/?".$query;
                $renewDomainurl = trim($renewDomainurl);
                $renewDomainurl = str_replace ( ' ', '%20', $renewDomainurl);
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $renewDomainurl);
                curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);

                $response1 = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                if($errno = curl_errno($ch)) {
                    $error_message = curl_strerror($errno);
                    $values["error"] = $errno ."-".$error_message;
                }
                curl_close($ch);
                $res1 =json_decode($response1, true);
                if ($httpCode === 200) {
                    return ['success' => true, 'message' => 'Domain renewed successfully'];
                } else {
                    if ($httpCode === 1000) {
                        return ['success' => true, 'message' => 'Domain renewed successfully'];
                    } else {
                        return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
                    }
                }
            }
        }else{
            $values["error"] = $res['statusCode']." - Domain Renewal Failure - ".$res['responseText'];
        }
        return $values;
    }
    
    public function authCode(){
       
        $domain = $this->domain;
        $request = $this->request;
        
        $ApiKey = 'GdS48uW29F1A4tV';
        $BrandId = '9705';
        $websitename = $domain->domain;
        
        $query = 'APIKey='.$ApiKey.'&websiteName='.$websitename;
        $viewDomainurl = "https://api.connectreseller.com/ConnectReseller/ESHOP/ViewDomain/?".$query;
        $viewDomainurl = trim($viewDomainurl);
        $viewDomainurl = str_replace ( ' ', '%20', $viewDomainurl);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $viewDomainurl);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
        $response = curl_exec($ch);
        if($errno = curl_errno($ch)) {
            $error_message = curl_strerror($errno);
            $values["error"] = $errno ."-".$error_message;
        }    
        curl_close($ch);
        $res =json_decode($response, true);
        $msgResult = array_key_exists ( "responseMsg" ,$res );
        if($msgResult){
            if($res['responseMsg']['statusCode']!='200'){
                return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
            }else{
                $eppcode = $res["responseData"]["authCode"];
                $domain->auth_code = $eppcode; 
                $domain->save(); 
                
                return ['success' => true, 'message' => 'Authcode retrieved successfully'];
            }
        }else{
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
    }

    public function sync(){
       
        $domain = $this->domain;
        $request = $this->request;
        
        $ApiKey = 'GdS48uW29F1A4tV';
        $BrandId = '9705';
        $websitename = $domain->domain;
        
        $query = 'APIKey='.$ApiKey.'&websiteName='.$websitename;
        $viewDomainurl = "https://api.connectreseller.com/ConnectReseller/ESHOP/ViewDomain/?".$query;
        $viewDomainurl = trim($viewDomainurl);
        $viewDomainurl = str_replace ( ' ', '%20', $viewDomainurl);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $viewDomainurl);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
        $response = curl_exec($ch);
        
        //dd($response);
        if($errno = curl_errno($ch)) {
            $error_message = curl_strerror($errno);
            $values["error"] = $errno ."-".$error_message;
        }    
        curl_close($ch);
        $res =json_decode($response, true);
        $msgResult = array_key_exists ( "responseMsg" ,$res );
        if($msgResult){
            if($res['responseMsg']['statusCode']!='200'){
                return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
            }else{
                $eppcode = $res["responseData"]["authCode"];
                $status = $res["responseData"]["status"];
                $regdate = Carbon::createFromTimestamp($res["responseData"]["creationDate"] / 1000);
                $expdate = Carbon::createFromTimestamp($res["responseData"]["expirationDate"] / 1000);
                $ns1 = $res["responseData"]["nameserver1"];
                $ns2 = $res["responseData"]["nameserver2"];
                $ns3 = $res["responseData"]["nameserver3"];
                $ns4 = $res["responseData"]["nameserver4"];
                $privacy = $res["responseData"]["isPrivacyProtection"];
                $reglock = $res["responseData"]["isDomainLocked"];
                
                $domain->reg_date = $regdate;
                $domain->expiry_date = $expdate;
                $domain->next_due_date = $expdate;
                $domain->next_invoice_date = $expdate->subMonth();
                $domain->ns1 = $ns1;
                $domain->ns2 = $ns2;
                $domain->ns3 = $ns3;
                $domain->ns4 = $ns4;
                $domain->status = ['Active' => 1, 'Pending' => 2, 'Expired' => 4][$status] ?? 0;
                $domain->id_protection = $privacy ? 1 : 0;
                $domain->registrar_lock = $reglock ? 1 : 0;

                $domain->save(); 
                
                return ['success' => true, 'message' => 'Authcode retrieved successfully'];
            }
        }else{
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
    }

    public function getContact(){
    
        $domain = $this->domain;
        $request = $this->request;
    
        $ApiKey = 'GdS48uW29F1A4tV';
        $BrandId = '9705';
        $websitename = $domain->domain;
        $regperiod = $domain->reg_period;
        
       
        $query = 'APIKey='.$ApiKey.'&websiteName='.$websitename;
        $viewDomainurl = "https://api.connectreseller.com/ConnectReseller/ESHOP/ViewDomain/?".$query;
        $viewDomainurl = trim($viewDomainurl);
        $viewDomainurl = str_replace ( ' ', '%20', $viewDomainurl);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $viewDomainurl);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if($errno = curl_errno($ch)) {
            $error_message = curl_strerror($errno);
            $values["error"] = $errno ."-".$error_message;
        }
        curl_close($ch);
        
        $res =json_decode($response, true);
        $msgResult = array_key_exists ( "responseMsg" ,$res );
        if($msgResult){
        
        
            $RegistrantContactId = $res["responseData"]['registrantContactId'];  // 
            //$AdminContactId = $res["responseData"]['adminContactId'];  // 
            //$BillingContactId = $res["responseData"]['billingContactId'];  // 
            //$TechnicalContactId = $res["responseData"]['technicalContactId']; 
    
            $GetContactDetails = 'https://api.connectreseller.com/ConnectReseller/ESHOP/ViewRegistrant?APIKey='.$ApiKey.'&RegistrantContactId='.$RegistrantContactId;
            $GetContactDetails = trim($GetContactDetails);
            $GetContactDetails = str_replace ( ' ', '%20', $GetContactDetails);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $GetContactDetails);
            curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
            $contactDetailsResponse = curl_exec($ch);
    
            if($errno = curl_errno($ch)) {
                $error_message = curl_strerror($errno);
                $values["error"] = $errno ."-".$error_message;
            }
            curl_close($ch);
            $response = json_decode($contactDetailsResponse, true);
      
        }else{
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
    
        return ['success'=>true, 'response'=>$response];
        
    }
    
    public function setContact(){

       
        $domain = $this->domain;
        $user = $domain->user; 
        $request = $this->request;
    
        $ApiKey = 'GdS48uW29F1A4tV';
        $BrandId = '9705';
        $websitename = $domain->domain;
        $regperiod = $domain->reg_period;
        
       
        $query = 'APIKey='.$ApiKey.'&websiteName='.$websitename;
        $viewDomainurl = "https://api.connectreseller.com/ConnectReseller/ESHOP/ViewDomain/?".$query;
        $viewDomainurl = trim($viewDomainurl);
        $viewDomainurl = str_replace ( ' ', '%20', $viewDomainurl);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $viewDomainurl);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if($errno = curl_errno($ch)) {
            $error_message = curl_strerror($errno);
            $values["error"] = $errno ."-".$error_message;
        }
        curl_close($ch);
        
        $res =json_decode($response, true);
        $msgResult = array_key_exists ( "responseMsg" ,$res );
        if($msgResult){
            $request = (object) $this->request;
            
            $RegistrantContactId = $res["responseData"]['registrantContactId'];  // 
            $query = 'APIKey='.$ApiKey;
            $query .= '&Id='.$res["responseData"]['customerId'];
            //dd($request);
            //$query .='&EmailAddress=' .$request->email;
            $query .='&EmailAddress=' . $request->emailAddress;

            $query .='&Name='.$request->name;
            $query .='&Address1='.$request->address1;
            $query .='&Address2='.$request->address2;
            // $query .='&Address3='.$params['contactdetails']['Registrant']['Address 3'];
            $query .='&City='.$request->city;
            $query .='&StateName='.$request->stateName;
            $query .='&CountryName='.$request->countryName;
            $query .='&PhoneNo_cc='.$request->phoneCode;
            $query .='&PhoneNo='.$request->phoneNo;
            $query .='&Zip='.$request->postalCode;
            $query .='&CompanyName='.$request->companyName;
            $query .='&domainId='.$res["responseData"]['domainNameId'];
            $SaveContactDetails ="https://api.connectreseller.com/ConnectReseller/ESHOP/ModifyRegistrantContact_whmcs?".$query;
            $SaveContactDetails = trim($SaveContactDetails);
            $SaveContactDetails = str_replace ( ' ', '%20', $SaveContactDetails);
            //dd($SaveContactDetails);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $SaveContactDetails);
            curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
            $updateResponse = curl_exec($ch);
    
            if($errno = curl_errno($ch)) {
                $error_message = curl_strerror($errno);
                $values["error"] = $errno ."-".$error_message;
            }
            curl_close($ch);
      
        }else{
            return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
        }
    
        return ['success'=>true, 'message'=>'OK'];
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
        //dd($ns2);
        $apiKey = 'GdS48uW29F1A4tV';
        $websiteName = $domain->domain;
        
        $url = "https://api.connectreseller.com/ConnectReseller/ESHOP/ViewDomain?APIKey=$apiKey&websiteName=$websiteName";
    
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
        if (curl_errno($ch)) {
            $errorMessage = curl_error($ch);
            curl_close($ch);
            return ['success' => false, 'message' => "Curl error: $errorMessage"];
        }
        curl_close($ch);
    
        $data = json_decode($response, true);
        if ($httpCode === 200 && isset($data['responseData']['domainNameId'])) {
            $domainNameId = $data['responseData']['domainNameId'];
    
            if ($data['responseData']['isDomainLocked'] !== 'True') {
                $durl = "https://api.connectreseller.com/ConnectReseller/ESHOP/UpdateNameServer/?APIKey=$apiKey&domainNameId=$domainNameId&websiteName=$websiteName&nameServer1=$ns1&nameServer2=$ns2&nameServer3=$ns3&nameServer4=$ns4";
    
                $ch = curl_init($durl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $updateResponse = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
                if (curl_errno($ch)) {
                    $errorMessage = curl_error($ch);
                    curl_close($ch);
                    return ['success' => false, 'message' => "Curl error: $errorMessage"];
                }
                curl_close($ch);
                
                $updateRes = json_decode($updateResponse, true);
                if ($httpCode === 200) {
                    $domain->ns1 = $ns1;
                    $domain->ns2 = $ns2;
                    $domain->ns3 = $ns3;
                    $domain->ns4 = $ns4;
                    $domain->save();
    
                    return ['success' => true, 'message' => 'Nameservers updated successfully'];
                } else {
                    return ['success' => false, 'message' => "HTTP error: $httpCode"];
                }
            } else {
                return ['success' => false, 'message' => 'Domain is locked. Nameservers cannot be updated.'];
            }
        } else {
            return ['success' => false, 'message' => 'Failed to retrieve domain information.'];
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

    public function searchDomainffffff()
    {
        $domain = $this->domain;
        $is_supported = true;
        $sld = getSld($domain);
        $tld = getTld($domain);
    
        $domain_setup = DomainSetup::active()->with('pricing')->get(['id', 'extension', 'reg']);
        if ($tld && !$domain_setup->where('extension', $tld)->first()) {
            $is_supported = false;
        }
    
        try {
            if ($this->singleSearch) {
                $http_response = Http::get('https://api.whoisfreaks.com/v1.0/domain/availability', [
                    'apiKey' => 'c7b9639629954d2f888a4c34763247d7',
                    'domain' => $domain,
                ]);
                $response = $http_response->json();
            } else {
                $domain_list = [];
                foreach ($domain_setup as $setup) {
                    $domain_list[] = "$sld$setup->extension";
                }
                
                $all_results = [];
                $domains_to_check = array_slice($domain_list, 0, 10);
                
                foreach ($domains_to_check as $single_domain) {
                    try {
                        $single_response = Http::timeout(5)->get('https://api.whoisfreaks.com/v1.0/domain/availability', [
                            'apiKey' => 'c7b9639629954d2f888a4c34763247d7',
                            'domain' => trim($single_domain),
                        ]);
                        
                        $result = $single_response->json();
                        if (@$result['domain'] && @$result['domainAvailability'] !== null) {
                            $all_results[] = $result;
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }
                
                $response = ['domain_available_response' => $all_results];
            }
    
            if (@$response['status'] === 'ERROR') {
                return ['success' => false, 'message' => $response['message'] ?? 'API Error'];
            }
    
            $results = $response['domain_available_response'] ?? [$response];
    
            if ($this->singleSearch) {
                $result_tld = getTld($results[0]['domain']);
                $setup = $domain_setup->where('extension', $result_tld)->first();
    
                return [
                    'success'     => true,
                    'domain'      => $domain,
                    'sld'         => $sld,
                    'tld'         => $tld,
                    'isSupported' => $is_supported,
                    'setup'       => $setup,
                    'data'        => $results,
                ];
            }
    
            $final_results = [];
            foreach ($results as $result) {
                $result_tld = getTld($result['domain']);
                $setup = $domain_setup->where('extension', $result_tld)->first();
    
                $final_results[] = [
                    'match'     => ($domain == $result['domain']) ? 999 : 0,
                    'domain'    => $result['domain'],
                    'setup'     => $setup,
                    'available' => (bool) $result['domainAvailability'],
                ];
            }
    
            return [
                'success'     => true,
                'domain'      => $domain,
                'sld'         => $sld,
                'tld'         => $tld,
                'isSupported' => $is_supported,
                'data'        => $final_results,
            ];
    
        } catch (\Exception $error) {
            return ['success' => false, 'message' => $error->getMessage()];
        }
    }

    public function searchDomain()
    {
        $domain = $this->domain;
        $sld = getSld($domain);
        $tld = getTld($domain);
        
        $domain_setup = DomainSetup::active()->with('pricing')->get(['id', 'extension', 'reg']);
        $is_supported = $tld && $domain_setup->where('extension', $tld)->first();
    
        try {
            $params = [
                'apiKey' => 'c7b9639629954d2f888a4c34763247d7',
                'domain' => $domain,
            ];
            
            if (!$this->singleSearch) {
                $params['sug'] = 'true';
                $params['count'] = 10;
            }
            
            $http_response = Http::timeout(10)->get('https://api.whoisfreaks.com/v1.0/domain/availability', $params);
            $response = $http_response->json();
    
            if (@$response['status'] === 'ERROR') {
                return ['success' => false, 'message' => $response['message'] ?? 'API Error'];
            }
    
            $results = $response['domain_available_response'] ?? [$response];
    
            if ($this->singleSearch) {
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
            foreach ($results as $result) {
                $result_tld = getTld($result['domain']);
                $setup = $domain_setup->where('extension', $result_tld)->first();
                
                if (!$setup) {
                    continue;
                }
    
                $final_results[] = [
                    'match'     => ($domain == $result['domain']) ? 999 : 0,
                    'domain'    => $result['domain'],
                    'setup'     => $setup,
                    'available' => (bool) $result['domainAvailability'],
                ];
            }
    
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