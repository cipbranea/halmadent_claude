<?php

include_once 'config.php';
include_once 'functions.php';

class Curier{
    
   /*
    'FAN_USER', 'clienttest');
    'FAN_PASS', 'testing');
	'FAN_CLIENTID', '7032158');
    */
    
    private $fan;
    private $companyCredentials = array(
        'Halmadent' => array(
            'clientId' => '7032158',
            'username' => 'clienttest',
            'password' => 'testing'
        ),
        'Halmadent Distribution' => array(
            'clientId' => '7088921',
            'username' => 'halmadent',
            'password' => 'isujarozu'
        )
    );
    
    function __construct() {
        // Constructor can remain empty
    }
    
    function auth($company) {
        if (!isset($this->companyCredentials[$company])) {
            throw new Exception("Invalid company specified");
        }
        
        $data = array(
            'username' => 'halmadent',
            'client_id' => '7088921',
            'password' => 'isujarozu'
        );
        
        $data = array(
            'username' => 'halmadentdist',
            'password' => 'ahaxurupe'
        );
        
        /*
        // Inițializare cURL
        $ch = curl_init('https://api.fancourier.ro/login');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        
        // Execută cererea
        $response = curl_exec($ch);
        
        // Verifică erori cURL
        if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch);
            exit;
        }
        curl_close($ch);
        
        // Decodifică răspunsul
        $responseData = json_decode($response, true);
        
        // Afișează răspunsul
        echo '<pre>';
        print_r($responseData);
        echo '</pre>';
        */
        
        //unlink($tokenFile = './token_fancurier_' . md5($company) . '.txt');
        
        
        
        $creds = $this->companyCredentials[$company];
        $tokenFile = './token_fancurier_' . md5($company) . '.txt';
        
        // Token expires after 12 hours (43000 seconds)
        if (is_file($tokenFile) && (filemtime($tokenFile) < time()-43000)) {
            unlink($tokenFile);
        }
        //echo $creds['username'];
        $token = is_file($tokenFile) ? file_get_contents($tokenFile) : '';
        //echo $token;
        
        // Create instance with company-specific credentials
        $this->fan = new Fancourier\Fancourier(
            $creds['clientId'],
            $creds['username'],
            $creds['password'],
            $token
            );
        //print_r($this->fan);

        $this->fan->setVerify(false, false);
        
        if (empty($token)) {
            $token = $this->fan->getToken(false);
            if ($token) {
                //echo "token";
                file_put_contents($tokenFile, $token);
            } else {
                // Log the error message for debugging
                //echo "eroare";
                error_log("Fancourier Authentication Error: " . $this->fan->getTokenMessage());
                throw new Exception("Failed to authenticate with Fancourier: " . $this->fan->getTokenMessage());
            }
        }

        // Verify token validity
        if (!$this->fan->getToken()) {
            unlink($tokenFile); // Remove invalid token
            throw new Exception("Invalid token. Please check your credentials.");
        }
    }
	
	
	function generareAWB($param){

	    if (!isset($param['company'])) {
	        throw new Exception("Company not specified in parameters");
	    }
	    
	    $this->auth($param['company']);
	    	    
	    // create a new AWB object
	    $awb = new Fancourier\Objects\AwbIntern();

	    $awb
	    ->setService($param['tip_serviciu'])
	    ->setPaymentType(Fancourier\Request\CreateAwb::TYPE_SENDER)				// expeditor		(TYPE_RECIPIENT - destinatar)
	    ->setEnvelopes($param['nr_plic'])
	    ->setParcels($param['nr_colet'])
	    ->setWeight($param['greutate']);	// in kg
	    if($param['length'] > 0 && $param['height'] > 0 && $param['width'] > 0) $awb->setSizes($param['length'], $param['height'], $param['width']); // in cm // or use setLength(), setHeight(), setWidth()
	   
	    $awb
	    ->setReimbursement($param['valoare_ramburs']) // suma de incasat
	    //>setDeclaredValue(1000)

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
	    // create a new request object
	    $request = new Fancourier\Request\CreateAwb();
	    $request->addAwb($awb);

	    /*
	     Functions in CreateAwb REQUEST (only the set* functions are shown, the get* functions simply return the set values)
	     ->addAwb(AWBIntern $awb)	// add a new AWBIntern object to the request. You can add as many as you need
	     ->resetAwbs()				// clears the added AWBIntern objects from the request
	     */
	    
	    $response = $this->fan->createAwb($request);
	    
	    /*
	     Functions in GetCities RESPONSE (only get* functions are available)
	     ->getData() 		// returns the unprocessed response of the API as an array (available in all response objects)
	     ->getAll() 			// returns an array with the updated AwbIntern objects
	     */
	    print_r($response);
	    if ($response->isOk()) {
	        //var_dump($response->getData());
	        //	file_put_contents('awb.txt', json_encode($response->getData()) );
	        
	        $al = $response->getAll();
	        //echo "Count: ".count($al)."<br />";
	        foreach ($al as $awbr)
	        {
	            if ($awbr->hasErrors())
	            {
	                //print_r($awbr->getErrors());
	                $result['err'] = true;
	                $result['msg'] = $awbr->getErrors();
	                return $result;
	            }
	            else
	            {
	                //echo "AWB: ".$awbr->getAwb()."<br />";
	                //print_r($awbr->getDetails());
	                //echo '<hr />';
	                $result['err'] = false;
	                $result['awb'] = $awbr->getAwb();
	                return $result;
	            }
	        }
	        
	    } else {
	        var_dump($response->getErrorMessage());
	        $result['err'] = true;
	        $result['msg'] = $response->getErrorMessage();

	        return $result;
	    }

	    /*
	     The AwbIntern object is used both in the request as well as in the response (the objects are updated with the response data).
	     The AwbIntern object has the following functions:
	     */
	}
	
