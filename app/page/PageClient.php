<?php
/**
 * page patient. the main page
 */
class PageClient extends PageBase implements PageModel{


	public $pname = 'client';
	
	
	public $permName = 'PERM_CLIENT';


	public function getCss(){
		return array(
			//'assets/rateit/rateit',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}


	public function getJs(){
		return array(
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			'js/page/frm/editClient',
			'js/page/frm/editAdresa',	
			'js/page/frm/setariClient_clienti'
		);
	}


	function render ( $registry ){
		parent::render($registry);
		$this->pageData();
		parent::displayPage();
	}


	/**
	 * Data for this page !
	 **/
	public function pageData(){
		$this->securityRedirect('login');
		$this->PageAccess();
		parent::pageData();	
		
		//$this->updateToSaga_altele();
		//$this->updateToSaga();
		//$this->updateLatLong();
	}
	
	
	protected function updateToSaga(){
	    
	    $sel_SAGA = "SELECT * FROM clienti";// WHERE tel = ''";
	    $saga = new Saga(SAGA_HOST1);
	    $sp = $saga->getSaga($sel_SAGA, false);
	    $i = 0;
	    
	    //print_r($sp);
	    //echo count( (array)$sp );
	    if( count( (array)$sp ) > 1 ){
	        //echo "are";
	        foreach($sp as $p){
	            //verific daca nr de tel e mobil
	            //echo $p->cod;
	            if (formatPhone($p->tel, "INT", "RO" )['mobile'] != 1){
	                $i++;
	                
	                DboClienti::strictFields(true);
	                $cl = DboClienti::finder('telefonM')->findByextID($p->cod);
	                //print_r($cl);
	                //echo $cl->telefonM;
	                //echo formatPhone1($cl->telefonM, "NAT", "RO" )['mobile'];
	                
	                if($cl && formatPhone($cl->telefonM, "NAT", "RO" )['mobile'] == 1 ){
	                    $tel = formatPhone($cl->telefonM, "NAT", "RO" )['number'];
	                    //echo $cl->clientid . ", " . $tel . ", " . $p->cod . "<br>";
	                    
	                    $sql = "UPDATE clienti SET tel = '" . $tel . "' WHERE cod = '" . $p->cod . "'";
	                    $saga1 = new Saga(SAGA_HOST1);
	                    $sp = $saga1->setSaga($sql, false);
	                }
	            }
	        }
	    }
	    echo $i;
	}
	
	
	protected function updateToSaga_altele(){
	    
	    $sel_SAGA = "SELECT * FROM clienti";// WHERE tel = ''";
	    $saga = new Saga(SAGA_SERVICE);
	    $sp = $saga->getSaga($sel_SAGA, false);
	    $i = 0;

	    if( count( (array)$sp ) > 1 ){
	        //echo "are";
	        foreach($sp as $p){
	            //verific daca nr de tel e mobil
	            //echo $p->cod;
	            if (formatPhone($p->tel, "INT", "RO" )['mobile'] != 1){
	                $i++;
	                
	                DboClienti::strictFields(true);
	                $cl = DboClienti::finder('telefonM')->findBycif($p->cod_fiscal);
	                //print_r($cl);
	                //echo $cl->telefonM;
	                //echo formatPhone1($cl->telefonM, "NAT", "RO" )['mobile'];
	                
	                if($cl && formatPhone($cl->telefonM, "NAT", "RO" )['mobile'] == 1 ){
	                    $tel = formatPhone($cl->telefonM, "NAT", "RO" )['number'];
	                    echo $cl->clientid . ", " . $tel . ", " . $p->cod . "<br>";
	                    
	                    $sql = "UPDATE clienti SET tel = '" . $tel . "' WHERE cod = '" . $p->cod . "'";
	                    $saga1 = new Saga(SAGA_SERVICE);
	                    //$sp = $saga1->setSaga($sql, false);
	                }
	            }
	        }
	    }
	    echo $i;
	}
	
	
	protected function updateSaga(){
	    $sel_SAGA = "UPDATE clienti SET tel = '123456789' WHERE cod = '00003'";
	    $saga = new Saga(SAGA_HOST1);
	    $sp = $saga->setSaga($sel_SAGA);
	}
	
	/*
	protected function getCompany(){
		$cif = ($this->getPost('cif'));
		$denumire = ($this->getPost('denumire'));
		
		if () {
			$data = array(
					'cif' => $response->cif,
					'numar_reg_com' => $response->numar_reg_com,
					'denumire' => $response->denumire,
					'adresa' => $adresa[0],
					'cod_postal' => $response->cod_postal,
					'judet' => $response->judet,
					'localitate' => $last,
					'tva' =>$tva,
			);
			$this->response['err'] = FALSE;
			$this->response['data'] = $data;
		}
		else {
	
			$this->response['err'] = TRUE;
		}

	
		return json_encode($this->response);
	}
	*/
	public function updateLatLong(){
		
		DboClienti::strictFields(true);
		$sql = "SELECT adresaid, adresa1, localitate FROM adrese WHERE gps = '0,0' AND isActive = 1";
		$fp = DboClienti::finder()->findAllBySql($sql);
		
		if( count( $fp ) > 1 ){
			foreach($fp as $p){
			    
			    $locatie = $this->getLatLong($address);
			    $gps = $locatie['gps'];
			    $codpost = $locatie['codpost'];
				
				$address = $p->adresa1 . $p->localitate;				
				$adresaid = $p->adresaid;				

				$sql1 = "UPDATE adrese SET gps = '" . $gps . "', codpost = '" . $codpost . "' WHERE adresaid = '" . $adresaid . "'";
				
				echo $sql1 . "<br>";
				
				//$adr = DboAdrese::finder()->findBySql($sql1);
		
			}
			//$sql = rtrim($sql,", ") . ";";
			//$fp = DboClienti::finder()->findBySql($sql);
		};
		
	}
	
	
	protected function importClientiSaga(){		
		
		//$this->operationPerm(PERM_CLIENT, 'C');	
		DboClienti::strictFields(true);
		$sql = "SELECT MAX(CAST(extID AS UNSIGNED)) AS max_saga FROM clienti WHERE isActive = 1";
		$fp = DboClienti::finder()->findBySql($sql);
		//echo $fp->max_saga;
		$max_saga = $fp->max_saga;
		$max_saga = str_pad($max_saga, 5, '0', STR_PAD_LEFT);
		//echo $max_saga;
		//exit;
	
	
		$sel_SAGA = "SELECT * FROM clienti WHERE cod > '".$max_saga."' ORDER BY cod asc ";
		$saga = new Saga(SAGA_HOST1);
		$sp = $saga->getSaga($sel_SAGA, false);
	
		$a = new DboArticole();
		$lk = $a->link;
		//echo real_escape_string_deep('ceva');
		//$ceva = mysqli_real_escape_string($lk, $p->cod);
		//echo $ceva;
	
		if( count( (array)$sp ) > 1 ){
		        
			foreach($sp as $p){
				$cl = new DboClienti();
				$adr = new DboAdrese();		
				
				$locatie = $this->getLatLong($p->adresa);
				$gps = $locatie['gps'];
				$codpost = $locatie['codpost'];
				
				$cl->extID = $p->cod;
				$cl->nume = cleanText($p->denumire);
				$cl->cif = $p->cod_fiscal;
				$cl->regcom = $p->reg_com;
				$cl->banca = $p->banca;
				$cl->cont = $p->cont_banca;
				$cl->telefonM = $p->tel;
				$cl->email = $p->email;
				$cl->reprezentant = '-';
				$cl->save();
				$clientid = $cl->clientid;
				
				$adr->clientid = $clientid;
				$adr->sediu = 1;
				$adr->adresa1 = cleanText($p->adresa);
				$adr->judet = $p->judet;
				$adr->gps = $gps; 
				$adr->codpost = $codpost; 
				$adr->save();
				
			}
			//$sql = rtrim($sql,", ") . ";";
			//$fp = DboClienti::finder()->findBySql($sql);		
		};	
	
		$this->response['err'] = FALSE;
		$this->response['import_count'] = count($sp);
		return json_encode($this->response);	
	}
	
	
		
	protected function getClientDetails($session = false){		
		$clientid = ($this->getPost('clientid'));
		if ($clientid != null) {
			DboClienti::strictFields(true);
			$str_sql = "SELECT c.*, a.*				
			 FROM clienti c, adrese a WHERE c.clientid = '" . $clientid . "' 
			 AND a.clientid = c.clientid AND a.sediu = 1 AND c.isActive = 1";		
			$pac = DboClienti::finder()->findBySQL($str_sql);
			//print_r($pac);
			$this->response['err'] = FALSE;
			$this->response['success'] = TRUE;
			$this->response['rows'] = cleanText($pac);
		}
		else {
			$this->response['success'] = FALSE;
		}
		return json_encode($this->response);
	}
	
	
	protected function getOpenApi($cif){
		//$cif = ($this->getPost('cif'));
		
		$ch = curl_init();
		if (OPENAPI_PROD == 0){
			curl_setopt($ch, CURLOPT_URL, "https://private-anon-56fcb2e069-openapiro.apiary-mock.com/api/companies/33191489");
		}
		else {
			curl_setopt($ch, CURLOPT_URL, "https://api.openapi.ro/api/companies/" . $cif);
		}
		
		curl_setopt($ch, CURLOPT_PORT , 443);
		curl_setopt($ch, CURLOPT_TIMEOUT, 400);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);//
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		//curl_setopt ($ch, CURLOPT_PORT , 81);
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('x-api-key: ' . OPENAPI_KEY));
		$resp = curl_exec($ch);

		$response = json_decode($resp);
		$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	
		print_r($response);
		
		if ($status == 200){
			$address = explode(', ', $response->adresa);
			$last = array_pop($address);
			$adresa = array(implode(', ', $address), $last);
			$tva = (is_null($response->tva)) ? 0 : 1;
				
			$data = array(
					'cif' => $response->cif,
					'numar_reg_com' => $response->numar_reg_com,
					'denumire' => $response->denumire,
					'adresa' => $adresa[0],
					'cod_postal' => $response->cod_postal,
					'judet' => $response->judet,
					'localitate' => $last,
					'tva' =>$tva,
			);
			$this->response['err'] = FALSE;
			$this->response['data'] = $data;
		}
		else {
			$this->response['err'] = TRUE;
		}
		curl_close($ch);
		
		return $this->response;
	}
	
