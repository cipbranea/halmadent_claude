<?php
class UrgentCargusAWBGenerator {
    private $apiUrl = 'https://urgentcargus.azure-api.net/api';
    private $subscriptionKey;
    private $token;
    private $curlHandler;
    
    public function __construct($subscriptionKey) {
        $this->subscriptionKey = $subscriptionKey;
        $this->curlHandler = curl_init();
        curl_setopt_array($this->curlHandler, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 3,
            CURLOPT_SSL_VERIFYPEER => false
        ]);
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
        print_r($response);
        $this->token = json_decode($response['message']);
        return $this->token;
    }
    
    public function generateAWB($awbData) {
        $endpoint = 'Awbs';
        $payload = json_encode($awbData);
        
        $headers = [
            'Ocp-Apim-Subscription-Key: ' . $this->subscriptionKey,
            'Ocp-Apim-Trace: true',
            'Authorization: Bearer ' . $this->token,
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload)
        ];
        
        return $this->makeRequest($endpoint, 'POST', $headers, $payload);
    }
    
    private function makeRequest($endpoint, $method, $headers, $payload = '') {
        ob_start();
        $out = fopen('C://temp//output', 'w');
        curl_setopt_array($this->curlHandler, [
            CURLOPT_URL => $this->apiUrl . '/' . $endpoint,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_VERBOSE => true,
            CURLOPT_STDERR => $out
        ]);
        curl_setopt($this->curlHandler, CURLINFO_HEADER_OUT, true);
        $response = curl_exec($this->curlHandler);
        $httpCode = curl_getinfo($this->curlHandler, CURLINFO_HTTP_CODE); 
        
        // DEBUG: obținem cererea completă trimisă
        $requestHeaders = curl_getinfo($this->curlHandler, CURLINFO_HEADER_OUT);
        $requestUrl = curl_getinfo($this->curlHandler, CURLINFO_EFFECTIVE_URL);
        print_r($requestHeaders);
        
        fclose($out);
        $debug = ob_get_clean();
        print_r($debug);
        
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
    
    public function __construct(UrgentCargusAWBGenerator $client) {
        $this->client = $client;
    }
    
    public function createStandardAWB($sender, $recipient, $shipmentDetails) {
        $awbData = [
            'Sender' => $sender,
            'Recipient' => $recipient,
            'Parcels' => $shipmentDetails['parcels'],
            'Envelopes' => $shipmentDetails['envelopes'],
            'TotalWeight' => $shipmentDetails['total_weight'],
            'ServiceId' => $shipmentDetails['service_id'],
            'DeclaredValue' => $shipmentDetails['declared_value'],// ?? 0,
            'ShipmentPayer' => $shipmentDetails['payer'],// ?? 1,
            'PriceTableId' => $shipmentDetails['price_table'],// ?? 0,
            'CustomString' => $shipmentDetails['reference']// ?? ''
        ];
        
        return $this->client->generateAWB($awbData);
    }
    
    public function createEasyCollectAWB($senderLocationId, $recipientData, $shipmentDetails) {
        $awbData = [
            'DeliveryPudoPoint' => $shipmentDetails['pudo_id'],
            'Sender' => ['LocationId' => $senderLocationId],
            'Recipient' => $recipientData,
            'ServiceId' => 38,  //Fixed for Easy Collect
            'Parcels' => $shipmentDetails['parcels'],
            'TotalWeight' => $shipmentDetails['total_weight']
        ];
        
        return $this->client->generateAWB($awbData);
    }
}

/*
 //Usage Example:
 $subscriptionKey = 'your_subscription_key';
 $client = new UrgentCargusAWBGenerator($subscriptionKey);
 $client->login('username', 'password');
 $awbGenerator = new AWBGenerator($client);

 $sender = [
     'LocationId' => 12345,
     'Name' => 'Sender Name',
     'CountyId' => 5,
     'LocalityId' => 157
 ];

 $recipient = [
     'Name' => 'Recipient Name',
     'CountyId' => 5,
     'LocalityId' => 157,
     'StreetId' => 0,
     'BuildingNumber' => '14',
     'ContactPerson' => 'Contact Name',
     'PhoneNumber' => '0722222222'
 ];

 $shipment = [
     'parcels' => 2,
     'total_weight' => 25,
     'service_id' => 34
 ];

 $response = $awbGenerator->createStandardAWB($sender, $recipient, $shipment);
 if ($response['status'] == 200) {
     $awbNumber = json_decode($response['message']);
     echo "AWB Created: $awbNumber";
 } else {
     echo "Error: " . $response['message'];
 }
*/
?>