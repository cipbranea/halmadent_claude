<?php
/**
 * page patient. the main page
 */
class PageComanda extends PageBase implements PageModel{


	public $pname = 'comanda';
	
	
	public $permName = 'PERM_COMANDA';


	public function getCss(){
		return array(
			'skin/' . SKIN_NAME . '/css/reset',
			'skin/' . SKIN_NAME . '/css/main',
			'skin/' . SKIN_NAME . '/css/jqueryui',
			'skin/' . SKIN_NAME . '/css/flexigrid',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname),
			'js/framework/jquery.ux/upload-form/css/style',
		);
	}


	public function getJs(){
		return array(
			'js/framework/jquery.ux/design/html5',
			'js/framework/jquery/jquery-1.7.2.min',
			'js/framework/jquery.ux/ui/js/jquery-ui-1.8.9.custom.min',
			'js/framework/jquery/jquery.form',
			'js/framework/jquery/json',
			'js/framework/jquery.ux/design/common',
			'js/framework/jquery.ux/design/standard',
			'js/framework/jquery.ux/design/jquery.tip',
			'js/framework/jquery.ux/design/jquery.hashchange',	
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),	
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
		require_once APP_PATH . 'lib/UploadHandler.php';				
		$this->securityRedirect('login');
		$this->PageAccess();
		parent::pageData();		
	}
	
	
	protected function LoadGridComenzi(){		
		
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

		DboLucrari_det::strictFields(true);
		$sql = "SELECT *, sum(cant) AS total FROM lucrari_det WHERE comanda = 1 AND isActive = 1 " . $where . " GROUP BY operatiuneid ";
		$pTotal = DboLucrari_det::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "SELECT *, sum(cant) AS total FROM lucrari_det WHERE comanda = 1 AND isActive = 1 " . $where . " GROUP BY operatiuneid ";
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
		
			$check = '';//'checked = "checked"';
			$disabled = '';//'disabled="disabled"';
			
			for($i=0; $i<count($p); $i++){	
				
				$comanda = ($p[$i]->comanda == 1) ? 'comanda' : '';
				
				if ($p[$i]->data) {
					$check = 'checked = "checked"';
					$disabled = 'disabled="disabled"';
				}
				
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'detaliuid' => $p[$i]->detaliuid,
								//'check' => '<input id="dataid' . $p[$i]->detaliuid . '" class="data_check" type="checkbox" ' . $check . ' ' . $disabled . '/>',
								'comanda' => $p[$i]->comanda,
								'cat' => $p[$i]->cat,
								'denumire' => $p[$i]->denumire,
								'operatiuneid' => $p[$i]->operatiuneid,
								'um' => $p[$i]->um,
								'cant' => $p[$i]->total,
								'pret' => $p[$i]->pret,
								'valoare' => $p[$i]->valoare,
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
	
	
	
	/*
	 * 
	 * DETALII COMANDA
	 * 
	 */
	
	protected function LoadGridDetaliiComanda(){		
		
		$operatiuneid = $this->getPost('operatiuneid');
		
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

		DboLucrari_det::strictFields(true);
		$sql = "SELECT * FROM lucrari_det WHERE comanda = 1 AND operatiuneid = '" . $operatiuneid . "' AND isActive = 1 " . $where;
		$pTotal = DboLucrari_det::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "SELECT * FROM lucrari_det WHERE comanda = 1 AND operatiuneid = '" . $operatiuneid . "' AND isActive = 1 " . $where;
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
		
			$check = '';//'checked = "checked"';
			$disabled = '';//'disabled="disabled"';
			
			for($i=0; $i<count($p); $i++){	
				
				$comanda = ($p[$i]->comanda == 1) ? 'comanda' : '';
				
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'detaliuid' => $p[$i]->detaliuid,
								'check' => '<input id="dataid' . $p[$i]->detaliuid . '" class="data_check" value="' . $p[$i]->detaliuid . '" type="checkbox"/>',
								'lucrareid' => $p[$i]->lucrareid,
								'denumire' => $p[$i]->denumire,
								'operatiuneid' => $p[$i]->operatiuneid,
								'um' => $p[$i]->um,
								'cant' => $p[$i]->cant,
								'pret' => $p[$i]->pret,
								'valoare' => $p[$i]->valoare,
								'det_observatii' => $p[$i]->observatii,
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
	
		
	protected function orderedDetaliu(){
		$detaliuid = $this->getPost('detaliuid');
				
		DboLucrari_det::strictFields(false);
		//$a = DboLucrari_det::finder()->findBydetaliuid($detaliuid);
		$up = DboLucrari_det::finder()->findBySql("UPDATE lucrari_det SET comanda = '0' WHERE detaliuid = '". $detaliuid ."'");
		//$a->comanda = 0;
		//$a->comanda = 0;	
		//$a->save();	
			
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
}	