	protected function getCompanyOpenApi(){
		
		$cif = ($this->getPost('cif'));		
		//$comp = $this->getOpenApi($cif);
		//print_r($comp);
		
		DboClienti::strictFields(true);
		$str_sql = "SELECT c.*, a.*				
			 		FROM clienti c, adrese a WHERE c.cif LIKE '%" . $cif . "' 
			 		AND a.clientid = c.clientid AND a.sediu = 1 AND c.isActive = 1";	
		//print_r($str_sql);
		$cli = DboClienti::finder()->findBySQL($str_sql);
		//print_r($cli);		
		
		if ($cli) {
			$tva = (strpos($cli->cif, 'RO') !== false) ? 1 : 0;
			$data = array(
					'clientid' => $cli->clientid,
					'cif' => $cli->cif,
					'numar_reg_com' => $cli->regcom,
			         'denumire' => cleanText($cli->nume),
					'adresa' => $cli->adresa1,
					'cod_postal' => $cli->codpost,
					'judet' => $cli->judet,
					'localitate' => $cli->localitate,
					'tva' => $tva,
			);
			//print_r($data);
			$this->response['err'] = FALSE;
			$this->response['data'] = $data;
			return json_encode($this->response);
			//exit;
		}
		else {				
			//print_r($this->getOpenApi($cif));
			$this->response = $this->getOpenApi($cif);			
			return json_encode($this->response);
		}

	}
	
	
	protected function getAdresaDetails(){
		$adresaid = ($this->getPost('adresaid'));
		if ($adresaid != null) {
			DboAdrese::strictFields(true);
			$sql = "SELECT * FROM adrese WHERE adresaid = '" . $adresaid . "' AND isActive = 1";
			//$adr = DboAdrese::finder()->findByadresaid($adresaid);
			$adr = DboAdrese::finder()->findBySql($sql);
			
			if(count($adr) > 0){
			    $codpost = $adr->codpost;
			    if($codpost == ''){
			        //actualizez codul postal
			        // compun adresa de ex: Strada Moților 1, Cluj-Napoca, Romania		
			        $adresa_locatie = $adr->adresa1 . ',' . $adr->localitate . ',jud.' . convertJudet($adr->judet,'long');
			        $location = $this->getLatLong($adresa_locatie);			        		        
			        $codpostal = $location['codpost'];
			        //echo $codpostal;
			        $adr->codpost = $codpostal;
			    }
			}
			//print_r($adr);
			$this->response['err'] = FALSE;
			$this->response['success'] = TRUE;
			$this->response['rows'] = $adr;
		}
		else {
			$this->response['success'] = FALSE;
		}
		return json_encode($this->response);
	}
	
	
	protected function deleteAdresa(){
	    $adresaid = ($this->getPost('adresaid'));
	    if ($adresaid != null) {
	        DboAdrese::strictFields(true);
	        $sql = "UPDATE adrese SET isActive = 0 WHERE adresaid = '" . $adresaid . "'";
	        $adr = DboAdrese::finder()->findBySql($sql);
	        
	        $this->response['err'] = FALSE;
	        $this->response['success'] = TRUE;
	        $this->response['rows'] = $adr;
	    }
	    else {
	        $this->response['success'] = FALSE;
	    }
	    return json_encode($this->response);
	}
	
			
	
