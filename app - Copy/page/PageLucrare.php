<?php


/**
 * page patient. the main page
 */
class PageLucrare extends PageBase implements PageModel{


	public $pname = 'lucrare';
	
	
	public $permName = 'PERM_LUCRARE';


	public function getCss(){
		return array(
			//'js/framework/jquery/jquery-ui-timepicker-addon',
			//'js/framework/jquery.ux/multiselect/jquery.multiselect',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname),
			//'js/framework/jquery.ux/upload-form/css/style',
		);
	}


	public function getJs(){
		return array(
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			'js/page/lucrare/generale',
			'js/page/lucrare/detaliiLucrare',
			//'js/page/frm/editClient',
			//'js/page/frm/editAdresa',
			//'js/page/frm/setariClient_clienti',			
			//'js/page/frm/eventLucrare',
			//'js/page/frm/setariClient',
			//'js/page/frm/Pay',
			//'js/page/frm/imagini',		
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
		require_once APP_PATH . 'lib/UploadHandler.php';				
		$this->securityRedirect('login');
		$this->PageAccess();
		parent::pageData();
	}
	
	
	protected function loadGridLucrari(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
		
		$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND status = '0' " : "";
		$finalizate .= ($this->getRep('user','Acces') > 1) ? "AND ev.eventUser LIKE '%" . $this->getRep('user','UserID') . "%' " : "";
		
		$sql = "
			SELECT COUNT(l.lucrareid) AS total
			FROM lucrari l LEFT JOIN events ev ON l.lucrareid = ev.eventLucrareid
			WHERE l.isActive = 1 " . $finalizate;
		
		//echo $select;
	
		DboLucrari::strictFields(true);
		$fp = DboLucrari::finder()->findBySql($sql);
		$recordsTotal = $fp->total;
		
		$select = "
			SELECT DISTINCT(l.lucrareid) AS lucrareid, l.*, l.clientid AS clientid, l.status AS status, l.achitat AS achitat, 
					c.nume AS nume, c.achitat - c.deplata AS sold, l.adresaid AS adresaid, a.localitate AS localitate, 
					a.adresa1 AS adresa, l.valoare AS valoare, ev.eventStart, 0 AS nrcontract 
			FROM lucrari l
			LEFT JOIN clienti c ON l.clientid = c.clientid
			LEFT JOIN adrese a ON l.adresaid = a.adresaid
			LEFT JOIN events ev ON l.lucrareid = ev.eventLucrareid
			WHERE l.isActive = 1 AND ev.isActive = 1 " . $finalizate;
		
		$select1 = "
		SELECT DISTINCT(l.lucrareid) AS lucrareid, l.*, l.clientid AS clientid, l.status AS status, l.achitat AS achitat, 
				c.nume AS nume, c.achitat - c.deplata AS sold, l.adresaid AS adresaid, a.localitate AS localitate, 
				a.adresa1 AS adresa, l.valoare AS valoare, ev.eventStart, 0 AS nrcontract 
		FROM lucrari l
		LEFT JOIN clienti c ON l.clientid = c.clientid
		LEFT JOIN adrese a ON l.adresaid = a.adresaid
		LEFT JOIN events ev ON l.lucrareid = ev.eventLucrareid
		WHERE l.isActive = 1 " . $finalizate;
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
			//$where = "WHERE ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			$where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			/* End WHERE */
	
			$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)	
				
			$fp = DboLucrari::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}	
		
