<?php
class FancurierAPI {
    private $authToken;
    private $apiBaseUrl = 'https://api.fancourier.ro';
    private $clientId;
    
    // Array cu credențiale pentru firme (adaugă toate firmele aici)
    private static $firme = array(
        'Halmadent' => array(
            'username' => 'halmadent',
            'password' => 'isujarozu',
            'clientId' => '7088921'
        ),
        'Halmadent_Distribution' => array(
            'username' => 'halmadentdist',
            'password' => 'ahaxurupe',
            'clientId' => '7181134'
        ),
        'HD_Dental_Repair' => array(
            'username' => 'hddentalrepair',
            'password' => 'abamohire',
            'clientId' => '7163322'
        ),
        'HD_Dental_Service' => array(
            'username' => 'hddentalserv',
            'password' => 'exusuxiga',
            'clientId' => '7163323'
        ),
        'test' => array(
            'username' => 'clienttest',
            'password' => 'testing',
            'clientId' => '7032158'
        )
    );
    
    public function __construct($numeFirma) {
        if (!isset(self::$firme[$numeFirma])) {
            throw new Exception("Firma '$numeFirma' nu există în sistem.");
        }
        
        $creds = self::$firme[$numeFirma];
        $this->clientId = $creds['clientId'];
        $this->login($creds['username'], $creds['password']);
    }
    
    // Autentificare
    private function login($username, $password) {
        $url = $this->apiBaseUrl . '/login';
        $params = array(
            'username' => $username,
            'password' => $password
        );
        $response = $this->callAPI('POST', $url, $params);
        if (isset($response['data']['token'])) {
            $this->authToken = $response['data']['token'];
        } else {
            throw new Exception("Autentificare eșuată pentru firma '$numeFirma'");
        }
    }
    
    // Generare AWB Intern
    public function generateAWB($shipments) {
        $url = $this->apiBaseUrl . '/intern-awb';
        $data = array(
            'clientId' => $this->clientId,
            'shipments' => $shipments
        );
        //echo $this->clientId;
        //print_r($data);
        $response = $this->callAPI('POST', $url, $data, true);        
        return $response;
    }
    
    // Printare AWB (returnează conținutul PDF/HTML)
    public function printAWB($awbNumbers, $format = 'pdf', $language = 'ro') {
        $url = $this->apiBaseUrl . '/awb/label';
        $params = array(
            'clientId' => $this->clientId,
            'pdf' => ($format === 'pdf') ? 1 : 0,
            'language' => $language
        );
        foreach ($awbNumbers as $awb) {
            $params['awbs[]'] = $awb;
        }
        return $this->callAPI('GET', $url, $params, false, true);
    }
    
    // Ștergere AWB
    public function deleteAWB($awbNumber) {
        $url = $this->apiBaseUrl . '/awb';
        $params = array(
            'clientId' => $this->clientId,
            'awb' => $awbNumber
        );
        return $this->callAPI('DELETE', $url, $params);
    }
    
    // Metodă generică pentru apeluri API
    
    private function callAPI1($method, $url, $params = array(), $isJson = false, $rawResponse = false) {
        $ch = curl_init();
        
        $headers = array('Authorization: Bearer ' . $this->authToken);
        //echo "tokenul este " . $this->authToken;
        if ($method === 'GET') {
            $url .= '?' . http_build_query($params);
        } else {
            if ($isJson) {
                //print_r(json_encode($params));
                $headers[] = 'Content-Type: application/json';
                //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
                $curl_options[CURLOPT_POSTFIELDS] = json_encode($params);
            } else {
                $curl_options[CURLOPT_POSTFIELDS] = http_build_query($params);
            }
        }
        
        $curl_options[CURLOPT_URL] = $url;
        $curl_options[CURLOPT_RETURNTRANSFER] = true;
        $curl_options[CURLOPT_CUSTOMREQUEST] = $method;
        $curl_options[CURLOPT_HTTPHEADER] = $headers;
        $curl_options[CURLOPT_SSL_VERIFYPEER] = false;
       
        
        foreach ($curl_options as $key => $value) {
            echo $this->curlOptionName($key) . " => ";
            print_r($value);
            echo "\n";
        }
        
        //print_r($curl_options);        
        //print_r($headers);
        //print_r($params);
        //print_r($tracker);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        //print_r($httpCode);
        
        
        //print_r($response);
        
        // Obținem doar header-ele
        $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $headers = substr($response, 0, $header_size);
        //echo "\n\nHeaders:\n" . $headers;
        
        curl_close($ch);
        //print_r($response);
        if ($rawResponse) {
            return $response; // Pentru PDF/HTML
        }
        
        $jsonResponse = json_decode($response, true);
        //print_r($jsonResponse['response'][0]['errors']);
        //if ($httpCode != 200 || isset($jsonResponse['status']) && $jsonResponse['status'] === 'fail' && isset($jsonResponse['errors'])) {
        if ($httpCode != 200 || isset($jsonResponse['response'][0]['errors'])) {
            //throw new Exception("Eroare API: " . print_r($jsonResponse['response'][0]['errors']));
            //echo "returneaza eroarea";
            //print_r($jsonResponse[0]['errors']);
            $response = array(
                'err' => true,
                'msg' => $this->flattenErrors($jsonResponse['response'][0]['errors'])
            );
            //echo $this->flattenErrors($jsonResponse['response'][0]['errors']);
            return $response;
        }
        else{
            return $jsonResponse;
        }
    }
    