	protected function saveClient(){
		$nume = $this->getPost('cli_nume');
		$firma = $this->getPost('cli_pj');
		$reprezentant = $this->getPost('cli_reprezentant');		
		
		DboClienti::strictFields(false);
		if($this->getPost("cli_clientid")) {
			$this->operationPerm(PERM_CLIENT, 'U');
			$pac = DboClienti::finder()->findByclientid($this->getPost("cli_clientid"));
			$adr = DboAdrese::finder()->findByclientid($this->getPost("cli_clientid"));
		}
		else {
			$this->operationPerm(PERM_CLIENT, 'C');
			$pac = new DboClienti();
			$adr = new DboAdrese();
		}
		
		
		$valid_fields = array('cli_nume', 'cli_adresa1', 'cli_localitate', 'cli_judet', 'cli_telefon', 'cli_cif');//, 'cli_reprezentant_id'
		if ($firma == 1) array_push($valid_fields, array('cli_reprezentant', 'cli_cif')) ;
		
		$this->valid->filled_out($valid_fields);
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		if ($this->getPost('email')){
			$this->valid->valid_email('cli_email');
			if(!$this->valid->isValid()){
				$this->response['err'] = TRUE;
				$this->response['msg'] = "Email invalid. Va rugam corectati adresa de email!";
				$this->response['errFields'] = array_unique($this->valid->getErrFields());
				return json_encode($this->response);
			}
		}
		
		if ($firma == 0){
			/*
			$this->valid->valid_CNP('cli_cif');
			if(!$this->valid->isValid()){
				$this->response['err'] = TRUE;
				$this->response['msg'] = "CNP incorect. Va rugam corectati!";
				$this->response['errFields'][] = 'cli_cif';
				return json_encode($this->response);
			}
			*/
			$reprezentant = $this->getPost('cli_nume');
		}		
		
		if($this->getPost('cli_gps') == '' || $this->getPost('cli_codpost') == ''){		    
		    $adresa_locatie = $this->getPost('cli_adresa1') . ',' . $this->getPost('cli_localitate'). ',jud.' . convertJudet($this->getPost('cli_judet'),'long');
    		$locatie = $this->getLatLong($adresa_locatie);
		    //echo $adresa_locatie;
    		//print_r($locatie);
    		$gps = (!$this->getPost('cli_gps')) ? $this->getPost('cli_gps') : $locatie['gps'];
    		$codpost = ($this->getPost('cli_codpost') != '') ? $this->getPost('cli_codpost') : $locatie['codpost'];
		}
		
		$pac->nume = strtoupper(stripslashes($this->getPost('cli_nume')));// strtoupper($this->getPost('cli_nume'));
		$pac->cif = $this->getPost('cli_cif');
		$pac->regcom = $this->getPost('cli_regcom');
		$pac->caen_cod = $this->getPost('cli_caen_cod');
		$pac->caen_desc = $this->getPost('cli_caen_desc');
		$pac->banca = $this->getPost('cli_banca');
		$pac->cont = $this->getPost('cli_cont');
		$pac->telefonF = $this->getPost('cli_telefonF');
		$pac->telefonM = $this->getPost('cli_telefonM');
		$pac->email = $this->getPost('cli_email');
		$pac->reprezentant = $this->getPost('cli_reprezentant');
		$pac->reprezentant_id = $this->getPost('cli_reprezentant_id');		
		//$pac->pj = $this->getPost('cli_pj');
		//$pac->tipclient = $this->getPost('cli_tipclient');
		$pac->tip = $this->getPost('cli_tip');
		$pac->rate = $this->getPost('cli_rate');
		$pac->contacte = $this->getPost('cli_contacte');
		$pac->observatii = $this->getPost('cli_observatii');
		$pac->save();	

		$clientid = $pac->clientid;
		
		//adresa
		$adr->clientid = $clientid;
		$adr->sediu = 1;//$this->getPost('sediu');
		//$adr->urban = $this->getPost('cli_urban');//$this->getPost('sediu');
		$adr->adresa1 = $this->getPost('cli_adresa1');
		$adr->adresa2 = $this->getPost('cli_adresa2');
		$adr->localitate = $this->getPost('cli_localitate');
		$adr->judet = $this->getPost('cli_judet');//ucwords(strtolower(stripDiacritics($this->getPost('cli_judet'))));//$this->getPost('cli_judet');
		$adr->codpost = $this->getPost('cli_codpost');
		$adr->telefon = $this->getPost('cli_telefon');
		$adr->codpost = $codpost;
		$adr->gps = $gps;
		$adr->distanta = 1;//$this->getPost('cli_distanta');
		$adr->save();

		$adresaid = $adr->adresaid;
		
		$abonamentName = "";
	
		//DboCategory_value::strictFields(true);
		//$a = DboCategory_value::finder()->findBycatID($pac->abonament);
		//$abonament = (!empty($a)) ? $a->catName : "";		

		$pr = new RepClient();
		$pr->ClientID = $pac->clientid;
		//$pr->AngajatID = //$pac->angajatid;
		$pr->NumeClient = $pac->nume;
		$pr->save();
		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['clientid'] = $pac->clientid;
		$this->response['adresaid'] = $adr->adresaid;
		$this->response['gps'] = $adr->gps;
		$this->response['codpost'] = $adr->codpost;
		//$this->response['pacientname'] = $pac->nume;
		return json_encode($this->response);
	}
	
	
	