	function printAwb($awb, $pdf = true){
	    //$this->fan = Fancourier\Fancourier::printAWB($params);
	    $request = new Fancourier\Request\PrintAwb();
	    $request
	    //	->setPdf(false)
	    //   ->addAwb('2326300120201')
	    ->setPdf($pdf)
	    ->addAwb($awb);
	    /*
	     Functions in PrintAwb REQUEST (only the set* functions are shown, the get* functions simply return the set values)
	     ->addAwb($awb)				// add an AWB number to print
	     ->setAwb($awb)				// alias for addAwb()
	     ->setPdf($wantPdf)			// set this as true if you want to get a PDF for printing instead of HTML
	     ->setLang($language)		// "ro" or "en". The language to use for the generated AWB
	     */
	    
	    $response = $this->fan->PrintAwb($request);	    
	    /*
	     Functions in PrintAwb RESPONSE (only get* functions are available)
	     ->getData() 		// returns the HTML/PDF file contents
	     */
	    
	    if ($response->isOk()) {
	        //echo($response->getData());
	        return $response->getData();
	    } else {
	        //var_dump($response->getErrorMessage());
	        //print_r($response->getAllErrors());
	    }
	}
	
		
	function renderAWBFancurier(){	    
	    $awb = '
				<form role="form" method="post" action="" id="AwbForm" name="AwbForm" class="form form-group-sm" autocomplete="off">
				<div class="form-body">
				<div class="row">
					<input type="text" name="awb_id" id="awb_id" class="full-width hidden" />
                    <input type="text" name="awbNo" id="awbNo" class="full-width hidden" />

                     <div class="row col-md-12">
                       <div class="form-group col-md-6">
        					<label for="awb_expeditor" class="control-label">Expeditor</label>
        					<i class="fa fa-warning tooltips error"	data-original-title=""></i> 
        					<select name="company" id="company" class="form-control">
                                <option></option>
							    <option value="Halmadent">Halmadent</option>
							    <option value="Halmadent Distribution">Halmadent Distribution</option>
                            </select>
        				</div>        							
			         </div>

                    <div class="row col-md-12">
						<div class="form-group col-md-12">
							<label for="awb_adresa_client" class="control-label">Adresa client</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<select name="awb_adresaid" id="awb_adresaid" class="form-control">

                            </select>
						</div>
					</div>

                    <div class="row col-md-12">
						<div class="form-group col-md-12">
							<label for="awb_adresa_client" class="control-label">Adresa 2</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text" name="awb_adresa2" id="awb_adresa2" class="form-control"/>
						</div>
						
					</div>

                    <div class="row col-md-12">
                        <div class="form-group col-md-6">
            				<label for="" class="control-label">Strada</label>
            				<i class="fa fa-warning tooltips error"	data-original-title=""></i> 
            				<input type="text"  name="awb_strada" id="awb_strada" class="form-control"/>
            			</div>	
                        <div class="form-group col-md-2">
            				<label for="" class="control-label">Nr</label>
            				<i class="fa fa-warning tooltips error"	data-original-title=""></i> 
            				<input type="text"  name="awb_nr" id="awb_nr" class="form-control"/>
            			</div>	
                        <div class="form-group col-md-2">
            				<label for="" class="control-label">Bl.</label>
            				<i class="fa fa-warning tooltips error"	data-original-title=""></i> 
            				<input type="text"  name="awb_bl" id="awb_bl" class="form-control"/>
            			</div>	
                        <div class="form-group col-md-1">
            				<label for="" class="control-label">Sc.</label>
            				<i class="fa fa-warning tooltips error"	data-original-title=""></i> 
            				<input type="text"  name="awb_sc" id="awb_sc" class="form-control"/>
            			</div>	
                        <div class="form-group col-md-1">
            				<label for="" class="control-label">Ap</label>
            				<i class="fa fa-warning tooltips error"	data-original-title=""></i> 
            				<input type="text"  name="awb_ap" id="awb_ap" class="form-control"/>
            			</div>	
                    </div>

                    <div class="row col-md-12">
                       <div class="form-group col-md-6">
        					<label for="awb_localitate" class="control-label">Localitatea</label>
        					<i class="fa fa-warning tooltips error"	data-original-title=""></i> 
        					<input type="text"  name="awb_localitate" id="awb_localitate" class="form-control"/>
        				</div>	
        				
        				<div class="form-group col-md-6">
        					<label for="awb_judet" class="control-label">Judet</label>
        					<i class="fa fa-warning tooltips error"	data-original-title=""></i>
                            <select name="awb_judet" id="awb_judet" class="form-control"><option value="">-selectati-</option><option value="AB">Alba</option><option value="AR">Arad</option><option value="AG">Arges</option><option value="BC">Bacau</option><option value="BH">Bihor</option><option value="BN">Bistrita-Nasaud</option><option value="BT">Botosani</option><option value="BR">Braila</option><option value="BV">Brasov</option><option value="B">Bucuresti</option><option value="BZ">Buzau</option><option value="CL">Calarasi</option><option value="CS">Caras-Severin</option><option value="CJ">Cluj</option><option value="CT">Constanta</option><option value="CV">Covasna</option><option value="DB">Dambovita</option><option value="DJ">Dolj</option><option value="GL">Galati</option><option value="GR">Giurgiu</option><option value="GJ">Gorj</option><option value="HG">Harghita</option><option value="HD">Hunedoara</option><option value="IL">Ialomita</option><option value="IS">Iasi</option><option value="IF">Ilfov</option><option value="MM">Maramures</option><option value="MH">Mehedinti</option><option value="MS">Mures</option><option value="NT">Neamt</option><option value="OT">Olt</option><option value="PH">Prahova</option><option value="SJ">Salaj</option><option value="SM">Satu Mare</option><option value="SB">Sibiu</option><option value="SV">Suceava</option><option value="TR">Teleorman</option><option value="TM">Timis</option><option value="TL">Tulcea</option><option value="VL">Valcea</option><option value="VS">Vaslui</option><option value="VN">Vrancea</option></select>    
        				</div>				
			         </div>
			
        			<div class="row col-md-12">
        				<div class="form-group col-md-6">
        					<label for="ad_codpost" class="control-label">Cod postal</label>
        					<i class="fa fa-warning tooltips error"	data-original-title=""></i> 
        					<input type="text"  name="awb_codpost" id="awb_codpost" class="form-control"/>
        				</div>	
        				
        				<div class="form-group col-md-6">
        					<label for="ad_telefon" class="control-label">Telefon</label>
        					<i class="fa fa-warning tooltips error"	data-original-title=""></i> 
        					<input type="text" name="awb_telefon" id="awb_telefon" class="form-control"/>
        				</div>
        			</div>

				    
					<div class="form-group col-md-4">
						<label for="tip_serviciu" class="control-label">Tip serviciu</label>
						<i class="fa fa-warning tooltips error"	data-original-title=""></i>
						<select name="awb_tip" id="awb_tip" class="form-control" data-default-value="Standard">
							<option value="Standard">Standard</option>
							<option value="RedCode">RedCode</option>
							<option value="Caiet Sarcini">Caiet Sarcini</option>
							<option value="ExpressLoco 1H">ExpressLoco 1H</option>
							<option value="ExpressLoco 2H">ExpressLoco 2H</option>
							<option value="ExpressLoco 4H">ExpressLoco 4H</option>
							<option value="ExpressLoco 6H">ExpressLoco 6H</option>
							<option value="Cont Colector">Cont Colector</option>
							<option value="ExpressLoco 1H-Cont Colector">ExpressLoco 1H-Cont Colector</option>
							<option value="ExpressLoco 2H-Cont Colector">ExpressLoco 2H-Cont Colector</option>
							<option value="ExpressLoco 4H-Cont Colector">ExpressLoco 4H-Cont Colector</option>
							<option value="ExpressLoco 6H-Cont Colector">ExpressLoco 6H-Cont Colector</option>
							<option value="Red code-Cont Colector">Red code-Cont Colector</option>
							<option value="Produse Albe">Produse Albe</option>
							<option value="Produse Albe-Cont Colector">Produse Albe-Cont Colector</option>
						</select>
					</div>
				    
					<div class="row col-md-12">
						<div class="form-group col-md-4">
							<label for="awb_nr_plic" class="control-label">Nr. plicuri</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text" name="awb_nr_plic" id="awb_nr_plic" class="form-control" data-default-value="1"/>
						</div>
						<div class="form-group col-md-4">
							<label for="nr_colet" class="control-label">Nr. colete</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="awb_nr_colet" id="awb_nr_colet" class="form-control" data-default-value="0"/>
						</div>
						<div class="form-group col-md-4">
							<label for="greutate" class="control-label">Greutate</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="awb_greutate" id="awb_greutate" class="form-control" data-default-value="1"/>
						</div>
					</div>

                    <div class="row col-md-12">
						<div class="form-group col-md-4">
							<label for="height" class="control-label">Inaltime pachet</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text" name="awb_height" id="awb_height" class="form-control" data-default-value="0"/>
						</div>
						<div class="form-group col-md-4">
							<label for="width" class="control-label">Latime pachet</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="awb_width" id="awb_width" class="form-control" data-default-value="0"/>
						</div>
						<div class="form-group col-md-4">
							<label for="lenght" class="control-label">Lungime pachet</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="awb_length" id="awb_length" class="form-control" data-default-value="0"/>
						</div>
					</div>
				    
					<div class="row col-md-12">
						<div class="form-group col-md-4">
							<label for="payer" class="control-label">Plata expedierii</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<select name="awb_plata_expeditii" id="awb_plata_expeditii" class="form-control" data-default-value="expeditor">
                                <option value=""></option>
								<option value="expeditor">Expeditor</option>
								<option value="destinatar">Destinatar</option>
                                <option value="altul">Altul</option>
							</select>
						</div>
                        <div class="form-group col-md-4">
							<label for="cash_on_delivery" class="control-label">Suma ramburs</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="awb_ramburs" id="awb_ramburs" class="form-control" data-default-value="0"/>
						</div>
						<div class="form-group col-md-4">
							<label for="cash_on_delivery_type" class="control-label">Restituire</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
                            <input type="text"  name="awb_restituire" id="awb_restituire" class="form-control"/>
                            <!--
							<select name="ramburs" id="ramburs" class="form-control">
								<option value="">selectati</option>
								<option value="documente">documente</option>
								<option value="marfa">marfa</option>
							</select>
                            -->
						</div>						
					</div>

                    <div class="row col-md-12">
						<div class="form-group col-md-4">
							<label for="plata_ramburs_la" class="control-label">Plata transp. ramburs</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<select name="awb_plata_ramburs_la" id="awb_plata_ramburs_la" class="form-control" data-default-value="expeditor">
                                <option value=""></option>
								<option value="expeditor">Expeditor</option>
								<option value="destinatar">Destinatar</option>
							</select>
						</div>
                        <div class="form-group col-md-4">
							<label for="val_decl" class="control-label">Valoare declarata</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="awb_valoare" id="awb_valoare" class="form-control"/>
						</div>
						<div class="form-group col-md-4">
							<label for="continut" class="control-label">Continut</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="awb_continut" id="awb_continut" class="form-control"/>
						</div>						
					</div>				  

					<div class="row col-md-12">
						<div class="form-group col-md-12">
							<label for="optiuni" class="control-label">Optiuni livrare</label>
                            <select class="form-control selectpicker" name="awb_optiuni[]" id="awb_optiuni" multiple>
                                <option value="A">Deschidere la livrare</option>
                                <option value="B">oPOD (restituire AWB semnat in original)</option>
                                <option value="S">Livrare sambata</option>
                                <option value="X">ePOD (semnatura electronica, in PDA)</option>
                            </select>
						</div>                        
					</div>

					<div class="row col-md-12">
						<div class="form-group col-md-12">
							<label for="awb_observatii" class="control-label">Observatii livrare</label>
                            <select class="form-control selectpicker" name="awb_observatii[]" id="awb_observatii" multiple data-max-options="3">
                                <option value="Livrare urgenta">Livrare urgenta</option>
                                <option value="Livrare Luni">Livrare Luni</option>
                                <option value="Livrare Luni-Apel telefonic inainte">Livrare Luni-Apel telefonic inainte</option>
                                <option value="A se contacta telefonic">A se contacta telefonic</option>
                                <option value="Atentie-FRAGIL">Atentie-FRAGIL</option>
                                <option value="Livrare cu stampila si semnatura">Livrare cu stampila si semnatura</option>
                                <option value="Livrare dupa ora 16:00">Livrare dupa ora 16:00</option>
                                <option value="Livrare in intervalul 09:00 - 17:00">Livrare in intervalul 09:00 - 17:00</option>
                                <option value="Livrare personala cu CNP/serie CI">Livrare personala cu CNP/serie CI</option>
                            </select>
						</div>                        
					</div>

				</div>
				</div>
				<div class="form-actions">
					<div id="msgAwbForm" class="alert display-hide">
						<button class="close" data-close="alert"></button>
						<span class="message"></span>
					</div>
					<div class="btn-set pull-right">
                        <button id="AwbPrint" type="button" class="btn blue btn-sm hidden">Tipareste AWB</button>
                        <button id="AwbSendSms" type="button" class="btn blue btn-sm" disabled="disabled">Trimite SMS</button>
						<button id="AwbForm_save" type="button" class="btn green btn-sm">Salveaza</button>
						<button type="button" class="btn darks btn-outline btn-sm" data-dismiss="modal">Inchide</button>
					</div>
				</div>
				</form>
		';
	    echo $awb;
	}
	
	
	function DrawJudet($name, $id, $class){
	    echo '<select name="' . $name . '" id="' . $id . '" class="' . $class . '">';
	    $judete = array('Alba','Arad','Arges','Bacau','Bihor','Bistrita-Nasaud','Botosani','Braila','Brasov','Bucuresti','Buzau','Calarasi','Caras-Severin',
	        'Cluj','Constanta','Covasna','Dambovita','Dolj','Galati','Giurgiu','Gorj','Harghita','Hunedoara','Ialomita','Iasi','Ilfov','Maramures',
	        'Mehedinti','Mures','Neamt','Olt','Prahova','Salaj','Satu Mare','Sibiu','Suceava','Teleorman','Timis','Tulcea','Valcea',
	        'Vaslui','Vrancea');
	    echo '<option value="">-selectati-</option>';
	    foreach (judete() as $k){
	        echo '<option value="'.$k.'"';
	        echo '>'.$k.'</option>';
	    }
	    echo '</select>';
	}

	
        
}