    private function curlOptionName($const)
    {
        $consts = get_defined_constants(true)['curl'];
        $result = array_search($const, $consts);
        return $result !== false ? $result : $const;
    }
    
    private function callAPI($method, $url, $params = array(), $isJson = false, $rawResponse = false) {        
        $ch = curl_init();
        $headers = array('Authorization: Bearer ' . $this->authToken);
        //echo "tokenul este " . $this->authToken;
        if ($method === 'GET') {
            $url .= '?' . http_build_query($params);
        } else {
            if ($isJson) {
                //print_r(json_encode($params));
                $headers[] = 'Content-Type: application/json';
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
            } else {
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
            }
        }
        //echo $url;
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            //CURLOPT_HEADER => true, // Include răspunsul header în output
            //CURLOPT_VERBOSE => true, // Activează logul cURL
            //CURLOPT_STDERR, fopen('stdout.txt', 'w')
        ));
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        // Obținem doar header-ele
        $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $headers = substr($response, 0, $header_size);
        //echo "\n\nHeaders:\n" . $headers;
        
        curl_close($ch);
        //print_r($response);
        if ($rawResponse) {
            return $response; // Pentru PDF/HTML
        }
        
        $jsonResponse = json_decode($response, true);
        //print_r($jsonResponse['response'][0]['errors']);
        //if ($httpCode != 200 || isset($jsonResponse['status']) && $jsonResponse['status'] === 'fail' && isset($jsonResponse['errors'])) {
        if ($httpCode != 200 || isset($jsonResponse['response'][0]['errors'])) {
            //throw new Exception("Eroare API: " . print_r($jsonResponse['response'][0]['errors']));
            //echo "returneaza eroarea";
            //print_r($jsonResponse[0]['errors']); 
            $response = array(
                'err' => true,
                'msg' => $this->flattenErrors($jsonResponse['response'][0]['errors'])
            );
            //echo $this->flattenErrors($jsonResponse['response'][0]['errors']);
            return $response;            
        }
        else{
            return $jsonResponse;
        }        
    }
    
    public function flattenErrors($errors) {
        $output = '';
        foreach ($errors as $field => $messages) {
            foreach ($messages as $msg) {
                $output .= "$field: $msg\n";
            }
        }
        return trim($output);
    }
    
   
}

// Exemplu de utilizare pentru o societate:
/*
try {
    // Configurare client 1
    $client1 = new FancurierAPI(
        'user_societate1',
        'parola_societate1',
        'clientId_societate1'
        );
    
    // Generare AWB
    $awbData = array(
        array(
            'info' => array(
                'service' => 'Standard',
                'packages' => array('parcel' => 1, 'envelopes' => 0),
                'weight' => 2,
                'dimensions' => array('length' => 1, 'height' => 2, 'width' => 3),
                'payment' => 'recipient',
                // ... alte campuri obligatorii
            ),
            'recipient' => array(
                'name' => 'Nume Destinatar',
                'phone' => '0722123456',
                'address' => array(
                    'county' => 'Bucuresti',
                    'locality' => 'Bucuresti',
                    'street' => 'Strada Exemplu',
                    'streetNo' => '10'
                )
            )
        )
    );
    
    $generatedAWB = $client1->generateAWB($awbData);
    $awbNumber = $generatedAWB['data'][0]['awbNumber'];
    
    // Printare AWB
    $pdfContent = $client1->printAWB(array($awbNumber));
    file_put_contents('awb.pdf', $pdfContent);
    
} catch (Exception $e) {
    echo "Eroare: " . $e->getMessage();
}
*/
