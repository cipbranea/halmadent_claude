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
		
		$s = $this->registry->get("segments");
		$seg = explode('.', $s[1]);
		$this->subpage = $seg[0];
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
		$p = DboContract::finder()->findBynrcontract($contract);		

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

	
	protected function getContract(){
	    $contractid = ($this->getPost('contractid'));
	    $date = array();
	    
	    if ($contractid != null) {
	        DboContract::strictFields(true);
	        $str_sql = "SELECT f.*,
    		DATE_FORMAT(f.data_contract,'%d.%m.%Y') AS data_contract, DATE_FORMAT(f.end_contract,'%d.%m.%Y') AS end_contract,
    		a.adresa1 AS locatie, c.nume AS numeclient
    		 FROM contract f, clienti c, adrese a WHERE f.contractid = '" . $contractid . "'
    		 AND a.adresaid = f.adresaid AND c.clientid = f.clientid AND f.isActive = 1";
	        $pac = DboContract::finder()->findBySQL($str_sql);
	        
	        DboAdrese::strictFields(true);
	        $p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 AND isClient=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);
	        
	        if (!empty($p)) {
	            $date = cleanText($p);
	            //$date = $p;
	        }
	        $this->response['date'] = cleanText($date);
	        $this->response['rows'] = cleanText($pac);
	    }
	    else {
	        $this->response['success'] = FALSE;
	    }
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
		
		DboContract::strictFields(false);
		//$cont = ($this->getPost("contractid")) ? DboContracte::finder()->findBycontractid($this->getPost("contractid")) : new DboContracte();
		if ($this->getPost("contractid")) {
			$this->operationPerm(PERM_CONTRACT, 'U');
			$cont = DboContract::finder()->findBycontractid($this->getPost("contractid"));
		}
		else {
			$this->operationPerm(PERM_CONTRACT, 'C');
			$cont = new DboContract();
		}
		
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";		

		$this->valid->filled_out(array('data_contract', 'nrcontract', 'end_contract', 'clientid', 'adresaid', 'livrare_adresaid', 'tipcontract', 'numeclient'));
		if(!$this->valid->isValid()) {
			$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
			//$err_msg = "Va rugam completati informatiile obligatorii.";
		}
					
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}		
	
		/*
		if ($this->getPost("nrcontract") != $cont->nrcontract){			
			$p = DboContract::finder()->findBynrcontract($this->getPost("nrcontract"));	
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
		*/ 		
		$frecventa = ($this->getPost('recall_unit') == 'month') ? $this->getPost('recall_value') * 30 : $this->getPost('recall_value');
				
		$cont->clientid = $this->getPost('clientid');
		$cont->adresaid = $this->getPost('adresaid');
		$cont->livrare_adresaid = $this->getPost('livrare_adresaid');
		$cont->nrcontract = $this->getPost('nrcontract');
		$cont->tipcontract = $this->getPost('tipcontract');
		$cont->data_contract = datefmt($this->getPost('data_contract'),"Y-m-d");
		$cont->end_contract = datefmt($this->getPost('end_contract'),"Y-m-d");
		//$cont->data_garantie = datefmt($this->getPost('data_garantie'),"Y-m-d");
		$cont->frecventa = $frecventa;
		$cont->observatii = $this->getPost('observatii');
		$cont->isActive = 1;		
		$cont->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['contractid'] = $cont->contractid;
		$this->response['frecventa'] = $cont->frecventa;
		return json_encode($this->response);
	}
	
	
	
	protected function deleteContract()	{
		$this->operationPerm(PERM_CONTRACT, 'D');		
		//DboContract::strictFields(false);
		$cont = DboContract::finder()->findBycontractid($this->getPost("contractid"));
		$cont->isActive = 0;		
		$cont->save();
		
		$sql = "UPDATE Contract_det SET isActive = '0' WHERE contractid = '" . $this->getPost("contractid") . "'";
		$det = DboContract_det::finder()->findAllBySql($sql);
		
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
	
		DboContract::strictFields(true);
		$select = "SELECT COUNT(contractid) AS total FROM contract WHERE  isActive = 1 ";
	
		DboContract::strictFields(true);
		$fp = DboContract::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT DISTINCT(f.contractid) AS contractid, f.data_contract,
		end_contract, f.tipcontract, 
		f.nrcontract, c.nume AS client,
		a.adresa1 AS adresa, a.localitate AS localitate, a.adresaid AS adresaid
		FROM contract f, adrese a, clienti c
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
	
	
			$fp = DboContract::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
	
		$fp = DboContract::finder()->findAllBySql($sql);
		$data = array();
	
		if( count($fp) > 0 ){
	
			foreach($fp as $p){
	
			$tipcontract = '';
			switch ($p->tipcontract) {
				   case 1:
				   		$tipcontract = 'service 1';
				        break;
				   case 2:
				        $tipcontract = 'service 2';
				        break;
				}	
				
				$data_contract = (!strtotime($p->data_contract))? '' : date("d.m.Y", strtotime($p->data_contract));
				$end_contract = (!strtotime($p->end_contract))? '' : date("d.m.Y", strtotime($p->end_contract));
	
				$data[] = array (
						'contractid' => $p->contractid,
						'data_contract' => $data_contract,
						'nrcontract' => $p->nrcontract,
						'tipcontract' => $tipcontract,
						'client' => $p->client,
						'adresaid' => $p->adresaid,
						'adresa' => $p->adresa,
						'localitate' => $p->localitate,
						'end_contract' => $end_contract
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
	
	
	
	
	
		
	protected function LoadGridDetContracte(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		DboContract_det::strictFields(true);
		//$select = "SELECT COUNT(contractid) AS total FROM contracte WHERE  isActive = 1 ";
		$select = "SELECT COUNT(Contract_det_id) AS total FROM Contract_det WHERE isActive = 1 AND contractid = '" . $this->getPost('contractid') ."'";
	
		DboContract_det::strictFields(true);
		$fp = DboContract_det::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT * FROM Contract_det WHERE isActive = 1 AND contractid = '" . $this->getPost('contractid') ."'";
	
	
	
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
	
	
			$fp = DboContract::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
	
		$fp = DboContract::finder()->findAllBySql($sql);
		$data = array();
	
		if( count($fp) > 0 ){
	
			foreach($fp as $p){	
				$data[] = array (
						'contract_det_id' => $p->contract_det_id,
						'articolid' => $p->articolid,
						'denumire' => $p->denumire,
						'cant' => $p->cant,
						'serie' => $p->serie,
				        'observatii' => $p->observatii,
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
	
	
	protected function loadGridFindProduct(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "AND o.status > '2'";//($this->getPost('finalizate') == "true") ? "AND o.status < '3' " : "";
	    $tipul_search = ($this->getPost('clientid') != "") ? " AND o.clientid = '" . $this->getPost('clientid') . "'" : "";
	    //echo $search_serie;
	    //DboComenzi::strictFields(true);
	    
	    $select = "SELECT COUNT(o.comandaid) AS total
				FROM comenzi_det cd, comenzi o, adrese a, clienti c
				WHERE cd.comandaid = o.comandaid AND a.adresaid = o.adresaid AND c.clientid = o.clientid " . $finalizate . $tipul_search . " AND o.isActive = 1 AND a.isClient=1 AND cd.isActive = 1";
	    
	    DboComenzi::strictFields(true);
	    $fp = DboComenzi::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    
	    $select = "SELECT o.comandaid AS comanda, a.adresaid AS adresaid, a.adresa1 AS adresa, a.localitate AS localitate, cd.denumire, cd.articolid, cd.cant, cd.serie_pv AS serie, cd.ext_articolid,
                   DATE_FORMAT(o.data,'%d.%m.%Y') AS data1, DATE_FORMAT(o.data_factura,'%d.%m.%Y') AS data_factura, o.data, '' AS stat, c.nume, cd.garantie, o.factura, cd.comanda_det_id
		           FROM comenzi o, adrese a, clienti c, 
                   comenzi_det cd LEFT JOIN contract_det ct ON cd.comanda_det_id = ct.comanda_det_id
		           WHERE cd.comandaid = o.comandaid AND a.adresaid = o.livrare_adresaid AND c.clientid = o.clientid " . $finalizate . $tipul_search . " 
                   AND o.isActive = 1 AND a.isClient=1 AND cd.isActive = 1 AND ct.comanda_det_id IS NULL";
	    //echo $select;
	    /* SEARCH CASE : Filtered data */
	    //if(!empty($_POST['search_comanda']['value'])){
	    if(!empty(trim($this->getPost('src_comanda')))){
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                //$where[]="$column like '%".$_POST['search']['value']."%'";
	                $where[]="$column like '%". $this->getPost('src_comanda') ."%'";
	            }
	        }
	        //adaug si cautare dupa serie
	        //$where[] = "serie LIKE '%".$_POST['search']['value']."%'";
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboComenzi::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboContract::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    
	    $data = array();
	    $id = 0;
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            //if($id != $p->comanda){
	            $data[] = array (
	                'selectat' => '<input type="checkbox" class="dt-checkboxes selectat">',
	                'comanda' => $p->comanda_det_id,
	                'comanda_det_id' => $p->comanda_det_id,
	                'data' => date_format(date_create($p->data),"d.m.Y"),//$p->data,
	                'articolid' => $p->articolid,
	                'ext_articolid' => $p->ext_articolid,
	                'denumire' => cleanText($p->denumire),
	                'cant' => $p->cant,
	                'serie' => $p->serie,
	                'garantie' => $p->garantie,
	                'nume' => $p->nume,
	                'factura' => $p->factura,
	                'data_factura' => $p->data_factura,
	                'adresa' => $p->localitate . ", " . $p->adresa
	            );
	            //$id = $p->comanda;
	            //}
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function saveDetContract(){	    
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    if($this->getPost("addArticol") != "true"){
	        $this->valid->filled_out(array('articolid'));
	        if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    }
	    
	    //$this->valid->filled_out(array('cant'));
	    //if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    // validez prima data drepturile pe CRUD

	    //DboContract_det::strictFields(false);
	    if ($this->getPost("contract_det_id")) {
	    //    $this->operationPerm(PERM_SERVICE, 'U');
	   //     $this->userPerm("comenzi", $this->getPost("comandaid") );
	        $pac = DboContract_det::finder()->findBycontract_det_id($this->getPost("contract_det_id"));
	    }
	    else {

	        $pac = new DboContract_det();
	        
	        if($this->getPost("addArticol") != "true"){
	            //este din articole,
	            DboArticole::strictFields(true);
	            $sql = "SELECT a.denumire, a.ext_articolid, a.articolid, a.pret, a.pretEuro, ad.art_det_cant AS cant FROM art_det ad
                        LEFT JOIN articole a ON ad.art_det_child = a.articolid
                        WHERE art_det_parent = '" . $this->getPost('articolid') . "'";
	            $art_det = DboArticole::finder()->findAllBySql($sql);
	        }
	    }
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    $articolid = $this->getPost('articolid');
	    if($this->getPost("addArticol") == "true"){
	        $gest = new PageGestiune();
	        $articolid = $gest->addArticol($this->getPost('denumire'), $this->getPost('um'), $this->getPost('pret'), $this->getPost('pretEuro'), 0, $this->getPost('cod_ext'), $this->getPost('listaid'));
	    }

	    
	    if( isset($art_det) && count($art_det) > 0 ){
	        //print_r($art_det);
	        foreach($art_det as $art){
	            //echo $art->art_det_id;
	            $pac = new DboContract_det();
	            $pac->contractid = $this->getPost('contractid');
	            $pac->articolid = $art->articolid;
	            $pac->denumire = $art->denumire;
	            //$pac->cant = $art->cant * $this->getPost('cant');
	            $pac->serie = $art->serie;
	            $pac->frecventa = $this->getPost('frecventa');
	            $pac->observatii = $this->getPost('observatii_det');
	            $pac->save();
	        }
	    }
	    else{    
	        
	        $old_articolid = $pac->articolid;
	        $pac->contractid = $this->getPost('contractid');
	        $pac->articolid = $articolid;
	        $pac->denumire = $this->getPost('denumire');
	        $pac->data_service = datefmt($this->getPost('data_contract'), "Y-m-d");//$this->getPost('cant');
	        $pac->frecventa = $this->getPost('frecventa');
	        $pac->serie = strtoupper(trim($this->getPost('serie')));	        
	        $pac->observatii = $this->getPost('observatii_det');
	        $pac->save();
	        $contract_det_id = $pac->contract_det_id;
	    }
	    
	    // sterg articolul daca a fost creat si nu mai este utilizat
	    if($old_articolid && $old_articolid != $articolid){
	        $gest = new PageGestiune();
	        $clean_articolid = $gest->CleanUnusedArticol($old_articolid);
	    }	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['contract_det_id'] = $pac->contract_det_id;
	    return json_encode($this->response);
	}
	
	
	protected function deleteDetaliiContract()	{
		$this->operationPerm(PERM_CONTRACT, 'D');			
		DboContract_det::strictFields(false);
		$cont = DboContract_det::finder()->findByContract_det_id($this->getPost("Contract_det_id"));
		$cont->isActive = 0;		
		$cont->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}	
	
	
	protected function saveDetContractBulk(){
	    
	    $ids = implode(', ', $this->getPost('comanda_det_ids'));
	    
	    DboComenzi_det::strictFields(true);
	    
	    $select = "SELECT * FROM comenzi_det WHERE isActive = 1 AND comanda_det_id IN (".$ids.")";	    
	    $fp = DboComenzi_det::finder()->findAllBySql($select);
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){
	            
	            $pac = new DboContract_det();
	            $pac->contractid = $this->getPost('contractid');
	            $pac->comanda_det_id = $p->comanda_det_id;
	            $pac->articolid = $p->articolid;
	            $pac->denumire = $p->denumire;
	            $pac->data_service = datefmt($this->getPost('data_contract'), "Y-m-d");//$this->getPost('cant');
	            $pac->frecventa = $this->getPost('frecventa');
	            $pac->serie = $p->serie;
	            //$pac->frecventa = $this->getPost('frecventa');
	            //$pac->observatii = $this->getPost('observatii_det');
	            $pac->save();                
	                
	        }
	    }


	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    //$this->response['contract_det_id'] = $pac->contract_det_id;
	    return json_encode($this->response);
	}


	// ==========================================
	// FACTURARE RECURENTA
	// ==========================================

	protected function LoadGridFacturare(){
		$draw = $this->getPost('draw');
		$orderByColumnIndex = $_POST['order'][0]['column'];
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];
		$orderType = $_POST['order'][0]['dir'];
		$start = $this->getPost('start');
		$length = $this->getPost('length');

		DboContract_facturare::strictFields(true);
		$fp = DboContract_facturare::finder()->findBySql("SELECT COUNT(contract_facturare_id) AS total FROM contract_facturare WHERE isActive = 1");
		$recordsTotal = $fp->total;

		$select = "SELECT cf.*, c.nume AS client FROM contract_facturare cf LEFT JOIN clienti c ON cf.clientid = c.clientid WHERE cf.isActive = 1";

		$statusFilter = $this->getPost('status_filter');
		if(!empty($statusFilter)){
			$select .= " AND cf.status_contract = '" . $statusFilter . "'";
		}

		if(!empty($_POST['search']['value'])){
			for($i=0; $i<count($_POST['columns']); $i++){
				$column = $_POST['columns'][$i]['data'];
				if ($_POST['columns'][$i]['searchable'] == 'true') {
					$where[] = "$column like '%".$_POST['search']['value']."%'";
				}
			}
			$where = "HAVING ".implode(" OR ", $where);
			$sql = sprintf("%s %s", $select, $where);
			$fp = DboContract_facturare::finder()->findAllBySql($sql);
			$recordsFiltered = count($fp);
			$sql = sprintf("%s %s ORDER BY %s %s limit %d, %d", $select, $where, $orderBy, $orderType, $start, $length);
		} else {
			$sql = sprintf("%s ORDER BY %s %s limit %d, %d", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}

		$fp = DboContract_facturare::finder()->findAllBySql($sql);
		$data = array();
		if(count($fp) > 0){
			foreach($fp as $p){
				$data[] = array(
					'contract_facturare_id' => $p->contract_facturare_id,
					'contractid' => $p->contractid,
					'nrcontract' => $p->nrcontract,
					'client' => $p->client,
					'valoare_contract_eur' => number_format($p->valoare_contract_eur, 2, '.', ''),
					'valoare_rata_eur' => number_format($p->valoare_rata_eur, 2, '.', ''),
					'nr_rate_total' => $p->nr_rate_total,
					'nr_rata_start' => $p->nr_rata_start,
					'nr_rate_emise' => $p->nr_rate_emise,
					'nr_rate_ramase' => $p->nr_rate_ramase,
					'status_contract' => $p->status_contract,
					'data_ultima_factura' => $p->data_ultima_factura ? date("d.m.Y", strtotime($p->data_ultima_factura)) : '-',
					'cont_contabil' => $p->cont_contabil,
					'observatii' => $p->observatii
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


	protected function saveContractFacturare(){
		$ErrFields = array();
		$this->valid->filled_out(array('nrcontract_fact', 'clientid_fact', 'valoare_contract_eur', 'valoare_rata_eur', 'nr_rate_total'));
		if(!$this->valid->isValid()) $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		if($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}

		DboContract_facturare::strictFields(false);
		if($this->getPost("contract_facturare_id")){
			$this->operationPerm(PERM_CONTRACT, 'U');
			$cf = DboContract_facturare::finder()->findBycontract_facturare_id($this->getPost("contract_facturare_id"));
		} else {
			$this->operationPerm(PERM_CONTRACT, 'C');
			$cf = new DboContract_facturare();
		}

		$nr_rate_total = intval($this->getPost('nr_rate_total'));
		$nr_rata_start = intval($this->getPost('nr_rata_start'));
		$nr_rate_emise = intval($cf->nr_rate_emise);

		$cf->contractid = intval($this->getPost('contractid_fact'));
		$cf->clientid = intval($this->getPost('clientid_fact'));
		$cf->nrcontract = $this->getPost('nrcontract_fact');
		$cf->valoare_contract_eur = floatval($this->getPost('valoare_contract_eur'));
		$cf->valoare_rata_eur = floatval($this->getPost('valoare_rata_eur'));
		$cf->nr_rate_total = $nr_rate_total;
		$cf->nr_rata_start = $nr_rata_start;
		$cf->nr_rate_ramase = $nr_rate_total - $nr_rate_emise - ($nr_rata_start - 1);
		if($cf->nr_rate_ramase < 0) $cf->nr_rate_ramase = 0;
		$cf->cont_contabil = $this->getPost('cont_contabil') ? $this->getPost('cont_contabil') : '706';
		//$cf->observatii = $this->getPost('observatii_fact');
		$cf->isActive = 1;
		$cf->save();

		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita!";
		$this->response['contract_facturare_id'] = $cf->contract_facturare_id;
		return json_encode($this->response);
	}


	protected function getContractFacturare(){
		$id = $this->getPost('contract_facturare_id');
		if($id){
			DboContract_facturare::strictFields(false);
			$cf = DboContract_facturare::finder()->findBycontract_facturare_id($id);
			if($cf){
				DboClienti::strictFields(true);
				$cli = DboClienti::finder()->findByclientid($cf->clientid);
				$rows = new StdClass();
				foreach($cf as $k => $v) $rows->$k = $v;
				$rows->numeclient = $cli ? $cli->nume : '';
				$this->response['rows'] = $rows;
			}
		}
		return json_encode($this->response);
	}


	protected function deleteContractFacturare(){
		$this->operationPerm(PERM_CONTRACT, 'D');
		DboContract_facturare::finder()->findBySql("UPDATE contract_facturare SET isActive = 0 WHERE contract_facturare_id = '".$this->getPost("contract_facturare_id")."'");
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare stearsa!";
		return json_encode($this->response);
	}


	protected function updateStatusContractFacturare(){
		$this->operationPerm(PERM_CONTRACT, 'U');
		DboContract_facturare::finder()->findBySql("UPDATE contract_facturare SET status_contract = '".$this->getPost('status_contract')."' WHERE contract_facturare_id = '".$this->getPost("contract_facturare_id")."'");
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Status actualizat!";
		return json_encode($this->response);
	}


	protected function getCursEuro(){
		$curs = $this->getRep('global', 'CursEuro');
		$this->response['curs'] = $curs;
		return json_encode($this->response);
	}


	protected function previewFacturiRecurente(){
		$curs = floatval($this->getRep('global', 'CursEuro'));
		$luna = $this->getPost('luna') ? $this->getPost('luna') : date('m');
		$anul = $this->getPost('anul') ? $this->getPost('anul') : date('Y');

		DboContract_facturare::strictFields(false);
		$fp = DboContract_facturare::finder()->findAll("isActive = 1 AND status_contract = 'Activ' AND nr_rate_ramase > 0");

		DboFacturi_recurente::strictFields(true);
		$data = array();
		if(count($fp) > 0){
			foreach($fp as $p){
				$already = DboFacturi_recurente::finder()->findBySql("SELECT factura_rec_id FROM facturi_recurente WHERE contract_facturare_id = '".$p->contract_facturare_id."' AND MONTH(data_factura) = '".$luna."' AND YEAR(data_factura) = '".$anul."' AND isActive = 1");
				if($already && $already->factura_rec_id) continue;

				DboClienti::strictFields(true);
				$cli = DboClienti::finder()->findBySql("SELECT c.nume, c.cif FROM clienti c WHERE c.clientid = '".$p->clientid."'");

				$val_ron = $p->valoare_rata_eur * $curs;
				$val_ron_ftva = $val_ron / 1.21;
				$val_tva = $val_ron - $val_ron_ftva;

				$data[] = array(
					'contract_facturare_id' => $p->contract_facturare_id,
					'nrcontract' => $p->nrcontract, 'client' => $cli ? $cli->nume : '', 'cif' => $cli ? $cli->cif : '',
					'valoare_rata_eur' => number_format($p->valoare_rata_eur, 2, '.', ''),
					'curs_eur_ron' => number_format($curs, 4, '.', ''),
					'valoare_ron' => number_format($val_ron, 2, '.', ''),
					'valoare_ron_ftva' => number_format($val_ron_ftva, 2, '.', ''),
					'valoare_tva' => number_format($val_tva, 2, '.', ''),
					'nr_rata_curenta' => $p->nr_rate_emise + $p->nr_rata_start,
					'nr_rate_ramase' => $p->nr_rate_ramase,
					'cont_contabil' => $p->cont_contabil
				);
			}
		}
		$this->response['err'] = FALSE;
		$this->response['data'] = $data;
		$this->response['curs'] = number_format($curs, 4, '.', '');
		return json_encode($this->response);
	}


	protected function genereazaFacturaRecurenta(){
		$cf_id = $this->getPost('contract_facturare_id');
		$curs = floatval($this->getPost('curs_eur_ron'));
		if(!$curs) $curs = floatval($this->getRep('global', 'CursEuro'));

		DboContract_facturare::strictFields(false);
		$cf = DboContract_facturare::finder()->findBycontract_facturare_id($cf_id);

		if(!$cf){ $this->response['err'] = TRUE; $this->response['msg'] = "Contract negasit."; return json_encode($this->response); }
		if($cf->status_contract != 'Activ'){ $this->response['err'] = TRUE; $this->response['msg'] = "Contractul nu este activ."; return json_encode($this->response); }
		if($cf->nr_rate_ramase <= 0){ $this->response['err'] = TRUE; $this->response['msg'] = "Nu mai sunt rate de facturat."; return json_encode($this->response); }

		// datele clientului separat
		DboClienti::strictFields(true);
		$cli = DboClienti::finder()->findBySql("SELECT c.*, a.adresa1, a.localitate, a.judet FROM clienti c LEFT JOIN adrese a ON a.clientid = c.clientid AND a.sediu = 1 AND a.isClient = 1 WHERE c.clientid = '".$cf->clientid."'");

		$luna = date('m'); $anul = date('Y');
		DboFacturi_recurente::strictFields(true);
		$already = DboFacturi_recurente::finder()->findBySql("SELECT factura_rec_id FROM facturi_recurente WHERE contract_facturare_id = '".$cf_id."' AND MONTH(data_factura) = '".$luna."' AND YEAR(data_factura) = '".$anul."' AND isActive = 1");
		if($already && $already->factura_rec_id){ $this->response['err'] = TRUE; $this->response['msg'] = "Factura pentru aceasta luna a fost deja generata."; return json_encode($this->response); }

		$val_eur = $cf->valoare_rata_eur;
		$val_ron = $val_eur * $curs;
		$val_ron_ftva = $val_ron / 1.21;
		$val_tva = $val_ron - $val_ron_ftva;
		$nr_rata = $cf->nr_rate_emise + $cf->nr_rata_start;
		$denumire = "Chirie lunara conform contract nr. " . $cf->nrcontract;

		DboFacturi_recurente::strictFields(false);
		$fr = new DboFacturi_recurente();
		$fr->contract_facturare_id = $cf_id;
		$fr->contractid = $cf->contractid;
		$fr->clientid = $cf->clientid;
		$fr->nr_rata = $nr_rata;
		$fr->data_factura = date('Y-m-d');
		$fr->valoare_eur = $val_eur;
		$fr->curs_eur_ron = $curs;
		$fr->valoare_ron = round($val_ron, 2);
		$fr->valoare_ron_ftva = round($val_ron_ftva, 2);
		$fr->valoare_tva = round($val_tva, 2);
		$fr->nrcontract = $cf->nrcontract;
		$fr->denumire_factura = $denumire;
		$fr->cont_contabil = $cf->cont_contabil;
		$fr->angajatid = $this->getRep('user', 'UserID');
		$fr->isActive = 1;

		$xml_result = $this->generareXmlFacturaRecurenta($cf, $cli, $fr, $denumire, $val_ron_ftva, $val_tva, $val_ron);

		if($xml_result['success']){
			$fr->status_export = 'exportat'; $fr->data_export = date('Y-m-d H:i:s'); $fr->xml_filename = $xml_result['filename'];
		} else {
			$fr->status_export = 'eroare'; $fr->observatii = $xml_result['error'];
		}
		$fr->save();

		DboContract_facturare::finder()->findBySql("UPDATE contract_facturare SET nr_rate_emise = nr_rate_emise + 1, nr_rate_ramase = nr_rate_ramase - 1, data_ultima_factura = '".date('Y-m-d')."' WHERE contract_facturare_id = '".$cf_id."'");

		$this->response['err'] = !$xml_result['success'];
		$this->response['msg'] = $xml_result['success'] ? "Factura generata cu succes! Rata " . $nr_rata . " / " . $cf->nr_rate_total : "Eroare la export Saga: " . $xml_result['error'];
		$this->response['factura_rec_id'] = $fr->factura_rec_id;
		return json_encode($this->response);
	}


	private function generareXmlFacturaRecurenta($cf, $cli, $fr, $denumire, $val_ftva, $val_tva, $val_total){
		DboSetari::strictFields(true);
		$a = DboSetari::finder()->findByset_name('company');
		$fur = json_decode(stripslashes($a->set_option), true);
		$cif = str_replace("RO", "", $fur["cf"]);

		$continut = array(array("Linie" => array("LinieNrCrt" => 1, "Descriere" => cleanText($denumire), "CodArticolFurnizor" => "", "CodArticolClient" => "", "CodBare" => "", "InformatiiSuplimentare" => "Contract nr. " . $cf->nrcontract, "UM" => "buc", "Cantitate" => "1.000", "Pret" => number_format($val_ftva, 2, '.', ''), "Valoare" => number_format($val_ftva, 2, '.', ''), "ProcTVA" => "21", "TVA" => number_format($val_tva, 2, '.', ''), "Cont" => $cf->cont_contabil)));

		$factura_array = array("Factura" => array(
			"Antet" => array("FurnizorNume" => $fur["numefirma"], "FurnizorCIF" => $cif, "FurnizorNrRegCom" => $fur["reg"], "FurnizorCapital" => "200", "FurnizorAdresa" => $fur["adresa"]." ".$fur["localitate"]." ".$fur["judet"], "FurnizorBanca" => $fur["banca"], "FurnizorIBAN" => $fur["cont"], "FurnizorInformatiiSuplimentare" => "", "ClientNume" => $cli->nume, "ClientInformatiiSuplimentare" => "", "ClientCIF" => $cli->cif, "ClientNrRegCom" => $cli->regcom, "ClientAdresa" => $cli->adresa1." ".$cli->localitate." ".$cli->judet, "ClientBanca" => "", "ClientIBAN" => "", "FacturaNumar" => "", "FacturaData" => date('d.m.Y'), "FacturaScadenta" => date('d.m.Y'), "FacturaTaxareInversa" => "Nu", "FacturaTVAIncasare" => "Nu", "FacturaInformatiiSuplimentare" => "CR" . $cf->contract_facturare_id, "FacturaMoneda" => "RON", "FacturaCotaTVA" => "21", "FacturaGreutate" => "0.000"),
			"Detalii" => array("Continut" => $continut),
			"Sumar" => array("TotalValoare" => number_format($val_ftva, 2, '.', ''), "TotalTVA" => number_format($val_tva, 2, '.', ''), "Total" => number_format($val_total, 2, '.', '')),
			"Observatii" => array("txtObservatii" => "Contract nr. " . $cf->nrcontract, "SoldClient" => "", "ModalitatePlata" => "")
		));

		$filename = "F_".$cif."_CR".$cf->contract_facturare_id."_".date('d-m-Y').".xml";
		try {
			$xml_factura = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><Facturi></Facturi>');
			array_to_xml($factura_array, $xml_factura);
			$xml_file = $xml_factura->asXML(SAGA_IMPORT . $filename);
			return $xml_file ? array('success' => true, 'filename' => $filename) : array('success' => false, 'error' => 'Eroare salvare XML', 'filename' => $filename);
		} catch(Exception $e){
			return array('success' => false, 'error' => $e->getMessage(), 'filename' => $filename);
		}
	}


	protected function genereazaFacturiBatch(){
		$curs = floatval($this->getPost('curs_eur_ron'));
		if(!$curs) $curs = floatval($this->getRep('global', 'CursEuro'));

		$contracte = DboContract_facturare::finder()->findAllBySql("SELECT contract_facturare_id FROM contract_facturare WHERE isActive = 1 AND status_contract = 'Activ' AND nr_rate_ramase > 0");
		$generate = 0; $erori = 0; $skip = 0;
		$luna = date('m'); $anul = date('Y');

		if(count($contracte) > 0){
			foreach($contracte as $c){
				$already = DboFacturi_recurente::finder()->findBySql("SELECT factura_rec_id FROM facturi_recurente WHERE contract_facturare_id = '".$c->contract_facturare_id."' AND MONTH(data_factura) = '".$luna."' AND YEAR(data_factura) = '".$anul."' AND isActive = 1");
				if($already && $already->factura_rec_id){ $skip++; continue; }
				$_POST['contract_facturare_id'] = $c->contract_facturare_id;
				$_POST['curs_eur_ron'] = $curs;
				$result = json_decode($this->genereazaFacturaRecurenta(), true);
				if(!$result['err']){ $generate++; } else { $erori++; }
			}
		}
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Generare finalizata: " . $generate . " facturi generate, " . $skip . " omise (deja emise), " . $erori . " erori.";
		return json_encode($this->response);
	}


	protected function LoadGridIstoricFacturi(){
		$draw = $this->getPost('draw');
		$cf_id = $this->getPost('contract_facturare_id');

		DboFacturi_recurente::strictFields(true);
		$fp = DboFacturi_recurente::finder()->findAllBySql("SELECT fr.*, ang.nume AS angajat FROM facturi_recurente fr LEFT JOIN angajati ang ON fr.angajatid = ang.angajatid WHERE fr.contract_facturare_id = '".$cf_id."' AND fr.isActive = 1 ORDER BY fr.nr_rata ASC");

		$data = array();
		if(count($fp) > 0){
			foreach($fp as $p){
				$data[] = array('factura_rec_id' => $p->factura_rec_id, 'nr_rata' => $p->nr_rata, 'data_factura' => date("d.m.Y", strtotime($p->data_factura)), 'valoare_eur' => number_format($p->valoare_eur, 2, '.', ''), 'curs_eur_ron' => number_format($p->curs_eur_ron, 4, '.', ''), 'valoare_ron' => number_format($p->valoare_ron, 2, '.', ''), 'status_export' => $p->status_export, 'angajat' => $p->angajat, 'xml_filename' => $p->xml_filename);
			}
		}
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = count($data);
		$this->response['recordsFiltered'] = count($data);
		$this->response['data'] = $data;
		return json_encode($this->response);
	}


}
