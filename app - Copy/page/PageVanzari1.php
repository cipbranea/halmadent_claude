<?php
class PageVanzari extends PageBase implements PageModel{


	public $pname = 'vanzari';
	
	
	public $permName = 'PERM_CLIENT';


	public function getCss(){
		return array(
			//'assets/bootstrap-select/css/bootstrap-select',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}


	public function getJs(){
		return array(
			'js/app',
			'js/forms',
			'js/sw2a',
			//'assets/bootstrap-select/js/bootstrap-select',
			//'assets/bootstrap-select/js/i18n/defaults-ro_RO',
			'js/page/'.ucfirst($this->pname),
			'js/page/frm/editClient',
			'js/page/frm/editAdresa',	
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
		
		$s = $this->registry->get("segments");
		$seg = explode('.', $s[1]);
		$this->subpage = $seg[0];
	}
	
	
	/*
	 *
	 * OFERTE
	 *
	 */
	protected function loadGridComenzi(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = ($this->getPost('finalizate') == "true") ? "AND o.status < '3' " : "";
	    
	    //DboComenzi::strictFields(true);
	    
	    $select = "SELECT COUNT(o.comandaid)AS total
				FROM comenzi o, adrese a, clienti c
				WHERE a.adresaid = o.adresaid AND c.clientid = o.clientid " . $finalizate . "AND o.isActive = 1 ";
	    
	    DboComenzi::strictFields(true);
	    $fp = DboComenzi::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "SELECT o.*, a.adresaid AS adresaid, a.adresa1 AS adresa, a.localitate AS localitate, c.*, c.nume AS client, DATE_FORMAT(o.data,'%d.%m.%Y') AS data, '' AS stat
		FROM comenzi o, adrese a, clienti c
		WHERE a.adresaid = o.adresaid AND c.clientid = o.clientid " . $finalizate . "AND o.isActive = 1";
	    
	    //echo $select;
	    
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
	        
	        
	        $fp = DboComenzi::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboContracte::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            
	            //if ($p->status == 0) $stat = '<span class="icon-speech font-blue large-icons with-tip status to-miscari" title="Trimite in lucru"></span>';
	            if ($p->status == 0) $stat = '<a class="dt-button btn green btn-outlines btn-sm with-tip to-miscari" title="Trimite in lucru">depozit</a>';
	            if ($p->status == 1) $stat = '<span class="icon-basket font-red large-icons with-tip status" title="Pregatire"></span>';
	            if ($p->status == 2) $stat = '<span class="icon-speech font-blue large-icons with-tip status" title="Facturare"></span>';
	            if ($p->status == 3) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Finalizata"></span>';
	            
	            $data[] = array (
	                'comandaid' => $p->comandaid,
	                'status' => $stat,
	                'data' => $p->data,
	                'urgent' => '<div class="rateit" data-rateit-value="'.$p->urgent.'" data-rateit-ispreset="true" data-rateit-readonly="true" data-rateit-min="0" data-rateit-max="3" data-rateit-mode="font" style="font-size:20px"></div>',
	                'client' => cleanText($p->client),
	                'localitate' => $p->localitate,
	                'adresa' => $p->adresa,
	                'solicitare' => cleanText($p->solicitare),//$p->solicitare,
	                'valoare' => $p->valoare,
	                'clientid' => $p->clientid,
	                'adresaid' => $p->adresaid,
	                //'urgent' => $p->urgent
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
	
	
	protected function getComanda(){
	    $comandaid = ($this->getPost('comandaid'));
	    $date = array();
	    
	    if ($comandaid != null) {
	        DboComenzi::strictFields(true);
	        $str_sql = "SELECT o.*, DATE_FORMAT(o.data, '%d.%m.%Y') AS data, DATE_FORMAT(o.valabil, '%d.%m.%Y') AS valabil, c.nume AS numeclient
						FROM comenzi o
						LEFT JOIN clienti c ON o.clientid = c.clientid
						LEFT JOIN adrese a ON o.adresaid = a.adresaid
						WHERE o.comandaid = '" . $comandaid . "'";
	        
	        $pac = DboComenzi::finder()->findBySQL($str_sql);
	        
	        DboAdrese::strictFields(true);
	        $p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);
	        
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
	
	
	protected function saveComanda(){
	    // validez prima data drepturile pe CRUD
	    DboComenzi::strictFields(false);
	    //$pac = ($this->getPost("lucrareid")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
	    if ($this->getPost("comandaid")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        $pac = DboComenzi::finder()->findBycomandaid($this->getPost("comandaid"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboComenzi();
	    }
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('clientid','adresaid','angajatid','data','tip'));//
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    $pac->tip = $this->getPost('tip');
	    $pac->angajatid = $this->getPost('angajatid');
	    $pac->clientid = $this->getPost('clientid');
	    $pac->adresaid = $this->getPost('adresaid');
	    $pac->livrare_adresaid = $this->getPost('livrare_adresaid');
	    $pac->data = datefmt($this->getPost('data'), "Y-m-d");
	    $pac->urgent = $this->getPost('urgent');
	    if($this->getPost('valabil')) $pac->valabil = datefmt($this->getPost('valabil'), "Y-m-d");
	    $pac->solicitare = $this->getPost('solicitare');
	    $pac->valoare = $this->getPost('valoare');
	    $pac->plata = $this->getPost('plata');
	    $pac->status = $this->getPost('status');
	    $pac->isActive = 1;
	    
	    $pac->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['comandaid'] = $pac->comandaid;
	    return json_encode($this->response);
	}
	
	
	protected function deleteComanda()	{
	    //$this->operationPerm(PERM_FISASERVICE, 'D');
	    //$this->userPerm( $this->getPost("serviceid") );
	    
	    DboComenzi::strictFields(false);
	    $pac = DboComenzi::finder()->findBycomandaid($this->getPost("comandaid"));
	    $pac->isActive = 0;
	    $pac->save();
	    
	    $sql_man_det = sprintf("UPDATE comenzi_det SET isActive = 0 WHERE comandaid = '%s'", $this->getPost("comandaid"));
	    $det_man_det = DboComenzi_det::finder()->findAllbySql($sql_man_det);
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	/*** detalii comanda ****/
	
	protected function loadGridDetComenzi(){
	    
	    $comandaid = $this->getPost('comandaid');
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $select = "SELECT count(DISTINCT(od.comanda_det_id)) as total
				FROM comenzi_det od
				LEFT JOIN articole a ON od.articolid = a.articolid
				WHERE od.isActive = 1 AND od.comandaid = '" . $comandaid ."'";
	    //echo $select;
	    
	    DboComenzi_det::strictFields(true);
	    $fp = DboComenzi_det::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "SELECT od.*, a.*
				FROM comenzi_det od
				LEFT JOIN articole a ON od.articolid = a.articolid
				WHERE od.isActive = 1 AND od.comandaid = '" . $comandaid ."'";	 
	    
	    $select = "SELECT od.* FROM comenzi_det od
				WHERE od.isActive = 1 AND od.comandaid = '" . $comandaid ."'";
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value'])){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //$where = "WHERE ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        
	        $fp = DboOferte_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    $fp = DboComenzi_det::finder()->findAllBySql($sql);
	    $data = array();
	    
	    
	    
	    if( count($fp) > 0 ){       
	        
	        foreach($fp as $p){
	            
	            $denumire = ($p->comanda == 1) ? '<span style="color:red;">'.cleanText($p->denumire).'</span>' : $p->denumire;
	            
	            $data[] = array (
	                'comanda_det_id' => $p->comanda_det_id,
	                'articolid' => $p->articolid,
	                'denumire' => cleanText($denumire),
	                'cant' => $p->cant,
	                'pret' => number_format($p->pret, 2),
	                'pretEuro' => number_format($p->pretEuro, 2),
	                'garantie' => $p->garantie,
	                'comanda' => $p->comanda,
	                'observatii' => cleanText($p->observatii),
	                //'denumire' => $p->denumire,
	                'serie' => $p->serie,
	                'ext_articolid' => $p->ext_articolid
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
	
	
	protected function saveDetComenzi(){
	    
	    // validez prima data drepturile pe CRUD
	    DboComenzi_det::strictFields(false);
	    if ($this->getPost("comanda_det_id")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        $pac = DboComenzi_det::finder()->findBycomanda_det_id($this->getPost("comanda_det_id"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboComenzi_det();
	    }
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('articolid','cant'));
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    $pac->comandaid = $this->getPost('comandaid');
	    $pac->articolid = $this->getPost('articolid');
	    $pac->ext_articolid = $this->getPost('ext_articolid');
	    $pac->denumire = $this->getPost('denumire');
	    $pac->cant = $this->getPost('cant');
	    $pac->pret = $this->getPost('pret');
	    $pac->pretEuro = $this->getPost('pretEuro');
	    $pac->garantie = $this->getPost('garantie');
	    $pac->serie = $this->getPost('serie');
	    $pac->comanda = $this->getPost('comanda');
	    $pac->observatii = $this->getPost('observatii');
	    $pac->save();
	    
	    DboArticole::strictFields(true);
	    $sql = "UPDATE articole SET pret = IF(pret = '0', '".$this->getPost('pret')."', pret),  
                pretEuro = IF(pretEuro = '0', '".$this->getPost('pretEuro')."', pretEuro)
                WHERE articolid = '" . $this->getPost('articolid') . "'";
	    $art = DboArticole::finder()->findBySql($sql);
	   
	    
	    //if ($tot_comp > 0) $this->saveCompDetOferte($this->getPost('of_articolid'), $this->getPost('ofertaid'));
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['comanda_det_id'] = $pac->comanda_det_id;
	    return json_encode($this->response);
	}
	
	
	protected function deleteDetComenzi()	{
	    //$this->operationPerm(PERM_FISASERVICE, 'D');
	    //$this->userPerm( $this->getPost("det_serviceid") );
	    
	    DboComenzi_det::strictFields(false);
	    $pac = DboComenzi_det::finder()->findBycomanda_det_id($this->getPost("comanda_det_id"));
	    $pac->isActive = 0;
	    $pac->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	/*
	 *
	 * END COMENZI
	 *
	 */
	
	/*
	 * 
	 * OFERTE
	 * 
	 */
	protected function loadGridOferte(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND o.status = '0' " : "";
		
		DboSolicitari::strictFields(true);

		$select = "SELECT COUNT(o.ofertaid)AS total
				FROM oferte o, adrese a, clienti c
				WHERE a.adresaid = o.adresaid AND c.clientid = o.clientid " . $finalizate . "AND o.isActive = 1 ";
			
		DboOferte::strictFields(true);
		$fp = DboOferte::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT o.*, a.*, c.*, c.nume AS client, DATE_FORMAT(o.data,'%d.%m.%Y') AS data
		FROM oferte o, adrese a, clienti c
		WHERE a.adresaid = o.adresaid AND c.clientid = o.clientid " . $finalizate . "AND o.isActive = 1";
	
		//echo $select;
	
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
						'ofertaid' => $p->ofertaid,						
						'data' => $p->data,						
						'client' => $p->client,
						'localitate' => $p->localitate,
						'adresa' => $p->adresa1,
				        'solicitare' => cleanText($p->solicitare),//$p->solicitare,
						'valoare' => $p->valoare,
						'clientid' => $p->clientid,
						'adresaid' => $p->adresaid,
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
	
	
	protected function getOferta(){
		$ofertaid = ($this->getPost('ofertaid'));
	
		if ($ofertaid != null) {
			DboOferte::strictFields(true);
			$str_sql = "SELECT o.*, DATE_FORMAT(o.data, '%d.%m.%Y') AS data, DATE_FORMAT(o.valabil, '%d.%m.%Y') AS valabil, c.nume AS numeclient
						FROM oferte o
						LEFT JOIN clienti c ON o.clientid = c.clientid
						LEFT JOIN adrese a ON o.adresaid = a.adresaid
						WHERE o.ofertaid = '" . $ofertaid . "'";

			$pac = DboOferte::finder()->findBySQL($str_sql);
	
			DboAdrese::strictFields(true);
			$p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);
	
			if (!empty($p)) {
				$this->response['date'] = $p;
			}
	
			$this->response['rows'] = $pac;
		}
		else {
			$this->response['success'] = FALSE;
		}
		return json_encode($this->response);
	
	}
	
	
	protected function saveOferta(){
		// validez prima data drepturile pe CRUD
		DboOferte::strictFields(false);
		//$pac = ($this->getPost("lucrareid")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
		if ($this->getPost("ofertaid")) {
			//$this->userPerm( $this->getPost("serviceid") );
			//$this->operationPerm(PERM_FISASERVICE, 'U');
			$pac = DboOferte::finder()->findByofertaid($this->getPost("ofertaid"));
		}
		else {
			//$this->operationPerm(PERM_FISASERVICE, 'C');
			$pac = new DboOferte();
		}
	
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
	
		$this->valid->filled_out(array('clientid','adresaid','angajatid','data'));//
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
	
		$pac->angajatid = $this->getPost('angajatid');
		$pac->clientid = $this->getPost('clientid');
		$pac->adresaid = $this->getPost('adresaid');
		$pac->livrare_adresaid = $this->getPost('livrare_adresaid');
		$pac->data = datefmt($this->getPost('data'), "Y-m-d");		
		$pac->valabil = datefmt($this->getPost('valabil'), "Y-m-d");
		$pac->solicitare = $this->getPost('solicitare');
		$pac->valoare = $this->getPost('valoare');
		$pac->status = $this->getPost('status');
		$pac->isActive = 1;
	
		$pac->save();
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['ofertaid'] = $pac->ofertaid;
		return json_encode($this->response);
	}
	
	
	protected function deleteOferta()	{
		//$this->operationPerm(PERM_FISASERVICE, 'D');
		//$this->userPerm( $this->getPost("serviceid") );
	
		DboOferte::strictFields(false);
		$pac = DboOferte::finder()->findByofertaid($this->getPost("ofertaid"));
		$pac->isActive = 0;
		$pac->save();
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	/*** detalii oferta ****/
	
	protected function loadGridDetOferte(){
	
		$ofertaid = $this->getPost('ofertaid');
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$select = "SELECT count(DISTINCT(od.of_det_id)) as total
				FROM oferte_det od
				LEFT JOIN articole a ON od.of_articolid = a.articolid
				WHERE od.isActive = 1 AND od.ofertaid = '" . $ofertaid ."'";
		//echo $select;
	
		DboOferte_det::strictFields(true);
		$fp = DboOferte_det::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT od.*, a.*
				FROM oferte_det od
				LEFT JOIN articole a ON od.of_articolid = a.articolid
				WHERE od.isActive = 1 AND od.ofertaid = '" . $ofertaid ."'";
	
	
	
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value'])){
	
			/* WHERE Clause for searching */
			for($i=0 ; $i<count($_POST['columns']);$i++){
				$column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
				if ($_POST['columns'][$i]['searchable'] == 'true') {
					$where[]="$column like '%".$_POST['search']['value']."%'";
				}
			}
			//$where = "WHERE ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			$where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			/* End WHERE */
	
			$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	
	
			$fp = DboOferte_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
	
		$fp = DboOferte_det::finder()->findAllBySql($sql);
		$data = array();
	
	
		if( count($fp) > 0 ){
				
			
			foreach($fp as $p){
	
			    $of_denumire = ($p->of_comanda == 1) ? '<span style="color:red;">'.cleanText($p->of_denumire).'</span>' : $p->of_denumire;
	
				$data[] = array (
						'of_det_id' => $p->of_det_id,
						'of_articolid' => $p->of_articolid,
						'of_denumire' => $of_denumire,
						'of_cant' => $p->of_cant,
						'of_pret' => number_format($p->of_pret, 2),
						'of_pretEuro' => number_format($p->of_pretEuro, 2),						
						'of_garantie' => $p->of_garantie,
						'of_comanda' => $p->of_comanda,
				        'of_observatii' => cleanText($p->of_observatii),
				        'denumire' => cleanText($p->of_denumire),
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
	
	
	protected function saveDetOferte(){
		
		$tot_comp = 0;
		
		// validez prima data drepturile pe CRUD
		DboOferte_det::strictFields(false);
		if ($this->getPost("of_det_id")) {
			//$this->userPerm( $this->getPost("serviceid") );
			//$this->operationPerm(PERM_FISASERVICE, 'U');
			$pac = DboOferte_det::finder()->findByof_det_id($this->getPost("of_det_id"));
		}
		else {
			//$this->operationPerm(PERM_FISASERVICE, 'C');
			$pac = new DboOferte_det();
			DboArt_det::strictFields(true);
			$comp = DboArt_det::finder()->findBySQL("SELECT count(art_det_id) AS total FROM art_det WHERE art_det_parent = '".$this->getPost('of_articolid')."'");
			$tot_comp = $comp->total;
			//echo $tot_comp;
		}
	
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
	
		$this->valid->filled_out(array('of_articolid','of_cant'));
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
			
		$pac->ofertaid = $this->getPost('ofertaid');
		$pac->of_articolid = $this->getPost('of_articolid');
		$pac->of_ext_articolid = $this->getPost('of_ext_articolid');;
		$pac->of_parent = $this->getPost('of_parent');
		$pac->of_denumire = $this->getPost('of_denumire');
		$pac->of_cant = $this->getPost('of_cant');
		$pac->of_pret = $this->getPost('of_pret');
		$pac->of_pretEuro = $this->getPost('of_pretEuro');
		$pac->of_garantie = $this->getPost('of_garantie');
		$pac->of_comanda = $this->getPost('of_comanda');
		$pac->of_observatii = $this->getPost('of_observatii');
		$pac->save();
		
		if ($tot_comp > 0) $this->saveCompDetOferte($this->getPost('of_articolid'), $this->getPost('ofertaid'));
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['of_det_id'] = $pac->of_det_id;
		return json_encode($this->response);
	}
	
	
	protected function deleteDetOferte()	{
	    //$this->operationPerm(PERM_FISASERVICE, 'D');
	    //$this->userPerm( $this->getPost("det_serviceid") );
	    
	    DboOferte_det::strictFields(false);
	    $pac = DboOferte_det::finder()->findByof_det_id($this->getPost("of_det_id"));
	    $pac->isActive = 0;
	    $pac->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	/*
	 * 
	 * END OFERTE
	 * 
	 */
	
	
	protected function saveCompDetOferte($articolid, $ofertaid){		
		
		$data = array();
		// caut compunerea lui
		DboArticole::strictFields(true);
		$str_sql = "select ad.art_det_id, a.articolid, a.ext_articolid, a.denumire, ad.art_det_pret, ad.art_det_cant, ad.art_det_pretEuro
					FROM articole a
					LEFT JOIN art_det ad ON ad.art_det_child = a.articolid
					WHERE ad.art_det_parent = '".$articolid."'";
		$comp = DboArticole::finder()->findAllBySQL($str_sql);

		
		if (count($comp) > 0){
			foreach($comp as $p){
				$pac = new DboOferte_det();
				$pac->ofertaid = $ofertaid;
				$pac->of_articolid = $p->articolid;
				$pac->of_ext_articolid = $p->ext_articolid;
				$pac->of_parent = $articolid;
				$pac->of_denumire = $p->denumire;
				$pac->of_cant = $p->art_det_cant;
				$pac->of_pret = $p->art_det_pret;
				$pac->of_pretEuro = $p->art_det_pretEuro;				
				$pac->save();
				/*
				$data[] = array (
						'art_det_id' => $p->art_det_id,
						'art_det_child' => $p->articolid,
						'art_det_ext_articolid' => $p->ext_articolid,
						'art_det_denumire' => $p->denumire,
						'art_det_pret' => number_format($p->art_det_pret, 2),
						'art_det_cant' => $p->art_det_cant,
						'art_det_pretEuro' => number_format($p->art_det_pretEuro, 2),
				);
				*/
			}
		};
	}
	
	
	public function exportFactura(){
	    
	    $comandaid = $this->getPost('comandaid');
	    
	    DboComenzi::strictFields(true);
	    $s = DboComenzi::finder()->findBycomandaid($comandaid);
	    
	    DboSetari::strictFields(true);
	    $a = DboSetari::finder()->findByset_name('company');
	    $fur = json_decode(stripslashes($a->set_option), true);
	    
	    DboClienti::strictFields(true);
	    $str_sql = "SELECT c.*, a.*
			 FROM clienti c, adrese a WHERE c.clientid = '" . $s->clientid . "'
			 AND a.clientid = c.clientid AND a.sediu = 1 AND c.isActive = 1";
	    $cli = DboClienti::finder()->findBySQL($str_sql);
	    $cif = str_replace("RO", "", $fur["cf"]);
	    
	    //detalii fisa
	    $select = "SELECT cd.*, a.*, cd.pret AS pRon, cd.pretEuro AS pEuro, cd.serie AS sn, cd.cant AS cantitate
				FROM comenzi_det cd
				LEFT JOIN articole a ON cd.articolid = a.articolid
				WHERE cd.isActive = 1 AND cd.comandaid = '" . $comandaid ."'";
	    $det = DboComenzi::finder()->findAllBySql($select);
	    $i = 1;
	    $cont = array();
	    //echo $this->getRep('global','CursEuro');
	    $tot_fact = 0;
	    $tot_factTVA = 0;
	    $tot_factFTVA = 0;
	    
	    if( count($det) > 0 ){
	        foreach($det as $p){
	            //echo floatval($p->det_pretEuro) .";";
	            $pret = ($p->pEuro != 0) ? $this->getRep('global','CursEuro') * $p->pEuro : $p->pRon;
	            //echo $pret . ";";
	            $pret_fTVA = $pret / 1.19;
	            $val_fTVA = $pret_fTVA * $p->cantitate;
	            
	            $continut[] = array(
	                "Linie" => array(
	                    "LinieNrCrt" => $i,
						"Gestiune" => "MEDISERVIS",
	                    "Descriere" => cleanText($p->denumire),
	                    "CodArticolFurnizor" => $p->ext_articolid,
	                    "CodArticolClient" => $p->ext_articolid,
	                    "CodBare" => "",
	                    "InformatiiSuplimentare" => $p->sn,
	                    "UM" => "buc",
	                    "Cantitate" => number_format($p->cantitate, 3, '.', ''),
	                    "Pret" => number_format($pret_fTVA, 2, '.', ''),
	                    "Valoare" => number_format($val_fTVA, 2, '.', ''),
	                    "ProcTVA" => "19",
	                    "TVA" => number_format($val_fTVA * 19 /100, 2, '.', '')
	                )
	            );
	            $tot_factFTVA += $val_fTVA;
	            $tot_factTVA += $val_fTVA * 19 /100;
	            $tot_fact += $tot_factFTVA + $tot_factTVA;
	            $i++;
	        }
	    };
	    
	    $factura_array = array();
	    
	    $factura_array = array(
	        "Factura" => array(
	            "Antet" => array(
	                "FurnizorNume" => $fur["numefirma"],
	                "FurnizorCIF" => $cif,
	                "FurnizorNrRegCom" => $fur["reg"],
	                "FurnizorCapital" => "200",
	                "FurnizorAdresa" => $fur["adresa"]. " " .$fur["localitate"] . " " . $fur["judet"],
	                "FurnizorBanca" => $fur["banca"],
	                "FurnizorIBAN" => $fur["cont"],
	                "FurnizorInformatiiSuplimentare" => "",
	                "ClientNume" => $cli->nume,
	                "ClientInformatiiSuplimentare" => "",
	                "ClientCIF" => $cli->cif,
	                "ClientNrRegCom" => $cli->regcom,
	                "ClientAdresa" => $cli->adresa1 . " " . $cli->localitate . " " . $cli->judet,
	                "ClientBanca" => "",
	                "ClientIBAN" => "",
	                "FacturaNumar" => "",
	                "FacturaData" => date('d.m.Y'),
	                "FacturaScadenta" => date('d.m.Y'),
	                "FacturaTaxareInversa" => "Nu",
	                "FacturaTVAIncasare" => "Nu",
	                "FacturaInformatiiSuplimentare" => "CO" . $s->comandaid,
	                "FacturaMoneda" => "RON",
	                "FacturaCotaTVA" => "19",
	                "FacturaGreutate" => "0.000",
	            ),
	            "Detalii" => array(
	                "Continut" => $continut
	            ),
	            "Sumar" => array(
	                "TotalValoare" => number_format($tot_factFTVA, 2, '.', ''),
	                "TotalTVA" => number_format($tot_factTVA, 2, '.', ''),
	                "Total" => number_format($tot_fact, 2, '.', ''),
	            ),
	            "Observatii" => array(
	                "txtObservatii" => "",
	                "SoldClient" => "",
	                "ModalitatePlata" => "",
	            )
	        )
	    );
	    
	    $xml_factura = new SimpleXMLElement("<?xml version=\"1.0\" encoding=\"UTF-8\"?><Facturi></Facturi>");
	    
	    //function call to convert array to xml
	    array_to_xml($factura_array, $xml_factura);
	    
	    //saving generated xml file
	    $xml_file = $xml_factura->asXML(SAGA_IMPORT . "F_".$cif."_CO".$s->comandaid."_".date('d-m-Y').".xml");
	    
	    if($xml_file){
	        $err = false;	        
	        DboComenzi::strictFields(false);
	        $com = DboComenzi::finder()->findBySql("UPDATE comenzi SET status = '3' WHERE comandaid = '" . $this->getPost("comandaid") . "'");
	        
	    }else{
	        $err = true;
	    }
	    
	    $this->response['err'] = $err;
	    return json_encode($this->response);
	}
	
}
		
	