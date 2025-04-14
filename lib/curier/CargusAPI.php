<?php
class CargusAPI {
    private $apiUrl = 'https://urgentcargus.azure-api.net/api';
    private $subscriptionKey = 'c2bef0d1930f49919cf9cee3c75e6a64'; //api key
    private $token;
    private $curlHandler;
    
    // Array cu credențiale pentru firme (adaugă toate firmele aici)
    private static $firme = array(
        'Halmadent' => array(
            'username' => 'halmadent',
            'password' => 'Halmadent2025@'
        )
    );
    
       
    public function __construct($numeFirma) {
        if (!isset(self::$firme[$numeFirma])) {
            throw new Exception("Firma '$numeFirma' nu există în sistem.");
        }
        
        $this->curlHandler = curl_init();
        curl_setopt_array($this->curlHandler, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 3,
            CURLOPT_SSL_VERIFYPEER => false
        ]);
        
        $creds = self::$firme[$numeFirma];
        $this->login($creds['username'], $creds['password']);
    }
    
    public function login($username, $password) {
        $endpoint = 'LoginUser';
        $payload = json_encode([
            'UserName' => $username,
            'Password' => $password
        ]);
        
        $headers = [
            'Ocp-Apim-Subscription-Key: ' . $this->subscriptionKey,
            'Ocp-Apim-Trace: true',
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload)
        ];
        
        $response = $this->makeRequest($endpoint, 'POST', $headers, $payload);
        //print_r($response);
        $this->token = json_decode($response['message']);
        return $this->token;
    }
    
    public function generateAWB($awbData) {
        $endpoint = 'Awbs';
        $payload = json_encode($awbData);
        
        //print_r($payload);        
        $headers = [
            'Ocp-Apim-Subscription-Key: ' . $this->subscriptionKey,
            'Ocp-Apim-Trace: true',
            'Authorization: Bearer ' . $this->token,
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload)
        ];
        
        return $this->makeRequest($endpoint, 'POST', $headers, $payload);
    }
    
    
    public function printAwb($awbNumbers, $format = 'A4') {
        
        if (!is_array($awbNumbers)) {
            $awbNumbers = array($awbNumbers);
        }
        
        $params = [
            'barCodes' => json_encode($awbNumbers),
            'type' => 'HTML',
            'format' => 0,//($format == 'label') ? 1 : 0,
            'printMainOnce' => 1
        ];
        
        $response = $this->makeRequest('AwbDocuments?'.http_build_query($params), 'GET');
        //print_r($response);
        if ($response['status'] == 200) {
            //return base64_decode($response['message']);
            return $response['message'];
        } else {
            throw new Exception('Label generation failed: '.$response['error']);
        }
        
    }
    
    private function makeRequest($endpoint, $method, $headers, $payload = '') {
        //ob_start();
        //$out = fopen('C://temp//output', 'w');
        curl_setopt_array($this->curlHandler, [
            CURLOPT_URL => $this->apiUrl . '/' . $endpoint,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => $headers,
            //CURLOPT_VERBOSE => true,
            //CURLOPT_STDERR => $out
        ]);
        //curl_setopt($this->curlHandler, CURLINFO_HEADER_OUT, true);
        $response = curl_exec($this->curlHandler);
        $httpCode = curl_getinfo($this->curlHandler, CURLINFO_HTTP_CODE); 
        
        return [
            'status' => $httpCode,
            'message' => $response
        ];
    }
    
    public function __destruct() {
        curl_close($this->curlHandler);
    }
}

class AWBGenerator {
    private $client;
    
    public function __construct(CargusAPI $client) {
        $this->client = $client;
    }
    
    //public function generateAWB($sender, $recipient, $shipmentDetails) {
    public function generateAWB($awbData) {
        
        return $this->client->generateAWB($awbData);
    }
    
    public function printAwb($awbNumbers, $format = 'label') {
        
        return $this->client->printAWB($awbNumbers, $format);
       
    }
    
   
    
}



/*
 * {
    "DeliveryPudoPoint": 0,
    "ConsumerReturnType": 0,
    "ReturnCodeExpirationDays": 0,
    "SenderClientId": 0,
    "TertiaryClientId": 0,
    "TertiaryLocationId": 0,
    "Sender": {
        "LocationId": 0,
        "Name": "string",
        "CountyId": 0,
        "CountyName": "string",
        "LocalityId": 0,
        "LocalityName": "string",
        "StreetId": 0,
        "StreetName": "string",
        "BuildingNumber": "string",
        "AddressText": "string",
        "ContactPerson": "string",
        "PhoneNumber": "string",
        "Email": "string",
        "CodPostal": "string",
        "PostalCode": "string",
        "CountryId": 0
    },
    "Recipient": {
        "LocationId": 0,
        "Name": "string",
        "CountyId": 0,
        "CountyName": "string",
        "LocalityId": 0,
        "LocalityName": "string",
        "StreetId": 0,
        "StreetName": "string",
        "BuildingNumber": "string",
        "AddressText": "string",
        "ContactPerson": "string",
        "PhoneNumber": "string",
        "Email": "string",
        "CodPostal": "string",
        "PostalCode": "string",
        "CountryId": 0
    },
    "Parcels": 0,
    "Envelopes": 0,
    "TotalWeight": 0,
    "ServiceId": 0,
    "DeclaredValue": 0,
    "CashRepayment": 0,
    "BankRepayment": 0,
    "OtherRepayment": "string",
    "BarCodeRepayment": "string",
    "PaymentInstrumentId": 0,
    "PaymentInstrumentValue": 0,
    "HasTertReimbursement": true,
    "OpenPackage": true,
    "PriceTableId": 0,
    "ShipmentPayer": 0,
    "ShippingRepayment": 0,
    "SaturdayDelivery": true,
    "MorningDelivery": true,
    "HasNonStandardParcel": true,
    "DeliveryTime": 0,
    "Observations": "string",
    "PackageContent": "string",
    "CustomString": "string",
    "BarCode": "string",
    "ParcelCodes": [{
        "Code": "string",
        "Type": 0,
        "Weight": 0,
        "Length": 0,
        "Width": 0,
        "Height": 0,
        "ParcelContent": "string",
        "NetAmount": 0
    }],
    "ValidationDate": "string",
    "ShippingCost": {
        "BaseCost": 0,
        "ExtraKmCost": 0,
        "WeightCost": 0,
        "InsuranceCost": 0,
        "SpecialCost": 0,
        "RepaymentCost": 0,
        "Subtotal": 0,
        "Tax": 0,
        "GrandTotal": 0
    },
    "Status": "string",
    "SenderReference1": "string",
    "RecipientReference1": "string",
    "RecipientReference2": "string",
    "InvoiceReference": "string",
    "Length": 0,
    "Width": 0,
    "Height": 0,
    "TransitPriority": "string",
    "TransitRoute": "string",
    "TransitCodes": "string",
    "DeliveryRoute": "string",
    "OriginDeposit": "string",
    "Transit1Deposit": "string",
    "Transit2Deposit": "string",
    "OriginDepositFinger": "string",
    "Transit1DepositFinger": "string",
    "Transit2DepositFinger": "string"
}
*/
?>