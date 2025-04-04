<?php

include_once 'config.php';
include_once 'functions.php';


class Curier {
    
    private $fan;
    // Array cu credentialele expeditorilor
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
    
   
    
    // Constructor pentru initializarea clasei
    public function __construct() {
        // Constructor poate fi folosit pentru alte inițializări, dacă este cazul
    }
    
    // Metoda pentru autentificare
    public function auth($company) {
        //echo $company;
        // Verifică dacă expeditorul există
        if (!isset($this->companyCredentials[$company])) {
            throw new Exception("Companie invalidă: " . $company);
        }
        
        $creds = $this->companyCredentials[$company];
        $tokenFile = './token_fancurier_' . md5($company) . '.txt';
        
        // Șterge tokenul dacă a expirat (tokenul expira după 12 ore)
        if (is_file($tokenFile) && (filemtime($tokenFile) < time() - 43000)) {
            unlink($tokenFile);
        }
        
        // Obține tokenul din fișier dacă există
        $token = is_file($tokenFile) ? file_get_contents($tokenFile) : '';
        
        // Initializează instanța Fancourier
        $this->fan = new Fancourier\Fancourier(
            $creds['clientId'],
            $creds['username'],
            $creds['password'],
            $token
            );
        
        $this->fan->setVerify(false, false); // Dezactivează verificarea SSL
        
        // Obține un token nou dacă nu există unul salvat
        if (empty($token)) {
            $token = $this->fan->getToken(false);
            if ($token) {
                file_put_contents($tokenFile, $token); // Salvează tokenul în fișier
            } else {
                throw new Exception("Nu s-a putut obține tokenul: " . $this->fan->getTokenMessage());
            }
        }
        
        return $token;
    }
    
    // Metodă pentru generarea unui AWB
    public function generareAWB($params) {
        $company = $params['company'];
        // Autentifică utilizatorul
        $token = $this->auth($company);
        
        // Construiește cererea pentru AWB
        $awbData = array(
            'sender' => $senderData,
            'receiver' => $receiverData,
            'parcel' => $parcelData,
            'token' => $token
        );
        
        // Trimite cererea la API-ul Fancurier pentru generarea AWB-ului
        // Exemplu de utilizare cURL pentru generarea AWB-ului
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.fancourier.ro/generate_awb'); // URL API Fancurier
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($awbData));
        
        // Execută cererea cURL
        $response = curl_exec($ch);
        if(curl_errno($ch)) {
            throw new Exception('cURL error: ' . curl_error($ch));
        }
        curl_close($ch);
        
        // Decodifică răspunsul de la API
        $responseData = json_decode($response, true);
        
        if (isset($responseData['awb_number'])) {
            // Returnează AWB-ul generat
            return $responseData['awb_number'];
        } else {
            throw new Exception('Eroare generare AWB: ' . $responseData['message']);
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
							<label for="company" class="control-label">Expeditor</label>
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
}


class Curier_old{
    
    /**
     * Name of the temporary CSV file.
     *
     * @var string
     */
    private $tmpfname;
    
    /**
     * The csv file.
     *
     * @var file
     */
    private $csv;
    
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

    
   /*
    'FAN_USER', 'clienttest');
    'FAN_PASS', 'testing');
	'FAN_CLIENTID', '7032158');
    */
		
	
	/**
	 * Constructor...
	 */
    function __construct() {
        /*
        $this->api_url = 'http://www.selfawb.ro/';
        $this->Curl = curl_init();
        curl_setopt($this->Curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($this->Curl, CURLOPT_CONNECTTIMEOUT, 500);
        curl_setopt($this->Curl, CURLOPT_TIMEOUT, 500);
		*/
	}
	
	/*
	function getOptions($option){
	    
	    switch ($option) {
	        case 'observatii':
	            $ch = curl_init('https://www.selfawb.ro/export_observatii_integrat.php');
	            break;
	        case 'servicii':
	            $ch = curl_init('https://www.selfawb.ro/export_servicii_integrat.php');
	            break;	
	        case 'erori':
	            $ch = curl_init('https://www.selfawb.ro/export_lista_erori_imp_awb_integrat.php');
	            break;
	    }
	    
	    
	    curl_setopt($ch, CURLOPT_POST, 1);	    
	    curl_setopt($ch, CURLOPT_HTTPHEADER,array('Content-Type: multipart/form-data'));	    
	    //curl_setopt($ch, CURLOPT_POSTFIELDS, array('username'=>'mariusi','client_id'=>'7024738','user_pass' => 'pwd^test$123' ));	    
	    curl_setopt($ch, CURLOPT_POSTFIELDS, array('username'=>$FAN_USER,'client_id'=>$FAN_CLIENTID,'user_pass'=>$FAN_PASS));
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);	    
	    curl_setopt($ch,CURLOPT_FAILONERROR,true);	    
	    $postResult = curl_exec($ch);   
	    
	    curl_close($ch);
	    
	    print "<br><br>$postResult"; 
	}
	*/

