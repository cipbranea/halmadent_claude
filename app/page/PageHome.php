<?php

/**
 * page home. the main page
 */
class PageHome extends PageBase implements PageModel{
	
	
	public $pname = 'home';
	
	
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
		require_once APP_PATH . 'update.php';	
		$seg = $this->registry->getSetting('segments');
		$index = 0;
		$connId = 0;
		if(isset($seg[1])){
			$seg[1] = str_replace(SEO_EXT, "", $seg[1]);
			$index = getIndexBySegment("home", $seg[1]);
		}
		if($index==1){
			$connId = isset($seg[2]) ? $seg[2] : 0;
		}else if($index==2){
			$this->accessMode = "Nu aveti access catre acea pagina.";
		}
		
		DboAngajati::strictFields(true);
		$sort = DboSetari::finder()->findByset_name('sort_angajati');
		$sort_ids = ( count(array($sort)) > 0 ) ? stripslashes($sort->set_option) : '';
		$select = "SELECT angajatid, nume FROM angajati WHERE isActive=1";
		if ($sort_ids <> '') $select .= "  ORDER BY FIELD(angajatid, " . rtrim($sort_ids, ",") . ")";
		$an = DboAngajati::finder(array('angajatid','nume'))->findAllBySql($select);
		$angajati = array();
		if(!empty($an)){
			foreach ($an as $prms){
				$angajati[] = array(
						'angajatid' => $prms->angajatid,
						'nume' => $prms->nume,
				);
			}
		}		
		$pr = new RepUser();
		$pr->Users = json_encode($angajati);
		$pr->save();		
		

		parent::pageData();	
		$this->securityRedirect('login');
		
		//$this->testSAGA();
		//$this->ChangeDbtoUtf();
		$this->getCurs();
		$this->getDepozite();	
		
		//$this->importExcel();
		
		//$this->importExcel('C:\temp\dentech.xls', 'articole', 'articolid', 'stoc_rec');
		
		
		//$this->replaceArticolid('11841', '3340');
		
		//$this->findArticol('2346');
		
	    //$this->deleteArticoleFizic();
	    
