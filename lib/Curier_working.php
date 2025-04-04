<?php

include_once 'config.php';
include_once 'functions.php';

class Curier_working{
    
   /*
    'FAN_USER', 'clienttest');
    'FAN_PASS', 'testing');
	'FAN_CLIENTID', '7032158');
    */
    private $fan;
		
	
	/**
	 * Constructor...
	 */
    function __construct() {
        
        
	}
	
	function auth(){	    
	    
	    // the bearer token has a life time of 24 hours so we delete it if it's too old to get a new one
	    //if ( is_file('./token_fancurier.txt') && (filemtime('./token_fancurier.txt') < time()-86000) )
	    //acum la 12 ore
	    if ( is_file('./token_fancurier.txt') && (filemtime('./token_fancurier.txt') < time()-43000) )
	    {
	        unlink('./token_fancurier.txt');
	    }
	    
	    // load the token if we have it, if not, we use an empty string to signify we don't have one
	    $token = is_file('./token_fancurier.txt') ? file_get_contents('./token_fancurier.txt') : '';
	    
	    // create a test instance (username clienttest)
	    $this->fan = Fancourier\Fancourier::testInstance($token);
	    // to create a normal instance use this:
	    // $fan = new Fancourier\Fancourier($clientId, $username, $password, $token);
	    
	    // disable curl's certificate validation (do it only if needed, in the examples it's activated by default in case the examples are run from local machine)
	    $this->fan->setVerify(false, false);
	    
	    // if you don't cache the token (not recommended), you don't need to call the getToken() function as it's called automatically when needed
	    if ($token == '')
	    {
	        $token = $this->fan->getToken(false);	// force refresh of token (if the param is not set or false, it will just return the existing token or empty string)
	        if ($token)
	        {
	            // save the token
	            file_put_contents('./token_fancurier.txt', $token);
	        }
	        else
	        {
	            // error when getting token, show error
	            echo $this->fan->getTokenMessage();
	            exit;
	        }
	    }
	    
	    // you can get the token at any time using
	    $this->fan->getToken();
	    
	}
	
	
	function generareAWB($param){
	    
	    $this->auth();
	    
	    /*
	    $params = array(
	        "tip_serviciu" => $this->getPost('awb_tip'),
	        "banca" => "", //se completeaza automat din setarile contului Fancurier
	        "IBAN" => "",  //idem
	        
	        "nr_plic" => $this->getPost('awb_nr_plic'),    //obligatoriu daca colet nu e completat
	        "nr_colet" => $this->getPost('awb_nr_colet'),  //obligatoriu daca plic nu e completat
	        "greutate" => $this->getPost('awb_greutate'),  //obligatoriu
	        
	        "plata_expeditii" => $this->getPost('awb_plata_expeditii'),    //obligatoriu
	        "valoare_ramburs" => $this->getPost('awb_ramburs'),    //max 50 chr
	        //"ramburs" => $this->getPost('ramburs'),
	        "plata_ramburs_la" => $this->getPost('awb_plata_ramburs_la'),   //obligatoriu la val_ramburs
	        "val_decl" => $this->getPost('awb_valoare'),
	        
	        "pers_cont_exp" => "Contact expeditor",    //max 30 chr, optional
	        
	        "observatii" => ($this->getPost("awb_observatii")) ? implode(";", $this->getPost("awb_observatii")) : '',
	        "continut" => $this->getPost('awb_continut'),
	        
	        "nume_dest" => $this->getPost('numeclient'),
	        "pers_contact" => "Pers contact",
	        "telefon" => $this->getPost('awb_telefon'),
	        "fax" => "fax",
	        "email" => "email",
	        
	        "judet" => convertJudet($this->getPost('awb_judet'), "long"),
	        "localitate" => strip_diacritics(ucwords($this->getPost('awb_localitate'))),
	        "strada" => ucwords($this->getPost('awb_strada')),
	        "nr" => $this->getPost('awb_nr'),
	        "zip" => $this->getPost('awb_codpost'),
	        "bl" => $this->getPost('awb_bl'),
	        "sc" => $this->getPost('awb_sc'),
	        "etaj" => "",
	        "ap" => $this->getPost('awb_ap'),
	        
	        "height" => '',//$this->getPost('height'),
	        "width" => '',//$this->getPost('width'),
	        "length" => '',//$this->getPost('length'),
	        
	        "restituire" => $this->getPost('awb_restituire'),
	        "centru_cost" => "",
	        "optiuni" => ($this->getPost("awb_optiuni")) ? implode("", $this->getPost("awb_optiuni")) : '',
	        "packing" => "",
	        "date_personale" =>""
	    );*/
	    
	    //echo $param['tip_serviciu'];
	    //echo $param['height'];
	    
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
	    //->addOption('S')			// livrare sambata
	    //->addOption('X');			// ePod
	    
	    /*
	    $awb
	    ->setService('Cont Colector')
	    ->setPaymentType(Fancourier\Request\CreateAwb::TYPE_SENDER)				// expeditor		(TYPE_RECIPIENT - destinatar)
	    ->setParcels(1)
	    ->setWeight(1)	// in kg
	    ->setReimbursement(199.99) // suma de incasat
	    ->setDeclaredValue(1000)
	    ->setSizes(10,5,1) // in cm // or use setLength(), setHeight(), setWidth()
	    ->setNotes('testing notes')
	    ->setContents('SKU-1, SKU-2')
	    ->setRecipientName("John Ivy")
	    ->setPhone('0723000000')
	    ->setCounty('Arad')
	    ->setCity('Aciuta')
	    ->setStreet('Str Lunga')
	    ->setNumber(1)
	    ->addOption('S')			// livrare sambata
	    ->addOption('X');			// ePod
	    
	    //all options
	    ->setService($service)
        ->setBank($bank)
        ->setIban($iban)
        ->setEnvelopes($envelopes)
        ->setParcels($parcels)
        ->setWeight($weight)
        ->setReimbursement($cod)				// cash on delivery (ramburs)
        ->setCurrency($currency)	// most likely not used in the api. field is set if you read the awb information, but doesn't appear to do anything when sent
        ->setDeclaredValue($declaredValue)
        ->setPaymentType($paymentType)		// expeditor/destinatar
        ->setRefund($refund)				// restituire
        ->setReturnPayment($reimbursementPaymentType)
        ->setNotes($notes)
        ->setContents($contents)
        ->setSizes($length_cm, $height_cm, $width_cm)		// shortcut function for setHeight() setLength() and setWidth()
        ->setHeight($height)
        ->setLength($length)
        ->setWidth($width)
        ->setCostCenter($costCenter)
        ->getOptions()					// get the set options (array)
        ->addOption($option)			// add a option
        ->resetOptions()				// clear options
        ->setRecipientName($recipient)
        ->setContactPerson($contactPerson)
        ->setPhone($phone)
        ->setAltPhone($phone)
        ->setEmail($email)
        ->setCounty($county)
        ->setCity($city)
        ->setStreet($street)
        ->setNumber($number)
        ->setPickupLocation($pudo)		// for PUDO deliveries
        ->setPostalCode($postalCode)
        ->setBuilding($building)
        ->setEntrance($entrance)
        ->setFloor($floor)
        ->setApartment($apartment)
        	    */
	   
	    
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
	        //var_dump($response->getErrorMessage());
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
	
		
    /*
	function getHeader() {
	    return [
	        0 => 'Tip serviciu',
	        1 => 'Banca',
	        2 => 'IBAN',
	        3 => 'Nr. Plicuri',
	        4 => 'Nr. Colete',
	        5 => 'Greutate',
	        6 => 'Plata expeditie',
	        7 => 'Ramburs(bani)',
	        8 => 'Plata ramburs la',
	        9 => 'Valoare declarata',
	        10 => 'Persoana contact expeditor',
	        11 => 'Observatii',
	        12 => 'Continut',
	        13 => 'Nume destinatar',
	        14 => 'Persoana contact',
	        15 => 'Telefon',
	        16 => 'Fax',
	        17 => 'Email',
	        18 => 'Judet',
	        19 => 'Localitatea',
	        20 => 'Strada',
	        21 => 'Nr',
	        22 => 'Cod postal',
	        23 => 'Bloc',
	        24 => 'Scara',
	        25 => 'Etaj',
	        26 => 'Apartament',
	        27 => 'Inaltime pachet',
	        28 => 'Latime pachet',
	        29 => 'Lungime pachet',
	        30 => 'Restituire',
	        31 => 'Centru Cost',
	        32 => 'Optiuni',
	        33 => 'Packing',
	        34 => 'Date personale',
	    ];
	}
	*/	
	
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
							    <option value="Halmadent">Halmadent Distribution</option>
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
	
	
	function renderAWBNemo(){
	    
	    $awb = '
				<form role="form" method="post" id="AwbForm" name="AwbForm" class="form form-group-sm" autocomplete="off">
				<div class="form-body">
				<div class="row">
					<input type="text" name="awb_id" id="awb_id" class="full-width hidden" />
				    
					<div class="form-group col-md-4">
						<label for="service_type" class="control-label">Tip serviciu</label>
						<i class="fa fa-warning tooltips error"	data-original-title=""></i>
						<select name="service_type" id="service_type" class="form-control">
							<option value="NDD">NDD</option>
							<option value="SMD">SMD</option>
						</select>
					</div>
				    
					<div class="row col-md-12">
						<div class="form-group col-md-3">
							<label for="envelope_nr" class="control-label">Nr. plicuri</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text" name="envelope_nr" id="envelope_nr" class="form-control"/>
						</div>
						<div class="form-group col-md-3">
							<label for="package_nr" class="control-label">Nr. colete</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="package_nr" id="package_nr" class="form-control"/>
						</div>
						<div class="form-group col-md-3">
							<label for="pallet_nr" class="control-label">Nr. paleti</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="pallet_nr" id="pallet_nr" class="form-control"/>
						</div>
						<div class="form-group col-md-3">
							<label for="weight" class="control-label">Greutate</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="weight" id="weight" class="form-control"/>
						</div>
					</div>
				    
					<div class="row col-md-12">
						<div class="form-group col-md-4">
							<label for="payer" class="control-label">Plata expedierii</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<select name="payer" id="payer" class="form-control">
								<option value="EXP">Expeditor</option>
								<option value="DEST">Destinatar</option>
							</select>
						</div>
						<div class="form-group col-md-4">
							<label for="cash_on_delivery_type" class="control-label">Tip ramburs</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<select name="cash_on_delivery_type" id="cash_on_delivery_type" class="form-control">
								<option value="">selectati</option>
								<option value="CONT">Cont colector</option>
								<option value="CASH">Numerar</option>
								<option value="BO">BO</option>
								<option value="CEC">CEC</option>
								<option value="BOCEC">BO/CEC</option>
							</select>
						</div>
						<div class="form-group col-md-4">
							<label for="cash_on_delivery" class="control-label">Suma ramburs</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<input type="text"  name="cash_on_delivery" id="cash_on_delivery" class="form-control"/>
						</div>
					</div>
				    
					<div class="row col-md-12">
						<div class="form-group col-md-6">
							<label for="special_conditions" class="control-label">Conditii speciale</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<select name="special_conditions" id="special_conditions" class="form-control">
								<option value="">selectati</option>
								<option value="SAT">Livrare sambata</option>
							</select>
						</div>
						<div class="form-group col-md-6">
							<label for="special_rdoc" class="control-label"></label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<div class="form-groups">
								<label><input type="checkbox" value="RDOC" name="special_rdoc" id="special_rdoc"> retur documente </label>
							</div>
						</div>
					</div>
				    
					<div class="rows col-md-12">
						<div class="form-group">
							<label for="observations" class="control-label">Observatii livrare</label>
							<i class="fa fa-warning tooltips error"	data-original-title=""></i>
							<textarea name="observations" id="observations" class="form-control"></textarea>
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