	function generareAWB_getoptions($param){
	    $company = $param['company'];
	    if (!isset($this->companyCredentials[$company])) {
	        throw new Exception("Invalid company specified");
	    }
	    
	    $creds = $this->companyCredentials[$company];
	    
	    $FAN_CLIENTID = $creds['clientId'];
	    $FAN_USER = $creds['username'];
	    $FAN_PASS = $creds['password'];
	    //echo FAN_PASS;
	    // creez fisierul in memorie
	    //$this->tmpfname = tempnam("/tmp", "FanCourier");
	    
	    $this->csv = fopen('D:\modelfile1.csv', 'w');
	    fputcsv($this->csv, $this->getHeader(), ',', chr(0));
	    fputcsv($this->csv, $param, ',', '"');
	    
	    //exit();
	    if (function_exists('curl_file_create')) { // php 5.5+
	        $cFile = curl_file_create('D:\modelfile1.csv');
	    } else { //
	        $cFile = '@' . realpath('D:\modelfile1.csv');
	    }
	    
	    $ch = curl_init('https://www.selfawb.ro/export_observatii_integrat.php');
	    curl_setopt($ch, CURLOPT_POST, 1);
	    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: multipart/form-data'));
	    curl_setopt($ch, CURLOPT_POSTFIELDS, array('username'=>$FAN_USER,'client_id'=>$FAN_CLIENTID,'user_pass'=>$FAN_PASS));
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	    curl_setopt($ch, CURLOPT_FAILONERROR, false);
	    $postResult = curl_exec($ch);
	    $info = curl_getinfo($ch);
	    $error = curl_error($ch);
	    curl_close($ch);
	    fclose($this->csv);
	    print "<br><br>$postResult";
	    print_r($error);
	    return explode(',', $postResult);
	    
	}
	
	function generareAWB($param){
	    $company = $param['company'];
	    if (!isset($this->companyCredentials[$company])) {
	        throw new Exception("Invalid company specified");
	    }
	    
	    $creds = $this->companyCredentials[$company];
	    
	    $FAN_CLIENTID = $creds['clientId'];
	    $FAN_USER = $creds['username'];
	    $FAN_PASS = $creds['password'];
	    //echo FAN_PASS;	       
	    // creez fisierul in memorie
	    //$this->tmpfname = tempnam("/tmp", "FanCourier");
	    
	    $this->csv = fopen('D:\modelfile1.csv', 'w');
	    fputcsv($this->csv, $this->getHeader(), ',', '"');
	    fputcsv($this->csv, $param, ',', '"');
	    

	    if (function_exists('curl_file_create')) { // php 5.5+
	        $cFile = curl_file_create('D:\modelfile1.csv');
	    } else { //
	        $cFile = '@' . realpath('D:\modelfile1.csv');
	    }

    	$ch = curl_init('https://www.selfawb.ro/import_awb_integrat.php');	
    	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    	curl_setopt($ch, CURLOPT_POST, 1);	
    	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: multipart/form-data'));	
    	curl_setopt($ch, CURLOPT_POSTFIELDS, array('fisier'=>$cFile,'username'=>$FAN_USER,'client_id'=>$FAN_CLIENTID,'user_pass'=>$FAN_PASS));
    	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);	
    	curl_setopt($ch, CURLOPT_FAILONERROR, false);	
    	$postResult = curl_exec($ch);	
    	//$info = curl_getinfo($ch);
    	//$error = curl_error($ch);
    	curl_close($ch);	
    	fclose($this->csv);
    	print "<br><br>$postResult"; 
    	print_r($error); 
    	return explode(',', $postResult);
	
	}
	