		//echo phpinfo();
	}
	
	
	
	protected function importExcel(){
	    
	    ini_set('memory_limit', '2048M');
	    
	    $uploaded_file = $this->getPost("uploaded_file");
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    //$file_xls = APP_PATH . 'uploads\faro.xlsx'; //pentru imagini extensia xls
	    //$file_xls = APP_PATH . 'uploads\' . $uploaded_file; //pentru imagini extensia xls
	    
	    $file_xls = APP_PATH . 'uploads\articole.xlsx'; //pentru imagini extensia xls
	    
	    //echo $file_xls;
	    DboListe_pret::strictFields(true);
	    
	    if ($file_xls) {
	        
	        // Get our import file extension
	        //$extension = strtolower(array_pop(explode('.', $file_xls)));
	        $tmp = explode('.', $file_xls);
	        $extension = strtolower(end($tmp));
	        
	        // Store our content array
	        $data = array();
	        
	        if ($extension == 'xls' || $extension == 'xlsx') {
	            
	            // Create a new Excel instance
	            
	            if ($extension == 'xlsx') {
	                //$objReader = PHPExcel_IOFactory::createReader('Excel2007');
	            } else {
	                //$objReader = PHPExcel_IOFactory::createReader('Excel5');
	            }
	            
	            $objReader = PHPExcel_IOFactory::createReader('Excel2007');
	            
	            $objReader->setReadDataOnly(false);
	            $objPHPExcel = $objReader->load($file_xls);
	            $objWorksheet = $objPHPExcel->getActiveSheet();
	            
	            //echo $objWorksheet;
	            
	            // Check for the columns and column titles
	            /*
	             if($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(0, 1)->getValue() != 'Post Title' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(1, 1)->getValue() != 'Content' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(2, 1)->getValue() != 'Link' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(3, 1)->getValue() != 'Link Title' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(4, 1)->getValue() != 'Link Description' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(5, 1)->getValue() != 'Image'){
	             echo json_encode(array('response'=>'fail', 'reason'=>'column_error'));
	             exit;
	             }
	             */
	            
	            // Get the total number of rows in the spreadsheet
	            $rows = $objWorksheet->getHighestRow();
	            //echo $rows;
	            
	            // Check that each row contains all the required data
	            $row_errors = 0;
	            $row = 1;
	            // skip the first row if it has our column names

	            // Loop through all the rows (line items)
	            $row = 1;
	            $i = 10435;
	            // skip the first row if it has our column names
	            for (((($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(0, $row)->getValue()) == 'cod') ? $row = 2 :  $row = 1); $row <= $rows; ++$row) {
	                //for ($row = 2; $row <= $rows; ++$row) {
	                //for ($row = 1; $row <= 10; ++$row) {
	                
	                    if(trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(2, $row)->getValue()) == ''){
	                        $i++;
	                    }
	                    
	                    
	                    // Sanitize all our & add them to the accounts array
	                    $cod_saga = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(0, $row)->getValue());
	                    $denumire_new = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(1, $row)->getValue());
	                    $cod_bare = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(2, $row)->getValue());	 
	                    
	                    $i++;
	                    
	                    //insert in db

	                    $saga = new Saga(SAGA_HOST2);
	                    //$sql = "SELECT * FROM  WHERE anulata = 1 ORDER BY TERMEN DESC ROWS 10";
	                    //$sql = "UPDATE articole SET cod_bare = '' WHERE cod = '" . $cod_saga . "'";
	                    $sql = "SELECT UM, DEN_TIP, TIP FROM articole WHERE cod = '" . $cod_saga . "'";
	                    $p1 = $saga->getSaga($sql, false);
	                    
	                    foreach ($p1 as $p){
	                       $denumire = $denumire_new;
	                       $um = $p->um;
	                       $den_tip = $p->den_tip;
	                       $tip = $p->tip;
	                    }
	                    
	                    $sql = "UPDATE articole SET cod_bare = '0' WHERE cod = '" . $cod_saga . "'";
	                    $p2 = $saga->getSaga($sql, false);
	                    
	                    $sql = "INSERT INTO articole (cod, denumire, um, den_tip, tip, cod_bare) 
                                VALUES ('000" . $i ."', '" . $denumire . "', '" . $um . "', '" . $den_tip . "', '" . $tip . "', '" . $cod_bare . "')";
	                    $p3 = $saga->getSaga($sql, false);
	                    
	                    echo $sql . ";<br>";
	                    	                    
	                    //echo $i . " - " . $denumire . "<br>";
	                    //$p_tot = array_merge((array)$p1, (array)$p2);
	                    /*
	                    if( count($p1) > 0 ){
	                        foreach($p1 as $p){
	                            echo "<p>". $p->id."<b>". $p->text."</b></p>";
	                            echo $p->termen . "<br/><br/>";
	                        }
	                    };
	                    */
	                   
	                    
	                }
	                
	                
	                // if not proper file type throw an error
	            } else {
	                echo json_encode(array('response'=>'fail', 'reason'=>'invalid_type'));
	                exit;
	            }

	            
	            
	            $this->response['err'] = FALSE;
	            $this->response['msg'] = "Au fost procesate " . $i . " inregistrari.";
	            return json_encode($this->response);
	        }
	        
	    }
	
	
	protected function testSaga(){
	    
	    $saga = new Saga(SAGA_HOST1);
	    $sql = "SELECT * FROM alarme WHERE anulata = 1 ORDER BY TERMEN DESC ROWS 10";
	    $p1 = $saga->getSaga($sql,false);	   
	    
	    //$p_tot = array_merge((array)$p1, (array)$p2);
	    if( count($p1) > 0 ){
	        foreach($p1 as $p){
	            echo "<p>". $p->id."<b>". $p->text."</b></p>";
	            echo $p->termen . "<br/><br/>";
	        }
	    };
	    
	}
	
	
	public function getContents($str, $startDelimiter, $endDelimiter) {
	    $contents = array();
	    $startDelimiterLength = strlen($startDelimiter);
	    $endDelimiterLength = strlen($endDelimiter);
	    $startFrom = $contentStart = $contentEnd = 0;
	    while (false !== ($contentStart = strpos($str, $startDelimiter, $startFrom))) {
	        $contentStart += $startDelimiterLength;
	        $contentEnd = strpos($str, $endDelimiter, $contentStart);
	        if (false === $contentEnd) {
	            break;
	        }
	        $contents[] = substr($str, $contentStart, $contentEnd - $contentStart);
	        $startFrom = $contentEnd + $endDelimiterLength;
	    }
	    
	    return $contents;
	}
	
	
	public function deleteArticoleFizic(){
	    
	    
	    DboArticole::strictFields(true);
	    $ids = DboArticole::finder()->findAllBySql("SELECT * FROM articole WHERE isActive=0");

	    DboComenzi::strictFields(true);
	    
	    foreach($ids as $id){
	        
	        $isUsed = $this->isUsedArticol($id->articolid);
	        if ($isUsed['count'] > 0){
	            echo "articolid " . $id->articolid . ";";
	            print_r($isUsed['result']);
	        }
	        else{
	            //$del = DboComenzi::finder()->findBySql("UPDATE articole SET isActive=0 WHERE articolid = '".$id->articolid."'");
	        }
	        
	    }
	}
	
	
		
	
	
		
	public function getDepozite(){
		
	    DboArticole::strictFields(true);

		$sql = 'SELECT IFNULL(CONCAT((SELECT catName from category_value where a.parent = catID), "/", a.catName), a.catName) AS denumire, a.catID, a.parent
				FROM category_value a, category b
				WHERE b.categoryID = a.categoryID AND b.categoryName = "depozite" AND a.isActive = 1
				ORDER BY catID ASC';
		//echo $sql;
		$an = DboArticole::finder()->findAllBySql($sql);

		$gb = new RepGest();
		$gb->Depozite = $an;
		$gb->save();
	}
	
	protected function ChangeDbtoUtf(){
		
		$charset = "utf8";
		$collation = "utf8_general_ci";		
		
		//disable foreign keycheck
		$db1 = DboCurs::finder()->findBySql("SET foreign_key_checks = 0");
		
		$db_sql = "SELECT * FROM information_schema.TABLES WHERE table_schema = '".DB_NAME."' AND table_collation != '".$charset."'";
		$db = DboCurs::finder()->findAllBySql($db_sql);		
	
		$ch_sql = "";
		
		if( count($db) > 0 ){
			foreach($db as $p){
				$ch_sql = "ALTER TABLE " . $p->TABLE_NAME . " CONVERT TO CHARACTER SET ".$charset." COLLATE ".$collation.";";				
				$db_tab = DboAchit::finder()->findBySql($ch_sql);
			}
		};
		
		
		/* for COLUMNS */
		$db_sql1 = "SELECT DEFAULT_COLLATION_NAME FROM information_schema.SCHEMATA S WHERE schema_name = '".DB_NAME."' AND DEFAULT_COLLATION_NAME != '".$collation."'";
		$db_sql = "SELECT * FROM information_schema.COLUMNS WHERE table_schema = '".DB_NAME."' AND collation_name != '".$collation."';";
		$db = DboCurs::finder()->findAllBySql($db_sql);
		
		//ALTER TABLE `halmadent`.`contracte` CHARACTER SET utf8 COLLATE utf8_general_ci;
		//ALTER TABLE `halmadent`.`contracte` MODIFY COLUMN `nrcontract` VARCHAR(45) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT NULL, DROP PRIMARY KEY;
		
		//print_r(json_encode($db));

		$ch_sql = "";
		
		if( count($db) > 0 ){
			foreach($db as $p){
				$ch_sql .= "ALTER TABLE " . $p->TABLE_NAME . " MODIFY COLUMN ".$p->COLUMN_NAME." CHARACTER SET ".$charset." COLLATE = ".$collation.";";
				//echo "<p>". $p->id."<b>". $p->text."</b></p>";
				//echo $p->termen . "<br/><br/>";
				//$db = DboAchit::finder()->findAllBySql($ch_sql);
			}
		};
		/*  end for columns */
		//echo $ch_sql;
		//$db = DboAchit::finder()->findAllBySql($ch_sql);
		
		//print_r(json_encode($db));
		
		$db1 = DboCurs::finder()->findBySql("SET foreign_key_checks = 1");
	}
	
	
	protected function getCurs(){
	    //curs valutar
	    if ($this->getRep('global','cursEuro')!=''){
	        //echo "1";
	        echo $this->getRep('global','cursEuro');
	        echo $this->getRep('global','cursUSD');
	    }
	    else{
	        $curs = DboCurs::finder(array('euro','dolar','DATE_FORMAT(data_curs,"%d.%m.%Y") AS datacurs'))->find("DATE_FORMAT(data_curs,'%Y-%m-%d') = CURDATE() ORDER BY data_curs DESC LIMIT 1");
	        //print_r($curs);
	        //if ($curs){
	            $euro = $curs->euro;
	            $dolar = $curs->dolar;
	            $datacurs = $curs->datacurs;
	        /*    
	        }
	        else{
	            echo '<script language="javascript">'; 
	            echo 'alert("Cursul valutar nu este preluat !")'; 
	            echo '</script>';
	        }
	        */
	        
	        $gb = new RepGlobal();
	        $gb->CursEuro = $euro;
	        $gb->CursUSD = $dolar;
	        $gb->DataCurs = $datacurs;
	        $gb->save();
	        
	        //echo $euro;
	    }
	}
	
	protected function getCursBNR(){
		//curs valutar
		if ($this->getRep('global','cursEuro')!=''){
			//echo "1";
			echo $this->getRep('global','cursEuro');
			echo $this->getRep('global','cursUSD');
		}
		else{
			//echo "2";
			//$sql = "SELECT COUNT(*) AS cnt FROM fisapacient WHERE DATE_FORMAT(data_exec,'%Y-%m-%d') = CURDATE() GROUP BY pacientid";
			//$pTotal = DboCurs::finder()->findBySql($sql);
			$curs = DboCurs::finder(array('euro','dolar','DATE_FORMAT(data_curs,"%d.%m.%Y") AS datacurs'))->find("DATE_FORMAT(data_curs,'%Y-%m-%d') = CURDATE() ORDER BY data_curs DESC LIMIT 1");
				
			if ($curs){
				$euro = $curs->euro;
				$dolar = $curs->dolar;
				$datacurs = $curs->datacurs;
			}
			else{
				$euro = curs("EUR");
				$dolar = curs("USD");
				if ($euro == 0 && $dolar == 0){
					// nu s-a preluat cursul
				    $curs = DboCurs::finder(array('euro','dolar','DATE_FORMAT(data_curs,"%d.%m.%Y") AS datacurs'))->find("1=1 ORDER BY data_curs DESC LIMIT 1");
					$euro = $curs->euro;
					$dolar = $curs->dolar;
					$datacurs = $curs->datacurs;
				}
				else {
					$sql = sprintf("INSERT INTO curs (data_curs, euro, dolar) VALUES ('%s', '%s', '%s')", date("Y-m-d H:i:s"), $euro, $dolar);
					$curs = DboCurs::finder()->findBySql($sql);
				}
			}
		
			$gb = new RepGlobal();
			$gb->CursEuro = $euro;
			$gb->CursUSD = $dolar;
			$gb->DataCurs = $datacurs;
			$gb->save();
				
			//echo $euro;
		}
	}
		
	
	protected function getActivity(){
		
		$acces = $this->getRep('user','Acces');
		
		if ($acces == 0 || $acces == 3) {				//$acces == 0 || $acces == 3
			DboFisapacient::strictFields(true);
			$sql = "SELECT COUNT(*) AS cnt FROM fisapacient WHERE DATE_FORMAT(data_exec,'%Y-%m-%d') = CURDATE() GROUP BY pacientid";
			$pTotal = DboFisapacient::finder()->findAllBySql($sql);
			$today_patient = count($pTotal);
			$today_treat = 0;
			if (count($pTotal) > 0 ){
				for ($i = 0; $i < count($pTotal); $i++) {
					$today_treat += $pTotal[$i]->cnt;
				}
			}
			
			DboFisapacient::strictFields(true);
			$sql = "SELECT SUM(deplata) AS cnt FROM fisapacient WHERE DATE_FORMAT(data_exec,'%Y-%m-%d') = CURDATE()";
			$pTotal = DboFisapacient::finder()->findBySql($sql);
			$today_treat_val = ($pTotal->cnt) ? $pTotal->cnt : 0;
			
			DboChitante::strictFields(true);
			$sql = "SELECT SUM(incasat) AS cnt FROM chitante WHERE DATE_FORMAT(datachit,'%Y-%m-%d') = CURDATE()";
			$pTotal = DboChitante::finder()->findBySql($sql);
			$today_cash = ($pTotal->cnt) ? $pTotal->cnt : 0;
			
			
			//$sql = "SELECT (sum(f.deplata) - (SELECT SUM(incasat) FROM chitante)) AS cnt FROM fisapacient f LEFT JOIN pacienti p ON f.pacientid = p.pacientid WHERE p.isActive = 1;";
			/*$sql = "SELECT (sum(f.deplata) - (SELECT SUM(incasat) FROM chitante)) AS cnt FROM fisapacient f, pacienti p WHERE f.pacientid = p.pacientid AND p.isActive = 1;";
			$pTotal = DboFisapacient::finder()->findBySql($sql);
			$total_debt = $pTotal->cnt;*/
	
			DboFisapacient::strictFields(true);
			
			$sql = "SELECT pacienti.pacientid AS pacientid,";
			$sql .= "(SELECT SUM(chitante.incasat) from chitante WHERE chitante.partener = pacienti.pacientid GROUP BY pacienti.pacientid) AS totalachitat, ";
			$sql .=	"SUM(fisapacient.deplata) AS totaldeplata ";		
			$sql .=	"From fisapacient, pacienti WHERE fisapacient.pacientid = pacienti.pacientid AND pacienti.isActive = 1 GROUP BY fisapacient.pacientid";
			//$p = DboFisapacient::finder()->findAllBySql($sql);

			$sql = "SELECT SUM(stat_deplata) - SUM(stat_achitat) AS restanta FROM pacienti_stat";
			$p = DboPacienti_stat::finder()->findBySql($sql);
			$restanta = $p->restanta;
			
			
			/*$restanta = 0;	
			if (count($p) > 0) {		
				for($i=0; $i<count($p); $i++){
					$restanta = $restanta + $p[$i]->totalachitat - $p[$i]->totaldeplata;
				}		
			}*/					
			
			$this->response['today_patient'] = $today_patient;
			$this->response['today_treat'] = $today_treat;
			$this->response['today_treat_val'] = number_format($today_treat_val,2);
			$this->response['today_cash'] = number_format($today_cash,2);
			$this->response['total_debt'] = number_format($restanta,2);
		}
		else {
			$this->response['today_patient'] = "-";
			$this->response['today_treat'] = "-";
			$this->response['today_cash'] = "-";
			$this->response['total_debt'] = "-";
		}

        return json_encode($this->response);
	}
	
	
	protected function loadTopRecall(){
		/*
		if ($this->getRep('global','TopAlerts')){
			$alerts = unserialize($this->getRep('global','TopAlerts'));
			
			$topRecall = $alerts['topRecall'];
			$count_topRecall = $alerts['count_topRecall'];
			$topOrder = $alerts['topOrder'];
			$count_topOrder = $alerts['count_topOrder'];
			$topService = $alerts['topService'];
			$count_topService = $alerts['count_topService'];
		}
		else {
		*/		
			DboEvents_recall::strictFields(true);
			$sql = "SELECT * FROM ( ";
			if ($this->getRep('user','Acces') < 2) {
				$sql .= "SELECT 0 AS recallId, 0 AS recallUser, 0 AS clientid, c.nume AS client, ct.end_contract AS recallStart, '' AS recallType, CONCAT('incetare contract ', ct.nrcontract, ' / ', CAST(DATE_FORMAT(ct.data_contract, '%d.%m.%Y') AS CHAR(10)) ) AS recallObs FROM contracte ct LEFT JOIN clienti c ON ct.clientid = c.clientid WHERE end_contract BETWEEN CURDATE() AND DATE(DATE_ADD(NOW(),INTERVAL 45 DAY)) AND ct.isActive = 1";
				$sql .= " UNION ALL ";
				$sql .= "SELECT 0 AS recallId, 0 AS recallUser, 0 AS clientid, c.nume AS client, ct.data_garantie AS recallStart, '' AS recallType, CONCAT('incetare garantie ', ct.nrcontract, ' / ', CAST(DATE_FORMAT(ct.data_contract, '%d.%m.%Y') AS CHAR(10)) ) AS recallObs FROM contracte ct LEFT JOIN clienti c ON ct.clientid = c.clientid WHERE data_garantie BETWEEN CURDATE() AND DATE(DATE_ADD(NOW(), INTERVAL 45 DAY)) AND ct.isActive = 1";
				$sql .= " UNION ALL ";
			}		
			$sql .= "SELECT recallId, recallUser, 0 AS clientid, recallTitle AS client, recallStart, recallType, recallObs FROM events_recall WHERE recallStart BETWEEN CURDATE() AND DATE(DATE_ADD(NOW(),INTERVAL 45 DAY)) AND (FIND_IN_SET(" . $this->getRep('user','UserID') . ", recallUser) OR recallBy = '" . $this->getRep('user','UserID') . "') AND isActive = 1";
			$sql .= ") a ORDER BY recallStart ASC";
			//echo $sql;
			$p = DboEvents_recall::finder()->findAllBySql($sql);
			$topRecall = "";
			$count_topRecall = "0";
			
			if (count($p) > 0) {
				$count_topRecall = count($p);		
				for($i=0; $i<count($p); $i++){					
					$topRecall .= '<li><a href="#"><span class="details">'. date('d.m.Y', strtotime($p[$i]->recallStart)) .' - ' . $p[$i]->client . '</span>';
					$topRecall .= '<br/>- ' . $p[$i]->recallObs . '</a><li/>';				
				}		
			}
			
			$options['topRecall'] = $topRecall;
			$options['count_topRecall'] = count($p);
			
			//comenzi materiale
			/*
			DboLucrari_det::strictFields(true);		
			$sql = "SELECT *, sum(cant) AS total FROM lucrari_det WHERE comanda = 1 AND isActive = 1 GROUP BY operatiuneid ";
			//echo $sql;
			$p = DboLucrari_det::finder()->findAllBySql($sql);
			$topOrder = "";
			$count_topOrder = "0";
	
			if (count($p) > 0) {
				$count_topOrder = count($p);			
				for($i=0; $i<count($p); $i++){					
					$topOrder .= '<li><a href="#"><span class="details">'. $p[$i]->denumire .'</span>';
					$topOrder .= '<br/>- ' . $p[$i]->total . ' ' . $p[$i]->um . ' x ' . $p[$i]->pret . '</a><li/>';
				}		
			}
			else {$rows = 0;}
			
			$options['topOrder'] = $topOrder;
			$options['count_topOrder'] = count($p);
			*/
			
			//alerte stoc minim
			DboArticole::strictFields(true);
			$sql = "SELECT ext_articolid, denumire, stoc_rec, (dif + stoc + stoc1) AS total FROM articole WHERE (dif + stoc + stoc1) < stoc_rec AND isActive = 1";
			//echo $sql;
			$p = DboArticole::finder()->findAllBySql($sql);
			$topOrder = "";
			$count_topOrder = "0";
			
			if (count($p) > 0) {
			    $count_topOrder = count($p);
			    for($i=0; $i<count($p); $i++){
			        $topOrder .= '<li><a href="#"><span class="details">'. $p[$i]->denumire .'</span>';
			        $topOrder .= '<br/>cod: '. $p[$i]->ext_articolid .', stoc: ' . $p[$i]->total . ', rec: '. $p[$i]->stoc_rec .' </a><li/>';
			    }
			}
			else {$rows = 0;}
			
			$options['topOrder'] = $topOrder;
			$options['count_topOrder'] = count($p);
			
			
			//alerte service
			DboService::strictFields(true);
			//$sql = "SELECT *, sum(cant) AS total FROM lucrari_det WHERE comanda = 1 AND isActive = 1 GROUP BY operatiuneid ";
			$sql = "SELECT DISTINCT(l.serviceid), l.*, l.serviceid AS serviceid, l.clientid AS clientid, c.nume AS nume, m.denumire AS echipament
			FROM service l
			LEFT JOIN clienti c ON l.clientid = c.clientid
			LEFT JOIN articole m ON l.articolid = m.articolid
			WHERE l.isActive = 1 AND data_send_client IS NULL";
			//WHERE l.isActive = 1 AND data_intrare < DATE(DATE_ADD(data_intrare, INTERVAL 10 DAY)) AND data_send_client IS NULL";
			//echo $sql;
			$p = DboService::finder()->findAllBySql($sql);
			$topService = "";
			$count_topService = "0";
			
			if (count($p) > 0) {
				$count_topService = count($p);
				for($i=0; $i<count($p); $i++){
					$topService .= '<li><a href="#"><span class="details">'. $p[$i]->nume .' - '. date('d.m.Y', strtotime($p[$i]->data_intrare)) . '</span>';
					$topService .= '<br/>'. $p[$i]->echipament .'</a><li/>';
				}
			}
			else {$rows = 0;}
			
			$options['topService'] = $topService;
			$options['count_topService'] = count($p);
			
			// save on global rep
			$gb = new RepGlobal();
			$gb->TopAlerts = serialize($options); 
			$gb->save();
			
		//}

		$this->response['err'] = FALSE;
		$this->response['topRecall'] = $topRecall;
		$this->response['count_topRecall'] = $count_topRecall;
		$this->response['topOrder'] = $topOrder;
		$this->response['count_topOrder'] = $count_topOrder;
		$this->response['topService'] = $topService;
		$this->response['count_topService'] = $count_topService;		
		return json_encode($this->response);
	}
	
	
	protected function checkUpdate() {
		?>
		<div class="columns" id="update_row">	
		<?php								
		$update = new AutoUpdate(true);
		
		$update->currentVersion = CURRENT_VERSION; //Must be an integer - you can't compare strings
		$update->updateUrl = UPDATE_URL;//'http://onservice.programstomatologie.ro/updates'; //Replace with your server update directory
		
		//Check for a new update
		$latest = $update->checkUpdate();
		
		//echo $latest;
		//echo $update->currentVersion;
		
		if ($latest !== false) {
			if ($latest > $update->currentVersion) {
				?>
				<div id="" class="message " style="opacity:1;position:relative;background-image:none;padding:0.5em;">
					<strong>Este disponibila o noua versiune: (<?php echo $update->latestVersionName; ?>)      </strong>
					<span class="pre_small" id="preloaderUpdateForm" style="float:right;"></span>
					<button type="button" id="update" class="">Actualizeaza</button>
					<!-- <p>dupa actualizare veti fi redirectionat catre pagina de autentificare</p> -->	
				</div>
				
				<?php 
			}
			else {
				echo "Aveti instalata ultima versiune.";
			}
		}
		else {
			echo $update->getLastError();
		}
		?>								
		
		</div>							
		
		<div class="columns">
			<div id="update_failed" class="message error" style="display:none;position:relative;">
				Operatiunea de actualizare a esuat. Vedeti <a href="<?php echo WEB_PATH ?>updatelog.txt" target="blank"><strong>AICI</strong></a> erorile aparute.
			</div>
		</div>
	<?php 
	}
	
	
	// autoupdate sistem
	
	protected function Update(){
		
		$update = new AutoUpdate(true);
		$err = true;
		$redirect = '';
		
		//maintenance(TRUE);
		
		if ($update->update()) {
			//$update_msg = "Update-ul a fost finalizat cu succes";			
			if($this->UpdateDB()){
				$update_msg = "Update-ul a fost finalizat cu succes";
				$err = false;
				$redirect = openPage('logout');
				unlink(APP_PATH . 'updatelog.txt');
			}
			else {
				$update_msg = "Update esuat!";
			}			
		}
		else {
			$update_msg = "Update esuat!";
		}
		
		//header("Location: " . openPage('logout'));
		//exit();
		
		$this->response['update_msg'] = $update_msg;	
		$this->response['redirect'] = $redirect;
		$this->response['err'] = $err;		
		return json_encode($this->response);
		
		//maintenance(FALSE);
	}
	
	
	public function UpdateDB() {		

		$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
		if (!$mysqli->connect_error){			
			$this->log("Database: " . DB_NAME);	
			// file version	
			$filename = 'update.sql';			
			
			if ($file = file_get_contents($filename)){
		        foreach(explode(";", $file) as $query){
		            $query = trim($query);
		            if (!empty($query) && $query != ";") {
		                //mysql_query($query);
		                $upd = $mysqli->query($query);
		                if ($mysqli->error) {
		                	$this->log("Query: " . $query . ", rezultat: " . $mysqli->error);
		                	//echo "Query: " . $query . ", rezultat: " . $mysqli->error . "<br/>";
		                	//return false;
		                }							 
		            }
		        }		        
		    }
		}

		//echo "Update baza de date terminat!";
		return true;
	}
	
	private function log($message){
		$log = fopen('.updatelog', 'a');			
		if ($log) {
			$message = date('<Y-m-d H:i:s>').$message."\n";
			fputs($log, $message);
			fclose($log);
		}
		else {
			die('Could not write log file!');
		}
	}
	
}