	protected function saveAdresa(){
	    
		$this->valid->filled_out(array('ad_adresa1', 'ad_localitate', 'ad_judet'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		if($this->getPost('ad_gps') == '' || $this->getPost('ad_codpost') == ''){
		    $adresa_locatie = $this->getPost('ad_adresa1') . ',' . $this->getPost('ad_localitate'). ',jud.' . convertJudet($this->getPost('ad_judet'),'long');
		    $locatie = $this->getLatLong($adresa_locatie);
		    //print_r($locatie);
		    $gps = ($this->getPost('ad_gps') !== '') ? $this->getPost('ad_gps') : $locatie['gps'];
		    $codpost = ($this->getPost('ad_codpost') !== '') ? $this->getPost('ad_codpost') : $locatie['codpost'];
		}
				
		DboAdrese::strictFields(false);
		if($this->getPost("ad_adresaid")) {
			$adr = DboAdrese::finder()->findByadresaid($this->getPost("ad_adresaid"));
		}
		else {
			$adr = new DboAdrese();
		}

		$sediu = ($this->getPost('ad_sediu')) ? 1 : 0;
		
		//adresa
		$adr->clientid = $this->getPost('ad_clientid');
		$adr->sediu = $sediu;//$this->getPost('ad_sediu');
		//$adr->urban = $this->getPost('ad_urban');
		$adr->adresa1 = $this->getPost('ad_adresa1');
		$adr->adresa2 = $this->getPost('ad_adresa2');
		$adr->localitate = $this->getPost('ad_localitate');
		$adr->judet = $this->getPost('ad_judet');//ucwords(strtolower(stripDiacritics($this->getPost('ad_judet'))));//$this->getPost('ad_judet');//iconv("UTF-8", "ISO-8859-2", $this->getPost('ad_judet'));//
		$adr->codpost = $this->getPost('ad_codpost');
		$adr->telefon = $this->getPost('ad_telefon');
		$adr->codpost = $codpost;//$this->getPost('ad_gps');
		$adr->gps = $gps;//$this->getPost('ad_gps');
		$adr->distanta = 1;//$this->getPost('cli_distanta');
		$adr->save();

		$adresaid = $adr->adresaid;
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['adresaid'] = $adr->adresaid;
		$this->response['gps'] = $adr->gps;
		$this->response['codpost'] = $adr->codpost;

		return json_encode($this->response);
	}
	
	
	
	
	protected function deleteClient()	{
		$this->operationPerm(PERM_CLIENT, 'D');	
		
		DboClienti::strictFields(false);
		$pac = DboClienti::finder()->findByclientid($this->getPost("clientid"));
		$pac->isActive = 0;		
		$pac->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	protected function searchClient(){

		$query = $this->getPost('search_key');//strtoupper($this->getPost('search_key')) ;		
		DboClienti::strictFields(true);

		if(strlen(trim($query))>2){
			//$p = DboClienti::finder(array('clientid' => 'clientid', 'nume' => 'nume' ))->findAll("(nume LIKE '%?%' OR cif LIKE '%?%' OR reprezentant LIKE '%?%') AND isActive=1 ORDER BY nume ASC", $query, $query, $query);			
			/*
			$select = sprintf("SELECT clientid, nume FROM clienti
					WHERE (nume LIKE '%%%s%%' OR cif LIKE '%%%s%%' OR reprezentant LIKE '%%%s%%') 
					AND isActive = 1 ORDER BY nume ASC", $query, $query, $query);
			*/
			$select = "SELECT clientid, nume FROM clienti
					WHERE (nume LIKE '%".$query."%' OR cif LIKE '%".$query."%' OR reprezentant LIKE '%".$query."%') 
					AND isActive = 1 ORDER BY nume ASC";
			
			//DboClienti::strictFields(true);
			$p = DboClienti::finder()->findAllBySql($select);
			//$saga = new Saga(SAGA_HOST1);
			//$sql = "SELECT denumire AS \"nume\", cod AS \"clientid\" FROM clienti WHERE denumire LIKE '".$query."%' ORDER BY denumire ASC";
			//$p = $saga->getSaga($sql);
			
			if (!empty($p)) {
			//if (count($p) > 0) {
				$date = $p;
				$this->response['date'] = $p;
			}
		}

		$this->response['date'] = (!empty($p) && $p) ? $p : null;
		return json_encode($this->response);
	}
	
	
	protected function searchAdresa(){
		$clientid = $this->getPost('clientid');
				
		DboAdrese::strictFields(true);
		$p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 AND isClient=1 ORDER BY sediu DESC, adresa1 ASC", $clientid);			
		
		if (!empty($p)) {
			$this->response['date'] = $p;
			return json_encode($this->response);
		}
	}
	
	
	protected function searchAdresa1(){
		$query = $this->getPost('search_key');
		$clientid = $this->getPost('clientid');	

		$by_client = ($clientid) ? " AND clientid = ?" : "";		
		DboAdrese::strictFields(true);

		if(strlen(trim($query))>0){
			$p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa' ))->findAll("(adresa1 LIKE '%?%' OR localitate LIKE '?%') " . $by_client . " AND isActive=1 ORDER BY adresa1 ASC", $query, $query, $clientid);			
		}
		if (!empty($p)) {
			$this->response['date'] = $p;
			return json_encode($this->response);
		}
	}
	
	
	protected function loadGridClienti(){	

		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	//(isset($_POST['order'][0]['column'])) ? $_POST['order'][0]['column'] : 0;// 
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw

		$sel = "SELECT COUNT(c.clientid) AS total FROM clienti c WHERE c.isActive = 1";
		
	
		DboArticole::strictFields(true);
		$tp = DboArticole::finder()->findBySql($sel);
		$recordsTotal = $tp->total;
		
		//echo $recordsTotal;
		
		$select = "SELECT c.clientid AS clientid, c.nume AS nume, cif, tipclient, reprezentant, telefonM AS telefon,
					a.adresa1 AS adresa, a.localitate AS localitate
					FROM clienti c LEFT JOIN adrese a ON c.clientid = a.clientid 
					WHERE c.isActive = 1 AND a.isclient = 1 AND a.sediu = 1";
		$select = trim(preg_replace('/\s\s+/', ' ', $select));

		if(!empty($_POST['search']['value'])){	

			for($i=0 ; $i<count($_POST['columns']);$i++){
				$column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
				if ($_POST['columns'][$i]['searchable'] == 'true') {
					$where[]="$column like '%".$_POST['search']['value']."%'";
				}
			}
			$where = "HAVING ".implode(" OR " , $where);
	
			$sql = sprintf("%s %s", $select, $where);
			
			//DboClienti::strictFields(true);
			$fp = DboClienti::finder()->findAllBySql($sql);
			$recordsFiltered = count($fp);

			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
			
			DboClienti::strictFields(true);
			$fp = DboClienti::finder()->findAllBySql($sql);
		}

		
		//echo $sql;
		//DboClienti::strictFields(true);
		//$fp = DboClienti::finder()->findAllBySql($sql);
		
		//$recordsFiltered = count($fp);
		$data = array();
		$data = $fp;
		
		//print_r($fp);
		/*
		if( count($fp) > 0 ){
			foreach($fp as $p){
				$data[] = array (						
					'clientid' => $p->clientid,
					'nume' => $p->nume,
					'cif' => $p->cif,
					'adresa' => $p->adresa,
					'localitate' => $p->localitate,
					'reprezentant' => $p->reprezentant,
					'telefon' => $p->telefon, //$p->telefonF . ", " . $p->telefonM,
				);
			}
		};	
		*/
		
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['sql'] = $sql;
		$this->response['recordsTotal'] = intval($recordsTotal);
		$this->response['recordsFiltered'] = intval($recordsFiltered);
		$this->response['data'] = (!empty($data)) ? $data : array();
		return json_encode($this->response);
		//return $this->response;
		
		//return $this->response;
	}
	
	
	protected function loadGridAdrese(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	//(isset($_POST['order'][0]['column'])) ? $_POST['order'][0]['column'] : 0;//
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $clientid = $this->getPost('clientid');		
	    
	    $sel = "SELECT COUNT(a.adresaid) AS total FROM adrese a WHERE a.clientid = '" . $clientid . "' AND a.sediu = 0 AND a.isActive = 1";
	    
	    
	    DboAdrese::strictFields(true);
	    $tp = DboAdrese::finder()->findBySql($sel);
	    $recordsTotal = $tp->total;
	    
	    //echo $recordsTotal;
	    
	    $select = "SELECT * FROM adrese a
					WHERE a.clientid = '" . $clientid . "' AND a.isActive = 1 AND a.clientid > 0"; //AND a.sediu = 0 ;
	    $select = trim(preg_replace('/\s\s+/', ' ', $select));
	    
	    if(!empty($_POST['search']['value'])){
	        
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        $where = "HAVING ".implode(" OR " , $where);
	        
	        $sql = sprintf("%s %s", $select, $where);
	        
	        //DboClienti::strictFields(true);
	        $fp = DboAdrese::finder()->findAllBySql($sql);
	        $recordsFiltered = count($fp);
	        
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	        
	        DboAdrese::strictFields(true);
	        $fp = DboAdrese::finder()->findAllBySql($sql);
	    }
	    //echo $sql;
	    //$recordsFiltered = count($fp);
	    $data = array();
	    $data = $fp;
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = intval($recordsTotal);
	    $this->response['recordsFiltered'] = intval($recordsFiltered);
	    $this->response['data'] = (!empty($data)) ? $data : array();
	    return json_encode($this->response);
	    //return $this->response;
	    
	    //return $this->response;
	}
	
	
	protected function LoadGridLucrari(){		
		
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
		
		$clientid = $this->getPost('clientid');		

		$select = "SELECT COUNT(l.lucrareid) AS total
				FROM lucrari l RIGHT JOIN lucrari_det ld ON l.lucrareid = ld.lucrareid AND ld.isActive = '1'
				WHERE l.clientid = '" . $this->getPost("clientid") . "' AND ld.data IS NOT NULL AND l.isActive = 1 AND ld.isActive";
		
		DboContracte::strictFields(true);
		$fp = DboContracte::finder()->findBySql($select);
		$recordsTotal = $fp->total;
		
		$select = "SELECT l.*, ld.*, ld.valoare AS valoare_det, l.lucrareid AS nrlucrare
				FROM lucrari l RIGHT JOIN lucrari_det ld ON l.lucrareid = ld.lucrareid AND ld.isActive = '1'
				WHERE l.clientid = '" . $this->getPost("clientid") . "' AND ld.data IS NOT NULL AND l.isActive = 1 AND ld.isActive";
		
		
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value'])){
		
			/* WHERE Clause for searching */
			for($i=0 ; $i<count($_POST['columns']);$i++){
				$column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
				if ($_POST['columns'][$i]['searchable'] == 'true') {
					$where[]="$column like '%".$_POST['search']['value']."%'";
				}
			}
			$where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			/* End WHERE */
		
			$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
		
				
			$fp = DboClienti::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
		
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
		
		$fp = DboContracte::finder()->findAllBySql($sql);
		$data = array();
		
		if( count($fp) > 0 ){
			
			$angajat = array();
			DboAngajati::strictFields(true);
			$sql = "SELECT angajatid, nume FROM angajati WHERE isActive=1";
			$an = DboAngajati::finder()->findAllBySql($sql);
			
			for($i=0; $i<count($an); $i++){
				$angajat[$an[$i]->angajatid] = $an[$i]->nume;
			}
			
			foreach($fp as $p){
				
				$nume_angajati = (strtr($p->angajatid, $angajat) != '0') ? strtr($p->angajatid, $angajat) : '';
				$tehnicieni = str_replace(',', ', ', $nume_angajati);
				
				$nrcontract = '';
				if ($p->contractid) $nrcontract = 'C-' . $p->contractid;
				if ($p->solicitareid) $nrcontract = 'S-' . $p->solicitareid;				
				
				$data[] = array (						
						'detaliuid' => $p->detaliuid,
						'contract' => $nrcontract,
						'data' => date('d.m.Y', strtotime($p->data)),
						'nrlucrare' => $p->nrlucrare,
				        'denumire' => cleanText($p->denumire),
						'cant' => $p->cant,
						'pret' => $p->pret,
						'valoare_det' => $p->valoare_det,
						'tehnicieni' => $tehnicieni,
				);
			}
		};
		
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
		return json_encode($this->response);		
	}
	
	
	
	protected function LoadGridSolicitari(){	
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$clientid = $this->getPost('clientid');	
	
		$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND s.status = '0' " : "";
		
		DboSolicitari::strictFields(true);
		$select = "SELECT COUNT(s.solicitareid) AS total
					FROM solicitari s LEFT JOIN lucrari l ON l.solicitareid = s.solicitareid AND l.isActive = 1, adrese a, clienti c
					WHERE s.clientid = '" . $this->getPost("clientid") . "' AND a.adresaid = s.adresaid AND c.clientid = s.clientid " . $finalizate . "AND s.isActive = 1 ";
	
		DboSolicitari::strictFields(true);
		$fp = DboSolicitari::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT s.solicitareid AS solicitareid, l.lucrareid, DATE_FORMAT(s.solData, '%d.%m.%Y %H:%i') AS solData,
				s.deranjament, s.urgenta AS urgenta, s.status AS status, c.nume AS client, s.solicitant, s.tel_solicitant, 
				a.adresa1 AS adresa, a.localitate AS localitate, l.countEvent AS programat, l.remediere AS remediere, s.observatii   
				FROM solicitari s LEFT JOIN lucrari l ON l.solicitareid = s.solicitareid AND l.isActive = 1, adrese a, clienti c 
				WHERE s.clientid = '" . $this->getPost("clientid") . "' AND a.adresaid = s.adresaid AND c.clientid = s.clientid " . $finalizate . "AND s.isActive = 1 ";

	
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value'])){
	
			/* WHERE Clause for searching */
			for($i=0 ; $i<count($_POST['columns']);$i++){
				$column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
				if ($_POST['columns'][$i]['searchable'] == 'true') {
					$where[]="$column like '%".$_POST['search']['value']."%'";
				}
			}
			$where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			/* End WHERE */
	
			$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	
	
			$fp = DboClienti::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
	
		$fp = DboSolicitari::finder()->findAllBySql($sql);
		$data = array();
	
		if( count($fp) > 0 ){			
				
			foreach($fp as $p){

				$programat = ($p->programat != 0) ? '<i class="fa fa-clock-o" style="color:#ed6b75;font-size:16px;"></i>' : '';
				if ($p->status == 1) {
					//finalizat
					$status = '<i class="fa fa-check-circle" style="color:#32c5d2;font-size:16px;"></i>';
				}
				else {
					$status = $programat;
				}
				
				$data[] = array (
					'solicitareid' => $p->solicitareid,
					'status' => $status,
					'solData' => $p->solData,
					'urgenta' => star_rating($p->urgenta),
					'adresa' => $p->adresa,
					'deranjament' => $p->deranjament,
					'solicitant' => $p->solicitant,
					'tel_solicitant' => $p->tel_solicitant,						
					'remediere' => $p->remediere,
					'observatii' => $p->observatii	
				);	
			}
		};	
	
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
		return json_encode($this->response);	
	}
	
	
	
	/*
	 * 
	 * Config client
	 * 
	 */
	protected function LoadGridConfigClient(){
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
		
		$clientid = $this->getPost('clientid');		
		
		DboSetari_client::strictFields(true);
		$select = "SELECT COUNT(setclient_id) AS total FROM setari_client WHERE clientid = '" . $clientid . "' AND isActive = 1 ";
		$fp = DboSetari_client::finder()->findBySql($select);
		$recordsTotal = $fp->total;
		
		$select = "SELECT s.*, a.*, CONCAT(a.adresa1, ' ', a.adresa2) AS adresa, s.observatii AS config_observatii 
				FROM setari_client s, adrese a WHERE s.clientid = '" . $clientid . "' AND s.adresaid = a.adresaid AND s.isActive = 1 ";
		
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value'])){
		
			/* WHERE Clause for searching */
			for($i=0 ; $i<count($_POST['columns']);$i++){
				$column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
				if ($_POST['columns'][$i]['searchable'] == 'true') {
					$where[]="$column like '%".$_POST['search']['value']."%'";
				}
			}
			$where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			/* End WHERE */
		
			$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
		
		
			$fp = DboClienti::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
		
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}		
		
		$fp = DboSetari_client::finder()->findAllBySql($select);
		$data = array();
	
		if (count($fp) > 0) {
			foreach($fp as $p){
				$data[] = array (
						'setclient_id' => $p->setclient_id,
						'localitate' => $p->localitate . ' ' . $p->judet,
						'adresa' => $p->adresa1 . ' ' . $p->adresa2,
						'tip' => $p->tip,
						'model' => $p->model,
						'sn' => $p->sn,
						'ip' => $p->ip,
						'gateway' => $p->gateway,
						'port' => $p->port,
						'user' => $p->user,
						'user_pass' => $p->user_pass,
						'master_pass' => $p->master_pass,
						'config_observatii' => str_replace(array('\r\n','\r','\n'), '<br>', $p->observatii),//$p->observatii,//str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii)//$p[$i]->observatii
				);
			}
		}
		
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
		return json_encode($this->response);

	}
		
	
	
	protected function saveConfigClient(){
		$ErrFields = array();		

		$this->operationPerm(PERM_LUCRARE, 'U');
		
		DboSetari_client::strictFields(false);
		if($this->getPost("setclient_id")) {
			$ev = DboSetari_client::finder()->findBysetclient_id($this->getPost("setclient_id"));	
		}
		else {
			$this->operationPerm(PERM_LUCRARE, 'C');
			$ev = new DboSetari_client();
		}		
		
		if ($this->hasPerm(PERM_LUCRARE, 'C') && $this->hasPerm(PERM_LUCRARE, 'U') ){
			$this->valid->filled_out(array('tip','model'));
			if(!$this->valid->isValid()) $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		}

		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}		
		
		if ($this->hasPerm(PERM_LUCRARE, 'U')){
			$ev->clientid = $this->getPost('clientid');
			$ev->adresaid = $this->getPost('adresaid');
			$ev->tip = $this->getPost('tip');
			$ev->model = $this->getPost('model');
			$ev->sn = $this->getPost('sn');
			$ev->ip = $this->getPost('ip');
			$ev->gateway = $this->getPost('gateway');
			$ev->port = $this->getPost('port');
			$ev->user = $this->getPost('user');
			$ev->user_pass = $this->getPost('user_pass');
			$ev->master_pass = $this->getPost('master_pass');
			$ev->observatii = $this->getPost('config_observatii');
			$ev->isActive = 1;
		}
		$ev->save();	
			
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['setclient_id'] = $ev->setclient_id;		
		return json_encode($this->response);
	}
	
	
	protected function deleteConfigClient(){
		
		$this->operationPerm(PERM_LUCRARE, 'U');
		
		DboSetari_client::strictFields(false);
		$pac =  DboSetari_client::finder()->findBysetclient_id($this->getPost("setclient_id"));

		$pac->isActive = 0;
		$pac->save();		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare a fost stearsa !";
	
		return json_encode($this->response);
	}	
		
	


    // =============================================
    // CRM PROFIL
    // =============================================
    protected function getCrmProfil(){
        $clientid = intval($this->getPost('clientid'));

        RecordClient_crm_profil::strictFields(true);
        $profil = RecordClient_crm_profil::finder()->findAllBySql(
            "SELECT p.*, a.nume AS angajat_nume
             FROM client_crm_profil p
             LEFT JOIN angajati a ON a.angajatid = p.angajat_id
             WHERE p.clientid = " . $clientid
        );

        RecordClient_crm_medici::strictFields(true);
        $medici = RecordClient_crm_medici::finder()->findAllBySql(
            "SELECT * FROM client_crm_medici WHERE clientid = " . $clientid . " ORDER BY medic_id ASC"
        );

        RecordClient_crm_echipamente::strictFields(true);
        $echipamente = RecordClient_crm_echipamente::finder()->findAllBySql(
            "SELECT * FROM client_crm_echipamente WHERE clientid = " . $clientid . " AND isActive = 1 ORDER BY echipament_id ASC"
        );

        RecordClient_crm_vizite::strictFields(true);
        $vizite = RecordClient_crm_vizite::finder()->findAllBySql(
            "SELECT v.*, a.nume AS angajat_nume
             FROM client_crm_vizite v
             LEFT JOIN angajati a ON a.angajatid = v.angajat_id
             WHERE v.clientid = " . $clientid . "
             ORDER BY v.data_vizita DESC
             LIMIT 20"
        );

        $this->response['profil']      = count($profil) > 0 ? $profil[0] : null;
        $this->response['medici']      = $medici;
        $this->response['echipamente'] = $echipamente;
        $this->response['vizite']      = $vizite;
        $this->response['err']         = false;
        return json_encode($this->response);
    }


    protected function saveCrmProfil(){
        $clientid  = intval($this->getPost('clientid'));
        $angajatId = $this->getRep('user', 'UserID');

        if( !$clientid ){
            $this->response['err'] = true;
            $this->response['msg'] = 'Client invalid.';
            return json_encode($this->response);
        }

        $profilData = array(
            'forma_juridica'       => $this->getPost('forma_juridica'),
            'decident_nume'        => $this->getPost('decident_nume'),
            'decident_rol'         => $this->getPost('decident_rol'),
            'decident_telefon'     => $this->getPost('decident_telefon'),
            'decident_email'       => $this->getPost('decident_email'),
            'stil_decizie'         => $this->getPost('stil_decizie'),
            'specializari'         => $this->getPost('specializari'),
            'probleme_generale'    => $this->getPost('probleme_generale'),
            'probleme_echipament'  => $this->getPost('probleme_echipament'),
            'firma_service'        => $this->getPost('firma_service'),
            'contract_mentenanta'  => $this->getPost('contract_mentenanta'),
            'satisfactie_service'  => $this->getPost('satisfactie_service'),
            'viziune'              => $this->getPost('viziune'),
            'locatii_noi'          => $this->getPost('locatii_noi'),
            'nr_locatii'           => intval($this->getPost('nr_locatii')) ?: null,
            'angajeaza_medici'     => $this->getPost('angajeaza_medici'),
            'specialitati_cautate' => $this->getPost('specialitati_cautate'),
            'branduri_importante'  => $this->getPost('branduri_importante'),
            'furnizor_unic'        => $this->getPost('furnizor_unic'),
            'cel_mai_bun_unit'     => $this->getPost('cel_mai_bun_unit'),
            'cel_mai_slab_unit'    => $this->getPost('cel_mai_slab_unit'),
            'ce_enerveaza'         => $this->getPost('ce_enerveaza'),
            'ce_foloseste_zilnic'  => $this->getPost('ce_foloseste_zilnic'),
            'foto_link'            => $this->getPost('foto_link'),
            'lead_status'          => $this->getPost('crm_lead_status'),
            'observatii_agent'     => $this->getPost('observatii_agent'),
        );

        $mediciJson  = $this->getPost('medici_json');
        $echipJson   = $this->getPost('echipamente_json');
        $medici      = $mediciJson  ? json_decode($mediciJson,  true) : array();
        $echipamente = $echipJson   ? json_decode($echipJson,   true) : array();

        $dbo   = new DboClient_crm();
        $crmId = $dbo->saveProfil($clientid, $profilData, $medici, $echipamente, $angajatId);

        $this->response['err']    = false;
        $this->response['crm_id'] = $crmId;
        $this->response['score']  = $dbo->calculeazaScore($profilData, $echipamente);
        return json_encode($this->response);
    }

}