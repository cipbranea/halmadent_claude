<?php


/**
 * page patient. the main page
 */
class PageContract extends PageBase implements PageModel{


	public $pname = 'contract';
	
	
	public $permName = 'PERM_CONTRACT';


	public function getCss(){
		return array(
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname),
			//'assets/bootstrap-combobox/css/bootstrap-combobox'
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
			//'assets/bootstrap-combobox/js/bootstrap-combobox'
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
		parent::pageData();	
		$this->securityRedirect('login');
		$this->PageAccess();	
	}
	
	public function getLatLong($address) {
		
		$address = str_replace(' ', '+', $address);
		$url = 'http://maps.googleapis.com/maps/api/geocode/json?address='.$address.'&sensor=false';
	
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$geoloc = curl_exec($ch);
		
		$json = json_decode($geoloc);
		return array($json->results[0]->geometry->location->lat, $json->results[0]->geometry->location->lng);
		
	}
	
	
	protected function searchContract(){
		$query = $this->getPost('search_key');		
		DboCategory_value::strictFields(true);

		if(strlen(trim($query))>0){
			//$p = DboClienti::finder(array('clientid' => 'clientid', 'nume' => 'nume' ))->findAll("(nume LIKE '%?%' OR cif LIKE '%?%') AND isActive=1 ORDER BY nume ASC", $query, $query);
			$sql = "SELECT a.catID, a.catName, a.obs FROM category_value a, category b WHERE b.categoryID = a.categoryID AND catName LIKE '%" . $query . "%' AND b.categoryName = 'contracte' AND a.isActive = 1"; 
			$p = DboCategory_value::finder()->findAllBySql($sql);			
		}

		if (!empty($p)) {
			$this->response['date'] = $p;
			return json_encode($this->response);
		}
	}
	
	
	public function UniqueContract($contract){	

		//$nrcontract = ($contract) ? $contract : $this->getPost("nrcontract");
		//$contract = 'CT 10';
		
		$response = TRUE;
		$p = DboContracte::finder()->findBynrcontract($contract);		

		if ( count($p) > 0 ) {
			$response = FALSE;
			//$this->response['err'] = TRUE;
			//$this->response['msg'] = "Acest numar de contract este deja atribuit";			
		}
		
		//return json_encode($this->response);
		//
		echo $response;
		return $response;
	}

		
	protected function getContractDetails(){
		
		$contractid = ($this->getPost('contractid'));
		DboContracte::strictFields(true);
		$str_sql = "SELECT f.*, 
		DATE_FORMAT(f.data_contract,'%d.%m.%Y') AS data_contract, DATE_FORMAT(f.end_contract,'%d.%m.%Y') AS end_contract, 
		DATE_FORMAT(f.data_garantie,'%d.%m.%Y') AS data_garantie, DATE_FORMAT(f.data_pv,'%d.%m.%Y') AS data_pv, 
		a.adresa1 AS locatie, c.nume AS numeclient
		 FROM contracte f, clienti c, adrese a WHERE f.contractid = '" . $contractid . "' 
		 AND a.adresaid = f.adresaid AND c.clientid = f.clientid";		
		$pac = DboContracte::finder()->findBySQL($str_sql);
		
		DboAdrese::strictFields(true);
		$p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);			
		
		if (!empty($p)) {
			$this->response['date'] = $p;
		}
		
