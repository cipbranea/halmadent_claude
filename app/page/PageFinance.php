<?php

/**
 * page home. the main page
 */
class PageFinance extends PageBase{	
	
	public $pname = 'finance';
	public $subpage;
	public $permName = 'PERM_FINANCE';
	
	public function getCss(){
		return array(
			'js/framework/jquery.ux/browser-support/css/jquery.browser-support',
			'skin/' . SKIN_NAME . '/css/reset',
			'skin/' . SKIN_NAME . '/css/960',
			'skin/' . SKIN_NAME . '/css/main',
			'skin/' . SKIN_NAME . '/css/jqueryui',
			'skin/' . SKIN_NAME . '/css/flexigrid',
			'skin/' . SKIN_NAME . '/css/fancybox',		
			'skin/' . SKIN_NAME . '/css/ui.jqgrid',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}	
		
	public function getJs(){
		return array(
			'js/framework/jquery.ux/design/html5',		
			'js/framework/jquery/jquery-1.7.2.min',
			'js/framework/jquery.ux/ui/js/jquery-ui-1.8.9.custom.min',
			'js/framework/jquery.ux/ui/js/jquery-ui-i18n',			
			'js/framework/jquery/jquery.form',
			'js/framework/jquery/json',
			'js/framework/jquery.ux/browser-support/jquery.browser-support',
			//'js/framework/jquery.ux/design/old-browsers',
			'js/framework/jquery.ux/design/common',
			'js/framework/jquery.ux/design/standard',
			'js/framework/jquery.ux/design/jquery.tip',
			'js/framework/jquery.ux/design/jquery.hashchange',
			'js/framework/jquery.ux/fancybox/jquery.fancybox-1.3.4',		
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/framework/jquery.ux/flexigrid/js/flexigrid',		
			'js/page/'.ucfirst($this->pname)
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
		
	/*
	 * 
	 * CHITANTE
	 * 
	 */
	public function EditChitante(){
		/*
		 * Tip achitari: BON-bon, CHIT-chitanta, OP-ordin plata
		 * 
		 */
		
		$this->operationPerm(PERM_FINANCE, 'U');
		$this->operationPerm(PERM_FINANCE, 'C');	
	
		$this->valid->filled_out(array('incasat','datachit','tipchit','chitanta'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Nu ati completat toate datele.";
			$this->response['errFields'] = $this->valid->getErrFields();
			return json_encode($this->response);
		}		
		
		$this->valid->valid_number('incasat');
		if(!$this->valid->isValid()){	
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Suma introdusa nu este valida.";
			$this->response['errFields'] = $this->valid->getErrFields();
			return json_encode($this->response);		
		}
		
		//$obs = $numepacient . ' - incasare tratamente';
		//if ($this->getPost('tipchit') != 'INC' ) {
			DboChitante::strictFields(false);
			$ev = DboChitante::finder()->findBychitid($this->getPost("chitid"));	
	
			//$ev->factura = $this->getPost('lucrareid');
			$ev->chitanta = $this->getPost('chitanta');
			$ev->tipchit = $this->getPost('tipchit');
			//$ev->clientid = $this->getPost('clientid');
			//$ev->partener = $this->getPost('clientid');
			$ev->datachit = datefmt($this->getPost('datachit'), "Y-m-d");
			$ev->incasat = $this->getPost('incasat');
			$ev->save();
		//}
		/*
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
		*/	
			
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
		
	}
	
	
	public function DeleteChitante(){
		$this->operationPerm(PERM_FINANCE, 'D');	
		
		DboChitante::strictFields(false);
		$ev = DboChitante::finder()->findBySql("DELETE FROM chitante WHERE chitid = '" . $this->getPost("chitid") . "'");	
			
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
		
	}
	
	
	
	
	
	
	/*
	 * RESTANTE 
	 * 
	 */
	
	protected function loadTotalRestante(){
		
		DboClienti::strictFields(true);
		$p = DboClienti::finder()->findAll('isActive = 1');

		$sold = 0;
		$avans = 0;
		$restanta = 0;
		//echo count($p);			
		if (count($p) > 0) {		
			for($i=0; $i<count($p); $i++){	
				//$s = $p[$i]->totalachitat - $p[$i]->totaldeplata;
				$s = $p[$i]->stat_achitat - $p[$i]->stat_deplata;
				if ($s > 0)	{
					$avans = $avans + $s;
				}
				else {
					$restanta = $restanta + $s;
				}
				$sold = $sold + $s;					
			}		
		}
		
		$this->response['err'] = FALSE;
		$this->response['sold'] = number_format($sold,2);
		$this->response['avans'] = number_format($avans,2);
		$this->response['restanta'] = number_format($restanta,2);

		return json_encode($this->response);
	}
	
	
	protected function LoadRestanteGrid(){		
		
		$page = $this->getPost('page') ;
		$rp = $this->getPost('rp');
		$sortname = $this->getPost('sortname');
		$sortorder = $this->getPost('sortorder');

		if (!$sortname) $sortname = 'client';
		if (!$sortorder) $sortorder = 'desc';

		$sort = ($sortname) ? "ORDER BY $sortname $sortorder" : "";
		if (!$page) $page = 1;
		if (!$rp) $rp = 10;
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";
		$query = $this->getPost('query');
		$qtype = $this->getPost('qtype');
		$where = "";
		if ($query) $where = " WHERE $qtype LIKE '%$query%' ";
	
		DboClienti::strictFields(true);
		$sql = "SELECT * FROM clienti WHERE (deplata - achitat) != 0 AND isActive = 1"; 
		$p = DboClienti::finder()->findAllBySql($sql);
		$count = count($p);
		
		//$count = count($p);
		if( $count >0 ) {
			//$total_pages = ceil($count/$limit);
			$total_pages = ceil($count/$rp);
		} else {
			$total_pages = 0;
		}
		if ($page > $total_pages){
			$page = $total_pages;
		}
		
		$total_achitat = 0;
		$total_deplata = 0;
		$avans = 0;
		$restanta = 0;
		$sold = 0;
		
		if (count($p) > 0) {
		
			for($i=0; $i<count($p); $i++){	
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'client' => $p[$i]->clientid,
								'nume' => $p[$i]->nume,
								'achitat' => number_format($p[$i]->achitat,2),
								'deplata' => number_format($p[$i]->deplata,2),
								'diferenta' => number_format($p[$i]->achitat - $p[$i]->deplata,2),
								//'data_exec' => $p[$i]->data_exec,
								),
				);
				$total_achitat += $p[$i]->achitat;
				$total_deplata += $p[$i]->deplata;	

				$s = $p[$i]->achitat - $p[$i]->deplata;
				if ($s > 0)	{
					$avans = $avans + $s;
				}
				else {
					$restanta = $restanta + $s;
				}
				$sold = $sold + $s;					
			}
			
		}
		else {$rows = null;}		
		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;
		//$this->response['tot_achitat'] = number_format($total_achitat,2);
		//$this->response['tot_deplata'] = number_format($total_deplata,2);
		//$this->response['tot_sold'] = number_format($total_achitat - $total_deplata,2);
		$this->response['sold'] = number_format($sold,2);
		$this->response['avans'] = number_format($avans,2);
		$this->response['restanta'] = number_format($restanta,2);
		

		return json_encode($this->response);
	}
	
	
	public function PrintRestante(){
		
		$param = serialize($_POST); 	
				
		$gb = new RepGlobal();
		$gb->PrintParams = $param;
		$gb->save();
		return json_encode($this->response);
	}
	
	
	
	/*
	 * FISA FINANCIARA
	 * 
	 * 
	 */
	
	protected function loadFisaTotals(){
		
		$tratamente = 0;
		$achitat = 0;
		$sold = 0;

		$pacientid = ($this->getPost('clientid')) ? $this->getPost('pacientid') : $this->getRep('client','ClientID');
			
		if($pacientid) {
			$s = PayTotals($pacientid);
			$tratamente = ($s["deplata"]) ?  $s["deplata"] : 0;
			$achitat = ($s["achitat"]) ?  $s["achitat"] : 0;
		}
		
		$this->response['tratamente'] = number_format($tratamente,2);
		$this->response['achitat'] = number_format($achitat,2);	
		$this->response['sold'] = number_format($achitat - $tratamente,2);	
		return json_encode($this->response);
	}
	
	
	
	protected function LoadLucrariGrid1(){		
		
		$page = $this->getPost('page') ;
		$rp = $this->getPost('rp');
		$sortname = $this->getPost('sortname');
		$sortorder = $this->getPost('sortorder');
		//$pacientid = $this->getPost('pacientid');
		$clientid = ($this->getPost('clientid')) ? $this->getPost('clientid') : 0;

		if (!$sortname) $sortname = 'pacient';
		if (!$sortorder) $sortorder = 'desc';

		$sort = ($sortname) ? "ORDER BY $sortname $sortorder" : "";
		if (!$page) $page = 1;
		if (!$rp) $rp = 10;
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";
		$query = $this->getPost('query');
		$qtype = $this->getPost('qtype');
		$where = "";
		if ($query) $where = " WHERE $qtype LIKE '%$query%' ";
		
		$tratamente = 0;
		$achitat = 0;
		$sold = 0;
		//$limit = "";	
		DboLucrari_det::strictFields(true);
		//$sql = "SELECT d.*, l.* FROM lucrari l RIGHT JOIN lucrari_det d ON l.lucrareid=d.lucrareid WHERE d.data IS NOT NULL AND d.isActive=1 AND l.isActive=1 AND l.clientid = '" . $clientid . "'";
		//$pTotal = DboLucrari_det::finder()->findAllBySql($sql);
		//$count = count($pTotal);
		
		$sql = "SELECT d.*, l.*, d.valoare AS valoare FROM lucrari l RIGHT JOIN lucrari_det d ON l.lucrareid=d.lucrareid WHERE d.data IS NOT NULL AND d.isActive=1 AND l.isActive=1 AND l.clientid = '" . $clientid . "'";
		$sql .= " $sort $limit";
		$p = DboLucrari_det::finder()->findAllBySql($sql);
		$count = count($p);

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
								'd.data' => date('d.m.Y', strtotime($p[$i]->data)),
								//'angajatid' => $p[$i]->angajat,
								'lucrareid' => $p[$i]->lucrareid,
								'denumire' => $p[$i]->denumire,
								'cant' => $p[$i]->cant,
								'pret' => number_format($p[$i]->pret,2),
								'd.valoare' => number_format($p[$i]->valoare,2),
								),
				);	
				$tratamente = $tratamente + $p[$i]->valoare;

			}		
		}
		else {$rows = 0;}
		
		$deplata = '0';
		$achitat = '0';
		$sql = "SELECT deplata, achitat FROM clienti WHERE clientid = '" . $clientid . "'";
		$p = DboClienti::finder()->findBySql($sql);
		if (count($p) > 0){
			$deplata = $p->deplata;
			$achitat = $p->achitat;
		}
		
		$this->response['achitat'] = number_format($achitat,2);	
		$this->response['deplata'] = number_format($deplata,2);	
		$this->response['sold'] = number_format($deplata-$achitat,2);	
		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;

		return json_encode($this->response);
	}
	
	
	protected function LoadLucrariGrid(){		
		
		$page = $this->getPost('page') ;
		$rp = $this->getPost('rp');
		$sortname = $this->getPost('sortname');
		$sortorder = $this->getPost('sortorder');
		$clientid = ($this->getPost('clientid')) ? $this->getPost('clientid') : 0;

		$sort = ($sortname) ? "ORDER BY $sortname $sortorder" : "";
		if (!$page) $page = 1;
		if (!$rp) $rp = 10;
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";
		$query = $this->getPost('query');
		$qtype = $this->getPost('qtype');
		$where = "";
		if ($query) $where = " AND $qtype LIKE '%$query%' ";

		DboLucrari::strictFields(true);
		//$sql = "SELECT * FROM lucrari WHERE isActive = 1 " . $finalizate . "" . $where;
		$sql = "
		SELECT DISTINCT(l.lucrareid), a.adresa1 AS adresa 
		FROM lucrari l
		LEFT JOIN adrese a ON l.adresaid = a.adresaid 
		LEFT JOIN events ev ON l.lucrareid = ev.eventLucrareid
		WHERE l.isActive = 1 AND l.clientid = " . $clientid . " " . $where;
		
		$pTotal = DboLucrari::finder()->findAllBySql($sql);
		$count = count($pTotal);

		$sql = "
		SELECT DISTINCT(l.lucrareid), l.*, l.lucrareid AS lucrareid, l.clientid AS clientid, l.status AS status, l.achitat AS achitat, l.adresaid AS adresaid, a.localitate AS localitate, a.adresa1 AS adresa, l.valoare AS valoare
		FROM lucrari l
		LEFT JOIN adrese a ON l.adresaid = a.adresaid 
		LEFT JOIN events ev ON l.lucrareid = ev.eventLucrareid
		WHERE l.isActive = 1 AND l.clientid = " . $clientid . " " . $where;
		$sql .= " $sort $limit";
		//echo $sql;
		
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
			
		$tratamente = 0;
		$achitat = 0;
		$sold = 0;
		
			for($i=0; $i<count($p); $i++){	

				$programat = ($p[$i]->countEvent != 0) ? '<span class="icon16 clock with-tip" title="Programata"></span>' : '';
				
				$status = ($p[$i]->status == 1) ? "finalizat" : "in lucru";
				
				if ($p[$i]->contractid) $nrcontract = 'C-' . $p[$i]->contractid;
				elseif ($p[$i]->solicitareid) $nrcontract = 'S-' . $p[$i]->solicitareid;
				else $nrcontract = '';
				
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'lucrareid' => $p[$i]->lucrareid,
								'status' => $status,
								'nrcontract' => $nrcontract,
								'adresa' => $p[$i]->adresa,
								'localitate' => $p[$i]->localitate,
								'valoare' => $p[$i]->valoare,//number_format($p[$i]->valoare,2),
						),				
				);	
				$tratamente += $p[$i]->valoare;
			}		
		}
		else {$rows = 0;}
		
		$deplata = 0;
		$achitat = 0;
		$sql = "SELECT deplata, achitat FROM clienti WHERE clientid = '" . $clientid . "'";
		$p = DboClienti::finder()->findBySql($sql);
		if (count($p) > 0){
			$deplata = $p->deplata;
			$achitat = $p->achitat;
		}
		
		$this->response['achitat'] = $achitat;//number_format($achitat,2);	
		$this->response['deplata'] = $deplata;//number_format($deplata,2);	
		$this->response['sold'] = $deplata-$achitat;//number_format($deplata-$achitat,2);

		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;

		return json_encode($this->response);
	}
	
	
	
	protected function LoadPlatiGrid(){	
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$clientid = $this->getPost('clientid');
	
		DboChitante::strictFields(true);
		$select = "SELECT COUNT(chitid) AS total FROM chitante WHERE partener = '" . $clientid . "' AND incasat <> 0";
	
		DboChitante::strictFields(true);
		$fp = DboChitante::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT * FROM chitante WHERE partener = '" . $clientid . "' AND incasat <> 0";
	
	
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
	
	
			$fp = DboChitante::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
	
		$fp = DboChitante::finder()->findAllBySql($sql);
		$data = array();
		$incasat = 0;
	
		if( count($fp) > 0 ){
	
			foreach($fp as $p){	
				$data[] = array (
						'chitid' => $p->chitid,
						'datachit' =>  date('d.m.Y', strtotime($p->datachit)),
						'tipchit' => $p->tipchit,
						'chitanta' => $p->chitanta,
						'incasat' => $p->incasat,
				);	
				$incasat += $p->incasat;	
			}
		};	
	
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
		return json_encode($this->response);
	
	}
	
	
	
	protected function LoadPlatiGrid1(){		
		
		$page = $this->getPost('page') ;
		$rp = $this->getPost('rp');
		$sortname = $this->getPost('sortname');
		$sortorder = $this->getPost('sortorder');
		//$pacientid = $this->getPost('pacientid');
		$clientid = ($this->getPost('clientid'));

		if (!$sortname) $sortname = 'pacient';
		if (!$sortorder) $sortorder = 'desc';

		$sort = ($sortname) ? "ORDER BY $sortname $sortorder" : "";
		if (!$page) $page = 1;
		if (!$rp) $rp = 10;
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";
		$query = $this->getPost('query');
		$qtype = $this->getPost('qtype');
		$where = "";
		if ($query) $where = " WHERE $qtype LIKE '%$query%' ";
		
		$incasat = 0;
		//$limit = "";	
		DboChitante::strictFields(true);
		$sql = "SELECT chitid FROM chitante WHERE partener = '" . $clientid . "' AND incasat <> 0";
		$pTotal = DboChitante::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "SELECT * FROM chitante WHERE partener = '" . $clientid . "' AND incasat <> 0";
		$sql .= " $sort $limit";
		$p = DboChitante::finder()->findAllBySql($sql);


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
								'chitid' => $p[$i]->chitid,
								'datachit' =>  date('d.m.Y', strtotime($p[$i]->datachit)),
								'tipchit' => $p[$i]->tipchit,
								'chitanta' => $p[$i]->chitanta,
								'incasat' => $p[$i]->incasat,//number_format($p[$i]->incasat,2)
								),
				);	
				$incasat += $p[$i]->incasat;	
			}		
		}
		else {$rows = 0;}
		
		$deplata = 0;
		$achitat = 0;
		$sql = "SELECT deplata, achitat FROM clienti WHERE clientid = '" . $clientid . "'";
		$p = DboClienti::finder()->findBySql($sql);
		if (count($p) > 0){
			$deplata = $p->deplata;
			$achitat = $p->achitat;
		}
		
		$this->response['achitat'] = $achitat;//number_format($achitat,2);	
		$this->response['deplata'] = $deplata;//number_format($deplata,2);	
		$this->response['sold'] = $deplata-$achitat;//number_format($deplata-$achitat,2);	
		
		
		$this->response['incasat'] = $incasat;//number_format($incasat,2);
		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;

		return json_encode($this->response);
	}
	
	
	/*************
	 * 
	 *  
	 *  
	 *  FACTURA *
	 *  
	 *  
	 *  ************/
	protected function getTreatmentPlan(){

		$pacientid = $this->getPost('pacientid');
		$moneda = $this->getPost('moneda');
		$curs = $this->getRep('global','CursEuro');
				
		$facturat = ($this->getPost('facturaid')) ? $this->getPost('facturaid') : 0;
		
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
		if ($query) $where = " WHERE $qtype LIKE '%$query%' ";
		
		DboFisapacient::strictFields(true);
		$sql = "SELECT COUNT(*) AS cnt_f FROM fisapacient WHERE pacientid = '" . $pacientid . "' AND facturat = '" . $facturat . "'";
		$pTotal = DboFisapacient::finder()->findBySql($sql);

		$count = $pTotal->cnt_f;
		if( $count >0 ) {
			$total_pages = ceil($count/$rp);
		} else {
			$total_pages = 0;
		}
		if ($page > $total_pages){
			$page = $total_pages;
		}

		
		$sql = "SELECT fisapac_id as ID, DATE_FORMAT(data_exec,'%d.%m.%Y') AS data, fisapacient.angajatid AS angajat, angajati.nume AS medic, den_tr, trat_id, procent, nr_serv, pret, valuta, deplata, observatii, 0 FROM 
				fisapacient LEFT JOIN angajati ON fisapacient.angajatid = angajati.angajatid WHERE pacientid = '" . $pacientid . "' AND facturat = '" . $facturat . "' ORDER BY data_exec DESC, fisapac_id DESC, dinte ASC";
		$p = DboFisapacient::finder()->findAllBySQL($sql);
		
		$totplan=0; $val=0;
		
		if (count($p) > 0) {		
			for($i=0; $i<count($p); $i++){	

				$cost_cab = ($p[$i]->pret == 0) ? (float)$p[$i]->valuta * $curs : $p[$i]->pret;
				$pret = $cost_cab + $cost_cab * $p[$i]->procent / 100;//$cost_cab;

				$cost_cabE = ($p[$i]->valuta == 0) ? (float)$p[$i]->valuta / $curs : $p[$i]->valuta;
				$valuta = $cost_cabE + $cost_cabE * $p[$i]->procent / 100;//$cost_cabE;

				$val = $p[$i]->nr_serv * ($cost_cab + $cost_cab * $p[$i]->procent / 100);
				$valE = $p[$i]->nr_serv * ($cost_cabE + $cost_cabE * $p[$i]->procent / 100);
				
				$rows[] = array (
					'id' => $p[$i]->ID,
					'cell' => array(
							'fisapac_id' => $p[$i]->ID,
							'data' => $p[$i]->data,
							'trat_id' => $p[$i]->trat_id,
							'angajatid' => $p[$i]->angajat,
							'medic' => $p[$i]->medic,
							'den_tr' => $p[$i]->den_tr,
							'nr_serv' => $p[$i]->nr_serv,
							'pret' => number_format($pret, 2),
							'valoare' => number_format($val, 2)
							),
				);
				$totplan += $val;			
			}		
		}
		else {$rows = 0;}

		
		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;
		$this->response['valoare'] = number_format($totplan,2);
		
		return json_encode($this->response);	
	
	}
	
	
	
	protected function saveFactura(){
		
		$this->valid->filled_out(array('nr_fact','data_fact','search_patient_ID','search_patient_name','cf','adresa','localitate','intocmit'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		$this->valid->valid_date('data_fact');
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Data facturii nu este corecta.";
			$this->response['errFields'][] = 'datan';
			return json_encode($this->response);
		}
		
		$this->valid->valid_number(array('val_fact'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Campul trebuie sa fie numeric.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		if ($this->getPost('add_chit') == '1') {			
			$this->valid->filled_out(array('val_chit','nr_cp'));
			if(!$this->valid->isValid()){
				$this->response['err'] = TRUE;
				$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
				$this->response['errFields'] = array_unique($this->valid->getErrFields());
				return json_encode($this->response);
			}
			
			$this->valid->valid_number(array('val_chit'));
			if(!$this->valid->isValid()){
				$this->response['err'] = TRUE;
				$this->response['msg'] = "Campul trebuie sa fie numeric.";
				$this->response['errFields'] = array_unique($this->valid->getErrFields());
				return json_encode($this->response);
			}			
		}
		
		$firmaid = $this->getPost('search_patient_ID');
		$pacientid = $this->getPost('search_patient_ID');
		$data_fact = $this->getPost('data_fact');
		$firma = false;
		
		if($this->getPost("company_name") <> "") {
			//factura pe firma
			$this->saveCompany();
			if (!$this->response['err']) {
				 $firmaid = $this->response['firmaid'];
				 $firma = true;
			}
			else {
				return json_encode($this->response);
				exit;
			}
		}
		else{
			$this->savePatient();
			if ($this->response['err']) {
				return json_encode($this->response);
				exit;
			}			
		}
		
		// adaug factura
		if($this->getPost("facturaid")) {
			$pac = DboFacturi::finder()->findByfacturaid($this->getPost("facturaid"));
		}
		else {
			$pac = new DboFacturi();
		}
		
		$pac->intrare = false;
		$pac->partener = $firmaid;
		$pac->firma = $firma;
		$pac->datafact = datefmt($data_fact,"Y-m-d");
		$pac->nrfactura = $this->getPost('nr_fact');
		$pac->scadenta = datefmt($data_fact,"Y-m-d");
		$pac->valoare = $this->getPost('val_fact');
		//$pac->nract = $nract;
		$pac->observatii = $this->getPost('observatii');
		$pac->intocmit = $this->getPost('intocmit');
		$pac->save();
		
		$facturaid = $pac->facturaid;
		
		// adaug in fisapacient elem. facturate
		$fact_ids = rtrim($this->getPost('fact_ids'),',');
		//$f = DboFisapacient::finder()->findAll("UPDATE fisapacient SET facturat = '?' WHERE fisapac_id IN (?)", $facturaid, $fact_ids);
		$sql = "UPDATE fisapacient SET facturat = '" . $facturaid . "' WHERE fisapac_id IN (" . $fact_ids . ")";
		$f = DboFisapacient::finder()->findAllBySQL($sql);
		
		
		if ($this->getPost('add_chit') == '1') {	
			//adaug si chitanta
			/*$chit = new DboChitante();
			$chit->datachit = datefmt($this->getPost('data_fact'),"Y-m-d");
			$chit->factura = $facturaid;
			$chit->chitanta = $this->getPost('nr_cp');
			$chit->tipchit = 'CHIT';
			$chit->partener = $firmaid;
			$chit->pacientid = $pacientid;
			$chit->incasat = $this->getPost('val_chit');
			$chit->platit = 0;
			$chit->obs = 'Contravaloare factura ' . $this->getPost('nr_fact') . ' din ' . $this->getPost('data_fact');
			$chit->save();*/
			$pay_date = $data_fact;
			$pay_type = 'CHIT';
			$pay_amount = $this->getPost('val_chit');
			$pay_doc = $this->getPost('nr_cp');
			$pay_ids = $fact_ids;
			$obs = 'Contravaloare factura ' . $this->getPost('nr_fact') . ' din ' . $this->getPost('data_fact');
			
			$chitid = $this->Pay($pacientid, $firmaid, $facturaid, $pay_date, $pay_amount, $pay_type, $pay_doc, $pay_ids, $obs);
		} 

		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['facturaid'] = $facturaid;
		
		return json_encode($this->response);
	
	}

	
	
	
	/******
	 * 
	 * 
	 * 
	 *	 END FACTURA 
	 *
	 *
	 */
	
	
	
	
	
	/*
	 * 
	 * ADAUGARE FIRME
	 * 
	 */
	
	public function saveCompany(){
	
		$this->valid->filled_out(array('company_name','cf','reg','adresa','localitate','judet','intocmit'));
		
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		if($this->getPost("firmaid")) {
			$f = DboFirme::finder()->findByfirmaid($this->getPost("firmaid"));
		}
		else {
			$f = new DboFirme();
		}
		
		$f->numefirma = $this->getPost('company_name');
		$f->adresa = $this->getPost('adresa');
		$f->cf = $this->getPost('cf');
		$f->reg = $this->getPost('reg');
		$f->localitate = $this->getPost('localitate');
		$f->judet = $this->getPost('judet');
		$f->cont = $this->getPost('contul');
		$f->banca = $this->getPost('banca');		
		$f->telefon = $this->getPost('telefon');
		$f->fax = $this->getPost('fax');
		$f->contact = $this->getPost('contact');
		$f->self = 0;
		$f->firma = 0;
		$f->angajatid = 0;
		$f->save();
		
	 	$this->response['firmaid'] = $f->firmaid;
	 	$this->response['err'] = FALSE;
		
		//return json_encode($this->response);
		return $this->response;
	
	}
	
	
	public function savePatient() {
		
		$this->valid->filled_out(array('cf','adresa','localitate','judet'));
		
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}

		$pac = DboPacienti::finder()->findBypacientid($this->getPost("search_patient_ID"));	
			
		$pac->cnp = $this->getPost('cf');
		$pac->adresa = $this->getPost('adresa');
		$pac->localitate = $this->getPost('localitate');
		$pac->judet = $this->getPost('judet');
		$pac->tara = $this->getPost('tara');
		$pac->save();
		
		$this->response['err'] = FALSE;
		return $this->response;
	}
	
	
}

