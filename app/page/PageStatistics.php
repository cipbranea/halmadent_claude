<?php


/**
 * page statistics. the main page
 */
class PageStatistics extends PageBase implements PageModel{
	
	
	public $pname = 'statistics';

	
	public $permName = 'PERM_STATS';
	

	public function getCss(){
		return array(
			'js/framework/jquery.ux/browser-support/css/jquery.browser-support',
			'skin/' . SKIN_NAME . '/css/reset',
			'skin/' . SKIN_NAME . '/css/960',
			'skin/' . SKIN_NAME . '/css/main',	
			'skin/' . SKIN_NAME . '/css/jqueryui',
			'js/framework/jquery.ux/jqGrid/css/ui.jqgrid',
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
			//'js/framework/jquery.ux/design/old-browsers',
			'js/framework/jquery.ux/design/jquery.accessibleList',
			'js/framework/jquery.ux/design/common',
			'js/framework/jquery.ux/design/standard',
			'js/framework/jquery.ux/design/jquery.tip',
			'js/framework/jquery.ux/design/jquery.hashchange',
			'js/framework/jquery.ux/design/list',
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			'js/framework/jquery.ux/jqGrid/js/i18n/grid.locale-en',
			'js/framework/jquery.ux/jqGrid/js/jquery.jqGrid.min',
			//'js/framework/jquery.ux/jqGrid/js/jquery.jqGrid.fluid',
			'js/framework/jquery.ux/flot/jquery.flot.min',
			'js/framework/jquery.ux/flot/jquery.flot.stack.min',
			'js/framework/jquery.ux/flot/flot.multibars',
			//'js/framework/jquery.ux/flot/jquery.flot.orderBars',
			//'js/framework/jquery.ux/flot/jquery.graphTable-0.21',
			//'js/framework/jquery.ux/highcharts/highcharts',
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
	
		
	protected function getTopTreatment(){
		$dateStart = $this->getPost('dateStart');
		$dateEnd = $this->getPost('dateEnd');
		
	//	limits	
		$page = $this->getPost('page'); 	//	get the requested page 
		$limit = $this->getPost('rows'); 	//	get how many rows we want to have into the grid 
		
	//	order	
		$sidx = $this->getPost('sidx'); 	//	get index row - i.e. user click to sort
		$sord = $this->getPost('sord');		//	get the direction
		if(!$sidx) $sidx =1; 
		
		$totalrows = isset($_REQUEST['totalrows']) ? $_REQUEST['totalrows']: false; 
		if($totalrows) { $limit = $totalrows; } 

		DboFisapacient::strictFields(true);
		//$pTotal = DboFisapacient::finder(array('COUNT(*)' => 'cnt'))->find();
		$sql = "SELECT Sum(nr_serv) AS TotServ From fisapacient 
		WHERE data_exec BETWEEN '" . datefmt($dateStart, "Y-m-d") . "' AND '" . datefmt($dateEnd, "Y-m-d") . "' GROUP BY den_tr";
		
		$pTotal = DboFisapacient::finder()->findBySQL($sql);
		$count = count($pTotal);

		if( $count >0 ) { 
			$total_pages = ceil($count/$limit); 
		} else { 
			$total_pages = 1; 
		} 
		
		if ($page > $total_pages){
			$page = $total_pages; 
		}
		$start = $limit*$page - $limit; // do not put $limit*($page - 1) 
		
		$criteria = new ModelActiveRecordCriteria();
		if($sidx!=1){
			$criteria->OrdersBy[$sidx] = $sord;
		}
		$criteria->Limit = $limit;
		$criteria->Offset = $start; 
		
		$sql = "SELECT Sum(nr_serv) AS TotServ, trat_id as id, cod_int as cod, den_tr as denumire, Sum(nr_serv)/(select sum(nr_serv) from fisapacient)*100 as Procent From fisapacient 
		WHERE data_exec BETWEEN '" . datefmt($dateStart, "Y-m-d") . "' AND '" . datefmt($dateEnd, "Y-m-d") . "' GROUP BY cod_int, den_tr ORDER BY TotServ DESC, cod_int, den_tr";
		
		$p = DboFisapacient::finder()->findAllBySQL($sql);
		$this->response['page'] = $page;
		$this->response['rows'] = $p;
		$this->response['total'] = count($p);
		
		return json_encode($this->response);
	
	}
	
	
	protected function getTopPatient(){
		$dateStart = $this->getPost('dateStart');
		$dateEnd = $this->getPost('dateEnd');
		
	//	limits	
		$page = $this->getPost('page'); 	//	get the requested page 
		$limit = $this->getPost('rows'); 	//	get how many rows we want to have into the grid 
		
	//	order	
		$sidx = $this->getPost('sidx'); 	//	get index row - i.e. user click to sort
		$sord = $this->getPost('sord');		//	get the direction
		if(!$sidx) $sidx =1; 
		
		$totalrows = isset($_REQUEST['totalrows']) ? $_REQUEST['totalrows']: false; 
		if($totalrows) { $limit = $totalrows; } 

		DboFisapacient::strictFields(true);
		//$pTotal = DboFisapacient::finder(array('COUNT(*)' => 'cnt'))->find();
		$sql = "SELECT SUM(fisapacient.achitat) AS totalachitat, CONCAT(pacienti.nume, ' ', pacienti.prenume) AS Nume, SUM(fisapacient.deplata) AS totaldeplata, fisapacient.achitat - fisapacient.deplata AS diferenta From fisapacient, pacienti 
		WHERE fisapacient.pacientid = pacienti.pacientid GROUP BY Nume ORDER BY SUM(fisapacient.achitat) desc";
	
		$pTotal = DboFisapacient::finder()->findBySQL($sql);
		$count = count($pTotal);

		if( $count >0 ) { 
			$total_pages = ceil($count/$limit); 
		} else { 
			$total_pages = 1; 
		} 
		
		if ($page > $total_pages){
			$page = $total_pages; 
		}
		$start = $limit*$page - $limit; // do not put $limit*($page - 1) 
		
		$criteria = new ModelActiveRecordCriteria();
		if($sidx!=1){
			$criteria->OrdersBy[$sidx] = $sord;
		}
		$criteria->Limit = $limit;
		$criteria->Offset = $start; 
		
		$sql = "SELECT SUM(fisapacient.achitat) AS totalachitat, CONCAT(pacienti.nume, ' ', pacienti.prenume) AS Nume, SUM(fisapacient.deplata) AS totaldeplata, fisapacient.achitat - fisapacient.deplata AS diferenta From fisapacient, pacienti 
		WHERE fisapacient.pacientid = pacienti.pacientid GROUP BY Nume ORDER BY SUM(fisapacient.achitat) desc";
	
		$p = DboFisapacient::finder()->findAllBySQL($sql);
		$this->response['page'] = $page;
		$this->response['rows'] = $p;
		$this->response['total'] = count($p);
		
		return json_encode($this->response);
	
	}
	
	
	protected function plotTopPatient(){
		$dateStart = $this->getPost('dateStart');
		$dateEnd = $this->getPost('dateEnd');
			
		$sql = "SELECT SUM(fisapacient.achitat) AS totalachitat, CONCAT(pacienti.nume, ' ', pacienti.prenume) AS Nume, SUM(fisapacient.deplata) AS totaldeplata, fisapacient.achitat - fisapacient.deplata AS diferenta From fisapacient, pacienti 
		WHERE fisapacient.pacientid = pacienti.pacientid GROUP BY Nume ORDER BY SUM(fisapacient.achitat) desc";
	
		DboFisapacient::strictFields(true);
		$p = DboFisapacient::finder()->findAllBySQL($sql);	
		 	
		for($i=0; $i<count($p); $i++){
			$serii = array();
			array_push($serii, array($i, (int)$p[$i]->totaldeplata));
			$data[] = array(
				'label' => $p[$i]->Nume,
				'data' => $serii,
			);	
		}
		$this->response['date'] = $data;
		return json_encode($this->response);	
	}
	
	
	protected function getMonthlyResults(){
		$dateStart = $this->getPost('dateStart');
		$dateEnd = $this->getPost('dateEnd');
	//	input
		$angajatid = $this->getRep('user','UserID');//$_REQUEST['angajatid'];
	//	limits	
		$page = $this->getPost('page'); 	//	get the requested page 
		$limit = $this->getPost('rows'); 	//	get how many rows we want to have into the grid 
		
	//	order	
		$sidx = $this->getPost('sidx'); 	//	get index row - i.e. user click to sort
		$sord = $this->getPost('sord');		//	get the direction
		if(!$sidx) $sidx =1; 

		DboFisapacient::strictFields(true);
		$sql = "SELECT COUNT(*) AS cnt FROM events WHERE DATE_FORMAT(eventStart,'%Y-%m-%d') = CURDATE() AND eventUser = " . $angajatid;
		$pTotal = DboFisapacient::finder()->findBySql($sql);
		$count = $pTotal->cnt;

		if( $count >0 ) { 
			$total_pages = ceil($count/$limit); 
		} else { 
			$total_pages = 1; 
		} 
		
		if ($page > $total_pages){
			$page = $total_pages; 
		}
		$start = $limit*$page - $limit; // do not put $limit*($page - 1) 
		
		$criteria = new ModelActiveRecordCriteria();
		if($sidx!=1){
			$criteria->OrdersBy[$sidx] = $sord;
		}
		$criteria->Limit = $limit;
		$criteria->Offset = $start; 
		
		//$sql = "SELECT SUM(fisapacient.achitat) AS totalachitat, CONCAT(pacienti.nume, ' ', pacienti.prenume) AS Nume, SUM(fisapacient.deplata) AS totaldeplata, fisapacient.achitat - fisapacient.deplata AS diferenta From fisapacient, pacienti 
		//WHERE fisapacient.pacientid = pacienti.pacientid GROUP BY Nume ORDER BY SUM(fisapacient.achitat) desc";
		
		$sql = "SELECT date_format(fisapacient.data_exec, '%Y') AS Anul, date_format(fisapacient.data_exec, '%m') AS Luna, angajati.nume as Medic, SUM(fisapacient.deplata) AS Efectuat, SUM(fisapacient.achitat) AS Incasat
			FROM fisapacient INNER JOIN angajati ON fisapacient.angajatid = angajati.angajatid
			WHERE fisapacient.data_exec BETWEEN '" . datefmt($dateStart, "Y-m-d") . "' AND '" . datefmt($dateEnd, "Y-m-d") . "'
			GROUP BY date_format(fisapacient.data_exec, '%Y'), date_format(fisapacient.data_exec, '%m'), angajati.nume
			ORDER BY date_format(fisapacient.data_exec, '%Y'), date_format(fisapacient.data_exec, '%m')";
		
		$p = DboFisapacient::finder()->findAllBySQL($sql);
		$this->response['rows'] = $p;
		$this->response['total'] = count($p);
		
		return json_encode($this->response);
	
	}
	
	
	
	protected function plotNewPatientsMonth(){
		$dateStart = $this->getPost('dateStart');
		$dateEnd = $this->getPost('dateEnd');
			
		$sql = "SELECT count(dataIntrare) AS intrare, unix_timestamp(date_format(dataIntrare, '%Y-%m-01 00:00'))*1000 as luna From pacienti 
		GROUP BY date_format(dataIntrare, '%Y'), date_format(dataIntrare, '%m') 
		ORDER BY dataIntrare desc";
	
		DboFisapacient::strictFields(true);
		$p = DboFisapacient::finder()->findAllBySQL($sql);	
		$serii = array(); 	
		for($i=0; $i<count($p); $i++){			
			array_push($serii, array($p[$i]->luna, (int)$p[$i]->intrare));			
		}
		$data[] = array(
				'label' => '2010',
				'data' => $serii,
			);	
		$this->response['date'] = $data;
		return json_encode($this->response);	
	}
	
	
	protected function plotTreatmentMonth(){
		$dateStart = $this->getPost('dateStart');
		$dateEnd = $this->getPost('dateEnd');
			
		$sql = "SELECT count(data_exec) AS NrTrat, unix_timestamp(date_format(data_exec, '%Y-%m-01 00:00'))*1000 as luna From fisapacient 
		GROUP BY date_format(data_exec, '%Y'), date_format(data_exec, '%m') 
		ORDER BY data_exec desc";
	
		DboFisapacient::strictFields(true);
		$p = DboFisapacient::finder()->findAllBySQL($sql);	
		$serii = array(); 	
		for($i=0; $i<count($p); $i++){			
			array_push($serii, array($p[$i]->luna, (int)$p[$i]->NrTrat));
			
		}
		$data[] = array(
				'label' => '2010',
				'data' => $serii,
			);	
		$this->response['date'] = $data;
		return json_encode($this->response);	
	}
	
	protected function plotMonthlyResults(){
		
		$an = DboAngajati::finder(array('angajatid','nume'))->findAll();
		foreach ($an as $usr){
			
			$sql = "SELECT SUM(fisapacient.deplata) AS Efectuat, angajati.nume, unix_timestamp(date_format(data_exec, '%Y-%m-01 00:00'))*1000 as luna 
			FROM fisapacient INNER JOIN angajati ON fisapacient.angajatid = angajati.angajatid 
			WHERE angajati.angajatid = " . $usr->angajatid . " 
			And date_format(fisapacient.data_exec, '%Y')= '2012'
			GROUP BY date_format(fisapacient.data_exec, '%Y'), date_format(fisapacient.data_exec, '%m'), angajati.nume  
			ORDER BY data_exec desc";
		
			DboFisapacient::strictFields(true);
			$p = DboFisapacient::finder()->findAllBySQL($sql);	
			$serii = array(); 
			
			for($i=0; $i<count($p); $i++){			
					array_push($serii, array($p[$i]->luna, (int)$p[$i]->Efectuat));			
				}
			$data[] = array('label' => $usr->nume,	'data' => $serii,);
		}
				
		$this->response['date'] = $data;
		return json_encode($this->response);	
	}

}