		//echo $sql;
		$fp = DboLucrari::finder()->findAllBySql($sql);
		$data = array();
						
		
		if( count($fp) > 0 ){
			foreach($fp as $p){
				
				$perc = ($p->countExec != 0) ? ($p->countExec / $p->countTotDet ) * 100 : '0';
				$color = ($p->countOrder != 0) ? 'red' : 'green';
				$programat = ($p->countEvent != 0) ? '<span class="icon-clock" title="Programata" style="margin:0 5px;"></span>' : '';
				
				//if ( ($p[$i]->countExec == $p[$i]->countTotDet) && $p[$i]->countExec >0 ){ //calculat din lucrari
				if ($p->status == 1) {
					//finalizat
					//$status = '<span class="icon16 ok"></span>';
					$status = '<span class="icon-check">';
				}
				else {
					//$status = '<p class="nb-events"><span class="' . $class_color . '" style="width:' . number_format($percent,0) . '%;"></span><span class="perc">' . number_format($percent,0) . ' %</span></p>' . $programat;
					$status = '<div style="display:block;"><div class="progress" style="height:10px;margin-bottom:0;width:75%;display:inline-table;">
                               	<div class="progress-bar '.$color.'" role="progressbar" aria-valuenow="'.$perc.'" aria-valuemin="0" aria-valuemax="100" style="width: '.$perc.'%"></div>
                               </div>'.$programat.'</div>';
				}
				
				//$contract = '';
				if ($p->contractid) $nrcontract = 'C-' . $p->contractid;
				elseif ($p->solicitareid) $nrcontract = 'S-' . $p->solicitareid;
				else $nrcontract = '';
				$contract = ($p->contractid) ? '1' : '0';
				//$contract = ($p->solicitareid && ($contract == '')) ? 'S-' . $p->solicitareid : '';
				$eventStart = ($p->eventStart) ? date('d.m.Y', strtotime($p->eventStart)) : '';
				
				$data[] = array (
						'lucrareid' => $p->lucrareid,
						'nrlucrare' => $p->nrlucrare,
						'status' => $status,
						'clientid' => $p->clientid,
						'nrcontract' => $nrcontract,
						'contract' => $contract,
						'nume' => $p->nume,
						'adresaid' => $p->adresaid,
						'adresa' => $p->adresa,
						'localitate' => $p->localitate,
						'valoare' => $p->valoare,
						//'incasat' => $p->incasat,
						'sold' => $p->sold,
						'eventStart' => $eventStart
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
	

	public function FindContract() {
		$clientid = $this->getPost('clientid');
		
		DboContracte::strictFields(true);
		$sql = "SELECT c.nrcontract, c.contractid, c.adresaid, a.adresa1 FROM contracte c LEFT JOIN adrese a ON c.adresaid = a.adresaid
				WHERE c.clientid = '" . $clientid . "' AND c.isActive = 1";
		$cont = DboContracte::finder()->findAllBySql($sql);
		
		$this->response['data'] = $cont;
		return json_encode($this->response);		
	}
	
	
	protected function getLucrare(){		
		$lucrareid = ($this->getPost('lucrareid'));
		
		if ($lucrareid != null) {
			DboLucrari::strictFields(true);
			$str_sql = "SELECT c.clientid, a.adresaid, l.*, con.nrcontract, c.deplata - c.achitat AS sold, c.nume AS numeclient, c.nume AS nume, a.adresa1 AS locatie 				
			 FROM clienti c, adrese a, lucrari l 
			 LEFT JOIN contracte con ON l.contractid = con.contractid AND con.isActive=1 WHERE l.lucrareid = '" . $lucrareid . "' 
			 AND a.clientid = l.clientid AND c.clientid = l.clientid AND l.isActive = 1";	
			//echo $str_sql;	
			$pac = DboLucrari::finder()->findBySQL($str_sql);
			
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
	
	
	
	protected function saveLucrare(){
		
		// validez prima data drepturile pe CRUD
		
		DboLucrari::strictFields(false);
		//$pac = ($this->getPost("lucrareid")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
		if ($this->getPost("lucrareid")) {
			$this->userPerm( $this->getPost("lucrareid") );
			$this->operationPerm(PERM_LUCRARE, 'U');
			$pac = DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid"));
		}
		else {
			$this->operationPerm(PERM_LUCRARE, 'C');
			$pac = new DboLucrari();
		}
		
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
		
		$this->valid->filled_out(array('clientid', 'adresaid', 'status'));
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		
		if ($this->getPost('contractid') == 0) {
			if(!is_numeric($this->getPost('valoare')))	{
				$ErrFields = array_merge($ErrFields, array('valoare'));
				$err_msg = "Campul trebuie sa fie numeric.";
			}
		}	
		
		if ($this->getPost('status') == '1') {
			// verifica daca trece lucrarea finalizata si are in lucrari_det nebifate
			$det = DboLucrari_det::finder('lucrareid')->findAll("lucrareid = '?' AND data IS NULL AND isActive = 1", $this->getPost("lucrareid")); 
			//echo count($det);		
			if ( count($det) > 0)  {
				$ErrFields = array_merge($ErrFields, array('status'));
				$err_msg = "Aveti manopere neexecutate.";
			}
		}
				
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
		
		$angajatid = array();
		$angajatid = explode(",", $this->getPost('angajatid'));
		
		$pac->nrlucrare = $this->getPost('nrlucrare');
		$pac->clientid = $this->getPost('clientid');
		$pac->adresaid = $this->getPost('adresaid');
		$pac->contractid = $this->getPost('contractid');
		$pac->solicitareid = $this->getPost('solicitareid');
		$pac->tiplucrare = $this->getPost('tiplucrare');
		$pac->angajatid = $this->getPost('angajatid');//$angajatid;
		$pac->status = $this->getPost('status');
		$pac->incasat = $this->getPost('incasat') ? $this->getPost('incasat') : 0;
		$pac->achitat = $this->getPost('achitat') ? $this->getPost('achitat') : 0;
		$pac->estimat = $this->getPost('estimat') ? $this->getPost('estimat') : 0;
		//$pac->valoare = $this->getPost('valoare');
		$pac->deranjament = $this->getPost('deranjament');
		$pac->constatare = $this->getPost('constatare');//(!$this->getPost('constatare')) ? '' : $this->getPost('constatare');
		$pac->remediere = $this->getPost('remediere');
		$pac->observatii = $this->getPost('observatii');
		$pac->isActive = 1;		
		if ($this->getPost('status') == '1') {
			$pac->countOrder = 0;
			$pac->countExec = 0;
			$pac->countMat = 0;
			$pac->countTotDet = 0;
			$pac->countEvent = 0;
		}		
		$pac->save();

		$lucrareid = $pac->lucrareid;

		//daca e din solicitari, fac update
		if ($this->getPost('solicitareid')){
			DboSolicitari::strictFields(false);
			$cont = DboSolicitari::finder()->findBysolicitareid($this->getPost('solicitareid'));
			
			$cont->clientid = $this->getPost('clientid');
			$cont->adresaid = $this->getPost('adresaid');
			$cont->deranjament = $this->getPost('deranjament');
			$cont->observatii = $this->getPost('observatii');
			$cont->status = $this->getPost('status');
			$cont->isActive = 1;		
			$cont->save();	
		}		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['lucrareid'] = $pac->lucrareid;
		return json_encode($this->response);
	}
	
	
	protected function deleteLucrare()	{	
		$this->operationPerm(PERM_LUCRARE, 'D');
		$this->userPerm( $this->getPost("lucrareid") );
		
		DboLucrari::strictFields(false);
		$pac = DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid"));
		$pac->isActive = 0;		
		$pac->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}	
	
	
	
	
	/*
	 * 
	 * DETALII LUCRARE
	 * 
	 */
	
	protected function loadGridDetaliiLucrare(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$lucrareid = ($this->getPost('lucrareid')) ? $this->getPost('lucrareid') : 0;

		DboLucrari_det::strictFields(true);
		$sql = "SELECT COUNT(detaliuid) AS total FROM lucrari_det WHERE lucrareid = " . $lucrareid . " ";
		if($this->getRep('user','Acces') < 2) {
			$sql .= " AND (isActive = 1 OR isActive = 3)";
		}
		else {
			$sql .= " AND isActive = 1";
		}	
	
		DboLucrari_det::strictFields(true);
		$fp = DboLucrari_det::finder()->findBySql($sql);
		$recordsTotal = $fp->total;
	
		//$select = "
		$select = "SELECT l.*, a.nume AS angajat "; 
		//$sql .= "FROM lucrari_det l LEFT JOIN angajati a ON a.angajatid = l.angajatid WHERE lucrareid = " . $lucrareid . " AND l.isActive = 1" . $where;
		$select .= "FROM lucrari_det l LEFT JOIN angajati a ON a.angajatid = l.angajatid WHERE lucrareid = " . $lucrareid . " ";
		if($this->getRep('user','Acces') < 2) {
			$select .= " AND (l.isActive = 1 OR l.isActive = 3)";
		}
		else {
			$select .= " AND l.isActive = 1";
		}
	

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
			//$where = "WHERE ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			$where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			/* End WHERE */
	
			$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	
			$fp = DboLucrari_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
	
		//echo $sql;
		$fp = DboLucrari_det::finder()->findAllBySql($sql);
		$data = array();
		
		$angajat = array();
		DboAngajati::strictFields(true);
		$sql = "SELECT angajatid, nume FROM angajati WHERE isActive=1";
		$an = DboAngajati::finder()->findAllBySql($sql);
			
		for($i=0; $i<count($an); $i++){
			$angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
		}
		
		//print_r( $this->getRep('user','Users') );
	
	
		if( count($fp) > 0 ){
			foreach($fp as $p){
				
				$check = '';
				$disabled = '';
					
				$comanda = ($p->comanda == 1) ? 'for_order' : '';
				if ($p->data) {
					$check = 'checked = "checked"';
					$disabled = 'disabled="disabled"';
				}
				
				$for_delete = ($p->isActive == '3') ? 'for_delete' : '';
				
				$nume_angajati = (strtr($p->angajatid, $angajat) != '0') ? strtr($p->angajatid, $angajat) : '';

	
				$data[] = array (
						'detaliuid' => $p->detaliuid,
						'check' => '<input id="dataid' . $p->detaliuid . '" value="' . $p->detaliuid . '" class="data_check form-control1 form-filters1 input-sm1 checker" type="checkbox" ' . $check . ' ' . $disabled . '/>',
						'comanda' => '<span class="' . $comanda . ' ' . $for_delete . '">' . $p->comanda . '</span>',
						'cat' => $p->cat,
						'angajatid' => $p->angajatid,
						'data' => (strtotime($p->data)) ? date('d.m.Y', strtotime($p->data)) : '',
						'angajat' => $nume_angajati,//$p[$i]->angajat,
						'denumire' => $p->denumire,
						'operatiuneid' => $p->operatiuneid,
						'um' => $p->um,
						'cant' => $p->cant,
						'cost' => $p->cost,
						'pret' => $p->pret,
						'valoare' => $p->valoare,
						'det_observatii' => str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii),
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
	
	protected function LoadGridDetaliiLucrare1(){		
		
		$page = $this->getPost('page') ;
		$rp = $this->getPost('rp');
		$sortname = $this->getPost('sortname');
		$sortorder = $this->getPost('sortorder');

		//$sort = ($sortname) ? "ORDER BY $sortname $sortorder" : "";
		$sort = "ORDER BY data ASC, comanda DESC, FIELD(l.cat, 'mat', 'man')";
		if (!$page) $page = 1;
		if (!$rp) $rp = 10;
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";
		$query = $this->getPost('query');
		$qtype = $this->getPost('qtype');
		$where = "";
		if ($query) $where = " AND $qtype LIKE '%$query%' ";
		
		$lucrareid = ($this->getPost('lucrareid')) ? $this->getPost('lucrareid') : 0;

		DboLucrari_det::strictFields(true);
		$sql = "SELECT * FROM lucrari_det WHERE lucrareid = " . $lucrareid . " ";
		if($this->getRep('user','Acces') < 2) {
			$sql .= " AND (isActive = 1 OR isActive = 3)";
		}
		else {
			$sql .= " AND isActive = 1";
		}
		$sql .= $where;
		//echo $sql;
		$pTotal = DboLucrari_det::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "SELECT l.*, a.nume AS angajat "; 
		//$sql .= "FROM lucrari_det l LEFT JOIN angajati a ON a.angajatid = l.angajatid WHERE lucrareid = " . $lucrareid . " AND l.isActive = 1" . $where;
		$sql .= "FROM lucrari_det l LEFT JOIN angajati a ON a.angajatid = l.angajatid WHERE lucrareid = " . $lucrareid . " ";
		if($this->getRep('user','Acces') < 2) {
			$sql .= " AND (l.isActive = 1 OR l.isActive = 3)";
		}
		else {
			$sql .= " AND l.isActive = 1";
		}
		
		$sql .= "$where $sort $limit";
		//echo $sql;
		$p = DboLucrari_det::finder()->findAllBySql($sql);

		if( $count >0 ) {
			$total_pages = ceil($count/$rp);
		} else {
			$total_pages = 0;
		}
		if ($page > $total_pages){
			$page = $total_pages;
		}

		if (count($p) > 0) {
			

			$angajat = array();
			DboAngajati::strictFields(true);
			$sql = "SELECT angajatid, nume FROM angajati WHERE isActive=1";
			$an = DboAngajati::finder()->findAllBySql($sql);
			
			for($i=0; $i<count($an); $i++){
				$angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
			}
						
			for($i=0; $i<count($p); $i++){	
				
				$check = '';
				$disabled = '';				
			
				$comanda = ($p[$i]->comanda == 1) ? 'for_order' : '';
				if ($p[$i]->data) {
					$check = 'checked = "checked"';
					$disabled = 'disabled="disabled"';
				}
				
				$for_delete = ($p[$i]->isActive == '3') ? 'for_delete' : '';
				
				$nume_angajati = (strtr($p[$i]->angajatid, $angajat) != '0') ? strtr($p[$i]->angajatid, $angajat) : '';				
				
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'detaliuid' => $p[$i]->detaliuid,
								'check' => '<input id="dataid' . $p[$i]->detaliuid . '" value="' . $p[$i]->detaliuid . '" class="data_check" type="checkbox" ' . $check . ' ' . $disabled . '/>',
								'comanda' => '<span class="' . $comanda . ' ' . $for_delete . '">' . $p[$i]->comanda . '</span>',
								'cat' => $p[$i]->cat,
								'angajatid' => $p[$i]->angajatid,
								'data' => (strtotime($p[$i]->data)) ? date('d.m.Y', strtotime($p[$i]->data)) : '',
								'angajat' => $nume_angajati,//$p[$i]->angajat,
								'denumire' => $p[$i]->denumire,
								'operatiuneid' => $p[$i]->operatiuneid,
								'um' => $p[$i]->um,
								'cant' => $p[$i]->cant,
								'cost' => $p[$i]->cost,
								'pret' => $p[$i]->pret,
								'valoare' => $p[$i]->valoare,
								'det_observatii' => str_replace(array('\r\n','\r','\n'), '<br/>', $p[$i]->observatii),//$p[$i]->observatii,//
								),
				);	
			}

			DboLucrari_det::strictFields(true);
			$sql = "SELECT sum(valoare) AS neexecutat FROM lucrari_det WHERE lucrareid = " . $lucrareid . " AND isActive = 1 AND data IS NULL";
			$pTotal = DboLucrari_det::finder()->findBySql($sql);
			$total_neexecutat = $pTotal->neexecutat;
			
		}
		else {
			$rows = 0;
			$total_neexecutat = "0.00";
		}

		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;
		$this->response['total_neexecutat'] = $total_neexecutat;

		return json_encode($this->response);
		//return json_decode(str_replace("\r\n", "<br/>",  json_encode($this->response))); 
	}
	
	
	protected function searchMatMan(){
		
		DboLucrari_det::strictFields(true);	

		if(strlen(trim($this->getPost("search_key")))>0){
			if ($this->getPost("tip_det") == 'man') {
				$man = DboManopere::finder(array('manoperaid'=>'id','denumire'=>'value','cost'=>'cost','pret'=>'pret','um'=>'um'))->findAll("denumire LIKE '%?%' AND isActive=1", $this->getPost("search_key") );
			}
			else {
				$man = DboMateriale::finder(array('materialid'=>'id','denumire'=>'value','cost'=>'cost','pret'=>'pret','um'=>'um'))->findAll("denumire LIKE '%?%' OR cod_int LIKE '%?%' AND isActive=1", $this->getPost("search_key"), $this->getPost("search_key"));
			}
		}
		
		if (!empty($man)) {
			$this->response['date'] = $man;
			return json_encode($this->response);
		}
		
	}
	
	
	protected function saveDetaliiLucrare(){
		
		DboLucrari_det::strictFields(false);		
		if ($this->getPost("detaliuid")) {
			$this->operationPerm(PERM_DET_LUCRARE, 'U');
			$this->userPerm( $this->getPost("lucrareid") );
			$pac = DboLucrari_det::finder()->findBydetaliuid($this->getPost("detaliuid"));
		}
		else {
			$this->operationPerm(PERM_DET_LUCRARE, 'C');
			$this->userPerm( $this->getPost("lucrareid") );
			$pac = new DboLucrari_det();
		}		
		
		$ErrFields = array();
		$ErrMsg = "Va rugam completati informatiile obligatorii.";
		
		if($this->getPost("cat") == '0') $ErrFields[] = 'cat';
		
		$this->valid->filled_out(array('cant', 'pret'));
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		
		$this->valid->valid_number(array('cant', 'pret'));
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
			
		if ($this->getPost('addDetaliu') == 'false') {
			$this->valid->filled_out(array('operatiuneid'));
			if(!$this->valid->isValid()) $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		}
		else {
			$this->valid->filled_out(array('denumire'));
			if(!$this->valid->isValid()) $ErrFields = array_merge($ErrFields, array('operatiuneid'));
		}
		/*
		if ($this->getPost('cat') == 'man') {
			if($this->getPost('l_angajatid') == '0') $ErrFields = array_merge($ErrFields, array('l_angajatid'));
		}
		*/
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $ErrMsg;//"Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}		
		
		// adauga noua inregistrare manopera/material
		if($this->getPost('addDetaliu') == 'true') {			
			if ($this->getPost('cat') == 'mat')	{
				DboMateriale::strictFields(false);
				$mat = new DboMateriale();		
				$mat->denumire = $this->getPost('denumire');
				$mat->cost = $this->getPost('cost');
				$mat->pret = $this->getPost('pret');
				$mat->um = $this->getPost('um');
				$mat->save();		
				$op_id = $mat->materialid;
			}
			if ($this->getPost('cat') == 'man') {
				$man = new DboManopere();
				$man->denumire = $this->getPost('denumire');
				$man->cost = $this->getPost('cost');
				$man->pret = $this->getPost('pret');
				$man->um = $this->getPost('um');
				$man->save();		
				$op_id = $man->manoperaid;
			}			
		}

		$comanda = ( !$this->getPost('comanda') || ($this->getPost('l_angajatid') != 0) || (isset($pac->data)) ) ? 0 : 1;		
		$operatiuneid = (isset($op_id)) ? $op_id : $this->getPost('operatiuneid');
		
		// update pret la materiale, manopere
		if($this->getPost('operatiuneid')) {			
			if ($this->getPost('cat') == 'mat' && $this->getRep('user','Acces') < 2)	{
				DboMateriale::strictFields(false);
				$mat = DboMateriale::finder()->findBymaterialid($this->getPost("operatiuneid"));
				$mat->pret = $this->getPost('pret');
				//$mat->cost = $this->getPost('cost');
				$mat->save();		
			}
			/*
			if ($this->getPost('cat') == 'man') {
				$man = DboManopere::finder()->findBymanoperaid($this->getPost("operatiuneid"));
				$man->pret = $this->getPost('pret');
				$man->save();		
			}
			*/			
		}		
		

		$pac->lucrareid = $this->getPost('lucrareid');
		$pac->data = ($this->getPost('data')) ? datefmt($this->getPost('data'), "Y-m-d") : 'NULL';//'0000:00:00 00:00:00';
		$pac->cat = $this->getPost('cat');
		$pac->comanda = strval($comanda);//$this->getPost('order');
		$pac->operatiuneid = $operatiuneid; //$this->getPost('operatiuneid');
		//$pac->angajatid = $this->getPost('l_angajatid');
		$pac->denumire = $this->getPost('denumire');
		$pac->um = $this->getPost('um');
		$pac->cant = $this->getPost('cant');
		$pac->cost = $this->getPost('cost');		
		$pac->pret = $this->getPost('pret');
		$pac->valoare = floatval($this->getPost('cant')) * floatval($this->getPost('pret'));//$this->getPost('det_valoare');//'0';//floatval($this->getPost('cant')) * floatval($this->getPost('pret'));//$this->getPost('valoare');
		$pac->observatii = $this->getPost('det_observatii');
		$pac->isActive = 1;
		$pac->save();	
		
		$lucrareid = $this->getPost('lucrareid');
		
		/*
		// este deja in trigger
		DboSetari::strictFields(true);
		$sql = "SELECT SUM(valoare) AS cnt FROM lucrari_det WHERE lucrareid = '" . $lucrareid . "' AND data IS NOT NULL AND isActive = 1";
		$pTotal = DboSetari::finder()->findBySql($sql);
		$total = ($pTotal->cnt) ? $pTotal->cnt : 0;		

		DboLucrari::strictFields(false);
		$tot = DboLucrari::finder()->findBylucrareid($lucrareid);
		$tot->valoare = $total;		
		$tot->save();
		*/	

		DboLucrari::strictFields(false);
		$tot = DboLucrari::finder()->findBylucrareid($lucrareid);		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['detaliuid'] = $pac->detaliuid;
		$this->response['valoare'] = $tot->valoare;		
		return json_encode($this->response);
	}
	
	
	protected function deleteDetaliiLucrare(){
		$this->operationPerm(PERM_DET_LUCRARE, 'D');		
				
		$acces = $this->getRep('user','Acces');
		$isActive = ($this->getRep('user','Acces') == 2) ? '3' : '0';
				
		DboLucrari_det::strictFields(false);
		$pac =  DboLucrari_det::finder()->findBydetaliuid($this->getPost("detaliuid"));
		$lucrareid = $pac->lucrareid;		
		$this->userPerm( $lucrareid );
		$pac->isActive = $isActive;//0;
		$pac->save();	
		
		//$lucrareid = $this->getPost('lucrareid');
		
		/*
		//este in trigger
		DboSetari::strictFields(true);
		$sql = "SELECT SUM(valoare) AS cnt FROM lucrari_det WHERE lucrareid = '" . $lucrareid . "' AND data IS NOT NULL AND isActive = 1";
		$pTotal = DboSetari::finder()->findBySql($sql);
		$total = ($pTotal->cnt) ? $pTotal->cnt : 0;	
		*/	

		DboLucrari::strictFields(false);
		$tot = DboLucrari::finder()->findBylucrareid($lucrareid);
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['valoare'] = $tot->valoare;		
		return json_encode($this->response);
	}
	
	
	protected function executeDetLucrare(){
		
		$this->operationPerm(PERM_LUCRARE, 'U');
		$this->operationPerm(PERM_LUCRARE, 'C');		
		
		$exec_ID = $this->getPost('exec_ID');
		
		$this->valid->filled_out(array('exec_data'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = getDictio("Completati data executiei.");
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		DboLucrari_det::strictFields(false);
		$a = DboLucrari_det::finder()->findBydetaliuid($exec_ID);
		
		$lucrareid = $a->lucrareid;
		$this->userPerm( $lucrareid );
		
		$a->data = datefmt($this->getPost('exec_data'),"Y-m-d");
		$a->angajatid = $this->getPost('exec_eventUser');	
		$a->comanda = 0;
		$a->isActive = 1;	
		$a->save();		
		
		
		/*
		// este in trigger
		DboSetari::strictFields(true);
		$sql = "SELECT SUM(valoare) AS cnt FROM lucrari_det WHERE lucrareid = '" . $lucrareid . "' AND data IS NOT NULL AND isActive = 1";
		$pTotal = DboSetari::finder()->findBySql($sql);
		$total = ($pTotal->cnt) ? $pTotal->cnt : 0;	
		*/	

		DboLucrari::strictFields(false);
		$tot = DboLucrari::finder()->findBylucrareid($lucrareid);

		$this->response['valoare'] = $tot->valoare;		
        return json_encode($this->response); 
	}
	
	
	
	protected function LoadGridIncasari(){		
		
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
		
		$lucrareid = ($this->getPost('lucrareid')) ? $this->getPost('lucrareid') : 0;

		DboIncasari::strictFields(true);
		$sql = "SELECT * FROM incasari WHERE inc_lucrareid = " . $lucrareid . " AND inc_incasat > inc_achitat AND isActive = 1";// . $where;
		$pTotal = DboLucrari_det::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql .= " $sort $limit";
		//echo $sql;
		$p = DboLucrari_det::finder()->findAllBySql($sql);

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
								'inc_id' => $p[$i]->inc_id,
								'inc_data' => (strtotime($p[$i]->inc_data)) ? date('d.m.Y', strtotime($p[$i]->inc_data)) : '',
								'inc_incasat' => $p[$i]->inc_incasat - $p[$i]->inc_achitat,
								),
				);
			}			
		}
		else {
			$rows = 0;
		}

		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;

		return json_encode($this->response);
	}
	
	
	
	public function PayLucrare(){
		/*
		 * Tip achitari: BON-bon, CHIT-chitanta, OP-ordin plata
		 * 
		 */
		
		$this->operationPerm(PERM_LUCRARE, 'U');
		$this->operationPerm(PERM_LUCRARE, 'C');	
		$this->userPerm( $this->getPost('lucrareid') );

	
		$this->valid->filled_out(array('pay_amount','pay_date','pay_type'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Nu ati completat toate datele.";
			$this->response['errFields'] = $this->valid->getErrFields();
			return json_encode($this->response);
		}
		
		if ($this->getPost('pay_type') != 'INC' ){
			$this->valid->filled_out(array('pay_doc'));
			if(!$this->valid->isValid()) {
				$this->response['err'] = TRUE;
				$this->response['msg'] = "Nu ati completat toate datele.";
				$this->response['errFields'] = $this->valid->getErrFields();
				return json_encode($this->response);
			}			
		}
		
		$this->valid->valid_number('pay_amount');
		if(!$this->valid->isValid()){	
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Suma introdusa nu este valida.";
			$this->response['errFields'] = $this->valid->getErrFields();
			return json_encode($this->response);		
		}
		
		//$obs = $numepacient . ' - incasare tratamente';
		if ($this->getPost('pay_type') != 'INC' ) {
			DboChitante::strictFields(false);
			$ev = new DboChitante();
	
			$ev->factura = $this->getPost('lucrareid');
			$ev->chitanta = $this->getPost('pay_doc');
			$ev->tipchit = $this->getPost('pay_type');
			$ev->clientid = $this->getPost('clientid');
			$ev->partener = $this->getPost('clientid');
			$ev->datachit = datefmt($this->getPost('pay_date'), "Y-m-d");
			$ev->incasat = $this->getPost('pay_amount');
			$ev->save();
			
						
			// reduc valorile achitate din incasari
			DboLucrari::strictFields(true);
			//$sql = "SELECT * FROM incasari WHERE inc_lucrareid = '" . $this->getPost('lucrareid') . "' AND inc_incasat > inc_achitat AND isActive=1 ORDER BY FIELD(inc_id, " . rtrim($this->getPost('pay_ids'), ",") . ")";
			
			$sql = "SELECT * FROM incasari WHERE inc_lucrareid = '" . $this->getPost('lucrareid') . "' AND FIND_IN_SET(inc_id, '" . rtrim($this->getPost('pay_ids'), ",") . "') AND inc_incasat > inc_achitat AND isActive=1 ORDER BY inc_id";
			$p = DboLucrari::finder()->findAllBySql($sql); 
			//echo $sql;
			if (count($p) > 0) {
				$rest = $this->getPost('pay_amount');		
				for($i=0; $i<count($p) && $rest != 0; $i++){					
					
					$rest = $rest - ($p[$i]->inc_incasat - $p[$i]->inc_achitat);
					
					if($rest > 0 || $rest == 0){
						DboIncasari::strictFields(false);
						$inc = DboIncasari::finder()->findByinc_id($p[$i]->inc_id); 
						$inc->inc_achitat = $inc->inc_incasat - $inc->inc_achitat;// + $rest;
						$inc->save(); 
					}
					else {
						DboIncasari::strictFields(false);
						$inc = DboIncasari::finder()->findByinc_id($p[$i]->inc_id); 
						$inc->inc_achitat =  $p[$i]->inc_achitat + $rest + $p[$i]->inc_incasat;
						$inc->save(); 
					}
					
					
				}
			}
			
		}
		else {
			DboIncasari::strictFields(false);
			$ev = new DboIncasari();
			
			$ev->inc_data = datefmt($this->getPost('pay_date'), "Y-m-d");
			$ev->inc_lucrareid = $this->getPost('lucrareid');
			$ev->inc_clientid = $this->getPost('clientid');
			$ev->inc_incasat = $this->getPost('pay_amount');
			$ev->save();
			
			DboLucrari::strictFields(true);
			$sql = "UPDATE lucrari SET incasat = incasat + '" . $this->getPost('pay_amount') . "' WHERE lucrareid = '" . $this->getPost('lucrareid') . "' AND isActive = 1";
			$pTotal = DboEvents::finder()->findBySql($sql);
		}	
			
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
		
	}
	
	
	/*
	 * 
	 * Event Lucrare
	 * 
	 */
	protected function LoadGridEventLucrare(){		
		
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
		
		$lucrareid = ($this->getPost('lucrareid')) ? $this->getPost('lucrareid') : 0;
		$proprii = ($this->getRep('user','Acces') > 1) ? "AND eventUser LIKE '%" . $this->getRep('user','UserID') . "%' " : ""; 

		DboEvents::strictFields(true);
		$sql = "SELECT * FROM events WHERE eventLucrareid = '" . $lucrareid . "' AND isActive = 1 " . $proprii . $where;
		$pTotal = DboEvents::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "SELECT * FROM events WHERE eventLucrareid = '" . $lucrareid . "' AND isActive = 1 " . $proprii . $where;
		$sql .= " $sort $limit";
		//echo $sql;
		$p = DboEvents::finder()->findAllBySql($sql);

		if( $count >0 ) {
			$total_pages = ceil($count/$rp);
		} else {
			$total_pages = 0;
		}
		if ($page > $total_pages){
			$page = $total_pages;
		}
		

		$angajat = array();
		DboAngajati::strictFields(true);
		$sql = "SELECT angajatid, nume FROM angajati WHERE isActive=1";
		$an = DboAngajati::finder()->findAllBySql($sql);
		
		for($i=0; $i<count($an); $i++){
			$angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
		}		

		if (count($p) > 0) {
						
			for($i=0; $i<count($p); $i++){
				$ore = '';
				$efectiv = '';
				if($p[$i]->efectivStart && $p[$i]->efectivStart) {
					//$datetime1 = date_create($p[$i]->efectivStart);
					//$datetime2 = date_create($p[$i]->efectivEnd);
					//$interval = date_diff($datetime1, $datetime2);
					//$ore = $interval->format('%H:%I');
					$datetime1 = DateTime::createFromFormat('Y-m-d H:i:??', $p[$i]->efectivStart); 
					$datetime2 = DateTime::createFromFormat('Y-m-d H:i:??', $p[$i]->efectivEnd);
					$interval = date_diff($datetime1, $datetime2);
					//$ore = ($interval->format('%I') < 30) ? $interval->format('%H') : $interval->format('%H') + 1;
					$ore = $interval->format('%H:%I');					
					$efectiv = date('H:i', strtotime($p[$i]->efectivStart)) . " - " . date('H:i', strtotime($p[$i]->efectivEnd));
				}
				//echo $ore;
				$nume_angajati = strtr($p[$i]->eventUser,$angajat);
				
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'eventId' => $p[$i]->eventId,
								'eventStart_h' => date('d.m.Y H:i', strtotime($p[$i]->eventStart)),
								'eventEnd_h' => date('d.m.Y H:i', strtotime($p[$i]->eventEnd)),
								'eventStart' => date('d.m.Y', strtotime($p[$i]->eventStart)),
								'programat' => date('H:i', strtotime($p[$i]->eventStart)) . " - " . date('H:i', strtotime($p[$i]->eventEnd)),
								'efectivStart' => ($p[$i]->efectivStart) ? date('d.m.Y H:i', strtotime($p[$i]->efectivStart)) : '',
								'efectivEnd' => ($p[$i]->efectivEnd) ? date('d.m.Y H:i', strtotime($p[$i]->efectivEnd)) : '',
								'efectiv' => $efectiv,
								'ore' => $ore,
								'eventUser' => $p[$i]->eventUser,
								'angajati' => $nume_angajati,
								'angajatid' => $p[$i]->eventUser,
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
	
	
	
	protected function saveEventLucrare(){
		$ErrFields = array();		
			
		$this->userPerm( $this->getPost('lucrareid') );
		$this->operationPerm(PERM_LUCRARE, 'U');
		
		DboEvents::strictFields(false);
		if($this->getPost("eventId")) {
			//$this->operationPerm(PERM_PROGRAMARI, 'U');
			$ev = DboEvents::finder()->findByeventId($this->getPost("eventId"));	
		}
		else {
			$this->operationPerm(PERM_PROGRAMARI, 'C');
			$ev = new DboEvents();
		}		

		
		if (!is_array($this->getPost("tehnicieni"))) {
			$eventUser = $this->getPost("tehnicieni");	
		}
		else {
			$eventUser = implode(",",$this->getPost("tehnicieni"));	
		}			
		//if(!$eventUser)	$ErrFields = array_merge($ErrFields, array('tehnicianid'));
		
		if ($this->hasPerm(PERM_PROGRAMARI, 'C') && $this->hasPerm(PERM_PROGRAMARI, 'U') ){
		//if ($this->hasPerm(PERM_PROGRAMARI, 'C') ){
			$this->valid->filled_out(array('eventStart','eventEnd','tehnicieni'));
			if(!$this->valid->isValid()) $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		}

		if ($this->getPost('efectivStart') || $this->getPost('efectivEnd')) {
			$this->valid->filled_out(array('efectivEnd','efectivStart'));
			if(!$this->valid->isValid()) $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		}

		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}		
		
		if ($this->hasPerm(PERM_PROGRAMARI, 'U')){
			$ev->eventLucrareid = $this->getPost('lucrareid');
			$ev->eventClientid = $this->getPost('clientid');
			$ev->eventAdresaid = $this->getPost('adresaid');
			$ev->eventStart = datefmt($this->getPost('eventStart'), "Y-m-d H:i:s");
			$ev->eventEnd = datefmt($this->getPost('eventEnd'), "Y-m-d H:i:s");
			$ev->eventUser = $eventUser;//$this->getPost('eventUser');
			$ev->eventBy = $this->getRep('user','UserID');
			$ev->eventMade = date("Y-m-d H:i:s");
			$ev->isActive = 1;
		}
		
		$ev->efectivStart = datefmt($this->getPost('efectivStart'), "Y-m-d H:i:s");
		$ev->efectivEnd = datefmt($this->getPost('efectivEnd'), "Y-m-d H:i:s");
		$ev->save();	
			
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['eventId'] = $ev->eventId;		
		return json_encode($this->response);
	}
	
	
	protected function deleteEventLucrare(){
		
		$this->operationPerm(PERM_LUCRARE, 'U');
		$this->operationPerm(PERM_PROGRAMARI, 'D');
		
		DboEvents::strictFields(false);
		$pac =  DboEvents::finder()->findByeventId($this->getPost("eventId"));
		
		$lucrareid = $pac->eventLucrareid;
		$this->userPerm( $lucrareid );
		$pac->isActive = 0;
		$pac->save();		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare a fost stearsa !";
	
		return json_encode($this->response);
	}
	
	/*
	 * 
	 * Event lucrare
	 * 
	 */
	
	
	
	
	
	/*
	 * 
	 * Config client
	 * 
	 */
	protected function LoadGridConfigClient(){		
		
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
		
		$clientid = $this->getPost('clientid');
		$adresaid = $this->getPost('adresaid');
		$lucrareid = $this->getPost('lucrareid');
		
		DboLucrari::strictFields(true);
		$ev = DboLucrari::finder(array('clientid','adresaid'))->findBylucrareid($this->getPost("lucrareid"));
		//print_r($ev);
		if($ev){
			$clientid = $ev->clientid;
			$adresaid = $ev->adresaid;
		}

		DboSetari_client::strictFields(true);
		$sql = "SELECT * FROM setari_client WHERE clientid = '" . $clientid . "' AND adresaid = '" . $adresaid . "' AND isActive = 1 " . $where;
		$pTotal = DboEvents::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "SELECT * FROM setari_client WHERE clientid = '" . $clientid . "' AND adresaid = '" . $adresaid . "' AND isActive = 1 " . $where;
		$sql .= " $sort $limit";
		//echo $sql;
		$p = DboSetari_client::finder()->findAllBySql($sql);

		if( $count >0 ) {
			$total_pages = ceil($count/$rp);
		} else {
			$total_pages = 0;
		}
		if ($page > $total_pages){
			$page = $total_pages;
		}
		

		$angajat = array();
		DboAngajati::strictFields(true);
		$sql = "SELECT angajatid, nume FROM angajati WHERE isActive=1";
		$an = DboAngajati::finder()->findAllBySql($sql);
		
		for($i=0; $i<count($an); $i++){
			$angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
		}		

		if (count($p) > 0) {
						
			for($i=0; $i<count($p); $i++){
				
				//$nume_angajati = strtr($p[$i]->eventUser,$angajat);
				
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'setclient_id' => $p[$i]->setclient_id,
								'tip' => $p[$i]->tip,
								'model' => $p[$i]->model,
								'sn' => $p[$i]->sn,
								'ip' => $p[$i]->ip,
								'gateway' => $p[$i]->gateway,
								'port' => $p[$i]->port,
								'user' => $p[$i]->user,
								'user_pass' => $p[$i]->user_pass,
								'master_pass' => $p[$i]->master_pass,
								'observatii' => str_replace(array('\r\n','\r','\n'), '<br/>', $p[$i]->observatii)//$p[$i]->observatii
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
	
	
	
	protected function saveConfigClient(){
		$ErrFields = array();		
			
		//$this->userPerm( $this->getPost('lucrareid') );
		$this->operationPerm(PERM_LUCRARE, 'U');
		
		DboSetari_client::strictFields(false);
		if($this->getPost("setclient_id")) {
			//$this->operationPerm(PERM_PROGRAMARI, 'U');
			$ev = DboSetari_client::finder()->findBysetclient_id($this->getPost("setclient_id"));	
		}
		else {
			$this->operationPerm(PERM_LUCRARE, 'C');
			$ev = new DboSetari_client();
		}		

		/*
		if (!is_array($this->getPost("tehnicieni"))) {
			$eventUser = $this->getPost("tehnicieni");	
		}
		else {
			$eventUser = implode(",",$this->getPost("tehnicieni"));	
		}			
		*/
		
		if ($this->hasPerm(PERM_LUCRARE, 'C') && $this->hasPerm(PERM_LUCRARE, 'U') ){
			$this->valid->filled_out(array('tip','model'));
			if(!$this->valid->isValid()) $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		}
		/*
		if ($this->getPost('efectivStart') || $this->getPost('efectivEnd')) {
			$this->valid->filled_out(array('efectivEnd','efectivStart'));
			if(!$this->valid->isValid()) $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		}
		*/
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
		
		//$lucrareid = $pac->eventLucrareid;
		//$this->userPerm( $lucrareid );
		$pac->isActive = 0;
		$pac->save();		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare a fost stearsa !";
	
		return json_encode($this->response);
	}
	
	/*
	 * 
	 * config client
	 * 
	 */
	
	
	/*
	 * 
	 * 
	 * IMAGINI
	 * 
	 */
	
	
	
	public function FileUpload() {
		
		$this->operationPerm(PERM_LUCRARE, 'U');
		$this->userPerm( $this->getPost('lucrareid') );
		
		$lucrareid = $this->getPost('lucrareid');
		$clientid = $this->getPost('clientid');
		$path_lucrare = ($lucrareid) ? '/lucrari/' . $lucrareid . '/' : '';
		$upload_dir = APP_PATH . UPLOAD_PATH . $clientid . $path_lucrare; 
		$upload_url = WEB_PATH . UPLOAD_PATH . $clientid . $path_lucrare;		
	
		$options = array(
			'param_name' => 'files',
			'max_file_size' => 10 * 1024 * 1024,// ,
			'upload_dir' => $upload_dir,
			'upload_url' => $upload_url,
			'image_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx)$/i',
			'accept_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx|rar|zip)$/i',		
			'image_versions' => array(
                '' => array(
                    // Automatically rotate images based on EXIF meta data:
                    'auto_orient' => true
                ),
                'thumbnail' => array(
                    'crop' => true,
                    'max_width' => 120,
                    'max_height' => 120
                )
            )
          
		);

		//$upload_handler = new UploadHandler($options, true, $messages);
		
		if ($clientid) {
			$upload_handler = new CustomUploadHandler($options);
		}
		else {
			$this->response['err'] = FALSE;
			$this->response['msg'] = "Nici o lucrare selectata";
			return json_encode($this->response);
		}

		//print_r($upload_handler);
		//echo APP_PATH . UPLOAD_PATH . $clientid . '/' . $lucrareid;
	}
		
	
	
	public function outputAlbumFeed()	{
		
		/*
		if (!$this->hasPerm(PERM_IMAGE, 'R')){
			echo 'Nu aveti dreptul de vizualizare al imaginilor si documentelor atasate';
			exit();
		}
		*/
		$lucrareid = $this->getPost('lucrareid');
		
		if (!$lucrareid) return;
		
		DboImage::strictFields(true);
		$sql = "SELECT *, DATE_FORMAT(image_date, '%d.%m.%Y') AS data FROM image WHERE lucrareid = '" . $lucrareid . "' ORDER BY image_date ASC";
		$p = DboImage::finder()->findAllBySql($sql);
	
		if (!$p)	{
			echo "Nici o imagine adaugata.";
			return;
		}
		else {
		    echo "<ul class='albums'>\n";
		    for($i=0; $i<count($p); $i++){

		    	//$imageType = explode('/', $p[$i]->image_type);
		    	$imageName = explode('.', $p[$i]->image_name);
		    	$ext = pathinfo($p[$i]->image_name, PATHINFO_EXTENSION);
//echo $ext;
		    	$imageUrl = $p[$i]->image_path;
		    	$imageID = $p[$i]->image_id;
		    	$imageThumb = $p[$i]->image_thumb;
				
		    	if ( in_array( $ext, array('pdf','doc','docx','xls','xlsx','zip','rar') ) ) {
		    	?>	
		    		<li class="albums" id="<?php echo $imageID;?>">
	            		<a class="" href="<?php echo $imageUrl;?>" target="_blank" rel="2">
	            			<div class="image_wrapper">
			            		<div class="file_icon <?php echo $ext; ?>"></div>
			            		<div class="img_title"><?php echo $p[$i]->image_name;?></div>
			            	</div>
	            		</a>		            		            
			            <div class="pic_menu">
			            	<div id="pic_edit" class="pic_button"><p class="icon16 edit" onClick="EditPic('<?php echo $imageID;?>')" title="Editeaza imagine"></p></div>
			            	<div id="pic_ceva" class="pic_button"><a href="<?php echo $imageUrl;?>" class="icon16 arrow-270" target="blank" title="Descarca imagine"></a></div>
			            	<?php if ($this->hasPerm(PERM_LUCRARE, 'U')){?>
			            		<div id="pic_delete" class="pic_button"><p href="#" class="icon16 stop" onClick="DeletePic('<?php echo $imageID;?>')"  title="Sterge imagine"></p></div>
			            	<?php }?>
			            </div>
			        </li>			  
		    	<?php 	
		    	}
		    	else {
				?>	
	            <li class="albums" id="<?php echo $imageID;?>">
            		<a class="fancy" href="<?php echo $imageUrl;?>">
            			<div class="image_wrapper">
		            		<img class="thumb" src="<?php echo $imageThumb;?>" />
		            		<div class="img_title"><?php echo $p[$i]->data;?></div>
		            	</div>
            		</a>		            		            
		            <div class="pic_menu">
		            	<div id="pic_edit" class="pic_button"><p class="icon16 edit" onClick="EditPic('<?php echo $imageID;?>')" title="Editeaza imagine"></p></div>
		            	<div id="pic_ceva" class="pic_button"><a href="<?php echo $imageUrl;?>" class="icon16 arrow-270" target="blank" title="Descarca imagine"></a></div>
		            	<?php if ($this->hasPerm(PERM_LUCRARE, 'U')){?>
		            		<div id="pic_delete" class="pic_button"><p href="#" class="icon16 stop" onClick="DeletePic('<?php echo $imageID;?>')"  title="Sterge imagine"></p></div>
		            	<?php } ?>
		            </div>
		        </li>			            
	            <?php 
		    	}            

		    }
		    echo "</ul><br />\n";
		}	    
	}
	
	
	public function DeleteImage() {
		
		$this->operationPerm(PERM_LUCRARE, 'U');		
		//$this->operationPerm(PERM_IMAGE, 'D');
		
		$image_id = $this->getPost('image_id');
		
		DboImage::strictFields(true);
		$del = DboImage::finder()->find('image_id = ?', $image_id);
		
		$lucrareid = $del->lucrareid;
		$this->userPerm( $lucrareid);
		
		if($del) {
			$path_lucrare = ($del->lucrareid) ? '/lucrari/' . $del->lucrareid . '/' : '';
			$upload_dir = APP_PATH . UPLOAD_PATH . $del->clientid . $path_lucrare; 
			
			if (file_exists($upload_dir . $del->image_name)) unlink($upload_dir . $del->image_name);
			if (file_exists($upload_dir . 'thumbnail/' . $del->image_name)) unlink($upload_dir . 'thumbnail/' . $del->image_name);
			
			$sql = "DELETE FROM image WHERE image_id = '" . $image_id . "'";
			$del = DboImage::finder()->findBySql($sql);
		}

	    $this->response['err'] = false;
		$this->response['msg'] = "";
		return json_encode($this->response);
	}
	
	
	
	
	
	function userPerm($lucrareid){
		
		$angajatid = $this->getRep('user','UserID');
		$acces = $this->getRep('user','Acces');
		
		//DboLucrari_det::strictFields(false);
		//valabil doar pentru  
		$sql = "SELECT detaliuid FROM lucrari_det WHERE lucrareid = " . $lucrareid . " AND FIND_IN_SET(" . $angajatid . ", angajatid) AND isActive = 1";
		$sql = "SELECT detaliuid FROM lucrari_det l LEFT JOIN events ev ON l.lucrareid = ev.eventLucrareid 
		WHERE lucrareid = " . $lucrareid . " 
		AND ( (FIND_IN_SET(" . $angajatid . ", l.angajatid) AND l.isActive = 1) OR (FIND_IN_SET(" . $angajatid . ", ev.eventUser) AND ev.isActive = 1) )
		UNION
		SELECT eventid FROM events ev
		WHERE eventLucrareid = " . $lucrareid . "
		AND (FIND_IN_SET(" . $angajatid . ", eventUser) AND isActive = 1)";
		
		//echo $sql;
		$p = DboLucrari_det::finder()->findAllBySql($sql);
		
		if (!$p && $acces > 1) {
			//echo 'nu e';
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Nu aveti drepturi pentru aceasta operatiune.";				
			exit(json_encode($this->response));
		}	
	}
	
		
	
}
		
	class CustomUploadHandler extends UploadHandler {
	    
	    protected function handle_form_data($file, $index) {
	        $file->title = @$_REQUEST['title'][$index];
	        $file->description = @$_REQUEST['description'][$index];
	        $file->type = @$_REQUEST['type'][$index];
	    }
	
	    protected function handle_file_upload($uploaded_file, $name, $size, $type, $error,$index = null, $content_range = null) {	        		
	    	$file = parent::handle_file_upload($uploaded_file, strtolower($name), $size, $type, $error, $index, $content_range);
	    	//echo 'ccc';
	        if (empty($file->error)) {
	        	$pagina = new PageLucrare;	        	
	        	
	        	DboImage::strictFields(false);
				$img = new DboImage;
				$img->clientid = $pagina->getPost("clientid");
				$img->lucrareid = $pagina->getPost("lucrareid");
				$img->image_date = datefmt($pagina->getPost("image_date"), "Y-m-d");
				$img->image_name = $name;
				$img->image_type = pathinfo($name, PATHINFO_EXTENSION);//$type;
				$img->image_tags = $pagina->getPost("image_tags");
				$img->image_path =  $this->get_download_url($file->name);
				$img->image_thumb = $this->options['upload_url'] . 'thumbnail/' . $file->name;
				$img->save();
	        }	        
	        return $file;
	    }

	}
