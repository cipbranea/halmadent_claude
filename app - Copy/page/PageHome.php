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
		$sort_ids = ( count($sort) > 0 ) ? stripslashes($sort->set_option) : '';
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
		
		//$this->PairInventar();
		
		//$this->replaceArticolid('11841', '3340');
		
		//$this->findArticol('2346');
		
	    //$this->deleteArticoleFizic();
	}
	
	
	public function PairInventar(){
	    
	    DboAudit::strictFields(true);
	    $ids = DboAudit::finder()->findAllBySql("SELECT * FROM audit WHERE tabel = 'inventar' AND query LIKE '%INSERT INTO inventar%'" );
	    
	    //echo (count($ids));
	    //print_r($ids);
	    $i = 0;
	    foreach($ids as $id){
	        
	        $query = $this->getContents($id->query, '(', ')');
	        $data = explode(', ', str_replace('', ' ', $query[1]));
	        //print_r($data);
	        $articolid = str_replace('', ' ', $data[0]);//$data[0];
	        $depozit_i = isset($data[2]) ? str_replace("'", "", $data[2]) : '';
	        $cant_i = isset($data[3]) ? str_replace("'", "", $data[3]) : '';
	        //echo $id->auditid;
	        //print_r($data[0]);

	        if ($articolid){
    	        $sql = "SELECT * FROM audit WHERE tabel = 'inventar' AND query LIKE '%UPDATE inventar SET  articolid = '".$articolid."'%'";
    	        $upd = DboArticole::finder()->findAllBySql($sql);
    	        //echo $sql;
    	        
    	        if(count($upd) > 0){
    	            //echo $i . ') INSERT: ' . $data[1] . ', depozit: '.$depozit_i.', cant: '.$cant_i.', articol: '.$articolid.'<br>';
    	            
    	            foreach($upd as $up){
    	                $date = $up->date;
    	                $update = explode(', ', $up->query);
    	                //print_r($update);
    	                $cant = $this->getContents($update[3], "'", "'");
    	                $depozit = $this->getContents($update[2], "'", "'");
    	                
    	                //echo $depozit_i . " - " . $depozit[0];
    	                $data = array();
    	                if($depozit_i != $depozit[0]){
    	                    echo $i . ') INSERT: ' . $date[1] . ', depozit: '.$depozit_i.', cant: '.$cant_i.', articol: '.$articolid.'<br>';
    	                    //echo 'update ' . $depozit;
    	                    //print_r($depozit);
    	                    $data[] = array (
    	                        'data' => $up->date,	
    	                        'depozit' => $depozit[0],
    	                        'cant' => $cant[0],
    	                        'userid' => $up->userid,
    	                    );
    	                    //print_r($update);
    	                    print_r($data);
    	                    echo '<br>';
    	                    
    	                    $i++;
    	                }
    	            }
    	            //echo $data .', user: ' . $up->userid . ',';
                    
    	        }
	        }
	        
	        
	    }
	    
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

		$sql = 'SELECT IFNULL(CONCAT((SELECT catName from category_value where a.parent = catID), "/", a.catName), a.catName) AS denumire, a.catID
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
			//echo "2";
			//$sql = "SELECT COUNT(*) AS cnt FROM fisapacient WHERE DATE_FORMAT(data_exec,'%Y-%m-%d') = CURDATE() GROUP BY pacientid";
			//$pTotal = DboCurs::finder()->findBySql($sql);
			$curs = DboCurs::finder(array('euro','dolar'))->find("DATE_FORMAT(data_curs,'%Y-%m-%d') = CURDATE()");
				
			if ($curs){
				$euro = $curs->euro;
				$dolar = $curs->dolar;
			}
			else{
				$euro = curs("EUR");
				$dolar = curs("USD");
				if ($euro == 0 && $dolar == 0){
					// nu s-a preluat cursul
					$curs = DboCurs::finder(array('euro','dolar'))->find("1=1 ORDER BY data_curs DESC LIMIT 1");
					$euro = $curs->euro;
					$dolar = $curs->dolar;
				}
				else {
					$sql = sprintf("INSERT INTO curs (data_curs, euro, dolar) VALUES ('%s', '%s', '%s')", date("Y-m-d H:i:s"), $euro, $dolar);
					$curs = DboCurs::finder()->findBySql($sql);
				}
			}
		
			$gb = new RepGlobal();
			$gb->CursEuro = $euro;
			$gb->CursUSD = $dolar;
			$gb->save();
				
			//echo $euro;
		}
	}
	
	
	protected function testSaga(){
		
		$saga = new Saga(SAGA_HOST1);
		$sql = "SELECT * FROM alarme WHERE anulata = 1 ORDER BY TERMEN DESC ROWS 10";
		$p1 = $saga->getSaga($sql,false);
		
		$saga = new Saga(SAGA_HOST2);
		$sql = "SELECT * FROM alarme WHERE anulata = 1 ORDER BY TERMEN DESC ROWS 10";
		$p2 = $saga->getSaga($sql,false);
		
		print_r((array)$p2);
		
		$p_tot = array_merge((array)$p1, (array)$p2);		
		if( count($p_tot) > 0 ){
			foreach($p_tot as $p){		
				echo "<p>". $p->id."<b>". $p->text."</b></p>";
				echo $p->termen . "<br/><br/>";
			}
		};
		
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

