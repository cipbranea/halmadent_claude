<?php


/**
 * page patient. the main page
 */
class PageService extends PageBase implements PageModel{


	public $pname = 'service';
	
	
	public $permName = 'PERM_SERVICE';


	public function getCss(){
		return array(
			//'assets/rateit/rateit',	
			'assets/datetimepicker/jquery-ui-timepicker-addon',
			'assets/bootstrap-select/css/bootstrap-select',
			'assets/upload-form/css/style',
			'assets/fancybox3/jquery.fancybox',
			'assets/bootstrap3-dialog/src/css/bootstrap-dialog',
		    'assets/jquery-datatables-checkboxes/css/dataTables.checkboxes',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)			
		);
	}


	public function getJs(){
		return array(			
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/frm/editClient',
			'js/page/frm/editAdresa',
			//'assets/rateit/jquery.rateit',
			'assets/datetimepicker/jquery-ui-timepicker-addon',
			'assets/bootstrap-select/js/bootstrap-select',
			'assets/bootstrap-select/js/i18n/defaults-ro_RO',
			'assets/upload-form/js/jquery.knob',
			'assets/upload-form/js/jquery.ui.widget-custom',
			'assets/upload-form/js/jquery.iframe-transport',
			'assets/upload-form/js/jquery.fileupload',
			'assets/fancybox3/jquery.fancybox',
			'assets/bootstrap3-dialog/src/js/bootstrap-dialog',
		    'assets/jquery-datatables-checkboxes/js/dataTables.checkboxes.min',
		    'assets/signature_pad',
		    'assets/moment.min',
            'js/page/frm/generate_claim',
			'js/page/service/imagini',
		    'js/page/frm/awb',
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
		require_once APP_PATH . 'lib/UploadHandler.php';
		parent::pageData();	
		$this->securityRedirect('login');	
		$this->PageAccess();
		
		$s = $this->registry->get("segments");
		$seg = explode('.', $s[1]);
		$this->subpage = $seg[0];
	}
	
		
	protected function LoadGridSolicitari(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
		
		$finalizate = ($this->getPost('finalizate') == "true") ? " AND s.status < 3 " : "";
		$status = ($this->getPost('search_status') != '') ? " AND status = '" . $this->getPost('search_status') . "' " : "";
		//$angajat = ($this->getPost('search_angajat') > 0) ? " AND angajat = '" . $this->getPost('search_angajat') . "' " : "";

		
		
		DboSolicitari::strictFields(true);
		//$select = "SELECT COUNT(contractid) AS total FROM contracte WHERE  isActive = 1 ";
		$select = "SELECT COUNT(s.solicitareid) AS total, s.status AS status 
				FROM solicitari s WHERE s.isActive = 1 " . $finalizate . $status;
			
		DboSolicitari::strictFields(true);
		$fp = DboSolicitari::finder()->findBySql($select);
		$recordsTotal = $fp->total;		
		
		$select = "SELECT s.solicitareid AS solicitareid, s.solData, "; 
		//if ($this->getPost('search_angajat')) $select .= "FIND_IN_SET('".$this->getPost('search_angajat')."',s.angajatOut) AS atribuit, ";
        $select .= "s.deranjament, s.urgenta AS urgenta, s.status AS status, c.nume AS client, s.solicitant, s.tel_solicitant, s.remediere,
		a.adresa1 AS adresa, a.localitate AS localitate, s.observatii, s.sol_online    
		FROM solicitari s, adrese a, clienti c 
		WHERE a.adresaid = s.adresaid AND c.clientid = s.clientid AND s.isActive = 1 AND a.isClient=1" . $finalizate . $status;
        
        $select = "SELECT s.solicitareid AS solicitareid, s.solData, s.deranjament, s.urgenta AS urgenta, s.status AS status, c.nume AS client, s.solicitant, s.tel_solicitant, 
        s.remediere, a.adresa1 AS adresa, a.localitate AS localitate, s.observatii, s.sol_online, s.angajatOut
        FROM solicitari s
        LEFT JOIN clienti c ON s.clientid = c.clientid
        LEFT JOIN adrese a ON a.adresaid = s.adresaid AND a.isClient=1
        WHERE s.isActive = 1" . $finalizate . $status;  
        
        if ($this->getPost('search_angajat')) $select .= " AND FIND_IN_SET('".$this->getPost('search_angajat')."',s.angajatOut) > 0 ";
	
		//echo $select;
	
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value'])){
	
			/* WHERE Clause for searching */
			for($i=0 ; $i<count($_POST['columns']);$i++){
				$column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
				if ($_POST['columns'][$i]['searchable'] == 'true') {
					$where[]="$column like '%".$_POST['search']['value']."%'";
				}
				//if ($this->getPost('search_angajat')) $where[] = " AND atribuit > 0";
			}
			$where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
			/* End WHERE */
	
			$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	
	
			$fp = DboSolicitari::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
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
	            
				//$programat = ($p->programat != 0) ? '<span class="icon16 clock with-tip" title="Programata" style="margin:0 0 0 5px;padding:0;"></span>' : '';
			    $status = ($p->status == 1) ? '<span class="icon-clock font-red" title="Programata" style="font-size:14px;"></span>' : '';
			    $status = ($p->status == 2) ? '<span class="icon-check font-green" title="Finalizata" style="font-size:14px;"></span>' : '';
			    $status = "";
			    if ($p->status == 1) $status = 'de programat';//'<span class="icon-clock font-red" title="Programata" style="font-size:14px;"></span>';
			    if ($p->status == 2) $status = 'programat';//'<span class="icon-check font-green" title="Finalizata" style="font-size:14px;"></span>';
			    if ($p->status == 3) $status = 'finalizat';
			    //if ($p->sol_online != '') $status = 'online';
				/*
				if ($p->status == 1) {
					//finalizat
					$status = '<span class="icon-check font-green" title="Finalizata" style="font-size:14px;"></span>';
					//$status = '<label class="label label-sm label-success"><i class="icon-check font-greens" title="Finalizata"></i></label>';
				}
				else {
					$status = ($p->programat != 0) ? '<span class="icon-clock with-tip font-red large-icons" title="Programata" style="font-size:14px;"></span>' : '';
				}
				*/
				$solData = (!strtotime($p->solData))? '' : date("d.m.Y", strtotime($p->solData));
				
				$angajati = json_decode($this->getRep('user','Users'), true);

				
				$data[] = array (						
						'solicitareid' => $p->solicitareid,
						//'lucrareid' => $p->lucrareid,
						'solData' => $solData,
				        'angajatOut' => getNumeById($angajati, $p->angajatOut),
						//'urgenta' => '<span class="star-' . $p->urgenta . '-red"></span>',
						'urgenta' => '<div class="rateit" data-rateit-value="'.$p->urgenta.'" data-rateit-ispreset="true" data-rateit-readonly="true" data-rateit-min="0" data-rateit-max="3" data-rateit-mode="font" style="font-size:20px"></div>',
						'client' => $p->client,
						'localitate' => $p->localitate,
						'adresa' => $p->adresa,
				        'deranjament' => cleanText($p->deranjament),//str_replace(array('\r\n','\r','\n'), '<br/>', $p->deranjament),
						'solicitant' => $p->solicitant,
						'tel_solicitant' => $p->tel_solicitant,
						'status' => $status,// $p->status,
				        'remediere' => cleanText($p->remediere),//str_replace(array('\r\n','\r','\n'), '<br/>', $p->remediere),
				        'observatii' => cleanText($p->observatii),//str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii)						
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
		
		
	protected function getSolicitareDetails(){
		
		$solicitareid = ($this->getPost('solicitareid'));
		DboSolicitari::strictFields(true);
		$sql = "SELECT s.*, l.lucrareid,  
		DATE_FORMAT(s.solData,'%d.%m.%Y %H:%i') AS solData, DATE_FORMAT(s.data_programare,'%d.%m.%Y') AS data_programare,
		a.adresa1 AS locatie, c.nume AS numeclient, s.constatare AS constatare,  s.remediere AS remediere, s.observatii AS observatii, s.sol_online 
		 FROM solicitari s LEFT JOIN lucrari l USING(solicitareid), clienti c, adrese a
		 WHERE s.solicitareid = '" . $solicitareid . "' 
		 AND a.adresaid = s.adresaid AND c.clientid = s.clientid";			
		$pac = DboSolicitari::finder()->findBySQL($sql);
		
		DboAdrese::strictFields(true);
		$p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 AND isClient=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);			
		
		if (!empty($p)) {
		    $this->response['date'] = cleanText($p);
		}
		
		$this->response['rows'] = cleanText($pac);
		return json_encode($this->response);
	}
	
		
	
	protected function saveSolicitare(){
	    
	    //statusuri: 0-in lucru, default, 1-de programat, 2-programat, 3-finalizat
		
		$solicitareid = $this->getPost('solicitareid');
		$data = $this->getPost('data_contract');
		$insert = FALSE;
		$tip_sms = '';
		$log = '';
		$operatiune = 0;
		
		if (!is_array($this->getPost("angajatOut"))) {
			$angajatOut = $this->getPost("angajatOut");
		}
		else {
			$angajatOut = implode(",",$this->getPost("angajatOut"));
		}

		//print_r($this->getRep('user','Users'));
		
		DboSolicitari::strictFields(false);
		//$cont = ($solicitareid) ? DboSolicitari::finder()->findBysolicitareid($solicitareid) : new DboSolicitari();
		if($solicitareid) {
			$this->operationPerm(PERM_SOLICITARE, 'U');
			$cont = DboSolicitari::finder()->findBysolicitareid($solicitareid);			
			
			// daca schimb statusul in programat, trebuie sa aiba tehnician si data_programare
			if ($cont->status < 2 && $this->getPost("status") == 2){
			    $this->valid->filled_out(array('angajatOut', 'data_programare'));
			    if(!$this->valid->isValid()){
			        $this->response['err'] = TRUE;
			        $this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			        $this->response['errFields'] = array_unique($this->valid->getErrFields());
			        return json_encode($this->response);
			    }
			}
			
			// daca schimb statusul in finalizat trebuie sa aiba obligatoriu tehnician si dau finalizat cu data de azi
			if ($cont->status < 3 && $this->getPost("status") == 3){
			    $this->valid->filled_out(array('angajatOut'));
			    if(!$this->valid->isValid()){
			        $this->response['err'] = TRUE;
			        $this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			        $this->response['errFields'] = array_unique($this->valid->getErrFields());
			        return json_encode($this->response);
			    }
			    $cont->finalizat = date('Y-m-d');
			}
			
		}
		else {
			$this->operationPerm(PERM_SOLICITARE, 'C');
			$cont = new DboSolicitari();
			$cont->status = 0;
			$insert = TRUE;
		}		

		$this->valid->filled_out(array('solData', 'clientid', 'adresaid', 'numeclient', 'deranjament', 'solicitant', 'tel_solicitant'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		$this->valid->valid_phone('tel_solicitant');
		if(!$this->valid->isValid()){
		    $this->response['err'] = TRUE;
		    $this->response['msg'] = "Corectati numarul de telefon";
		    $this->response['errFields'] = array_unique($this->valid->getErrFields());
		    return json_encode($this->response);
		}
		
		$angajati = json_decode($this->getRep('user','Users'), true);
		
		//fac verificari la ce stadiu suntem si ce loghez in istoric		
		if($insert) {
		    $log = date('Y-m-d H:i') . " - adaugat: " . getNumeById($angajati, $this->getRep('user','UserID')) . "; ";
		    $tip_sms = 'preluare_manuala';
		}
		
		// fac prima atribuire de tehnician
		if($cont->angajatOut == '' && $this->getPost("angajatOut") != ''){
		    $log = date('Y-m-d H:i') . " (".getNumeById($angajati, $this->getRep('user','UserID')).") - directionat catre: " . getNumeById($angajati, $angajatOut) . "; ";
		    $tip_sms = 'alocare_prim_tehnician';
		}
		
		if(is_null($cont->data_programare) && $this->getPost("data_programare") != ''){
		    $log = date('Y-m-d H:i') . " (".getNumeById($angajati, $this->getRep('user','UserID')).") - programat in: " . $this->getPost("data_programare") . "; ";
		    $tip_sms = 'programare_interventie';
		}
		
		if(($cont->observatii == '' && $this->getPost("observatii") != '') || ($cont->observatii != $this->getPost("observatii"))){
		    $log = date('Y-m-d H:i') . " (".getNumeById($angajati, $this->getRep('user','UserID')).") - discutie client: " . $this->getPost("observatii") . "; ";
		}
		
		if(($cont->constatare == '' && $this->getPost("constatare") != '') || ($cont->constatare != $this->getPost("constatare"))){
		    $log = date('Y-m-d H:i') . " (".getNumeById($angajati, $this->getRep('user','UserID')).") - constatare: " . $this->getPost("constatare") . "; ";
		}
		
		if(($cont->remediere == '' && $this->getPost("remediere") != '') || ($cont->remediere != $this->getPost("remediere"))){
		    $log = date('Y-m-d H:i') . " (".getNumeById($angajati, $this->getRep('user','UserID')).") - remediere: " . $this->getPost("remediere") . "; ";
		}
		
		If($cont->status != $this->getPost('status')){
		    $log = date('Y-m-d H:i') . " (".getNumeById($angajati, $this->getRep('user','UserID')).") - schimbat status: " . $cont->status . " -> " . $this->getPost("status") . "; ";
		}
		
		// fac salvarea propriu-zisa
		if ($insert) $cont->angajatIn = $this->getRep('user','UserID');//$this->getPost('angajatIn');
		$cont->angajatOut = $angajatOut;
		$cont->clientid = $this->getPost('clientid');
		$cont->adresaid = $this->getPost('adresaid');
		$cont->solData = datefmt($this->getPost('solData'), "Y-m-d H:i");
		//$cont->progData = datefmt($this->getPost('progData'), "Y-m-d H:i");
		$cont->deranjament = $this->getPost('deranjament');
		$cont->solicitant = $this->getPost('solicitant');
		$cont->tel_solicitant = $this->getPost('tel_solicitant');
		$cont->urgenta = $this->getPost('urgenta');
		$cont->status = $this->getPost('status');
		$cont->observatii = $this->getPost('observatii');
		if($this->getPost('data_programare') != ''){
		   $cont->data_programare = datefmt($this->getPost('data_programare'), "Y-m-d");
		}
		$cont->constatare = $this->getPost('constatare');
		$cont->remediere = $this->getPost('remediere');
		$cont->istoric = ($cont->istoric != '') ? str_replace("\\\\", "\\", $cont->istoric) . "\n" . $log : $log;
		$cont->isActive = 1;		
		$cont->save();	
		
		if($this->getPost('data_programare') == '') $art = DboSolicitari::finder()->findBySql("UPDATE solicitari SET data_programare = null WHERE solicitareid = '". $cont->solicitareid . "'");
		
		/*
		if($insert) {
		    $this->sendSMSSolicitari('preluare_manuala', $cont->solicitareid);
		}
		
		if($prima_atribuire){
		    //trimit sms catre medic cu tehnicienii si catre tehnicieni
		    $this->sendSMSSolicitari('alocare_prim_tehnician', $cont->solicitareid);
		}
		*/
		
		if($tip_sms != '' && $this->getPost('status') < 3) $this->sendSMSSolicitari($tip_sms, $cont->solicitareid);
		
		
		/*
		if($insert && $this->getPost('angajatIn') != '' && $this->getPost("angajatOut")){
		    //trimis sms angajatilor
		    $tools = new Tools();
		    
		    DboClienti::strictFields(true);
		    $sql = "SELECT c.nume, a.adresa1, a.adresa2, a.localitate FROM clienti c LEFT JOIN adrese a ON c.clientid = a.clientid
                    WHERE c.clientid = '". $this->getPost('clientid') ."' AND a.adresaid = '". $this->getPost('adresaid') ."' AND a.isClient=1";
		    $sol = DboClienti::finder()->findBySql($sql);
		    
		    DboAngajati::strictFields(false);
		    $sql = "SELECT nume, telefonservici FROM angajati WHERE angajatid IN (" . $angajatOut . ")";
		    $ang = DboAngajati::finder()->findAllBySql($sql);
		                
		    //trimit sms angajati
		    foreach($ang as $p){
		        $data = array (
		            'Solicitareid' => $cont->solicitareid,
		            'Client' => trim($sol->nume),
		            'Adresa' => utf8_encode(trim($sol->adresa1) . ' ' . trim($sol->adresa2) . ' ' . trim($sol->localitate)),
		            'Tel_client' => $this->getPost('tel_solicitant'),
		            'Urgenta' => $this->getPost('urgenta'). "*",
		            'Deranjament' => $this->getPost('deranjament'),
		            'Atribuit' => $p->nume,
		            'Telefon' => $p->telefonservici,
		            'Template' => 'sms_solicitare'
		        );
		        //$send = $tools->sendSMS($data);
		    }		    
		    
		}
		*/
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['solicitareid'] = $cont->solicitareid;
		return json_encode($this->response);
	}
	

	protected function deleteSolicitare()	{
		
		$this->operationPerm(PERM_SOLICITARE, 'D');		
	    
	    
		DboSolicitari::strictFields(false);
		$cont = DboSolicitari::finder()->findBysolicitareid($this->getPost("solicitareid"));
		$cont->isActive = 0;		
		$cont->save();
		//print_r($cont);
		
		//trebuie sterse si din lucrari, lucrari_det, programari
		/*
		DboLucrari::strictFields(false);
		$luc = DboLucrari::finder()->findBysolicitareid($this->getPost("solicitareid"));
		
		if ( count($luc)>0 ) {			
			//sterg lucrari
			$luc->isActive = 0;		
			$luc->save();
			
			// sterg lucrari_det
			DboLucrari_det::strictFields(true);
			$sql = "UPDATE lucrari_det SET isActive = '0' WHERE lucrareid = '" . $luc->lucrareid . "'";
			$luc_det = DboLucrari_det::finder()->findAllBySql( $sql );
			
			//sterg din programari
			DboEvents::strictFields(true);
			$sql = "UPDATE lucrari_det SET isActive = '0' WHERE lucrareid = '" . $luc->lucrareid . "'";
			$event = DboEvents::finder()->findAllBySql( $sql );
		}
		*/
		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	
	protected function sendSMSSolicitari($tip, $solicitareid){
	    
	    DboSolicitari::strictFields(false);
	    $sql = "SELECT * FROM solicitari WHERE solicitareid = '" . $solicitareid . "'";
	    $sol = DboSolicitari::finder()->findBySql($sql);
        
        
        //$angajati = json_decode($this->getRep('user','Users'), true);
	    $date_tehnician = '';
	    if($sol->angajatOut > 0){
            DboAngajati::strictFields(false);
            $sql = "SELECT nume, telefonservici FROM angajati WHERE angajatid IN (" . $sol->angajatOut . ")";
            $ang = DboAngajati::finder()->findAllBySql($sql);
            
            //compun text date tehnicieni            
            foreach($ang as $p){
                $date_tehnician .= $p->nume . ', telefon: ' . $p->telefonservici . ' ';            
            }
            //echo $date_tehnician;
	    }
        
        $tools = new Tools();
        
        switch ($tip) {
            case 'preluare_manuala':
                //trimite la medic
                $data1 = array (
                    'Solicitareid' => $sol->solicitareid,
                    'Telefon' => '0722322370',//$sol->tel_solicitant,
                    'Template' => 'sms_preluare_solicitare_online_medic'
                );
                $send1 = $tools->sendSMS($data1);
                
                //trimit SMS Georgianei
                $data2 = array (
                    'Solicitareid' => $sol->solicitareid,
                    'Telefon' => '0722322370',//'0721750807', //telefon Tepes
                    'Body' => 'Ai primit o solicitare de interventie inregistrata in OnService cu ID ' . $sol->solicitareid . '. Aloca cu prioritate un coleg prezent in Service.'
                );
                $send2 = $tools->sendSMS($data2);                 
                break;
                
            case 'alocare_prim_tehnician':
                //trimit sms medic
                $data1 = array (
                    'Solicitareid' => $sol->solicitareid,
                    'Telefon' => '0722322370',//$sol->tel_solicitant,
                    'Date_tehnician' => $date_tehnician,
                    'Template' => 'sms_alocare_tehnician_medic'
                );
                $send1 = $tools->sendSMS($data1);
                
                //trimit sms tehnician alocat
                foreach($ang as $p){
                    $data2 = array (
                        'Solicitareid' => $sol->solicitareid,
                        'Telefon' => '0722322370',//$p->telefonservici,
                        'Body' => 'Ai primit o solicitare de interventie inregistrata in OnService cu ID ' . $sol->solicitareid . '. Analizeaza cu prioritate situatia semnalata si contacteaza clientul la nevoie.',
                    );
                    $send2 = $tools->sendSMS($data2);  
                }                
                break;
                
                
            case 'programare_interventie':  
                //trimit sms medic
                $data1 = array (
                    'Solicitareid' => $sol->solicitareid,
                    'Data_programare' => date("d.m.Y", strtotime($sol->data_programare)),
                    'Date_tehnician' => $date_tehnician,
                    'Telefon' => '0722322370',//$sol->tel_solicitant,
                    'Template' => 'sms_programare_interventie'
                );
                $send1 = $tools->sendSMS($data1);
                break;
                
            default:
                $this->response['error'] = true;
                $this->response['msg'] = 'No valid action provided.';
        }

	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    return json_encode($this->response);
	}

	
	/*
	protected function SolicitareToLucrare(){
		$solicitareid = $this->getPost('solicitareid');

		// adaug in lucrare		
		DboSolicitari::strictFields(false);
		$sol = DboSolicitari::finder()->findBysolicitareid($solicitareid);

		DboLucrari::strictFields(false);
		$pac = new DboLucrari();		
		
		$pac->clientid = $sol->clientid;
		$pac->adresaid = $sol->adresaid;
		$pac->angajatid = '0';
		$pac->solicitareid = $solicitareid;
		$pac->tiplucrare = '1';
		$pac->deranjament = $sol->deranjament;
		$pac->observatii_solicitari = $sol->observatii;
		$pac->isActive = 1;
		$pac->save();

		$lucrareid = $pac->lucrareid;		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	*/
	
	/*
	 * END SOLICITARI
	 */
	
	
	
	
	
	/*
	 * 
	 * 
	 * fisa service
	 * 
	 */
	
	protected function loadGridService(){		
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
		
		//$finalizate = ($this->getPost('finalizate') == "true") ? "AND data_send_client IS NULL  AND l.status < 2" : " ";
	    
		
		$finalizate = "";//" 1=1 ";//"AND data_send_client IS NULL  AND l.status < 2";
		
		$status = $this->getPost('status');
		if (is_array($status)) {
		    if(in_array('0', $status)) $finalizate = $finalizate . "(l.data_send_client IS NULL  AND l.status < 2)"; //in lucru
		    if(in_array('1', $status)) $finalizate = ($finalizate == '') ? $finalizate . "l.status = 1 AND data_send_client IS NOT NULL" : $finalizate . " OR l.status = 1 AND data_send_client IS NOT NULL"; //finalizat
		    if(in_array('2', $status)) $finalizate = ($finalizate == '') ? $finalizate . "l.status = 1 AND data_send_client IS NULL" : $finalizate . " OR l.status = 1 AND data_send_client IS NULL"; //reparat
		    if(in_array('3', $status)) $finalizate = ($finalizate == '') ? $finalizate . "(l.status = 2 OR l.comandaid > 0)" : $finalizate . " OR (l.status = 2 OR l.comandaid > 0)"; //din reclamatii
		    if(in_array('4', $status)) $finalizate = ($finalizate == '') ? $finalizate . "sc.data_out IS NOT NULL" : $finalizate . " OR sc.data_out IS NOT NULL"; //piesa trimisa

    		$finalizate = "AND (" . $finalizate . ")";
		}
		else{
		    $finalizate = '';
		}
			
		
		$select = "SELECT count(DISTINCT(l.serviceid)) as total
				FROM service l
				LEFT JOIN clienti c ON l.clientid = c.clientid
				LEFT JOIN adrese a ON l.adresaid = a.adresaid
				WHERE l.isActive = 1 AND l.tip = 0 AND a.isClient=1 " . $finalizate;
		//echo $select;
		
		$select = "
		SELECT DISTINCT(l.serviceid), l.serviceid AS serviceid, l.data_intrare, l.serie, l.clientid AS clientid, c.nume AS nume, l.adresaid AS adresaid, a.localitate AS localitate,
				a.adresa1 AS adresa, l.denumire AS denumire, l.status AS status, l.urgent AS urgent, l.defect,
				l.data_send_service, l.data_receive_service, l.data_send_client, l.rezolvare, l.mod_rezolvare,
				sc.data_out, sc.data_in, l.factura_serv, l.comandaid, cl.claimid AS claimid, sc.serie AS serie_schimb
		FROM service l
		LEFT JOIN clienti c ON l.clientid = c.clientid
		LEFT JOIN adrese a ON l.adresaid = a.adresaid
		LEFT JOIN service_schimb sc ON sc.serviceid = l.serviceid
        LEFT JOIN service_claim cl ON cl.serviceid = l.serviceid
		WHERE l.isActive = 1 AND l.tip = 0 AND a.isClient=1 " . $finalizate;

		DboService::strictFields(true);
		$fp = DboService::finder()->findAllBySql($select);
		$recordsTotal = count($fp);
		
		/*
		$select = "SELECT c.clientid AS clientid, c.nume AS nume, cif, tipclient, reprezentant, CONCAT(telefonM,' ',telefonF) AS telefon, deplata, achitat, achitat - deplata AS sold,
					a.adresa1 AS adresa, a.localitate AS localitate
					FROM clienti c RIGHT JOIN adrese a ON c.clientid = a.clientid
					WHERE a.sediu = 1 AND c.isActive = 1";
		*/
		
		
	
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
	
				
			$fp = DboService::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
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
		$fp = DboService::finder()->findAllBySql($sql);
		$data = array();
	
		
		if( count($fp) > 0 ){
			foreach($fp as $p){				
      
				$icon = '';
				$stat = '';
				$urgent = ($p->urgent == 1) ? '<span class="font-red large-icons with-tip status" title="Urgent"><i class="fa fa-star"></i></span>' : '';
				
				// daca e comanda, nu pun in lucru				
				if ($p->status == 0) $stat = '<span class="icon-wrench font-blue large-icons with-tip status" title="In lucru"></span>';
				//if ($p->comanda > 0) $stat = '<span class="icon-basket font-red large-icons with-tip status" title="Aprovizionare"></span>';
				if ($p->status == 1 && $p->data_send_client) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Finalizat"></span>';
				if ($p->status == 1 && is_null($p->data_send_client)) $stat = '<span class="icon-check font-red large-icons with-tip status" title="Reparat"></span>';
				if ($p->status == 2 || $p->comandaid > 0) $stat = $stat . '<span class="icon-user font-red large-icons with-tip status" title="Din reclamatii client"></span>';
				
				$piesa = "";

				if ($p->data_out <> '') {
					$piesa = '<span class="icon-action-redo font-red large-icons with-tip status" title="Piesa schimb trimisa"></span>';
				}
				if ($p->data_in <> ''){
				    $piesa = '<span class="icon-action-undo font-green large-icons with-tip status" title="Piesa schimb primita"></span>';
				}

				
				$data[] = array (
						'serviceid' => $p->serviceid,
						//'status' => $status,
						'status' => $urgent . $stat . $piesa,
				        'comandaid' => ($p->comandaid > 0) ? $p->comandaid : '',
						'serie' => $p->serie,
				        'claimid' => $p->claimid,
						'clientid' => $p->clientid,
						'nume' => $p->nume,
						'adresaid' => $p->adresaid,
						'adresa' => $p->adresa,
						'localitate' => $p->localitate,
				        'denumire' => cleanText($p->denumire),
						'defect' => cleanText($p->defect),
						'mod_rezolvare' => $p->mod_rezolvare,
				        'rezolvare' => cleanText($p->rezolvare),
						'data_intrare' => ($p->data_intrare) ? date('d.m.Y', strtotime($p->data_intrare)) : '',//$data_intrare,
						'data_send_service' => ($p->data_send_service) ? date('d.m.Y', strtotime($p->data_send_service)) : '',//$data_send_service,
						'data_receive_service' => ($p->data_receive_service) ? date('d.m.Y', strtotime($p->data_receive_service)) : '',//$data_receive_service,
						'data_send_client' => ($p->data_send_client) ? date('d.m.Y', strtotime($p->data_send_client)) : '',//$data_send_client
						//'comanda' => $p->comanda,
				        'factura_serv' => $p->factura_serv,
				        'serie_schimb' => $p->serie_schimb
				);
			}
		};
	
		$this->response['err'] = FALSE;
		$this->response['finalizat'] = $finalizate;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;		
		return json_encode($this->response);
	
	}
	
	protected function loadGridResultTehnician(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $src_tehnician = $this->getPost('src_tehnician');	    
	    
	    if ($src_tehnician == ''){
	        //echo 'aici';
	        $this->response['err'] = FALSE;
	        $this->response['draw'] = 0;
	        $this->response['recordsTotal'] = 0;
	        $this->response['recordsFiltered'] = 0;
	        $this->response['data'] = array();
	        return json_encode($this->response);
	    }
	    
	    $select = "SELECT COUNT(DISTINCT(cd.serviceid)) AS total
				FROM service_det cd
				WHERE det_angajatid = '" . $src_tehnician . "' AND cd.isActive = 1 ";
	    
	    DboService_Det::strictFields(true);
	    $fp = DboService_Det::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "
		SELECT DISTINCT(s.serviceid) AS serviceid, s.data_intrare, s.serie, s.clientid AS clientid, c.nume AS nume, s.adresaid AS adresaid, a.localitate AS localitate,
				a.adresa1 AS adresa, m.denumire AS denumire, s.status AS status, s.urgent AS urgent, s.defect,
				s.data_send_service, s.data_receive_service, s.data_send_client, s.rezolvare, s.mod_rezolvare
		FROM service_det l, service s, clienti c, adrese a, articole m
        WHERE l.serviceid = s.serviceid
		AND s.clientid = c.clientid
		AND s.adresaid = a.adresaid
		AND s.articolid = m.articolid
		AND l.isActive = 1 AND a.isClient=1 AND s.tip = 0 AND l.det_angajatid = '" . $src_tehnician . "'";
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
	        
	        
	        $fp = DboService::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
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
	    $fp = DboService::finder()->findAllBySql($sql);
	    $data = array();
	    
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){
	            
	            $icon = '';
	            $urgent = ($p->urgent == 1) ? '<span class="font-red large-icons with-tip status" title="Urgent"><i class="fa fa-star"></i></span>' : '';
	            
	            // daca e comanda, nu pun in lucru
	            if ($p->status == 0) $stat = '<span class="icon-wrench font-blue large-icons with-tip status" title="In lucru"></span>';
	            //if ($p->comanda > 0) $stat = '<span class="icon-basket font-red large-icons with-tip status" title="Aprovizionare"></span>';
	            if ($p->status == 1) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Reparat"></span>';
	            
	            $data[] = array (
	                'serviceid' => $p->serviceid,
	                'data_intrare' => date('d.m.Y', strtotime($p->data_intrare)),
	                'status' => $urgent . $stat,
	                'denumire' => cleanText($p->denumire),
	                'serie' => $p->serie,
	                'clientid' => $p->clientid,
	                'nume' => $p->nume,
	                'adresaid' => $p->adresaid,
	                'adresa' => $p->adresa,
	                'localitate' => $p->localitate,
	                'defect' => cleanText($p->defect),
	                'mod_rezolvare' => $p->mod_rezolvare,
	                'rezolvare' => cleanText($p->rezolvare),
                    'data_send_client' => ($p->data_send_client) ? date('d.m.Y', strtotime($p->data_send_client)) : '',//$data_send_client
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
	
		
	protected function getService(){
		$serviceid = ($this->getPost('serviceid'));
	
		if ($serviceid != null) {
			DboService::strictFields(true);
			/*
				$str_sql = "SELECT c.clientid, a.adresaid, l.*, con.nrcontract, c.deplata - c.achitat AS sold, c.nume AS numeclient, c.nume AS nume, a.adresa1 AS locatie
				FROM clienti c, adrese a, lucrari l
				LEFT JOIN contracte con ON l.contractid = con.contractid AND con.isActive=1 WHERE l.lucrareid = '" . $lucrareid . "'
				AND a.clientid = l.clientid AND c.clientid = l.clientid AND l.isActive = 1";
				*/
			$str_sql = "SELECT l.*, l.serviceid AS serviceid, l.clientid AS clientid, c.nume AS nume, l.adresaid AS adresaid, a.localitate AS localitate, a.adresa1 AS adresa, l.status AS status,
						DATE_FORMAT(l.data_intrare, '%d.%m.%Y') AS data_intrare, DATE_FORMAT(l.data_factura, '%d.%m.%Y') AS data_factura, DATE_FORMAT(l.data_send_service, '%d.%m.%Y') AS data_send_service, DATE_FORMAT(l.data_receive_service, '%d.%m.%Y') AS data_receive_service,
						DATE_FORMAT(l.data_send_client, '%d.%m.%Y') AS data_send_client, m.denumire AS denumire, ev.nume AS numefurnizor, c.nume AS numeclient, s.claimid
						FROM service l
						LEFT JOIN clienti c ON l.clientid = c.clientid
						LEFT JOIN adrese a ON l.adresaid = a.adresaid
						LEFT JOIN furnizori ev ON l.furnizorid = ev.furnizorid
						LEFT JOIN articole m ON l.articolid = m.articolid
                        LEFT JOIN service_claim s ON l.serviceid = s.serviceid
						WHERE l.serviceid = '" . $serviceid . "' AND a.isClient=1";
				
				
			//echo $str_sql;
			$pac = DboService::finder()->findBySQL($str_sql);
				
			DboAdrese::strictFields(true);
			$p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 AND isClient=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);
				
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
	
	
	
	protected function saveFisaService(){	
		// validez prima data drepturile pe CRUD	
		DboService::strictFields(false);
		//$pac = ($this->getPost("lucrareid")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
		if ($this->getPost("serviceid")) {
			//$this->userPerm( $this->getPost("serviceid") );
			$this->operationPerm(PERM_FISASERVICE, 'U');
			$pac = DboService::finder()->findByserviceid($this->getPost("serviceid"));
			$status = $pac->status;
		}
		else {
			$this->operationPerm(PERM_FISASERVICE, 'C');
			$pac = new DboService();
		}
	
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
	
		$this->valid->filled_out(array('clientid','adresaid','denumire','serie','data_intrare','inregistrat_de','articolid'));//
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
		//echo '2';
		
		/*
		//nu mai adaug articol nou!!!
		if ($this->getPost('articolid') == ''){		
			$art = new PageGestiune();
			$articolid = $art->addArticol($this->getPost('denumire'));	
		}
		*/
		if($this->getPost('claimid') > 0){
		    //are claim generat

		}
		else{
		    $pac->tip = 0;
		    $pac->angajatid = $this->getPost('angajatid');
		    $pac->inregistrat_de = $this->getPost('inregistrat_de');
		    $pac->clientid = $this->getPost('clientid');
		    $pac->adresaid = $this->getPost('adresaid');
		    
		    $pac->furnizorid = $this->getPost('furnizorid');
		    $pac->articolid = ($this->getPost('articolid') != '') ? $this->getPost('articolid') : $articolid;
		    $pac->denumire = strtoupper($this->getPost('denumire'));
		    $pac->serie = $this->getPost('serie');
		    $pac->factura = $this->getPost('factura');
		    $pac->data_factura = ($this->getPost('data_factura')) ? datefmt($this->getPost('data_factura'), "Y-m-d") : 'NULL';
		    $pac->accesorii = $this->getPost('accesorii');
		    $pac->garantie = $this->getPost('garantie');
		    $pac->status = (isset($status) && $status == 2) ? '2' : $this->getPost('status');
		}	
		
		$pac->urgent = $this->getPost('urgent');
		$pac->livrare_adresaid = $this->getPost('livrare_adresaid');
		//$pac->end_garantie = ($this->getPost('end_garantie')) ? datefmt($this->getPost('end_garantie'), "Y-m-d") : 'NULL';;
		$pac->alt_furnizor = $this->getPost('alt_furnizor');
		$pac->defect = $this->getPost('defect');
		$pac->accesory_sent = $this->getPost('accesory_sent');
		$pac->constatare = $this->getPost('constatare');
		$pac->rezolvare = $this->getPost('rezolvare');
		$pac->rezolvare_service = $this->getPost('rezolvare_service');
		$pac->recomandari = $this->getPost('recomandari');
		$pac->mod_rezolvare = $this->getPost('mod_rezolvare');
		$pac->mod_achitare = $this->getPost('mod_achitare');
		$pac->data_intrare = ($this->getPost('data_intrare')) ? datefmt($this->getPost('data_intrare'), "Y-m-d") : 'NULL';
		$pac->data_est_rez = ($this->getPost('data_est_rez')) ? datefmt($this->getPost('data_est_rez'), "Y-m-d") : 'NULL';
		$pac->data_send_service = ($this->getPost('data_send_service')) ? datefmt($this->getPost('data_send_service'), "Y-m-d") : 'NULL';
		$pac->data_receive_service = ($this->getPost('data_receive_service')) ? datefmt($this->getPost('data_receive_service'), "Y-m-d") : 'NULL';
		$pac->data_send_client = ($this->getPost('data_send_client') != '') ? datefmt($this->getPost('data_send_client'), "Y-m-d") : 'NULL';
		$pac->cost_primire = $this->getPost('cost_primire');
		$pac->cost = $this->getPost('cost');
		$pac->cost_serv_ext = $this->getPost('cost_serv_ext');
		$pac->factura_serv = $this->getPost('factura_serv');
		$pac->observatii = $this->getPost('observatii');
		$pac->status = (isset($status) && $status == 2) ? '2' : $this->getPost('status');
		$pac->isActive = 1;
	
		$pac->save();
	
		//echo '3';
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['serviceid'] = $pac->serviceid;
		return json_encode($this->response);
	}
	
	
	protected function deleteService()	{
		//$this->operationPerm(PERM_FISASERVICE, 'D');
		//$this->userPerm( $this->getPost("serviceid") );
	
		DboService::strictFields(false);
		$pac = DboService::finder()->findByserviceid($this->getPost("serviceid"));
		$pac->isActive = 0;
		$pac->save();
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	
	protected function searchMatMan(){
	    
	    $gest = new PageGestiune();
	    
	    /*
	    if($this->getPost("angajatid")){
    	    $sql_dep = "select cv.catID, cv.categoryID FROM category_value cv 
                        LEFT JOIN category c ON c.categoryID = cv.categoryID AND c.categoryName = 'depozite' 
                        WHERE obs = '" . $this->getPost('angajatid') . "'";
    		
    	    if($this->getPost("angajatid")) $depozit = DboCategory_value::finder('catID')->findBySql($sql_dep);     		
    		$this->response['date'] = $gest->searchMatMan($this->getPost("search_key"), TRUE, $depozit->catID);
	    }
	    else{
	        $this->response['date'] = $gest->searchMatMan($this->getPost("search_key"), TRUE);
	    }
	    */
	    
	    //cautare fara depozit angajat, doar pentru test
	    $this->response['date'] = $gest->searchMatMan($this->getPost("search_key"), TRUE);		
		return json_encode($this->response);
	}
		
	
	protected function getSaleDataByCompAndProduct(){
		
		//$clientid = str_pad($this->getPost('clientid'), 5, '0', STR_PAD_LEFT);
		$articolid = str_pad($this->getPost('articolid'), 8, '0', STR_PAD_LEFT);
		
		//DboClienti::strictFields(true);
		//$sql = "SELECT *, DATE_FORMAT(image_date, '%d.%m.%Y') AS data FROM image WHERE lucrareid = '" . $serviceid . "' AND type = 'service' ORDER BY image_date ASC";
		$c = DboCLienti::finder('extID')->findByclientid($this->getPost('clientid'));
		$clientid = $c->extID;
		$c = DboArticole::finder('ext_articolid')->findByarticolid($this->getPost('articolid'));
		$articolid = $c->ext_articolid;
		
		$sql_SAGA = "select c.cod AS clientid, c.denumire, c.nr_iesire AS factura, p.garantie,
					c.data AS data, i.cod AS articolid, i.denumire, i.text_supl, extract(day from c.data)||'.'||extract(month from c.data)||'.'||extract(year from c.data) AS data_fact
					FROM iesiri c JOIN ies_det i ON c.id_iesire = i.id_iesire JOIN articole p ON i.cod = p.cod
					WHERE c.cod = '".$clientid."' AND i.cod = '".$articolid."' AND c.validat = 'V'";
		//WHERE c.cod = '01969' AND i.cod = '00000576' AND c.validat = 'V'";
		$saga = new Saga(SAGA_HOST1);
		$sp = $saga->getSaga($sql_SAGA, false);
		
		//echo $sql_SAGA;
		
		$data = array();
		
		
		if( count($sp) > 0 ){
			foreach($sp as $p){		
				//$data_fact = date('d.m.Y', strtotime($p->data_fact));
				
				$data[] = array (
					'factura' => $p->factura,
					'data_fact' => date('d.m.Y', strtotime($p->data_fact)),
					'serie' => $p->text_supl,
					'garantie' => date('d.m.Y', strtotime($p->data_fact. ' + '.$p->garantie.' months')),//DATE(DATE_ADD($data_fact, '+ '.$p->garantie.' MONTH')),// $p->garantie
				);
			}
		};
		
		$this->response['err'] = FALSE;
		$this->response['date'] = $data;
		return json_encode($this->response);
	}
	
	
	/*
	 *
	 *  Manopere Service
	 *
	 */
	
	protected function loadGridManService(){
		
		$serviceid = $this->getPost('serviceid');
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$select = "SELECT count(DISTINCT(service_man_id)) as total
				FROM service_man
				WHERE isActive = 1 AND man_serviceid = '" . $serviceid ."'";
		//echo $select;
	
		DboService_man::strictFields(true);
		$fp = DboService_man::finder()->findBySql($select);
		$recordsTotal = $fp->total;		
	
		$select = "SELECT sm.*, DATE_FORMAT(sm.man_data, '%d.%m.%Y') AS man_data
				FROM service_man sm				
				WHERE sm.isActive = 1 AND sm.man_serviceid = '" . $serviceid ."'";	
		//echo $select;			
		$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
		$recordsFiltered = $recordsTotal;
	
		$fp = DboService_man::finder()->findAllBySql($sql);
		$data = array();	
	
		if( count($fp) > 0 ){
				
			$angajat = array();
			DboAngajati::strictFields(true);
			$sql = "SELECT angajatid, nume FROM angajati";
			$an = DboAngajati::finder()->findAllBySql($sql);
	
			for($i=0; $i<count($an); $i++){
				//$angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
				$angajat[$an[$i]->angajatid] = $an[$i]->nume;
			}
				
			foreach($fp as $p){
				//$nume_angajati = (strtr($p->man_angajatid, $angajat) != '0') ? strtr($p->man_angajatid, $angajat) : '';	
			    $arr_angajati = array_filter(explode(",", $p->man_angajatid));
				$ang = array();
				for ($j=0; $j<count($arr_angajati); $j++){
				    $ang[] = $angajat[$arr_angajati[$j]];
				}
				$data[] = array (
						'service_man_id' => $p->service_man_id,
						'man_serviceid' => $p->man_serviceid,
						'man_data' => $p->man_data,
				        'man_angajat' => implode('<br>', $ang),//str_replace(', ', '<br>', $nume_angajati),
						'man_timp' => $p->man_timp,
						'man_angajatid' => $p->man_angajatid,
				        'constatare' => cleanText($p->constatare),//$p->constatare,//nl2br($p->constatare)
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
	
	
	protected function saveManService(){
		// validez prima data drepturile pe CRUD
		DboService_man::strictFields(false);
		if ($this->getPost("service_man_id")) {
			//$this->userPerm( $this->getPost("serviceid") );
			$this->operationPerm(PERM_FISASERVICE, 'U');
			$pac = DboService_man::finder()->findByservice_man_id($this->getPost("service_man_id"));
		}
		else {
			$this->operationPerm(PERM_FISASERVICE, 'C');
			$pac = new DboService_man();
		}
	
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
	
		$this->valid->filled_out(array('man_angajatid','man_data','man_timp'));//
		if(!$this->valid->isValid()) {
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		$this->valid->valid_number(array('timp'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Campul trebuie sa fie numeric.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		//echo '2';
	
		if (!is_array($this->getPost("man_angajatid"))) {
			$man_angajatid = $this->getPost("man_angajatid");
		}
		else {
			$man_angajatid = implode(",",$this->getPost("man_angajatid"));
		}
	
		$pac->man_serviceid = $this->getPost('man_serviceid');
		$pac->man_data = datefmt($this->getPost('man_data'), "Y-m-d");
		$pac->man_angajatid = $man_angajatid;
		$pac->man_timp = $this->getPost('man_timp');
		$pac->constatare = $this->getPost('constatare');
		$pac->save();	
		//echo '3';
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['service_man_id'] = $pac->service_man_id;
		return json_encode($this->response);
	}
	
	
	protected function deleteManService()	{
		//$this->operationPerm(PERM_FISASERVICE, 'D');
		//$this->userPerm( $this->getPost("det_serviceid") );

		$sql_man = sprintf("UPDATE service_man SET isActive = 0 WHERE service_man_id = '%s'", $this->getPost("service_man_id"));
		$det = DboService_det::finder()->findAllbySql($sql_man);
		
		//DboService_det::strictFields(false);		
		$sql = sprintf("UPDATE service_det SET isActive = 0 WHERE service_man_id = '%s'", $this->getPost("service_man_id"));
		$det = DboService_det::finder()->findAllbySql($sql);

	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	
	/*
	 * 
	 *  DetService
	 * 
	 */
	
	protected function loadGridDetService(){
		
		$serviceid = $this->getPost('serviceid');
		$service_man_id = $this->getPost('service_man_id');
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
		
		if ($service_man_id <> ''){
			$cust_sel = "ld.service_man_id = '" . $service_man_id ."'";
		}
		else{
			$cust_sel = "ld.serviceid = '" . $serviceid ."'";
		}
		
		$cust_sel = "ld.serviceid = '" . $serviceid ."'";
	
		$select = "SELECT count(DISTINCT(ld.det_serviceid)) as total
				FROM service_det ld
				LEFT JOIN articole a ON ld.det_articolid = a.articolid
				LEFT JOIN service_man sm ON ld.service_man_id = sm.service_man_id
				WHERE ld.isActive = 1 AND " . $cust_sel;
		//echo $select;
	
		DboService_det::strictFields(true);
		$fp = DboService_det::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT ld.*, DATE_FORMAT(sm.man_data, '%d.%m.%Y') AS data, a.denumire AS det_denumire, sm.*, a.cod_ext
				FROM service_det ld
				LEFT JOIN articole a ON ld.det_articolid = a.articolid
				LEFT JOIN service_man sm ON ld.service_man_id = sm.service_man_id
				WHERE ld.isActive = 1 AND " . $cust_sel; 
	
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
	
	
			$fp = DboService_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
	
		$fp = DboService_det::finder()->findAllBySql($sql);
		$data = array();
		
		$total = 0;
		$totalEuro = 0;
	
	
		if( count($fp) > 0 ){
			
			$angajat = array();
			DboAngajati::strictFields(true);
			$sql = "SELECT angajatid, nume FROM angajati";
			$an = DboAngajati::finder()->findAllBySql($sql);
				
			for($i=0; $i<count($an); $i++){
				//$angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
			    $angajat[$an[$i]->angajatid] = $an[$i]->nume;
			}
			
			foreach($fp as $p){
				//$status_color = ($this->valid->valid_date($p->data_send_client)) ? $status_color : "green";
				//$nume_angajati = (strtr($p->det_angajatid, $angajat) != '0') ? strtr($p->det_angajatid, $angajat) : '';
				//$nume_angajati = (strtr($p->det_angajatid, $angajat) != '0') ? strtr($p->det_angajatid, $angajat) : '';
			    $arr_angajati = array_filter(explode(",", $p->det_angajatid));
			    $ang = array();
			    for ($j=0; $j<count($arr_angajati); $j++){
			        $ang[] = $angajat[$arr_angajati[$j]];
			    }
				$det_denumire = ($p->comanda == 1) ? '<span style="color:red;">'.$p->det_denumire.'</span>' : $p->det_denumire;
				$det_denumire = ($p->comanda == 2) ? '<span style="color:blue;">'.$p->det_denumire.'</span>' : $p->det_denumire;
				
				//$den_garantial = ($p->garantial == 1) ? 'furnizor' : '';
				//$den_garantial = ($p->garantial == 2) ? 'Halmadent' : '';
				if($p->garantial == 1){
				    $den_garantial = 'furnizor';
				}
				elseif($p->garantial == 2){
				    $den_garantial = 'Halmadent';
				}
				else {
				    $den_garantial = '';
				}
				
		
				$data[] = array (
					'serviceid' => $p->serviceid,
					'det_serviceid' => $p->det_serviceid,
					'det_data' => $p->data,
					'det_ext_articolid' => $p->det_ext_articolid,
				    'det_articolid' => $p->det_articolid,
					'det_denumire' => ($p->det_articolid == '999999') ? 'MANOPERA' : $p->det_denumire,
					'det_cant' => $p->det_cant,
					'det_pret' => number_format($p->det_pret, 2),
					'det_pretEuro' => number_format($p->det_pretEuro, 2),
					'det_serie' => $p->det_serie,
				    'det_garantie' => $p->det_garantie,
					'det_angajatid' => $p->man_angajatid,
				    'det_angajat' => implode('<br>', $ang),//str_replace(',', '<br>', $nume_angajati),
					'comanda' => $p->comanda,
					'denumire' => ($p->det_articolid == '999999') ? 'MANOPERA' : $p->det_denumire,
					'garantial' => $p->garantial,
				    'cod_ext' => $p->cod_ext,
				    'den_garantial'=> $den_garantial
				);
				
				$total += $p->det_cant * $p->det_pret;
				$totalEuro += $p->det_cant * $p->det_pretEuro;
			}
		};
	
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
		$this->response['totalRON'] = number_format($total + $totalEuro * $this->getRep('global','CursEuro') ,2);
		$this->response['totalEuro'] = number_format($totalEuro,2);
		
		return json_encode($this->response);	
	}
	
	
	protected function saveDetService(){
		
		// preluat in service_man
		if (!is_array($this->getPost("det_angajatid"))) {
			$det_angajatid = $this->getPost("det_angajatid");
		}
		else {
			$det_angajatid = implode(",",$this->getPost("det_angajatid"));
		}
		
		// validez prima data drepturile pe CRUD
		DboService_det::strictFields(false);
		if ($this->getPost("det_serviceid")) {
			//$this->userPerm( $this->getPost("serviceid") );
			//$this->operationPerm(PERM_FISASERVICE, 'U');
			DboService_det::strictFields(false);
			$pac = DboService_det::finder()->findBydet_serviceid($this->getPost("det_serviceid"));
		}
		else {
			$this->operationPerm(PERM_FISASERVICE, 'C');
			$pac = new DboService_det();
			
			$pac->service_man_id = $this->getPost('service_man_id');
			$pac->det_data = datefmt($this->getPost('det_data'), "Y-m-d");
			$pac->det_angajatid = $det_angajatid;
		}
	
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
		
		if ($this->getPost('manopera') != 1){
			$this->valid->filled_out(array('det_denumire'));			
		}
	
		//$this->valid->filled_out(array('det_denumire','det_cant'));//
		$this->valid->filled_out(array('det_cant'));//
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		
		$this->valid->valid_number(array('det_pret', 'det_pretEuro', 'det_cant'));//
		if(!$this->valid->isValid())	{
			$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
			$err_msg = "Pretul trebuie sa fie numeric";
		}
		/*
		if (floatval($this->getPost('det_pret')) > 0 && floatval($this->getPost('det_pretEuro')) > 0){
			$ErrFields = array_merge($ErrFields, array('det_pret', 'det_pretEuro'));
			$err_msg = "Pretul trebuie sa fie numeric";
		}
		*/
		/*
		if (!$this->getPost('manopera')){
		    $this->valid->filled_out(array('det_cant'));//
		    $ErrFields = array_merge($ErrFields, array('det_articolid'));
		    $err_msg = "Nu ati selectat piesa de schimb";
		}
	    */
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
		
		if(!$this->getPost('manopera')) {	
		    /*
			if ($this->getPost('det_articolid') == ''){
				//$art = new PageGestiune();
				//$articolid = $art->addArticol($this->getPost('det_denumire'));
			    $this->response['err'] = TRUE;
			    $this->response['msg'] = "Nu puteti adauga articole.";			    
			    return json_encode($this->response);
			}			
			else{
				$articolid = $this->getPost('det_articolid');
			}
			*/
			$articolid = $this->getPost('det_articolid');
			if($this->getPost("addArticol") == "true"){
			    $gest = new PageGestiune();
			    $articolid = $gest->addArticol($this->getPost('det_denumire'), $this->getPost('det_um'), $this->getPost('det_pret'), $this->getPost('pretEuro'), 0, $this->getPost('det_cod_ext'), $this->getPost('listaid'));
			}
		}
		else{
			$articolid = '999999';
		}
				
		
		//bag in comenzi
		//echo $pac->comanda;
		if ($articolid != '999999'){
		    if($this->getPost("det_comanda") == '1'){
    		    //echo "comanda";
    		    $comid = $this->updateComenzi("FS", $this->getPost('serviceid'), $articolid, $this->getPost('det_cant'), 1);
    		}
		}
		
		//echo $det_angajatid;
		$pac->serviceid = $this->getPost('serviceid');
		//$pac->det_man_id = $this->getPost('serviceid');
		$pac->det_articolid = $articolid;
		$pac->garantial = $this->getPost('garantial');// ? 1 : 0;
		$pac->det_cant = $this->getPost('det_cant');
		$pac->det_pret = $this->getPost('det_pret');
		$pac->det_pretEuro = $this->getPost('det_pretEuro');
		$pac->det_serie = $this->getPost('det_serie');
		$pac->det_garantie = $this->getPost('det_garantie');
		//$pac->comanda = ($this->getPost('det_comanda') == '1') ? 1 : 0;
		$pac->comanda = ($this->getPost('stoc') > $this->getPost('det_cant')) ? 0 : $this->getPost('det_cant') - $this->getPost('stoc');
		$pac->save();
		
		if($this->getPost('garantial') > 0){
			//$gest = new PageGestiune();
			//$stornoid = $gest->ReturGarantial($this->getPost('serviceid'), $this->getPost('det_serviceid'), $this->getPost('det_articolid'), $this->getPost('det_denumire'), $this->getPost('det_cant'));
		}
		

	
		//echo '3';
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['det_serviceid'] = $pac->det_serviceid;
		//$this->response['garantial'] = $this->getPost('garantial');
		return json_encode($this->response);
	}
	
	
	protected function deleteDetService()	{
		//$this->operationPerm(PERM_FISASERVICE, 'D');
		//$this->userPerm( $this->getPost("det_serviceid") );
	
		DboService_det::strictFields(false);
		$pac = DboService_det::finder()->findBydet_serviceid($this->getPost("det_serviceid"));
		$comanda = $pac->comanda;
		$pac->isActive = 0;
		$pac->save();
		
		//fac storno in miscari
		//DboMiscari::strictFields(false);
		//$misc = DboMiscari::finder()->findBydet_serviceid($this->getPost("det_serviceid"));
		//echo $comanda;
		if ($comanda == 2) {
			//am gasit-o, fac storno
			$gest = new PageGestiune();
			$stornoid = $gest->StornoMiscari('FS', $this->getPost('det_serviceid'));
			//echo $stornoid;
		}	
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	protected function getStoc(){		
		$articolid = $this->getPost('articolid');
		$comp = $this->getPost('comp');
		
		$gestiune = new PageGestiune();
		$stoc = $gestiune->calculStoc($articolid,1);
				
		$this->response['err'] = FALSE;
		$this->response['stoc'] = $stoc;
		return json_encode($this->response);
	}
	
	protected function getDetReclamatii(){
	    
	    $sql = "SELECT a.denumire AS det_denumire, a.cod_ext
				FROM service_det ld
				LEFT JOIN articole a ON ld.det_articolid = a.articolid
				LEFT JOIN service_man sm ON ld.service_man_id = sm.service_man_id
				WHERE ld.isActive = 1 AND serviceid = '" . $this->getPost("serviceid") . "'"; 
	    
	    DboService_det::strictFields(true);
	    $pac = DboService_det::finder()->findAllBySql($sql);
	    
	    $this->response['err'] = FALSE;
	    $this->response['data'] = $pac;
	    return json_encode($this->response);
	}
	
	protected function addNewArticol(){
		
		DboArticole::strictFields(false);
		$man = new DboArticole();		
		
		$man->denumire = strtoupper($this->getPost('det_denumire'));
		$man->pret = $this->getPost('det_pret');
		$man->um = 'buc';
		$man->save();
		
		$articolid = $man->articolid;
		
		$this->response['err'] = FALSE;
		$this->response['articolid'] = $articolid;
		return json_encode($this->response);
		
	}
	
	
	protected function loadGridServiceSchimb(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		DboService_schimb::strictFields(true);
		//$select = "SELECT COUNT(contractid) AS total FROM contracte WHERE  isActive = 1 ";
		$select = "SELECT COUNT(s.schimb_id) AS total
				FROM service_schimb s 
				WHERE s.serviceid = '" . $this->getPost('serviceid') . "' AND s.isActive = 1 ";
			
		DboService_schimb::strictFields(true);
		$fp = DboService_schimb::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
	
		$select = "SELECT s.schimb_id, s.serviceid, s.articolid, a.denumire, s.serie, s.cant, 
				   DATE_FORMAT(s.data_out, '%d.%m.%Y') AS data_out, DATE_FORMAT(s.data_in, '%d.%m.%Y') AS data_in,
				   s.angajatid_in, s.angajatid_out, s.awb
			FROM service_schimb s LEFT JOIN articole a ON s.articolid = a.articolid 
			WHERE s.serviceid = '" . $this->getPost('serviceid') . "' AND s.isActive = 1";
	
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
	
	
			//$fp = DboContracte::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			//$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
	
		//echo $sql;
		
		$fp = DboService_schimb::finder()->findAllBySql($sql);
		$data = array();
		
		
		
		
		/*
		if( count($fp) > 0 ){
		    
		    $angajat = array();
		    DboAngajati::strictFields(true);
		    $sql = "SELECT angajatid, nume FROM angajati";
		    $an = DboAngajati::finder()->findAllBySql($sql);
		    
		    for($i=0; $i<count($an); $i++){
		        //$angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
		        $angajat[$an[$i]->angajatid] = $an[$i]->nume;
		    }
		    
		    foreach($fp as $p){
		        //$nume_angajati = (strtr($p->man_angajatid, $angajat) != '0') ? strtr($p->man_angajatid, $angajat) : '';
		        $arr_angajati = explode(",", $p->man_angajatid);
		        $ang = array();
		        for ($j=0; $j<count($arr_angajati); $j++){
		            $ang[] = $angajat[$arr_angajati[$j]];
		        }
		        $data[] = array (
		            'service_man_id' => $p->service_man_id,
		            'man_serviceid' => $p->man_serviceid,
		            'man_data' => $p->man_data,
		            'man_angajat' => implode('<br>', $ang),//str_replace(', ', '<br>', $nume_angajati),
		            'man_timp' => $p->man_timp,
		            'man_angajatid' => $p->man_angajatid,
		            'constatare' => cleanText($p->constatare),//$p->constatare,//nl2br($p->constatare)
		        );
		    }
		};
		*/
	
	
		if( count($fp) > 0 ){	
			
			$angajat = array();
			DboAngajati::strictFields(true);
			$sql = "SELECT angajatid, nume FROM angajati";
			$an = DboAngajati::finder()->findAllBySql($sql);
			
			for($i=0; $i<count($an); $i++){
				$angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
			}		
			//print_r($angajat);
			foreach($fp as $p){
				$angajat_in = (strtr($p->angajatid_in, $angajat) != '0') ? strtr($p->angajatid_in, $angajat) : '';
				$angajat_out = (strtr($p->angajatid_out, $angajat) != '0') ? strtr($p->angajatid_out, $angajat) : '';
				//print_r($angajat_out);
				//print_r($angajat_in);
				
			    $arr_angajat_in = array_filter(explode(",", $p->angajatid_in));
			    $angajat_in = array();
			    //print_r($arr_angajat_in);
			    //echo count($arr_angajat_in);
			    for ($j=0; $j<count($arr_angajat_in); $j++){
			        //echo $arr_angajat_in[$j];
			        $angajat_in[] = $angajat[$arr_angajat_in[$j]];
			    }
			    
			    $arr_angajat_out = array_filter(explode(",", $p->angajatid_out));
			    $angajat_out = array();
			    for ($j=0; $j<count($arr_angajat_out); $j++){
			        $angajat_out[] = $angajat[$arr_angajat_out[$j]];
			    }
			    //print_r($angajat_out);
			    //$out = array_merge(explode(",", $p->angajatid_out), $angajat);
			    //print_r(explode(",", $p->angajatid_out));
			
				$data[] = array (
						'schimb_id' => $p->schimb_id,
						'serviceid' => $p->serviceid,
						'articolid' => $p->articolid,
				        'denumire' => cleanText($p->denumire),
						'serie' => $p->serie,
						'data_out' => $p->data_out,
				        'awb' => $p->awb,
						'data_in' => $p->data_in,
						'angajatid_in' => $p->angajatid_in,
						'angajatid_out' => $p->angajatid_out,
				        'angajat_in' => implode('<br>', $angajat_in),//str_replace(',', '<br>', $angajat_in),//$angajat_in,
				        'angajat_out' => implode('<br>', $angajat_out),//str_replace(',', '<br>', $angajat_out),//$angajat_out,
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
	
	protected function saveSchimbService(){
	
		/*
		if (!is_array($this->getPost("det_angajatid"))) {
			$det_angajatid = $this->getPost("det_angajatid");
		}
		else {
			$det_angajatid = implode(",",$this->getPost("det_angajatid"));
		}
		*/
		$angajatid_in = $this->getPost("angajatid_in");
		$angajatid_in = (!is_array($angajatid_in)) ? $angajatid_in : implode(",", $angajatid_in);
		$angajatid_out = $this->getPost("angajatid_out");
		$angajatid_out = (!is_array($angajatid_out)) ? $angajatid_out : implode(",", $angajatid_out);
	
		// validez prima data drepturile pe CRUD
		DboService_schimb::strictFields(false);
		if ($this->getPost("schimb_id")) {
			//$this->userPerm( $this->getPost("serviceid") );
			//$this->operationPerm(PERM_FISASERVICE, 'U');
			//DboService_schimb::strictFields(false);
			$pac = DboService_schimb::finder()->findByschimb_id($this->getPost("schimb_id"));
		}
		else {
			$this->operationPerm(PERM_FISASERVICE, 'C');
			$pac = new DboService_schimb();
		}
	
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
	
		$this->valid->filled_out(array('schimb_denumire','data_out','angajatid_out'));//
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
	
	
		if ($this->getPost('schimb_articolid') == ''){
			$art = new PageGestiune();
			$articolid = $art->addArticol($this->getPost('schimb_denumire'), 'buc', 0,0,0,'',0);
		}
		else{
			$articolid = $this->getPost('schimb_articolid');
		}
	
		//echo $det_angajatid;
		$pac->serviceid = $this->getPost('serviceid');
		$pac->articolid = $articolid;
		$pac->serie = $this->getPost('schimb_serie');
		$pac->data_out = ($this->getPost('data_out')) ? datefmt($this->getPost('data_out'), "Y-m-d") : 'NULL';//datefmt($this->getPost('data_out'), "Y-m-d");
		$pac->angajatid_out = $angajatid_out;
		$pac->data_in = ($this->getPost('data_in')) ? datefmt($this->getPost('data_in'), "Y-m-d") : 'NULL';//datefmt($this->getPost('data_in'), "Y-m-d");
		$pac->angajatid_in = $angajatid_in;
		$pac->isActive = 1;
		$pac->save();
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['schimb_id'] = $pac->schimb_id;
		return json_encode($this->response);
	}
	
	protected function deleteSchimbService()	{
		//$this->operationPerm(PERM_FISASERVICE, 'D');
		//$this->userPerm( $this->getPost("det_serviceid") );
	
		DboService_det::strictFields(false);
		$pac = DboService_det::finder()->findBydet_serviceid($this->getPost("det_serviceid"));
		$pac->isActive = 0;
		$pac->save();
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	
	
	
	/*
	 *
	 *
	 * IMAGINI
	 *
	 */
	
	public function FileUpload() {
	
		$this->operationPerm(PERM_FISASERVICE, 'U');
		//$this->userPerm( $this->getPost('lucrareid') );
	
		$serviceid = ($this->getPost('serviceid') > 0) ? $this->getPost('serviceid') : $this->getPost('mentenanta_det_id');
		$solicitareid = $this->getPost('solicitareid');
		//$path_lucrare = ($serviceid) ? '/lucrari/' . $lucrareid . '/' : '';
		$upload_dir = UPLOAD_PATH . '/fise_service/' . $serviceid . '/';
		$upload_url = UPLOAD_PATH . '/fise_service/' . $serviceid . '/';
	
		$options = array(
				'param_name' => 'files',
				'max_file_size' => 200 * 1024 * 1024,// ,
				'upload_dir' => $upload_dir,
				'upload_url' => $upload_url,
				'image_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx)$/i',
				'accept_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx|rar|zip|avi|mp4|mov|json)$/i',
				'image_versions' => array(
						'' => array(
								// Automatically rotate images based on EXIF meta data:
								'auto_orient' => true
						),
						'thumbnail' => array(
								'crop' => true,
								'max_width' => 240,
								'max_height' => 240
						)
				)
	
		);
	
		if ($serviceid || $solicitareid) {
			$upload_handler = new CustomUploadHandlerFisa($options);
		}
		else {
			$this->response['err'] = FALSE;
			$this->response['msg'] = "Nici o fisa selectata";
			return json_encode($this->response);
		}
	
		//print_r($upload_handler);
		//echo $upload_url = WEB_PATH . UPLOAD_PATH . '/fise_service/' . $serviceid; 		;//APP_PATH . UPLOAD_PATH . $clientid . '/' . $lucrareid;
	}
	
	
	protected function uploadCamFile(){
	    
	    $serviceid = $this->getPost('serviceid');
	    $upload_dir = UPLOAD_PATH . '/fise_service/' . $serviceid . '/';
	    $upload_url = UPLOAD_PATH . '/fise_service/' . $serviceid . '/';
	    
	    $rawData = $_POST['imgBase64'];
	    //echo "<img src='".$rawData."' />"; // Show photo
	    
	    list($type, $rawData) = explode(';', $rawData);
	    list(, $rawData)      = explode(',', $rawData);
	    $unencoded = base64_decode($rawData);
	    
	    $filename = date('Ymd_His') . '.jpg'; // Set a filename	    
	    
	    if (!file_exists($upload_dir)) {
	        mkdir($upload_dir, 0777, true);
	    }
	    
	    file_put_contents($upload_dir . "/" . $filename, base64_decode($rawData)); // Save photo to folder
	    
	    DboImage::strictFields(false);
	    $img = new DboImage;
	    $img->clientid = $this->getPost("clientid");
	    $img->lucrareid = $this->getPost("serviceid");
	    $img->type = "fise_service";
	    $img->image_date = date('Y-m-d');
	    $img->image_name = $filename;
	    $img->image_type = pathinfo($filename, PATHINFO_EXTENSION);//$type;
	    $img->image_tags = 'initial';
	    $img->image_path =  $upload_dir . $filename;//$this->get_download_url($file->name);
	    $img->image_thumb = $upload_url . $filename;
	    $img->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "";
	    return json_encode($this->response);
	}	
	
	
	/*
	 * Generate claim
	 */
	public function saveClaim()
    {
                
        $ErrFields = array();
        $err_msg = "Va rugam completati campurile obligatorii.";
        
        $this->valid->filled_out(array('furnizorid','cod_ext','claim_denumire','claim_serie','data_in_service',
                                'data_facturii','claim_defect','claim_garantie','timp_manopera','cod_ext_replace1'));

        if (!$this->valid->isValid())   $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());

        if ($ErrFields){
            $this->response['err'] = TRUE;
            $this->response['msg'] = $err_msg;
            $this->response['errFields'] = $ErrFields;
            return json_encode($this->response);
        }   
        
        DboService_claim::strictFields(false);
        
        if ($this->getPost('claimid')){
            $claim = DboService_claim::finder()->findByclaimid($this->getPost("claimid"));
            /*
            // daca are status de trimis nu fac modificari
            if(!in_array($claim->status, array("", "generat"))){
                $this->response['err'] = TRUE;
                $this->response['msg'] = "Nu puteti modifica o reclamatie deja transmisa.";
                return json_encode($this->response);
            }
            */    
            $claim->status = $this->getPost('claim_status');
            $claim->data = (datefmt($this->getPost('data'), "Y-m-d")) ? datefmt($this->getPost('data'),'Y-m-d') : 'NULL';
            
        } else{
            $this->operationPerm(PERM_SERVICE, 'C');
            $claim = new DboService_claim();
            $claim->angajatid = $this->getRep('user','UserID'); //inregistrez angajatul doar la adaugare
            $claim->data = date('Y-m-d');
            $claim->status = 'generat';
        }

        
        $claim->serviceid = $this->getPost('claim_serviceid');
        $claim->articolid = $this->getPost('claim_articolid');
        //$claim->producator = $this->getPost('producator');
        $claim->furnizorid = $this->getPost('furnizorid');
        $claim->clientid = $this->getPost('claim_clientid');
        $claim->data_in_service = ($this->getPost('data_in_service')) ? datefmt($this->getPost('data_in_service'),'Y-m-d'): 'NULL';
        $claim->cod_ext = $this->getPost('cod_ext');
        $claim->denumire = $this->getPost('claim_denumire');
        $claim->serie = $this->getPost('claim_serie');
        $claim->data_facturii = ($this->getPost('data_facturii')) ? datefmt($this->getPost('data_facturii'),'Y-m-d'): 'NULL';
        $claim->defect = $this->getPost('claim_defect');
        $claim->garantie = $this->getPost('claim_garantie');
        $claim->timp_manopera = $this->getPost('timp_manopera');
        $claim->pret_manopera = $this->getPost('pret_manopera');
        $claim->cod_ext_replace1 = $this->getPost('cod_ext_replace1');
        $claim->cod_ext_replace2 = $this->getPost('cod_ext_replace2');
        $claim->cod_ext_replace3 = $this->getPost('cod_ext_replace3'); 

        $claim->save();
        
        //caut si in miscari daca a fost updatat
        /*
        DboMiscari_det::strictFields(false);        
        if ($this->getPost('claim_serviceid')){
            $claim = DboService_claim::finder()->findByclaimid($this->getPost("claimid"));
        } else{
            $claim = new DboService_claim();
            $claim->angajatid = $this->getRep('user','UserID'); //inregistrez angajatul doar la adaugare
            $claim->status = 'generat';
        }
        */
        $sql = "UPDATE miscari_det md LEFT JOIN miscari m ON md.miscar_id = m.miscar_id
            SET md.claimid = '" . $claim->claimid . "' 
            WHERE m.tip = 'FS' AND m.tip_id = '" . $this->getPost('claim_serviceid') . "' AND md.garantial = 1";
        //echo $sql;
        
        
        if($this->getPost('din_comenzi') == 'din_comenzi' && !$this->getPost('claimid')){
            //vine din comenzi fisa service
            //echo 'din comenzi';
            $serv = DboService::finder()->findByserviceid($this->getPost("claim_serviceid"));
            
            $pac = new DboComenzi();
            $pac->tip = 'RC';
            $pac->angajatid = $this->getRep('user','UserID');
            $pac->clientid = $serv->clientid;
            $pac->adresaid = $serv->adresaid;
            $pac->livrare_adresaid = $serv->livrare_adresaid;
            $pac->data = $serv->data_intrare;
            $pac->solicitare = $this->getPost('defect');
            $pac->status = 0;
            $pac->isActive = 1;
            
            $pac->save();
            $comandaid = $pac->comandaid;
            
            $sql = "SELECT sd.*, a.denumire AS denumire, a.ext_articolid AS ext_articolid FROM service_det sd 
                    LEFT JOIN articole a ON sd.det_articolid = a.articolid 
                    WHERE sd.isActive = 1 AND sd.serviceid = '" . $this->getPost("claim_serviceid") . "'";
            DboService_det::strictFields(true);
            $serv_p = DboService_det::finder()->findAllBySql($sql);
            //echo $sql;
            
            if( isset($serv_p) && count($serv_p) > 0 ){
                //print_r($art_det);
                foreach($serv_p as $art){
                    //echo $art->art_det_id;
                    $pac = new DboComenzi_det();
                    $pac->comandaid = $comandaid;
                    $pac->articolid = $art->det_articolid;
                    $pac->ext_articolid = $art->ext_articolid;
                    $pac->denumire = $art->denumire;
                    $pac->cant = $art->det_cant;
                    $pac->pret = $art->det_pret;
                    $pac->pretEuro = $art->det_pretEuro;
                    $pac->comanda = $art->comanda;
                    //$pac->garantie = $this->getPost('garantie');
                    $pac->save();
                }
            }
            
            //adaug comandaid in fisaservice;
            $serv->comandaid = $pac->comandaid;
            $serv->save();
            
        }
        
        
        $this->response['err'] = FALSE;
        $this->response['msg'] = "Inregistrare reusita !";
        $this->response['fisaid'] = $claim->claimid;
        return json_encode($this->response);
    }
    
    public function getPreClaim(){
        $serviceid = ($this->getPost('serviceid'));
        
        if ($serviceid != null) {
            DboService::strictFields(true);
            
            $str_sql = "SELECT 
                            c.cod_ext,
                            c.producator,  
                            f.nume AS furnizor, 
                            f.furnizorid AS furnizorid,                         
                            a.localitate AS claim_client_adresa                            
						FROM service s 
						LEFT JOIN articole c ON s.articolid = c.articolid                        
						LEFT JOIN adrese a ON s.adresaid = a.adresaid
                        LEFT JOIN furnizori f ON c.furnizorid = f.furnizorid
						WHERE s.serviceid = '" . $serviceid . "' AND a.isClient=1";
            
            //echo $str_sql;
            $pac = DboService_claim::finder()->findBySQL($str_sql);
            
            $this->response['rows'] = $pac;
        }
        else {
            $this->response['success'] = FALSE;
        }
        return json_encode($this->response);
        
    }
    
    
    
    public function getClaim(){        
        $claimid = ($this->getPost('claimid'));
        
        if ($claimid != null) {
            DboService_claim::strictFields(true);

            $str_sql = "SELECT 
                            l.claimid, 
                            DATE_FORMAT(l.data, '%d.%m.%Y') AS data,
                            l.serviceid AS claim_serviceid, 
                            l.articolid AS claim_articolid,
                            l.clientid AS claim_clientid, 
                            l.denumire AS claim_denumire, 
                            l.serie AS claim_serie,
                            l.cod_ext,
                            l.producator,
                            l.furnizorid, f.nume AS furnizor,
                            DATE_FORMAT(l.data_in_service, '%d.%m.%Y') AS data_in_service,
                            c.nume AS claim_client_nume, 
                            a.localitate AS claim_client_adresa, 
                            DATE_FORMAT(l.data_facturii, '%d.%m.%Y') AS data_facturii,
                            l.defect AS claim_defect,
                            l.garantie AS claim_garantie,
                            l.timp_manopera,
                            l.pret_manopera,
                            l.cod_ext_replace1,
                            l.cod_ext_replace2,
                            l.cod_ext_replace3,
                            l.status AS claim_status,
                            an.nume AS claim_angajat
						FROM service_claim l
                        LEFT JOIN service s ON l.serviceid = s.serviceid
						LEFT JOIN clienti c ON l.clientid = c.clientid
						LEFT JOIN adrese a ON s.adresaid = a.adresaid
                        LEFT JOIN furnizori f ON f.furnizorid = l.furnizorid
                        LEFT JOIN angajati an ON l.angajatid = an.angajatid
						WHERE l.claimid = '" . $claimid . "' AND a.isClient=1";
            
            //echo $str_sql;
            $pac = DboService_claim::finder()->findBySQL($str_sql);            
            
            $this->response['rows'] = $pac;
        }
        else {
            $this->response['success'] = FALSE;
        }
        return json_encode($this->response);
        
    }
    
    protected function loadGridReclamatii(){
        
        $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
        $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
        $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
        $orderType = $_POST['order'][0]['dir']; // ASC or DESC
        $start = $this->getPost('start'); //Paging first record indicator.
        $length = $this->getPost('length'); //Number of records that the table can display in the current draw
        //$prod_search = $this->getPost('prod_search');
        $furnizorid = $this->getPost('furnizorid');
        $status_search = $this->getPost('status_search');
        
        $custom_sel = '';
        /*
        if ($prod_search > 0){
            $custom_sel .= "AND s.producator = '" . $prod_search ."'";
        }
        */
        
        if ($furnizorid > 0){
            $custom_sel .= "AND f.furnizorid = '" . $furnizorid ."'";
        }
        if ($status_search){
            $custom_sel .= "AND s.status = '" . $status_search ."'";
        }
        
               
        DboService_claim::strictFields(true);
        $select = "SELECT COUNT(s.claimid) AS total
				FROM service_claim s LEFT JOIN furnizori f ON s.furnizorid = f.furnizorid
				WHERE s.isActive = 1 " . $custom_sel;
        
        DboService_claim::strictFields(true);
        $fp = DboService_claim::finder()->findBySql($select);
        $recordsTotal = $fp->total;        
        
        $select = "SELECT s.claimid, s.serviceid, s.articolid, a.denumire, s.serie, s.cod_ext, s.cod_ext_replace1, s.cod_ext_replace2, s.cod_ext_replace3, s.defect,
				   DATE_FORMAT(s.data_in_service, '%d.%m.%Y') AS data_in_service, DATE_FORMAT(s.data_facturii, '%d.%m.%Y') AS data_facturii,
				   s.angajatid, cv.catName AS nume_producator, s.status
			FROM service_claim s 
            LEFT JOIN articole a ON s.articolid = a.articolid
            LEFT JOIN category_value cv ON s.producator = cv.catID
			WHERE s.isActive = 1 " . $custom_sel;
        
        $select = "SELECT s.claimid, s.serviceid, s.articolid, a.denumire, s.serie, s.cod_ext, s.cod_ext_replace1, s.cod_ext_replace2, s.cod_ext_replace3, s.defect,
				   DATE_FORMAT(s.data_in_service, '%d.%m.%Y') AS data_in_service, DATE_FORMAT(s.data_facturii, '%d.%m.%Y') AS data_facturii,
				   s.angajatid, f.nume AS nume_producator, s.status, s.data
			FROM service_claim s
            LEFT JOIN articole a ON s.articolid = a.articolid
            LEFT JOIN furnizori f ON s.furnizorid = f.furnizorid
			WHERE s.isActive = 1 " . $custom_sel;
        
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
        
        //echo $sql;
        
        $fp = DboService_claim::finder()->findAllBySql($sql);
        $data = array();
        
        if( count($fp) > 0 ){
            
            $angajat = array();
            DboAngajati::strictFields(true);
            $sql = "SELECT angajatid, nume FROM angajati WHERE isActive=1";
            $an = DboAngajati::finder()->findAllBySql($sql);
            
            for($i=0; $i<count($an); $i++){
                $angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
            }
            /*
            $furnizori = array();
            DboCategory_value::strictFields(true);
            $sql = "SELECT a.*, b.* FROM category_value a, category b WHERE b.categoryID = a.categoryID AND b.categoryName = 'producatori' AND a.isActive = 1"; 
            $fur = DboCategory_value::finder()->findAllBySql($sql);
            
            for($i=0; $i<count($fur); $i++){
                $furnizori[$fur[$i]->angajatid] = " " . $fur[$i]->nume;
            }
            */
            
            foreach($fp as $p){
                //$angajat_in = (strtr($p->angajatid_in, $angajat) != '0') ? strtr($p->angajatid_in, $angajat) : '';
                //$angajat_out = (strtr($p->angajatid_out, $angajat) != '0') ? strtr($p->angajatid_out, $angajat) : '';
                
                $data[] = array (
                    'claimid' => $p->claimid,
                    'serviceid' => $p->serviceid,
                    'articolid' => $p->articolid,
                    'cod_ext' => $p->cod_ext,
                    'denumire' => cleanText($p->denumire),
                    'serie' => $p->serie,
                    'data_in_service' => $p->data_in_service,
                    'data_facturii' => $p->data_facturii,
                    'cod_ext_replace1' => $p->cod_ext_replace1,
                    'cod_ext_replace2' => $p->cod_ext_replace2,
                    'cod_ext_replace3' => $p->cod_ext_replace3,
                    'defect' => cleanText($p->defect),
                    'nume_producator' => $p->nume_producator,
                    'status' => $p->status,
                    'data' => (!is_null($p->data)) ? date_format(date_create($p->data),"d.m.Y") : ''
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
    
    
    protected function exportClaims(){
        
        $claimids = $this->getPost('claimids');
        $ids = implode(', ', $claimids);
        $furnizorid = $this->getPost('furnizorid');
        
        $furnizori = array();
        DboFurnizori::strictFields(true);
        $sql = "SELECT nume FROM furnizori WHERE furnizorid = '".$furnizorid."'";
        $fur = DboFurnizori::finder()->findBySql($sql);
        $furnizor = $fur->nume;

        
        DboService_claim::strictFields(true);
        
        $select = "SELECT DISTINCT(s.claimid), s.serviceid, s.articolid, a.denumire, s.serie, s.cod_ext, s.cod_ext_replace1, s.cod_ext_replace2, s.cod_ext_replace3, s.defect,
				   DATE_FORMAT(s.data_in_service, '%d.%m.%Y') AS data_in_service, DATE_FORMAT(s.data_facturii, '%d.%m.%Y') AS data_facturii, DATE_FORMAT(sv.data_send_client, '%d.%m.%Y') AS trimis_client,
				   s.angajatid, f.nume AS nume_producator, s.status, c.nume AS client, an.nume AS nume_angajat, ad.localitate, s.timp_manopera,
                   if(s.cod_ext_replace1 != '', (SELECT a1.denumire FROM articole a1 WHERE a1.cod_ext = s.cod_ext_replace1 AND a1.isActive = 1 LIMIT 1), '') AS replace1,
                   if(s.cod_ext_replace2 != '', (SELECT a2.denumire FROM articole a2 WHERE a2.cod_ext = s.cod_ext_replace2 AND a2.isActive = 1 LIMIT 1), '') AS replace2,
                   if(s.cod_ext_replace3 != '', (SELECT a3.denumire FROM articole a3 WHERE a3.cod_ext = s.cod_ext_replace3 AND a3.isActive = 1 LIMIT 1), '') AS replace3
			FROM service_claim s
            LEFT JOIN articole a ON s.articolid = a.articolid
            LEFT JOIN service sv ON sv.serviceid = s.serviceid
            LEFT JOIN furnizori f ON s.furnizorid = f.furnizorid
            LEFT JOIN clienti c ON s.clientid = c.clientid
            LEFT JOIN angajati an ON s.angajatid = an.angajatid
            LEFT JOIN adrese ad ON ad.clientid = c.clientid
			WHERE s.isActive = 1 AND claimid IN (".$ids.") AND ad.isClient=1 AND ad.sediu = 1";
        
        $fp = DboService_claim::finder()->findAllBySql($select);
        
        //echo $select;        
        //exit();

        // CHIRANA
        //if ($furnizor == 'Chirana'){
        if ($furnizorid == '1443'){
            if( count($fp) > 0 ){
                foreach($fp as $p){   
                    
                    if(preg_match_all('/\b(\w)/',strtoupper($p->nume_angajat),$m)) {
                        $v = implode('',$m[1]); // $v is now SOQTU
                    }
                    
                    $data[] = array (
                        'No' => $p->serviceid,
                        'Arrival date of product' => $p->data_in_service,
                        'Date of purchase by the customer' => $p->data_facturii,
                        'Product reference' => $p->cod_ext,
                        'Product Name' => cleanText($p->denumire),
                        'Serial Number (SN)' => $p->serie,
                        'Defect comment' => cleanText($p->defect),
                        'Reference item replaced1' => $p->cod_ext_replace1,
                        'Reference item replaced2' => $p->cod_ext_replace2,
                        'Reference item replaced3' => $p->cod_ext_replace3,
                        'Initial of the technician' => $v,//$p->nume_angajat,
                        'End user name' => $p->client,
                    );
                }
            };
        }
        
        // SIGER
        else if ($furnizorid == '448'){
            if( count($fp) > 0 ){
                foreach($fp as $p){
                    $data[] = array (
                        'No' => $p->serviceid,
                        'Equipment' => cleanText($p->denumire),
                        'Part' => cleanText($p->replace1) . ", " . cleanText($p->replace2) . ", " . cleanText($p->replace3),
                        'Serie unit' => $p->serie,                        
                        'Cod' => $p->cod_ext_replace1 . ", " . $p->cod_ext_replace2 . ", " . $p->cod_ext_replace3,
                        'Installation time' => $p->data_facturii,
                        'Repair time' => $p->timp_manopera,
                        'Defect comment' => cleanText($p->defect),
                    );
                }
            };
        }
        /* siger old
        else if ($furnizorid == '448'){
            if( count($fp) > 0 ){
                foreach($fp as $p){
                    $data[] = array (
                        'No' => $p->serviceid,
                        '' => $p->cod_ext,
                        'Part' => cleanText($p->denumire),
                        'Serie unit' => $p->serie,                       
                        'Cod' => $p->cod_ext_replace1 . ", " . $p->cod_ext_replace2 . ", " . $p->cod_ext_replace3,
                        'Defect comment' => cleanText($p->defect),
                    );
                }
            };
        }
        */
        
        //else if ($furnizor == 'BienAir'){
        else if ($furnizorid == '412'){
            if( count($fp) > 0 ){
                foreach($fp as $p){
                    
                    if(preg_match_all('/\b(\w)/',strtoupper($p->nume_angajat),$m)) {
                        $v = implode('',$m[1]); // $v is now SOQTU
                    }
                    
                    $data[] = array (
                        'No' => $p->serviceid,
                        'Arrival date of product' => $p->data_in_service,
                        'Return date of product' => $p->trimis_client,
                        'Product reference' => $p->cod_ext,
                        'Serial number (SN)' => $p->serie,
                        'Product name' => cleanText($p->denumire, true),  
                        'Date of purchase by the customer' => $p->data_facturii,
                        'Defect code' => cleanText($p->defect, true),
                        //'Repair type code' => '', //0-free, 1-under warranty, 2-invoiced
                        //'Under warranty / Free of charge / Invoiced' => 'Under warranty',
                        //'Time in minutes for repair' => '60',
                        'Replaced item reference1' => $p->cod_ext_replace1,
                        'Replaced item reference2' => $p->cod_ext_replace2,
                        'Replaced item reference3' => $p->cod_ext_replace3,                                               
                        'Technician name' =>$v,
                        'Comment' => cleanText($p->defect),       
                    );
                }
            };
        }
        
        //else if ($furnizor == 'DentalX'){
        else if ($furnizorid == '97'){
            if( count($fp) > 0 ){
                foreach($fp as $p){
                    
                    if(preg_match_all('/\b(\w)/',strtoupper($p->nume_angajat),$m)) {
                        $v = implode('',$m[1]); // $v is now SOQTU
                    }
                    
                    $replaced = ($p->cod_ext_replace1 != '') ? $p->cod_ext_replace1 . ', ' : '';
                    $replaced .= ($p->cod_ext_replace2 != '') ? $p->cod_ext_replace2 . ', ' : '';
                    $replaced .= ($p->cod_ext_replace3 != '') ? $p->cod_ext_replace3 : '';
                    
                    $data[] = array (

                        'No' => $p->serviceid,
                        'Arrival date of product' => $p->data_in_service,
                        //'Customer reference' => 'Halmadent',
                        //'Tracking' => 'RO',
                        'Return date of product' => $p->trimis_client,
                        'Product reference' => $p->cod_ext,
                        'Serial number (SN)' => $p->serie,
                        'Product name' => cleanText($p->denumire, true),
                        'Date of purchase by the customer' => $p->data_facturii,
                        'Defect code' => cleanText($p->defect, true),
                        'Repair type code' => 'warranty', //0-free, 1-under warranty, 2-invoiced
                        //'Under warranty / Free of charge / Invoiced' => 'Under warranty',
                        'Time in minutes for repair' => '60',
                        'Replaced' => $replaced,
                        'Initial of the technician' =>$v,
                        'Comment' => '',
                    );
                }
            };
        }
        
        // GENERAL
        else{
            if( count($fp) > 0 ){
                foreach($fp as $p){
                    $data[] = array (
                        'No' => $p->serviceid,
                        'Product reference' => $p->cod_ext,
                        'Product name' => cleanText($p->denumire),
                        'Serial number (SN)' => $p->serie,
                        'Arrival date of product' => $p->data_in_service,
                        'Date of purchase' => $p->data_facturii,
                        'Reference item replaced1' => $p->cod_ext_replace1,
                        'Reference item replaced1' => $p->cod_ext_replace2,
                        'Reference item replaced1' => $p->cod_ext_replace3,
                        'Defect comment' => $p->defect,
                    );
                }
            };
        }
        //echo $furnizor;
        
        $select = "UPDATE service_claim SET status = 'trimis' WHERE claimid IN (".$ids.")";
        $fp = DboService_claim::finder()->findAllBySql($select);
        
        if($furnizorid == '97') {
            //dentalx
            $xlsData = $this->exportClaimFromTemplate($data, 'raport.xlsx', 'dentalx.xlsx', $furnizorid);
        }
        else if($furnizorid == '412'){
            //bienair
            $xlsData = $this->exportClaimFromTemplate($data, 'raport.xlsx', 'bienair.xlsx', $furnizorid);
        }
        else{
            $xlsData = $this->exportExcel($data, 'raport.xlsx', $furnizor);    
        }
        
        $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".$xlsData;
        return json_encode($this->response);
        
    }
    
    protected function exportExcel($data, $reportTitle, $furnizor){
    //public function exportExcel(){
        
        require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
        
        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();
        
        // Set document properties
        /*
         $objPHPExcel->getProperties()->setCreator("Maarten Balliauw")
         ->setLastModifiedBy("Maarten Balliauw")
         ->setTitle("Office 2007 XLSX Test Document")
         ->setSubject("Office 2007 XLSX Test Document")
         ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
         ->setKeywords("office 2007 openxml php")
         ->setCategory("Test result file");
         */
        
        /*pentru BienAir*/
        /*
        if ($furnizor == 'BienAir'){
            $objPHPExcel->getActiveSheet()->mergeCells('C1:E1');
            $objPHPExcel->getActiveSheet()->setCellValue('C1','Indicate the information of the products/instruments received for repair');
            $objPHPExcel->getActiveSheet()->setCellValue('F1','Obligatory field (for warranty cases)');
            $objPHPExcel->getActiveSheet()->setCellValue('F1','Obligatory field (for warranty cases)');
            
            $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A2');  //header
            $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A3');   //data
        }
        else{
            $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header       
            $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
        }
        */
        
        $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
        $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
        
        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle($reportTitle);
        
        
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        //ob_end_clean();
        ob_start();
        $objWriter->save('php://output');
        
        $xlsData = ob_get_contents();
        ob_end_clean();
        
        //echo $xlsData;
        
        return base64_encode($xlsData);
        
    }
    
    
    protected function exportClaimFromTemplate($data, $reportTitle, $template, $furnizorid){
        //public function exportExcel(){
        
        require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
        
        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();
        
        $xls_file = explode('.', $template);
        $xls_type = end($xls_file);
        
        if($xls_type == 'xls'){
            $objReader = PHPExcel_IOFactory::createReader('Excel5'); //pt xls 
        }
        else{
            $objReader = PHPExcel_IOFactory::createReader('Excel2007'); //pt xlsx
        }        
        $objPHPExcel = $objReader->load(APP_PATH . UPLOAD_PATH . "/claims/" . $template);
        
        if ($furnizorid == '97'){
            //dentalx
            $baseRow = 2;
            foreach($data as $r => $dataRow) {
                $row = $baseRow + $r;
                
                $objPHPExcel->getActiveSheet()
                ->setCellValue('A'.$row, '')//$r+1
                ->setCellValue('B'.$row, '')
                ->setCellValue('C'.$row, $dataRow['Replaced'])
                ->setCellValue('D'.$row, $dataRow['Product name'])
                ->setCellValue('E'.$row, $dataRow['Serial number (SN)'])
                ->setCellValue('F'.$row, '')
                ->setCellValue('G'.$row, '1')
                ->setCellValue('H'.$row, $dataRow['Date of purchase by the customer'])
                ->setCellValue('I'.$row, '-')
                ->setCellValue('J'.$row, $dataRow['Defect code']);
            }
        }
        else if ($furnizorid == '412'){
            //bienair
            $baseRow = 3;
            foreach($data as $r => $dataRow) {
                $row = $baseRow + $r;
                
                $objPHPExcel->getActiveSheet()
                
                ->setCellValue('A'.$row, $dataRow['Arrival date of product'])//$r+1
                ->setCellValue('B'.$row, $dataRow['Return date of product'])
                ->setCellValue('C'.$row, $dataRow['Product reference'])
                ->setCellValue('D'.$row, $dataRow['Serial number (SN)'])
                ->setCellValue('E'.$row, $dataRow['Product name'])
                ->setCellValue('F'.$row, $dataRow['Date of purchase by the customer'])
                ->setCellValue('G'.$row, $dataRow['Defect code'])
                ->setCellValue('H'.$row, $dataRow['Replaced item reference1'])
                ->setCellValue('I'.$row, $dataRow['Reference item replaced2'])
                ->setCellValue('J'.$row, $dataRow['Reference item replaced3'])
                ->setCellValue('K'.$row, $dataRow['Technician name'])
                ->setCellValue('L'.$row, $dataRow['Comment']);
            }
        }
        else{}
        
        if($xls_type == 'xls'){
            //$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); //pt xls
        }
        else{
            //$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007'); //pt xlsx
        } 
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007'); //pt xlsx

        ob_start();
        $objWriter->save('php://output');
        
        $xlsData = ob_get_contents();
        ob_end_clean();
        
        /*
        'No' => $p->serviceid,
        'Arrival date of product' => $p->data_in_service,
        //'Customer reference' => 'Halmadent',
        //'Tracking' => 'RO',
        'Return date of product' => $p->trimis_client,
        'Product reference' => $p->cod_ext,
        'Serial number (SN)' => $p->serie,
        'Product name' => cleanText($p->denumire, true),
        'Date of purchase by the customer' => $p->data_facturii,
        'Defect code' => cleanText($p->defect, true),
        'Repair type code' => 'warranty', //0-free, 1-under warranty, 2-invoiced
        //'Under warranty / Free of charge / Invoiced' => 'Under warranty',
        'Time in minutes for repair' => '60',
        'Reference item replaced1' => $p->cod_ext_replace1,
        'Reference item replaced2' => $p->cod_ext_replace2,
        'Reference item replaced3' => $p->cod_ext_replace3,
        'Initial of the technician' =>$v,
        'Comment' => '',
        */
        
        return base64_encode($xlsData);
        
    }
    
	
    /*
     * 
     *  END CLAIM REPORT
     * 
     */
    
    
	public function exportAWB(){
		
		
	}
	
	public function exportFactura(){
		
		//$serviceid = $this->getPost('serviceid');
		/*
		if ($this->getPost('serviceid')){
			$_SESSION['serviceid'] = $this->getPost('serviceid');
			exit(); 
		}
		else {
			$serviceid = $_SESSION['serviceid'];
		}
		*/
	    
		$serviceid = $this->getPost('serviceid');
		
		DboService::strictFields(true);
		$s = DboService::finder()->findByserviceid($serviceid);
		
		DboSetari::strictFields(true);
		$a = DboSetari::finder()->findByset_name('company');
		$fur = json_decode(stripslashes($a->set_option), true);
		
		DboClienti::strictFields(true);
		$str_sql = "SELECT c.*, a.*
			 FROM clienti c, adrese a WHERE c.clientid = '" . $s->clientid . "'
			 AND a.clientid = c.clientid AND a.sediu = 1 AND a.isClient = 1 AND c.isActive = 1";
		$cli = DboClienti::finder()->findBySQL($str_sql);
		$cif = str_replace("RO", "", $fur["cf"]);
		
		//detalii fisa
		$select = "SELECT ld.*, a.*
				FROM service_det ld
				LEFT JOIN articole a ON ld.det_articolid = a.articolid
				WHERE ld.isActive = 1 AND ld.serviceid = '" . $serviceid ."'";
		$det = DboService::finder()->findAllBySql($select);
		
		$cont = array();
		//echo $this->getRep('global','CursEuro');
		$i = 1;
		$tot_fact1 = 0;
		$tot_factTVA1 = 0;
		$tot_factFTVA1 = 0;
		
		$gar_tot_fact1 = 0;
		$gar_tot_factTVA1 = 0;
		$gar_tot_factFTVA1 = 0;
		
		$j = 1;
		$tot_fact2 = 0;
		$tot_factTVA2 = 0;
		$tot_factFTVA2 = 0;
		
		$garantial = false;
		
		if( count($det) > 0 ){
			foreach($det as $p){	
			    if ($p->det_articolid != '999999'){
			        // este piesa
    				$pret1 = ($p->det_pretEuro != 0) ? $this->getRep('global','CursEuro') * $p->det_pretEuro : $p->det_pret;
    				$pret_fTVA1 = $pret1 / 1.21;
    				$val_fTVA1 = $pret_fTVA1 * $p->det_cant;
    				
    				$garantial = ($p->garantial > 0) ? true : $p->garantial;
    				
    				// daca e garantie 1 sau 2 nu se emite factura pe manopera
    				// daca e garantie 1 nu se emite factura pe piesa
    				// daca e garantie 2 se emite factura cu discount 100%
    				
    				if ($p->garantial == 0){
    				    $continut1[] = array(
    				        "Linie" => array(
    				            "LinieNrCrt" => $i,
    				            "Gestiune" => "MEDISERVIS",
    				            "Descriere" => cleanText($p->denumire),
    				            "CodArticolFurnizor" => $p->det_ext_articolid,
    				            "CodArticolClient" => $p->det_ext_articolid,
    				            "CodBare" => "",
    				            "InformatiiSuplimentare" => $p->det_serie,
    				            "UM" => "buc",
    				            "Cantitate" => number_format($p->det_cant, 3, '.', ''),
    				            "Pret" => number_format($pret_fTVA1, 2, '.', ''),
    				            "Valoare" => number_format($val_fTVA1, 2, '.', ''),
    				            "ProcTVA" => 21,
    				            "TVA" => number_format($val_fTVA1 * 21 /100, 2, '.', '')
    				        )
    				    );
    				    $tot_factFTVA1 += $val_fTVA1;
    				    $tot_factTVA1 += $val_fTVA1 * 21 /100;
    				    $tot_fact1 += $tot_factFTVA1 + $tot_factTVA1;
    				}
    				
    				if ($p->garantial == 2){
        				$continut1[] = array(
        					"Linie" => array(
        							"LinieNrCrt" => $i,
        					        "Gestiune" => "MEDISERVIS",
        					        "Descriere" => cleanText($p->denumire),
        							"CodArticolFurnizor" => $p->det_ext_articolid,
        					        "CodArticolClient" => $p->det_ext_articolid,
        							"CodBare" => "",
        							"InformatiiSuplimentare" => $p->det_serie,
        							"UM" => "buc",
        					       "Cantitate" => number_format($p->det_cant, 3, '.', ''),
        					       "Pret" => number_format($pret_fTVA1, 2, '.', ''),
        					       "Valoare" => number_format($val_fTVA1, 2, '.', ''),
        							"ProcTVA" => 21,
        					       "TVA" => number_format($val_fTVA1 * 21 /100, 2, '.', '')
        					)
        				);
        				$tot_factFTVA1 += $val_fTVA1;
        				$tot_factTVA1 += $val_fTVA1 * 21 /100;
        				$tot_fact1 += $tot_factFTVA1 + $tot_factTVA1;
        				
        				$gar_tot_factFTVA1 += $val_fTVA1;
        				$gar_tot_factTVA1 += $val_fTVA1 * 21 /100;
        				$gar_tot_fact1 += $gar_tot_factFTVA1 + $gar_tot_factTVA1;
  
    				}
    				
    				
    				/*
    				if ($p->garantial > 1){//doar garantie Halmadent, daca e furnizor nu se factureaza
    				    $gar_tot_FactFTVA1 += $val_fTVA1;
    				    $gar_tot_factTVA1 += $val_fTVA1 * 19 /100;
    				    $gar_tot_fact1 += $tot_factFTVA1 + $tot_factTVA1;
    				    
    				    $continut1[] = array(
    				        "Linie" => array(
    				            "LinieNrCrt" => $i,
    				            "Gestiune" => "MEDISERVIS",
    				            "Descriere" => "Discount (piese in garantie)",
    				            "CodArticolFurnizor" => "",
    				            "CodArticolClient" => "",
    				            "CodBare" => "",
    				            "InformatiiSuplimentare" => "",
    				            "UM" => "buc",
    				            "Cantitate" => "1.00",
    				            "Pret" => number_format($gar_tot_FactFTVA1 * -1, 2, '.', ''),
    				            "Valoare" => number_format($gar_tot_FactFTVA1 * -1, 2, '.', ''),
    				            "ProcTVA" => 19,
    				            "TVA" => number_format(($gar_tot_factTVA1 - $gar_tot_factFTVA1) * -1, 2, '.', '')
    				        )
    				    );
    				    
    				    $tot_factFTVA1 -= $gar_tot_FactFTVA1;//$val_fTVA1;
    				    $tot_factTVA1 -= $gar_tot_factTVA1;//$val_fTVA1 * 19 /100;
    				    $tot_fact1 -= $gar_tot_fact1;//$tot_factFTVA1 + $tot_factTVA1;    
    				}
    				*/
    				
    				
			    }
			    else {
			        //este manopera se factureaza doar daca nu este garantial
			        if (!$garantial){
    			        $pret2 = ($p->det_pretEuro != 0) ? $this->getRep('global','CursEuro') * $p->det_pretEuro : $p->det_pret;
    			        $pret_fTVA2 = $pret2;
    			        $val_fTVA2 = $pret_fTVA2 * $p->det_cant;
    			        
    			        $continut2[] = array(
    			            "Linie" => array(
    			                "LinieNrCrt" => $j,
    			                "Gestiune" => "",
    			                "Descriere" => "Manopera",
    			                "CodArticolFurnizor" => $p->det_ext_articolid,
    			                "CodArticolClient" => $p->det_ext_articolid,
    			                "CodBare" => "",
    			                "InformatiiSuplimentare" => $p->det_serie,
    			                "UM" => "buc",
    			                "Cantitate" => number_format($p->det_cant, 3, '.', ''),
    			                "Pret" => number_format($pret_fTVA2, 2, '.', ''),
    			                "Valoare" => number_format($val_fTVA2, 2, '.', ''),
    			                "ProcTVA" => 0,
    			                "TVA" => '0.00',//number_format($val_fTVA2, 2, '.', '')
    			            )
    			        );
    			        $tot_factFTVA2 += $val_fTVA2;
    			        $tot_factTVA2 += 0;// * 19 /100;
    			        $tot_fact2 += $tot_factFTVA2;// + $tot_factTVA1;
			         }
			        //$j++;
			    }
			}	
			
			if($gar_tot_factFTVA1 > 0){
			    $continut1[] = array(
			        "Linie" => array(
			            "LinieNrCrt" => $i,
			            "Gestiune" => "MEDISERVIS",
			            "Descriere" => "Discount (piese in garantie)",
			            "CodArticolFurnizor" => "",
			            "CodArticolClient" => "",
			            "CodBare" => "",
			            "InformatiiSuplimentare" => "",
			            "UM" => "buc",
			            "Cantitate" => "1.00",
			            "Pret" => number_format($gar_tot_factFTVA1 * -1, 2, '.', ''),
			            "Valoare" => number_format($gar_tot_factFTVA1 * -1, 2, '.', ''),
			            "ProcTVA" => 21,
			            "TVA" => number_format(($gar_tot_factTVA1) * -1, 2, '.', '')
			        )
			    );
			}
			
			//$i++;
			
			
		};
	
		$factura_array1 = array();
		
		$factura_array1 = array(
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
				    "ClientNume" => cleanText($cli->nume),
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
					"FacturaInformatiiSuplimentare" => "FS" . $s->serviceid,
					"FacturaMoneda" => "RON",
					"FacturaCotaTVA" => "TVA (21%)",
					"FacturaGreutate" => "0.000",
				),
				"Detalii" => array(
					"Continut" => $continut1
				),
				"Sumar" => array(
				    "TotalValoare" => number_format($tot_factFTVA1 - $gar_tot_factFTVA1, 2, '.', ''),
				    "TotalTVA" => number_format($tot_factTVA1 - $gar_tot_factTVA1, 2, '.', ''),
				    "Total" => number_format($tot_fact1 - $gar_tot_fact1, 2, '.', ''),
				),
				"Observatii" => array(
					"txtObservatii" => "",
					"SoldClient" => "",
					"ModalitatePlata" => "",
				)
			)
		);
		
		$xml_factura1 = new SimpleXMLElement("<?xml version=\"1.0\" encoding=\"UTF-8\"?><Facturi></Facturi>");
		
		//function call to convert array to xml
		array_to_xml($factura_array1, $xml_factura1);		
		
		//prepare for download
		/*
		header('Content-type: text/xml');
		header('Content-Disposition: attachment; filename="F_'.$cif.'_FS'.$s->serviceid.'_'.date('d-m-Y').'.xml"');
		echo $xml_factura->asXML();
		*/
		
		//saving generated xml file
		$xml_file1 = $xml_factura1->asXML(SAGA_IMPORT . "F_".$cif."_FS".$s->serviceid."_".date('d-m-Y').".xml");
		
		
		if (!$garantial){
    		//factura HD Service
    		$factura_array2 = array();
    		
    		$factura_array2 = array(
    		    "Factura" => array(
    		        "Antet" => array(
    		            "FurnizorNume" => 'SC HD DENTAL SERVICE CENTER S.R.L.',
    		            "FurnizorCIF" => '36603223',
    		            "FurnizorNrRegCom" => 'J08/2064/2016',
    		            "FurnizorCapital" => "200",
    		            "FurnizorAdresa" => 'Str. Banatului, Nr.10, Bravos, Jud. Brasov',
    		            "FurnizorBanca" => 'Banca ',
    		            "FurnizorIBAN" => 'Cont',
    		            "FurnizorInformatiiSuplimentare" => "",
    		            "ClientNume" => cleanText($cli->nume),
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
    		            "FacturaInformatiiSuplimentare" => "FS" . $s->serviceid,
    		            "FacturaMoneda" => "RON",
    		            "FacturaCotaTVA" => "TVA (21%)",
    		            "FacturaGreutate" => "0.000",
    		        ),
    		        "Detalii" => array(
    		            "Continut" => $continut2
    		        ),
    		        "Sumar" => array(
    		            "TotalValoare" => number_format($tot_factFTVA2, 2, '.', ''),
    		            "TotalTVA" => number_format($tot_factTVA2, 2, '.', ''),
    		            "Total" => number_format($tot_fact2, 2, '.', ''),
    		        ),
    		        "Observatii" => array(
    		            "txtObservatii" => "",
    		            "SoldClient" => "",
    		            "ModalitatePlata" => "",
    		        )
    		    )
    		);
    		
    		$xml_factura2 = new SimpleXMLElement("<?xml version=\"1.0\" encoding=\"UTF-8\"?><Facturi></Facturi>");
    		
    		//function call to convert array to xml
    		array_to_xml($factura_array2, $xml_factura2);
    
    		//saving generated xml file
    		$xml_file2 = $xml_factura2->asXML(SAGA_IMPORT . "F_36603223_FS".$s->serviceid."_".date('d-m-Y').".xml");
		}
		
		/*
		if($xml_file1 && $xml_file2){
		    $err = false;
		}else{
		    $err = true;
		}	
		*/
				
		$this->response['err'] = false;///$err;
		return json_encode($this->response);		 
	}
	
	
	
	public function outputAlbumFeed()	{
	
		/*
		if (!$this->hasPerm(PERM_IMAGE, 'R')){
		echo 'Nu aveti dreptul de vizualizare al imaginilor si documentelor atasate';
		exit();
		}
		*/
		$serviceid = $this->getPost('serviceid');
		$mentenanta_det_id = $this->getPost('mentenanta_det_id');
		$solicitareid = $this->getPost('solicitareid');
	
		if ($serviceid > 0) {	
    		DboImage::strictFields(true);
    		$sql = "SELECT *, DATE_FORMAT(image_date, '%d.%m.%Y') AS data FROM image WHERE lucrareid = '" . $serviceid . "' AND type = 'fise_service' ORDER BY image_date ASC";
    		$p = DboImage::finder()->findAllBySql($sql);
    		//echo $sql;
		}		
		elseif ($mentenanta_det_id > 0){
        	DboImage::strictFields(true);
        	$sql = "SELECT *, DATE_FORMAT(image_date, '%d.%m.%Y') AS data FROM image WHERE lucrareid = '" . $mentenanta_det_id . "' AND type = 'mentenanta' ORDER BY image_date ASC";
        	$p = DboImage::finder()->findAllBySql($sql);
        	//echo $sql;
		}
		elseif ($solicitareid > 0){
		    DboImage::strictFields(true);
		    $sql = "SELECT *, DATE_FORMAT(image_date, '%d.%m.%Y') AS data FROM image WHERE lucrareid = '" . $solicitareid . "' AND type = 'solicitare' ORDER BY image_date ASC";
		    $p = DboImage::finder()->findAllBySql($sql);
		    //echo $sql;
		}
		else return;
		
	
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
				$imageUrl = WEB_PATH . '/' . $p[$i]->image_path;
				$imageID = $p[$i]->image_id;
				$imageThumb = WEB_PATH . '/' . $p[$i]->image_thumb;
				
				if($p[$i]->image_type == 'Google Drive'){
				    ?>
		    		<li class="albums" id="<?php echo $imageID;?>">
	            		<a class="" href="<?php echo $p[$i]->image_path;?>" target="_blank" rel="2">
	            			<div class="image_wrapper">
			            		<div class="file_icon <?php echo $ext; ?>"></div>
			            		<div class="img_title"><?php echo 'Google Drive'?></div>
			            	</div>
	            		</a>
	            		            
			            <div class="pic_menu">			            	
    						<div id="pic_ceva" class="pic_button"><a href="<?php echo $p[$i]->image_path;?>" target="blank" title="Descarca imagine"><span class="icon-arrow-down font-white" title="Descarca imagine"></a></div>
			            </div>
			        </li>			  
		    	<?php 	
				}
				else{
	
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
    			            	<!-- <div id="pic_edit" class="pic_button"><span class="icon-call-end font-white" onClicks="EditPic('<?php echo $imageID;?>')" title="Editeaza imagine"></span></div> -->
        						<div id="pic_ceva" class="pic_button"><a href="<?php echo $imageUrl;?>" target="blank" title="Descarca imagine"><span class="icon-arrow-down font-white" title="Descarca imagine"></a></div>
        			            <?php if ($this->hasPerm(PERM_FISASERVICE, 'U')){?>
        		            		<div id="pic_delete" class="pic_button"><a href="#" onClick="DeletePic('<?php echo $imageID;?>')" title="Sterge imagine"><span class="icon-close font-white"></span></a></div>
        		            	<?php } ?>
    			            </div>
    			        </li>			  
    		    	<?php 	
    		    	}
    		    	else {
    				?>	
    	            <li class="albums" id="<?php echo $imageID;?>">
                		<a class="fancy" href="<?php echo $imageUrl;?>">
                			<div class="image_wrapper">
    		            		<img class="thumb" src="<?php echo $imageThumb;?>" width="130px"/>
    		            		<div class="img_title"><?php echo $p[$i]->data;?></div>
    		            	</div>
                		</a>		            		            
    		            <div class="pic_menu">
    						<!-- <div id="pic_edit" class="pic_button"><span class="icon-call-end font-white" onClicks="EditPic('<?php echo $imageID;?>')" title="Editeaza imagine"></span></div> -->
    						<div id="pic_ceva" class="pic_button"><a href="<?php echo $imageUrl;?>" target="blank" title="Descarca imagine"><span class="icon-arrow-down font-white" title="Descarca imagine"></a></div>
    			            <?php if ($this->hasPerm(PERM_FISASERVICE, 'U')){?>
    		            		<div id="pic_delete" class="pic_button"><a href="#" onClick="DeletePic('<?php echo $imageID;?>')" title="Sterge imagine"><span class="icon-close font-white"></span></a></div>
    		            	<?php } ?>
    		            </div>
    		        </li>			            
    	            <?php 
    		    	} 
    		    	
				}
	
			    }
			    echo "</ul><br />\n";
			}	    
		}


		public function DeleteImage() {
			
			$this->operationPerm(PERM_FISASERVICE, 'U');		
			//$this->operationPerm(PERM_IMAGE, 'D');
			
			$image_id = $this->getPost('image_id');
			
			DboImage::strictFields(true);
			$del = DboImage::finder()->find('image_id = ?', $image_id);
			
			$lucrareid = $del->lucrareid;
			//$this->userPerm( $lucrareid);
			
			if($del) {
				$path_lucrare = ($del->lucrareid) ? '/lucrari/' . $del->lucrareid . '/' : '';
				
				
				//$upload_dir = APP_PATH . UPLOAD_PATH . '/fise_service/' . $serviceid;
				//$upload_url = WEB_PATH . UPLOAD_PATH . '/fise_service/' . $serviceid;
				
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
		
		/*
		 * 
		 * 
		 * BIBLIOTECA
		 * 
		 * 
		 * 
		 */
		
		protected function loadGridImage(){

	        
	        $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	        $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	        $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	        $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	        $start = $this->getPost('start'); //Paging first record indicator.
	        $length = $this->getPost('length'); //Number of records that the table can display in the current draw	        
	        
	        $status = ($this->getPost('search_status') != '') ? " AND status = '" . $this->getPost('search_status') . "' " : "";
	        //$angajat = ($this->getPost('search_angajat') > 0) ? " AND angajat = '" . $this->getPost('search_angajat') . "' " : "";
	        $tag = ($this->getPost('tag_search')) ? " AND i.image_tags = '".$this->getPost('tag_search')."' " : "";
	        
	        
	        DboDocs::strictFields(true);
	        $select = "SELECT COUNT(i.docs_id) AS total
			FROM docs d LEFT JOIN image i ON d.image_id = i.image_id WHERE i.type  = 'library' " . $status . $tag;
	        
	        $select = "SELECT COUNT(i.image_id) AS total
			FROM image i WHERE i.type  = 'library' " . $status . $tag;
	        
	        DboImage::strictFields(true);
	        $fp = DboImage::finder()->findBySql($select);
	        $recordsTotal = $fp->total;
	        
	        $select = "SELECT i.* FROM image i WHERE i.type  = 'library' "  . $status .$tag;
	        
	        //echo $select;
	        
	        /* SEARCH CASE : Filtered data */
	        if(!empty($_POST['search']['value'])){
	            
	            /* WHERE Clause for searching */
	            for($i=0 ; $i<count($_POST['columns']);$i++){
	                $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	                if ($_POST['columns'][$i]['searchable'] == 'true') {
	                    $where[]="$column like '%".$_POST['search']['value']."%'";
	                }
	                //if ($this->getPost('search_angajat')) $where[] = " AND atribuit > 0";
	            }
	            $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	            /* End WHERE */
	            
	            $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	            
	            
	            $fp = DboImage::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	            $recordsFiltered = count($fp);
	            
	            /* SQL Query for search with limit and orderBy clauses*/
	            $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        }
	        /* END SEARCH */
	        else {
	            $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	            $recordsFiltered = $recordsTotal;
	        }
	        
	        $fp = DboImage::finder()->findAllBySql($sql);
	        $data = array();
	        
	        if( count($fp) > 0 ){
	            
	            foreach($fp as $p){
	                
	                $imageUrl = WEB_PATH . '/' . $p->image_path;
	                $ext = $p->image_type;
	                $imageID = $p->image_id;
	                $imageThumb = WEB_PATH . '/' . $p->image_thumb;	
	                $img_src = WEB_PATH . 'web/skin/default/img/file/' . $ext . '.png';
	                
	                if ($ext == 'jpg' || $ext == 'png' || $ext == 'jpeg' || $ext == 'gif'){
	                    $img_src = $imageUrl;
	                }
	                
	                
	                $image_pic = '<a class="fancy" href="'. $imageUrl .'" target="#">';
	                $image_pic .= '<img class="thumb" src="'. $img_src .'" style="max-height:50px;width:auto;"/>';
	                $image_pic .= '</a>';
   
	                $data[] = array (
	                    'image_id' => $p->image_id,
	                    'image_name' => $p->image_name,
	                    'image_pic' => $image_pic,
	                    'image_tags' => $p->image_tags,
	                    'image_desc' => cleanText($p->image_desc),//str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii)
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
		
		protected function loadGridDocs(){
		    
		    
		    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
		    $start = $this->getPost('start'); //Paging first record indicator.
		    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
		    
		    $status = ($this->getPost('search_status') != '') ? " AND status = '" . $this->getPost('search_status') . "' " : "";
		    //$angajat = ($this->getPost('search_angajat') > 0) ? " AND angajat = '" . $this->getPost('search_angajat') . "' " : "";
		    $tag = ($this->getPost('tag_search')) ? " AND d.type = '".$this->getPost('tag_search')."' " : "";
		    
		    
		    DboDocs::strictFields(true);
		    $select = "SELECT COUNT(d.docs_id) AS total
			FROM docs d LEFT JOIN image i ON d.image_id = i.image_id 
            LEFT JOIN furnizori f ON d.furnizorid = f.furnizorid
            WHERE 1=1 " . $status . $tag;
		    
		    $select1 = "SELECT COUNT(i.image_id) AS total
			FROM image i WHERE i.type  = 'library' " . $status . $tag;
		    
		    DboImage::strictFields(true);
		    $fp = DboImage::finder()->findBySql($select);
		    $recordsTotal = $fp->total;
		    
		    $select = "SELECT i.image_path, i.image_type, d.*, f.nume AS furnizor 
            FROM docs d LEFT JOIN image i ON d.image_id = i.image_id
            LEFT JOIN furnizori f ON d.furnizorid = f.furnizorid
            WHERE 1=1 "  . $status .$tag;
		    
		    //echo $select;
		    
		    /* SEARCH CASE : Filtered data */
		    if(!empty($_POST['search']['value'])){
		        
		        /* WHERE Clause for searching */
		        for($i=0 ; $i<count($_POST['columns']);$i++){
		            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
		            if ($_POST['columns'][$i]['searchable'] == 'true') {
		                $where[]="$column like '%".$_POST['search']['value']."%'";
		            }
		            //if ($this->getPost('search_angajat')) $where[] = " AND atribuit > 0";
		        }
		        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
		        /* End WHERE */
		        
		        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
		        
		        
		        $fp = DboImage::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
		        $recordsFiltered = count($fp);
		        
		        /* SQL Query for search with limit and orderBy clauses*/
		        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		    }
		    /* END SEARCH */
		    else {
		        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
		        $recordsFiltered = $recordsTotal;
		    }
		    
		    $fp = DboImage::finder()->findAllBySql($sql);
		    $data = array();
		    
		    if( count($fp) > 0 ){
		        
		        foreach($fp as $p){
		            
		            if ($p->image_id > 0){
    		            $imageUrl = WEB_PATH . '/' . $p->image_path;
    		            $ext = $p->image_type;
    		            $img_src = WEB_PATH . 'web/skin/default/img/file/' . $ext . '.png';
    		            
    		            if ($ext == 'jpg' || $ext == 'png' || $ext == 'jpeg' || $ext == 'gif'){
    		                $img_src = $imageUrl;
    		            }		            
    		            
    		            $image_pic = '<a class="fancy" href="'. $imageUrl .'" target="#">';
    		            $image_pic .= '<img class="thumb" src="'. $img_src .'" style="max-height:50px;width:auto;"/>';
    		            $image_pic .= '</a>';
		            }
		            else{
		                $image_pic = '<a class="fancy" href="'. $p->url .'" target="#">';
		                $image_pic .= '<img class="thumb" src="'. WEB_PATH . 'web/skin/default/img/file/html.png" style="max-height:50px;width:auto;"/>';
		                $image_pic .= '</a>';
		            }
		            
		            $data[] = array (
		                'docs_id' => $p->docs_id,
		                'image_id' => $p->image_id,
		                //'observatii' => $p->d.observatii,
		                'image_pic' => $image_pic,
		                'type' => $p->type,
		                'furnizorid' => $p->furnizorid,
		                'furnizor' => $p->furnizor,
		                'url' => $p->url,
		                'observatii' => cleanText($p->observatii),//str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii)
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
		
		
		public function DocUpload() {		
		    
		    $ErrFields = array();
		    $err_msg = "Va rugam completati informatiile obligatorii.";
		    
		    $this->valid->filled_out(array('type','furnizorid','observatii'));//
		    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		    
		    if ($ErrFields){
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = $err_msg;
		        $this->response['errFields'] = $ErrFields;
		        return json_encode($this->response);
		        exit();
		    }
		    
		    DboImage::strictFields(false);
		    
		    $image_id = $this->getPost('image_id');
		    //$path_lucrare = ($serviceid) ? '/lucrari/' . $lucrareid . '/' : '';
		    $upload_dir = UPLOAD_PATH . '/docs/';
		    $upload_url = UPLOAD_PATH . '/docs/';
		    
		    $options = array(
		        'param_name' => 'files',
		        'max_file_size' => 200 * 1024 * 1024,// ,
		        'upload_dir' => $upload_dir,
		        'upload_url' => $upload_url,
		        'image_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx)$/i',
		        'accept_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx|rar|zip|avi|mp4)$/i',
		        'image_versions' => array(
		            '' => array(
		                // Automatically rotate images based on EXIF meta data:
		                'auto_orient' => true
		            ),
		            'thumbnail' => array(
		                'crop' => true,
		                'max_width' => 240,
		                'max_height' => 240
		            )
		        )
		        
		    );
		    $upload_handler = new CustomUploadHandlerDoc($options);  
		}
		
		
		public function SaveBiblioteca(){
		    
		    //validez campurile
		    $ErrFields = array();
		    $err_msg = "Va rugam completati informatiile obligatorii.";
		    
		    $this->valid->filled_out(array('type','furnizorid','observatii'));//
		    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		    
		    if ($ErrFields){
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = $err_msg;
		        $this->response['errFields'] = $ErrFields;
		        return json_encode($this->response);
		    }
		    
		    DboDocs::strictFields(false);
		    if ($this->getPost("docs_id")){
		        $img = DboDocs::finder()->findBydocs_id($this->getPost("docs_id"));
		    }
		    else {
		        $img = new DboDocs;
		    }	
		    
		    $img->type = "library";
		    $img->observatii = $this->getPost("observatii");
		    $img->furnizorid = $this->getPost("furnizorid");
		    $img->type = $this->getPost("type");
		    $img->url = $this->getPost("url");
		    $img->save();
		    
		    $this->response['err'] = FALSE;
		    $this->response['docs_id'] = $img->docs_id;
		    $this->response['imageid'] = '';

		    return json_encode($this->response);
		    
		}
		
		public function DeleteBiblioteca() {

		    $docs_id = $this->getPost('docs_id');
		    
		    DboDocs::strictFields(true);
		    $del = DboDocs::finder()->find('docs_id = ?', $docs_id);
		    
		    if($del) {		       
		        $upload_dir = APP_PATH . UPLOAD_PATH . 'docs/';		        
		        if (file_exists($upload_dir . $del->image_name)) unlink($upload_dir . $del->image_name);
		        if (file_exists($upload_dir . 'thumbnail/' . $del->image_name)) unlink($upload_dir . 'thumbnail/' . $del->image_name);		        
		        $sql = "DELETE FROM docs WHERE docs_id = '" . $docs_id . "'";
		        $del = DboImage::finder()->findBySql($sql);
		    }
		    
		    $this->response['err'] = false;
		    $this->response['msg'] = "";
		    return json_encode($this->response);
		}
		
		
		
		
		
		/*
		 * 
		 *  RECLAMATII CLIENTI
		 * 
		 * 
		 */
		
		protected function loadGridComenziService(){
		    
		    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
		    $start = $this->getPost('start'); //Paging first record indicator.
		    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
		    
		    //$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : " ";
		    $finalizate = ($this->getPost('finalizate') == "true") ? "AND ISNULL(scl.claimid)" : "";
		    
		    /*
		     $select = "SELECT COUNT(c.clientid) AS total
		     FROM clienti c RIGHT JOIN adrese a ON c.clientid = a.clientid
		     WHERE a.sediu = 1 AND c.isActive = 1";
		     */
		    
		    $select = "SELECT count(DISTINCT(l.serviceid)) as total
				FROM service l
				LEFT JOIN clienti c ON l.clientid = c.clientid
				LEFT JOIN adrese a ON l.adresaid = a.adresaid
				LEFT JOIN furnizori ev ON l.furnizorid = ev.furnizorid
                LEFT JOIN service_claim scl ON scl.serviceid = l.serviceid AND scl.isActive = 1
				WHERE l.isActive = 1 AND a.isClient=1 AND l.status = 2 " . $finalizate;
		    //echo $select;
		    
		    $select = "
    		SELECT l.serviceid, l.serviceid AS serviceid, l.data_intrare, l.serie, l.articolid, l.clientid AS clientid, c.nume AS nume, l.adresaid AS adresaid, a.localitate AS localitate,
    				a.adresa1 AS adresa, m.denumire AS denumire, l.status AS status, l.urgent AS urgent, l.defect,
    				l.data_send_service, l.data_receive_service, l.data_send_client, l.rezolvare, l.mod_rezolvare,
    				(SELECT COUNT(det_serviceid) FROM service_det WHERE serviceid = l.serviceid AND comanda) AS comanda,
    				(SELECT COUNT(schimb_id) FROM service_schimb WHERE serviceid = l.serviceid) AS schimb, sc.data_out, sc.data_in, l.factura_serv, scl.claimid AS claimid, l.comandaid
    		FROM service l
    		LEFT JOIN clienti c ON l.clientid = c.clientid
    		LEFT JOIN adrese a ON l.adresaid = a.adresaid
    		LEFT JOIN furnizori ev ON l.furnizorid = ev.furnizorid
    		LEFT JOIN articole m ON l.articolid = m.articolid
    		LEFT JOIN service_schimb sc ON sc.serviceid = l.serviceid
            LEFT JOIN service_claim scl ON scl.serviceid = l.serviceid
    		WHERE l.isActive = 1 AND a.isClient=1 AND l.status = 2 " . $finalizate;		 
		    
		    DboService::strictFields(true);
		    $fp = DboService::finder()->findBySql($select);
		    $recordsTotal = count($fp);
		    
		    /*
		     $select = "SELECT c.clientid AS clientid, c.nume AS nume, cif, tipclient, reprezentant, CONCAT(telefonM,' ',telefonF) AS telefon, deplata, achitat, achitat - deplata AS sold,
		     a.adresa1 AS adresa, a.localitate AS localitate
		     FROM clienti c RIGHT JOIN adrese a ON c.clientid = a.clientid
		     WHERE a.sediu = 1 AND c.isActive = 1";
		     */
		    
		    $select1 = "
    		SELECT DISTINCT(l.serviceid), l.serviceid AS serviceid, l.data_intrare, l.serie, l.articolid, l.clientid AS clientid, c.nume AS nume, l.adresaid AS adresaid, a.localitate AS localitate,
    				a.adresa1 AS adresa, m.denumire AS denumire, l.status AS status, l.urgent AS urgent, l.defect, 
    				l.data_send_service, l.data_receive_service, l.data_send_client, l.rezolvare, l.mod_rezolvare,
    				(SELECT COUNT(det_serviceid) FROM service_det WHERE serviceid = l.serviceid AND comanda) AS comanda,
    				(SELECT COUNT(schimb_id) FROM service_schimb WHERE serviceid = l.serviceid) AS schimb, sc.data_out, sc.data_in, l.factura_serv, scl.claimid AS claimid
    		FROM service l
    		LEFT JOIN clienti c ON l.clientid = c.clientid
    		LEFT JOIN adrese a ON l.adresaid = a.adresaid
    		LEFT JOIN furnizori ev ON l.furnizorid = ev.furnizorid
    		LEFT JOIN articole m ON l.articolid = m.articolid
    		LEFT JOIN service_schimb sc ON sc.serviceid = l.serviceid
            LEFT JOIN service_claim scl ON scl.serviceid = l.serviceid
    		WHERE l.isActive = 1 AND a.isClient=1 AND l.status = 2 " . $finalizate;		    
		    
		    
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
		        
		        
		        $fp = DboService::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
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
		    $fp = DboService::finder()->findAllBySql($sql);
		    $data = array();
		    
		    
		    if( count($fp) > 0 ){
		        foreach($fp as $p){
		            
		            $icon = '';
		            //$stat = '';
		            $urgent = ($p->urgent == 1) ? '<span class="font-red large-icons with-tip status" title="Urgent"><i class="fa fa-star"></i></span>' : '';
		        		            
		            $data[] = array (
		                'serviceid' => $p->serviceid,
		                'claimid' => $p->claimid, //$urgent . $stat . $piesa,
		                'comandaid' => ($p->comandaid > 0) ? $p->comandaid : '',
		                'data_intrare' => ($p->data_intrare) ? date('d.m.Y', strtotime($p->data_intrare)) : '',
		                'serie' => $p->serie,
		                'clientid' => $p->clientid,
		                'articolid' => $p->articolid,
		                'nume' => $p->nume,
		                'adresaid' => $p->adresaid,
		                'adresa' => $p->adresa,
		                'localitate' => $p->localitate,
		                'denumire' => cleanText($p->denumire)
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
                   DATE_FORMAT(o.data,'%d.%m.%Y') AS data1, DATE_FORMAT(o.data_factura,'%d.%m.%Y') AS data_factura, o.data, '' AS stat, c.nume, cd.garantie, o.factura
		           FROM comenzi_det cd, comenzi o, adrese a, clienti c
		           WHERE cd.comandaid = o.comandaid AND a.adresaid = o.adresaid AND c.clientid = o.clientid " . $finalizate . $tipul_search . " AND o.isActive = 1 AND a.isClient=1 AND cd.isActive = 1";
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
    		                'comanda' => $p->comanda,
    		                'data' => date_format(date_create($p->data),"d.m.Y"),//$p->data,
    		                'articolid' => $p->articolid,
    		                'ext_articolid' => $p->ext_articolid,
    		                'denumire' => cleanText($p->denumire),
    		                'cant' => $p->cant,
    		                'serie' => $p->serie,
    		                'garantie' => $p->garantie,
    		                'nume' => $p->nume,
    		                'factura' => $p->factura,
    		                'data_factura' => $p->data_factura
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
		
		
		
		
		/****
		 * 
		 * 
		 * Mentenanta
		 * 
		 * 
		 * ****/
		
		protected function loadGridMentenanta(){
		    
		    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
		    $start = $this->getPost('start'); //Paging first record indicator.
		    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
		    
		    //$finalizate = ($this->getPost('finalizate') == "true") ? "AND data_send_client IS NULL  AND l.status < 2" : " ";
		    
		    
		    $finalizate = "";//" 1=1 ";//"AND data_send_client IS NULL  AND l.status < 2";
		    
		    $status = $this->getPost('status');
		    if (is_array($status)) {
		        if(in_array('0', $status)) $finalizate = $finalizate;// . "(l.data_send_client IS NULL  AND l.status < 2)"; //in lucru
		        if(in_array('1', $status)) $finalizate = ($finalizate == '') ? $finalizate . "serviceid = 0" : $finalizate . " OR serviceid = 0"; //finalizat
		        //if(in_array('2', $status)) $finalizate = ($finalizate == '') ? $finalizate . "contractid " : $finalizate . " OR l.status = 1 AND data_send_client IS NULL"; //reparat
		        if(in_array('3', $status)) $finalizate = ($finalizate == '') ? $finalizate . "(l.status = 2 OR l.comandaid > 0)" : $finalizate . " OR (l.status = 2 OR l.comandaid > 0)"; //din reclamatii
		        if(in_array('4', $status)) $finalizate = ($finalizate == '') ? $finalizate . "sc.data_out IS NOT NULL" : $finalizate . " OR sc.data_out IS NOT NULL"; //piesa trimisa
		        
		        $finalizate = "AND (" . $finalizate . ")";
		    }
		    else{
		        $finalizate = '';
		    }
		    
		    $select = "SELECT * FROM (
                            SELECT s.mentenanta_id AS mentenanta_id, s.status, contractid AS contractid, s.clientid, s.livrare_adresaid AS adresaid, 
                            a.localitate AS localitate, a.adresa1 AS adresa, c.nume AS nume, s.data_service AS data_intrare 
                            FROM mentenanta s 
                    		LEFT JOIN clienti c ON s.clientid = c.clientid
                    		LEFT JOIN adrese a ON s.livrare_adresaid = a.adresaid
                            WHERE s.tip = 1 AND s.isActive = 1
                        UNION ALL
                            SELECT 0 AS mentenanta_id, NULL AS status, ct.contractid AS contractid, ct.clientid, ct.livrare_adresaid AS adresaid, 
                            a.localitate AS localitate, a.adresa1 AS adresa, c.nume AS nume, '' AS data_intrare
                            FROM contract ct 
                    		LEFT JOIN clienti c ON ct.clientid = c.clientid
                    		LEFT JOIN adrese a ON ct.livrare_adresaid = a.adresaid
                            WHERE ct.isActive = 1
                        ORDER BY contractid ASC) AS t";// " . $finalizate;;
		    
		    $select1 = "SELECT t.*, u.* FROM (SELECT s.mentenanta_id AS mentenanta_id, s.status, contractid AS contractid, s.clientid, s.livrare_adresaid AS adresaid,
                            a.localitate AS localitate, a.adresa1 AS adresa, c.nume AS nume, s.data_service AS data_intrare
                            FROM mentenanta s
                    		LEFT JOIN clienti c ON s.clientid = c.clientid
                    		LEFT JOIN adrese a ON s.livrare_adresaid = a.adresaid
                            WHERE s.tip = 1 AND s.isActive = 1) AS t
                        RIGHT JOIN
                            (SELECT 0 AS mentenanta_id, 'nerepartizat' AS status, ct.contractid AS contractid, ct.clientid, ct.livrare_adresaid AS adresaid,
                            a.localitate AS localitate, a.adresa1 AS adresa, c.nume AS nume, '' AS data_intrare
                            FROM contract ct
                    		LEFT JOIN clienti c ON ct.clientid = c.clientid
                    		LEFT JOIN adrese a ON ct.livrare_adresaid = a.adresaid
                            WHERE ct.isActive = 1) AS u
                        ON t.contractid = u.contractid";
		                //order by?
		    
		    DboService::strictFields(true);
		    $fp = DboService::finder()->findAllBySql($select);
		    $recordsTotal = count($fp);		    
		    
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
		        
		        
		        $fp = DboService::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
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
		    $fp = DboService::finder()->findAllBySql($sql);
		    $data = array();
		    
		    
		    if( count($fp) > 0 ){
		        $contractid = 0;
		        foreach($fp as $p){
		            
		            if ($contractid != $p->contractid) {
		            
    		            $icon = '';
    		            $stat = '';
    		            		            /*
    		            $urgent = ($p->urgent == 1) ? '<span class="font-red large-icons with-tip status" title="Urgent"><i class="fa fa-star"></i></span>' : '';
    		            
    		            // daca e comanda, nu pun in lucru
    		            if ($p->status == 0) $stat = '<span class="icon-wrench font-blue large-icons with-tip status" title="In lucru"></span>';
    		            //if ($p->comanda > 0) $stat = '<span class="icon-basket font-red large-icons with-tip status" title="Aprovizionare"></span>';
    		            if ($p->status == 1 && $p->data_send_client) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Finalizat"></span>';
    		            if ($p->status == 1 && is_null($p->data_send_client)) $stat = '<span class="icon-check font-red large-icons with-tip status" title="Reparat"></span>';
    		            if ($p->status == 2 || $p->comandaid > 0) $stat = $stat . '<span class="icon-user font-red large-icons with-tip status" title="Din reclamatii client"></span>';
    		            
    		            $piesa = "";
    		            
    		            if ($p->data_out <> '') {
    		                $piesa = '<span class="icon-action-redo font-red large-icons with-tip status" title="Piesa schimb trimisa"></span>';
    		            }
    		            if ($p->data_in <> ''){
    		                $piesa = '<span class="icon-action-undo font-green large-icons with-tip status" title="Piesa schimb primita"></span>';
    		            }
    		            */
    		            if ($p->status == 0) $stat = '<span class="icon-wrench font-blue large-icons with-tip status" title="In lucru"></span>';
    		            if ($p->status == 1) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Finalizat"></span>';
    		            if (is_null($p->status)) $stat = 'nerepartizat';
    		            
    		            $data[] = array (
    		                'mentenanta_id' => $p->mentenanta_id,
    		                'contractid' => $p->contractid,
    		                'status' => $stat,//$p->status,
    		                //'status' => $urgent . $stat . $piesa,
    		                //'comandaid' => ($p->comandaid > 0) ? $p->comandaid : '',
    		                //'serie' => $p->serie,
    		                'clientid' => $p->clientid,
    		                'nume' => $p->nume,
    		                'adresaid' => $p->adresaid,
    		                'adresa' => $p->adresa,
    		                'localitate' => $p->localitate,
    		                //'denumire' => cleanText($p->denumire),
    		                //'defect' => cleanText($p->defect),
    		                'data_intrare' => ($p->data_intrare) ? date('d.m.Y', strtotime($p->data_intrare)) : '',//$data_intrare,
    		                //'data_send_service' => ($p->data_send_service) ? date('d.m.Y', strtotime($p->data_send_service)) : '',//$data_send_service,
    		                //'data_receive_service' => ($p->data_receive_service) ? date('d.m.Y', strtotime($p->data_receive_service)) : '',//$data_receive_service,
    		                //'data_send_client' => ($p->data_send_client) ? date('d.m.Y', strtotime($p->data_send_client)) : '',//$data_send_client
    		                //'comanda' => $p->comanda,
    		            );
    		            
    		            $contractid = $p->contractid;
		            }
		        }
		    };
		    
		    $this->response['err'] = FALSE;
		    $this->response['finalizat'] = $finalizate;
		    $this->response['draw'] = intval($draw);
		    $this->response['recordsTotal'] = $recordsTotal;
		    $this->response['recordsFiltered'] = $recordsFiltered;
		    $this->response['data'] = $data;
		    return json_encode($this->response);
		    
		}
		
		protected function getMentenanta(){
		    $mentenanta_id = ($this->getPost('mentenanta_id'));
		    $contractid = ($this->getPost('contractid'));
		    
		    if ($mentenanta_id != 0) {
		        DboMentenanta::strictFields(true);
		        /*
		         $str_sql = "SELECT c.clientid, a.adresaid, l.*, con.nrcontract, c.deplata - c.achitat AS sold, c.nume AS numeclient, c.nume AS nume, a.adresa1 AS locatie
		         FROM clienti c, adrese a, lucrari l
		         LEFT JOIN contracte con ON l.contractid = con.contractid AND con.isActive=1 WHERE l.lucrareid = '" . $lucrareid . "'
		         AND a.clientid = l.clientid AND c.clientid = l.clientid AND l.isActive = 1";
		         */
		        $str_sql = "SELECT l.*, l.mentenanta_id AS mentenanta_id, l.clientid AS clientid, c.nume AS nume, l.adresaid AS adresaid, a.localitate AS localitate, a.adresa1 AS adresa, l.status AS status,
						DATE_FORMAT(l.data_service, '%d.%m.%Y') AS data_service, DATE_FORMAT(l.data_receive_service, '%d.%m.%Y') AS data_receive_service,
						DATE_FORMAT(l.data_send_client, '%d.%m.%Y') AS data_send_client, c.nume AS numeclient, l.contractid, 
                        DATE_FORMAT(l.time_start, '%H:%i') AS time_start, DATE_FORMAT(l.time_end, '%H:%i') AS time_end, DATE_FORMAT(TIMEDIFF(l.time_end, l.time_start),'%H:%i') AS time
						FROM mentenanta l
						LEFT JOIN clienti c ON l.clientid = c.clientid
						LEFT JOIN adrese a ON l.adresaid = a.adresaid
						WHERE l.mentenanta_id = '" . $mentenanta_id . "' AND a.isClient=1";
		        
		        
		        //echo $str_sql;
		        $pac = DboMentenanta::finder()->findBySQL($str_sql);
		        
		        DboAdrese::strictFields(true);
		        $p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 AND isClient=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);
		        
		        if (!empty($p)) {
		            $this->response['date'] = $p;
		        }
		        
		        $this->response['rows'] = $pac;
		    }
		    elseif ($contractid != 0) {
		        DboContract::strictFields(true);
		        /*
		         $str_sql = "SELECT c.clientid, a.adresaid, l.*, con.nrcontract, c.deplata - c.achitat AS sold, c.nume AS numeclient, c.nume AS nume, a.adresa1 AS locatie
		         FROM clienti c, adrese a, lucrari l
		         LEFT JOIN contracte con ON l.contractid = con.contractid AND con.isActive=1 WHERE l.lucrareid = '" . $lucrareid . "'
		         AND a.clientid = l.clientid AND c.clientid = l.clientid AND l.isActive = 1";
		         */
		        $str_sql = "SELECT l.*, 0 AS serviceid, l.clientid AS clientid, c.nume AS nume, l.adresaid AS adresaid, a.localitate AS localitate, a.adresa1 AS adresa, 
						c.nume AS numeclient
						FROM contract l
						LEFT JOIN clienti c ON l.clientid = c.clientid
						LEFT JOIN adrese a ON l.adresaid = a.adresaid
						WHERE l.contractid = '" . $contractid . "' AND a.isClient=1";		        
		        
		        //echo $str_sql;
		        $pac = DboContract::finder()->findBySQL($str_sql);
		        
		        DboAdrese::strictFields(true);
		        $p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 AND isClient=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);
		        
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
		
		
		protected function saveFisaMentenanta(){
		    // validez prima data drepturile pe CRUD
		    DboMentenanta::strictFields(false);
		    //$pac = ($this->getPost("mentenanta_id")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
		    if ($this->getPost("mentenanta_id") || $this->getPost("mentenanta_id") != 0) {
		        //$this->userPerm( $this->getPost("serviceid") );
		        $this->operationPerm(PERM_FISASERVICE, 'U');
		        $pac = DboMentenanta::finder()->findBymentenanta_id($this->getPost("mentenanta_id"));
		        $status = (count($pac) > 0 ) ? $pac->status : 0;
		    }
		    else {
		        $this->operationPerm(PERM_FISASERVICE, 'C');
		        $pac = new DboMentenanta();
		    }
		    
		    //validez campurile
		    $ErrFields = array();
		    $err_msg = "Va rugam completati informatiile obligatorii.";
		    
		    $this->valid->filled_out(array('clientid','adresaid','data_service','angajatid','time_start','time_end'));//
		    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		    
		    if ($ErrFields){
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = $err_msg;
		        $this->response['errFields'] = $ErrFields;
		        return json_encode($this->response);
		    }
		    //echo '2';
		    
		    // verific daca acum inchid fisa de service
		    if($pac->status == 0 && $this->getPost('status') == 1){
		        $this->sendToMiscari($this->getPost("mentenanta_id"));
		    }
		    
		    
		    /*
		     //nu mai adaug articol nou!!!
		     if ($this->getPost('articolid') == ''){
		     $art = new PageGestiune();
		     $articolid = $art->addArticol($this->getPost('denumire'));
		     }
		     */
		    if($this->getPost('claimid') > 0){
		        //are claim generat
		        
		    }
		    else{
		        $pac->tip = 1;
		        $pac->contractid = $this->getPost('contractid');
		        $pac->angajatid = $this->getPost('angajatid');
		        $pac->inregistrat_de = $this->getRep('user','UserID');
		        $pac->clientid = $this->getPost('clientid');
		        $pac->adresaid = $this->getPost('adresaid');		        
		        $pac->status = (isset($status) && $status == 2) ? '2' : $this->getPost('status');
		        $pac->data_service = ($this->getPost('data_service')) ? datefmt($this->getPost('data_service'), "Y-m-d") : 'NULL';
		    }		    
		    $pac->urgent = $this->getPost('urgent');
		    $pac->livrare_adresaid = $this->getPost('livrare_adresaid');
		    //$pac->end_garantie = ($this->getPost('end_garantie')) ? datefmt($this->getPost('end_garantie'), "Y-m-d") : 'NULL';;

		    $pac->defect = $this->getPost('defect');
		    $pac->constatare = $this->getPost('constatare');		    
		    $pac->rezolvare = $this->getPost('rezolvare');
		    $pac->rezolvare_service = $this->getPost('rezolvare_service');
		    $pac->recomandari = $this->getPost('recomandari');
		    $pac->mod_rezolvare = $this->getPost('mod_rezolvare');
		    $pac->mod_achitare = $this->getPost('mod_achitare');
		    //$time_start = $this->getPost('data_service') . " " . $this->getPost('time_start');
		    //echo $time_start;
		    //$time_start = date('Y-m-d H:i:s', strtotime($this->getPost('data_service') . " " . $this->getPost('time_start')));
		    //echo $time_start;
		    $pac->time_start = ($this->getPost('time_start')) ? date('Y-m-d H:i:s', strtotime($this->getPost('data_service') . " " . $this->getPost('time_start'))) : 'NULL';
		    $pac->time_end = ($this->getPost('time_end')) ? date('Y-m-d H:i:s', strtotime($this->getPost('data_service') . " " . $this->getPost('time_end'))) : 'NULL';
		    $pac->data_receive_service = ($this->getPost('data_receive_service')) ? datefmt($this->getPost('data_receive_service'), "Y-m-d") : 'NULL';
		    $pac->distanta = $this->getPost('distanta');
		    $pac->data_send_client = ($this->getPost('data_send_client') != '') ? datefmt($this->getPost('data_send_client'), "Y-m-d") : 'NULL';
		    $pac->cost_primire = $this->getPost('cost_primire');
		    $pac->cost = $this->getPost('cost');
		    $pac->cost_serv_ext = $this->getPost('cost_serv_ext');
		    $pac->factura_serv = $this->getPost('factura_serv');
		    $pac->observatii = $this->getPost('observatii');		    
		    $pac->status = $this->getPost('status');
		    $pac->isActive = 1;
		    
		    $pac->save();
		    
		    //adaug si echipamente in service
		    if ($pac->mentenanta_id > 0){
		        $sql = "SELECT * FROM service WHERE mentenanta_id = '" . $pac->mentenanta_id . "' AND isActive > 0";
		        $md = DboService::finder()->findBySql($sql);
		        if (count($md) == 0){
		            //nu are inregistrate echipamentele din contract in service
		            $select = "SELECT * FROM contract_det WHERE isActive = 1 AND contractid = '" . $this->getPost('contractid') ."'";
		            $m = DboContract_det::finder()->findAllBySql($select);
		            if (count($m) > 0){
		                foreach($m as $p){		                    
		                    $sql = "INSERT INTO service (mentenanta_id, articolid, denumire, serie, clientid, adresaid, inregistrat_de, angajatid) 
                                    VALUES ('".$pac->mentenanta_id."','".$p->articolid."','".$p->denumire."','".$p->serie."','".$pac->clientid."','".$pac->adresaid."','".$pac->angajatid."','".$pac->angajatid."')";
		                    $insert = DboService::finder()->findBySql($sql);		                    
		                }
		            }
		        }
		    }
		    
		    //caut si modifica si in miscari
		    /*
		    DboMiscari::strictFields(false);
		    $sql = "SELECT * FROM miscari WHERE tip_id = '" . $this->getPost("mentenanta_id") . "' AND tip = 'ME' AND isActive = 1";
		    $misc = DboMiscari::finder()->findBySql($sql);
		    echo $sql;
		    if($misc){
		        $misc->partener = $this->getPost('clientid');
		        $misc->data = $this->getPost('data_service');
		        $misc->data_livrare = $this->getPost('data_service');
		        $misc->angajat_in = $this->getPost('angajatid');
		        $misc->angajat_out = $this->getPost('angajatid');
		        $misc->save();
		    }
		    */
		    
		    
		    //echo '3';
		    
		    $this->response['err'] = FALSE;
		    $this->response['msg'] = "Inregistrare reusita !";
		    $this->response['serviceid'] = $pac->mentenanta_id;
		    return json_encode($this->response);
		}
		
		/*
		protected function saveFisaMentenantaRezolvare(){
		    // validez prima data drepturile pe CRUD
		    DboService::strictFields(false);
		    //$pac = ($this->getPost("lucrareid")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
		    if ($this->getPost("serviceid") || $this->getPost("serviceid") != 0) {
		        //$this->userPerm( $this->getPost("serviceid") );
		        $this->operationPerm(PERM_FISASERVICE, 'U');
		        $pac = DboService::finder()->findByserviceid($this->getPost("serviceid"));
		        $status = (count($pac) > 0 ) ? $pac->status : 0;
		    }
		    else {
		        $this->operationPerm(PERM_FISASERVICE, 'C');
		        $pac = new DboService();
		    }
		    
		    //validez campurile
		    $ErrFields = array();
		    $err_msg = "Va rugam completati informatiile obligatorii.";
		    
		    $this->valid->filled_out(array('clientid','adresaid','data_intrare'));//
		    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		    
		    if ($ErrFields){
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = $err_msg;
		        $this->response['errFields'] = $ErrFields;
		        return json_encode($this->response);
		    }
		    //echo '2';

		    if($this->getPost('claimid') > 0){
		        //are claim generat
		        
		    }
		    else{
		        $pac->tip = 1;
		        $pac->contractid = $this->getPost('contractid');
		        $pac->angajatid = $this->getPost('angajatid');
		        $pac->inregistrat_de = $this->getRep('user','UserID');
		        $pac->clientid = $this->getPost('clientid');
		        $pac->adresaid = $this->getPost('adresaid');
		        
		        //$pac->furnizorid = $this->getPost('furnizorid');
		        //$pac->articolid = ($this->getPost('articolid') != '') ? $this->getPost('articolid') : $articolid;
		        $pac->denumire = strtoupper($this->getPost('denumire'));
		        $pac->serie = $this->getPost('serie');
		        $pac->factura = $this->getPost('factura');
		        //$pac->data_factura = ($this->getPost('data_factura')) ? datefmt($this->getPost('data_factura'), "Y-m-d") : 'NULL';
		        //$pac->accesorii = $this->getPost('accesorii');
		        //$pac->garantie = $this->getPost('garantie');
		        $pac->status = (isset($status) && $status == 2) ? '2' : $this->getPost('status');
		    }
		    $pac->urgent = $this->getPost('urgent');
		    $pac->livrare_adresaid = $this->getPost('livrare_adresaid');
		    //$pac->end_garantie = ($this->getPost('end_garantie')) ? datefmt($this->getPost('end_garantie'), "Y-m-d") : 'NULL';;
		    $pac->alt_furnizor = $this->getPost('alt_furnizor');
		    $pac->defect = $this->getPost('defect');
		    $pac->accesory_sent = $this->getPost('accesory_sent');
		    $pac->constatare = $this->getPost('constatare');
		    $pac->rezolvare = $this->getPost('rezolvare');
		    $pac->rezolvare_service = $this->getPost('rezolvare_service');
		    $pac->recomandari = $this->getPost('recomandari');
		    $pac->mod_rezolvare = $this->getPost('mod_rezolvare');
		    $pac->mod_achitare = $this->getPost('mod_achitare');
		    $pac->data_intrare = ($this->getPost('data_intrare')) ? datefmt($this->getPost('data_intrare'), "Y-m-d") : 'NULL';
		    $pac->data_est_rez = ($this->getPost('data_est_rez')) ? datefmt($this->getPost('data_est_rez'), "Y-m-d") : 'NULL';
		    $pac->data_send_service = ($this->getPost('data_send_service')) ? datefmt($this->getPost('data_send_service'), "Y-m-d") : 'NULL';
		    $pac->data_receive_service = ($this->getPost('data_receive_service')) ? datefmt($this->getPost('data_receive_service'), "Y-m-d") : 'NULL';
		    $pac->data_send_client = ($this->getPost('data_send_client') != '') ? datefmt($this->getPost('data_send_client'), "Y-m-d") : 'NULL';
		    $pac->cost_primire = $this->getPost('cost_primire');
		    $pac->cost = $this->getPost('cost');
		    $pac->cost_serv_ext = $this->getPost('cost_serv_ext');
		    $pac->factura_serv = $this->getPost('factura_serv');
		    $pac->observatii = $this->getPost('observatii');
		    $pac->status = (isset($status) && $status == 2) ? '2' : $this->getPost('status');
		    $pac->isActive = 1;
		    
		    $pac->save();
		    
		    //echo '3';
		    
		    $this->response['err'] = FALSE;
		    $this->response['msg'] = "Inregistrare reusita !";
		    $this->response['serviceid'] = $pac->serviceid;
		    return json_encode($this->response);
		}
		*/
		
		
		protected function saveSign(){
		    // validez prima data drepturile pe CRUD
		    DboMentenanta::strictFields(false);		    
		    if ($this->getPost("document") || $this->getPost("document") != 0) {
		        $pac = DboMentenanta::finder()->findBymentenanta_id($this->getPost("document"));
		        		        
		        if($this->getPost('type') == 'client') $pac->sign_client = $this->getPost('sign');
		        if($this->getPost('type') == 'angajat') $pac->sign_angajat = $this->getPost('sign');
		        $pac->save();
		        
		        
		        $this->response['err'] = FALSE;
    		    $this->response['msg'] = "Inregistrare reusita !";
    		    return json_encode($this->response);
		    }		    		    
		    
		}
		
		protected function deleteMentenanta()	{
		    //$this->operationPerm(PERM_FISASERVICE, 'D');
		    //$this->userPerm( $this->getPost("serviceid") );
		    
		    //DboMentenanta::strictFields(false);
		    //$pac = DboMentenanta::finder()->findBymentenanta_id($this->getPost("mentenanta_id"));
		    //$pac->isActive = 0;
		    //$pac->save();
		    
		    // mentenanta
		    $sql_com = sprintf("UPDATE mentenanta SET isActive = 0 WHERE mentenanta_id = '%s'", $this->getPost("mentenanta_id"));
		    $com = DboMentenanta::finder()->findAllbySql($sql_com);
		    
		    // fise service
		    $sql_man_det = sprintf("UPDATE service SET isActive = 0 WHERE mentenanta_id = '%s'", $this->getPost("mentenanta_id"));
		    $det_man_det = DboMentenanta::finder()->findAllbySql($sql_man_det);
		    
		    // fise service_det
		    $sql_man_det = sprintf("UPDATE service_det sd LEFT JOIN service s ON s.serviceid = sd.serviceid SET sd.isActive = 0 WHERE s.mentenanta_id = '%s'", $this->getPost("mentenanta_id"));
		    $det_man_det = DboMentenanta::finder()->findAllbySql($sql_man_det);
		    
		    // caut si in miscari
		    DboMiscari::strictFields(false);
		    $sql = "SELECT * FROM miscari WHERE tip_id = '" . $this->getPost("mentenanta_id") . "' AND tip = 'ME'";
		    $misc = DboMiscari::finder()->findBySql($sql);
		    //echo $sql;
		    if($misc){
		        $misc->isActive = 0;
		        $misc->save();
		        
		        $sql_misc_det = sprintf("UPDATE miscari_det SET isActive = 0 WHERE miscari_id = '%s'", $misc->miscari_id);
		        $det_misc_det = DboMiscari_det::finder()->findAllbySql($sql_misc_det);
		    }
		    
		    
		    $this->response['err'] = FALSE;
		    $this->response['msg'] = "Operatiune reusita !";
		    return json_encode($this->response);
		}
		
		
		protected function loadGridEchipament(){
		    
		    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
		    $start = $this->getPost('start'); //Paging first record indicator.
		    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
		    
		    if ($this->getPost('mentenanta_id') > 0){
		        $tot = "SELECT COUNT(serviceid) AS total FROM service WHERE isActive = 1 AND mentenanta_id = '" . $this->getPost('mentenanta_id') ."'";
		        $select = "SELECT *, 0 AS contract_det_id FROM service WHERE isActive = 1 AND mentenanta_id = '" . $this->getPost('mentenanta_id') ."'";
		    }
		    else{
		        $tot = "SELECT COUNT(contract_det_id) AS total FROM contract_det WHERE isActive = 1 AND contractid = '" . $this->getPost('contractid') ."'";
		        $select = "SELECT * , 0 AS serviceid FROM contract_det WHERE isActive = 1 AND contractid = '" . $this->getPost('contractid') ."'";
		    }
		    
		    //echo $select;
		    DboContract_det::strictFields(true);
		    $fp = DboContract_det::finder()->findBySql($tot);
		    $recordsTotal = $fp->total;
		    
		    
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
		                'serviceid' => $p->serviceid,
		                'articolid' => $p->articolid,
		                'denumire' => $p->denumire,
		                //'cant' => $p->cant,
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
		
		
		protected function saveEchipamente(){		  
		    
		    // validez prima data drepturile pe CRUD
		    DboService::strictFields(false);
		    if ($this->getPost("serviceid")) {
		        //$this->userPerm( $this->getPost("serviceid") );
		        //$this->operationPerm(PERM_FISASERVICE, 'U');
		        DboService::strictFields(false);
		        $pac = DboService::finder()->findByserviceid($this->getPost("serviceid"));
		    }
		    else {
		        $this->operationPerm(PERM_FISASERVICE, 'C');
		        $pac = new DboService();
		    }
		    
		    //validez campurile
		    $ErrFields = array();
		    $err_msg = "Va rugam completati informatiile obligatorii.";
		    
		    $this->valid->filled_out(array('denumire','serie'));//
		    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		    
		    if ($ErrFields){
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = $err_msg;
		        $this->response['errFields'] = $ErrFields;
		        return json_encode($this->response);
		    }

		    $pac->mentenanta_id = $this->getPost('mentenanta_id');
		    $pac->articolid = $this->getPost('articolid');
		    $pac->denumire = $this->getPost('denumire');
		    $pac->inregistrat_de = $this->getPost('angajatid');
		    $pac->angajatid = $this->getPost('angajatid');
		    $pac->serie = $this->getPost('serie');
		    $pac->factura = $this->getPost('factura');
		    $pac->data_factura = datefmt($this->getPost('data_factura'), "Y-m-d");
		    $pac->alt_furnizor = $this->getPost('alt_furnizor');
		    $pac->observatii = $this->getPost('observatii');
		    $pac->save();
		    
		    $this->response['err'] = FALSE;
		    $this->response['msg'] = "Inregistrare reusita !";
		    $this->response['serviceid'] = $pac->serviceid;
		    //$this->response['garantial'] = $this->getPost('garantial');
		    return json_encode($this->response);
		}
		
		
		protected function deleteEchipamente(){
		    
		    // validez prima data drepturile pe CRUD
		    DboService::strictFields(false);
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        DboService::strictFields(false);
	        $pac = DboService::finder()->findByserviceid($this->getPost("serviceid"));		    
		    $pac->isActive = 0;
		    $pac->save();
		    
		    //sterg si detaliile din service_det
		    DboService_det::strictFields(false);
		    //$pac = DboService_det::finder()->findAllBySql("UPDATE service_det SET isActive = 0 WHERE serviceid = '" . $this->getPost("serviceid") . "'");
		    $pac = DboService_det::finder()->findAllBySql("SELECT * FROM service_det WHERE serviceid = '" . $this->getPost("serviceid") . "'");
		    if( count($pac) > 0 ){		        
		        foreach($pac as $p){
		            $del_serv = DboService_det::finder()->findBySql("UPDATE service_det SET isActive = 0 WHERE det_serviceid = '" . $p->det_serviceid . "'");
		            $del_misc = DboService_det::finder()->findBySql("UPDATE miscari_det SET isActive = 0 WHERE miscari_det_id = '" . $p->miscari_det_id . "'");
		        }
		    }
		    
		    $this->response['err'] = FALSE;
		    $this->response['msg'] = "Inregistrare reusita !";
		    return json_encode($this->response);
		}
		
		
		/****** detalii mentenanta *******/
		
		protected function loadGridDetMentenanta(){
		    
		    //$serviceid = $this->getPost('serviceid');
		    $serviceid = $this->getPost('serviceid');
		    
		    if(!$this->getPost('serviceid')){
		        $this->response['err'] = FALSE;
		        $this->response['draw'] = $this->getPost('draw');
		        $this->response['recordsTotal'] = 0;
		        $this->response['recordsFiltered'] = 0;
		        $this->response['data'] = array();
		        $this->response['totalRON'] = '0.00';
		        $this->response['totalEuro'] = '0.00';
		        
		        return json_encode($this->response);
		        quit();
		    }
		    
		    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
		    $start = $this->getPost('start'); //Paging first record indicator.
		    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
		    
		    
		    $select = "SELECT COUNT(sd.det_serviceid) AS total from service_det sd
                    LEFT JOIN service s ON sd.serviceid = s.serviceid                    
                    WHERE sd.serviceid = '" . $this->getPost('serviceid') . "' AND sd.isActive = 1"; 
		    DboService_det::strictFields(true);
		    $fp = DboService_det::finder()->findBySql($select);
		    $recordsTotal = $fp->total;
		    
		    $select = "SELECT sd.*, a.denumire AS det_denumire, s.denumire AS echipament, a.cod_ext, s.mentenanta_id 
            FROM service_det sd
            LEFT JOIN articole a ON sd.det_articolid = a.articolid
		    LEFT JOIN service s ON sd.serviceid = s.serviceid		    
		    WHERE sd.serviceid = '" . $this->getPost('serviceid') . "' AND sd.isActive = 1";
		    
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
		        
		        
		        $fp = DboService_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
		        $recordsFiltered = count($fp);
		        
		        /* SQL Query for search with limit and orderBy clauses*/
		        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		    }
		    /* END SEARCH */
		    else {
		        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
		        $recordsFiltered = $recordsTotal;
		    }
		    
		    $fp = DboService_det::finder()->findAllBySql($sql);
		    $data = array();
		    
		    $total = 0;
		    $totalEuro = 0;
		    
		    
		    if( count($fp) > 0 ){
		        
		        $angajat = array();
		        DboAngajati::strictFields(true);
		        $sql = "SELECT angajatid, nume FROM angajati";
		        $an = DboAngajati::finder()->findAllBySql($sql);
		        
		        for($i=0; $i<count($an); $i++){
		            //$angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
		            $angajat[$an[$i]->angajatid] = $an[$i]->nume;
		        }
		        
		        foreach($fp as $p){
		            //$status_color = ($this->valid->valid_date($p->data_send_client)) ? $status_color : "green";
		            //$nume_angajati = (strtr($p->det_angajatid, $angajat) != '0') ? strtr($p->det_angajatid, $angajat) : '';
		            //$nume_angajati = (strtr($p->det_angajatid, $angajat) != '0') ? strtr($p->det_angajatid, $angajat) : '';
		            $arr_angajati = array_filter(explode(",", $p->det_angajatid));
		            $ang = array();
		            for ($j=0; $j<count($arr_angajati); $j++){
		                $ang[] = $angajat[$arr_angajati[$j]];
		            }
		            $det_denumire = ($p->comanda == 1) ? '<span style="color:red;">'.$p->det_denumire.'</span>' : $p->det_denumire;
		            $det_denumire = ($p->comanda == 2) ? '<span style="color:blue;">'.$p->det_denumire.'</span>' : $p->det_denumire;
		            
		            //$den_garantial = ($p->garantial == 1) ? 'furnizor' : '';
		            //$den_garantial = ($p->garantial == 2) ? 'Halmadent' : '';
		            if($p->garantial == 1){
		                $den_garantial = 'furnizor';
		            }
		            elseif($p->garantial == 2){
		                $den_garantial = 'Halmadent';
		            }
		            else {
		                $den_garantial = '';
		            }
		            
		            
		            $data[] = array (
		                'serviceid' => $p->serviceid,
		                //'mentenanta_det_id' => $p->mentenanta_det_id,
		                'det_serviceid' => $p->det_serviceid,
		                'echipament' => $p->echipament,
		                //'det_data' => $p->data,
		                'det_articolid' => $p->det_articolid,
		                'det_denumire' => ($p->det_articolid == '999999') ? 'MANOPERA' : $p->det_denumire,
		                'det_cant' => $p->det_cant,
		                'det_pret' => number_format($p->det_pret, 2),
		                'det_pretEuro' => number_format($p->det_pretEuro, 2),
		                'det_serie' => $p->det_serie,
		                'det_garantie' => $p->det_garantie,
		                //'det_angajatid' => $p->man_angajatid,
		                'det_angajat' => implode('<br>', $ang),//str_replace(',', '<br>', $nume_angajati),
		                'comanda' => $p->comanda,
		                'denumire' => ($p->det_articolid == '999999') ? 'MANOPERA' : $p->det_denumire,
		                'garantial' => $p->garantial,
		                'cod_ext' => $p->cod_ext,
		                'den_garantial'=> $den_garantial,
		                'det_observatii' => cleanText($p->det_observatii)
		            );
		            
		            $mentenanta_id = $p->mentenanta_id;
		            
		            //$total += $p->det_cant * $p->det_pret;
		            //$totalEuro += $p->det_cant * $p->det_pretEuro;
		        }

		        $sql = "SELECT IFNULL(SUM(sd.det_cant * sd.det_pret), 0) AS val_lei, IFNULL(SUM(sd.det_cant * if(sd.det_pret <> 0, 0, sd.det_pretEuro)),0) AS val_euro
                        FROM service_det sd
                        LEFT JOIN service s ON sd.serviceid = s.serviceid
                        WHERE s.mentenanta_id = '".$mentenanta_id."' AND sd.isActive = 1 AND sd.det_articolid <> '999999'";   

		        $an = DboService::finder()->findBySql($sql);
		        $total = $an->val_lei;
		        $totalEuro = $an->val_euro;
		        
		    };
		    
		    $this->response['err'] = FALSE;
		    $this->response['draw'] = intval($draw);
		    $this->response['recordsTotal'] = $recordsTotal;
		    $this->response['recordsFiltered'] = $recordsFiltered;
		    $this->response['data'] = $data;
		    $this->response['totalRON'] = number_format($total + $totalEuro * $this->getRep('global','CursEuro') ,2);
		    $this->response['totalEuro'] = number_format($totalEuro,2);
		    
		    return json_encode($this->response);
		}
		
		
		protected function saveDetMentenanta(){
		    
		    // preluat in service_man
		    /*
		    if (!is_array($this->getPost("det_angajatid"))) {
		        $det_angajatid = $this->getPost("det_angajatid");
		    }
		    else {
		        $det_angajatid = implode(",",$this->getPost("det_angajatid"));
		    }
		    */
		    
		    $det_angajatid = $this->getRep('user','UserID');
		    
		    // validez prima data drepturile pe CRUD
		    DboService_det::strictFields(false);
		    if ($this->getPost("det_serviceid")) {
		        //$this->userPerm( $this->getPost("serviceid") );
		        //$this->operationPerm(PERM_FISASERVICE, 'U');
		        DboService_det::strictFields(false);
		        $pac = DboService_det::finder()->findBydet_serviceid($this->getPost("det_serviceid"));
		    }
		    else {
		        $this->operationPerm(PERM_FISASERVICE, 'C');
		        $pac = new DboService_det();
		        
		        $pac->service_man_id = 0;//$this->getPost('service_man_id');
		        $pac->det_data = datefmt($this->getPost('det_data'), "Y-m-d");
		        $pac->det_angajatid = $det_angajatid;
		    }
		    
		    //validez campurile
		    $ErrFields = array();
		    //$err_msg = "Va rugam completati informatiile obligatorii.";
		    
		    if ($this->getPost('manopera') != 1){
		        $this->valid->filled_out(array('det_denumire','det_cant'));
		        if(!$this->valid->isValid()){
		            $this->response['err'] = TRUE;
		            $this->response['msg'] = "Va rugam completati informatiile obligatorii.";
		            $this->response['errFields'] = array_unique($this->valid->getErrFields());
		            return json_encode($this->response);
		        }
		    }
		    else{
		        $this->valid->filled_out(array('det_observatii'));
		        if(!$this->valid->isValid()){
		            $this->response['err'] = TRUE;
		            $this->response['msg'] = "Va rugam completati informatiile obligatorii.";
		            $this->response['errFields'] = array_unique($this->valid->getErrFields());
		            return json_encode($this->response);
		        }
		    }
		    
		    //$this->valid->filled_out(array('det_denumire','det_cant'));//
		    //$this->valid->filled_out(array('det_cant'));//
		    //if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		    
		    $this->valid->valid_number(array('det_pret', 'det_pretEuro'));//
		    if(!$this->valid->isValid())	{
		        $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		        $err_msg = "Pretul trebuie sa fie numeric";
		    }

		    if ($ErrFields){
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = $err_msg;
		        $this->response['errFields'] = $ErrFields;
		        return json_encode($this->response);
		    }
		    
		    if(!$this->getPost('manopera')) {
		        $articolid = $this->getPost('det_articolid');
		        if($this->getPost("addArticol") == "true"){
		            $gest = new PageGestiune();
		            $articolid = $gest->addArticol($this->getPost('det_denumire'), $this->getPost('det_um'), $this->getPost('det_pret'), $this->getPost('pretEuro'), 0, $this->getPost('det_cod_ext'), $this->getPost('listaid'));
		        }
		    }
		    else{
		        $articolid = '999999';
		    }
		    
		    
		    //bag in comenzi
		    /*
		    if ($articolid != '999999'){
		        if($this->getPost("det_comanda") == '1'){
		            //echo "comanda";
		            $comid = $this->updateComenzi("FS", $this->getPost('serviceid'), $articolid, $this->getPost('det_cant'), 1);
		        }
		    }
		    */
		    
		    //echo $det_angajatid;
		    $pac->serviceid = $this->getPost('serviceid');
		    //$pac->det_man_id = $this->getPost('serviceid');
		    $pac->mentenanta_det_id = $this->getPost('mentenanta_det_id');
		    $pac->det_articolid = $articolid;
		    $pac->garantial = $this->getPost('garantial');// ? 1 : 0;
		    $pac->det_cant = $this->getPost('det_cant');
		    $pac->det_pret = $this->getPost('det_pret');
		    $pac->det_pretEuro = $this->getPost('det_pretEuro');
		    $pac->det_serie = $this->getPost('det_serie');
		    $pac->det_garantie = $this->getPost('det_garantie');
		    $pac->det_observatii = $this->getPost('det_observatii');
		    //$pac->comanda = ($this->getPost('det_comanda') == '1') ? 1 : 0;
		    $pac->comanda = ($this->getPost('stoc') > $this->getPost('det_cant')) ? 0 : $this->getPost('det_cant') - $this->getPost('stoc');
		    $pac->save();
		    
		    if($this->getPost('garantial') > 0){
		        //$gest = new PageGestiune();
		        //$stornoid = $gest->ReturGarantial($this->getPost('serviceid'), $this->getPost('det_serviceid'), $this->getPost('det_articolid'), $this->getPost('det_denumire'), $this->getPost('det_cant'));
		    }
		    
		    
		    //echo '3';
		    
		    $this->response['err'] = FALSE;
		    $this->response['msg'] = "Inregistrare reusita !";
		    $this->response['det_serviceid'] = $pac->det_serviceid;
		    //$this->response['garantial'] = $this->getPost('garantial');
		    return json_encode($this->response);
		}
		
		
		protected function sendToMiscari($mentenanta_id){

		    // caut daca exista miscare generata
		    DboMiscari::strictFields(true);
		    $select = "SELECT count(miscari_id) AS total FROM miscari WHERE tip = 'ME' AND tip_id = '" . $mentenanta_id . "' AND isActive = 1";
		    $md = DboMiscari::finder()->findBySql($select);		    
		    if($md->total > 0){
		        $this->response['err'] = FALSE;
		        return json_encode($this->response);
		    }
		    
		    // preiau datele din mentenanta pentru antet miscari in miscari
		    DboMentenanta::strictFields(true);
		    $select = "SELECT m.* FROM mentenanta m WHERE m.mentenanta_id = '".$mentenanta_id."' AND m.isActive = 1";
		    $cp = DboMentenanta::finder()->findBySql($select);
		    
		    // caut daca exista articole adaugate in detalii_service
		    DboService_det::strictFields(true);
		    $select = "SELECT sd.*, a.denumire FROM service_det sd 
                       LEFT JOIN service s ON sd.serviceid = s.serviceid 
                       LEFT JOIN articole a ON sd.det_articolid = a.articolid
                       WHERE s.mentenanta_id = '".$mentenanta_id."' AND sd.isActive = 1 AND sd.det_articolid <> '999999'";
		    $sp = DboService_det::finder()->findAllBySql($select);
		    
		    if(count($sp) == 0){
		        //echo "nu are produse";
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = "Nici un produs adaugat in aceasta fisa!";
		        return json_encode($this->response);
		    }
		    
		    $sql_dep = "select cv.catID, cv.categoryID FROM category_value cv
                        LEFT JOIN category c ON c.categoryID = cv.categoryID AND c.categoryName = 'depozite'
                        WHERE obs = '" . $cp->angajatid . "'";
		    if($cp->angajatid) $dep = DboCategory_value::finder('catID')->findBySql($sql_dep);  
		    $depozit = $dep->catID;
		    
		    // adaug antetul miscarii si o inchid
		    DboMiscari::strictFields(false);
		    $ms = new DboMiscari();
		    
		    $ms->tip = "ME";
		    $ms->tip_id = $cp->mentenanta_id;
		    $ms->partener = $cp->clientid;
		    $ms->data = $cp->data_service;
		    $ms->data_livrare = $cp->data_service;
		    $ms->angajat_in = $cp->angajatid;
		    $ms->angajat_out = $cp->angajatid;
		    $ms->status = 1;
		    $ms->save();
		    $miscari_id = $ms->miscari_id;
		    
		    
		    DboMiscari_det::strictFields(false);
		    //$m = new DboMiscari_det();
		    foreach($sp as $p){
		        $m = new DboMiscari_det();
		        $m->miscari_id = $miscari_id;
		        $m->det_id = $p->det_serviceid;
		        $m->articolid = $p->det_articolid;
		        $m->ext_articolid = $p->det_ext_articolid;
		        $m->denumire = stripslashes($p->denumire);
		        $m->serie = strtoupper($p->det_serie);
		        $m->serie_pv = '';
		        $m->comandat = $p->det_cant;
		        //$m->comanda = $p->cant;
		        //$m->garantial = $p->garantial;
		        //$m->claimid = $p->claimid;
		        $m->art_sn_id = '';//$p->art_sn_id;
		        $m->pret = $p->det_pret;
		        $m->pretEuro = $p->det_pretEuro;
		        $m->intrat = 0;
		        $m->iesit = $p->det_cant;
		        $m->depozit = $depozit;
		        $m->observatii = cleanText($p->det_observatii);
		        $m->save();
		        
		        //adaug miscare_det_id in comenzi_det
		        $sql_com = "UPDATE service_det SET miscari_det_id = '".$m->miscari_det_id."' WHERE det_serviceid = '" . $p->det_serviceid . "'";
		        $sp = DboService_det::finder()->findBySql($sql_com);
		    }			    
		    
		}
		
}
		
	class CustomUploadHandlerFisa extends UploadHandler {
		 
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
				
				$lucrareid = ($pagina->getPost("serviceid") > 0) ? $pagina->getPost("serviceid") : $pagina->getPost("solicitareid");
				$tip = ($pagina->getPost("serviceid") > 0) ? "fise_service" : "solicitare";
	
				DboImage::strictFields(false);
				$img = new DboImage;
				$img->clientid = $pagina->getPost("clientid");
				$img->lucrareid = $lucrareid;//$pagina->getPost("serviceid");
				$img->type = $tip;
				$img->image_date = datefmt($pagina->getPost("image_date"), "Y-m-d");
				$img->image_name = $name;
				$img->image_type = pathinfo($name, PATHINFO_EXTENSION);//$type;
				$img->image_tags = $pagina->getPost("image_tags");
				$img->image_path =  $this->get_download_url($file->name);
				$img->image_thumb = $this->options['upload_url'] . 'thumbnail/' . $file->name;
				$img->save();
			}
			return json_encode($file);
		}
	
	}
	
	class CustomUploadHandlerDoc extends UploadHandler {
	    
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
	            if ($pagina->getPost("image_id")){
	                $img = DboImage::finder()->findByimage_id($pagina->getPost("image_id"));
	            }
	            else {
	                $img = new DboImage;
	            }	            
	            
	            $img->type = "library";
	            $img->image_date = date('Y-m-d');
	            $img->image_name = $name;
	            $img->image_type = pathinfo($name, PATHINFO_EXTENSION);//$type;
	            $img->image_tags = $pagina->getPost("type");
	            $img->image_desc = $pagina->getPost("observatii");
	            $img->image_path =  $this->get_download_url($file->name);
	            $img->image_thumb = $this->options['upload_url'] . 'thumbnail/' . $file->name;
	            $img->save();
	            
	            $img_id = $img->image_id;
	            
	            if ($pagina->getPost("docs_id")){
	                $doc = DboDocs::finder()->findBydocs_id($pagina->getPost("docs_id"));
	            }
	            else {
	                $doc = new DboDocs;
	            }	
	            $doc->type = $pagina->getPost("type");
	            $doc->furnizorid = $pagina->getPost("furnizorid");
	            $doc->observatii = $pagina->getPost("observatii");
	            $doc->url = $pagina->getPost("url");
	            $doc->image_id = $img_id;
	            $doc->save();
	            
	            
	        }
	        return json_encode($file);
	    }
	    
	}