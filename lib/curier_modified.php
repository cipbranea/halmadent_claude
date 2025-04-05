<?php

//namespace Halmadent;

use Fancourier\Fancourier;
use Fancourier\Objects\AwbIntern;
use Fancourier\Request\CreateAwb;

class Curier_modificed
{
    private $fan;
    private $companyCredentials = [
        'company1' => [
            'username' => 'halmadent',
            'password' => 'isujarozu',
            'clientId' => '7088921',
        ],
        // Add more companies if needed
    ];
    /**
     * Authenticate with Fancourier API
     *
     * @param string $company
     * @throws \Exception
     */
    public function auth($company)
    {
        if (!isset($this->companyCredentials[$company])) {
            throw new \Exception("Invalid company specified");
        }

        $creds = $this->companyCredentials[$company];

        $data = [
            'username' => $creds['username'],
            'password' => $creds['password'],
            'client_id' => isset($creds['clientId']) ? $creds['clientId'] : '',
        ];

        //$ch = curl_init('https://www.selfawb.ro/api2/user/login');
        $ch = curl_init('https://api.fancourier.ro/login');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

        $response = curl_exec($ch);
        
        if (curl_errno($ch)) {
            throw new \Exception('cURL error: ' . curl_error($ch));
        }
        curl_close($ch);

        $responseData = json_decode($response, true);
        print_r($responseData);

        //if (isset($responseData['error']) || !isset($responseData['token'])) {
        //echo $responseData['status'];
        if (isset($responseData['status']) && $responseData['status'] == 'error') {
            $errorMessage = isset($responseData['message']) ? $responseData['message'] : 'Unknown error';
            throw new \Exception("Failed to authenticate with Fancourier: " . $errorMessage);
        }

        $this->fan = new Fancourier(
            $creds['clientId'],
            $creds['username'],
            $creds['password'],
            $responseData['token']
        );
        $this->fan->setVerify(false, false);
    }

    /**
     * Generate AWB
     *
     * @param array $param
     * @return array
     * @throws \Exception
     */
    public function generareAWB($param)
{
    if (!isset($param['company'])) {
        throw new \Exception("Company not specified in parameters");
    }

    // Authenticate the company
    $this->auth($param['company']);

    // Create an Auth object
    $auth = new \Fancourier\Auth(
        $this->companyCredentials[$param['company']]['clientId'],
        $this->companyCredentials[$param['company']]['username'],
        $this->companyCredentials[$param['company']]['password'],
        $this->fan->getToken() // Assuming `getToken()` retrieves the token
    );

    // Create a new CreateAwb object with the Auth instance
    $request = new \Fancourier\Request\CreateAwb($auth);

    // Create a new AWB object
    $awb = new \Fancourier\Objects\AwbIntern();
    $awb
        ->setService($param['tip_serviciu'])
        ->setPaymentType(\Fancourier\Request\CreateAwb::TYPE_SENDER)
        ->setEnvelopes($param['nr_plic'])
        ->setParcels($param['nr_colet'])
        ->setWeight($param['greutate']);

    if ($param['length'] > 0 && $param['height'] > 0 && $param['width'] > 0) {
        $awb->setSizes($param['length'], $param['height'], $param['width']);
    }

    $awb
        ->setReimbursement($param['valoare_ramburs'])
        ->setNotes($param['observatii'])
        ->setContents($param['continut'])
        ->setRecipientName($param['nume_dest'])
        ->setPhone($param['telefon'])
        ->setCounty($param['judet'])
        ->setCity($param['localitate'])
        ->setStreet($param['strada'])
        ->setNumber($param['nr'])
        ->setBuilding($param['bl'])
        ->setEntrance($param['sc'])
        ->setApartment($param['ap'])
        ->setPostalCode($param['zip']);

    // Add the AWB to the request
    $request->addAwb($awb);

    // Send the request
    $response = $this->fan->createAwb($request);

    if ($response->isOk()) {
        $result = [];
        foreach ($response->getAll() as $awbr) {
            if ($awbr->hasErrors()) {
                $result['err'] = true;
                $result['msg'] = $awbr->getErrors();
            } else {
                $result['err'] = false;
                $result['awb'] = $awbr->getAwb();
            }
        }
        return $result;
    } else {
        return [
            'err' => true,
            'msg' => $response->getErrorMessage(),
        ];
    }
}
}