	function downloadAWBHtml($awb){	   
	    $company = $param['company'];
	    if (!isset($this->companyCredentials[$company])) {
	        throw new Exception("Invalid company specified");
	    }
	    
	    $creds = $this->companyCredentials[$company];
	    
	    $FAN_CLIENTID = $creds['clientId'];
	    $FAN_USER = $creds['username'];
	    $FAN_PASS = $creds['password'];
	    
	    $ch = curl_init('https://www.selfawb.ro/view_awb_integrat.php');
	    curl_setopt($ch, CURLOPT_POST, 1);
	    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: multipart/form-data'));
	    curl_setopt($ch, CURLOPT_POSTFIELDS, array('nr'=>$awb,'username'=>$FAN_USER,'client_id'=>$FAN_CLIENTID,'user_pass'=>$FAN_PASS));
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	    curl_setopt($ch, CURLOPT_FAILONERROR, true);
	    $postResult = curl_exec($ch);
	    curl_close($ch);
	    //print "<br><br>$postResult";
	    //return chunk_split(base64_encode(file_get_contents('YOUR PDF FILE'))) //for pdf
	    return $postResult;
	}
	
	function downloadAWBPdf($awb){
	    $company = $param['company'];
	    if (!isset($this->companyCredentials[$company])) {
	        throw new Exception("Invalid company specified");
	    }
	    
	    $creds = $this->companyCredentials[$company];
	    
	    $FAN_CLIENTID = $creds['clientId'];
	    $FAN_USER = $creds['username'];
	    $FAN_PASS = $creds['password'];
	    
	    $ch = curl_init('https://www.selfawb.ro/view_awb_integrat_pdf.php');
	    curl_setopt($ch, CURLOPT_POST, 1);
	    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: multipart/form-data'));
	    curl_setopt($ch, CURLOPT_POSTFIELDS, array('nr'=>$awb,'username'=>$FAN_USER,'client_id'=>$FAN_CLIENTID,'user_pass'=>$FAN_PASS));
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	    curl_setopt($ch, CURLOPT_FAILONERROR, true);
	    $postResult = curl_exec($ch);
	    curl_close($ch);
	    //print "<br><br>$postResult";
	    return chunk_split(base64_encode($postResult)); //for pdf
	    //return $postResult;
	}
	
	function generateDownloadLink($awb){
	    $company = $param['company'];
	    if (!isset($this->companyCredentials[$company])) {
	        throw new Exception("Invalid company specified");
	    }
	    
	    $creds = $this->companyCredentials[$company];
	    
	    $FAN_CLIENTID = $creds['clientId'];
	    $FAN_USER = $creds['username'];
	    $FAN_PASS = $creds['password'];
	    
	    $url = 'https://www.selfawb.ro/view_awb_integrat.php?nr=' . $awb . '&username='.$FAN_USER.'&client_id='.$FAN_CLIENTID.'&user_pass='.$FAN_PASS;
	    return $url;
	}
	
	function createFile() {
	    $this->tmpfname = tempnam("/tmp", "FanCourier");
	    $this->csv = fopen($this->tmpfname, 'a');
	    fputcsv($this->csv, $this->getHeader(), ',', chr(0));
	    
	    fputcsv($this->csv, $item->getItem(), ',', chr(0));
	}
	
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
		
	
	function renderAWBFancurier(){	    
	    $awb = '
				<form role="form" method="post" action="" id="AwbForm" name="AwbForm" class="form form-group-sm" autocomplete="off">
				<div class="form-body">
				<div class="row">
					<input type="text" name="awb_id" id="awb_id" class="full-width hidden" />
                    <input type="text" name="awbNo" id="awbNo" class="full-width hidden" />

                    <div class="row col-md-12">
						<div class="form-group col-md-6">
							<label for="company" class="control-label">Expeditor</label>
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

	/*
	$short = array('AB','AR','AG','BC','BH','BN','BT','BR','BV','B','BZ','CL','CS','CJ','CT','CV','DB','DJ','GL','GR','GJ','HG','HD','IL','IS','IF','MM','MH','MS','NT','OT','PH','SJ','SM','SB','SV','TR','TM','TL','VL','VS','VN');
	$long = array('Alba','Arad','Arges','Bacau','Bihor','Bistrita-Nasaud','Botosani','Braila','Brasov','Bucuresti','Buzau','Calarasi','Caras-Severin',
	    'Cluj','Constanta','Covasna','Dambovita','Dolj','Galati','Giurgiu','Gorj','Harghita','Hunedoara','Ialomita','Iasi','Ilfov','Maramures',
	    'Mehedinti','Mures','Neamt','Olt','Prahova','Salaj','Satu Mare','Sibiu','Suceava','Teleorman','Timis','Tulcea','Valcea',
	    'Vaslui','Vrancea');
	*/
	
	
        
}
