<?php

/**
 * page home. the main page
 */
class PageMaps extends PageBase implements PageModel{
	
	
	public $pname = 'maps';
	
	
	public function getCss(){
		return array(
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}
	
	
	public $accessMode = "";


	public function getJs(){
		return array(
			'js/app',
			'js/forms',
			'js/sw2a',
			'assets/gmaps/gmaps',
			'js/page/'.ucfirst($this->pname),
			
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
		//print_r($seg);
		//$this->testSaga();

	}
	
	
	protected function testSaga(){
		
		DboClienti::strictFields(true);
		$sql1 = "SELECT adresaid, adresa1, localitate FROM adrese WHERE isActive = 1 AND adresaid > 854 LIMIT 200";
		$p = DboClienti::finder()->findAllBySql($sql1);
		
		$lat = "";
	
		if (count($p) > 0) {		
			for($i=0; $i<count($p); $i++){
				//$restanta = $restanta + $p[$i]->totalachitat - $p[$i]->totaldeplata;
				$adresa = $p[$i]->adresa1 . "+" . $p[$i]->localitate;
				$latlong = $this->getLatLong($adresa);
				echo $p[$i]->adresaid . "," . $p[$i]->adresa1 . "," . $p[$i]->localitate . "," . $latlong . "<br>";
				
				DboAdrese::strictFields(true);
				$sql = "UPDATE adrese SET gps = '" . $latlong . "' WHERE adresaid = '" . $p[$i]->adresaid . "'";
				$event = DboAdrese::finder()->findAllBySql( $sql );
			}		
		}
	}
		
	
	protected function loadSolicitariLocations(){
	    
	    //$date_start = ($this->getPost('date_start')) ? $this->getPost('date_start') : date("d.m.Y");
	    //$date_end = ($this->getPost('date_end')) ? $this->getPost('date_end') : date('d.m.Y', strtotime('+30 days', time()));
	    
	    //alerte sesizari
	    DboSolicitari::strictFields(true);
	    $sql = "SELECT DISTINCT(s.solicitareid), s.*,  s.solicitareid AS solicitareid, s.clientid AS clientid, c.nume AS nume,
				an.nume AS angajat, a.adresa1, a.adresa2, a.localitate, a.judet, a.gps, DATE_FORMAT(s.solData,'%d.%m.%Y') AS solData
		FROM solicitari s
		LEFT JOIN clienti c ON s.clientid = c.clientid
		LEFT JOIN adrese a ON s.adresaid = a.adresaid
		LEFT JOIN angajati an ON s.angajatOut = an.angajatid
		WHERE s.isActive = 1 AND status < 2 AND a.isClient=1";
	    //WHERE l.isActive = 1 AND data_intrare < DATE(DATE_ADD(data_intrare, INTERVAL 10 DAY)) AND data_send_client IS NULL";
	    //echo $sql;
	    $fp = DboSolicitari::finder()->findAllBySql($sql);
	    
	    if (count($fp) > 0) {
	        foreach($fp as $p){
	            $color = 'blue';
	            $color = ($p->status > 0) ? 'green' : 'blue'; 
	            
	            $latlong = explode(',', $p->gps);
	            if (count($latlong)>1){
	                $lat = $latlong[0];
	                $long = $latlong[1];
	                $data[] = array (
	                    'solicitareid' => $p->solicitareid,
	                    'lat' => $lat,
	                    'long' => $long,
	                    'client' => $p->nume,
	                    'color' => $color,
	                    'data' => $p->solData,
	                    'angajat' => $p->angajat,
	                    'adresa' => $p->adresa1 .' ' . $p->adresa2 . ' ' . $p->localitate . ' ' . $p->judet . '<br>' . $p->tel_solicitant,
	                    'details' => str_replace(array('\r\n','\r','\n'), '<br/>', $p->deranjament),
	                    'observatii' => str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii),
	                );
	            }
	        }
	    }
	    
	    $this->response['err'] = FALSE;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	protected function loadServiceLocations(){
	    
	    //$date_start = ($this->getPost('date_start')) ? $this->getPost('date_start') : date("d.m.Y");
	    //$date_end = ($this->getPost('date_end')) ? $this->getPost('date_end') : date('d.m.Y', strtotime('+30 days', time()));
	    
	    //alerte sesizari
	    DboSolicitari::strictFields(true);
	    $sql = "SELECT DISTINCT(s.solicitareid), s.*,  s.solicitareid AS solicitareid, s.clientid AS clientid, c.nume AS nume,
				an.nume AS angajat, a.adresa1, a.adresa2, a.localitate, a.judet, a.gps, DATE_FORMAT(s.solData,'%d.%m.%Y') AS solData
		FROM solicitari s
		LEFT JOIN clienti c ON s.clientid = c.clientid
		LEFT JOIN adrese a ON s.adresaid = a.adresaid
		LEFT JOIN angajati an ON s.angajatOut = an.angajatid
		WHERE s.isActive = 1 AND status < 3 AND a.isClient=1";
	    //WHERE l.isActive = 1 AND data_intrare < DATE(DATE_ADD(data_intrare, INTERVAL 10 DAY)) AND data_send_client IS NULL";
	    //echo $sql;
	    $fp = DboSolicitari::finder()->findAllBySql($sql);
	    
	    if (count($fp) > 0) {
	        foreach($fp as $p){
	            
	            $color = 'blue';
	            //$color = ($p->status > 0) ? 'green' : 'blue';
	            if ($p->status < 1) $color = 'blue';
	            if ($p->status == 1) $color = 'red';
	            if ($p->status == 2) $color = 'green';
	            
	            $latlong = explode(',', $p->gps);
	            if (count($latlong)>1){
	                $lat = $latlong[0];
	                $long = $latlong[1];
	                $data[] = array (
	                    'solicitareid' => $p->solicitareid,
	                    'lat' => $lat,
	                    'long' => $long,
	                    'client' => $p->nume,
	                    'color' => $color,
	                    'data' => $p->solData,
	                    'angajat' => $p->angajat,
	                    'adresa' => $p->adresa1 .' ' . $p->adresa2 . ' ' . $p->localitate . ' ' . $p->judet . '<br>' . $p->tel_solicitant,
	                    'details' => str_replace(array('\r\n','\r','\n'), '<br/>', $p->deranjament),
	                    'observatii' => str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii),
	                );
	            }
	        }
	    }
	    
	    $this->response['err'] = FALSE;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	protected function loadServiceLocations_cucontract(){
	    
	    //$date_start = ($this->getPost('date_start')) ? $this->getPost('date_start') : date("d.m.Y");
	    //$date_end = ($this->getPost('date_end')) ? $this->getPost('date_end') : date('d.m.Y', strtotime('+30 days', time()));
	    
	    //alerte sesizari
	    DboContract::strictFields(true);
	    $sql = "SELECT DISTINCT(s.contractid), s.*,  s.contractid AS contractid, s.clientid AS clientid, c.nume AS nume, 
        a.adresa1, a.adresa2, a.localitate, a.judet, a.gps
		FROM contract s
		LEFT JOIN clienti c ON s.clientid = c.clientid
		LEFT JOIN adrese a ON s.livrare_adresaid = a.adresaid
		WHERE s.isActive = 1 AND a.isClient=1";
	    //WHERE l.isActive = 1 AND data_intrare < DATE(DATE_ADD(data_intrare, INTERVAL 10 DAY)) AND data_send_client IS NULL";
	    //echo $sql;
	    $fp = DboContract::finder()->findAllBySql($sql);
	    
	    if (count($fp) > 0) {
	        foreach($fp as $p){
	            
	            $detaliu = '';
	            DboContract_det::strictFields(true);
	            $sql = "SELECT * FROM contract_det cd
        		  WHERE contractid = '" . $p->contractid . "' AND cd.isActive = 1";
	            //echo $sql;
	            $cd = DboContract_det::finder()->findAllBySql($sql);
	            foreach($cd as $c){
	                $detaliu .= $c->denumire . ' - ' . $c->serie . '<br/>';
	            }
	            
	            
	            $latlong = explode(',', $p->gps);
	            if (count($latlong)>1){
	                $lat = $latlong[0];
	                $long = $latlong[1];
	                $data[] = array (
	                    'contractid' => $p->contractid,
	                    'lat' => $lat,
	                    'long' => $long,
	                    'client' => $p->nume,
	                    'color' => 'red',
	                    'adresa' => $p->adresa1 .' ' . $p->adresa2 . ' ' . $p->localitate . ' ' . $p->judet,// . '<br>' . $p->tel_solicitant,
	                    'details' => str_replace(array('\r\n','\r','\n'), '<br/>', $detaliu),
	                    'observatii' => str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii),
	                );
	            }
	        }
	    }
	    
	    $this->response['err'] = FALSE;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	
	protected function loadServiceLocations_old(){
	
		$date_start = ($this->getPost('date_start')) ? $this->getPost('date_start') : date("d.m.Y");
		$date_end = ($this->getPost('date_end')) ? $this->getPost('date_end') : date('d.m.Y', strtotime('+30 days', time()));
	
		DboEvents_recall::strictFields(true);
		$sql = "SELECT * FROM ( ";
	
		$sql .= "SELECT 0 AS recallId, 0 AS recallUser, 0 AS clientid, c.nume AS nume, ct.end_contract AS recallStart, '' AS recallType,
					CONCAT('incetare contract ', ct.nrcontract, ' / ', CAST(DATE_FORMAT(ct.data_contract, '%d.%m.%Y') AS CHAR(10)) ) AS recallObs, a.gps
					FROM contracte ct
					LEFT JOIN clienti c ON ct.clientid = c.clientid
					LEFT JOIN adrese a ON ct.adresaid = a.adresaid
					WHERE end_contract BETWEEN '".$date_start."' AND '".$date_end."' AND ct.isActive = 1 AND a.isClient=1";
		$sql .= " UNION ALL ";
		$sql .= "SELECT 0 AS recallId, 0 AS recallUser, 0 AS clientid, c.nume AS nume, ct.data_garantie AS recallStart, '' AS recallType,
					CONCAT('incetare garantie ', ct.nrcontract, ' / ', CAST(DATE_FORMAT(ct.data_contract, '%d.%m.%Y') AS CHAR(10)) ) AS recallObs, a.gps
					FROM contracte ct LEFT JOIN clienti c ON ct.clientid = c.clientid
					LEFT JOIN adrese a ON ct.adresaid = a.adresaid
					WHERE data_garantie BETWEEN '".$date_start."' AND '".$date_end."' AND ct.isActive = 1 AND a.isClient=1";
		$sql .= ") a ORDER BY recallStart ASC";
		//echo $sql;
		$fp = DboEvents_recall::finder()->findAllBySql($sql);
	
		$data = array();
	
		if (count($fp) > 0) {
			foreach($fp as $p){
				$latlong = explode(',', $p->gps);
				$lat = $latlong[0];
				$long = $latlong[1];
				$data[] = array (
						'serviceid' => $p->recallId,
						'lat' => $lat,
						'long' => $long,
						'client' => $p->nume,
						'color' => 'red',
						'details' => $p->recallObs
				);
			}
		}
	
		//alerte service
		DboService::strictFields(true);
		$sql = "SELECT DISTINCT(l.serviceid), l.*, l.serviceid AS serviceid, l.clientid AS clientid, c.nume AS nume, m.denumire AS echipament, a.gps
		FROM service l
		LEFT JOIN clienti c ON l.clientid = c.clientid
		LEFT JOIN adrese a ON l.adresaid = a.adresaid
		LEFT JOIN materiale m ON l.materialid = m.materialid
		WHERE l.isActive = 1 AND data_send_client IS NULL";
		//WHERE l.isActive = 1 AND data_intrare < DATE(DATE_ADD(data_intrare, INTERVAL 10 DAY)) AND data_send_client IS NULL";
		//echo $sql;
		$fp = DboService::finder()->findAllBySql($sql);
	
		if (count($fp) > 0) {
			foreach($fp as $p){
				$latlong = explode(',', $p->gps);
				if (count($latlong)>1){
					$lat = $latlong[0];
					$long = $latlong[1];
					$data[] = array (
							'serviceid' => $p->serviceid,
							'lat' => $lat,
							'long' => $long,
							'client' => $p->nume,
							'color' => 'blue',
							'details' => 'lucrari service'
					);
				}
			}
		}
	
		$this->response['err'] = FALSE;
		$this->response['data'] = $data;
		return json_encode($this->response);
	}
	

}

