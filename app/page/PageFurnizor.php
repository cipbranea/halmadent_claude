<?php


/**
 * page patient. the main page
 */
class PageFurnizor extends PageBase implements PageModel{


	public $pname = 'furnizor';
	
	
	//public $permName = 'PERM_FURNIZOR';


	public function getCss(){
		return array(
			'js/framework/jquery.ux/browser-support/css/jquery.browser-support',
			'skin/' . SKIN_NAME . '/css/reset',
			//'skin/' . SKIN_NAME . '/css/960',
			'skin/' . SKIN_NAME . '/css/main',
			'skin/' . SKIN_NAME . '/css/jqueryui',
			'skin/' . SKIN_NAME . '/css/flexigrid',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}


	public function getJs(){
		return array(
			'js/framework/jquery.ux/design/html5',
			'js/framework/jquery/jquery-1.7.2.min',
			'js/framework/jquery.ux/ui/js/jquery-ui-1.8.9.custom.min',
			'js/framework/jquery/jquery.form',
			'js/framework/jquery/json',
			'js/framework/jquery.ux/browser-support/jquery.browser-support',
			'js/framework/jquery.ux/design/common',
			'js/framework/jquery.ux/design/standard',
			'js/framework/jquery.ux/design/jquery.tip',
			'js/framework/jquery.ux/design/jquery.hashchange',	
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			'js/page/frm/editFurnizor',
			'js/framework/jquery.ux/flexigrid/js/flexigrid',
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
	}

		
	protected function getClientDetails($session = false){		
		$clientid = ($this->getPost('clientid'));
		if ($clientid != null) {
			DboClienti::strictFields(true);
			$str_sql = "SELECT c.*, a.*				
			 FROM clienti c, adrese a WHERE c.clientid = '" . $clientid . "' 
			 AND a.clientid = c.clientid AND a.sediu = 1 AND c.isActive = 1";		
			$pac = DboClienti::finder()->findBySQL($str_sql);
		
			$this->response['rows'] = $pac;
		}
		else {
			$this->response['success'] = FALSE;
		}
		return json_encode($this->response);
	}	
	
	
	protected function saveFurnizor(){
		$nume = $this->getPost('fur_nume');
		$reprezentant = $this->getPost('fur_reprezentant');		
		
		DboFurnizori::strictFields(false);
		if($this->getPost("fur_furnizorid")) {
			$this->operationPerm(PERM_CLIENT, 'U');
			$pac = DboFurnizori::finder()->findByfurnizorid($this->getPost("fur_furnizorid"));
			$adr = DboAdrese::finder()->findByadresaid($this->getPost("fur_adresaid"));
		}
		else {
			$this->operationPerm(PERM_CLIENT, 'C');
			$pac = new DboFurnizori();
			$adr = new DboAdrese();
		}
		
		
		$valid_fields = array('fur_nume', 'fur_adresa1', 'fur_localitate', 'fur_judet');//, 'cli_reprezentant_id'
		//if ($firma == 1) array_push($valid_fields, array('cli_reprezentant', 'cli_cif')) ;
		
		$this->valid->filled_out($valid_fields);
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		if ($this->getPost('email')){
			$this->valid->valid_email('fur_email');
			if(!$this->valid->isValid()){
				$this->response['err'] = TRUE;
				$this->response['msg'] = "Email invalid. Va rugam corectati adresa de email!";
				$this->response['errFields'] = array_unique($this->valid->getErrFields());
				return json_encode($this->response);
			}
		}
	
		
		//adresa
		$adr->clientid = 0;
		$adr->sediu = 1;
		$adr->urban = 1;
		$adr->adresa1 = $this->getPost('fur_adresa1');
		$adr->adresa2 = $this->getPost('fur_adresa2');
		$adr->localitate = $this->getPost('fur_localitate');
		$adr->judet = ucwords(strtolower(stripDiacritics($this->getPost('fur_judet'))));
		$adr->codpost = $this->getPost('fur_codpost');
		$adr->telefon = $this->getPost('fur_telefon');
		$adr->gps = 1;
		$adr->distanta = 1;
		$adr->save();
		
		$adresaid = $adr->adresaid;
		
		$pac->nume = $this->getPost('fur_nume');
		$pac->adresaid = $adresaid;
		$pac->cif = $this->getPost('fur_cif');
		$pac->regcom = $this->getPost('fur_regcom');
		$pac->banca = $this->getPost('fur_banca');
		$pac->cont = $this->getPost('fur_cont');
		$pac->telefonF = $this->getPost('fur_telefonF');
		$pac->telefonM = $this->getPost('fur_telefonM');
		$pac->email = $this->getPost('fur_email');
		$pac->reprezentant = $reprezentant;//$this->getPost('cli_reprezentant');
		$pac->reprezentant_id = $this->getPost('fur_reprezentant_id');
		$pac->tip = $this->getPost('tip');
		$pac->observatii = $this->getPost('fur_observatii');
		$pac->save();
		
		$furnizorid = $pac->furnizorid;
		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['furnizorid'] = $furnizorid;
		$this->response['fur_adresaid'] = $adresaid;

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
		$adr->urban = $this->getPost('ad_urban');
		$adr->adresa1 = $this->getPost('ad_adresa1');
		$adr->adresa2 = $this->getPost('ad_adresa2');
		$adr->localitate = $this->getPost('ad_localitate');
		$adr->judet = ucwords(strtolower(stripDiacritics($this->getPost('ad_judet'))));//$this->getPost('ad_judet');//iconv("UTF-8", "ISO-8859-2", $this->getPost('ad_judet'));//
		$adr->codpost = $this->getPost('ad_codpost');
		$adr->telefon = $this->getPost('ad_telefon');
		$adr->gps = 1;//$this->getPost('cli_gps');
		$adr->distanta = 1;//$this->getPost('cli_distanta');
		$adr->save();

		$adresaid = $adr->adresaid;
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['adresaid'] = $adr->adresaid;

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

	
	protected function searchFurnizor(){
		$query = $this->getPost('search_key');		
		DboFurnizori::strictFields(true);

		if(strlen(trim($query))>0){
			$p = DboFurnizori::finder(array('furnizorid' => 'furnizorid', 'nume' => 'nume' ))->findAll("(nume LIKE '%?%' OR cif LIKE '%?%') AND isActive=1 ORDER BY nume ASC", $query, $query);			
		}

		if (!empty($p)) {
			$this->response['date'] = $p;
			return json_encode($this->response);
		}
	}
	
	
	protected function searchAdresa(){
		$query = $this->getPost('search_key');
		$furnizorid = $this->getPost('furnizorid');	
		//if ($clientid) $by_client = " AND clientid = ?";

		//$by_client = ($clientid) ? " AND clientid = ?" : "";
		
		$adr = DboFurnizori::finder(array('adresaid'))->findByfurnizorid($furnizorid);
		//echo $adr->adresaid;
		
		DboAdrese::strictFields(true);

		if(!empty($adr)){
			$p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa' ))->findAllByadresaid($adr->adresaid);			
		}

		if (!empty($p)) {
			$this->response['date'] = $p;
			return json_encode($this->response);
		}
	}
	
	
	
}
		
	