		$this->response['rows']=$pac;
		return json_encode($this->response);
	}
	
	
	
	protected function checkObiect(){
		if ( $this->getPost('obiect') ) {
			$sql = "SELECT a.catID, a.catName, a.obs FROM category_value a, category b WHERE b.categoryID = a.categoryID AND catName = '" . $this->getPost('obiect') . "' AND b.categoryName = 'contracte' AND a.isActive = 1"; 
			$p = DboCategory_value::finder()->findBySql($sql);			
			if (!$p) {
				$this->response['exist'] = false;	
			}
			else{
				$this->response['exist'] = true;
			}
				
		}
		return json_encode($this->response);	
	}
	
	
	
	protected function saveContract(){
		$contractid = $this->getPost('contractid');
		$data = $this->getPost('data_contract');
		//$igp = ($this->getPost('igp')) ? $this->getPost('igp') : 0;
		
		DboContracte::strictFields(false);
		//$cont = ($this->getPost("contractid")) ? DboContracte::finder()->findBycontractid($this->getPost("contractid")) : new DboContracte();
		if ($this->getPost("contractid")) {
			$this->operationPerm(PERM_CONTRACT, 'U');
			$cont = DboContracte::finder()->findBycontractid($this->getPost("contractid"));
		}
		else {
			$this->operationPerm(PERM_CONTRACT, 'C');
			$cont = new DboContracte();
		}
		
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";		

		$this->valid->filled_out(array('data_contract', 'nrcontract', 'end_contract', 'clientid', 'adresaid', 'obiect', 'tipcontract', 'numeclient', 'valoare', 'data_garantie'));
		if(!$this->valid->isValid()) {
			$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
			//$err_msg = "Va rugam completati informatiile obligatorii.";
		}
		
		$this->valid->valid_number(array('valoare', 'avans'));
		if(!$this->valid->isValid()) {
			$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
			//$err_msg = "Campul trebuie sa fie numeric.";
		}
		
		/*
		if ($this->getPost('igp') == 1){
			if((int)$this->getPost('tipsistem') > 2 || !is_numeric($this->getPost('tipsistem')) ) {
				$ErrFields = array_merge($ErrFields, array('tipsistem'));
				//$err_msg = "Completati cu o varianta valida";
			}			
		}
		*/
		
		if ($this->getPost('nr_proiect')){
			$this->valid->filled_out(array('proiectant'));
			if(!$this->valid->isValid()) {
				$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
				//$err_msg = "Va rugam completati informatiile obligatorii.";
			}
		}
					
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
		
				
		
	
		if ($this->getPost("nrcontract") != $cont->nrcontract){			
			$p = DboContracte::finder()->findBynrcontract($this->getPost("nrcontract"));	
			if (count($p)>0) {				
				$this->response['err'] = TRUE;
				$this->response['msg'] = "Acest numar de contract este deja atribuit.";
				$this->response['errFields'] = array('nrcontract');
				return json_encode($this->response);
			}
		} 
		
		// adauga noua inregistrare tip contract
		DboCategory_value::strictFields(false);
		$cat = DboCategory_value::finder()->findBySQL("SELECT categoryID FROM category WHERE categoryName = 'contracte'");
		if($this->getPost('addDetaliu') == 'true') {			
			$a = new DboCategory_value();
			$a->categoryID = $cat->categoryID;
			$a->catName = $this->getPost("obiect");
			$a->obs = $igp;			
			$a->save();			
		}		

				
		$cont->clientid = $this->getPost('clientid');
		$cont->adresaid = $this->getPost('adresaid');
		$cont->nrcontract = $this->getPost('nrcontract');
		$cont->tipcontract = $this->getPost('tipcontract');
		$cont->tipsistem = $this->getPost('tipsistem');
		$cont->igp = $this->getPost('igp');
		$cont->data_contract = datefmt($this->getPost('data_contract'),"Y-m-d");
		$cont->end_contract = datefmt($this->getPost('end_contract'),"Y-m-d");
		$cont->data_garantie = datefmt($this->getPost('data_garantie'),"Y-m-d");
		$cont->valoare = $this->getPost('valoare');
		$cont->avans = $this->getPost('avans');
		$cont->obiect = $this->getPost('obiect');
		$cont->nr_proiect = $this->getPost('nr_proiect');
		$cont->nr_aviz = $this->getPost('nr_aviz');	
		$cont->proiectant = $this->getPost('proiectant');
		$cont->nr_licenta = $this->getPost('nr_licenta');
		$cont->observatii = $this->getPost('observatii');
		$cont->isActive = 1;		
		$cont->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['contractid'] = $cont->contractid;
		return json_encode($this->response);
	}
	
	
	protected function deleteContract()	{
		$this->operationPerm(PERM_CONTRACT, 'D');		
		//DboContracte::strictFields(false);
		$cont = DboContracte::finder()->findBycontractid($this->getPost("contractid"));
		$cont->isActive = 0;		
		$cont->save();
		
		$sql = "UPDATE contract_detalii SET isActive = '0' WHERE contractid = '" . $this->getPost("contractid") . "'";
		$det = DboContract_detalii::finder()->findAllBySql($sql);
		
		// sterg din lucrari
		$luc = DboLucrari::finder()->findAllBycontractid($this->getPost("contractid"));
		if (count($luc) > 0) {		
			for($i=0; $i<count($luc); $i++){
				//sterg din lucrari_det	
				$sql = "UPDATE lucrari_det SET isActive = '0' WHERE lucrareid = '" . $luc[$i]->lucrareid . "'";
				$det = DboLucrari_det::finder()->findAllBySql($sql);
				//sterg din events	
				$sql = "UPDATE events SET isActive = '0' WHERE eventLucrareid = '" . $luc[$i]->lucrareid . "'";
				$det = DboLucrari_det::finder()->findAllBySql($sql);
			}
		}
		$luc = DboLucrari::finder()->findBycontractid($this->getPost("contractid"));		
		$luc->isActive = 0;		
		$luc->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}	
		
	
	
	
	protected function LoadGridContracte(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		DboContracte::strictFields(true);
		$select = "SELECT COUNT(contractid) AS total FROM contracte WHERE  isActive = 1 ";
	
		DboContracte::strictFields(true);
		$fp = DboContracte::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT DISTINCT(f.contractid) AS contractid, l.lucrareid, f.data_contract,
		end_contract, f.tipcontract, f.nr_pv, f.data_pv,
		f.nrcontract, c.nume AS client,
		a.adresa1 AS adresa, a.localitate AS localitate, f.valoare, a.adresaid AS adresaid
		FROM contracte f LEFT JOIN lucrari l ON l.contractid = f.contractid AND l.isActive = 1 , adrese a, clienti c
		WHERE a.adresaid = f.adresaid AND c.clientid = f.clientid AND f.isActive = 1";
		
		
		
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
	
	
			$fp = DboContracte::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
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
	
			foreach($fp as $p){
	
			$tipcontract = '';
			switch ($p->tipcontract) {
				   case 0:
				   		$tipcontract = 'instalare';
				        break;
				   case 1:
				        $tipcontract = 'proiectare';
				        break;
				   case 2:
						$tipcontract = 'service';
				        break;
				    case 3:
				    	$tipcontract = 'altele';
				        break;
				}	
				
				$data_contract = (!strtotime($p->data_contract))? '' : date("d.m.Y", strtotime($p->data_contract));
				$end_contract = (!strtotime($p->end_contract))? '' : date("d.m.Y", strtotime($p->end_contract));
				$data_pv = (!strtotime($p->data_pv))? '' : date("d.m.Y", strtotime($p->data_pv));
	
				$data[] = array (
						'contractid' => $p->contractid,
						'data_contract' => $data_contract,
						'nrcontract' => $p->nrcontract,
						'lucrareid' => $p->lucrareid,
						'tipcontract' => $tipcontract,
						'client' => $p->client,
						'adresaid' => $p->adresaid,
						'adresa' => $p->adresa,
						'localitate' => $p->localitate,
						'valoare' => number_format($p->valoare,2),
						'end_contract' => $end_contract,
						'nr_pv' => $p->nr_pv,
						'data_pv' => $data_pv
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
	
	
	
	
	
	protected function LoadGridContracte1(){		
		
		$page = $this->getPost('page') ;
		$rp = $this->getPost('rp');
		$sortname = $this->getPost('sortname');
		$sortorder = $this->getPost('sortorder');

		$sort = ($sortname) ? "ORDER BY $sortname $sortorder" : "";
		if (!$page) $page = 1;
		if (!$rp) $rp = 10;
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";
		$query = $this->getPost('query');
		$qtype = $this->getPost('qtype');
		$where = "";
		if ($query) $where = " AND $qtype LIKE '%$query%' ";
		
		DboContracte::strictFields(true);
		$sql = "SELECT * FROM contracte WHERE isActive = 1";
		$pTotal = DboContracte::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "
		SELECT DISTINCT(f.contractid) AS contractid, l.lucrareid, DATE_FORMAT(f.data_contract, '%d.%m.%Y') AS data_contract, 
		DATE_FORMAT(f.end_contract, '%d.%m.%Y') AS end_contract, f.tipcontract, f.nr_pv, DATE_FORMAT(f.data_pv, '%d.%m.%Y') AS data_pv,
		f.nrcontract, c.nume AS client, 
		a.adresa1 AS adresa, a.localitate AS localitate, f.valoare, a.adresaid AS adresaid 
		FROM contracte f LEFT JOIN lucrari l ON l.contractid = f.contractid AND l.isActive = 1 , adrese a, clienti c 
		WHERE a.adresaid = f.adresaid AND c.clientid = f.clientid AND f.isActive = 1 " . $where;
		$sql .= " $sort $limit";
		$p = DboContracte::finder()->findAllBySql($sql);

		if( $count >0 ) {
			$total_pages = ceil($count/$rp);
		} else {
			$total_pages = 0;
		}
		if ($page > $total_pages){
			$page = $total_pages;
		}

		if (count($p) > 0) {
		
			for($i=0; $i<count($p); $i++){	
				
				$tipcontract = '';
				switch ($p[$i]->tipcontract) {
					   case 0:
					   		$tipcontract = 'instalare';
					        break;
					   case 1:
					        $tipcontract = 'proiectare';
					        break;
					   case 2:
							$tipcontract = 'service';
					        break;
					    case 3:
					    	$tipcontract = 'altele';
					        break;
					}	
				
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'contractid' => $p[$i]->contractid,
								'data_contract' => $p[$i]->data_contract,
								'nrcontract' => $p[$i]->nrcontract,
								'lucrareid' => $p[$i]->lucrareid,
								'tipcontract' => $tipcontract,
								'client' => $p[$i]->client,
								'adresaid' => $p[$i]->adresaid,
								'adresa' => $p[$i]->adresa,
								'localitate' => $p[$i]->localitate,
								'valoare' => number_format($p[$i]->valoare,2),
								'end_contract' => $p[$i]->end_contract,
								'nr_pv' => $p[$i]->nr_pv,
								'data_pv' => $p[$i]->data_pv,
								),
				);	
			}		
		}
		else {$rows = 0;}

		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;

		return json_encode($this->response);
	}
	
	
	
	protected function LoadGridDetaliiContracte(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		DboContract_detalii::strictFields(true);
		//$select = "SELECT COUNT(contractid) AS total FROM contracte WHERE  isActive = 1 ";
		$select = "SELECT COUNT(c_detaliid) AS total FROM contract_detalii WHERE isActive = 1 AND contractid = '" . $this->getPost('contractid') ."'";
	
		DboContract_detalii::strictFields(true);
		$fp = DboContract_detalii::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT * FROM contract_detalii WHERE isActive = 1 AND contractid = '" . $this->getPost('contractid') ."'";
	
	
	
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
	
	
			$fp = DboContracte::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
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
	
			foreach($fp as $p){	
				$data[] = array (
						'c_detaliid' => $p->c_detaliid,
						'operatiuneid' => $p->operatiuneid,
						'denumire' => $p->denumire,
						'cant' => $p->cant,
						'pret' => $p->pret,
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
	
	
	
	protected function LoadGridDetaliiContracte1(){		

		$page = $this->getPost('page') ;
		$rp = $this->getPost('rp');
		$sortname = $this->getPost('sortname');
		$sortorder = $this->getPost('sortorder');

		$sort = ($sortname) ? "ORDER BY $sortname $sortorder" : "";
		if (!$page) $page = 1;
		if (!$rp) $rp = 10;
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";
		$query = $this->getPost('query');
		$qtype = $this->getPost('qtype');
		$where = "";
		if ($query) $where = " AND $qtype LIKE '%$query%' ";
		
		DboContracte::strictFields(true);
		$sql = "SELECT * FROM contract_detalii WHERE isActive = 1 AND contractid = '" . $this->getPost('contractid') ."'";
		$pTotal = DboContracte::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "
		SELECT * FROM contract_detalii 
		WHERE isActive = 1 AND contractid = '" . $this->getPost('contractid'). "' " . $where;
		$sql .= " $sort $limit";
		$p = DboContract_detalii::finder()->findAllBySql($sql);

		if( $count >0 ) {
			$total_pages = ceil($count/$rp);
		} else {
			$total_pages = 0;
		}
		if ($page > $total_pages){
			$page = $total_pages;
		}

		if (count($p) > 0) {
		
			for($i=0; $i<count($p); $i++){	
				
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'c_detaliid' => $p[$i]->c_detaliid,
								'operatiuneid' => $p[$i]->operatiuneid,
								'denumire' => $p[$i]->denumire,
								'cant' => $p[$i]->cant,
								'pret' => $p[$i]->pret,
								),
				);	
			}		
		}
		else {$rows = 0;}

		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;

		return json_encode($this->response);
	}
	
	
	protected function saveDetaliiContract(){
		
		DboContract_detalii::strictFields(false);		
		if ($this->getPost("c_detaliid")) {
			$this->operationPerm(PERM_CONTRACT, 'U');
			$cont = DboContract_detalii::finder()->findByc_detaliid($this->getPost("c_detaliid"));
		}
		else {
			$this->operationPerm(PERM_CONTRACT, 'C');
			$cont = new DboContract_detalii();
		}
		
		$this->valid->filled_out(array('c_denumire','c_cant'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}		
		
		// adauga noua inregistrare material
		if($this->getPost('addDetaliu') == 'true') {
			DboMateriale::strictFields(false);
			$mat = new DboMateriale();
	
			$mat->denumire = $this->getPost('c_denumire');
			$mat->pret = $this->getPost('pret');
			$mat->um = 'buc.';
			$mat->save();		
			$op_id = $mat->materialid;
		}		

		//DboContract_detalii::strictFields(false);		
		//$cont = ($this->getPost("c_detaliid")) ? DboContract_detalii::finder()->findByc_detaliid($this->getPost("c_detaliid")) : new DboContract_detalii();
		
		$operatiuneid = (isset($op_id)) ? $op_id : $this->getPost('c_operatiuneid');	
		$cont->contractid = $this->getPost('contractid');
		$cont->operatiuneid = $operatiuneid;
		$cont->denumire = $this->getPost('c_denumire');
		$cont->cant = $this->getPost('c_cant');
		$cont->pret = $this->getPost('c_pret');
		$cont->isActive = 1;		
		$cont->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	
	protected function deleteDetaliiContract()	{
		$this->operationPerm(PERM_CONTRACT, 'D');			
		DboContract_detalii::strictFields(false);
		$cont = DboContract_detalii::finder()->findByc_detaliid($this->getPost("c_detaliid"));
		$cont->isActive = 0;		
		$cont->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}	
	
	
	protected function ContractToLucrare(){
		$contractid = $this->getPost('contractid');

		// adaug in lucrare		
		DboContracte::strictFields(false);
		$cont = DboContracte::finder()->findBycontractid($contractid);

		DboLucrari::strictFields(false);
		$pac = new DboLucrari();
		
		$pac->clientid = $cont->clientid;
		$pac->adresaid = $cont->adresaid;
		$pac->angajatid = '0';
		$pac->contractid = $contractid;
		$pac->tiplucrare = '0';
		$pac->status = $this->getPost('status');
		$pac->observatii = $cont->observatii;
		$pac->isActive = 1;
		$pac->save();

		$lucrareid = $pac->lucrareid;
		
		//adaug in lucrare_det
		DboContract_detalii::strictFields(true);
		/* 
		//ia preturile materiale+manopere din setari
		$sqlc = "SELECT c.*, m.* FROM contract_detalii c JOIN materiale m ON m.materialid = c.operatiuneid WHERE c.contractid = '" . $contractid ."' AND c.isActive = 1";
		*/
				
		$sqlc = "SELECT c.*, m.um FROM contract_detalii c JOIN materiale m ON m.materialid = c.operatiuneid WHERE c.contractid = '" . $contractid ."' AND c.isActive = 1";
		$p = DboContract_detalii::finder()->findAllBySql($sqlc);
		//print_r($p);
		
		if (count($p) > 0){
			$sql = "INSERT INTO lucrari_det (lucrareid,cat,operatiuneid,um,denumire,cant,pret,valoare) VALUES ";
			$total = 0;
			for($i=0; $i<count($p); $i++){	
				$sql .= "('".$lucrareid."','mat','".$p[$i]->operatiuneid."','".$p[$i]->um."','".$p[$i]->denumire."','".$p[$i]->cant."','".$p[$i]->pret."','". $p[$i]->pret * $p[$i]->cant ."'),";
				$total += $p[$i]->cant * $p[$i]->pret; 	
			}
			$sql = rtrim($sql, ',');
			$r = DboLucrari_det::finder()->findAllBySql($sql);	
			
			/*
			DboLucrari::strictFields(false);
			$tot = DboLucrari::finder()->findBylucrareid($lucrareid);
			$tot->valoare = $total;		
			$tot->save();
			*/		
		}		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		//$this->response['contractid'] = $cont->contractid;
		return json_encode($this->response);
	}
	
	
	
	//procese verbale
	
	//obsolete
	protected function getNrProcesVerbal(){		
		DboContracte::strictFields(false);
		$sql = "SELECT max(nr_pv) + 1 AS nr_pv FROM contracte";
		$cont = DboContracte::finder()->findBySql($sql);
		
		$this->response['err'] = FALSE;
		$this->response['nr_pv'] = $cont->nr_pv;
		return json_encode($this->response);		
	}

	protected function saveProcesVerbal(){
		
		DboContracte::strictFields(false);
		$this->operationPerm(PERM_CONTRACT, 'U');
		$cont = DboContracte::finder()->findBycontractid($this->getPost("contractid"));
		
		$this->valid->filled_out(array('nr_pv','data_pv'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}		
	
		$cont->nr_pv = $this->getPost('nr_pv');
		$cont->data_pv = datefmt($this->getPost('data_pv'),"Y-m-d");;
		$cont->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
}
		
	