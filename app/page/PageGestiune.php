<?php

/**
 * page patient. the main page
 */
class PageGestiune extends PageBase implements PageModel{


	public $pname = 'gestiune';
	
	
	public $permName = 'PERM_SAMPLE';


	public function getCss(){
		return array(
			'assets/bootstrap-select/css/bootstrap-select',
		    'assets/jquery-datatables-checkboxes/css/dataTables.checkboxes',
		    //'assets/datatables/dataTables.editor.min',
		    'assets/fancybox3/jquery.fancybox',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)			
		);
	}


	public function getJs(){
		return array(			
			'js/app',
			'js/forms',
			'js/sw2a',
			'assets/bootstrap-select/js/bootstrap-select',
			'assets/bootstrap-select/js/i18n/defaults-ro_RO',
		    'assets/upload-form/js/jquery.knob',
		    'assets/upload-form/js/jquery.ui.widget-custom',
		    'assets/upload-form/js/jquery.iframe-transport',
		    'assets/upload-form/js/jquery.fileupload',
		    'assets/fancybox3/jquery.fancybox',
			'assets/jquery-code-scanner',
		    'assets/jsbarcode/JsBarcode.all.min',
			'assets/datatables/datatables.treegrid',
		    //'assets/datatables/dataTables.editor.min',
		    'assets/jquery-datatables-checkboxes/js/dataTables.checkboxes.min',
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
		//$this->PageAccess();
		
		$s = $this->registry->get("segments");
		$seg = explode('.', $s[1]);
		$this->subpage = $seg[0];
		//print_r($seg);
		
		//$this->bulk_replace_articolid();
		
		//$this->updateStoc();
		//$this->updateArticole();
		
		//$this->importFurnizoriSaga();
		
		//$this->updateArticole_test();
		//$this->updateArticole_saga();
		
		//$this->syncArticoleSaga();
		//$this->replaceArticolid(1778,1777);
		
		//$this->DeleteUnusedArticle();
		
		//$this->stocSagaOnservice();
		//$this->corectieSoldInventar();
	}
	
	
	public function CleanUnusedArticol($articolid){	    
	    $isUsed = $this->isUsedArticol($articolid);
	    if ($isUsed['count'] == 0){
	        $del_sql = "UPDATE articole SET isActive = 0 WHERE articolid = '" . $articolid . "'";
	        $del = DboArticole::finder()->findBySql($del_sql);
	    }	    
	}
	
	public function DeleteUnusedArticle(){
	    
	    DboArticole::strictFields(true);
	    $sql = "SELECT articolid FROM articole WHERE isActive = 1 LIMIT 5000, 10000";
	    
	    $art = DboArticole::finder()->findAllBySql($sql);

	    if(count($art) > 0){
	        foreach($art as $p){
	            $isUsed = $this->isUsedArticol($p->articolid);
	            
	            if ($isUsed['count'] == 0){
	                $del_sql = "UPDATE articole SET isActive = 0 WHERE articolid = '" . $p->articolid . "'";
	                //$del = DboArticole::finder()->findBySql($del_sql);
	                printf("sters " . $p->articolid . "\n");
	            }
	        }
	    }	   
	    
	}
	
	
	public function isUsedArticol($articolid, $deleted = true){
	    
	    $find = "= '" . $articolid . "'";
	    $find_del = ($deleted) ? $find . " AND isActive = 1" : $find;
	    
	    //echo $deleted;
	    
	    DboAdrese::strictFields(true);
	    $sql = "SELECT 'art_det' AS tabel, art_det_id AS articolid FROM art_det WHERE art_det_parent ".$find." UNION ";
	    $sql .= "SELECT 'art_det' AS tabel, art_det_id AS articolid FROM art_det WHERE art_det_child ".$find." UNION ";
	    $sql .= "SELECT 'art_sn' AS tabel, art_sn_id AS articolid FROM art_sn WHERE art_sn_articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'art_sn' AS tabel, art_sn_id AS articolid FROM art_sn WHERE art_sn_parent_articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'comenzi_det' AS tabel, comandaid AS articolid FROM comenzi_det WHERE articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'comenzi_det' AS tabel, comandaid AS articolid FROM comenzi_det WHERE parent ".$find_del." UNION ";
	    $sql .= "SELECT 'com_fur_det' AS tabel, com_fur_det_id AS articolid FROM com_fur_det WHERE articolid ".$find_del." AND com_fur_id > 0 UNION ";
	    $sql .= "SELECT 'iesiri' AS tabel, iesireid AS articolid FROM iesiri WHERE articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'intrari_det' AS tabel, intrareid AS articolid FROM intrari_det WHERE articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'inventar' AS tabel, inv_id AS articolid FROM inventar WHERE articolid ".$find." UNION ";
	    $sql .= "SELECT 'miscari_det' AS tabel, miscari_id AS articolid FROM miscari_det WHERE articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'oferte_det' AS tabel, of_det_id AS articolid FROM oferte_det WHERE of_articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'service' AS tabel, serviceid AS articolid FROM service WHERE articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'service_claim' AS tabel, serviceid AS articolid FROM service_claim WHERE articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'service_det' AS tabel, serviceid AS articolid FROM service_det WHERE det_articolid ".$find_del." UNION ";
	    $sql .= "SELECT 'service_schimb' AS tabel, serviceid AS articolid FROM service_schimb WHERE articolid ".$find_del.";";// UNION ";
	    //$sql .= "SELECT 'stoc' AS tabel, stocid AS articolid FROM stoc WHERE articolid ".$find.";";// UNION ";
	    //$sql .= "SELECT 'articole' AS tabel, articolid AS articolid FROM articole WHERE articolid ".$find." AND isActive = 1;";
	    
	    //echo $sql;
	    
	    $res = DboAdrese::finder()->findAllBySql($sql);
	    
	    $response = (count($res) > 0) ? true : false;
	    $result = "";
	    if(count($res) > 0){
    	    foreach($res as $p){
    	        $result .= "tabela: " .$p->tabel.", id: " . $p->articolid . "\n"; 
    	    }
	    }	   
	    
	    $this->response['count'] = count($res);
	    $this->response['result'] = $result;
	    return $this->response;    
	}

	
	public function bulk_replace_articolid(){
	    
	    DboArticole::strictFields(true);
	    $art_sql = "SELECT cod_vechi, cod_nou FROM articole_deprocesat";
	    $art = DboArticole::finder()->findAllBySql($art_sql);
	    
	    foreach($art as $p){
	        //echo $p->cod_vechi;
	        $this->replaceArticolid($p->cod_nou, $p->cod_vechi);
	        echo $p->cod_vechi;
	    }
	    
	}
	
	public function replaceArticolid($articolid, $old_articolid){
	    
	    //dezactivez trigger inventar
	    DboInventar::strictFields(false);
	    //$a = DboInventar::finder()->findBySql('SET @emp_trigger = 0');
	    
	    $ids = explode(',', $old_articolid);
	    $count_ids = count($ids);	    
	    
        DboArticole::strictFields(true);
        $art_sql = "SELECT denumire, cod_ext, ext_articolid FROM articole WHERE articolid = '" . $articolid . "'";
        $art = DboArticole::finder()->findBySql($art_sql);
        $denumire = $art->denumire;
        $cod_ext = strtoupper($art->cod_ext);
        $ext_articolid = $art->ext_articolid;	     
	    
	    if($count_ids > 1){
	        $find = "IN(".$old_articolid.")";
	    }
	    else{
	        $find = "= '".$old_articolid."'";
	    }	    	    
	    
	    $sql = '';
	    $sql = "UPDATE art_det SET art_det_parent = '".$articolid."' WHERE art_det_parent ".$find.";";
	    $sql .= "UPDATE art_det SET art_det_child = '".$articolid."' WHERE art_det_child ".$find.";";
	    $sql .= "UPDATE art_sn SET art_sn_articolid = '".$articolid."' WHERE art_sn_articolid ".$find.";";
	    $sql .= "UPDATE art_sn SET art_sn_parent_articolid = '".$articolid."', art_sn_denumire = '".$denumire."' WHERE art_sn_parent_articolid ".$find.";";
	    $sql .= "UPDATE comenzi_det SET articolid = '".$articolid."', denumire = '".$denumire."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE comenzi_det SET parent = '".$articolid."' WHERE parent ".$find.";";
	    $sql .= "UPDATE com_fur_det SET articolid = '".$articolid."', denumire = '".$denumire."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE iesiri SET articolid = '".$articolid."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE intrari_det SET articolid = '".$articolid."', denumire = '".$denumire."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE inventar SET articolid = '".$articolid."', denumire = '".$denumire."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE miscari_det SET articolid = '".$articolid."', denumire = '".$denumire."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE oferte_det SET of_articolid = '".$articolid."', of_denumire = '".$denumire."' WHERE of_articolid ".$find.";";
	    $sql .= "UPDATE service SET articolid = '".$articolid."', denumire = '".$denumire."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE service_claim SET articolid = '".$articolid."', denumire = '".$denumire."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE service_det SET det_articolid = '".$articolid."' WHERE det_articolid ".$find.";";
	    $sql .= "UPDATE service_schimb SET articolid = '".$articolid."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE stoc SET articolid = '".$articolid."' WHERE articolid ".$find.";";
	    $sql .= "UPDATE articole SET parent = '".$articolid."' WHERE parent ".$find.";";
	    $sql .= "UPDATE articole SET isActive = '0' WHERE articolid ".$find.";";
	    
	    //echo $sql;
	    
	    $link  = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	    
	    /* execute multi query */
	    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	    if (!$mysqli->connect_error){	        

            foreach(explode(";", $sql) as $query){
                $query = trim($query);
                if (!empty($query) && $query != ";") {
                    //mysql_query($query);
                    $upd = $mysqli->query($query);
                    if ($mysqli->error) {
                        
                    }
                }
            }
	    }

	    mysqli_close( $link );	
	    
	    //reactivez triggerul de inventar_delete
	    //$a = DboInventar::finder()->findBySql('SET  = 1');
	}
	
	
	public function preChangeCode(){
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('old_articolid','new_articolid'));//
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    DboArticole::strictFields(true);	    
	    $sql = "SELECT articolid AS new_articolid, denumire AS new_denumire, ext_articolid AS new_saga FROM articole WHERE articolid = '".$this->getPost('new_articolid')."' AND isActive = 1";
	    $art_new = DboArticole::finder()->findBySql($sql);
	    
	    $sql = "SELECT articolid AS old_articolid, denumire AS old_denumire, ext_articolid AS old_saga FROM articole WHERE articolid = '".$this->getPost('old_articolid')."' AND isActive = 1";
	    $art_old = DboArticole::finder()->findBySql($sql);
	    
	    if($art_new){
            $new_articolid = $art_new->new_articolid;
            $new_denumire = $art_new->new_denumire;
            $new_saga = $art_new->new_saga;
            $message_new = "articol nou: articolid= ".$new_articolid.", denumire=".$new_denumire.", cod_saga=".$new_saga.";";
	    }
	    else{
            $this->response['err'] = TRUE;
            $this->response['msg'] = "Nu am gasit nici un produs cu articolid " . $this->getPost('new_articolid');
            return json_encode($this->response);
	    }
	    
	    if($art_old){
	        $old_articolid = $art_old->old_articolid;
	        $old_denumire = $art_old->old_denumire;
	        $old_saga = $art_old->old_saga;
	        $message_old = "articol vechi: articolid= ".$old_articolid.", denumire=".$old_denumire.", cod_saga=".$old_saga.";";
	    }
	    else{
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu am gasit nici un produs cu articolid " . $this->getPost('old_articolid');
	        return json_encode($this->response);
	    }
	    
	    //print_r($art_new);
	    //print_r($art_old);
	    
	    $this->response['err'] = FALSE;
	    if($message_new) $this->response['message_new'] = $message_new;
	    if($message_old) $this->response['message_old'] = $message_old;
	    //$this->response['message'] = "Inregistrare reusita !";
	    return json_encode($this->response);
	}
	
	
	public function changeCode(){
	    
	    $this->replaceArticolid($this->getPost('new_articolid'), $this->getPost('old_articolid'));
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = 'Inregistrare reusita!';
	    return json_encode($this->response);	
	    
	}
	
	
	public function updateArticole_test(){
	    
	    DboCurs::strictFields(true);
	    $sql = "SELECT * FROM articole_temp LIMIT 1000, 3000";
	    $db = DboCurs::finder()->findAllBySql($sql);
	    
	    if( count($db) > 0 ){
	        DboAdrese::strictFields(true);
	        foreach($db as $p){
	            //$words = explode(' ', $p->denumire); //hello-world-123
	            //$cod_ext = array_pop($words); // 123
	            //$denumire = implode(' ', $words); // hello-world
	            
	            //$ch_sql = "UPDATE articole_temp SET cod_ext = '" . $cod_ext . "', denumire = '" . $denumire . "' WHERE cod_saga = '" . $p->cod_saga . "'";
	            $ch_sql = "UPDATE articole_temp SET cod_ext = '" . trim($p->cod_ext) . "' WHERE cod_saga = '" . $p->cod_saga . "'";
	            $db_tab = DboAdrese::finder()->findBySql($ch_sql);
	        }
	    };
	}
	
	/*
	public function updateArticole_saga(){
	    //se adauga cod furnizor la sfarsitul denumirii in SAGA
	    DboCurs::strictFields(true);
	    $sql = "SELECT * FROM articole_temp";
	    $db = DboCurs::finder()->findAllBySql($sql);
	    
	    if( count($db) > 0 ){
	        $saga = new Saga(SAGA_HOST1);
	        foreach($db as $p){
	            $ch_sql = "UPDATE articole SET denumire = '" . $p->denumire . "' WHERE cod = '" . $p->cod_saga . "'";
	            $p1 = $saga->setSaga($ch_sql,false);
	        }
	    };
	}
	
	public function updateArticole_halma(){
	    
	    DboCurs::strictFields(true);
	    $sql = "SELECT * FROM articole_temp LIMIT 1000, 3000";
	    $db = DboCurs::finder()->findAllBySql($sql);
	    
	    if( count($db) > 0 ){
	        DboArticole::strictFields(true);
	        foreach($db as $p){
	            $ch_sql = "UPDATE articole SET denumire = '" . $p->cod_ext . " " . $p->denumire . "', cod_ext = '" . $p->cod_ext . "' WHERE ext_articolid = '" . $p->cod_saga . "'";
	            $db = DboArticole::finder()->findBySql($ch_sql);
	        }
	    };
	}
	*/
	
	//este functia care functioneaza la import
	protected function importArticoleSaga(){	
		
		//saga1
		DboArticole::strictFields(true);
		$sql1 = "SELECT MAX(CAST(ext_articolid AS UNSIGNED)) AS max_saga FROM articole WHERE ext_articolid LIKE '0%' AND isActive = 1";
		$fp1 = DboArticole::finder()->findBySql($sql1);
		//echo $fp1->max_saga . ";";
		$max_saga1 = $fp1->max_saga;
		$max_saga1 = str_pad($max_saga1, 8, '0', STR_PAD_LEFT);
		$sel_SAGA1 = "SELECT cod, denumire, um, text_supl FROM articole WHERE cod > '".$max_saga1."' AND cod < '10000000' AND den_tip = 'Marfuri' ORDER BY cod asc ";				
		$saga1 = new Saga(SAGA_HOST1);
		$sp1 = $saga1->getSaga($sel_SAGA1, false);
		
		$tot = count( (array)$sp1 );
		
		$a = new DboArticole();
		$lk = $a->link;
		
		if( count( (array)$sp1 ) > 0 ){
			$sql = '';
			$sql .= "INSERT INTO articole (ext_articolid, denumire, um, cod_ext) VALUES ";
			foreach($sp1 as $p){	
				$sql .= sprintf('("%s", "%s", "%s", "%s"), ', mysqli_real_escape_string($lk, $p->cod), mysqli_real_escape_string($lk, $p->denumire), mysqli_real_escape_string($lk, $p->um), mysqli_real_escape_string($lk, $p->text_supl));
			}
			$sql = rtrim($sql,", ") . ";";
			//$fp = DboArticole::finder()->findBySql($sql);
		};		
		
		
		// adaugat si pentru import din Distribution
		/*
		DboArticole::strictFields(true);
		$sql1 = "SELECT MAX(CAST(ext_articolid AS UNSIGNED)) AS max_saga FROM articole WHERE ext_articolid LIKE '5%' AND isActive = 1";
		$fp1 = DboArticole::finder()->findBySql($sql1);
		$max_saga1 = $fp1->max_saga + 1;
		*/

		$sel_SAGA2 = "SELECT cod, denumire, um, text_supl FROM articole WHERE cod >= '50000000' AND cod < '60000000' AND den_tip = 'Marfuri' ORDER BY cod asc ";
		$saga1 = new Saga(SAGA_DISTRIB);
		$sp1 = $saga1->getSaga($sel_SAGA2, false);
		
		//$tot_distrib = count( (array)$sp1 );
		
		$a = new DboArticole();
		$lk = $a->link;
		$tot_distrib = 0;
		
		if( count( (array)$sp1 ) > 0 ){
		    foreach ($sp1 as $p){
		        $sql_art = "SELECT articolid FROM articole WHERE ext_articolid = '" . $p->cod . "' AND isActive = 1";
		        $art = DboArticole::finder()->findBySql($sql_art);
		        
		        if( count( (array)$art ) == 0){
		            $sql = '';
		            $sql .= "INSERT INTO articole (ext_articolid, denumire, um, cod_ext) VALUES ";
		            $sql .= sprintf('("%s", "%s", "%s", "%s"), ', mysqli_real_escape_string($lk, $p->cod), mysqli_real_escape_string($lk, $p->denumire), mysqli_real_escape_string($lk, $p->um), mysqli_real_escape_string($lk, $p->text_supl));
		            $sql = rtrim($sql,", ") . ";";
		            $fp = DboArticole::finder()->findBySql($sql);
		            $tot_distrib += 1;
		        }
		        
		    }
		    
		    /*
		     //echo "are";
		     $sql_art = "SELECT articolid FROM articole WHERE ext_articolid = '" . $p->cod . "' AND isActive = 1";
		     $art = DboArticole::finder()->findBySql($sql_art);
		     
		     print_r($art);
		     echo $p->cod;
		     
		     if( count( (array)$art) == 0){
		     
		     $sql = '';
		     $sql .= "INSERT INTO articole (ext_articolid, denumire, um, cod_ext) VALUES ";
		     foreach($sp1 as $p){
		     $sql .= sprintf('("%s", "%s", "%s", "%s"), ', mysqli_real_escape_string($lk, $p->cod), mysqli_real_escape_string($lk, $p->denumire), mysqli_real_escape_string($lk, $p->um), mysqli_real_escape_string($lk, $p->text_supl));
		     }
		     $sql = rtrim($sql,", ") . ";";
		     $fp = DboArticole::finder()->findBySql($sql);
		     $tot_distrib += 1;
		     //echo $sql;
		     }
		     */
		};		
		
		/*
		$this->response['err'] = FALSE;
		$this->response['import_count'] = $tot + $tot_distrib;
		return json_encode($this->response);	
		*/
		return $tot + $tot_distrib;

	}
	
	
	protected function syncArticoleSaga(){
	    
	    // repune in articole denumirile schimbate in saga
	    
	    //saga1	  
	    /*
	    $sel_SAGA1 = "SELECT cod, denumire FROM articole WHERE den_tip = 'Marfuri' ORDER BY cod asc";// rows 6001 to 7000";
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($sel_SAGA1, false);

	    
	    $tot1 = count((array)$sp1);// + count((array)$sp2);
	    
	    $a = new DboArticole();
	    $lk = $a->link;
	    
	    if( count( (array)$sp1 ) > 1 ){
	        $sql = '';
	        foreach($sp1 as $p){	            
	            $sql = "UPDATE articole SET denumire = '" . mysqli_real_escape_string($lk, $p->denumire) . "' WHERE ext_articolid = '" . $p->cod . "'";
	            //$sql = "UPDATE articole SET ext_articolid = '" . $p->cod . "' WHERE denumire = '" . mysqli_real_escape_string($lk, $p->denumire) . "'";
	            $fp = DboArticole::finder()->findBySql($sql);
	        }	        
	    };	
	    */
	    
	    
	    $sel_SAGA1 = "SELECT cod, denumire FROM articole WHERE den_tip = 'Marfuri' ORDER BY cod asc";// rows 6001 to 7000";
	    $saga1 = new Saga(SAGA_DISTRIB);
	    $sp2 = $saga1->getSaga($sel_SAGA1, false);
	    //echo $max_saga1 . ";";
	    //print_r($sp1);
	    //echo $sel_SAGA1;
	    //echo "<br/>";
	    //$c_sp1 = count($sp1);
	    
	    $tot2 = count((array)$sp2);// + count((array)$sp2);
	    
	    $a = new DboArticole();
	    $lk = $a->link;
	    
	    if( count( (array)$sp2 ) > 1 ){
	        $sql = '';
	        foreach($sp2 as $p){
	            $sql = "UPDATE articole SET denumire = '" . mysqli_real_escape_string($lk, $p->denumire) . "' WHERE ext_articolid = '" . $p->cod . "'";
	            //$sql = "UPDATE articole SET ext_articolid = '" . $p->cod . "' WHERE denumire = '" . mysqli_real_escape_string($lk, $p->denumire) . "'";
	            $fp = DboArticole::finder()->findBySql($sql);
	        }
	        //$sql = rtrim($sql,", ") . ";";
	    };	    
	   	    
	    $this->response['err'] = FALSE;
	    $this->response['import_count'] = $tot1 + $tot2;
	    return json_encode($this->response);
	    
	}
	
	
	protected function syncFurnizoriArticole(){
	    
	    //pentru furnizori externi  
	    $sel_SAGA11 = "SELECT DISTINCT a.COD, a.DENUMIRE, i.COD AS extid, f.DENUMIRE
                        FROM ARTICOLE a LEFT JOIN INTRD_DET id ON a.COD = id.COD LEFT JOIN INTRD i ON id.ID_INTRARE = i.ID_INTRARE 
                        LEFT JOIN furnizori f ON i.COD = f.COD 
                        WHERE a.den_tip = 'Marfuri'
                        order by a.cod asc rows 1 to 200";
	    
	    //pentru furnizori interni
	    $sel_SAGA1 = "SELECT DISTINCT a.COD, a.DENUMIRE, i.COD AS extid, f.DENUMIRE
                        FROM ARTICOLE a LEFT JOIN INTR_DET id ON a.COD = id.COD LEFT JOIN INTRARI i ON id.ID_INTRARE = i.ID_INTRARE 
                        LEFT JOIN furnizori f ON i.COD = f.COD 
                        WHERE a.den_tip = 'Marfuri'
                        order by a.cod desc rows 1 to 100";
	    
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($sel_SAGA1, false);
	    //echo $max_saga1 . ";";
	    //print_r($sp1);
	    //echo $sel_SAGA1;
	    //echo "<br/>";

	    //print_r($sp1);
	    
	    $tot = count((array)$sp1);// + count((array)$sp2);
	    
	    $a = new DboArticole();
	    $lk = $a->link;
	    
	    if( count( (array)$sp1 ) > 1 ){	        
	        foreach($sp1 as $p){
	            $sql = '';
	            $extid = mysqli_real_escape_string($lk, $p->extid);
	            if($extid != ''){
	                DboFurnizori::strictFields(true);
	                $f = DboFurnizori::finder(array('furnizorid' => 'furnizorid'))->find("extID = '?'", $extid);
	                //echo $f->furnizorid;
	                $sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "' WHERE ext_articolid = '" . mysqli_real_escape_string($lk, $p->cod) . "' AND furnizorid = 0";
	                $fp = DboArticole::finder()->findBySql($sql);
	            }   
	        }
	    };

	    $this->response['err'] = FALSE;
	    $this->response['import_count'] = $tot;
	    return json_encode($this->response);
	    
	}
	
		
	protected function updateStoc_saga(){
	    
	    $sel_SAGA1 = "SELECT cod AS ext_articolid, stoc, denumire FROM articole WHERE den_tip = 'Marfuri'"; //first 500
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($sel_SAGA1, false);
	    
	    $sel_SAGA2 = "SELECT cod AS ext_articolid, stoc AS stoc1, denumire  FROM articole WHERE den_tip = 'Marfuri'";
	    $saga2 = new Saga(SAGA_HOST2);
	    $sp2 = $saga2->getSaga($sel_SAGA2, false);
	    
	    // Create connection
	    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	    
	    // Check connection
	    if ($conn->connect_error) {
	        die("Connection failed: " . $conn->connect_error);
	    }
	    
	    // prepare and bind
	    //$stmt = $conn->prepare("UPDATE articole SET stoc = ?, denumire = ? WHERE ext_articolid = ?");
	    //$stmt->bind_param("dss", $stoc, $denumire, $ext_articolid);
	    
	    // set parameters and execute
	    /*
	    $firstname = "John";
	    $lastname = "Doe";
	    $email = "john@example.com";
	    $stmt->execute();
	    */
	    
	    $sql = "";
	    foreach($sp1 as $p){
	        //$sql .= "UPDATE articole SET stoc = '".$p->stoc."', denumire = '".$p->denumire."' WHERE ext_articolid = '".$p->ext_articolid."';";
	        $sql .= sprintf("UPDATE articole SET stoc = '%s', denumire = '%s' WHERE ext_articolid = '%s';", $p->stoc, mysqli_real_escape_string($conn, $p->denumire), $p->ext_articolid);
	        //$stmt->bind_param("dss", $p->stoc, $p->denumire, $p->ext_articolid);
	        //$stmt->execute();
	    }
	    
	    /*
	    if ($stmt->errno) {
	        echo "FAILURE!!! " . $stmt->error;
	    }
	    else echo "Updated {$stmt->affected_rows} rows";
	    */	    
	    
	    foreach($sp2 as $p){
	        //$sql .= "UPDATE articole SET stoc1 = '".$p->stoc1."', denumire = '".$p->denumire."' WHERE ext_articolid = '".$p->ext_articolid."';";
	        $sql .= sprintf("UPDATE articole SET stoc1 = '%s' WHERE ext_articolid = '%s';", $p->stoc1, $p->ext_articolid);
	    }	    
	    
	    $mysqli  = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	    $query = mysqli_multi_query( $mysqli, $sql );// or die( mysqli_error( $mysqli ) );
	    mysqli_close( $mysqli );	    
	    
	    //echo $sql;
	}
	
	
	protected function stocSagaOnservice(){
	    
	    
	    
	    //golesc tabela articole_saga;
	    DboArticole::strictFields(true);
	    $sql = "TRUNCATE articole_saga";
	    $fp1 = DboArticole::finder()->findBySql($sql);
	    
	    $sel_SAGA1 = "SELECT a.cod, a.denumire, a.stoc FROM articole a 
                      LEFT JOIN intr_det i ON a.cod = i.cod 
                        WHERE den_tip = 'Marfuri' ORDER BY cod ASC ";
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($sel_SAGA1, false);

	    
	    $tot = count( (array)$sp1 );
	    
	    $a = new DboArticole();
	    $lk = $a->link;
	    
	    if( count( (array)$sp1 ) > 0 ){
	        // echo "are";
	        $sql = '';
	        $sql .= "INSERT INTO articole_saga (cod, denumire, stoc ) VALUES ";
	        foreach($sp1 as $p){
	            $sql .= sprintf('("%s", "%s", "%s"), ', mysqli_real_escape_string($lk, $p->cod), mysqli_real_escape_string($lk, $p->denumire), mysqli_real_escape_string($lk, $p->stoc));
	        }
	        $sql = rtrim($sql,", ") . ";";
	        $fp = DboArticole_saga::finder()->findBySql($sql);
	        //echo $sql;
	    };
	    
	    $sql = "SELECT ars.cod AS cod_saga, ars.denumire AS denumire_saga, ars.stoc AS stoc_saga, 
                IFNULL(sum(vs.cant),0) AS stoc_onservice, a.articolid, a.ext_articolid AS cod_onservice, a.denumire AS denumire_onservice, IFNULL(f.nume,'') AS furnizor 
                FROM articole_saga ars
                LEFT JOIN articole a ON ars.cod = a.ext_articolid
                LEFT JOIN v_stocuri vs ON vs.articolid = a.articolid
                LEFT JOIN furnizori f ON f.furnizorid = a.furnizorid
                WHERE a.articolid IS NOT NULL AND a.isActive = 1 GROUP BY a.articolid";
	    $fp = DboArticole::finder()->findAllBySql($sql);
	    
	    
	    
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){	            
	            $data[] = array (
	                'cod_saga' => $p->cod_saga,
	                'denumire_saga' => cleanText($p->denumire_saga),
	                'stoc_saga' => $p->stoc_saga,
	                'stoc_onservice' => $p->stoc_onservice,
	                'articolid' => $p->articolid,
	                'cod_saga' => $p->cod_onservice,
	                'denumire' => $p->denumire_onservice,
	                'furnizor' => $p->furnizor
	            );
	        }
	    }
	    else{
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu exista informatii.";
	        return json_encode($this->response);
	    }
	    
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);	    
	}
	
	
	protected function updateArticole(){
	    
	    $response = false;
	
		$sel_SAGA1 = "SELECT cod AS ext_articolid, denumire, stoc FROM articole WHERE den_tip = 'Marfuri'";
		$saga1 = new Saga(SAGA_HOST1);
		$sp1 = $saga1->getSaga($sel_SAGA1, false);
	
		$sel_SAGA2 = "SELECT cod AS ext_articolid, denumire, stoc AS stoc1 FROM articole WHERE den_tip = 'Marfuri'";
		$saga2 = new Saga(SAGA_HOST2);
		$sp2 = $saga2->getSaga($sel_SAGA2, false);
	
		$sql = "";
		foreach($sp1 as $p){
			//$sql .= "UPDATE articole SET stoc = '".$p->stoc."' WHERE ext_articolid = '".$p->ext_articolid."';";
		    $sql .= "INSERT INTO articole (ext_articolid, denumire) VALUES('".$p->ext_articolid."', '".stripslashes($p->denumire)."') ON DUPLICATE KEY UPDATE denumire = '".$p->denumire."';";
		}
	
		foreach($sp2 as $p){
			//$sql .= "UPDATE articole SET stoc1 = '".$p->stoc1."' WHERE ext_articolid = '".$p->ext_articolid."';";
		    $sql .= "INSERT INTO articole (ext_articolid, denumire) VALUES('".$p->ext_articolid."', '".stripslashes($p->denumire)."') ON DUPLICATE KEY UPDATE denumire = '".$p->denumire."';";
		}
	
		$mysqli  = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
		$query = mysqli_multi_query( $mysqli, $sql ) or die( mysqli_error( $mysqli ) );
		mysqli_close( $mysqli );
		
		$response = true;
		
		return $response;
	
	}
	
	
	
	protected function loadGridArticole(){ //_cuOnservice
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
		$categorie = ($this->getPost('catid_search') > 0) ? " AND catID = '" . $this->getPost('catid_search') . "' " : "";
		$furnizor = ($this->getPost('furnizorid') > 0) ? " AND a.furnizorid = '" . $this->getPost('furnizorid') . "' " : "";
		$depozit = ($this->getPost('src_depozit') > 0) ? " AND v.depozit = '" . $this->getPost('src_depozit') . "' " : "";
		
		$select = "SELECT count(a.articolid) AS total FROM articole a 
                   WHERE a.isActive = 1 GROUP BY articolid " . $finalizate . $categorie . $furnizor;	
	
		DboArticole::strictFields(true);
		$fp = DboArticole::finder()->findAllBySql($select);
		//$recordsTotal = $fp->total;
		$recordsTotal = count($fp);
		//echo $select;
	
		/*
		$select = "
			SELECT a.articolid, a.ext_articolid, a.denumire, a.inv, a.dif, a.catid, a.producator, a.stoc_rec, a,image AS image_pic, 
            a.cod_int, a.cod_ext, a.um, a.pret, a.pretEuro, a.garantie, a.serii, a.observatii, a.furnizorid, f.nume AS furnizor, 
            v.intrat, v.iesit, v.rezervat, (COALESCE(s.stoc_initial,0) + COALESCE(s.diferente,0) + COALESCE(v.intrat,0) - COALESCE(v.iesit,0) + COALESCE(a.dif,0)) AS stoc_final 
			FROM articole a 
            LEFT JOIN stoc s ON a.articolid = s.articolid
            LEFT JOIN v_stocuri v ON a.articolid = v.articolid
            LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
			WHERE a.isActive = 1 " . $finalizate . $categorie . $furnizor;
		
		$select = "
			SELECT a.articolid, a.ext_articolid, a.denumire, a.dif, a.catid, a.producator, a.stoc_rec,
            a.cod_int, a.cod_ext, a.um, a.pret, a.pretEuro, a.garantie, a.serii, a.observatii, a.furnizorid, f.nume AS furnizor,
            SUM(v.intrat) AS intrat, SUM(v.iesit) AS iesit, SUM(v.inventar) AS inv, rez.rezervat AS rezervat, (COALESCE(SUM(v.inventar),0) + COALESCE(SUM(v.intrat),0) - COALESCE(SUM(v.iesit),0) + COALESCE(a.dif,0)) AS stoc_final
			FROM articole a
            LEFT JOIN v_stocuri v ON a.articolid = v.articolid
            LEFT JOIN v_rezervari rez ON a.articolid = rez.articolid
            LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
			WHERE a.isActive = 1 GROUP BY a.articolid " . $finalizate . $categorie . $furnizor;
		*/
		$select = "
			SELECT a.articolid, a.ext_articolid, a.denumire, a.dif, a.catid, a.producator, a.stoc_rec, a.image AS image_pic, a.image, 
            a.cod_int, a.cod_ext, a.um, a.pret, a.pretEuro, a.garantie, a.serii, a.observatii, a.furnizorid, f.nume AS furnizor,
            SUM(v.intrat) AS intrat, SUM(v.iesit) AS iesit, SUM(v.inventar) AS inv, rez.rezervat AS rezervat, COALESCE(SUM(v.cant) + COALESCE(a.dif,0),0) AS stoc_final
			FROM articole a
            LEFT JOIN v_stocuri v ON a.articolid = v.articolid
            LEFT JOIN v_rezervari rez ON a.articolid = rez.articolid
            LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
			WHERE a.isActive = 1 " . $finalizate . $categorie . $furnizor . $depozit . " GROUP BY a.articolid";
		    if($depozit != '') $select .= ", v.depozit";
		//echo $select;
	
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	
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
	
			//$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );	
			
			//echo $sql;
			
			$fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			
		}	
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);	
			$fp = DboArticole::finder()->findAllBySql($sql);
			$recordsFiltered = $recordsTotal;
		}
		//echo $sql;
		$data = array();
	
		if( count($fp) > 0 ){
			foreach($fp as $p){
			    
			    $image_pic = ($p->image_pic == "") ? "" : '
    	            <a class="fancy" href="'. WEB_PATH . 'uploads/products/' . $p->image .'" target="#">
    	            <div class="image_wrapper"><img class="img_thumb" src="'. WEB_PATH . 'uploads/products/' . $p->image .'"/></div>
    	            </a>';	
	
				$data[] = array (
						'articolid' => $p->articolid,
						'ext_articolid' => $p->ext_articolid,
						'catid' => $p->catid,
				        'denumire' => stripslashes($p->denumire),//rtrim($p->denumire),
				        'inv' => number_format($p->inv, 2),
				        'intrat' => number_format($p->intrat, 2),
				        'iesit' => number_format($p->iesit, 2),				    
				        'dif' => number_format($p->dif, 2),
				        'rezervat' => number_format($p->rezervat, 2),
				        'stoc_rec' => number_format($p->stoc_rec, 2),
				        //'stoc1' => $p->stoc1,
				        //'stoc' => $p->stoc,
				        'stoc_final' => number_format($p->stoc_final, 2),//$p->inv + $p->intrat - $p->iesit + $p->dif,
						'um' => $p->um,
				        'pret' => $p->pret,
						'pretEuro' => $p->pretEuro,
						'garantie' => $p->garantie,
						'serii' => $p->serii,
						'cod_int' => $p->cod_int,
				        'cod_ext' => strtoupper($p->cod_ext),
				        'stoc_rec' => $p->stoc_rec,
				        'observatii' => cleanText($p->observatii),
				        'furnizorid' => $p->furnizorid,
				        'furnizor' => $p->furnizor,
				        'image_pic' => $image_pic,
    				    'img_src' => ($p->image != '') ? WEB_PATH . 'uploads/products/' . $p->image : '',
    				    'image' => $p->image
				);
			}
		};
		
	
		$this->response['err'] = FALSE;
		//$this->response['sql'] = $sql;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
		return json_encode($this->response);
	}
	
	
	protected function exportArticole(){
	    
	    //pentru inventarele procesate, inchise
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    //'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	    
	    //$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $where_furnizor = ($this->getPost('furnizorid') != "") ? " AND a.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";
	    
	    $select = "SELECT s.articolid, a.denumire, s.cant, s.depozit, a.*, f.nume AS furnizor 
                    FROM v_stocuri s
                    LEFT JOIN articole a ON s.articolid = a.articolid
                    LEFT JOIN category_value c ON s.depozit = c.catID
                    LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
                    WHERE s.cant != 0 " . $where_furnizor . " 
                    ORDER BY s.articolid asc";   
	    
	    //echo $select;
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    
	    $data = array();
	    $articolid = '';
	    $show_total = false;
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){
	            $i++;
	            
	            if ($articolid != $p->articolid){
	                //produs nou
	                
	                //afisez totalul de la produsele anterioare
	                if($show_total == true){
	                    $data[] = array (
	                        //'inv_id' => '',
	                        'articolid' => '',
	                        'SAGA' => '',
	                        'Cod furnizor' => '',
	                        'Denumire' => 'TOTAL',
	                        'Cant' => number_format($total, 2, '.', ''),
	                        'Depozit' => '',
	                        'Furnizor' => ''
	                    );
	                    $show_total = false;
	                }
	                
	                //initializez totalul
	                $total = 0;
	                
	                $data[] = array (
	                    //'inv_id' => $p->inv_id,
	                    'articolid' => $p->articolid,
	                    'SAGA' => $p->ext_articolid,
	                    'Cod furnizor' => $p->cod_ext,
	                    'Denumire' => cleanText($p->denumire),
	                    'Cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                    'Depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	                    'Furnizor' => $p->furnizor
	                );
	                
	                $articolid = $p->articolid;
	                $inv_id = $p->inv_id;
	                $total = $p->cant;
	                
	            }
	            else{
                    //echo $articolid . '-' . $inv_id . ';';
                    // este pozitie noua in inventar
                    $inv_id = $p->inv_id;
                    $total = $total + $p->cant;
                    $show_total = true;
                    
                    $data[] = array (
                        //'inv_id' => $p->inv_id,
                        'articolid' => $p->articolid,
                        'SAGA' => $p->ext_articolid,
                        'Cod furnizor' => $p->cod_ext,
                        'Denumire' => cleanText($p->denumire),
                        'Cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
                        'Depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
                        'Furnizor' => $p->furnizor
                    );
	            }
	        }
	    }
	    else{
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu exista date despre inventarul precedent.";
	        return json_encode($this->response);
	    }
	    
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	}
	
	
	protected function searchArticol(){
		$this->response['date'] = $this->searchMatMan($this->getPost("search_key"));
		return json_encode($this->response);
	}
	
	public function searchMatMan($search_key, $all = FALSE, $depozit = 0){
	    //$ext_articolid = $search_key;
	    //doar daca e mai lung de 10 chr (cod de bare)
	    //if (strlen($search_key) > 11) $search_key = substr($search_key, 4, 8); // varianta cu cod SAGA
	    if (strlen($search_key) == 13) $search_key = ltrim(substr($search_key, 4, 8), '0'); // varianta cu cod SAGA
	    //echo $ext_articolid;
	    //echo $search_key;
	    
	    $data = array();
	    //echo $depozit;
	    $search_depozit = ($depozit > 0) ? "t.depozit = '" . $depozit . "' AND " : "";
	    
	    DboArticole::strictFields(true);
	    if(strlen(trim($search_key)) > 0){
	        $sql = "SELECT t.cod_ext, t.*, IFNULL(f.nume, '') AS furnizor FROM
                    (SELECT a.articolid AS id, a.denumire AS value, a.pret, a.isActive, a.pretEuro, a.um, a.garantie, a.ext_articolid, a.furnizorid, '' AS listaid, a.cod_ext 
                        FROM articole a LEFT JOIN v_stocuri v ON a.articolid = v.articolid WHERE a.isActive = 1
                    UNION
                    SELECT '' AS id, denumire AS value, 0 as pret, 1 as isActive, pretEuro, 'buc' AS um, 0 AS stoc, 0 AS garantie, '' AS ext_articolid, furnizorid, listaid, cod_ext FROM liste_pret) t
                    LEFT join furnizori f ON t.furnizorid = f.furnizorid
                    WHERE t.value LIKE '%".$search_key."%' OR t.id LIKE '%".$search_key."%' OR t.cod_ext LIKE '%".$search_key."%' OR t.ext_articolid LIKE '%".$search_key."%' 
                    ORDER BY ext_articolid DESC, value ASC";
	        
	        
	        $sql = "SELECT t.cod_ext, t.*, IFNULL(f.nume, '') AS furnizor FROM
                    (SELECT a.articolid AS id, a.denumire AS value, a.pret, a.isActive, a.pretEuro, a.um, a.garantie, a.ext_articolid, a.furnizorid, '' AS listaid, a.cod_ext, 
                        COALESCE(SUM(v.cant) + COALESCE(a.dif,0) - COALESCE(rez.rezervat,0), 0) AS stoc, v.depozit AS depozit
                        FROM articole a 
                        LEFT JOIN v_stocuri v ON a.articolid = v.articolid
                        LEFT JOIN v_rezervari rez ON a.articolid = rez.articolid
                        WHERE a.isActive = 1 GROUP BY a.articolid
                    UNION
                        SELECT '' AS id, denumire AS value, 0 as pret, 1 as isActive, pretEuro, 'buc' AS um, 0 AS garantie, '' AS ext_articolid, furnizorid, listaid, cod_ext, 0 AS stoc, 0 AS depozit FROM liste_pret
                    ) t
                        LEFT join furnizori f ON t.furnizorid = f.furnizorid
                    WHERE ".$search_depozit." t.value LIKE '%".$search_key."%' OR t.id LIKE '%".$search_key."%' OR t.cod_ext LIKE '%".$search_key."%' OR t.ext_articolid LIKE '%".$search_key."%' 
                    ORDER BY ext_articolid DESC, value ASC";
	        
	        //echo $sql;
	        
	        if(strlen($search_key) == 13){
	            $sql = "SELECT a.articolid AS id, a.denumire AS value, a.pret, a.isActive, a.pretEuro, a.um, a.garantie,
                        a.ext_articolid, a.furnizorid, '' AS listaid, a.cod_ext,
                        COALESCE(SUM(v.cant) + COALESCE(a.dif,0) - COALESCE(rez.rezervat,0), 0) AS stoc 
                        IFNULL(f.nume, '') AS furnizor 
                        FROM articole a 
                        LEFT JOIN v_stocuri v ON a.articolid = v.articolid
                        LEFT join furnizori f ON a.furnizorid = f.furnizorid
                        LEFT JOIN v_rezervari rez ON a.articolid = rez.articolid
                    WHERE a.articolid = '".$search_key."' AND a.isActive = 1 GROUP BY a.articolid ORDER BY a.ext_articolid DESC, value ASC";
	        }
	        
	        if ($all) {
	            //$art = DboArticole::finder(array('articolid'=>'id','denumire'=>'value','cost'=>'cost','pret'=>'pret','pretEuro'=>'pretEuro','um'=>'um','dif+stoc+stoc1'=>'stoc','ext_articolid'=>'ext_articolid','catID'=>'catID','producator'=>'producator'))->findAll("(denumire LIKE '%?%' OR cod_int LIKE '%?%' OR articolid LIKE '%?%' OR observatii LIKE '%?%' OR ext_articolid='?') ORDER BY ext_articolid DESC", $search_key, $search_key, $search_key, $search_key, $ext_articolid);
	            $art = DboArticole::finder()->findAllBySql($sql);
	        }
	        else {
	            //$art = DboArticole::finder(array('articolid'=>'id','denumire'=>'value','cost'=>'cost','pret'=>'pret','pretEuro'=>'pretEuro','um'=>'um','dif+stoc+stoc1'=>'stoc','ext_articolid'=>'ext_articolid','catID'=>'catID','producator'=>'producator'))->findAll("(denumire LIKE '%?%' OR cod_int LIKE '%?%' OR articolid LIKE '%?%' OR observatii LIKE '%?%' OR ext_articolid='?') AND isActive='1' ORDER BY ext_articolid DESC", $search_key, $search_key, $search_key, $search_key, $ext_articolid);
	            $art = DboArticole::finder()->findAllBySql($sql);
	        }
	        //echo $sql;
	        if(count($art) > 0){
	            foreach($art as $p){
	                //echo $p->stoc . "*" . $p->id . "*";
	                $data[] = array (
	                    'id' => $p->id,
	                    'value' => htmlspecialchars_decode($p->value),
	                    'pret' => $p->pret,
	                    'pretEuro' => $p->pretEuro,
	                    'um' => $p->um,
	                    'stoc' => ($p->stoc < 0 ) ? 0 : number_format($p->stoc, 2),
	                    'ext_articolid' => $p->ext_articolid,
	                    'furnizor' => $p->furnizor,
	                    'furnizorid' => $p->furnizorid,
	                    'listaid' => $p->listaid,
	                    'cod_ext' => strtoupper($p->cod_ext),
	                    'garantie' => $p->garantie
	                );
	            }
	        }
	    }
	    //print_r($art);
	    //$date = (!empty($art)) ? $art : [];
	    //$cleaned = htmlspecialchars_deep($date);
	    return $data;
	} 
	
	
	/*** INVENTAR ****/
	
	
	protected function loadGridInventar1(){ //_cuOnservice
	    
	    $an = $this->getRep("Gest","Depozite");
	    foreach ($an as $dep){
	        $depozite[$dep->catID] = array(
	            'denumire' => $dep->denumire
	        );
	    }
	    
	    //print_r($depozite);
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    
	    $select = "SELECT count(a.articolid) AS total
				FROM articole a LEFT JOIN inventar i ON a.articolid = i.articolid
				WHERE a.isActive = 1 " . $finalizate;
	    
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "SELECT a.articolid, a.ext_articolid, a.denumire, a.inv, a.um, i.cant, i.inv_id, i.depozit, a.cod_ext, a.pret, a.pretEuro
				FROM articole a LEFT JOIN inventar i ON a.articolid = i.articolid
				WHERE a.isActive = 1 " . $finalizate;
	    
	    $select = "SELECT a.articolid, a.ext_articolid, a.denumire, cv.catName AS depozitName, a.inv, a.um, i.cant, i.inv_id, i.depozit, a.cod_ext, a.pret, a.pretEuro, a.furnizorid, f.nume AS furnizor
                FROM articole a
                LEFT JOIN inventar i ON a.articolid = i.articolid
                LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
                LEFT JOIN category_value cv ON i.depozit = cv.catID LEFT JOIN category c ON c.categoryID = cv.categoryID AND c.categoryName = 'depozit'
                WHERE a.isActive = 1 " . $finalizate;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'articolid' => $p->articolid,
	                'inv_id' => $p->inv_id,
	                'ext_articolid' => $p->ext_articolid,
	                'cod_ext' => strtoupper($p->cod_ext),
	                'denumire' => strtoupper(stripslashes($p->denumire)),
	                'um' => $p->um,
	                'inv' => $p->inv,
	                'cant' => $p->cant,
	                'depozit' => $p->depozit,
	                'pret' => $p->pret,
	                'pretEuro' => $p->pretEuro,
	                'depozitName' => $p->depozitName,//!is_null($p->depozit) ? $depozite[$p->depozit]['denumire'] : ''
	                'furnizorid' => $p->furnizorid,
	                'furnizor' => $p->furnizor
	            );
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function loadGridInventar(){ //_cuOnservice
		
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    //'depozitName' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',//$p->depozitName,
	    
	    DboInventar_master::strictFields(true);
	    $proces = DboInventar_master::finder(array('procesat'))->findByinv_m_id($this->getPost('inv_m_id'));			
	    $procesat = $proces->procesat;

	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$finalizate = "";//"AND inv_m_id = '" . $this->getPost('inv_m_id') . "' ";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
		$depozit = ($this->getPost('depozit_search') > 0) ? " AND (s.depozit = '" . $this->getPost('depozit_search') . "' OR i.depozit = '" . $this->getPost('depozit_search') . "')" : "";
		$furnizor = ($this->getPost('furnizorid') > 0) ? " AND a.furnizorid = '" . $this->getPost('furnizorid') . "' " : "";
		
		/*
		$select = "SELECT count(s.articolid) AS total
				FROM stoc s LEFT JOIN articole a ON s.articolid = a.articolid
				WHERE a.isActive = 1 " . $finalizate;
	
		DboArticole::strictFields(true);
		$fp = DboArticole::finder()->findBySql($select);
		$recordsTotal = $fp->total;
		*/

		if($procesat == 0){
    		$select = "SELECT a.articolid, a.ext_articolid, a.denumire, a.observatii, cv.catName AS depozitName, a.inv, a.um, i.procesat, i.cant, s.stoc_scriptic AS stoc, i.inv_id, IFNULL(i.depozit, s.depozit) AS depozit, a.cod_ext, a.pret, a.pretEuro, a.furnizorid, f.nume AS furnizor
                    FROM stoc s
                    LEFT JOIN articole a ON s.articolid = a.articolid
                    LEFT JOIN inventar i ON s.articolid = i.articolid AND s.depozit = i.depozit AND i.inv_m_id = '" . $this->getPost('inv_m_id') . "'
                    LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
                    LEFT JOIN category_value cv ON s.depozit = cv.catID LEFT JOIN category c ON c.categoryID = cv.categoryID AND c.categoryName = 'depozit'
                    WHERE a.isActive = 1 " . $finalizate . $depozit . $furnizor;
		}
		else{
		    $select = "SELECT a.articolid, a.ext_articolid, a.denumire, a.observatii, cv.catName AS depozitName, a.inv, a.um, i.procesat, i.cant, s.stoc_scriptic AS stoc, i.inv_id, IFNULL(i.depozit, s.depozit) AS depozit, a.cod_ext, a.pret, a.pretEuro, a.furnizorid, f.nume AS furnizor
                FROM stoc s
                LEFT JOIN articole a ON s.articolid = a.articolid
                LEFT JOIN inventar i ON s.articolid = i.articolid AND s.depozit = i.depozit AND i.inv_m_id = '" . $this->getPost('inv_m_id') . "'
                LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
                LEFT JOIN category_value cv ON s.depozit = cv.catID LEFT JOIN category c ON c.categoryID = cv.categoryID AND c.categoryName = 'depozit'
                WHERE a.isActive = 1 AND i.inv_m_id = '" .$this->getPost('inv_m_id'). "' " . $finalizate . $depozit . $furnizor;
		}		
		
		//echo $select;
		DboComenzi::strictFields(true);
		$fp = DboComenzi::finder()->findAllBySql($select);
		$recordsTotal = count($fp);
	
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	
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
	
			//$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
			
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	
			$fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);			
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$fp = DboArticole::finder()->findAllBySql($sql);
			$recordsFiltered = $recordsTotal;
		}	

		$data = array();
	
		if( count($fp) > 0 ){
			foreach($fp as $p){
	
				$data[] = array (
					'articolid' => $p->articolid,
					'inv_id' => $p->inv_id,
					'ext_articolid' => $p->ext_articolid,
				    'cod_ext' => strtoupper($p->cod_ext),
				    'denumire' => strtoupper(stripslashes($p->denumire)),
				    'um' => ($p->um == '') ? 'buc' : $p->um,
					'inv' => $p->inv,
					'cant' => $p->cant,
				    'stoc' => $p->stoc,
				    'depozit' => $p->depozit,
				    'pret' => $p->pret,
				    'pretEuro' => $p->pretEuro,
				    'depozitName' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',//$p->depozitName,
				    'furnizorid' => $p->furnizorid,
				    'furnizor' => $p->furnizor,
				    'procesat' => $p->procesat,
				    'observatii' => cleanText($p->observatii)
				);
			}
		};
	
		$this->response['err'] = FALSE;
		//$this->response['sql'] = $sql;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
		return json_encode($this->response);
	}
	
	
	protected function saveArticolInventar(){
	
		$this->valid->filled_out(array('denumire','depozit','cant'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		if ($this->getPost('serie_start') || $this->getPost('serie_end')){
		    $this->valid->valid_number(array('serie_start','serie_end'));
		    if(!$this->valid->isValid()){
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = "Campul trebuie sa fie numeric.";
		        $this->response['errFields'] = array_unique($this->valid->getErrFields());
		        return json_encode($this->response);
		    }
		}

		
		$art_sn_id = 0;
		$series = array();
		$add = true;
		//verific ce tip de inseriere este
		
		// inseriere cu ;
		if ($this->getPost('serie') != ''){
		    $series = explode(";", trim($this->getPost('serie')));
		    if ((count($series) != $this->getPost('cant')) && $this->getPost('same_series') != '1'){
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = "Numarul de serii nu este egal cu cantitatea introdusa.";
		        $this->response['errFields'] = array_unique(array('cant','serie'));
		        return json_encode($this->response);
		    }
		}
		
		if ( $this->getPost('serie_start') != '' && $this->getPost('serie_end') != '' ){
		    for($i = $this->getPost('serie_start'); $i < ($this->getPost('serie_end') + 1); $i++){
		        $series[] = $this->getPost('serie_prefix') . $i . $this->getPost('serie_sufix');
		    }
		}
		if ($this->getPost('same_series')){
		    for($i = 0; $i < $this->getPost('cant'); $i++){
		        $series[] = strtoupper($this->getPost('serie'));
		    }
		}
		
		/*
		$articolid = $this->getPost('articolid');		
		//nu exista articolul creat
		if ($this->getPost('articolid') == '') {
		    $articolid = $this->addArticol($this->getPost('denumire'), $this->getPost('um'), $this->getPost('pret'), $this->getPost('pretEuro'));
		}
		*/
		
		$articolid = $this->getPost('articolid');
		if($this->getPost("addArticol") == "true"){
		    $articolid = $this->addArticol(trim($this->getPost('denumire')), 'buc', 0, 0, 0, '', 0);
		}
		
		
		DboInventar::strictFields(false);
		
		DboInventar::strictFields(false);
		if($this->getPost("inv_id") > 0){
		    $inv = DboInventar::finder()->findByinv_id( $this->getPost("inv_id") );
		}
		else{
		    $inv = new DboInventar();
		    $add = true;
		}
		
		//$inv = ($this->getPost("inv_id")) ? DboInventar::finder()->findByinv_id($this->getPost("inv_id")) : new DboInventar();
		$inv->articolid = $articolid;//$this->getPost('articolid') ? $this->getPost('articolid') : $articolid;
		$inv->denumire = trim($this->getPost('denumire'));
		$inv->depozit = $this->getPost('depozit');
		$inv->cant = $this->getPost('cant');
		$inv->inv_m_id = $this->getPost('inv_m_id');
		$inv->save();
		
		$inv_id = $inv->inv_id;
		
		
		if(count($series) > 0){		    
		    //$series = explode(";", trim($this->getPost('serie')));
		    /*
		     if (count($series) != $this->getPost('cant')){
		     $this->response['err'] = TRUE;
		     $this->response['msg'] = "Numarul de serii nu este egal cu cantitatea introdusa.";
		     $this->response['errFields'] = array_unique(array('cant','serie'));
		     return json_encode($this->response);
		     }
		     */		    
		    foreach ($series as $serie){
		        /*
		        if ($this->getPost("inv_id")) {
		            //$this->userPerm( $this->getPost("serviceid") );
		            //$this->operationPerm(PERM_FISASERVICE, 'U');
		            $inv = DboInventar::finder()->findByinv_id($this->getPost("inv_id"));
		        }
		        else {
		            //$this->operationPerm(PERM_FISASERVICE, 'C');
		            $inv = new DboInventar();
		        }
		        */
		        //echo $serie;
		        DboArt_sn::strictFields(false);
		        $art = ($this->getPost("art_sn_id")) ? DboArt_sn::finder()->findByart_sn_id($this->getPost("art_sn_id")) : new DboArt_sn();
		        
		        if ($this->getPost('explicatii') || $this->getPost('furtune') || $this->getPost('aspiratie') || $this->getPost('culoare')){
		            $explicatii = array(
		                'explicatii' => $this->getPost('explicatii'),//$this->getPost('art_sn_explicatii'),
		                'furtune' => $this->getPost('furtune'),
		                'aspiratie' => $this->getPost('aspiratie'),
		                'culoare' => $this->getPost('culoare'),
		            );
		        }
		        
		        $art->art_sn_articolid = $articolid;//$this->getPost('articolid');
		        $art->inv_id = $inv_id;
		        $art->art_sn_serie = strtoupper($serie);
		        $art->art_sn_denumire = $this->getPost('denumire');
		        $art->art_sn_depozit = $this->getPost('depozit');
		        $art->art_sn_cant = 1;//($this->getPost('same_series') == 1) ? $this->getPost('cant') : 1;
		        $art->art_sn_explicatii = (isset($explicatii)) ? serialize($explicatii) : "";//serialize($explicatii)
		        $art->save();
		        $art_sn_id = $art->art_sn_id;
		    }
		    
		}
		else{
		    /*
		    DboArt_sn::strictFields(false);
		    $art = ($this->getPost("art_sn_id")) ? DboArt_sn::finder()->findByart_sn_id($this->getPost("art_sn_id")) : new DboArt_sn();
		    
		    $explicatii = array(
		        'explicatii' => $this->getPost('explicatii'),
		        'furtune' => $this->getPost('furtune'),
		        'aspiratie' => $this->getPost('aspiratie'),
		        'culoare' => $this->getPost('culoare'),
		    );
		    
		    $art->art_sn_articolid = $articolid;//$this->getPost('articolid');
		    $art->inv_id = $inv_id;
		    $art->art_sn_serie = $this->getPost('serie');
		    $art->art_sn_denumire = $this->getPost('denumire');
		    $art->art_sn_depozit = $this->getPost('depozit');
		    $art->art_sn_explicatii = serialize($explicatii);
		    $art->save();
		    $art_sn_id = $art->art_sn_id;
		    */
		}			
		
		///////
		DboArticole::strictFields(false);
		$man = ($this->getPost("articolid")) ? DboArticole::finder()->findByarticolid($this->getPost("articolid")) : new DboArticole();
		$man = DboArticole::finder()->findByarticolid($articolid);
		
		//$man->ext_articolid = $this->getPost('ext_articolid');
		//$man->denumire = $this->getPost('denumire');
		$man->catID = $this->getPost('catID');
		$man->cost = $this->getPost('cost');
		$man->pret = $this->getPost('pret');
		$man->pretEuro = $this->getPost('pretEuro');
		$man->garantie = $this->getPost('garantie');
		$man->um = $this->getPost('um');
		$man->cod_int = $this->getPost('cod_int') ? $this->getPost('cod_int') : '';
		$man->cod_ext = $this->getPost('cod_ext') ? strtoupper($this->getPost('cod_ext')) : '';
		$man->serie = strtoupper($this->getPost('serie'));
		$man->furnizorid = $this->getPost('furnizorid');
		$man->observatii = $this->getPost('observatii');
		$man->save();
		
		$articolid = $man->articolid;
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['articolid'] = $articolid;
		$this->response['add'] = $add;
		$this->response['inv_id'] = $inv_id;
	
		return json_encode($this->response);
	}
	
	
	protected function DeleteArticolInventar(){
		DboInventar::strictFields(false);
		$a = DboInventar::finder()->findBySql("DELETE FROM inventar WHERE inv_id = '" . $this->getPost("inv_id") . "'");
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	protected function loadGridArtSnInv(){
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    
	    //'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $select = "SELECT count(a.art_sn_id) AS total
				FROM art_sn a WHERE a.art_sn_articolid = '".$this->getPost('art_sn_articolid')."' 
                AND art_sn_parent_articolid = '0' AND a.isActive = 1 
                AND (a.inv_id = '".$this->getPost('inv_id')."' OR a.inv_id = 0)
                AND a.art_sn_iesit < a.art_sn_cant";
	    
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
   
        $select = "SELECT com.*, a.* FROM
                       (SELECT an.inv_id, an.art_sn_id, an.art_sn_articolid, an.art_sn_explicatii, an.art_sn_cant, an.art_sn_serie, art_sn_depozit
                        FROM art_sn an
                        LEFT JOIN category_value cv ON an.art_sn_depozit = cv.catID
                        WHERE an.art_sn_parent_articolid = 0 AND an.isActive = 1 AND an.art_sn_cant > an.art_sn_iesit) a
                    LEFT JOIN
                       (SELECT c.comandaid, cd.art_sn_id, group_concat(cd.cant,' - ',CONCAT('CO',cd.comandaid,IF(DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'%d.%m.%Y') = '00.00.0000', '', DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'/%d.%m.%Y')),': ',cd.observatii) SEPARATOR ' *') AS rezervari
                        FROM comenzi_det cd LEFT JOIN comenzi c ON c.comandaid = cd.comandaid
                        WHERE c.isActive = 1 AND cd.isActive = 1 AND cd.isActive = 1 AND c.status < 3 AND cd.iesireid = 0 GROUP BY cd.art_sn_id) com
                    ON a.art_sn_id = com.art_sn_id
                    WHERE a.art_sn_articolid = '".$this->getPost('art_sn_articolid')."'
                   ";
        
        $select = "SELECT * FROM art_sn an
                        LEFT JOIN category_value cv ON an.art_sn_depozit = cv.catID
                        WHERE an.art_sn_articolid = '".$this->getPost('art_sn_articolid')."' 
                        AND (an.inv_id = '".$this->getPost('inv_id')."' OR an.inv_id = 0)
                        AND an.art_sn_parent_articolid = 0 AND an.isActive = 1 AND an.art_sn_cant > an.art_sn_iesit
                   ";

	    
	    //echo $select;
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    $i = 1;
	    
	    if( count($fp) > 0 ){
	        //print_r($fp);
	        foreach($fp as $p){
	            $status = '';
	            $obs = unserialize(stripslashes($p->art_sn_explicatii));
	            $obs = str_replace("rn", "<br />", $obs);
	            $det = '';
	            $furtune = '';
	            $aspiratie = '';
	            $culoare = '';
	            if ($obs){
	                foreach ($obs as $id=>$val){
	                    if($id == 'explicatii') $det .= $val . ",";//$id . ":" . $val . ", ";
	                    if($id == 'furtune') $furtune = $val;
	                    if($id == 'aspiratie') $aspiratie = $val;
	                    if($id == 'culoare') $culoare = $val;
	                }
	            }
		
	            //if ($p->comandaid) $status = '<span class="icon-clock font-green large-icons with-tip status" title="'.$p->cant.'buc - CO'.$p->comandaid.' / '.$p->instalare.'"></span>';
	            $data[] = array (
	                'no' => $i,
	                'art_sn_id' => $p->art_sn_id,
	                'art_sn_articolid' => $p->art_sn_articolid,
	                'art_sn_serie' => strtoupper($p->art_sn_serie),
	                'art_sn_depozit' => $p->art_sn_depozit,
	                'art_sn_depozitName' => (strtr($p->art_sn_depozit, $depozit_name) != '0') ? strtr($p->art_sn_depozit, $depozit_name) : '',
	                'art_sn_explicatii' => isset($obs['explicatii']) ? cleanText($obs['explicatii']) : '',
	                'art_sn_unit_text' => $det,
	                'art_sn_unit' => $obs,
	                'art_sn_cant' => $p->art_sn_cant,
	                'inv_id' => $p->inv_id,
	                'furtune' => $furtune,
	                'aspiratie' => $aspiratie,
	                'culoare' => $culoare
	            );
	            $i++;
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	    
	}
	
	protected function loadGridArtSn(){
		
		$depozite = array();
		DboCategory_value::strictFields(true);
		$sql = "SELECT a.*, b.* FROM category_value a, category b WHERE b.categoryID = a.categoryID AND b.categoryName = 'depozite' AND a.isActive = 1";
		
		$an = DboCategory_value::finder()->findAllBySql($sql);
		//$depozite[0]='';
		foreach ($an as $dep){
			$depozite[$dep->catID] = array(
					'denumire' => $dep->catName
			);
		}
		
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw		
		
		$select = "SELECT count(a.art_sn_id) AS total
				FROM art_sn a WHERE a.art_sn_articolid = '".$this->getPost('art_sn_articolid')."' 
                AND art_sn_parent_articolid = '0' AND inv_id = '".$this->getPost('inv_id')."' AND a.isActive = 1 ";
		
		DboArticole::strictFields(true);
		$fp = DboArticole::finder()->findBySql($select);
		$recordsTotal = $fp->total;
		
		$select = "SELECT a.*
				FROM art_sn a WHERE a.art_sn_articolid = '".$this->getPost('art_sn_articolid')."' AND art_sn_parent_articolid = '0' 
                AND inv_id = '".$this->getPost('inv_id')."' AND a.isActive = 1 ";
		
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
		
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
		
			//$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		
			$fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);	
			
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$fp = DboArticole::finder()->findAllBySql($sql);
			$recordsFiltered = $recordsTotal;
		}		
		
		$data = array();
		$i = 1;
		
		if( count($fp) > 0 ){
			foreach($fp as $p){
				
			    $obs = unserialize(stripslashes($p->art_sn_explicatii));
			    $obs = str_replace("rn", "<br />", $obs);
			    //print_r($obs);
				$det = '';
				if ($obs){
					foreach ($obs as $id=>$val){
						if($id != 'explicatii') $det .= $val . ",";//$id . ":" . $val . ", ";
					}
				}				
				$data[] = array (
						'no' => $i,
						'art_sn_id' => $p->art_sn_id,
						'art_sn_articolid' => $p->art_sn_articolid,
				        'art_sn_serie' => strtoupper($p->art_sn_serie),
						'art_sn_depozit' => $p->art_sn_depozit,
						'art_sn_depozitName' => (!is_null($p->art_sn_depozit) && $p->art_sn_depozit > 0) ? $depozite[$p->art_sn_depozit]['denumire'] : '',
				        'art_sn_explicatii' => isset($obs['explicatii']) ? cleanText($obs['explicatii']) : '',
						'art_sn_unit_text' => $det,
						'art_sn_unit' => $obs,
				        'art_sn_cant' => $p->art_sn_cant
				);				
				$i++;
			}
		};
		
		$this->response['err'] = FALSE;
		//$this->response['sql'] = $sql;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
		return json_encode($this->response);	
	}
	
	protected function saveArtSn(){
	
		$this->valid->filled_out(array('art_sn_depozit','art_sn_cant'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
	
		DboArt_sn::strictFields(false);
		$art = ($this->getPost("art_sn_id")) ? DboArt_sn::finder()->findByart_sn_id($this->getPost("art_sn_id")) : new DboArt_sn();
				
		$explicatii = array(
				'explicatii' => $this->getPost('art_sn_explicatii'),
				'furtune' => $this->getPost('furtune'),
				'aspiratie' => $this->getPost('aspiratie'),
				'culoare' => $this->getPost('culoare'),
		);
	
		$art->art_sn_articolid = $this->getPost('art_sn_articolid');
		$art->inv_id = $this->getPost('inv_id');
		$art->art_sn_serie = strtoupper($this->getPost('art_sn_serie'));
		$art->art_sn_denumire = $this->getPost('art_sn_denumire');
		$art->art_sn_depozit = $this->getPost('art_sn_depozit');
		$art->art_sn_cant = $this->getPost('art_sn_cant') ? $this->getPost('art_sn_cant') : 1;
		$art->art_sn_explicatii = serialize($explicatii);
		$art->save();
	
		$art_sn_id = $art->art_sn_id;
		//$this->updateStocInventar($this->getPost('inv_id'));
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['art_sn_id'] = $art_sn_id;
	
		return json_encode($this->response);
	}
	
	protected function bulkSaveArtSn(){
	    
	    $inv_ids = explode(',', $this->getPost('ids'));
	    $inv_id = $this->getPost('inv_id');
	    $depozit = $this->getPost('depozit');
	    //echo $this->getPost('ids');
	    
	    //validez campurile
	    /*
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('batch_depozit'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    */
        // prima data resetez inv_id din inregistrari
	    DboArt_sn::strictFields(FALSE);
	    //$select = "SELECT * FROM intrari_det WHERE intrare_det_id IN (".$this->getPost('ids').")";
	    $select = "UPDATE art_sn SET inv_id = 0 WHERE inv_id = '" . $inv_id . "'"; //AND art_sn_id IN (".$this->getPost('ids').")";
	    $series = DboArt_sn::finder()->findAllBySql($select);
	    // si repun din nou cu noile art_sn_id
	    $select = "UPDATE art_sn SET inv_id = '" . $inv_id . "', art_sn_depozit = '" . $depozit . "' WHERE art_sn_id IN (".$this->getPost('ids').")";
	    $series = DboArt_sn::finder()->findAllBySql($select);
	    	    
	    /*
	    if(count($series) > 0){
	        foreach ($series as $p){
	            $sql = "UPDATE intrari_det SET cant = '" . $p->cant_nir . "', depozit = '" . $this->getPost("batch_depozit") . "'
                       WHERE intrare_det_id  = '" . $p->intrare_det_id . "'";
	            DboIntrari::finder()->findBySql($sql);
	            //$this->updateStocIntrari($p->articolid);
	        }
	    }
	    */
	    
	    //$this->updateStocIntrari($this->getPost('articolid'));
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    //$this->response['intrare_det_id'] = $pac->intrare_det_id;
	    return json_encode($this->response);
	    
	    
	    
	    /*
	    $this->valid->filled_out(array('art_sn_depozit','art_sn_cant'));
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Va rugam completati informatiile obligatorii.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    */
	    
	    DboArt_sn::strictFields(false);
	    $art = ($this->getPost("art_sn_id")) ? DboArt_sn::finder()->findByart_sn_id($this->getPost("art_sn_id")) : new DboArt_sn();
	    
	    $explicatii = array(
	        'explicatii' => $this->getPost('art_sn_explicatii'),
	        'furtune' => $this->getPost('furtune'),
	        'aspiratie' => $this->getPost('aspiratie'),
	        'culoare' => $this->getPost('culoare'),
	    );
	    
	    $art->art_sn_articolid = $this->getPost('art_sn_articolid');
	    $art->inv_id = $this->getPost('inv_id');
	    $art->art_sn_serie = strtoupper($this->getPost('art_sn_serie'));
	    $art->art_sn_denumire = $this->getPost('art_sn_denumire');
	    $art->art_sn_depozit = $this->getPost('art_sn_depozit');
	    $art->art_sn_cant = $this->getPost('art_sn_cant') ? $this->getPost('art_sn_cant') : 1;
	    $art->art_sn_explicatii = serialize($explicatii);
	    $art->save();
	    
	    $art_sn_id = $art->art_sn_id;
	    //$this->updateStocInventar($this->getPost('inv_id'));
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['art_sn_id'] = $art_sn_id;
	    
	    return json_encode($this->response);
	}
	
	protected function DeleteArtSn(){
		DboArt_sn::strictFields(false);
		//$a = DboArt_sn::finder()->findBySql("DELETE FROM inventar WHERE inv_id = '" . $this->getPost("inv_id") . "'");
		$a = DboArt_sn::finder()->findBySql("UPDATE art_sn SET isActive = 0 WHERE art_sn_id = '" . $this->getPost("art_sn_id") . "'");
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	
	protected function loadGridDetArtSn(){
	
		$depozite = array();
		DboCategory_value::strictFields(true);
		$sql = "SELECT a.*, b.* FROM category_value a, category b WHERE b.categoryID = a.categoryID AND b.categoryName = 'depozite' AND a.isActive = 1";
	
		$an = DboCategory_value::finder()->findAllBySql($sql);
		//$depozite[0]='';
		foreach ($an as $dep){
			$depozite[$dep->catID] = array(
					'denumire' => $dep->catName
			);
		}
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$select = "SELECT count(a.art_sn_id) AS total
				FROM art_sn a WHERE a.art_sn_parent_articolid = '".$this->getPost('art_sn_id')."' AND a.art_sn_parent_articolid > 0 AND a.isActive = 1 ";
	
		DboArticole::strictFields(true);
		$fp = DboArticole::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT a.*
				FROM art_sn a WHERE a.art_sn_parent_articolid = '".$this->getPost('art_sn_id')."' AND a.art_sn_parent_articolid > 0 AND a.isActive = 1 ";
	
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	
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
	
			//$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
			
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	
			$fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);			
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$fp = DboArticole::finder()->findAllBySql($sql);
			$recordsFiltered = $recordsTotal;
		}
		
		$data = array();
	
		if( count($fp) > 0 ){
			foreach($fp as $p){	
				
				$data[] = array (
						'art_sn_id' => $p->art_sn_id,
						'art_sn_articolid' => $p->art_sn_articolid,
						'art_sn_parent_articolid' => $p->art_sn_parent_articolid,
						'art_sn_denumire' => $p->art_sn_denumire,
						'art_sn_cant' => $p->art_sn_cant,
				        'art_sn_serie' => $p->art_sn_serie	
				);
			}
		};
	
		$this->response['err'] = FALSE;
		//$this->response['sql'] = $sql;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
		return json_encode($this->response);
	
	}
	
	
	protected function saveDetArtSn(){
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    if($this->getPost("addArticol") != "true"){
	        $this->valid->filled_out(array('child_articolid'));
	        //print_r($this->valid->getErrFields());
	        if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	        //print_r($ErrFields);
	    }
	    
	    $this->valid->filled_out(array('child_art_sn_cant'));
	    //print_r($this->valid->getErrFields());
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	
	    /*
		$this->valid->filled_out(array('child_articolid','art_sn_cant'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		*/
	    
	    $child_articolid = $this->getPost('child_articolid');
	    if($this->getPost("addArticol") == "true"){
	        $gest = new PageGestiune();
	        $child_articolid = $this->addArticol($this->getPost('det_denumire'), 'buc', 0, 0, 0, '', 0);
	    }
		
	
		DboArt_sn::strictFields(false);
		$art = ($this->getPost("child_art_sn_id")) ? DboArt_sn::finder()->findByart_sn_id($this->getPost("child_art_sn_id")) : new DboArt_sn();
	
		$art->art_sn_articolid = $child_articolid;//$this->getPost('child_articolid');
		//$art->inv_id = $this->getPost('inv_id');
		$art->art_sn_parent_articolid = $this->getPost('art_sn_parent_articolid');
		$art->art_sn_denumire = $this->getPost('det_denumire');
		$art->art_sn_cant = $this->getPost('child_art_sn_cant');
		$art->art_sn_serie = strtoupper($this->getPost('child_art_sn_serie'));
		$art->save();
	
		$art_sn_id = $art->art_sn_id;
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['art_sn_id'] = $art_sn_id;
	
		return json_encode($this->response);
	}
	
	protected function DeleteDetArtSn(){
		DboArt_sn::strictFields(false);
		$a = DboArt_sn::finder()->findBySql("UPDATE art_sn set isActive=0 WHERE art_sn_id = '" . $this->getPost("child_art_sn_id") . "'");
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	

	protected function exportListaInventar(){
	    
	    //search_inventar
	    
	    //$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $where_furnizor = ($this->getPost('furnizorid') != "") ? " WHERE t.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";
	    
	    $select = "select t.*, IF( ISNULL(cp.catName), c.catName, CONCAT(cp.catName, '/', c.catName)) AS depozit, f.nume AS furnizor FROM (
                    SELECT a.articolid, 1 as unic, a.denumire, a.cod_ext, v.cant, v.depozit, '' as serie, '' as explicatii, a.isActive, a.furnizorid
                        FROM articole a 
                        LEFT JOIN v_stocuri v ON v.articolid = a.articolid
                    UNION
                    SELECT sn.art_sn_articolid, 0 as unic, ar.denumire, ar.cod_ext, sn.art_sn_cant, sn.art_sn_depozit, sn.art_sn_serie, sn.art_sn_explicatii, 1 AS isActive, ar.furnizorid 
                        FROM art_sn sn 
                        LEFT JOIN articole ar ON sn.art_sn_articolid = ar.articolid WHERE sn.isActive = 1 AND sn.art_sn_iesit < sn.art_sn_cant AND ar.isActive = 1
                    ) as t
                    LEFT JOIN articole a ON t.articolid = a.articolid
                    LEFT JOIN category_value c ON t.depozit = c.catID
                    LEFT JOIN category_value cp ON c.parent = cp.catID
                    LEFT JOIN furnizori f ON t.furnizorid = f.furnizorid
                    WHERE t.cant != 0 AND t.isActive = 1
                    ORDER BY t.depozit, t.denumire ASC";
	    
	    //echo $select . "<br>";
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    
	    $data = array();
	    $articolid = '';
	    $show_total = false;
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){
	            $i++;
	            
	            if ($articolid != $p->articolid){
	                //produs nou
	                
	                //afisez totalul de la produsele anterioare
	                /*
	                if($show_total == true){
	                    $data[] = array (
	                        //'inv_id' => '',
	                        'articolid' => '',
	                        'denumire' => 'TOTAL',
	                        'cant' => number_format($total, 2, '.', ''),
	                        'depozit' => '',
	                        'explicatii' => '',
	                        'culoare' => '',
	                        'furtune' => '',
	                        'aspiratie' => ''
	                    );
	                    $show_total = false;
	                }
	                */
	                
	                //initializez totalul
	                $total = 0;
	                
	                $data[] = array (
	                    //'inv_id' => $p->inv_id,
	                    'articolid' => $p->articolid,
	                    'cod furnizor' => $p->cod_ext,
	                    'denumire' => cleanText($p->denumire),
	                    'serie' => cleanText($p->serie),
	                    'cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                    'depozit' => $p->depozit,
	                    'explicatii' => '',
	                    'culoare' => '',
	                    'furtune' => '',
	                    'aspiratie' => '',
	                    'furnizor' => $p->furnizor
	                );
	                
	                $articolid = $p->articolid;
	                $inv_id = $p->inv_id;
	                $total = $p->cant;
	                
	            }
	            else{
	                //
	                if($p->unic == 1){
	                    // este pozitie noua in inventar
	                    $inv_id = $p->inv_id;
	                    $total = $total + $p->cant;
	                    $show_total = true;
	                    
	                    $data[] = array (
	                        //'inv_id' => $p->inv_id,
	                        'articolid' => $p->articolid,
	                        'cod furnizor' => $p->cod_ext,
	                        'denumire' => cleanText($p->denumire),
	                        'serie' => cleanText($p->serie),
	                        'cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                        'depozit' => $p->depozit,
	                        'explicatii' => '',
	                        'culoare' => '',
	                        'furtune' => '',
	                        'aspiratie' => '',
	                        'furnizor' => $p->furnizor
	                    );
	                }
	                else{
	                    // acelasi produs cu serii
	                    
	                    $obs = unserialize(stripslashes($p->explicatii));
	                    $obs = str_replace("rn", "<br />", $obs);
	                    $det = '';
	                    $furtune = '';
	                    $aspiratie = '';
	                    $culoare = '';
	                    $explicatii = '';
	                    //$inv_id = '';
	                    
	                    if ($obs){
	                        foreach ($obs as $id=>$val){
	                            if($id == 'explicatii') $explicatii = $val;
	                            if($id == 'furtune') $furtune = $val;
	                            if($id == 'aspiratie') $aspiratie = $val;
	                            if($id == 'culoare') $culoare = $val;
	                        }
	                    }
	                    
	                    $data[] = array (
	                        //'inv_id' => $p->inv_id,
	                        'articolid' => $p->articolid,
	                        'cod furnizor' => $p->cod_ext,
	                        'denumire' => cleanText($p->denumire),
	                        'serie' => cleanText($p->serie),
	                        'cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                        'depozit' => $p->depozit,
	                        'explicatii' => $explicatii,
	                        'culoare' => $culoare,
	                        'furtune' => $furtune,
	                        'aspiratie' => $aspiratie,
	                        'furnizor' => $p->furnizor
	                    );
	                }
	            }
	        }
	    }
	    else{
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu exista date despre inventarul precedent.";
	        return json_encode($this->response);
	    }

	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	}
	
	
	protected function exportInventar(){
	    
	    //pentru inventarele procesate, inchise
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    //'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	    
	    //$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $where_furnizor = ($this->getPost('furnizorid') != "") ? " WHERE t.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";
	    
	    $select = "select t.* FROM (
                    SELECT i.inv_id, i.articolid, 1 as unic, i.denumire, i.cant, i.depozit, '' as serie, '' as explicatii, i.procesat, i.inv_m_id  FROM inventar i
                    UNION
                    SELECT sn.inv_id, sn.art_sn_articolid, 0 as unic, sn.art_sn_denumire, sn.art_sn_cant, sn.art_sn_depozit, sn.art_sn_serie, sn.art_sn_explicatii, iv.procesat, iv.inv_m_id
                      FROM art_sn sn LEFT JOIN inventar iv ON iv.inv_id = sn.inv_id WHERE sn.isActive = 1 AND sn.inv_id > 0
                    ) as t
                    LEFT JOIN articole a ON t.articolid = a.articolid
                    LEFT JOIN category_value c ON t.depozit = c.catID
                    WHERE t.inv_m_id = '" . $this->getPost('inv_m_id') . "'
                    ORDER BY t.articolid, inv_id asc";
	    
	    //echo $select
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    
	    $data = array();
	    $articolid = '';
	    $show_total = false;
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){
	            $i++;
	            
	            if ($articolid != $p->articolid){
	                //produs nou
	                
	                //afisez totalul de la produsele anterioare
	                if($show_total == true){
	                    $data[] = array (
	                        //'inv_id' => '',
	                        'articolid' => '',
	                        'denumire' => 'TOTAL',
	                        'cant' => number_format($total, 2, '.', ''),
	                        'depozit' => '',
	                        'explicatii' => '',
	                        'culoare' => '',
	                        'furtune' => '',
	                        'aspiratie' => ''
	                    );
	                    $show_total = false;
	                }
	                
	                //initializez totalul
	                $total = 0;
	                
	                $data[] = array (
	                    //'inv_id' => $p->inv_id,
	                    'articolid' => $p->articolid,
	                    'denumire' => cleanText($p->denumire),
	                    'cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                    'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	                    'explicatii' => '',
	                    'culoare' => '',
	                    'furtune' => '',
	                    'aspiratie' => ''
	                );
	                
	                $articolid = $p->articolid;
	                $inv_id = $p->inv_id;
	                $total = $p->cant;
	                
	            }
	            else{
	                //
	                if($p->unic == 1){
	                    //echo $articolid . '-' . $inv_id . ';';
	                    // este pozitie noua in inventar
	                    $inv_id = $p->inv_id;
	                    $total = $total + $p->cant;
	                    $show_total = true;
	                    
	                    $data[] = array (
	                        //'inv_id' => $p->inv_id,
	                        'articolid' => $p->articolid,
	                        'denumire' => cleanText($p->denumire),
	                        'cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                        'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	                        'explicatii' => '',
	                        'culoare' => '',
	                        'furtune' => '',
	                        'aspiratie' => ''
	                    );
	                }
	                else{
	                    // acelasi produs cu serii
	                    
	                    $obs = unserialize(stripslashes($p->explicatii));
	                    $obs = str_replace("rn", "<br />", $obs);
	                    $det = '';
	                    $furtune = '';
	                    $aspiratie = '';
	                    $culoare = '';
	                    $explicatii = '';
	                    //$inv_id = '';
	                    
	                    if ($obs){
	                        foreach ($obs as $id=>$val){
	                            if($id == 'explicatii') $explicatii = $val;
	                            if($id == 'furtune') $furtune = $val;
	                            if($id == 'aspiratie') $aspiratie = $val;
	                            if($id == 'culoare') $culoare = $val;
	                        }
	                    }
	                    
	                    $data[] = array (
	                        //'inv_id' => $p->inv_id,
	                        'articolid' => '-',
	                        'denumire' => '- ' . $p->serie,
	                        'cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                        'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	                        'explicatii' => $explicatii,
	                        'culoare' => $culoare,
	                        'furtune' => $furtune,
	                        'aspiratie' => $aspiratie
	                    );
	                }
	            }
	        }
	    }
	    else{
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu exista date despre inventarul precedent.";
	        return json_encode($this->response);
	    }
	    
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	}
	
	
	protected function diferenteInventar_detaliu(){
	    
	    DboMiscari::strictFields(true);
	    $fp = DboMiscari::finder(array("miscari_id"))->findBytipAndtip_idAndisActive("INV", $this->getPost('inv_m_id'),1);
	    $miscare = $fp->miscari_id;
	    
	    //$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    //$where_furnizor = ($this->getPost('furnizorid') != "") ? " WHERE t.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";
	    
	    $select = "SELECT m.articolid, m.ext_articolid, m.denumire, m.serie, m.iesit, m.intrat, c.catName AS depozit
                    FROM miscari_det m LEFT JOIN category_value c ON m.depozit = c.catID
                    LEFT JOIN 
                    WHERE miscari_id = '" . $miscare . "' ORDER BY m.articolid ASC";
	    
	    //echo $select
	    DboMiscari_det::strictFields(true);
	    $fp = DboMiscari_det::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    
	    $data = array();
	    $articolid = '';
	    $show_total = false;
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){
	            $i++;
	            
	            if ($articolid != $p->articolid){
	                //produs nou
	                
	                //afisez totalul de la produsele anterioare
	                /*
	                if($show_total == true){
	                    $data[] = array (
	                        //'inv_id' => '',
	                        'articolid' => '',
	                        'denumire' => 'TOTAL',
	                        'diferenta' => number_format(($total_intrat - $total_iesit)),
	                        'intrat' => number_format($total_intrat),
	                        'iesit' => number_format($total_iesit),
	                        'depozit' => '',	                        
	                    );
	                    $show_total = false;
	                }
	                */
	                
	                //initializez totalul
	                $total = 0;
	                
	                $data[] = array (
	                    //'inv_id' => $p->inv_id,
	                    'articolid' => $p->articolid,
	                    'denumire' => cleanText($p->denumire),
	                    'diferenta' => number_format(($p->intrat - $p->iesit), 2, '.', ''),
	                    'intrat' => number_format($p->intrat, 2, '.', ''),
	                    'iesit' => number_format($p->iesit, 2, '.', ''),
	                    'depozit' => $p->depozit	                    
	                );	                
	                $articolid = $p->articolid;
	                $total_intrat = $p->intrat;
	                $total_iesit = $p->iesit;	                
	            }
	            else{
	                //
	                $inv_id = $p->inv_id;
	                $total_intrat = $total_intrat + $p->intrat;
	                $total_iesit = $total_iesit + $p->iesit;
	                $show_total = true;
	                
	                $data[] = array (
	                    //'inv_id' => $p->inv_id,
	                    'articolid' => $p->articolid,
	                    'denumire' => cleanText($p->denumire),
	                    'diferenta' => number_format(($p->intrat - $p->iesit), 2, '.', ''),
	                    'intrat' => number_format($p->intrat, 2, '.', ''),
	                    'iesit' => number_format($p->iesit, 2, '.', ''),
	                    'depozit' => $p->depozit
	                );		                
	            }
	        }
	    }
	    else{
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu exista diferente de inventar.";
	        return json_encode($this->response);
	    }
	    
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	}
	
	
	protected function diferenteInventar_general(){
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    
	    /*
	    DboMiscari::strictFields(true);
	    $fp = DboMiscari::finder(array("miscari_id"))->findBytipAndtip_idAndisActive("INV", $this->getPost('inv_m_id'),1);
	    $miscare = $fp->miscari_id;
	    */
	    
	    $select = "SELECT m.articolid, a.denumire, a.cod_ext, SUM(m.stoc_scriptic) AS scriptic, SUM(m.stoc_inventar) AS inventar, SUM(m.diferente) AS diferente, f.nume AS furnizor 
                    FROM stoc m
                    LEFT JOIN articole a ON a.articolid = m.articolid 
                    LEFT JOIN furnizori f ON f.furnizorid = a.furnizorid
                    GROUP BY m.articolid HAVING diferente != 0 ORDER BY m.articolid ASC";
	    
	    //echo $select
	    DboMiscari_det::strictFields(true);
	    $fp = DboMiscari_det::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);
	    
	    $data = array();
	    $articolid = '';
	    $show_total = false;
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){
	            
	            $data[] = array (
    	            'articolid' => $p->articolid,
	                'cod furnizor' => cleanText($p->cod_ext),
    	            'denumire' => cleanText($p->denumire),
    	            'scriptic' => number_format(($p->scriptic), 2, '.', ''),
    	            'inventar' => number_format($p->inventar, 2, '.', ''),
    	            'diferenta' => number_format($p->diferente, 2, '.', ''),
	                'furnizor' => cleanText($p->furnizor),
	            );
	            
	        }
	            
	    }
	    else{
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu exista diferente de inventar.";
	        return json_encode($this->response);
	    }
	    
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	}
	
	protected function corectieSoldInventar(){
	    //curat stoc
	    $sql = "DELETE FROM stoc WHERE depozit=0 AND stoc_initial=0 AND stoc_inventar=0 AND stoc_scriptic=0";
	    DboInventar::strictFields(true);
	    $inv = DboInventar::finder()->findBySql($sql);
	    
	    //resetez stocul scriptic
	    DboInventar::strictFields(true);
	    $inv = DboInventar::finder()->findBySql("UPDATE stoc SET stoc_scriptic = 0");
	    
	    $sql = "SELECT * FROM halmadent_process.transfer";
	    $inv = DboInventar::finder()->findAllBySql($sql);
	    
	    //print_r($inv);	    
	    
	    foreach($inv as $p){
	        //imperechez in stoc halmadent cantitatile dupa articolid si depozit
	        /*
	        DboStoc::strictFields(true);
	        $sql_s = "UPDATE halmadent_test.stoc htstoc
                      SET htstoc.stoc_scriptic = '" . $p->stoc_scriptic . "' 
                      WHERE htstoc.articolid = '" . $p->articolid . "' AND htstoc.depozit = '" . $p->depozit . "'";
	        $st = DboStoc::finder()->findBySql($sql_s);
	        */
	        DboStoc::strictFields(false);
	        $man = DboStoc::finder()->findByarticolidAnddepozit($p->articolid,$p->depozit);
	        
	        if (count($man) > 0){
    	        $man->stoc_scriptic = $p->stoc_scriptic;
    	        $man->save();	        
	        
    	        //sterg din stoc process pozitia procesata
    	        DboMiscari::strictFields(true);
    	        $sql_t = "DELETE FROM halmadent_process.transfer 
                          WHERE articolid = '" . $p->articolid . "' AND depozit = '" . $p->depozit . "'";
    	        $st = DboMiscari::finder()->findBySql($sql_t);
	        }
	    }
	      
	    //aici adaug in halamdent test ce a mai ramas in process
	    $sql_st = "INSERT stoc (articolid, depozit, stoc_initial, stoc_scriptic) SELECT * from halmadent_process.transfer";
	    $st = DboMiscari::finder()->findBySql($sql_st);
	    
	    //sterg tot din process transfer
	    $sql_dt = "DELETE FROM halmadent_process.transfer";
	    $st = DboMiscari::finder()->findBySql($sql_dt);
	    
	}
	
	
	
	protected function NewInventar(){
	    
	    //search_inventar
	    
	    // doar pentru inventar in ziua respectiva, pastreaza stocul fix
	    // nu este valabil la modificare ulterioara inventar
	    
	    
	    DboInventar::strictFields(true);
	    $inv = DboInventar::finder()->findBySql("SELECT count(inv_id) AS nr_inv FROM inventar WHERE procesat = 0");
	    
	    /*
	    if($inv->nr_inv > 0){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Deja este generat un nou inventar.";
	        return json_encode($this->response);
	    }
	    */
	    
	    DboInventar_master::strictFields(true);	    
	    $pac = new DboInventar_master();
	    $pac->inv_data = date('Y-m-d');
	    $pac->save();
	    
	    $inv_id = $pac->inv_m_id;
	    $inv_data = date('d.m.Y', strtotime($pac->inv_data));
	    
	    $sql = "";
	    $sql .= "DELETE FROM stoc WHERE depozit=0 AND stoc_initial=0 AND stoc_inventar=0 AND stoc_scriptic=0;";
	   	    
	    //$sql .= "DELETE FROM v_stocuri where depozit=0 AND inventar=0 AND intrat=0 AND iesit=0;";
	    $sql .= "DROP TABLE transfer;";
	    $sql .= "CREATE TABLE transfer AS 
                SELECT t.articolid, t.depozit, SUM(t.stoc_initial) AS stoc_initial, SUM(t.stoc_scriptic) AS stoc_scriptic
                FROM (
                    SELECT articolid, depozit, SUM(stoc_initial) AS stoc_initial, 0 AS stoc_scriptic, 1 AS qry FROM stoc GROUP BY articolid, depozit
                  UNION
                    SELECT articolid, depozit, 0 AS inv, SUM(cant) AS stoc_scriptic, 2 as qry FROM v_stocuri GROUP BY articolid, depozit
                ) t
                GROUP BY t.articolid, t.depozit ORDER BY t.articolid ASC;";
	    /* sterg din transfer pozitiile cu valori pe 0 e*/
	    $sql .= "DELETE FROM transfer WHERE depozit=0 AND stoc_initial=0 AND stoc_scriptic=0;";
	    
	    
	    /* golesc tabela stoc */
	    $sql .= "TRUNCATE TABLE stoc;";
	    /* repopulez stoc cu valorile din transfer */
	    $sql .= "INSERT INTO stoc (articolid, depozit, stoc_initial, stoc_scriptic) SELECT articolid, depozit, stoc_initial, stoc_scriptic FROM transfer;";
	    /* sterg tabela transfer */
	    //$sql .= "DROP TABLE transfer;";
	    
	    //echo "1";
	    
	    $link  = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	    
	    /* execute multi query */
	    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	    if (!$mysqli->connect_error){
	        
	        foreach(explode(";", $sql) as $query){
	            $query = trim($query);
	            if (!empty($query) && $query != ";") {
	                //mysql_query($query);
	                $upd = $mysqli->query($query);
	                //echo $query;
	                if ($mysqli->error) {
	                    
	                }
	            }
	        }
	    }
	    mysqli_close( $link );	
	    
	    //echo "2";
	    
	    DboInventar::strictFields(false);
	    //dezactivez triggerul de inventar_delete
	    $a = DboInventar::finder()->findBySql('SET @emp_trigger = 0');
	    //$sql_a = "DELETE FROM inventar";
	    //$sql_a = "UPDATE inventar SET procesat = 1 WHERE inv_m_id = '" . $this->getPost("inv_m_id") . "'";
	    
	    
	    $sql_a = "DELETE FROM inventar WHERE procesat = 1";
	    
	    
	    //echo $sql_a;
	    $a = DboInventar::finder()->findBySql($sql_a);
	    //reactivez triggerul de inventar_delete
	    $a = DboInventar::finder()->findBySql('SET @emp_trigger = 1');
	    
	    DboArticole::strictFields(false);
	    $sql_b = "UPDATE articole SET inventariat = 0, inv = 0";
	    $b = DboArticole::finder()->findBySql($sql_b);
	    
	    DboArt_sn::strictFields(false);
	    $sql_c = "UPDATE art_sn SET inv_id = 0";
	    $c = DboArt_sn::finder()->findBySql($sql_c);	    
	    
	    DboStoc::strictFields(false);
	    $sql_d = "UPDATE stoc SET stoc_inventar = 0";
	    $d = DboStoc::finder()->findBySql($sql_d);   
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    $this->response['inv_id'] = $inv_id;
	    $this->response['inv_data'] = $inv_data;
	    return json_encode($this->response);
	    
	}
	
	
	
	protected function actualizareStocdinInventar(){   	    
	    
	    //search_inventar
	    
	    if($this->getPost("depozit_inventar") > 0){
	        $depozit = "AND depozit = '" . $this->getPost("depozit_inventar") . "'";
	        $stoc_depozit = "AND st.depozit = '" . $this->getPost("depozit_inventar") . "'";
	        $art_depozit = "AND art_sn_depozit = '" . $this->getPost("depozit_inventar") . "'";
	    }
	    else{
	        $depozit = "";
	        $stoc_depozit = "";
	        $art_depozit = "";
	    }
	    
	    DboStoc::strictFields(true);	    
	    $sql = "SELECT st.*, t.ext_articolid, t.denumire, t.pret, t.pretEuro, t.inv_id 
                FROM (SELECT s.*, a.ext_articolid, a.denumire, a.pret, a.pretEuro, i.inv_id 
                      FROM stoc s 
                      LEFT JOIN articole a ON s.articolid = a.articolid
                      LEFT JOIN inventar i ON s.articolid = i.articolid AND s.depozit = i.depozit AND i.procesat = 0
                      WHERE s.diferente <> 0 AND i.procesat = 0) t
                LEFT JOIN stoc st ON st.articolid = t.articolid WHERE st.diferente <> 0 " . $stoc_depozit . " GROUP BY st.stocid";
	    
	    //scos diferente, doar inventar
	    $sql = "SELECT st.*, t.ext_articolid, t.denumire, t.pret, t.pretEuro, t.inv_id
                FROM (SELECT s.*, a.ext_articolid, a.denumire, a.pret, a.pretEuro, i.inv_id
                      FROM stoc s
                      LEFT JOIN articole a ON s.articolid = a.articolid
                      LEFT JOIN inventar i ON s.articolid = i.articolid AND s.depozit = i.depozit AND i.procesat = 0
                      WHERE i.procesat = 0) t
                LEFT JOIN stoc st ON st.articolid = t.articolid WHERE st.diferente <> 0 " . $stoc_depozit . " GROUP BY st.stocid";
	    
	    //scos diferente, doar inventar
	    $sql = "SELECT st.*, t.ext_articolid, t.denumire, t.pret, t.pretEuro, t.inv_id
                FROM (SELECT s.*, a.ext_articolid, a.denumire, a.pret, a.pretEuro, i.inv_id
                      FROM stoc s
                      LEFT JOIN articole a ON s.articolid = a.articolid 
                      LEFT JOIN inventar i ON s.articolid = i.articolid AND s.depozit = i.depozit
                      ) t
                LEFT JOIN stoc st ON st.articolid = t.articolid WHERE st.diferente != 0 " . $stoc_depozit;
	    
	    $sql = "SELECT s.*, a.ext_articolid, a.denumire, a.pret, a.pretEuro, i.inv_id
                      FROM stoc s
                      LEFT JOIN articole a ON s.articolid = a.articolid
                      LEFT JOIN inventar i ON s.articolid = i.articolid AND s.depozit = i.depozit
                WHERE diferente != 0 " . $stoc_depozit;
	        	    
	    $st = DboStoc::finder()->findAllBySql($sql);  
	         
	    
	    if( count($st) > 0 ){
	        //am gasit diferente
	        
	        // se preiau diferentele si se introduc intr-o miscare
	        DboMiscari::strictFields(false);
	        $pac = new DboMiscari;
	        $pac->data = date('Y-m-d');
	        $pac->tip = 'INV';
	        $pac->tip_id = $this->getPost("inv_m_id");
	        $pac->status = 1;
	        $pac->isActive = 1;
	        $pac->save();
	        $miscari_id = $pac->miscari_id;
	        
	        //$update_miscari = DboMiscari::finder()->findBySql("UPDATE miscari SET tip_id = '" . $miscari_id . "' WHERE miscari_id = '" . $miscari_id . "'");
       	        
	        
	        foreach($st as $p){
	            //introduc ca iesire in miscari_det

    	            $md = new DboMiscari_det();
    	            $md->miscari_id = $miscari_id;            
    	            $md->articolid = $p->articolid;
    	            $md->ext_articolid = $p->ext_articolid;
    	            $md->denumire = $p->denumire;
    	            $md->iesit = ($p->diferente < 0) ? -1 * $p->diferente : 0;
    	            $md->intrat = ($p->diferente > 0) ? $p->diferente : 0;
    	            $md->depozit = $p->depozit;
    	            $md->pret = $p->pret;
    	            $md->pretEuro = $p->pretEuro;
    	            $md->save();

    	            // nu a fost trecut in inventar, deci stoc 0, si il introduc acum
    	            if(!is_numeric($p->inv_id) && $p->stoc_scriptic != 0){
    	                $inv = "INSERT INTO inventar (inv_m_id, articolid, denumire, depozit, cant) 
                                VALUES ('".$this->getPost("inv_m_id")."', '".$p->articolid."', '".$p->denumire."', '".$p->depozit."',0);";
    	                $ins_inv = DboInventar::finder()->findBySql($inv);
    	            }
	            
	            $stoc = DboStoc::finder()->findBySql("UPDATE stoc SET stoc_scriptic = stoc_scriptic + diferente WHERE stocid = '" . $p->stocid . "'");
	        }
	    };
	    
	    
	     //echo "1";
	     /*
	     $this->response['err'] = FALSE;
	     $this->response['msg'] = "Operatiune reusita !";
	     return json_encode($this->response);
	     exit;
	     */
	    
	    DboInventar::strictFields(false);
	    //dezactivez triggerul de inventar_delete
	    $a = DboInventar::finder()->findBySql('SET @emp_trigger = 0');
	    //$sql_a = "DELETE FROM inventar " . $depozit;
	    $sql_a = "UPDATE inventar SET procesat = 1 " . $depozit . " AND inv_m_id = '" . $this->getPost("inv_m_id") . "'";
	    $a = DboInventar::finder()->findBySql($sql_a);
	    //reactivez triggerul de inventar_delete
	    $a = DboInventar::finder()->findBySql('SET @emp_trigger = 1');
	    
	    // trebuie sa sterg doar ce a avut inventarid care s-a resetat mai sus
	    DboArticole::strictFields(false);
	    $sql_b = "UPDATE articole SET inventariat = 0, inv = 0";
	    $b = DboArticole::finder()->findBySql($sql_b);
	    
	    DboArt_sn::strictFields(false);
	    $sql_c = "UPDATE art_sn SET inv_id = 0 " . $art_depozit;
	    $c = DboArt_sn::finder()->findBySql($sql_c);
	    //echo $sql_c;
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	    
	    /*
	     * 
	     * atentie, la operatiuni repetate se pierde sirul stocurilor !!!!
	     * 
	     * 
	     * 
	     */
	    
	    
	    
	    
	}
	
	/*** END INVENTAR ***/
	
	
	
	
	
	protected function searchArticol1(){
		
		$sql1 = "
			SELECT a.articolid, a.ext_articolid, a.denumire, a.cod_int, a.cod_ext, a.um, a.pretEuro
			FROM articole a
			WHERE a.isActive = 1 
			AND denumire LIKE '%".$this->getPost('search')."%'  
			OR CAST(ext_articolid as CHAR) LIKE '%".$this->getPost('search')."%' 
			AND isActive = 1";
		$sql = "
			SELECT a.articolid, a.ext_articolid, a.denumire, a.cod_int, a.cod_ext, a.um, a.pretEuro
			FROM articole a
			WHERE denumire LIKE '%".$this->getPost('search')."%'
			OR ext_articolid LIKE '%".$this->getPost('search')."%'
			AND isActive = 1";
		
		$fp = DboArticole::finder()->findAllBySql($sql);
	
		$this->response['err'] = FALSE;
		$this->response['date'] = $fp;
		return json_encode($this->response);
	}
	
			
	protected function searchArticolCuCod(){//cuSAga
	
		$sql = "
			SELECT a.articolid, a.ext_articolid, a.denumire, a.cod_int, a.cod_ext, a.um, a.preteuro
			FROM articole a
			WHERE a.isActive = 1 AND denumire LIKE '%".$this->getPost('search')."%' OR CAST(articolid as CHAR) LIKE '%".$this->getPost('search')."%' AND ext_articolid = ''";
	
		$sql_SAGA = "
			SELECT '' AS articolid, cod AS ext_articolid, denumire, cod_bare AS cod_int, '' as cod_ext, um, '' as pretEuro
			FROM articole WHERE den_tip = 'Marfuri' AND denumire CONTAINING '".$this->getPost('search')."' OR cod CONTAINING '".$this->getPost('search')."'";
	
		//echo $sql;
		DboArticole::strictFields(true);
		$fp = DboArticole::finder()->findAllBySql($sql);
		$saga1 = new Saga(SAGA_HOST1);
		$sp1 = $saga1->getSaga($sql_SAGA);
		$saga2 = new Saga(SAGA_HOST2);
		$sp2 = $saga2->getSaga($sql_SAGA);
		
		//print_r($fp);
	
		$p_tot = array_merge((array)$fp, (array)$sp1, (array)$sp2);
				
		if( count($p_tot) > 0 ){
			foreach($p_tot as $p){		
				$data[] = array (
						'articolid' => $p->articolid,
						'ext_articolid' => $p->ext_articolid,
						'denumire' => $p->denumire,
				);
			}
		};
		$result = array_map("unserialize", array_unique(array_map("serialize", $data)));
	
		$this->response['err'] = FALSE;
		$this->response['date'] = $result;
		return json_encode($this->response);
	}
	
	
	protected function getArticol(){
	
		$articolid = ($this->getPost('articolid'));
		$ext_articolid = ($this->getPost('ext_articolid'));

		DboArticole::strictFields(true);
		$str_sql = "SELECT a.*, (a.dif + a.stoc + a.stoc1) AS stoc_final, c.catName
		            FROM articole a LEFT JOIN category_value c ON a.catID = c.catID
		            WHERE articolid = '".$articolid."' ";
		if ($ext_articolid != '') $str_sql .= "OR ext_articolid = '".$ext_articolid."' ";
		$str_sql .= " AND a.isActive = 1";

		$art = DboArticole::finder()->findBySQL($str_sql);
		$this->response['success'] = TRUE;
		$this->response['rows'] = $art;
		
		return json_encode($this->response);	
	}
	
	
	protected function loadGridDetArticol(){
				
		$data = array();
		// caut compunerea lui
		DboArticole::strictFields(true);
		//$str_sql = "SELECT a.* FROM articole a WHERE a.parent_id = '".$os->articolid."' AND a.isActive = 1";
		$str_sql = "select ad.art_det_id, a.articolid, a.ext_articolid, a.denumire, ad.art_det_pret, ad.art_det_cant, ad.art_det_pretEuro
					FROM articole a
					LEFT JOIN art_det ad ON ad.art_det_child = a.articolid
					WHERE ad.art_det_parent = '".$this->getPost('art_det_parent')."'";
		//echo $str_sql;
		$comp = DboArticole::finder()->findAllBySQL($str_sql);
		//print_r($comp);

		if (count($comp) > 0){
			foreach($comp as $p){
				$data[] = array (
						'art_det_id' => $p->art_det_id,
						'art_det_child' => $p->articolid,
						'art_det_ext_articolid' => $p->ext_articolid,
						'art_det_denumire' => $p->denumire,
						'art_det_pret' => number_format($p->art_det_pret, 2),
						'art_det_cant' => $p->art_det_cant,
						'art_det_pretEuro' => number_format($p->art_det_pretEuro, 2),
				);
			}
		};
				
		$this->response['success'] = TRUE;
		$this->response['data'] = $data;

		return json_encode($this->response);
	
	}
	
	
	protected function saveArticol(){		
	
		$this->valid->filled_out(array('denumire','furnizorid'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
	
		$this->valid->valid_number(array('pret'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Campul trebuie sa fie numeric.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		
		DboArticole::strictFields(false);		
		$articolid = $this->getPost('articolid');
		if($this->getPost("addArticol") == "true"){
		    $man = new DboArticole();
		}
		else{
		    $man = DboArticole::finder()->findByarticolid($this->getPost("articolid"));
		}
	
		
		//$man = ($this->getPost("articolid")) ? DboArticole::finder()->findByarticolid($this->getPost("articolid")) : new DboArticole();
	   
		//echo $this->getPost("articolid");
		
		$man->ext_articolid = $this->getPost('ext_articolid');
		$man->denumire = strtoupper(trim($this->getPost('denumire')));
		$man->dif = $this->getPost('dif');
		$man->catID = $this->getPost('catid');
		$man->furnizorid = $this->getPost('furnizorid');
		$man->cost = $this->getPost('cost');
		$man->pret = $this->getPost('pret');
		$man->pretEuro = $this->getPost('pretEuro');
		$man->garantie = $this->getPost('garantie');
		$man->serii = $this->getPost('serii');
		$man->um = $this->getPost('um');
		$man->cod_int = $this->getPost('cod_int') ? $this->getPost('cod_int') : '';
		$man->cod_ext = $this->getPost('cod_ext') ? strtoupper($this->getPost('cod_ext')) : '';
		$man->stoc_rec = $this->getPost('stoc_rec');
		$man->serie = strtoupper($this->getPost('serie'));
		$man->observatii = $this->getPost('observatii');
		$man->image = $this->getPost('image');
		//$man->dif = NULL;//($this->getPost('dif') == '') ? null : $this->getPost('dif');
		$man->save();
	
		$articolid = $man->articolid;
		
		
		/*
		//daca are si detaliu articol
		if ($this->getPost('art_det_denumire') != ''){
			
			$this->valid->filled_out(array('art_det_denumire'));
			if(!$this->valid->isValid()){
				$this->response['err'] = TRUE;
				$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
				$this->response['errFields'] = array_unique($this->valid->getErrFields());
				return json_encode($this->response);
			}
			
			$this->valid->valid_number(array('art_det_pretEuro'));
			if(!$this->valid->isValid()){
				$this->response['err'] = TRUE;
				$this->response['msg'] = "Campul trebuie sa fie numeric.";
				$this->response['errFields'] = array_unique($this->valid->getErrFields());
				return json_encode($this->response);
			}
			
			DboArticole::strictFields(false);
			$man = ($this->getPost("art_det_child")) ? DboArticole::finder()->findByarticolid($this->getPost("art_det_child")) : new DboArticole();
			
			//$man->parent_id = $this->getPost('articolid');
			$man->ext_articolid = $this->getPost('art_det_ext_articolid');
			$man->denumire = $this->getPost('art_det_denumire');
			$man->pret = $this->getPost('art_pret');
			$man->pretEuro = $this->getPost('art_det_pretEuro');
			$man->save();
			
			$det_articolid = $man->articolid;
			
			DboArt_det::strictFields(false);
			$det = ($this->getPost("art_det_id")) ? DboArt_det::finder()->findByart_det_id($this->getPost("art_det_id")) : new DboArt_det();
			
			$det->art_det_parent = ($this->getPost('art_det_parent')) ? $this->getPost('art_det_parent') : $articolid;
			$det->art_det_child = ($this->getPost('art_det_child')) ? $this->getPost('art_det_child') : $det_articolid;
			$det->art_det_cant = $this->getPost('art_det_cant');
			$det->art_det_pret = $this->getPost('art_det_pret');
			$det->art_det_pretEuro = $this->getPost('art_det_pretEuro');
			$det->save();
			
			//$det_articolid = $man->articolid;
		
			$this->response['art_det_id'] = $det->art_det_id;
			$this->response['art_det_child'] = $det->art_det_child;			
		}
		*/
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['articolid'] = $articolid;
	
		return json_encode($this->response);
	}
	
	
	public function addArticol($denumire, $um = "buc", $pret, $pretEuro, $furnizorid, $cod_ext, $listaid){
	    
	    DboArticole::strictFields(false);
	    $art = new DboArticole();
	    
	    if($listaid > 0){
	        //vine din lista de pret
	        DboListe_pret::strictFields(false);
	        $a = DboListe_pret::finder()->findBylistaid( $listaid );	        
	        $denumire = $a->denumire;
	        $cod_ext = strtoupper($a->cod_ext);
	        $pretEuro = $a->pretEuro;
	        
	        $art->furnizorid = $a->furnizorid;	
	    }
	    else{
	        $art->furnizorid = $furnizorid;
	    }
		
		$art->denumire = strtoupper($denumire);
		$art->cod_ext = strtoupper($cod_ext);
		$art->um = $um;
		$art->pret = $pret;
		$art->pretEuro = $pretEuro;
		$art->save();
		$articolid = $art->articolid;
		
		return $articolid;
	}
	
	
	protected function DeleteArticol(){	
	    
	    $isUsed = $this->isUsedArticol($this->getPost("articolid"));
	    
		if ($isUsed['count'] > 0){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Articolul apare in ".$isUsed['count']." inregistrari !\n" . $isUsed['result'];// . print_r($isUsed['result']);
			return json_encode($this->response);
		}
		else {
			DboArticole::strictFields(false);
			$a = DboArticole::finder()->findByarticolid( $this->getPost("articolid") );
			$a->isActive = 0;
			$a->save();
		
			$this->response['err'] = FALSE;
			$this->response['msg'] = "Operatiune reusita !";
			return json_encode($this->response);
		}
	}
	
	
	protected function SaveImage() {
	    
	    $ErrFields = array();
	    $err_msg = "Nu ati selectat articolul.";
	    
	    $this->valid->filled_out(array('articolid'));//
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
	    $upload_dir = UPLOAD_PATH . '/products/';
	    $upload_url = UPLOAD_PATH . '/products/';
	    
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
	    $upload_handler = new CustomUploadHandlerImaginiArticol($options);
	    
	}
	
	
	protected function saveDetArticol(){
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    if($this->getPost("addArticol") != "true"){
	        $this->valid->filled_out(array('art_det_child'));
	        //print_r($this->valid->getErrFields());
	        if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	        //print_r($ErrFields);
	    }
	    
	    $this->valid->filled_out(array('art_det_cant'));
	    //print_r($this->valid->getErrFields());
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    $child_articolid = $this->getPost('art_det_child');
	    if($this->getPost("addArticol") == "true"){
	        $gest = new PageGestiune();
	        $child_articolid = $this->addArticol($this->getPost('art_det_denumire'), 'buc', 0, 0, 0, '', 0);
	    }
	    
	    
	    DboArt_det::strictFields(false);
	    $art = ($this->getPost("art_det_id")) ? DboArt_det::finder()->findByart_det_id($this->getPost("art_det_id")) : new DboArt_det();
	    
	    $art->art_det_parent = $this->getPost('art_det_parent');
	    $art->art_det_child = $child_articolid;
	    $art->art_det_cant = $this->getPost('art_det_cant');
	    $art->save();
	    
	    $art_det_id = $art->art_det_id;
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['art_det_id'] = $art_det_id;
	    
	    return json_encode($this->response);
	}
	
	
	protected function DeleteDetArticol(){	
		DboArt_det::strictFields(false);
		$a = DboArt_det::finder()->findByart_det_id( $this->getPost("art_det_id") );
		$a->delete();
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	public function getStoc1($articolid){
		//$articolid = $this->getPost('articolid');
		//$comp = $this->getPost('comp');
	
	    $os = DboArticole::finder(array('dif+stoc+stoc1'=>'stoc'))->findByarticolid($articolid);
		$stoc = (!empty($os->stoc)) ? $os->stoc : '0';
		/*
			if ($os->ext_articolid <> ''){
			$stoc = $this->getSagaStoc($os->ext_articolid, $comp);
			}
			*/
		//echo $os->ext_articolid;
	
		//$this->response['err'] = FALSE;
		//$this->response['stoc'] = $stoc;
		return $stoc;//json_encode($this->response);
	}
	
	protected function getStoc(){
	    $articolid = $this->getPost('articolid');
	    $net = $this->getPost('net');
	    
	    $gestiune = new PageGestiune();
	    $stoc = $this->calculStoc($articolid, $net);
	    
	    $this->response['err'] = FALSE;
	    $this->response['stoc'] = $stoc;
	    return json_encode($this->response);
	}
	
	
	public function calculStoc($articolid, $net = 0){
	    
	    $sql = "SELECT COALESCE(a.inv + v.intrat - v.iesit + a.dif, 0) AS stoc, v.rezervat AS rezervat
                FROM articole a LEFT JOIN v_stocuri v ON a.articolid = v.articolid 
                WHERE a.articolid = '" . $articolid . "'";
	    
	    $sql = "SELECT COALESCE(sum(cant), 0) AS stoc, r.rezervat AS rezervat
                FROM articole a
                LEFT JOIN v_stocuri v ON a.articolid = v.articolid
                LEFT JOIN v_rezervari r ON a.articolid = r.articolid
                WHERE a.articolid = '" . $articolid . "'";       
	    
	    $os = DboArticole::finder()->findBySql($sql);
	    //$stoc = (!empty($os->stoc) && $os->stoc >= 0) ? $os->stoc : '0';
	    
	    if($net == 0){
	        $stoc = (!empty($os->stoc) && $os->stoc - $os->rezervat >= 0) ? $os->stoc - $os->rezervat : '0';
	    }
	    else{
	        $stoc = (!empty($os->stoc) && $os->stoc >= 0) ? $os->stoc : '0';
	    }
	    //echo $net;
	    return number_format($stoc,2);//json_encode($this->response);
	}
	
	
	
	
	
	public function searchSerie(){
	    $search_key = $this->getPost("search_key");
	    
	    $data = array();
	    
	    DboArticole::strictFields(true);
	    if(strlen(trim($search_key)) > 0){
       
	        $select = "SELECT asn.art_sn_depozit AS depozit, asn.art_sn_id, asn.art_sn_serie, a.* 
                       FROM art_sn asn LEFT JOIN articole a ON asn.art_sn_articolid = a.articolid 
                       WHERE asn.art_sn_serie LIKE '%" . $search_key . "'";
	        
	        $art = DboArticole::finder()->findAllBySql($select);
	        
	        if(count($art) > 0){
	            
	            $an = $this->getRep("Gest","Depozite");
	            $depozite[0] = array('denumire'=>'');
	            foreach ($an as $dep){
	                $depozite[$dep->catID] = array(
	                    'denumire' => $dep->denumire
	                );
	            }
	            
	            
	            foreach($art as $p){
	                $data[] = array (
	                    'id' => $p->articolid,
	                    'value' => $p->art_sn_serie,
	                    'denumire' => htmlspecialchars_decode($p->denumire),
	                    'cost' => $p->cost,
	                    'pret' => $p->pret,
	                    'pretEuro' => $p->pretEuro,
	                    'um' => $p->um,
	                    'stoc' => $p->stoc,
	                    'ext_articolid' => $p->ext_articolid,
	                    'catID' => $p->catID,
	                    'producator' => $p->producator,
	                    'cod_ext' => strtoupper($p->cod_ext),
	                    'depozit' => $p->depozit,
	                    'depozitName' => !is_null($p->depozit) ? $depozite[$p->depozit]['denumire'] : '',
	                    'art_sn_id' => $p->art_sn_id,
	                    'serie' => $p->art_sn_serie
	                );
	            }
	        }
	    }
	    //print_r($art);
	    //$date = (!empty($art)) ? $art : [];
	    //$cleaned = htmlspecialchars_deep($date);
	    //return $data;
	    $this->response['date'] = $data;
	    return json_encode($this->response);
	} 
	
		
	/************** MISCARI ****************/
	
	protected function sendToMiscari(){
		
		DboMiscari::strictFields(true);
	    $select = "SELECT miscari_id FROM miscari WHERE tip = 'CO' AND tip_id = '" . $this->getPost("comandaid") . "' AND isActive = 1";
	    $md = DboMiscari::finder()->findAllBySql($select);
	    if(count($md) > 0){
	        $this->response['err'] = FALSE;
	        return json_encode($this->response);
	    }
       
        DboComenzi::strictFields(true);
        $select = "SELECT c.*, d.*
                  FROM comenzi c JOIN comenzi_det d ON c.comandaid = d.comandaid
                  WHERE c.comandaid = '".$this->getPost("comandaid")."' AND d.isActive = 1";
        $cp = DboComenzi::finder()->findAllBySql($select);
        
        //print_r($sp);
        DboComenzi::strictFields(true);
        $select = "SELECT c.* FROM comenzi c WHERE c.comandaid = '".$this->getPost("comandaid")."'";
        $cp = DboComenzi::finder()->findBySql($select);

        DboComenzi_det::strictFields(true);
        $select = "SELECT d.* FROM comenzi_det d WHERE d.comandaid = '".$this->getPost("comandaid")."' AND d.isActive = 1";
        $sp = DboComenzi::finder()->findAllBySql($select);
        
        if(count($sp) == 0){
            $this->response['err'] = TRUE;
            $this->response['msg'] = "Nici un produs adaugat in aceasta comanda!";
            return json_encode($this->response);
        }

        
        DboMiscari::strictFields(false);
        $ms = new DboMiscari();
        
        $ms->tip = "CO";
        $ms->tip_id = $cp->comandaid;
        $ms->partener = $cp->clientid;
        $ms->data_livrare = $cp->valabil;
        $ms->save();
        $miscari_id = $ms->miscari_id;
        
        
        DboMiscari_det::strictFields(false);
        //$m = new DboMiscari_det();
	    foreach($sp as $p){    
	        $m = new DboMiscari_det();
	        $m->miscari_id = $miscari_id;
	        $m->det_id = $p->comanda_det_id;
	        $m->articolid = $p->articolid;
	        $m->ext_articolid = $p->ext_articolid;
	        $m->denumire = stripslashes($p->denumire);
	        $m->serie = strtoupper($p->serie);
	        $m->serie_pv = strtoupper($p->serie_pv);
	        $m->comandat = $p->cant;
	        $m->comanda = $p->comanda;
	        //$m->garantial = $p->garantial;
	        //$m->claimid = $p->claimid;
	        $m->art_sn_id = $p->art_sn_id;
	        $m->pret = $p->pret;
	        $m->pretEuro = $p->pretEuro;
	        $m->intrat = 0;
	        $m->observatii = cleanText($p->observatii);
	        $m->save();
	        
	        //adaug miscare_det_id in comenzi_det
	        $sql_com = "UPDATE comenzi_det SET miscari_det_id = '".$m->miscari_det_id."' WHERE comanda_det_id = '" . $p->comanda_det_id . "'";
	        $sp = DboComenzi_det::finder()->findBySql($sql_com);	    
	    }	

	    DboComenzi::strictFields(true);
	    $sql = "UPDATE comenzi SET status = 1 WHERE comandaid = '" . $this->getPost("comandaid") . "'";
	    $sp = DboComenzi::finder()->findBySql($sql);	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    //$this->response['id'] = $pac->id;
	    return json_encode($this->response);
	}
	
		
	protected function loadGridMiscari(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $status = $this->getPost('status');
	    if (is_array($status)) {
	        $finalizate = " AND (m.status IN (" . implode(",", $status) . ")) ";//(is_array($status)) ? " AND (status IN (" . implode(",", $status) . ")) " : "";
	    } else {
	        $finalizate = ($status != '') ? " AND m.status = '".$status."' " : "";
	    }	    

	    $select = "
			SELECT m.miscari_id, m.status, ao.nume AS nume_out, ai.nume AS nume_in, m.angajat_out, m.angajat_in, m.tip, m.tip_id, m.partener,
            m.observatii, c.nume AS nume_partener, m.data, (co.valabil) AS data_livrare, m.tip_id AS nr_doc, m.status AS stat
			FROM miscari m
            LEFT JOIN clienti c ON m.partener = c.clientid
            LEFT JOIN angajati ao ON m.angajat_out = ao.angajatid
            LEFT JOIN angajati ai ON m.angajat_in = ai.angajatid
            LEFT JOIN comenzi co ON co.comandaid = m.tip_id AND m.tip = 'CO'
			WHERE m.isActive = 1 AND m.tip != 'INV' " . $finalizate;	 
	    
	    $select = "
			SELECT m.miscari_id, m.status, ao.nume AS nume_out, ai.nume AS nume_in, m.angajat_out, m.angajat_in, m.tip, m.tip_id, m.partener,
            m.observatii, c.nume AS nume_partener, m.data, (co.valabil) AS data_livrare, m.tip_id AS nr_doc, m.status AS stat
			FROM miscari m
            LEFT JOIN clienti c ON m.partener = c.clientid
            LEFT JOIN angajati ao ON m.angajat_out = ao.angajatid
            LEFT JOIN angajati ai ON m.angajat_in = ai.angajatid
            LEFT JOIN comenzi co ON co.comandaid = m.tip_id AND m.tip = 'CO'
			WHERE m.isActive = 1 " . $finalizate;

	    DboMiscari::strictFields(true);
	    $fp = DboMiscari::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);
	    
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 1){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboMiscari::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);   
	    
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboMiscari::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }	    
	   
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        /*
	        $angajat = array();
	        DboAngajati::strictFields(true);
	        $sql = "SELECT angajatid, nume FROM angajati WHERE isActive=1";
	        $an = DboAngajati::finder()->findAllBySql($sql);
	        
	        for($i=0; $i<count($an); $i++){
	            $angajat[$an[$i]->angajatid] = " " . $an[$i]->nume;
	        }
	        */
	        
	        foreach($fp as $p){
	            //$nume_out = (strtr($p->angajat_out, $angajat) != '0') ? strtr($p->angajat_out, $angajat) : '';
	            //$nume_in = (strtr($p->angajat_in, $angajat) != '0') ? strtr($p->angajat_in, $angajat) : '';	            
	            
	            if ($p->status == 0) $stat = '<span class="icon-basket font-red large-icons with-tip status" title="Pregatire"></span>';
	            if ($p->status == 1) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Finalizata"></span>';
	            //if ($p->status == 2) $stat = '<span class="icon-clock font-blue large-icons with-tip status" title="Rezervata"></span>';

	            $data[] = array (
	                'miscari_id' => $p->miscari_id,
	                'stat' => $stat,
	                'data' => ($p->data) ? date_format(date_create($p->data),"d.m.Y") : '',
	                'data_livrare' => (is_null($p->data_livrare)) ? '' : date_format(date_create($p->data_livrare),"d.m.Y"),
	                'partener' => $p->partener,
	                'nume_partener' => cleanText($p->nume_partener),
	                'nume_out' => $p->nume_out,
	                'nume_in' => $p->nume_in,
	                'angajat_out' => $p->angajat_out,
	                'angajat_in' => $p->angajat_in,
	                'tip' => $p->tip,
	                'tip_id' => $p->tip_id,
	                'nr_doc' => ($p->tip == 'TR') ? $p->tip . $p->miscari_id : $p->tip . $p->tip_id,
	                'observatii' => cleanText($p->observatii),
	                'status' => $p->status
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

	
	protected function ValidDocument($tip, $numar){
	    
	    $valid = false;
	    
	    switch ($tip) {

	        case 'CO':
	            $cmd = DboComenzi::finder()->findBySql("SELECT * FROM comenzi WHERE comandaid = '" . $numar . "' AND isActive = 1 AND status < 1");
	            if(count($cmd) > 0) $valid = true;
	            break;
	        case 'FS':
	            $cmd = DboService::finder()->findBySql("SELECT * FROM service WHERE serviceid = '" . $numar . "' AND isActive = 1");
	            if(count($cmd) > 0) $valid = true;
	            break;
	        case 'SE':
	            $cmd = DboSolicitari::finder()->findBySql("SELECT * FROM solicitari WHERE solicitareid = '" . $numar . "' AND isActive = 1");
	            if(count($cmd) > 0) $valid = true;
	            break;
	        default:
	            $valid = true;				
	    }
	    
	    return $valid;
	    
	    
	}
	
	
	protected function saveMiscari(){
	    
	    $new_comanda = 0;
	    
	    if(!$this->getPost("miscari_id")){
	        if(!$this->ValidDocument($this->getPost("tip"), $this->getPost("tip_id"))){
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Nu gasesc acest numar document pentru tipul selectat.";
	            return json_encode($this->response);
	        }
	    }
	    
		// validez prima data drepturile pe CRUD
		DboMiscari::strictFields(false);
		if ($this->getPost("miscari_id")) {
			//$this->userPerm( $this->getPost("serviceid") );
			//$this->operationPerm(PERM_FISASERVICE, 'U');
			$pac = DboMiscari::finder()->findBymiscari_id($this->getPost("miscari_id"));
		}
		else {
			//$this->operationPerm(PERM_FISASERVICE, 'C');
			//se adauga miscare, verific daca nu cumva mai este deschisa o data
		    $sql = "SELECT count(miscari_id) AS numar FROM miscari WHERE tip = '" . $this->getPost("tip") . "' AND tip_id = '" . $this->getPost("tip_id") . "' AND isActive = 1";
		    DboService_det::strictFields(true);
		    $msc = DboService_det::finder()->findBySql($sql);
		    if($msc->numar > 0){
		        $this->response['err'] = TRUE;
		        $this->response['msg'] = "A fost deja generata o miscare pentru aceasta comanda!";
		        $this->response['errFields'] = array('tip','tip_id');
		        return json_encode($this->response);
		    }		    
		    
			$pac = new DboMiscari();
		}	

		//validez campurile
		$err = false;
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";

		if($this->getPost("tip") != 'INV'){
    		if($pac->angajat_in == 0){
    		    $this->valid->filled_out(array('angajat_in'));
    		    if(!$this->valid->isValid()) array_push($ErrFields, 'angajat_in');
    		}
		
    		if($pac->angajat_out == 0){
    		    $this->valid->filled_out(array('angajat_out'));
    		    if(!$this->valid->isValid()) array_push($ErrFields, 'angajat_out');
    		}
		}
		
		$this->valid->filled_out(array('data','tip','tip_id'));
		if(!$this->valid->isValid()) $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
		
		if($ErrFields) {
		    $this->response['err'] = TRUE;
		    $this->response['msg'] = $err_msg;
		    $this->response['errFields'] = $ErrFields;
		    return json_encode($this->response);
		}
		
		
		//echo $pac->data_livrare;
		
		if($pac->data_livrare === NULL){
		    //echo "null";
		}
		
		
		if($pac->status != $this->getPost('status')){
		    //inchid sau deschid miscarea
		    
		    //inchid miscarea, trec pe iesit cantitatile cu seriale
		    
		    if($pac->status == 0){
		        //inchid miscarea, trebuie sa trec pe iesiri toate produsele cu art_sn
		        $sql = "SELECT * FROM miscari_det WHERE miscari_id = '" . $this->getPost("miscari_id") . "'
		            AND art_sn_id > 0 AND isActive = 1";
		        DboMiscari_det::strictFields(TRUE);
		        $misc_det = DboMiscari_det::finder()->findAllBySql( $sql );
		        
		        if( count($misc_det) > 0 ){
		            foreach($misc_det as $md){		                
		                $art_sql = "UPDATE art_sn SET art_sn_iesit = art_sn_iesit + '" . $md->iesit . "' - '" . $md->intrat . "' WHERE art_sn_id = '" . $md->art_sn_id . "'";
		                //echo $art_sql;
		                $claim = DboArt_sn::finder()->findBySql($art_sql);	
		            }
		        }		        
		    }
		    
		    
		    //inchid miscarea, trec pe iesit cantitatile cu seriale
		    /*
		    if($this->getPost('status') == 1){
		        //inchid miscarea, trebuie sa trec pe iesiri toate produsele cu art_sn
		        $sql = "SELECT * FROM miscari_det WHERE miscari_id = '" . $this->getPost("miscari_id") . "' AND isActive = 1";
		        DboMiscari_det::strictFields(TRUE);
		        $misc_det = DboMiscari_det::finder()->findAllBySql( $sql );
		        
		        if( count($misc_det) > 0 ){
		            foreach($misc_det as $md){
		                $art_sql = "UPDATE art_sn SET art_sn_iesit = art_sn_iesit + '" . $md->iesit . "' - '" . $md->intrat . "' 
                        WHERE art_sn_articolid = '" . $md->articolid . "' AND art_sn_serie = '" . $md->serie . "'";
		                //echo $art_sql;
		                $claim = DboArt_sn::finder()->findBySql($art_sql);
		            }
		        }
		    }
		    */		    
		    
		    
		    if($pac->status == 1){
		        // doar daca este admin deschide o comanda inchisa
		        if($this->getRep('user','Acces') > 0){
		            $this->response['err'] = TRUE;
		            $this->response['msg'] = "Nu aveti drepturi pentru aceasta operatiune.";
		            $this->response['status'] = 1;
		            return json_encode($this->response);
		        }
		        
		        //deschid miscarea, trebuie sa scot din iesiri toate produsele cu art_sn
		        
		        $sql = "SELECT * FROM miscari_det WHERE miscari_id = '" . $this->getPost("miscari_id") . "'
		            AND art_sn_id > 0 AND isActive = 1";
		        DboMiscari_det::strictFields(TRUE);
		        $misc_det = DboMiscari_det::finder()->findAllBySql( $sql );
		        
		        if( count($misc_det) > 0 ){
		            foreach($misc_det as $md){
		                $art_sql = "UPDATE art_sn SET art_sn_iesit = art_sn_iesit - '" . $md->iesit . "' + '" . $md->intrat . "' WHERE art_sn_id = '" . $md->art_sn_id . "'";
		                $claim = DboArt_sn::finder()->findBySql($art_sql);
		            }
		        }
		        
		        /*
		        $sql = "SELECT * FROM miscari_det WHERE miscari_id = '" . $this->getPost("miscari_id") . "' AND isActive = 1";
		        DboMiscari_det::strictFields(TRUE);
		        $misc_det = DboMiscari_det::finder()->findAllBySql( $sql );
		        
		        if( count($misc_det) > 0 ){
		            foreach($misc_det as $md){
		                $art_sql = "UPDATE art_sn SET art_sn_iesit = art_sn_iesit - '" . $md->iesit . "' + '" . $md->intrat . "' 
                                    WHERE art_sn_articolid = '" . $md->articolid . "' AND art_sn_serie = '" . $md->serie . "'";
		                $claim = DboArt_sn::finder()->findBySql($art_sql);
		            }
		        }
		        */
		    }
		}
		
		if($this->getPost('tip') != 'INV'){
		  $pac->angajat_out = (!$this->getPost("angajat_out")) ? $pac->angajat_out : $this->getPost("angajat_out");//$angajat_out;
		}
		$pac->angajat_in = (!$this->getPost("angajat_in")) ? $pac->angajat_in : $this->getPost("angajat_in");;//$angajat_in;
		//$pac->data_livrare = ( $pac->data_livrare === NULL ) ? NULL : $pac->data_livrare;
		$pac->data = datefmt($this->getPost('data'), "Y-m-d");
		$pac->tip = $this->getPost('tip');
		$pac->tip_id = $this->getPost('tip_id');
		$pac->partener = $this->getPost('partener');
		$pac->status = $this->getPost('status');
		$pac->observatii = $this->getPost('misc_observatii');
		$pac->save();
		//echo '3';
		
		
		if ($pac->tip == "CO"){
		    //vine din comenzi
		    if($this->getPost('status') == 1){
    		    $sql = "SELECT * FROM miscari_det WHERE miscari_id = '" . $this->getPost("miscari_id") . "'
    		          AND ((iesit = 0 AND intrat = 0) OR iesit < comandat) AND isActive = 1";
    		    DboMiscari_det::strictFields(TRUE);
    		    $misc = DboMiscari_det::finder()->findBySql( $sql );
    		    
    		    if(count($misc) > 0){
    		        //$this->response['alert'] = "Nu ati pregatit toate cantitatile comandate!";
    		        $new_comanda = $this->splitComenzi($this->getPost("miscari_id"));
    		    }
    		    
    		    //modific statusul comenzii in facturare
    		    DboComenzi::strictFields(TRUE);    		   
    		    $sql = "UPDATE comenzi SET status = '2' WHERE comandaid = '" . $pac->tip_id . "' AND status < 3";
    		    $com = DboComenzi::finder()->findBySql( $sql );
		    }
		    if($this->getPost('status') == 0){
		        //repun statusul comenzii in aprovizionare
		        DboComenzi::strictFields(TRUE);
		        $sql = "UPDATE comenzi SET status = '1' WHERE comandaid = '" . $pac->tip_id . "' AND status < 3";
		        $com = DboComenzi::finder()->findBySql( $sql );
		    }
		}
					    
		
		/*
		 *  si in det_servicii
		 */
		/*
		DboService_det::strictFields(false);
				$det = DboService_det::finder()->findBydet_serviceid($this->getPost("det_serviceid"));

		if (!is_null($det)){
			$det->det_articolid = $this->getPost('articolid');
			//$det->det_denumire = $this->getPost('denumire');
			$det->det_cant = $this->getPost('iesit');
			$det->det_serie = $this->getPost('serie');
			$det->comanda = 2;
			$det->save();
		}
		*/
		
		if ($pac->tip == 'FS'){
		      
		        DboService::strictFields(true);
		        $select = "SELECT s.*, d.*, a.denumire AS det_denumire
                  FROM service s JOIN service_det d ON s.serviceid = d.serviceid 
                  LEFT JOIN articole a ON d.det_articolid = a.articolid
                  WHERE s.serviceid = '".$this->getPost("tip_id")."' AND d.det_articolid != '999999' AND d.isActive = 1";
		        
		        $select = "SELECT d.*, a.denumire AS det_denumire
                  FROM service_det d 
                  LEFT JOIN articole a ON d.det_articolid = a.articolid
                  WHERE d.serviceid = '".$this->getPost("tip_id")."' AND d.det_articolid != '999999' AND d.isActive = 1";
		        
		        $sp = DboService::finder()->findAllBySql($select);
		        //echo $select;
		        //print_r($sp);
		        /*
		        DboMiscari::strictFields(false);
		        $ms = new DboMiscari();
		        
		        $ms->tip = "FS";
		        $ms->tip_id = $this->getPost('tip_id');;//$sp[0]->tip_id;
		        $ms->partener = $sp[0]->clientid;
		        $ms->save();
		        */
		        
		        
		        /*
		        $miscari_id = $pac->miscari_id;;//$ms->miscari_id;
		        
		        DboMiscari_det::strictFields(false);
		        if( count($sp) > 0 ){
    		        foreach($sp as $p){
    		            
    		            $claim = DboService_claim::finder('claimid')->findByserviceid($this->getPost('tip_id'));
    		            //print_r($claim);
    		            //echo $claim->claimid;
    		            $claimid = ($claim) ? $claim->claimid : 0;
    		            
    		            
    		            $m = new DboMiscari_det();
    		            $m->miscari_id = $miscari_id;
    		            $m->det_id = $p->det_serviceid;
    		            $m->articolid = $p->det_articolid;
    		            $m->ext_articolid = $p->det_ext_articolid;
    		            $m->denumire = stripslashes($p->det_denumire);
    		            $m->serie = strtoupper($p->det_serie);
    		            $m->comandat = $p->det_cant;
    		            $m->garantial = $p->garantial;
    		            $m->claimid = $claimid;
    		            $m->pret = $p->det_pret;
    		            $m->pretEuro = $p->det_pretEuro;
    		            $m->intrat = 0;
    		            //$m->observatii = cleanText($p->observatii);
    		            $m->save();
    		        }
		        }
		        */
		        
		        //DboComenzi::strictFields(true);
		        //$sql = "UPDATE comenzi SET status = 1 WHERE comandaid = '" . $p->comandaid . "'";
		        //$sp = DboComenzi::finder()->findBySql($sql);
		}
		
		
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['id'] = $pac->miscari_id;
		$this->response['new_comanda'] = $new_comanda;
		return json_encode($this->response);
	}
	
	
	protected function splitComenzi($miscare_id)	{
	    
	    //caut im miscari_det produse_servicii care sunt diferite de comenzi_det
	    
	    $sql = "SELECT * FROM miscari_det WHERE miscari_id = '" . $miscare_id . "'
    		          AND ((iesit = 0 AND intrat = 0) OR iesit < comandat) AND isActive = 1";
	    DboComenzi_det::strictFields(TRUE);
	    $misc = DboComenzi_det::finder()->findAllBySql( $sql );
	    
	    if(count($misc) > 0){
	        
	        //creez prima data o noua comanda
	        //caut datele comenzii initiale
	        $sql = "SELECT c.* FROM comenzi c LEFT JOIN miscari m ON c.comandaid = m.tip_id WHERE m.miscari_id = '" . $miscare_id . "' AND c.isActive = 1";
	        DboComenzi::strictFields(TRUE);
	        $com = DboComenzi::finder()->findBySql( $sql );       
	        
	        //inserez comanda noua cu datele celei initiale in comenzi
	        $cm = new DboComenzi();
	        $cm->tip = $com->tip;
	        $cm->angajatid = $com->angajatid;
	        $cm->clientid = $com->clientid;
	        $cm->adresaid = $com->adresaid;
	        $cm->livrare_adresaid = $com->livrare_adresaid;
	        $cm->data = date('Y-m-d H:i');
	        $cm->plata = $com->plata;
	        $cm->solicitare = "diferente comanda " . $com->comandaid . "\r\n" . cleanText($com->solicitare);
	        //$cm->status = 1;
	        $cm->save();
	        $new_comanda = $cm->comandaid;
	        // end creare comanda
	        	        
	        
	        foreach($misc as $m){

	            $garantie = 0;
	            $gar_sql = "SELECT garantie FROM comenzi_det WHERE comanda_det_id = '" . $m->det_id . "'";
	            $gar = DboComenzi::finder()->findBySql( $gar_sql );
	            $garantie = $gar->garantie;	            

                //adaug si produsele in comanda noua generata
                $cmd = new DboComenzi_det();
                $cmd->comandaid = $cm->comandaid;
                $cmd->articolid = $m->articolid;
                $cmd->ext_articolid = $m->ext_articolid;
                $cmd->denumire = $m->denumire;
                $cmd->articolid = $m->articolid;
                $cmd->cant = $m->comandat - $m->iesit + $m->intrat;
                $cmd->pret = $m->pret;
				$cmd->pretEuro = $m->pretEuro;
                //$cmd->serie = $m->serie;
                //$cmd->serie_pv = $m->serie_pv;
                $cmd->observatii = $m->observatii;
                $cmd->art_sn_id = $m->art_sn_id;
                $cmd->garantie = $garantie;
                
                $cmd->save();
	            
	            //modific in comenzi_det si miscari_det cantitatea comandata initial = cant. iesita
	            if ($m->iesit == 0){
	                //sterg din miscarea initiala, nu s-a livrat nimic acum
	                $upd_misc_sql = "UPDATE miscari_det SET isActive = 0 WHERE miscari_det_id = '" . $m->miscari_det_id . "'";
	                //sterg din comanda initiala, nu s-a livrat nimic acum
	                $upd_com_sql = "UPDATE comenzi_det SET isActive = 0 WHERE miscari_det_id = '" . $m->miscari_det_id . "'";
	            }
	            else{
	                //modific in miscari_det cantitatea comandata initial = cant. iesita
	                $upd_misc_sql = "UPDATE miscari_det SET comandat = iesit WHERE miscari_det_id = '" . $m->miscari_det_id . "'";
	                // modific in comenzi_det cantitatea comandata initial = cant. iesita
	                $upd_com_sql = "UPDATE comenzi_det SET cant = '" . $m->iesit . "' WHERE miscari_det_id = '" . $m->miscari_det_id . "'";
	            }
	            $upd_misc = DboComenzi::finder()->findBySql( $upd_misc_sql );
	            $upd_com= DboComenzi::finder()->findBySql( $upd_com_sql );
	            
	        }
	    }	    

	    return $new_comanda;
	}
	
	
	protected function splitComenzi_initial($miscare_id)	{
	    
	    // functia initiala care avea ca optiuni inchidere comanda fara split si split
	    
	    $sql = "SELECT c.* FROM comenzi c LEFT JOIN miscari m ON c.comandaid = m.tip_id WHERE m.miscari_id = '" . $miscare_id . "' AND c.isActive = 1";
	    DboComenzi::strictFields(TRUE);
	    $com = DboComenzi::finder()->findBySql( $sql );
	    //echo $sql;
	    
	    /*
	     INSERT INTO menuship3
	     (headhash, menucardhash, menucathash, producthash)
	     SELECT
	     headhash, 'qqq', menucathash, producthash
	     FROM
	     menuship3
	     WHERE
	     menucardhash = 'aaa' ;
	     */
	    
	    if( $this->getPost("split_comenzi") == "1" ){
	        //inserez comanda noua in comenzi
	        $cm = new DboComenzi();
	        $cm->tip = $com->tip;
	        $cm->angajatid = $com->angajatid;
	        $cm->clientid = $com->clientid;
	        $cm->adresaid = $com->adresaid;
	        $cm->livrare_adresaid = $com->livrare_adresaid;
	        $cm->data = date('Y-m-d H:i');
	        $cm->plata = $com->plata;
	        $cm->solicitare = "diferente comanda " . $com->comandaid . "\r\n" . cleanText($com->solicitare);
	        $cm->save();
	        //echo $cm->comandaid;
	        //echo "fac split";
	    }
	    
	    //caut im miscari_det produse_servicii care sunt diferite de comenzi_det
	    
	    $sql = "SELECT * FROM miscari_det WHERE miscari_id = '" . $miscare_id . "'
    		          AND ((iesit = 0 AND intrat = 0) OR iesit != comandat) AND isActive = 1";
	    DboComenzi_det::strictFields(TRUE);
	    $misc = DboComenzi_det::finder()->findAllBySql( $sql );
	    
	    if(count($misc) > 0){
	        foreach($misc as $m){
	            if( $this->getPost("split_comenzi") == "1" ){
	                //adaug si produsele in comanda noua generata
	                $cmd = new DboComenzi_det();
	                $cmd->comandaid = $cm->comandaid;
	                $cmd->articolid = $m->articolid;
	                $cmd->ext_articolid = $m->ext_articolid;
	                $cmd->denumire = $m->denumire;
	                $cmd->articolid = $m->articolid;
	                $cmd->cant = $m->comandat - $m->iesit + $m->intrat;
	                $cmd->save();
	                //echo "aici";
	            }
	            
	            //modific in comenzi_det si miscari_det cantitatea comandata initial = cant. iesita
	            if ($m->iesit == 0){
	                //sterg din miscarea initiala, nu s-a livrat nimic acum
	                $upd_misc_sql = "UPDATE miscari_det SET isActive = 0 WHERE miscari_det_id = '" . $m->miscari_det_id . "'";
	                //sterg din comanda initiala, nu s-a livrat nimic acum
	                $upd_com_sql = "UPDATE comenzi_det SET isActive = 0 WHERE miscari_det_id = '" . $m->miscari_det_id . "'";
	            }
	            else{
	                //modific in miscari_det cantitatea comandata initial = cant. iesita
	                $upd_misc_sql = "UPDATE miscari_det SET comandat = iesit WHERE miscari_det_id = '" . $m->miscari_det_id . "'";
	                // modific in comenzi_det cantitatea comandata initial = cant. iesita
	                $upd_com_sql = "UPDATE comenzi_det SET cant = '" . $m->iesit . "' WHERE miscari_det_id = '" . $m->miscari_det_id . "'";
	            }
	            $upd_misc = DboComenzi::finder()->findBySql( $upd_misc_sql );
	            $upd_com= DboComenzi::finder()->findBySql( $upd_com_sql );
	            
	        }
	    }
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	
	protected function deleteMiscari()	{
		
		/*  -daca e pe o lucrare finalizata nu se sterge
		 *  -daca se sterge se modifica statutul articolului din fisa service, instalare, etc.
		 */		
		
		//$this->operationPerm(PERM_FISASERVICE, 'D');
		//$this->userPerm( $this->getPost("det_serviceid") );
		
	    $del = DboMiscari::finder()->findBymiscari_id($this->getPost('miscari_id'));
	    $del->isActive = 0;
	    $del->save();	    
	
		//$sql_man = sprintf("UPDATE miscari SET isActive = 0 WHERE miscari_id = '%s'", $this->getPost("miscari_id"));
		//$det = DboMiscari::finder()->findAllbySql($sql_man);
		
		$sql_man_det = sprintf("UPDATE miscari_det SET isActive = 0 WHERE miscari_id = '%s'", $this->getPost("miscari_id"));
		$det_man_det = DboMiscari_det::finder()->findAllbySql($sql_man_det);
		
		if ($del->tip == 'CO'){
		    //vine din comenzi, repun status comanda pe 0
    		$sql_man_det = sprintf("UPDATE comenzi SET status = 0 WHERE comandaid = '%s'", $del->tip_id);
    		$det_man_det = DboComenzi::finder()->findAllbySql($sql_man_det);
		}
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	
	
	
	protected function finalizareMiscari()	{
	    
	    /*  -daca e pe o lucrare finalizata nu se sterge
	     *  -daca se sterge se modifica statutul articolului din fisa service, instalare, etc.
	     */
	    
	    //$sql_man = sprintf("UPDATE miscari SET status = 1 WHERE miscari_id = '%s'", $this->getPost("miscari_id"));
	    //$det = DboMiscari::finder()->findAllbySql($sql_man);
	    DboMiscari::strictFields(FALSE);
	    $misc = DboMiscari::finder()->findBymiscari_id($this->getPost("miscari_id"));
	    $misc->status = 1;
	    $misc->save();    
	    
	    //echo $misc->tip;
	    //echo $misc->tip_id;
	    if ($misc->tip == "CO"){
	        //vine din comenzi, modific statusul comenzii
	        DboComenzi::strictFields(TRUE);
	        $sql = "UPDATE comenzi SET status = '2' WHERE comandaid = '" . $misc->tip_id . "'";
	        $com = DboComenzi::finder()->findBySql( $sql );
	    }	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	protected function loadGridMiscariDet(){
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    //'dez_dep_in_name' => (strtr($p->dez_dep_in, $depozit_name) != '0') ? strtr($p->dez_dep_in, $depozit_name) : '',
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    
	    
	    $select = "SELECT m.*, d.articolid AS dez_articolid, d.denumire AS dez_denumire, d.serie AS dez_serie, a.cod_ext, 
                   d.depozit_out, d.depozit_in, d.miscari_id AS dez_miscari_id, 
                   cv.catName AS den_depozit, an.angajatid, an.nume AS angajat 
                    FROM miscari_det m 
                    LEFT JOIN dezmembrari d ON m.dez_id = d.dez_id
                    LEFT JOIN dezmembrari_det dt ON dt.dez_id = m.dez_id
                    LEFT JOIN articole a ON a.articolid = dt.articolid
                    LEFT JOIN category_value cv ON m.depozit = cv.catID
                    LEFT JOIN angajati an ON m.angajatid = an.angajatid
                    WHERE m.miscari_id = '".$this->getPost('miscari_id')."' AND m.isActive = 1 AND m.miscari_id != 0";
	    
	    DboMiscari_det::strictFields(true);
	    $fp = DboMiscari_det::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);

	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            $diferente = ($p->iesit != $p->comandat) ? 'color:red;' : '';
	            $data[] = array (
                    'miscari_det_id' => $p->miscari_det_id,	                
                    'articolid' => $p->articolid,
	                'denumire' => cleanText($p->denumire),//"<span style=".$diferente.">" . utf8_encode(stripslashes($p->denumire)) . "</span>",//
                    'iesit' => number_format($p->iesit,2),
                    'intrat' => number_format($p->intrat,2),
                    'garantial' => $p->garantial,
	                'observatii' => $p->observatii,//cleanText($p->observatii),
	                'serie' => strtoupper($p->serie),
	                'serie_pv' => strtoupper($p->serie_pv),
                    'pret' => $p->pret,
                    'pretEuro' => $p->pretEuro,
                    'ext_articolid' => $p->ext_articolid,
	                'depozit' => $p->depozit,
	                'den_depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	                'comandat' => $p->comandat,
	                'det_id' => $p->det_id,
	                'intern' => $p->intern,
	                'dez_id' => $p->dez_id,
	                'dez_articolid' => $p->dez_articolid,
	                'dez_denumire' => $p->dez_denumire,
	                'dez_serie' => strtoupper($p->dez_serie),
	                'dez_dep_out' => $p->depozit_out,
	                'dez_dep_in' => $p->depozit_in,
	                'dez_miscari_id' => $p->dez_miscari_id,
	                'cod_ext' => strtoupper($p->cod_ext),
	                'claimid' => $p->claimid,
	                'dif' => $p->comandat - $p->iesit,
	                'angajatid' => $p->angajatid,
	                'angajat' => $p->angajat
	            );
	        }
	    };
	    
	    //print_r($data);
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	
	protected function saveMiscariDet_old(){
	    
	    // validez prima data drepturile pe CRUD
	    //DboMiscari_det::strictFields(FALSE);
	    	    
	    	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    
	    //fac validari care tin de utilizatori si drepturile pe operatiuni
	    DboMiscari_det::strictFields(FALSE);
	    if ($this->getPost("miscari_det_id")) {
	        
	        //caut comandaid
	        $sql = "SELECT tip_id FROM miscari WHERE miscari_id = '" . $this->getPost("miscari_id") . "' AND isActive = 1 AND tip NOT IN('TR','DZ','INV')";
	        $com = DboMiscari::finder()->findBySql($sql);
	        if($com && $com->tip_id > 0) {
	            //echo $com->tip_id;
	        }	
	        
	        $perm = $this->userPerm('comenzi', $com->tip_id);	
	        if(!$perm){
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Nu aveti drepturi pentru aceasta operatiune.";
	            exit(json_encode($this->response));
	        }
	        
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        $pac = DboMiscari_det::finder()->findBymiscari_det_id($this->getPost("miscari_det_id"));
	        $old_articolid = $pac->articolid;
	        $old_angajatid = $pac->angajatid;
	        $old_operatiune = $pac->operatiune;       
	        

	        if( $old_articolid != $this->getPost('articolid') && $old_angajatid != $this->getRep('user','UserID')){
	            //un alt user schimba articolul din miscari
	            
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Nu aveti drepturi pentru modificarea articolului.";
	            //$this->response['errFields'] = array_unique(array('intrat','iesit'));
	            return json_encode($this->response);
	            
	        }
	        $pac->operatiune = 'M'; //modificat
	        $pac->angajatid = $this->getRep('user','UserID');
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboMiscari_det();
	        
	        if($this->getPost("addArticol") != "true"){
	            //este din articole,
	            DboArticole::strictFields(true);
	            $sql = "SELECT a.denumire, a.ext_articolid, a.articolid, a.pret, a.pretEuro, ad.art_det_cant AS cant FROM art_det ad
                        LEFT JOIN articole a ON ad.art_det_child = a.articolid
                        WHERE art_det_parent = '" . $this->getPost('articolid') . "'";
	            $art_det = DboArticole::finder()->findAllBySql($sql);
	        }
	        $pac->operatiune = 'A'; //adaugat
	        $pac->angajatid = $this->getRep('user','UserID');
	    }
	    //fac validari care tin de utilizatori si drepturile pe operatiuni	    
	    

	    $this->valid->filled_out(array('depozit','articolid'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    $this->valid->valid_number(array('iesit','intrat','depozit'));	

	    
	    if($this->getPost("addArticol") != "true"){
	        $this->valid->filled_out(array('articolid'));
	        if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    }
	    
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Campul trebuie sa fie numeric.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }   
	    
	    if($this->getPost('intrat') == 0 && $this->getPost('iesit') == 0){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu ati completat cantitatea.";
	        $this->response['errFields'] = array_unique(array('intrat','iesit'));
	        return json_encode($this->response);
	    } 

	    
	    //validez stocul disponibil
	    DboClienti::strictFields(true);
	    $sql = "SELECT SUM(v.cant) AS stoc FROM v_stocuri v
                LEFT JOIN articole a ON a.articolid = v.articolid
                WHERE v.articolid = '" . $this->getPost('articolid') . "' AND v.depozit = '" . $this->getPost('depozit') . "'";
	    
	    $st = DboClienti::finder()->findBySql($sql);
	    $stoc = (count($st) > 0) ? $st->stoc : 0;
	    
	    if($stoc - $this->getPost('iesit') < 0 && $this->getPost('intrat') <= 0 && !$this->getPost('dezmembrare')){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu aveti stoc suficient pentru aceasta comanda.";
	        $this->response['errFields'] = array_unique(array('iesit'));
	        return json_encode($this->response);
	    } 
	    // end validare stoc disponibil
	   
	    
	    // validare serie articol
	    $art_sn_id = 0;
	    $check = $this->checkSerial($this->getPost('articolid'), $this->getPost('old_serie'), trim($this->getPost('serie')), $pac->iesit, $this->getPost('iesit'),'serie');
	    //print_r($check);
	    //echo $pac->art_sn_id;
	    
	    //daca este aceeasi serie are no=-1, daca este serie nou are no=
	    
	    $art_sn_id = 0;
	    if($check && !$check['error']){
	        $art_sn_id = $check['art_sn_id'];
	    }
	    else{
	        return json_encode($check);
	    }
	    
	   
	    
	    if( isset($art_det) && count($art_det) > 0 ){
	        //print_r($art_det);
	        foreach($art_det as $art){
	            //echo $art->art_det_id;
	            $pac = new DboComenzi_det();
	            $pac->comandaid = $this->getPost('comandaid');
	            $pac->articolid = $art->articolid;
	            $pac->ext_articolid = $art->ext_articolid;
	            $pac->denumire = $art->denumire;
	            $pac->cant = $art->cant * $this->getPost('cant');
	            $pac->pret = $art->pret;
	            $pac->pretEuro = $art->pretEuro;
	            $pac->garantie = $this->getPost('garantie');
	            $pac->save();
	        }
	    }
	    else{	      
	        $old_articolid = $pac->articolid;
    	    $pac->miscari_id = $this->getPost('miscari_id');
    	    //$pac->det_id = $this->getPost('det_id');
    	    $pac->articolid = $this->getPost('articolid');
    	    $pac->ext_articolid = $this->getPost('ext_articolid');
    	    $pac->denumire = $this->getPost('denumire');
    	    $pac->serie = strtoupper($this->getPost('serie'));
    	    $pac->serie_pv = ($this->getPost('serie') != '') ? strtoupper($this->getPost('serie')) : strtoupper($this->getPost('serie_pv'));
    	    $pac->iesit = $this->getPost('iesit');
    	    $pac->intrat = $this->getPost('intrat');
    	    $pac->comandat = ($this->getPost('comandat') != 0 ) ? $this->getPost('comandat') : $this->getPost('iesit');
    	    $pac->depozit = $this->getPost('depozit');
    	    $pac->pret = $this->getPost('pret');
    	    $pac->pretEuro = $this->getPost('pretEuro');
    	    $pac->garantial = $this->getPost('garantial');
    	    $pac->observatii = $this->getPost('observatii');
    	    $pac->intern = $this->getPost('intern') ? 1 : 0;
    	    $pac->art_sn_id = $art_sn_id;
    	    //$pac->dez_id = $dez_id;
    	    
    	    $pac->isActive = 1;
    	    $pac->save();
    	    
	    }
	    
	    $det_id = $pac->det_id;	    
	    
	    DboMiscari::strictFields(FALSE);
	    $misc = DboMiscari::finder()->findBymiscari_id( $pac->miscari_id );

	    // modific si in detalii comanda
	    /*
	    if ($misc->tip == "CO"){	        
	        //vine din comenzi, modific si detalii comanda
	        DboComenzi_det::strictFields(FALSE);	        
	        $sql = "UPDATE comenzi_det SET cant = '" . $this->getPost('iesit') . "', serie = '" . $this->getPost('serie') . "',
                    observatii = '" . $this->getPost('observatii') . "' 
                    WHERE comanda_det_id = '" . $pac->det_id . "'";
	        $com = DboComenzi_det::finder()->findBySql( $sql );
	    }
	    */
	    
	    // modific si in detalii comanda
	    if ($misc->tip == "CO"){
	        
	        DboComenzi_det::strictFields(false);
	        if ($det_id > 0) {
	            DboComenzi_det::strictFields(false);
	            $ds = DboComenzi_det::finder()->findBycomanda_det_id( $det_id );
	        }
	        else {
	            $ds = new DboComenzi_det();
	            $ds->comandaid = $misc->tip_id;
	        }

	        
	        if($ds->articolid != $pac->articolid){
	            //doar daca se modifica articolul, schimb si preturile
	            $ds->pret = $pac->pret;
	            $ds->pretEuro = $pac->pretEuro;	            
	        }
	        $ds->articolid = $pac->articolid;
	        $ds->ext_articolid = $pac->ext_articolid;
	        $ds->denumire = cleanText($pac->denumire);
	        $ds->cant = $pac->iesit - $pac->intrat; 
	        $ds->art_sn_id = $pac->art_sn_id;
	        $ds->serie = strtoupper($pac->serie);
	        $ds->serie_pv = ($this->getPost('serie') != '') ? strtoupper($this->getPost('serie')) : strtoupper($this->getPost('serie_pv'));
	        $ds->observatii = cleanText($pac->observatii);
	        $ds->save();
	        
	        if($det_id == 0){
	            //echo "crrez";
	            //a fost creat nou in fisa, fac update in miscari cu det_serviceid
	            $pac->det_id = $ds->comanda_det_id;
	            $pac->save();
	        }
	    }
	    
	    
	    // modific si in fisa service
	    if ($misc->tip == "FS"){     
	        
	        DboService_det::strictFields(false);
	        if ($det_id > 0) {
	            DboService_det::strictFields(false);
	            $ds = DboService_det::finder()->findBydet_serviceid( $det_id );
	        }
	        else {
	            $ds = new DboService_det();	            
	            $ds->service_man_id = $misc->tip_id; //$this->getPost('service_man_id');
	            $ds->det_data = $misc->data;
	            $ds->det_angajatid = $misc->angajat_in;
	        }	
	        
	        $ds->serviceid = $misc->tip_id;//$this->getPost('serviceid');
	        $ds->det_articolid = $pac->articolid;
	        $ds->det_ext_articolid = $pac->ext_articolid;
	        $ds->garantial = $pac->garantial;
	        $ds->det_cant = $pac->iesit - $pac->intrat;
	        $ds->det_pret = $pac->pret;
	        $ds->det_pretEuro = $pac->pretEuro;
	        $ds->det_serie = strtoupper($pac->serie);
	        //$ds->garantial = $pac->garantial;
	        $ds->save();	
	        
	        if($det_id == 0){
	            //echo "crrez";
	            //a fost creat nou in fisa, fac update in miscari cu det_serviceid
	            $pac->det_id = $ds->det_serviceid;
	            $pac->save();
	        }	        
	    }
	    
	    // sterg articolul daca a fost creat si nu mai este utilizat
	    //echo $old_articolid;
	    //echo $this->getPost('articolid');
	    if($old_articolid && $old_articolid != $this->getPost('articolid')){
	        //echo "ceva";
	        //$clean_articolid = $this->CleanUnusedArticol($old_articolid);
	    }
	  
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['miscari_det_id'] = $pac->miscari_det_id;
	    return json_encode($this->response);
	}
	
	
	
	protected function saveMiscariDet(){
	    
	    $det_id = 0;
	    
	    DboMiscari::strictFields(false);
	    $st = DboMiscari::finder(array('status'))->findBymiscari_id( $this->getpost('miscari_id') );
	    $status = $st->status;
	    
	    //if($this->getPost('status') == 1 && $this->getPost('miscari_det_id') != ''){
	    if($status == 1 && $this->getPost('miscari_det_id') != '' && $this->getRep('user','Acces') > 0){
	        //echo "nu este admin, modific seria";

	        if($this->getPost('serie') != '' && $this->getPost('iesit') > 0){
	            //echo "miscare inchisa, modific seria";
	            DboMiscari_det::strictFields(FALSE);
	            if ($this->getPost("miscari_det_id")) {
	                $pac = DboMiscari_det::finder()->findBymiscari_det_id($this->getPost("miscari_det_id"));
	                $pac->serie = strtoupper($this->getPost('serie'));
	                $pac->serie_pv = ($this->getPost('serie') != '') ? strtoupper($this->getPost('serie')) : strtoupper($this->getPost('serie_pv'));
	                $pac->save();
	                $det_id = $pac->det_id;
	                
	                if ($this->getPost('tip') == "CO" && $det_id > 0){
	                    DboComenzi_det::strictFields(false);
	                    $ds = DboComenzi_det::finder()->findBycomanda_det_id( $det_id );
	                    $ds->serie = strtoupper($this->getPost('serie'));
	                    $ds->serie_pv = ($this->getPost('serie') != '') ? strtoupper($this->getPost('serie')) : strtoupper($this->getPost('serie_pv'));
	                    $ds->save();
	                }
	                $this->response['err'] = True;
	                $this->response['msg'] = "Aceasta miscare este inchisa. A fost modificata doar seria echipamentului";
	                return json_encode($this->response);
	            }
	        }
	        
	    }
	    else if($this->getPost('miscari_det_id') == '' && $this->getPost('intrat') > 0 && $this->getRep('user','Acces') > 0){ //$this->getRep('user','Acces') > 0
	        //echo "miscare inchisa, adaug retur";
	        
	        //bag returul si in comanda
	        DboComenzi_det::strictFields(false);
	        $ds = new DboComenzi_det();
	        $ds->comandaid = $this->getPost('tip_id');
	        $ds->articolid = $this->getPost('articolid');
	        $ds->ext_articolid = $this->getPost('ext_articolid');
	        $ds->denumire = cleanText($this->getPost('denumire'));
	        $ds->cant = -1 * $this->getPost('intrat');
	        //$ds->art_sn_id = $pac->art_sn_id;
	        $ds->serie = strtoupper($this->getPost('serie'));
	        $ds->serie_pv = ($this->getPost('serie') != '') ? strtoupper($this->getPost('serie')) : strtoupper($this->getPost('serie_pv'));
	        $ds->observatii = cleanText($this->getPost('observatii'));
	        $ds->save();
	        $det_id = $ds->comanda_det_id;
	        
	        //adaug in miscari_det
	        $pac = new DboMiscari_det();
	        $articolid = $this->getPost('articolid');
	        $pac->miscari_id = $this->getPost('miscari_id');
	        $pac->articolid = $this->getPost('articolid');
	        $pac->det_id = $det_id;
	        $pac->ext_articolid = $this->getPost('ext_articolid');
	        $pac->denumire = $this->getPost('denumire');
	        $pac->serie = strtoupper($this->getPost('serie'));
	        $pac->serie_pv = ($this->getPost('serie') != '') ? strtoupper($this->getPost('serie')) : strtoupper($this->getPost('serie_pv'));
	        $pac->iesit = $this->getPost('iesit');
	        $pac->intrat = $this->getPost('intrat');
	        $pac->comandat = ($this->getPost('comandat') != 0 ) ? $this->getPost('comandat') : $this->getPost('iesit');
	        $pac->depozit = $this->getPost('depozit');
	        $pac->pret = $this->getPost('pret');
	        $pac->pretEuro = $this->getPost('pretEuro');
	        $pac->garantial = $this->getPost('garantial');
	        $pac->observatii = $this->getPost('observatii');
	        $pac->intern = $this->getPost('intern') ? 1 : 0;
	        $pac->operatiune = 'A'; //modificat
	        $pac->angajatid = $this->getRep('user','UserID');
	        $pac->save();
	        
	        //bag inapoi si seria venita retur
	        $sql = "UPDATE art_sn SET art_sn_iesit = art_sn_iesit - '" . $this->getPost("intrat") . "',
                    art_sn_rez = art_sn_rez - '" . $this->getPost("intrat") . "'
                    WHERE art_sn_articolid = '" . $this->getPost("articolid") . "' AND art_sn_serie = '" . $this->getPost("serie") . "'";
	        $com = DboMiscari::finder()->findBySql($sql);
	        
	        $this->response['err'] = false;
	        $this->response['msg'] = "Inregistrare reusita.";
	        return json_encode($this->response);	        
	       
	    }
	    //else if($this->getPost('status') == 1){
	    else if($this->getPost('tip') == 'CO' && $this->getPost('iesit') > 0 && $this->getPost('miscari_det_id') == '' && $this->getRep('user','Acces') > 0){
	        //echo 'vreau sa adaug';	        
	        $this->response['err'] = True;
	        $this->response['msg'] = "Nu puteti adauga pozitii intr-o comanda.";
	        return json_encode($this->response);
	    }
	    else{
	        //echo 'normal';
	        return $this->saveMiscariDet_second();
	    }
	    
	}
	
	
	
	
	protected function saveMiscariDet_second(){
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";	    
	    
	    //fac validari care tin de utilizatori si drepturile pe operatiuni
	    DboMiscari_det::strictFields(FALSE);
	    if ($this->getPost("miscari_det_id")) {
	        
	        //caut comandaid
	        $sql = "SELECT tip_id FROM miscari WHERE miscari_id = '" . $this->getPost("miscari_id") . "' AND isActive = 1 AND tip NOT IN('TR','DZ','INV')";
	        $com = DboMiscari::finder()->findBySql($sql);
	        if($com && $com->tip_id > 0) {
	            //echo $com->tip_id;
	        }
	        /*
	        $perm = $this->userPerm('comenzi', $com->tip_id);
	        if(!$perm){
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Nu aveti drepturi pentru aceasta operatiune.";
	            exit(json_encode($this->response));
	        }
	        */

	        $pac = DboMiscari_det::finder()->findBymiscari_det_id($this->getPost("miscari_det_id"));
	        $old_articolid = $pac->articolid;
	        $old_angajatid = $pac->angajatid;
	        $old_operatiune = $pac->operatiune;
	        
	        
	        if( $old_articolid != $this->getPost('articolid') && $old_angajatid != $this->getRep('user','UserID')){
	            //un alt user schimba articolul din miscari
	            
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Nu aveti drepturi pentru modificarea articolului.";
	            //$this->response['errFields'] = array_unique(array('intrat','iesit'));
	            return json_encode($this->response);
	            
	        }
	        $pac->operatiune = 'M'; //modificat
	        $pac->angajatid = $this->getRep('user','UserID');
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');	        
	        $pac = new DboMiscari_det();
	        
	        if($this->getPost("addArticol") != "true"){
	            //este din articole,
	            DboArticole::strictFields(true);
	            $sql = "SELECT a.denumire, a.ext_articolid, a.articolid, a.pret, a.pretEuro, ad.art_det_cant AS cant FROM art_det ad
                        LEFT JOIN articole a ON ad.art_det_child = a.articolid
                        WHERE art_det_parent = '" . $this->getPost('articolid') . "'";
	            $art_det = DboArticole::finder()->findAllBySql($sql);
	        }
	        $pac->operatiune = 'A'; //adaugat
	        $pac->angajatid = $this->getRep('user','UserID');
	    }
	    //fac validari care tin de utilizatori si drepturile pe operatiuni
	    
	    
	    $this->valid->filled_out(array('depozit','articolid'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    $this->valid->valid_number(array('iesit','intrat','depozit'));
	    
	    
	    if($this->getPost("addArticol") != "true"){
	        $this->valid->filled_out(array('articolid'));
	        if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    }
	    
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Campul trebuie sa fie numeric.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    
	    if($this->getPost('intrat') == 0 && $this->getPost('iesit') == 0){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu ati completat cantitatea.";
	        $this->response['errFields'] = array_unique(array('intrat','iesit'));
	        return json_encode($this->response);
	    }
	    
	    
	    //validez stocul disponibil
	    DboClienti::strictFields(true);
	    $sql = "SELECT SUM(v.cant) AS stoc FROM v_stocuri v
                LEFT JOIN articole a ON a.articolid = v.articolid
                WHERE v.articolid = '" . $this->getPost('articolid') . "' AND v.depozit = '" . $this->getPost('depozit') . "'";
	    
	    $st = DboClienti::finder()->findBySql($sql);
	    $stoc = ($st->stoc) ? $st->stoc : 0;
	    
	    if($stoc - $this->getPost('iesit') < 0 && $this->getPost('intrat') <= 0 && !$this->getPost('dezmembrare')){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu aveti stoc suficient pentru aceasta comanda.";
	        $this->response['errFields'] = array_unique(array('iesit'));
	        return json_encode($this->response);
	    }
	    // end validare stoc disponibil
	    
	    
	    // validare serie articol
	    $art_sn_id = 0;
	    $check = $this->checkSerial($this->getPost('articolid'), $this->getPost('old_serie'), trim($this->getPost('serie')), $pac->iesit, $this->getPost('iesit'),'serie');
	    //print_r($check);
	    //echo $pac->art_sn_id;
	    
	    //daca este aceeasi serie are no=-1, daca este serie nou are no=
	    
	    $art_sn_id = 0;
	    if($check && !$check['error']){
	        $art_sn_id = $check['art_sn_id'];
	    }
	    else{
	        return json_encode($check);
	    }
	    
	    
	    
	    if( isset($art_det) && count($art_det) > 0 ){
	        //print_r($art_det);
	        foreach($art_det as $art){
	            //echo $art->art_det_id;
	            $pac = new DboComenzi_det();
	            $pac->comandaid = $this->getPost('comandaid');
	            $pac->articolid = $art->articolid;
	            $pac->ext_articolid = $art->ext_articolid;
	            $pac->denumire = $art->denumire;
	            $pac->cant = $art->cant * $this->getPost('cant');
	            $pac->pret = $art->pret;
	            $pac->pretEuro = $art->pretEuro;
	            $pac->garantie = $this->getPost('garantie');
	            $pac->save();
	        }
	    }
	    else{
	        $old_articolid = $pac->articolid;
	        $pac->miscari_id = $this->getPost('miscari_id');
	        //$pac->det_id = $this->getPost('det_id');
	        $pac->articolid = $this->getPost('articolid');
	        $pac->ext_articolid = $this->getPost('ext_articolid');
	        $pac->denumire = $this->getPost('denumire');
	        $pac->serie = strtoupper($this->getPost('serie'));
	        $pac->serie_pv = ($this->getPost('serie') != '') ? strtoupper($this->getPost('serie')) : strtoupper($this->getPost('serie_pv'));
	        $pac->iesit = $this->getPost('iesit');
	        $pac->intrat = $this->getPost('intrat');
	        $pac->comandat = ($this->getPost('comandat') != 0 ) ? $this->getPost('comandat') : $this->getPost('iesit');
	        $pac->depozit = $this->getPost('depozit');
	        $pac->pret = $this->getPost('pret');
	        $pac->pretEuro = $this->getPost('pretEuro');
	        $pac->garantial = $this->getPost('garantial');
	        $pac->observatii = $this->getPost('observatii');
	        $pac->intern = $this->getPost('intern') ? 1 : 0;
	        $pac->art_sn_id = $art_sn_id;
	        //$pac->dez_id = $dez_id;
	        
	        $pac->isActive = 1;
	        $pac->save();
	        
	    }
	    
	    $det_id = $pac->det_id;
	    
	    DboMiscari::strictFields(FALSE);
	    $misc = DboMiscari::finder()->findBymiscari_id( $pac->miscari_id );
	    
	    // modific si in detalii comanda
	    /*
	     if ($misc->tip == "CO"){
	     //vine din comenzi, modific si detalii comanda
	     DboComenzi_det::strictFields(FALSE);
	     $sql = "UPDATE comenzi_det SET cant = '" . $this->getPost('iesit') . "', serie = '" . $this->getPost('serie') . "',
	     observatii = '" . $this->getPost('observatii') . "'
	     WHERE comanda_det_id = '" . $pac->det_id . "'";
	     $com = DboComenzi_det::finder()->findBySql( $sql );
	     }
	     */
	    //echo "ceva";
	    // modific si in detalii comanda
	    if ($misc->tip == "CO"){
	        
	        DboComenzi_det::strictFields(false);
	        if ($det_id > 0) {
	            DboComenzi_det::strictFields(false);
	            $ds = DboComenzi_det::finder()->findBycomanda_det_id( $det_id );
	        }
	        else {
	            $ds = new DboComenzi_det();
	            $ds->comandaid = $misc->tip_id;
	        }
	        
	        
	        if($ds->articolid != $pac->articolid){
	            //doar daca se modifica articolul, schimb si preturile
	            $ds->pret = $pac->pret;
	            $ds->pretEuro = $pac->pretEuro;
	        }
	        $ds->articolid = $pac->articolid;
	        $ds->ext_articolid = $pac->ext_articolid;
	        $ds->denumire = cleanText($pac->denumire);
	        $ds->cant = $pac->iesit - $pac->intrat;
	        $ds->art_sn_id = $pac->art_sn_id;
	        $ds->serie = strtoupper($pac->serie);
	        $ds->serie_pv = ($this->getPost('serie') != '') ? strtoupper($this->getPost('serie')) : strtoupper($this->getPost('serie_pv'));
	        $ds->observatii = cleanText($pac->observatii);
	        $ds->save();
	        
	        if($det_id == 0){
	            //echo "crrez";
	            //a fost creat nou in fisa, fac update in miscari cu det_serviceid
	            $pac->det_id = $ds->comanda_det_id;
	            $pac->save();
	        }
	    }
	    
	    //echo "ceva1";
	    
	    // modific si in fisa service
	    if ($misc->tip == "FS"){
	        
	        DboService_det::strictFields(false);
	        if ($det_id > 0) {
	            DboService_det::strictFields(false);
	            $ds = DboService_det::finder()->findBydet_serviceid( $det_id );
	        }
	        else {
	            $ds = new DboService_det();
	            $ds->service_man_id = $misc->tip_id; //$this->getPost('service_man_id');
	            $ds->det_data = $misc->data;
	            $ds->det_angajatid = $misc->angajat_in;
	        }
	        
	        $ds->serviceid = $misc->tip_id;//$this->getPost('serviceid');
	        $ds->det_articolid = $pac->articolid;
	        $ds->det_ext_articolid = $pac->ext_articolid;
	        $ds->garantial = $pac->garantial;
	        $ds->det_cant = $pac->iesit - $pac->intrat;
	        $ds->det_pret = $pac->pret;
	        $ds->det_pretEuro = $pac->pretEuro;
	        $ds->det_serie = strtoupper($pac->serie);
	        //$ds->garantial = $pac->garantial;
	        $ds->save();
	        
	        if($det_id == 0){
	            //echo "crrez";
	            //a fost creat nou in fisa, fac update in miscari cu det_serviceid
	            $pac->det_id = $ds->det_serviceid;
	            $pac->save();
	        }
	    }
	    
	    // sterg articolul daca a fost creat si nu mai este utilizat
	    //echo $old_articolid;
	    //echo $this->getPost('articolid');
	    if($old_articolid && $old_articolid != $this->getPost('articolid')){
	        //echo "ceva";
	        //$clean_articolid = $this->CleanUnusedArticol($old_articolid);
	    }
	    //echo "ceva3";
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['miscari_det_id'] = $pac->miscari_det_id;
	    return json_encode($this->response);
	}
	
	
	protected function deleteMiscariDet()	{	    
	    
	    //$this->operationPerm(PERM_FISASERVICE, 'D');
	    //$this->userPerm( $this->getPost("det_serviceid") );
	    
	    $pac = DboMiscari_det::finder()->findBymiscari_det_id($this->getPost("miscari_det_id"));
	    $old_articolid = $pac->articolid;
	    $old_angajatid = $pac->angajatid;
	    $old_operatiune = $pac->operatiune;
	    $dez_id = $pac->dez_id; //pentru dezmembrari
	    
	    if( $old_articolid != $this->getPost('articolid') && $old_angajatid != $this->getRep('user','UserID') && $this->getRep('user','Acces') > 0){
	        //un alt user schimba articolul din miscari
	        
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu aveti drepturi pentru stergerea articolului.";
	        //$this->response['errFields'] = array_unique(array('intrat','iesit'));
	        return json_encode($this->response);	        
	    }
	    
	    $pac->operatiune = 'S'; //modificat
	    $pac->angajatid = $this->getRep('user','UserID');
	    $pac->isActive = 0;
	    $pac->save();
	    
	    // ca sa vad ce fel de miscare este (de unde provine + nr fisa sau comanda)
	    DboMiscari::strictFields(TRUE);
	    $sql = "SELECT tip, tip_id, det_id FROM miscari m INNER JOIN miscari_det md ON md.miscari_id = m.miscari_id WHERE md.miscari_det_id = '" . $this->getPost("miscari_det_id") . "'";
	    //$misc = DboMiscari::finder()->findBymiscari_det_id( $this->getPost('miscari_det_id') );	
	    $misc = DboMiscari::finder()->findBySql( $sql );
	    
	    //daca are produs din dezmembrari, il bag inapoi
	    /*
	    DboDezmembrari::strictFields(TRUE);
	    $sql = "UPDATE dezmembrari SET isActive = 0 WHERE dez_id = '". $dez_id . "';";
	    $fp = DboDezmembrari::finder()->findBySql($sql);
	    $sql = "UPDATE dezmembrari_det SET isActive = 0 WHERE dez_id = '". $dez_id . "';";
	    $fp = DboDezmembrari::finder()->findBySql($sql);
	    $sql = "UPDATE miscari SET isActive = 0 WHERE tip = 'TR' AND tip_id = '". $dez_id . "';";
	    $fp = DboDezmembrari::finder()->findBySql($sql);
	    */
	    
	    /*
	    if ($misc->tip = 'CO') {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu puteti sterge aceasta inregistrare! Ea este preluata din comenzi.";
	        return json_encode($this->response);
	    }
	    */
	    
	    
	    //print_r($misc);
	    
	    //$sql_man = sprintf("UPDATE miscari_det SET isActive = '0' WHERE miscari_det_id = '%s'", $this->getPost("miscari_det_id"));
	    //$det = DboMiscari_det::finder()->findAllbySql($sql_man);
	    
	    if ($misc && $misc->tip == "FS"){
	        $sql_serv = sprintf("UPDATE service_det SET isActive = '0' WHERE det_serviceid = '%s'", $misc->det_id);
	        $det = DboService_det::finder()->findAllbySql($sql_serv);
	    }
	    
	    if ($misc && $misc->tip = "CO") {
	        $sql_serv = sprintf("UPDATE comenzi_det SET isActive = '0' WHERE comanda_det_id = '%s'", $misc->det_id);
	        $det = DboComenzi_det::finder()->findAllbySql($sql_serv);
	    }
	    
	    
	    //DboService_det::strictFields(false);
	    //$sql = sprintf("UPDATE service_det SET comanda = 0 WHERE service_man_id = '%s'", $this->getPost("service_man_id"));
	    //$det = DboService_det::finder()->findAllbySql($sql);
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	protected function loadGridTransfer(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    
	    $select = "SELECT count(miscari_det_id) AS total FROM miscari_det WHERE miscari_id = '".$this->getPost('miscari_id')."' AND isActive = 1";
	    
	    DboMiscari_det::strictFields(true);
	    $fp = DboMiscari_det::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "SELECT m.*, d.articolid AS dez_articolid, d.denumire AS dez_denumire, d.serie AS dez_serie, a.cod_ext
                    FROM miscari_det m
                    LEFT JOIN dezmembrari d ON m.dez_id = d.dez_id
                    LEFT JOIN articole a ON a.articolid = d.out_articolid
                    WHERE m.miscari_id = '".$this->getPost('miscari_id')."' AND m.isActive = 1";
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    echo $sql;
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'miscari_det_id' => $p->miscari_det_id,
	                'articolid' => $p->articolid,
	                'denumire' => cleanText($p->denumire),
	                'iesit' => number_format($p->iesit,2),
	                'intrat' => number_format($p->intrat,2),
	                'garantial' => $p->garantial,
	                'observatii' => $p->observatii,//cleanText($p->observatii),
	                'serie' => strtoupper($p->serie),
	                'serie_pv' => strtoupper($p->serie_pv),
	                'pret' => $p->pret,
	                'pretEuro' => $p->pretEuro,
	                'ext_articolid' => $p->ext_articolid,
	                'depozit' => $p->depozit,
	                'comandat' => $p->comandat,
	                'det_id' => $p->det_id,
	                'intern' => $p->intern,
	                'dez_id' => $p->dez_id,
	                'dez_articolid' => $p->dez_articolid,
	                'dez_denumire' => $p->dez_denumire,
	                'dez_serie' => strtoupper($p->dez_serie),
	                'cod_ext' => strtoupper($p->cod_ext),
	                'claimid' => $p->claimid
	            );
	        }
	    };
	    
	    //print_r($data);
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function saveTransfer(){
	    
	    // validez prima data drepturile pe CRUD
	    //DboMiscari_det::strictFields(FALSE);
	    
	    DboMiscari::strictFields(false);
	    $st = DboMiscari::finder(array('status', 'tip'))->findBymiscari_id( $this->getpost('miscari_id') );
	    $status = $st->status;
	    $tip = $st->tip;
	    
	    if($status == 1 && $tip != 'TR'){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu puteti adauga transferuri decat in miscare de transfer";
	        $this->response['errFields'] = array();
	        return json_encode($this->response);
	    }
	    
	    DboClienti::strictFields(true);
	    $sql = "SELECT cant FROM v_stocuri WHERE articolid = '" . $this->getPost('articolid') . "'";
	    $st = DboClienti::finder()->findBySql($sql);
	    $stoc = (count($st) > 0) ? $st->cant : 0;
	    
	    
	    //echo $stoc;
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('depozit_cant','depozit_out','depozit_in','articolid_transf'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    $this->valid->valid_number(array('depozit_cant','depozit_out','depozit_in'));
	  
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Campul trebuie sa fie numeric.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    
	    if($this->getPost('depozit_cant') == 0){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu ati completat cantitatea.";
	        $this->response['errFields'] = array_unique(array('depozit_cant'));
	        return json_encode($this->response);
	    }
	    
	    
	    DboMiscari_det::strictFields(FALSE);
	    $pac = new DboMiscari_det(); 	    
	    
	    $pac->articolid = $this->getPost('articolid_transf');
        $pac->miscari_id = $this->getPost('miscari_id');
        $pac->denumire = $this->getPost('den_transf');
        $pac->iesit = $this->getPost('depozit_cant');
        $pac->depozit = $this->getPost('depozit_out');
        $pac->isActive = 1;
        $pac->save();	    
        
        $pac = new DboMiscari_det(); 	 
        $pac->articolid = $this->getPost('articolid_transf');
        $pac->miscari_id = $this->getPost('miscari_id');
        $pac->denumire = $this->getPost('den_transf');
        $pac->intrat = $this->getPost('depozit_cant');
        $pac->depozit = $this->getPost('depozit_in');
        $pac->isActive = 1;
        $pac->save();	    
	   
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['miscari_det_id'] = $pac->miscari_det_id;
	    return json_encode($this->response);
	}
	
	
	public function StornoMiscari($tip, $det_serviceid){
		
		if($tip == 'FS'){			
			$sql = "SELECT * FROM miscari WHERE det_serviceid = '".$det_serviceid."' AND tip = 'FS'";
			$det = DboMiscari::finder()->findBySql($sql);			
		}
		//echo $sql;
		//echo count($det);
		if (count($det)>0)	{
			$tip = $det->tip;
			$tip_id = $det->tip_id;
			$det_serviceid = $det->det_serviceid;
			$articolid = $det->articolid;		
			$denumire = cleanText($det->denumire);
			$cant = $det->iesit;
			$serie = strtoupper($det->serie);
			$angajat_in = $det->angajat_in;
			
			$pac = new DboMiscari();
			$pac->angajat_in = $angajat_in;
			$pac->data = date('d.m.Y');
			$pac->tip = $tip;
			$pac->tip_id = $tip_id;
			$pac->det_serviceid = $det_serviceid;
			$pac->articolid = $articolid;
			$pac->denumire = cleanText($denumire);
			$pac->serie = strtoupper($serie);
			$pac->intrat = $cant;
			$pac->observatii = "Storno " . $tip . " " . $tip_id;
			$pac->save();		
			return $pac->id;
		}
		else {
			return false;
		}
		
	}
	
	
	public function ReturGarantial($serviceid, $det_serviceid, $articolid, $denumire, $cant){
		
		$pac = new DboMiscari();
		$pac->angajatid = '';
		$pac->data = date('d.m.Y');
		$pac->tip = 'FS';
		$pac->tip_id = $serviceid;
		$pac->det_serviceid = $det_serviceid;
		$pac->articolid = $articolid;
		$pac->denumire = $denumire;
		//$pac->serie = $serie;
		$pac->garantial = $cant;
		$pac->observatii = "Garantial";
		$pac->save();
		return $pac->id;
		/*
		if($tip == 'FS'){
			$sql = "SELECT * FROM miscari WHERE det_serviceid = '".$det_serviceid."' AND tip = 'FS'";
			$det = DboMiscari::finder()->findBySql($sql);
		}
		echo $sql;
		echo count($det);
		if (count($det)>0)	{
			$tip = $det->tip;
			$tip_id = $det->tip_id;
			$det_serviceid = $det->det_serviceid;
			$articolid = $det->articolid;
			$denumire = $det->denumire;
			$cant = $det->iesit;
			$serie = $det->serie;
			$angajatid = $det->angajatid;
				
			
		}
		else {
			return false;
		}
		*/
	
	}
	
	
	
	
	protected function loadGridMiscariSolduri(){
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    //'dez_dep_in_name' => (strtr($p->dez_dep_in, $depozit_name) != '0') ? strtr($p->dez_dep_in, $depozit_name) : '',
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $src_angajat_in = ($this->getPost('src_angajat_in') != "") ? "AND m.angajat_in = ('".$this->getPost('src_angajat_in')."')" : "";	    
	    $src_angajat_out = ($this->getPost('src_angajat_out') != "") ? "AND m.angajat_out = ('".$this->getPost('src_angajat_out')."')" : "";
	    $src_depozit = ($this->getPost('src_depozit') != "") ? "AND md.depozit = ('".$this->getPost('src_depozit')."')" : "";
	    //echo $src_angajat;
	    

	    $select = "SELECT count(md.miscari_det_id) AS total from miscari m, miscari_det md
                    WHERE m.miscari_id = md.miscari_id AND (md.intrat != 0 OR md.iesit != 0) AND m.status = 1 AND m.isActive = 1 AND md.isActive = 1 " . $src_angajat_in . $src_angajat_out;
	    
	    $select = "SELECT md.miscari_det_id, m.data, CONCAT(m.tip,'', m.tip_id) AS doc, md.articolid, a.ext_articolid, a.denumire, md.serie,
                    md.pret, md.pretEuro, md.intrat, md.iesit, md.garantial, md.depozit, md.comandat, md.det_id, md.intern, md.observatii,
                    ai.nume AS primeste, ao.nume AS preda, c.nume AS partener
                    FROM miscari m 
                    LEFT JOIN miscari_det md ON m.miscari_id = md.miscari_id
                    LEFT JOIN articole a ON md.articolid = a.articolid
                    LEFT JOIN angajati ai ON m.angajat_in = ai.angajatid
                    LEFT JOIN angajati ao ON m.angajat_out = ao.angajatid
                    LEFT JOIN clienti c ON m.partener = c.clientid
                    WHERE (md.intrat != 0 OR md.iesit != 0)
                    AND m.status = 1 AND m.isActive = 1 AND md.isActive = 1 " . $src_angajat_in . $src_angajat_out . $src_depozit;
	    
	    DboMiscari_det::strictFields(true);
	    $fp = DboMiscari_det::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);
	    
        /*
	    $select1 = "SELECT md.miscari_det_id, m.data, CONCAT(m.tip,'', m.tip_id) AS doc, md.articolid, md.ext_articolid, md.denumire, md.serie, 
                    md.pret, md.pretEuro, md.intrat, md.iesit, md.garantial, md.depozit, md.comandat, md.det_id, md.intern, md.observatii 
                    FROM miscari m, miscari_det md
                    WHERE m.miscari_id = md.miscari_id AND (md.intrat != 0 OR md.iesit != 0) 
                    AND m.status = 1 AND m.isActive = 1 AND md.isActive = 1 " . $src_angajat;
	    */
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();

	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'miscari_det_id' => $p->miscari_det_id,
	                'data' => ($p->data) ? date('d.m.Y', strtotime($p->data)) : '',
	                'doc' => $p->doc,
	                'articolid' => $p->articolid,
	                'denumire' => cleanText($p->denumire),
	                'iesit' => number_format($p->iesit,2),
	                'intrat' => number_format($p->intrat,2),
	                'garantial' => $p->garantial,
	                'observatii' => cleanText($p->observatii),
	                'serie' => strtoupper($p->serie),
	                'pret' => $p->pret,
	                'pretEuro' => $p->pretEuro,
	                'ext_articolid' => $p->ext_articolid,
	                'depozit' => $p->depozit,
	                'comandat' => $p->comandat,
	                'det_id' => $p->det_id,
	                'intern' => $p->intern,
	                'preda' => $p->preda,
	                'primeste' => $p->primeste,
	                'partener' => $p->partener,
	                'depozit_name' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	            );
	        }
	    };
	    
	    //print_r($data);
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	
	protected function loadGridMiscariProdus(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $src_angajat = trim($this->getPost('src_angajat'));
	    
	    if ($src_angajat == ''){
	        $this->response['err'] = FALSE;
	        $this->response['draw'] = 0;
	        $this->response['recordsTotal'] = 0;
	        $this->response['recordsFiltered'] = 0;
	        $this->response['data'] = array();
	        return json_encode($this->response);
	    }
	    
	    
	    $select = "SELECT count(md.miscari_det_id) AS total from miscari m, miscari_det md
                    WHERE m.miscari_id = md.miscari_id AND (m.angajat_out = '".$this->getPost('src_angajat')."' OR m.angajat_in = '".$this->getPost('src_angajat')."')";
	    
	    DboMiscari_det::strictFields(true);
	    $fp = DboMiscari_det::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    //$select = "SELECT * FROM miscari_det WHERE miscari_id = '".$this->getPost('miscari_id')."' AND isActive = 1";
	    $select = "SELECT md.miscari_det_id, m.data, CONCAT(m.tip,'', m.tip_id) AS doc, md.articolid, md.ext_articolid, md.denumire, md.serie,
                    md.pret, md.pretEuro, md.intrat, md.iesit, md.garantial, md.depozit, md.comandat, md.det_id, md.intern, md.observatii
                    FROM miscari m, miscari_det md
                    WHERE m.miscari_id = md.miscari_id AND (m.angajat_out = '".$this->getPost('src_angajat')."' OR m.angajat_in = '".$this->getPost('src_angajat')."')";
	    
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'miscari_det_id' => $p->miscari_det_id,
	                'data' => ($p->data) ? date('d.m.Y', strtotime($p->data)) : '',
	                'doc' => $p->doc,
	                'articolid' => $p->articolid,
	                'denumire' => cleanText($p->denumire),
	                'iesit' => number_format($p->iesit,2),
	                'intrat' => number_format($p->intrat,2),
	                'garantial' => $p->garantial,
	                'observatii' => cleanText($p->observatii),
	                'serie' => strtoupper($p->serie),
	                'pret' => $p->pret,
	                'pretEuro' => $p->pretEuro,
	                'ext_articolid' => $p->ext_articolid,
	                'depozit' => $p->depozit,
	                'comandat' => $p->comandat,
	                'det_id' => $p->det_id,
	                'intern' => $p->intern
	            );
	        }
	    };
	    
	    //print_r($data);
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	
	protected function loadGridDepozite(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $articolid = $this->getPost('articolid');
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
   
	    
	    $select = "SELECT t.articolid, t.depozit, SUM(inv) + SUM(t.intrat) - SUM(t.iesit) AS cant, sum(t.inv), sum(t.intrat), sum(t.iesit), t.qry
                    FROM (
                        SELECT s.articolid, s.depozit, s.stoc_initial AS inv, 0 AS intrat, 0 AS iesit, 2 as qry
                        FROM stoc s
                      UNION
                        SELECT intr.articolid, intr.depozit, 0 AS inv, SUM(intr.cant) AS intrat, 0 AS iesit, 3 as qry
                        FROM intrari_det intr JOIN intrari i ON intr.intrareid = i.intrareid AND i.isActive=1 AND intr.isActive = 1
                        GROUP BY intr.articolid, intr.depozit
                      UNION
                        SELECT md.articolid, md.depozit, 0 AS inv, 0 as intrat, SUM(md.iesit - md.intrat) AS iesit, 4 as qry
                        FROM miscari_det md LEFT JOIN miscari m ON m.miscari_id = md.miscari_id
                        WHERE m.isActive = 1 AND md.isActive = 1 AND m.status = 1 GROUP BY md.articolid, md.depozit ) t
                    WHERE articolid = '".$articolid."' GROUP BY articolid, depozit HAVING cant <> 0";

	    
	    //$select = "SELECT * FROM stoc WHERE articolid = '".$articolid."'" ;
	    
	    DboMiscari_det::strictFields(true);
	    $fp = DboMiscari_det::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboMiscari_det::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    if( count($fp) > 0 && $this->getPost('articolid')){
	        
	        foreach($fp as $p){	            
	            $data[] = array (
	                'depozit' => (strtr($p->depozit, $depozit) != '0') ? strtr($p->depozit, $depozit) : '',
	                'cant' => number_format($p->cant, 2),
	            );
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
    
    protected function searchPartener(){
        
        $sql = "SELECT s.clientid, c.nume
				FROM service s LEFT JOIN clienti c ON s.clientid = c.clientid
				WHERE s.serviceid = '" . $this->getPost("tip_id") ."'";
        //echo $sql;
        
        DboService::strictFields(true);
        $fp = DboService::finder()->findBySql($sql);
        $data = array();
        
        if( count($fp) > 0 ){
            $data = array (
                'partener' => $fp->clientid,
                'nume_partener' => cleanText($fp->nume)
            );
        };
        
        $this->response['err'] = FALSE;
        $this->response['data'] = $data;
        
        return json_encode($this->response);
    }
	
	/*
	protected function searchTip(){
	
		$sql = "SELECT ld.*, a.*, sm.*
				FROM service_det ld
				LEFT JOIN articole a ON ld.det_articolid = a.articolid
				LEFT JOIN service_man sm ON ld.service_man_id = sm.service_man_id
				WHERE ld.comanda IN ('0','1') AND ld.isActive = 1 AND ld.serviceid = '" . $this->getPost("tip_id") ."'";
		//echo $sql;
		
		DboService_det::strictFields(true);
		$fp = DboService_det::finder()->findAllBySql($sql);
		$data = array();
	
		if( count($fp) > 0 ){				
							
			foreach($fp as $p){	
				$data[] = array (
					'serviceid' => $p->serviceid,
					'det_serviceid' => $p->det_serviceid,
					'det_articolid' => $p->det_articolid,
					'det_cant' => $p->det_cant,
					'det_pret' => number_format($p->det_pret, 2),
					'det_pretEuro' => number_format($p->det_pretEuro, 2),
					'det_serie' => $p->det_serie,
					'det_angajatid' => $p->man_angajatid,
					'det_comanda' => $p->comanda,
					'det_denumire' => $p->denumire,
				);
			}
		};
	
		$this->response['err'] = FALSE;
		//$this->response['draw'] = intval($draw);
		//$this->response['recordsTotal'] = $recordsTotal;
		//$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data'] = $data;
	
		return json_encode($this->response);
	}
	*/
	
	
	protected function loadGridDetService(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$select = "SELECT count(DISTINCT(ld.det_serviceid)) as total
				FROM service_det ld
				LEFT JOIN articole a ON ld.det_articolid = a.articolid
				LEFT JOIN service_man sm ON ld.service_man_id = sm.service_man_id
				WHERE ld.comanda IN ('0','1') AND ld.isActive = 1 AND ld.det_articolid <> '999999' AND ld.serviceid = '" . $this->getPost("tip_id") ."'";
	
		DboService_det::strictFields(true);
		$fp = DboService_det::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT ld.*, DATE_FORMAT(sm.man_data, '%d.%m.%Y') AS data, a.*, sm.*
				FROM service_det ld
				LEFT JOIN articole a ON ld.det_articolid = a.articolid
				LEFT JOIN service_man sm ON ld.service_man_id = sm.service_man_id
				WHERE ld.comanda IN ('0','1') AND ld.isActive = 1 AND ld.det_articolid <> '999999' AND ld.serviceid = '" . $this->getPost("tip_id") ."'";
	
		//echo $select;
	
		/* SEARCH CASE : Filtered data */
		if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	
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
	
			//$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
			
			$fp = DboService_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$fp = DboService_det::finder()->findAllBySql($sql);
			$recordsFiltered = $recordsTotal;
		}	
		
		$data = array();	
	
		if( count($fp) > 0 ){
				
			foreach($fp as $p){
	
				$data[] = array (
						'serviceid' => $p->serviceid,
						'det_serviceid' => $p->det_serviceid,
						'det_data' => $p->data,
						'det_articolid' => $p->det_articolid,
				        'det_denumire' => cleanText($p->denumire),
						'det_cant' => $p->det_cant,
						'det_pret' => number_format($p->det_pret, 2),
						'det_pretEuro' => number_format($p->det_pretEuro, 2),
				        'det_serie' => strtoupper($p->det_serie),
						'det_comanda' => $p->comanda,
						'det_garantial' => $p->garantial,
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
	
	
	protected function loadGridStocuri(){ //_cuOnservice
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $categorie = ($this->getPost('catid_search') > 0) ? " AND catID = '" . $this->getPost('catid_search') . "' " : "";
	    $producator = ($this->getPost('furnizorid') > 0) ? " AND f.furnizorid = '" . $this->getPost('furnizorid') . "' " : "";
	    
	    $select = "SELECT count(articolid) AS total FROM articole WHERE isActive = 1 " . $finalizate . $categorie;// . $producator;
	    
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "
			SELECT a.articolid, a.ext_articolid, a.denumire, a.catid,
            a.cod_int, a.cod_ext, a.um, a.pret, a.pretEuro, (a.dif + a.stoc + a.stoc1) AS stoc_final
			FROM articole a
			WHERE a.isActive = 1 " . $finalizate . $categorie . $producator;
	    
	    $select = "
			SELECT a.articolid, a.ext_articolid, a.denumire, a.catid,
            a.cod_int, a.cod_ext, a.um, a.pret, a.pretEuro, a.dif, (SELECT SUM(cant) FROM stoc WHERE articolid = a.articolid GROUP BY articolid) AS stoc_final
			FROM articole a
			WHERE a.isActive = 1 " . $finalizate . $categorie . $producator;
	    
	    $select = "
			SELECT a.articolid, a.ext_articolid, a.denumire, a.catid,
            a.cod_int, a.cod_ext, a.um, a.pret, a.pretEuro, a.dif, IF(v.inv + v.intrat - v.iesit < 0, 0, v.inv + v.intrat - v.iesit) AS stoc_final, v.rezervat AS rezervat, f.nume AS furnizor
			FROM articole a 
            LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
            LEFT JOIN v_stocuri v ON a.articolid = v.articolid
			WHERE a.isActive = 1" . $finalizate . $categorie . $producator;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    $data = array();
	    //echo $sql;
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'articolid' => $p->articolid,
	                'ext_articolid' => $p->ext_articolid,
	                'catid' => $p->catid,
	                'denumire' => cleanText($p->denumire),
	                'stoc_final' => $p->stoc_final,
	                'rezervat' => $p->rezervat,
	                'um' => $p->um,
	                'pret' => $p->pret,
	                'pretEuro' => $p->pretEuro,
	                'cod_ext' => strtoupper($p->cod_ext),
	                'furnizor' => $p->furnizor
	            );
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function loadGridArtSnUnit(){
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    //print_r($depozit_name);	    
	    //'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',	    
	    
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    	    
        $select = "SELECT com.*, a.* FROM
                       (SELECT an.art_sn_id, an.art_sn_articolid, an.art_sn_explicatii, an.art_sn_cant AS cant, an.art_sn_serie, art_sn_depozit AS depozit, an.art_sn_depozit  
                        FROM art_sn an
                        WHERE an.art_sn_parent_articolid = 0 AND an.isActive = 1 AND an.art_sn_cant > an.art_sn_iesit) a
                    LEFT JOIN 
                       (SELECT c.comandaid, cd.art_sn_id, group_concat(cd.cant,' - ',CONCAT('CO',cd.comandaid,IF(DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'%d.%m.%Y') = '00.00.0000', '', DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'/%d.%m.%Y')),': ',cd.observatii) SEPARATOR ' *') AS rezervari
                        FROM comenzi_det cd LEFT JOIN comenzi c ON c.comandaid = cd.comandaid
                        WHERE c.isActive = 1 AND cd.isActive = 1 AND cd.isActive = 1 AND c.status < 3 AND cd.iesireid = 0 GROUP BY cd.art_sn_id) com
                    ON a.art_sn_id = com.art_sn_id
                    WHERE a.art_sn_articolid = '".$this->getPost('art_sn_articolid')."'
                   ";
        DboArticole::strictFields(true);
        $fp = DboArticole::finder()->findAllBySql($select);
        $recordsTotal = count($fp);
	    
	    	    //echo $select;
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    $i = 1;
	    
	    if( count($fp) > 0 ){
	        //print_r($fp);
	        foreach($fp as $p){
	            $status = '';
	            $obs = unserialize(stripslashes($p->art_sn_explicatii));
	            $obs = str_replace("rn", "<br />", $obs);
	            $det = '';
	            $furtune = '';
	            $aspiratie = '';
	            $culoare = '';
	            if ($obs){
	                foreach ($obs as $id=>$val){
	                    if($id == 'explicatii') $det .= $val . ",";//$id . ":" . $val . ", ";
	                    if($id == 'furtune') $furtune = $val;
	                    if($id == 'aspiratie') $aspiratie = $val;
	                    if($id == 'culoare') $culoare = $val;
	                }
	            }
	            //if ($p->comandaid) $status = '<span class="icon-clock font-green large-icons with-tip status" title="'.$p->cant.'buc - CO'.$p->comandaid.' / '.$p->instalare.'"></span>';
	            $data[] = array (
	                //'no' => $i,
	                'art_sn_serie' => strtoupper($p->art_sn_serie),
	                'rezervari' => $p->comandaid,//cleanText(str_replace("*", "<br>", $p->rezervari)),//$status,
	                'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	                'cant' => $p->cant,//0,//$p->cant_rez,	              
	                'art_sn_explicatii' => $det,//cleanText($obs['explicatii']),
	                'art_sn_unit_text' => $det,
	                'art_sn_unit' => $obs,
	                'furtune' => $furtune,
	                'aspiratie' => $aspiratie,
	                'culoare' => $culoare,
	                'art_sn_id' => $p->art_sn_id,
	                'art_sn_depozit' => $p->art_sn_depozit
	                //'observatii' => cleanText(str_replace("*", "<br>", $p->observatii)),//cleanText($p->observatii),
	            );
	            $i++;
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	    
	}
	
	
	
	protected function loadGridRezervari(){ //_cuOnservice
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $categorie = "";//($this->getPost('articolid')) ? " AND  $this->getPost('cd.articolid'): "";
	    $producator = "";//($this->getPost('furnizorid') > 0) ? " AND f.furnizorid = '" . $this->getPost('furnizorid') . "' " : "";
	    
	    $select = "SELECT count(cd.comanda_det_id) AS total
                FROM comenzi_det cd LEFT JOIN comenzi c ON c.comandaid = cd.comandaid
                WHERE c.isActive = 1 AND cd.isActive AND c.status < 2 AND cd.articolid = '" . $this->getPost('articolid') . "'";// . $producator;
	    //echo $select;
	    DboComenzi_det::strictFields(true);
	    $fp = DboComenzi_det::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "SELECT cd.comandaid, DATE_FORMAT(c.valabil,'%d.%m.%Y') AS instalare, cd.cant AS cant, cd.observatii, cd.serie, a.nume AS angajat,
                an.art_sn_explicatii AS unit
                FROM comenzi_det cd
                LEFT JOIN comenzi c ON c.comandaid = cd.comandaid
                LEFT JOIN angajati a ON c.angajatid = a.angajatid
                LEFT JOIN art_sn an ON cd.art_sn_id = an.art_sn_id
                WHERE c.isActive = 1 AND cd.isActive AND c.status < 2 AND cd.iesireid = 0
                AND cd.articolid = '" . $this->getPost('articolid') . "' " . $finalizate . $categorie . $producator;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboComenzi_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	       
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboComenzi_det::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    $data = array();
	    //echo $sql;
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){	       
	            
	            $status = '';
	            $obs = unserialize(stripslashes($p->unit));
	            $det = '';
	            $furtune = '';
	            $aspiratie = '';
	            $culoare = '';
	            $unit = '';
	            if ($obs){
	                foreach ($obs as $id=>$val){
	                    /*
	                    if($id != 'explicatii') $det .= $val . ",";//$id . ":" . $val . ", ";
	                    if($id == 'furtune') $furtune = $val;
	                    if($id == 'aspiratie') $aspiratie = $val;
	                    if($id == 'culoare') $culoare = $val;
	                    */
	                    $unit .= $val . ',';
	                }
	            }
	            
	            $data[] = array (
	                'comandaid' => $p->comandaid,
	                'instalare' => strtotime($p->instalare) ? $p->instalare : '',// ? date_format($p->instalare, 'd.m.Y') : '',//()date_format($p->instalare, 'd.m.Y'),
	                'cant' => $p->cant,
	                'serie' => strtoupper($p->serie),
	                'unit' => $unit,
	                'observatii' => cleanText($p->observatii),
	                'angajat' => $p->angajat
	            );
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	public function iesireSerie() {	    
	    
        if ($this->getRep('user','Acces') > 0){
            $this->response['err'] = TRUE;
            $this->response['msg'] = "Nu aveti drepturi pentru aceasta operatiune!";
            return json_encode($this->response);
        }
	     
	    
	    $art_sn_id = $this->getPost('art_sn_id');
	    
	    DboArt_sn::strictFields(false);
	    $sql = "UPDATE art_sn SET art_sn_iesit = art_sn_cant WHERE art_sn_id = '" . $art_sn_id . "'";
	    $del = DboArt_sn::finder()->findBySql($sql);
	    
	    $this->response['err'] = false;
	    $this->response['msg'] = "";
	    return json_encode($this->response);
	}
	
	
	
	/*****************************
	 * 
	 * solduri
	 * 
	 */
	
	protected function loadGridSolduri(){ 

	    $sel_SAGA1 = "select r.cod, r.denumire, sum(r.neachitat) from iesiri r GROUP BY r.cod, r.denumire";
	    $saga1 = new Saga(SAGA_HOST1);
	    //$sp1 = $saga1->getSaga($sel_SAGA1, false);
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    
	    $sel_SAGA1 = "select r.cod, r.denumire, sum(r.neachitat) AS sold, min(r.scadent) scadent FROM iesiri r WHERE r.neachitat > 0 GROUP BY r.cod, r.denumire";
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($sel_SAGA1, false);
	    
	    $recordsTotal = count((array)$sp1);
	    //echo count((array)$sp1);
	    
	    $sel_SAGA1 = "select r.cod, r.denumire, sum(r.neachitat) AS sold, min(r.scadent) scadent FROM iesiri r WHERE r.neachitat > 0 GROUP BY r.cod, r.denumire";
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $sel_SAGA1, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $sel_SAGA1, $where, $orderBy, $orderType, $start, $length );
	        
	        //fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $sp1 = $saga1->getSaga($sel_SAGA1, false);
	        $recordsFiltered = count((array)$sp1);        

	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $sel_SAGA1, $orderBy, $orderType, $start, $length);
	        //$fp = DboArticole::finder()->findAllBySql($sql);
	        $saga1 = new Saga(SAGA_HOST1);
	        $sp1 = $saga1->getSaga($sel_SAGA1, false);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    $data = array();
	    
	    //print_r($sp1);
	    
	    if( count($sp1) > 0 ){
	        foreach($sp1 as $p){
	            $data[] = array (
	                'cod' => $p->cod,
	                'denumire' => utf8_encode($p->denumire),
	                'sold' => $p->sold,
	                'scadent' => date("d.m.Y", strtotime($p->scadent))
	            );
	        }
	    };
	    
	    //print_r($data);
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response, JSON_UNESCAPED_UNICODE);
	}
	
	
	/*
	 * 
	 * INTRARI
	 * 
	 */ 
	
	protected function importIntrariSaga(){
	    
	    $tot0 = $this->importArticoleSaga();
	    $tot1 = 0;
	    $tot1 = $this->importIntrariSagaHalma();
	    $tot2 = $this->importIntrariSagaDistribution();
	    //$tot1 = 0;
	    //$tot2 = $this->importArticoleSaga();
	    
	    $this->response['err'] = FALSE;
	    $this->response['import_count'] = $tot0; //$tot1 + $tot2;//"Au fost importate " . $tot . " articole.";
	    return json_encode($this->response);
	}
	
	protected function importIntrariSagaHalma(){

	    //$update = $this->updateArticole();
	    $msg = "";
	    
	    
	    $update_furnizori = json_decode($this->importFurnizoriSaga());
	    //print_r($update_furnizori);
	    if ($update_furnizori){
	        $msg = "Au fost importati " . $update_furnizori->import_count . " furnizori.<br>";
	    }
	    
	    //$msg = $update_furnizori->import_count;
	    /*
	    $update = json_decode($this->importArticoleSaga()); 
	    //print_r($update);
	    if ($update){
	        //$this->response['err'] = FALSE;
	        //$this->response['import_count'] = "Au fost importate " . $tot . " articole.";//$tot;
	        //return json_encode($this->response);
	        $msg .= "Au fost importate " . $update->import_count . " articole.";
	    }
        */
	    
	    //saga1 intrari lei
	    DboIntrari::strictFields(true);
	    $sql1 = "SELECT MAX(id_intrare) AS max_id_intrare_lei FROM intrari WHERE tip = 0 AND isActive = 1 AND gestiune = 'H'";
	    $fp1 = DboIntrari::finder()->findBySql($sql1);
	    //echo $fp1->max_saga_lei . ";";
	    $max_id_intrare_lei =  $fp1->max_id_intrare_lei;//

	    $sel_SAGA1 = "SELECT i.ID_INTRARE, i.NR_NIR, i.NR_INTRARE AS factura, i.DENUMIRE AS furnizor, f.COD as extid, i.DATA, id.COD, id.DENUMIRE AS denumire, id.CANTITATE 
                    FROM INTRARI i LEFT JOIN INTR_DET id ON id.ID_INTRARE = i.ID_INTRARE LEFT JOIN FURNIZORI f ON i.COD = f.COD
                    WHERE i.ID_INTRARE > ".$max_id_intrare_lei." AND id.DEN_TIP = 'Marfuri' AND i.VALIDAT = 'V' AND i.INF_SUPLM != 'transfer' ORDER BY i.ID_INTRARE asc";	    
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($sel_SAGA1, false);
	    //echo $sel_SAGA1;
	    
	    //saga2 intrari valuta
	    DboIntrari::strictFields(true);
	    $sql2 = "SELECT MAX(id_intrare) AS max_id_intrare_valuta FROM intrari WHERE tip = 1 AND isActive = 1 AND gestiune = 'H'";
	    $fp2 = DboIntrari::finder()->findBySql($sql2);
	    $max_id_intrare_valuta =  $fp2->max_id_intrare_valuta;//
	    
	    $sel_SAGA2 = "SELECT i.ID_INTRARE, i.NR_NIR, i.NR_INTRARE AS factura, i.DENUMIRE AS furnizor, f.COD as extid, i.DATA, id.COD, id.DENUMIRE AS denumire, id.CANTITATE
                    FROM INTRD i LEFT JOIN INTRD_DET id ON id.ID_INTRARE = i.ID_INTRARE LEFT JOIN FURNIZORI f ON i.COD = f.COD
                    WHERE i.ID_INTRARE > ".$max_id_intrare_valuta." AND id.DEN_TIP = 'Marfuri' AND i.VALIDAT = 'V' AND i.INF_SUPLM != 'transfer' ORDER BY i.ID_INTRARE asc";
	    $saga2 = new Saga(SAGA_HOST1);
	    $sp2 = $saga2->getSaga($sel_SAGA2, false);
	    //echo $sel_SAGA2;
	    
	    $tot = count((array)$sp1) + count((array)$sp2);   
	    
	    if( count( (array)$sp1 ) > 0 ){	        
	        $id_intrare = 0;	           
	           
	        foreach ($sp1 as $p){
	            $a = new DboIntrari();	            
	            if ($id_intrare != $p->id_intrare) {
	                $f = DboFurnizori::finder()->findByextID($p->extid);
    	            $a->id_intrare = $p->id_intrare;
    	            $a->data_intrare = $p->data;
    	            $a->gestiune = 'H';
    	            $a->nir = $p->nr_nir;
    	            $a->factura = $p->factura;
    	            $a->tip = 0; //daca e lei, 1 daca e valuta
    	            $a->furnizorid = $f->furnizorid;//$p->extid;
    	            $a->furnizor = stripslashes($p->furnizor);
    	            $a->isActive = 1;
    	            $a->save();    	            
    	            $intrareid = $a->intrareid;
    	            //echo $p->extid . ", " . $f->furnizorid;
	            }

	            $id_intrare = $p->id_intrare;
	            
	            DboArticole::strictFields(false);
	            $art = DboArticole::finder()->findByext_articolid($p->cod);
	            
	            $d = new DboIntrari_det();
	            $d->intrareid = $intrareid;
	            $d->articolid = $art->articolid;//$p->data;
	            $d->ext_articolid = $art->ext_articolid;//$p->data;
	            $d->denumire = $p->denumire;
	            $d->cant_nir = $p->cantitate;
	            $d->depozit = 0;
	            $d->save();
	            
	            if ($p->cod != ''){
	                //doar daca are cod de SAGA, 
    	            $sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', denumire = '" . $p->denumire . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
    	            //$sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
    	            $art = DboArticole::finder()->findBySql($sql);
    	            echo $sql;
	            }
	        }
	    };
	    
	    
	    if( count( (array)$sp2 ) > 0 ){	 
	        $id_intrare = 0;	
	        foreach ($sp2 as $p){
	            $a = new DboIntrari();	            
	            if ($id_intrare != $p->id_intrare) {
	                $f = DboFurnizori::finder()->findByextID($p->extid);
	                $a->id_intrare = $p->id_intrare;
	                $a->data_intrare = $p->data;
	                $a->gestiune = 'H';
	                $a->nir = $p->nr_nir;
	                $a->factura = $p->factura;
	                $a->tip = 1; //daca e lei, 1 daca e valuta
	                $a->furnizorid = $f->furnizorid;//$p->extid;
	                $a->furnizor = stripslashes($p->furnizor);
	                $a->isActive = 1;
	                $a->save();	                
	                $intrareid = $a->intrareid;
	            }
	            
	            $id_intrare = $p->id_intrare;
	            
	            DboArticole::strictFields(false);	            
	            $art = DboArticole::finder()->findByext_articolid($p->cod);
	            
	            $d = new DboIntrari_det();
	            $d->intrareid = $intrareid;
	            $d->articolid = $art->articolid;//$p->data;
	            $d->ext_articolid = $art->ext_articolid;//$p->data;
	            $d->denumire = $p->denumire;
	            $d->cant_nir = $p->cantitate;
	            $d->depozit = 0;
	            $d->save();
	            
	            $sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', denumire = '" . $p->denumire . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	            //$sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	            $art = DboArticole::finder()->findBySql($sql);
                echo $sql;
	        }
	    };
	    	
	    /*
	    $this->response['err'] = FALSE;
	    $this->response['import_count'] = $tot;//"Au fost importate " . $tot . " articole.";
	    return json_encode($this->response);
	    */
	    return $tot;
	}
	
	
	protected function importIntrariSagaDistribution(){
	    
	    //$update = $this->updateArticole();
	    $msg = "";
	    
	    
	    $update_furnizori = json_decode($this->importFurnizoriSaga());
	    //print_r($update_furnizori);
	    if ($update_furnizori){
	        $msg = "Au fost importati " . $update_furnizori->import_count . " furnizori.<br>";
	    }
	    
	    //$msg = $update_furnizori->import_count;
	    
	    /*
	    $update = json_decode($this->importArticoleSaga());
	    //print_r($update);
	    if ($update){
	        //$this->response['err'] = FALSE;
	        //$this->response['import_count'] = "Au fost importate " . $tot . " articole.";//$tot;
	        //return json_encode($this->response);
	        $msg .= "Au fost importate " . $update->import_count . " articole.";
	    }
	    */
	    
	    //saga1 intrari lei
	    DboIntrari::strictFields(true);
	    $sql1 = "SELECT MAX(id_intrare) AS max_id_intrare_lei FROM intrari WHERE tip = 0 AND isActive = 1 AND gestiune = 'D'";
	    $fp1 = DboIntrari::finder()->findBySql($sql1);
	    //echo $fp1->max_saga_lei . ";";
	    $max_id_intrare_lei =  $fp1->max_id_intrare_lei;//
	    //$max_id_intrare_lei =  $fp1->max_id_intrare_lei;//
	    
	    $sel_SAGA1 = "SELECT i.ID_INTRARE, i.NR_NIR, i.NR_INTRARE AS factura, i.DENUMIRE AS furnizor, f.COD as extid, i.DATA, id.COD, id.DENUMIRE AS denumire, id.CANTITATE
                    FROM INTRARI i LEFT JOIN INTR_DET id ON id.ID_INTRARE = i.ID_INTRARE LEFT JOIN FURNIZORI f ON i.COD = f.COD
                    WHERE i.ID_INTRARE > ".$max_id_intrare_lei." AND id.DEN_TIP = 'Marfuri' AND i.VALIDAT = 'V' AND i.INF_SUPLM != 'transfer' ORDER BY i.ID_INTRARE asc";
	    $saga1 = new Saga(SAGA_DISTRIB);
	    $sp1 = $saga1->getSaga($sel_SAGA1, false);
	    //echo $sel_SAGA1;
	    
	    //saga2 intrari valuta
	    DboIntrari::strictFields(true);
	    $sql2 = "SELECT MAX(id_intrare) AS max_id_intrare_valuta FROM intrari WHERE tip = 1 AND isActive = 1 AND gestiune = 'D'";
	    $fp2 = DboIntrari::finder()->findBySql($sql2);
	    $max_id_intrare_valuta = $fp2->max_id_intrare_valuta;
	    //$max_id_intrare_valuta = $fp2->max_id_intrare_valuta;
	    //echo $fp2->max_id_intrare_valuta;
	    
	    $sel_SAGA2 = "SELECT i.ID_INTRARE, i.NR_NIR, i.NR_INTRARE AS factura, i.DENUMIRE AS furnizor, f.COD as extid, i.DATA, id.COD, id.DENUMIRE AS denumire, id.CANTITATE
                    FROM INTRD i LEFT JOIN INTRD_DET id ON id.ID_INTRARE = i.ID_INTRARE LEFT JOIN FURNIZORI f ON i.COD = f.COD
                    WHERE i.ID_INTRARE > ".$max_id_intrare_valuta." AND id.DEN_TIP = 'Marfuri' AND i.VALIDAT = 'V' AND i.INF_SUPLM != 'transfer' ORDER BY i.ID_INTRARE asc";
	    $saga2 = new Saga(SAGA_DISTRIB);
	    $sp2 = $saga2->getSaga($sel_SAGA2, false);
	    //echo $sel_SAGA2;
	    
	    $tot = count((array)$sp1) + count((array)$sp2);
	    
	    if( count( (array)$sp1 ) > 0 ){
	        $id_intrare = 0;
	        
	        foreach ($sp1 as $p){
	            $a = new DboIntrari();
	            if ($id_intrare != $p->id_intrare) {
	                $f = DboFurnizori::finder()->findByextID($p->extid);
	                $a->id_intrare = $p->id_intrare;
	                $a->data_intrare = $p->data;
	                $a->gestiune = 'D';
	                $a->nir = $p->nr_nir;
	                $a->factura = $p->factura;
	                $a->tip = 0; //daca e lei, 1 daca e valuta
	                $a->furnizorid = $f->furnizorid;//$p->extid;
	                $a->furnizor = stripslashes($p->furnizor);
	                $a->isActive = 1;
	                $a->save();
	                $intrareid = $a->intrareid;
	                //echo $p->extid . ", " . $f->furnizorid;
	            }
	            
	            $id_intrare = $p->id_intrare;
	            
	            DboArticole::strictFields(false);
	            $art = DboArticole::finder()->findByext_articolid($p->cod);
	            
	            $d = new DboIntrari_det();
	            $d->intrareid = $intrareid;
	            $d->articolid = $art->articolid;//$p->data;
	            $d->ext_articolid = $art->ext_articolid;//$p->data;
	            $d->denumire = $p->denumire;
	            $d->cant_nir = $p->cantitate;
	            $d->depozit = 0;
	            $d->save();
	            
	            if ($p->cod != ''){
	                //doar daca are cod de SAGA,
	                $sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', denumire = '" . $p->denumire . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	                //$sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	                $art = DboArticole::finder()->findBySql($sql);
	                echo $sql;
	            }
	        }
	    };
	    
	    
	    if( count( (array)$sp2 ) > 0 ){
	        $id_intrare = 0;
	        foreach ($sp2 as $p){
	            $a = new DboIntrari();
	            if ($id_intrare != $p->id_intrare) {
	                $f = DboFurnizori::finder()->findByextID($p->extid);
	                $a->id_intrare = $p->id_intrare;
	                $a->data_intrare = $p->data;
	                $a->gestiune = 'D';
	                $a->nir = $p->nr_nir;
	                $a->factura = $p->factura;
	                $a->tip = 1; //daca e lei, 1 daca e valuta
	                $a->furnizorid = $f->furnizorid;//$p->extid;
	                $a->furnizor = stripslashes($p->furnizor);
	                $a->isActive = 1;
	                $a->save();
	                $intrareid = $a->intrareid;
	            }
	            
	            $id_intrare = $p->id_intrare;
	            
	            DboArticole::strictFields(false);
	            $art = DboArticole::finder()->findByext_articolid($p->cod);
	            
	            $d = new DboIntrari_det();
	            $d->intrareid = $intrareid;
	            $d->articolid = $art->articolid;//$p->data;
	            $d->ext_articolid = $art->ext_articolid;//$p->data;
	            $d->denumire = $p->denumire;
	            $d->cant_nir = $p->cantitate;
	            $d->depozit = 0;
	            $d->save();
	            
	            $sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', denumire = '" . $p->denumire . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	            //$sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	            $art = DboArticole::finder()->findBySql($sql);
	            echo $sql;
	            
	        }
	    };
	    
	    /*
	    $this->response['err'] = FALSE;
	    $this->response['import_count'] = $tot;//"Au fost importate " . $tot . " articole.";
	    return json_encode($this->response);
	    */
	    
	    return $tot;
	}
	
	
	protected function importNirSaga(){
	    
	    $nr_nir = $this->getPost('nr_nir');
	    $gestiune = $this->getPost('gestiune_import');
	    
	    $this->valid->filled_out(array('nr_nir','gestiune_import'));//
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu ati completat toate informatiile.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    
	    //validare existenta
	    DboIntrari::strictFields(false);
	    $intr = DboIntrari::finder(array('intrareid'))->findBynirAndgestiuneAndIsActive($nr_nir, $gestiune, 1);
	    
	    //print_r($intr);
	    
	    if(count($intr) > 0){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Acest NIR este deja importat.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    
	    $msg = "";
	    
	    // import din Halmadent
	    if($gestiune == 'H'){
	        //echo "Halma";
	        $update_furnizori = json_decode($this->importFurnizoriSaga());
	        //print_r($update_furnizori);
	        if ($update_furnizori){
	            $msg = "Au fost importati " . $update_furnizori->import_count . " furnizori.<br>";
	        }
	        //$msg = $update_furnizori->import_count;
	        
	        $update = json_decode($this->importArticoleSaga());
	        //print_r($update);
	        if ($update){
	            $msg .= "Au fost importate " . $update->import_count . " articole.";
	        }
	        
	        
	        //saga1 intrari lei
	        $sel_SAGA1 = "SELECT i.ID_INTRARE, i.NR_NIR, i.NR_INTRARE AS factura, i.DENUMIRE AS furnizor, f.COD as extid, i.DATA, id.COD, id.DENUMIRE AS denumire, id.CANTITATE
                    FROM INTRARI i LEFT JOIN INTR_DET id ON id.ID_INTRARE = i.ID_INTRARE LEFT JOIN FURNIZORI f ON i.COD = f.COD
                    WHERE i.NR_NIR = '".$nr_nir."' AND id.DEN_TIP = 'Marfuri' AND i.VALIDAT = 'V' AND i.INF_SUPLM != 'transfer' ORDER BY i.ID_INTRARE asc";
	        $saga1 = new Saga(SAGA_HOST1);
	        $sp1 = $saga1->getSaga($sel_SAGA1, false);
	        //echo $sel_SAGA1;
	        
	        //saga2 intrari valuta
	        $sel_SAGA2 = "SELECT i.ID_INTRARE, i.NR_NIR, i.NR_INTRARE AS factura, i.DENUMIRE AS furnizor, f.COD as extid, i.DATA, id.COD, id.DENUMIRE AS denumire, id.CANTITATE
                    FROM INTRD i LEFT JOIN INTRD_DET id ON id.ID_INTRARE = i.ID_INTRARE LEFT JOIN FURNIZORI f ON i.COD = f.COD
                    WHERE i.NR_NIR = '".$nr_nir."' AND id.DEN_TIP = 'Marfuri' AND i.VALIDAT = 'V' AND i.INF_SUPLM != 'transfer' ORDER BY i.ID_INTRARE asc";
	        $saga2 = new Saga(SAGA_HOST1);
	        $sp2 = $saga2->getSaga($sel_SAGA2, false);
	        //print_r($sp2);
	        //echo $sel_SAGA2;
	        
	        $tot = count((array)$sp1) + count((array)$sp2);
	        //echo $tot;
	        if ($tot == 0) {
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Nu am gasit nici un NIR cu acest numar.";
	            return json_encode($this->response);
	        }
	        
	        if( count( (array)$sp1 ) > 0 ){
	            $id_intrare = 0;
	            
	            foreach ($sp1 as $p){
	                $a = new DboIntrari();
	                if ($id_intrare != $p->id_intrare) {
	                    $f = DboFurnizori::finder()->findByextID($p->extid);
	                    $a->id_intrare = $p->id_intrare;
	                    $a->data_intrare = $p->data;
	                    $a->nir = $p->nr_nir;
	                    $a->factura = $p->factura;
	                    $a->tip = 0; //daca e lei, 1 daca e valuta
	                    $a->gestiune = 'H'; //gestiunea Halmadent
	                    $a->furnizorid = $f->furnizorid;//$p->extid;
	                    $a->furnizor = stripslashes($p->furnizor);
	                    $a->isActive = 1;
	                    $a->save();
	                    $intrareid = $a->intrareid;
	                    //echo $p->extid . ", " . $f->furnizorid;
	                }
	                
	                $id_intrare = $p->id_intrare;
	                
	                DboArticole::strictFields(false);
	                $art = DboArticole::finder()->findByext_articolid($p->cod);
	                
	                $d = new DboIntrari_det();
	                $d->intrareid = $intrareid;
	                $d->articolid = $art->articolid;//$p->data;
	                $d->ext_articolid = $art->ext_articolid;//$p->data;
	                $d->denumire = $art->denumire;
	                $d->cant_nir = $p->cantitate;
	                $d->depozit = 0;
	                $d->save();
	                
	                $sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', denumire = '" . $p->denumire . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	                $art = DboArticole::finder()->findBySql($sql);
	            }
	        };
	        
	        
	        if( count( (array)$sp2 ) > 0 ){
	            $id_intrare = 0;
	            foreach ($sp2 as $p){
	                $a = new DboIntrari();
	                if ($id_intrare != $p->id_intrare) {
	                    $f = DboFurnizori::finder()->findByextID($p->extid);
	                    $a->id_intrare = $p->id_intrare;
	                    $a->data_intrare = $p->data;
	                    $a->nir = $p->nr_nir;
	                    $a->factura = $p->factura;
	                    $a->tip = 1; //daca e lei, 1 daca e valuta
	                    $a->gestiune = 'H'; //gestiunea Halmadent
	                    $a->furnizorid = $f->furnizorid;//$p->extid;
	                    $a->furnizor = stripslashes($p->furnizor);
	                    $a->isActive = 1;
	                    $a->save();
	                    $intrareid = $a->intrareid;
	                }
	                
	                $id_intrare = $p->id_intrare;
	                
	                DboArticole::strictFields(false);
	                $art = DboArticole::finder()->findByext_articolid($p->cod);
	                
	                $d = new DboIntrari_det();
	                $d->intrareid = $intrareid;
	                $d->articolid = $art->articolid;//$p->data;
	                $d->ext_articolid = $art->ext_articolid;//$p->data;
	                $d->denumire = $art->denumire;
	                $d->cant_nir = $p->cantitate;
	                $d->depozit = 0;
	                $d->save();
	                
	                $sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', denumire = '" . $p->denumire . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	                $art = DboArticole::finder()->findBySql($sql);	                
	            }
	        };
	        
	    }
	    
	    
	    
	    // import din Halmadent
	    if($gestiune == 'D'){
	       // echo "Distrib";
	        $update_furnizori = json_decode($this->importFurnizoriSaga());
	        //print_r($update_furnizori);
	        if ($update_furnizori){
	            //$this->response['err'] = FALSE;
	            //$this->response['import_count'] = "Au fost importati " . $tot . " furnizori.";
	            //return json_encode($this->response);
	            $msg = "Au fost importati " . $update_furnizori->import_count . " furnizori.<br>";
	        }
	        //$msg = $update_furnizori->import_count;
	        
	        $update = json_decode($this->importArticoleSaga());
	        //print_r($update);
	        if ($update){
	            $msg .= "Au fost importate " . $update->import_count . " articole.";
	        }
	        
	        
	        //saga1 intrari lei
	        $sel_SAGA1 = "SELECT i.ID_INTRARE, i.NR_NIR, i.NR_INTRARE AS factura, i.DENUMIRE AS furnizor, f.COD as extid, i.DATA, id.COD, id.DENUMIRE AS denumire, id.CANTITATE
                    FROM INTRARI i LEFT JOIN INTR_DET id ON id.ID_INTRARE = i.ID_INTRARE LEFT JOIN FURNIZORI f ON i.COD = f.COD
                    WHERE i.NR_NIR = '".$nr_nir."' AND id.DEN_TIP = 'Marfuri' AND i.VALIDAT = 'V' AND i.INF_SUPLM != 'transfer' ORDER BY i.ID_INTRARE asc";
	        $saga1 = new Saga(SAGA_DISTRIB);
	        $sp1 = $saga1->getSaga($sel_SAGA1, false);
	        //print_r($sp1);
	        //echo $sel_SAGA1;
	        
	        //saga2 intrari valuta
	        $sel_SAGA2 = "SELECT i.ID_INTRARE, i.NR_NIR, i.NR_INTRARE AS factura, i.DENUMIRE AS furnizor, f.COD as extid, i.DATA, id.COD, id.DENUMIRE AS denumire, id.CANTITATE
                    FROM INTRD i LEFT JOIN INTRD_DET id ON id.ID_INTRARE = i.ID_INTRARE LEFT JOIN FURNIZORI f ON i.COD = f.COD
                    WHERE i.NR_NIR = '".$nr_nir."' AND id.DEN_TIP = 'Marfuri' AND i.VALIDAT = 'V' AND i.INF_SUPLM != 'transfer' ORDER BY i.ID_INTRARE asc";
	        $saga2 = new Saga(SAGA_DISTRIB);
	        $sp2 = $saga2->getSaga($sel_SAGA2, false);
	        //print_r($sp2);
	        //echo $sel_SAGA2;
	        
	        $tot = count((array)$sp1) + count((array)$sp2);
	        //echo $tot;
	        if ($tot == 0) {
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Nu am gasit nici un NIR cu acest numar.";
	            return json_encode($this->response);
	        }
	        
	        if( count( (array)$sp1 ) > 0 ){
	            $id_intrare = 0;
	            
	            foreach ($sp1 as $p){
	                $a = new DboIntrari();
	                if ($id_intrare != $p->id_intrare) {
	                    $f = DboFurnizori::finder()->findByextID($p->extid);
	                    $a->id_intrare = $p->id_intrare;
	                    $a->data_intrare = $p->data;
	                    $a->nir = $p->nr_nir;
	                    $a->factura = $p->factura;
	                    $a->tip = 0; //daca e lei, 1 daca e valuta
	                    $a->gestiune = 'D'; //gestiunea Halmadent
	                    $a->furnizorid = $f->furnizorid;//$p->extid;
	                    $a->furnizor = stripslashes($p->furnizor);
	                    $a->isActive = 1;
	                    $a->save();
	                    $intrareid = $a->intrareid;
	                    //echo $p->extid . ", " . $f->furnizorid;
	                }
	                
	                $id_intrare = $p->id_intrare;
	                
	                DboArticole::strictFields(false);
	                $art = DboArticole::finder()->findByext_articolid($p->cod);
	                
	                $d = new DboIntrari_det();
	                $d->intrareid = $intrareid;
	                $d->articolid = $art->articolid;//$p->data;
	                $d->ext_articolid = $art->ext_articolid;//$p->data;
	                $d->denumire = $art->denumire;
	                $d->cant_nir = $p->cantitate;
	                $d->depozit = 0;
	                $d->save();
	                
	                $sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', denumire = '" . $p->denumire . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	                $art = DboArticole::finder()->findBySql($sql);
	            }
	        };
	        
	        
	        if( count( (array)$sp2 ) > 0 ){
	            $id_intrare = 0;
	            foreach ($sp2 as $p){
	                $a = new DboIntrari();
	                if ($id_intrare != $p->id_intrare) {
	                    $f = DboFurnizori::finder()->findByextID($p->extid);
	                    $a->id_intrare = $p->id_intrare;
	                    $a->data_intrare = $p->data;
	                    $a->nir = $p->nr_nir;
	                    $a->factura = $p->factura;
	                    $a->tip = 1; //daca e lei, 1 daca e valuta
	                    $a->gestiune = 'D'; //gestiunea Halmadent
	                    $a->furnizorid = $f->furnizorid;//$p->extid;
	                    $a->furnizor = stripslashes($p->furnizor);
	                    $a->isActive = 1;
	                    $a->save();
	                    $intrareid = $a->intrareid;
	                }
	                
	                $id_intrare = $p->id_intrare;
	                
	                DboArticole::strictFields(false);
	                $art = DboArticole::finder()->findByext_articolid($p->cod);
	                
	                $d = new DboIntrari_det();
	                $d->intrareid = $intrareid;
	                $d->articolid = $art->articolid;//$p->data;
	                $d->ext_articolid = $art->ext_articolid;//$p->data;
	                $d->denumire = $art->denumire;
	                $d->cant_nir = $p->cantitate;
	                $d->depozit = 0;
	                $d->save();
	                
	                $sql = "UPDATE articole SET furnizorid = '" . $f->furnizorid . "', denumire = '" . $p->denumire . "', isActive = 1 WHERE ext_articolid = '" . $p->cod . "'";
	                $art = DboArticole::finder()->findBySql($sql);
	            }
	        };
	        
	    }

	    
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['import_count'] = $tot;//"Au fost importate " . $tot . " articole.";
	    return json_encode($this->response);
	    
	}
	
	
	
	
	protected function loadGridIntrari(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    
	    $sql = "SELECT COUNT(intrareid) AS total FROM intrari WHERE isActive = 1";
	    DboIntrari::strictFields(true);
	    $fp = DboIntrari::finder()->findBySql($sql);
	    $recordsTotal = $fp->total;
	    //echo count((array)$sp1);
	    
	    $sql1 = "SELECT i.intrareid, i.data_intrare, i.nir, i.factura, i.tip, f.nume AS furnizor, f.furnizorid, sum(id.cant) AS cant, sum(id.cant_nir) AS cant_nir
                FROM intrari i LEFT JOIN furnizori f ON i.furnizorid = f.furnizorid
                LEFT JOIN intrari_det id ON i.intrareid = id.intrareid
                GROUP BY id.intrareid
                WHERE i.isActive = 1";
	    $sql = "SELECT i.intrareid, i.data_intrare, i.data_receptie, i.nir, i.factura, i.tip, i.gestiune, f.nume AS furnizor, f.furnizorid, sum(id.cant) - sum(id.cant_nir) AS dif
                FROM intrari i LEFT JOIN furnizori f ON i.furnizorid = f.furnizorid
                LEFT JOIN intrari_det id ON i.intrareid = id.intrareid AND id.isActive = 1
                WHERE i.isActive = 1 GROUP BY i.intrareid";
	    //echo $sql;
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $sql, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $sql, $where, $orderBy, $orderType, $start, $length );
	        //echo $sql;
	        $fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $sql, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){
	            $comanda = ($p->dif != 0) ? 'color:red;' : '';
	            $data[] = array (
	                'intrareid' => $p->intrareid,
	                'data_intrare' => date("d.m.Y", strtotime($p->data_intrare)),
	                'data_receptie' => ($p->data_receptie) ? date("d.m.Y", strtotime($p->data_receptie)) : '',
	                'nir' => '<span style="'.$comanda.'">' . $p->nir . '</span>',
	                'factura' => $p->factura,
	                'tip' => $p->tip,
	                'gestiune' => $p->gestiune,
	                'furnizor' => utf8_encode(stripslashes($p->furnizor)),
	                'furnizorid' => $p->furnizorid
	            );
	        }
	    };
	    //print_r($data);
	    
	    $this->response['err'] = FALSE;
	    $this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response, JSON_UNESCAPED_UNICODE);
	}
	
	protected function loadGridIntrariDet_cutree(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    //$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    //$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    //$orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $intrareid = $this->getPost('intrareid');
	    
	    $sql = "SELECT COUNT(intrareid) AS total FROM intrari_det WHERE intrareid = '" . $intrareid . "' AND isActive = 1";
	    DboIntrari_det::strictFields(true);
	    $fp = DboIntrari_det::finder()->findBySql($sql);
	    $recordsTotal = $fp->total;
	    //echo count((array)$sp1);
	    
	    $sql = "SELECT i.*, a.art_sn_serie AS serie FROM intrari_det i LEFT JOIN art_sn a ON i.art_sn_id = a.art_sn_id 
                WHERE i.intrareid = '" . $intrareid . "' AND i.isActive = 1 ORDER BY articolid";
	    
	    /* 
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }	        
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        
	        $sql = sprintf("%s %s", $sql, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $sql, $where, $orderBy, $orderType, $start, $length );
	    }
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $sql, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    */
	    
	    $sql = sprintf("%s limit %d , %d ", $sql, $start, $length);
	    $fp = DboArticole::finder()->findAllBySql($sql);
	    $recordsFiltered = $recordsTotal;
	    
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        $an = $this->getRep("Gest","Depozite");
	        $depozite[0] = array('denumire'=>'');
	        foreach ($an as $dep){
	            $depozite[$dep->catID] = array(
	                'denumire' => $dep->denumire
	            );
	        }
	        
	        //print_r($fp);
	        
	        //print_r($fp);
	        $fp1 = json_decode(json_encode($fp), true);
	        
	        //print_r($fp1);
	        
	        $data = $this->buildTree($fp1);
	        /*
	        foreach($fp as $p){
	            
	            
	            if ($p->cant_nir == 0) {
	                $children = $this->buildTree($elements, $element['id']);
	                if ($children) {
	                    $element['children'] = $children;
	                }
	                $branch[] = $element;
	            }
	            
	            
	            //$children = array();
	            $articolid = $p->articolid;
	            if($p->cant_nir == 0){
	                $children = array (
	                    'intrare_det_id' => $p->intrare_det_id,
	                    'articolid' => $p->articolid,
	                    'ext_articolid' => $p->ext_articolid,
	                    'denumire' => utf8_encode(stripslashes($p->denumire)),
	                    'cant' => $p->cant,
	                    'depozit' => $p->depozit,
	                    'depozitName' => !is_null($p->depozit) ? $depozite[$p->depozit]['denumire'] : '',
	                    'serie' => $p->serie
	                );
	            }
	            else {
	                $line = array (
	                    'intrare_det_id' => $p->intrare_det_id,
	                    'articolid' => $p->articolid,
	                    'ext_articolid' => $p->ext_articolid,
	                    'denumire' => utf8_encode(stripslashes($p->denumire)),
	                    'cant' => $p->cant,
	                    'depozit' => $p->depozit,
	                    'depozitName' => !is_null($p->depozit) ? $depozite[$p->depozit]['denumire'] : '',
	                    'serie' => $p->serie
	                );
	                
	            }
	            if (isset($children)){
	                //echo "ceva";
	                //$data = array('children' => $children);
	                //print_r($children);
	                //array_push($data['children'][], $children);
	                array_push($line, array('children' => $children));
	            }
	            
	            $data[] = $line;
	            //$dt[] = $data;
	             
	            
	        }
	        */
	        //$data = array_filter($dt);
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response, JSON_UNESCAPED_UNICODE);
	}
	
	
	protected function buildTree2(array $elements, $articolid = 0) {
	    $branch = array();
	    //print_r($elements);
	    //echo $intrareid;

	    foreach ($elements as $element) {
	        //print_r($element);
	        //echo $element->articolid;
	        if ($element->articolid == $articolid && $element->cant_nir == 0) {
	            $children = $this->buildTree2((array)$elements, $element->articolid);
	            //$element['rahat'][] = 'rahat';
	            //print_r($element);
	            echo "children";
	            if ($children) {
	                echo "children2";
	                //$element[] = array('children' => $children);
	                //array_push($element['children'], $children);
	                $element['children'] = $children;
	            }
	            
	        }
	        //$element = array('rahat' => 'rahat');
	        $branch[] = $element;
	    }
	    //print_r($branch);
	    return $branch;
	}
	
	//$tree = buildTree($rows);
	
	private function buildTree1($elements, $articolid = 0) {
	    $branch = array();
	    
	    foreach ($elements as $element) {
	        print_r($element);
	        //if ($element->articolid == $articolid) {
	        if ($element->cant_nir > 0) {
	            $children = $this->buildTree($element, $element->articolid);
	            if ($children) {
	                $element['children'][] = $children;
	            }
	            $branch[] = $element;
	        }
	    }
	    print_r($branch);
	    return $branch;
	}
	
	
	/*
	function buildTree(array $elements, $parentId = 0) {
	    $branch = array();
	    
	    foreach ($elements as $element) {
	        if ($element['parent_id'] == $parentId) {
	            $children = buildTree($elements, $element['id']);
	            if ($children) {
	                $element['children'] = $children;
	            }
	            $branch[] = $element;
	        }
	    }	    
	    return $branch;
	}
	*/
	
	
	public function buildTree($elements, $articolid = 0) {
	    $branch = array();
	    //print_r($elements);
	    foreach ($elements as $element) {
	        //if ($element['articolid'] == $articolid) {
	        echo $articolid;
	        if ($element['articolid'] == $articolid || $element['cant_nir'] == 0) {
	            print_r($element);
	            $children = $this->buildTree($elements, $element['articolid']);
	            print_r($children);
	            if ($children) {
	                $element['children'] = $children;
	            }
	            $branch[] = $element;
	        }
	        //$branch[] = $element;
	    }
	    print_r($branch);
	    return $branch;
	}
	
	
	protected function loadGridIntrariDet(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $intrareid = $this->getPost('intrareid');
	    
	    $sql = "SELECT COUNT(intrareid) AS total FROM intrari_det WHERE intrareid = '" . $intrareid . "' AND isActive = 1";
	    DboIntrari_det::strictFields(true);
	    $fp = DboIntrari_det::finder()->findBySql($sql);
	    $recordsTotal = $fp->total;
	    //echo count((array)$sp1);
	    
	    $sql = "SELECT i.intrare_det_id, i.articolid, i.ext_articolid, i.denumire, i.cant, i.depozit, i.cant_nir, sn.art_sn_serie AS serie, sum(i.cant) - sum(i.cant_nir) AS dif 
                FROM intrari_det i 
                LEFT JOIN art_sn sn ON i.art_sn_id = sn.art_sn_id AND sn.inv_id = 0 
                WHERE i.intrareid = '" . $intrareid . "' AND i.isActive = 1 GROUP BY i.articolid";
	    
	    $sql = "SELECT i.intrare_det_id, i.articolid, i.ext_articolid, i.denumire, i.cant, i.depozit, i.cant_nir, sn.art_sn_serie AS serie
                FROM intrari_det i
                LEFT JOIN art_sn sn ON i.art_sn_id = sn.art_sn_id AND sn.inv_id = 0
                WHERE i.intrareid = '" . $intrareid . "' AND i.isActive = 1";
	    
	    $sql = "SELECT i.intrare_det_id, i.articolid, i.ext_articolid, i.denumire, i.cant, i.depozit, i.cant_nir, sn.art_sn_serie AS serie, 
                (SELECT sum(id.cant) - sum(id.cant_nir) FROM intrari_det id WHERE id.intrareid = '" . $intrareid . "' AND id.articolid = i.articolid AND id.isActive = 1) as dif
                FROM intrari_det i
                LEFT JOIN art_sn sn ON i.art_sn_id = sn.art_sn_id AND sn.inv_id = 0
                WHERE i.intrareid = '" . $intrareid . "' AND i.isActive = 1";
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $sql, $where);//Search query without limit clause (No pagination)
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $sql, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $sql, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        $an = $this->getRep("Gest","Depozite");
	        $depozite[0] = array('denumire'=>'');
	        foreach ($an as $dep){
	            $depozite[$dep->catID] = array(
	                'denumire' => $dep->denumire
	            );
	        }
	            
	        
	        foreach($fp as $p){
	            //if($p->cant_nir != 0 && $p->dif != 0)
	            $diferente = ($p->dif != 0) ? 'color:red;' : '';
	            $data[] = array (
	                //'DT_RowId' => "row_" . $p->intrare_det_id,
	                'intrare_det_id' => $p->intrare_det_id,
	                'articolid' => $p->articolid,
	                'ext_articolid' => $p->ext_articolid,
	                'denumire' => "<span style=".$diferente.">" . utf8_encode(stripslashes($p->denumire)) . "</span>",
	                'cant' => $p->cant,
	                'depozit' => $p->depozit,
	                'depozitName' => !is_null($p->depozit) ? $depozite[$p->depozit]['denumire'] : '',
	                'serie' => strtoupper($p->serie),
	                'cant_nir' => $p->cant_nir,
	                'dif' => $p->dif
	            );
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response, JSON_UNESCAPED_UNICODE);
	}
	
	
	protected function saveIntrari(){
	    
	    if ($this->getPost("intrareid")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        $art = DboIntrari::finder()->findByintrareid($this->getPost("intrareid"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $art = new DboIntrari();
	    }
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('data_intrare','factura','furnizorid'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }

	    $art->data_intrare = datefmt($this->getPost('data_intrare'), "Y-m-d");;
	    $art->furnizor = $this->getPost('furnizor');
	    $art->furnizorid = $this->getPost('furnizorid');
	    $art->factura = $this->getPost('factura');
	    $art->tip = $this->getPost('tip');
	    $art->save();
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['intrareid'] = $art->intrareid;
	    return json_encode($this->response);
	}
	
	
	protected function deleteIntrari(){
	    
	    $intrareid = $this->getPost("intrareid");
	    
	    $art = DboIntrari::finder()->findByintrareid($this->getPost("intrareid"));
	    $art->isActive = 0;
	    $art->save();
	    
	    $sql = "UPDATE intrari_det SET isActive = 0 WHERE intrareid = '" . $intrareid . "'";
	    
	    DboIntrari_det::strictFields(false);
	    $a = DboIntrari_det::finder()->findAllBySql($sql);    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['intrareid'] = $art->intrareid;
	    return json_encode($this->response);
	}
	
	
	protected function saveDetIntrari(){
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('denumire', 'depozit', 'garantie'));//'articolid',
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    //$this->valid->valid_number(array('cant','pret','pretEuro'));
	    $this->valid->valid_number(array('cant'));
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Campul trebuie sa fie numeric.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    if($this->getPost('depozit') == 0){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu ati selectat depozitul.";
	        $this->response['errFields'] = array_unique(array('depozit'));
	        return json_encode($this->response);
	    }
	    if ($this->getPost('serie_start') || $this->getPost('serie_end')){
    	    $this->valid->valid_number(array('serie_start','serie_end'));
    	    if(!$this->valid->isValid()){
    	        $this->response['err'] = TRUE;
    	        $this->response['msg'] = "Campul trebuie sa fie numeric.";
    	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
    	        return json_encode($this->response);
    	    }
	    }
	    /*
	    if ($this->getPost('pret') > 0 && $this->getPost('pretEuro') > 0){
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Nu puteti folosi simultan pret lei si pret euro.";
	            $this->response['errFields'] = array('pret','pretEuro');
	            return json_encode($this->response);
	    }
	    */
	    // validez prima data drepturile pe CRUD
	    //DboMiscari_det::strictFields(FALSE);
	    if ($this->getPost("intrare_det_id")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        $pac = DboIntrari_det::finder()->findByintrare_det_id($this->getPost("intrare_det_id"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboIntrari_det();
	    }
	    
	    
	    $art_sn_id = 0;
	    $series = array();
	    //verific ce tip de inseriere este
	    
	    // inseriere cu ;
	    if ($this->getPost('serie') != ''){
	       $series = explode(";", trim($this->getPost('serie')));	       
	       if ((count($series) != $this->getPost('cant')) && $this->getPost('same_series') != '1'){
	           $this->response['err'] = TRUE;
	           $this->response['msg'] = "Numarul de serii nu este egal cu cantitatea introdusa.";
	           $this->response['errFields'] = array_unique(array('cant','serie'));
	           return json_encode($this->response);
	       }	    
	    }
	    
	    if ( $this->getPost('serie_start') != '' && $this->getPost('serie_end') != '' ){
	        for($i = $this->getPost('serie_start'); $i < ($this->getPost('serie_end') + 1); $i++){
	            $series[] = $this->getPost('serie_prefix') . $i . $this->getPost('serie_sufix');
	            //echo $this->getPost('serie_prefix') . $i;
	        }
	    }
	    if ($this->getPost('same_series')){
	        for($i = 0; $i < $this->getPost('cant')-1; $i++){
	            $series[] = $this->getPost('serie');
	        }
	    }	    
	    
	    $articolid = $this->getPost('articolid');
	    if($this->getPost("addArticol") == "true"){
	        //$articolid = $this->addArticol(trim($this->getPost('denumire')), 'buc', 0, 0);
			$articolid = $this->addArticol(trim($this->getPost('denumire')), 'buc', 0, 0, $this->getPost('furnizorid'), $this->getPost('cod_ext'), 0);
	    }
	    
	    
	    if(count($series) > 1 && !$this->getPost('same_series')){	        

	        //$series = explode(";", trim($this->getPost('serie')));
	        /*
	        if (count($series) != $this->getPost('cant')){
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Numarul de serii nu este egal cu cantitatea introdusa.";
	            $this->response['errFields'] = array_unique(array('cant','serie'));
	            return json_encode($this->response);
	        }
	        */
        
	        //doar daca nu are bifat "serii identice"
	        
	        foreach ($series as $serie){
	            
	            if ($this->getPost("intrari_det_id")) {
	                //$this->userPerm( $this->getPost("serviceid") );
	                //$this->operationPerm(PERM_FISASERVICE, 'U');
	                $pac = DboIntrari_det::finder()->findByintrari_det_id($this->getPost("intrari_det_id"));
	            }
	            else {
	                //$this->operationPerm(PERM_FISASERVICE, 'C');
	                $pac = new DboIntrari_det();
	            }
	            
	            //echo 'serie';
	            DboArt_sn::strictFields(false);
	            $art = ($this->getPost("art_sn_id")) ? DboArt_sn::finder()->findByart_sn_id($this->getPost("art_sn_id")) : new DboArt_sn();
	            
	            if ($this->getPost('explicatii') || $this->getPost('furtune') || $this->getPost('aspiratie') || $this->getPost('culoare')){
    	            $explicatii = array(
    	                'explicatii' => $this->getPost('explicatii'),//$this->getPost('art_sn_explicatii'),
    	                'furtune' => $this->getPost('furtune'),
    	                'aspiratie' => $this->getPost('aspiratie'),
    	                'culoare' => $this->getPost('culoare'),
    	            );
	            }
	            
	            $art->art_sn_articolid = $articolid;//$this->getPost('articolid');
	            $art->art_sn_serie = strtoupper($serie);
	            $art->art_sn_cant = 1;
	            $art->art_sn_denumire = $this->getPost('denumire');
	            $art->art_sn_depozit = $this->getPost('depozit');
	            $art->art_sn_explicatii = (isset($explicatii)) ? serialize($explicatii) : "";//serialize($explicatii)
	            $art->save();
	            $art_sn_id = $art->art_sn_id;
	            
	            $pac->intrareid = $this->getPost('intrareid');
	            $pac->articolid = $articolid;//$this->getPost('articolid');
	            $pac->ext_articolid = $this->getPost('ext_articolid');
	            $pac->denumire = $this->getPost('denumire');
	            //$pac->serie = $this->getPost('serie');
	            $pac->cant = 1;//$this->getPost('cant');
	            $pac->depozit = $this->getPost('depozit');
	            $pac->art_sn_id = $art_sn_id;
	            //$pac->pret = $this->getPost('pret');
	            //$pac->pretEuro = $this->getPost('pretEuro');
	            //$pac->observatii = $this->getPost('observatii');
	            $pac->isActive = 1;
	            $pac->save();
	        }    	    
	    }
	    else{
	        //echo 'single';
	        if($this->getPost("art_sn_id") || $this->getPost('serie') != ''){
                DboArt_sn::strictFields(false);
                $art = ($this->getPost("art_sn_id")) ? DboArt_sn::finder()->findByart_sn_id($this->getPost("art_sn_id")) : new DboArt_sn();
                
                $explicatii = array(
                    'explicatii' => $this->getPost('explicatii'),
                    'furtune' => $this->getPost('furtune'),
                    'aspiratie' => $this->getPost('aspiratie'),
                    'culoare' => $this->getPost('culoare'),
                );	        
            
                $art->art_sn_articolid = $articolid;//$this->getPost('articolid');
                $art->art_sn_serie = strtoupper($this->getPost('serie'));
                $art->art_sn_denumire = $this->getPost('denumire');
                $art->art_sn_depozit = $this->getPost('depozit');
                $art->art_sn_cant = $this->getPost('cant');
                $art->art_sn_explicatii = serialize($explicatii);
                $art->save();
                $art_sn_id = $art->art_sn_id;
	        }
            
    	    $pac->intrareid = $this->getPost('intrareid');
    	    $pac->articolid = $articolid;//$this->getPost('articolid');
    	    $pac->ext_articolid = $this->getPost('ext_articolid');
    	    $pac->denumire = $this->getPost('denumire');
    	    $pac->cant = $this->getPost('cant');
    	    $pac->cant_nir = $this->getPost('cant_nir');
    	    $pac->depozit = $this->getPost('depozit');
    	    $pac->art_sn_id = $art_sn_id;
    	    $pac->isActive = 1;
    	    $pac->save();

	    }
	    
	    // actualizez datele in nomenclator articole
	    if($articolid > 0){
    	    $art = DboArticole::finder()->findByarticolid($articolid);//$this->getPost('articolid');
    	    $art->catID = $this->getPost('catid');
    	    $art->producator = $this->getPost('producator');
    	    $art->furnizorid = $this->getPost('furnizorid');
    	    //$art->denumire = $this->getPost('denumire');
    	    $art->stoc_rec = ($art->stoc_rec == 0) ? $this->getPost('stoc_rec') : $art->stoc_rec;
    	    //$art->pret = $this->getPost('pret');
    	    //$art->pretEuro = $this->getPost('pretEuro');
    	    $art->garantie = $this->getPost('garantie');
    	    $art->um = $this->getPost('um');
    	    $art->cod_int = $this->getPost('cod_int') ? $this->getPost('cod_int') : '';
    	    $art->cod_ext = ($art->cod_ext == '') ? strtoupper($this->getPost('cod_ext')) : $art->cod_ext; //$this->getPost('cod_ext') ? strtoupper($this->getPost('cod_ext')) : '';
    	    $art->save();
	    }
	    
	    // daca este din claim, adaug in service_claim si intrare_det_id
	    if($this->getPost('claimid') != ''){
	        $claim = DboService_claim::finder()->findByclaimid( $this->getPost('claimid') );
	        $claim->intrare_det_id = $pac->intrare_det_id;
	        $claim->save();
	    }
	    
	    //$this->updateStocIntrari($this->getPost('articolid'));
	    
	    if ($this->getPost('cant') != 0){
    	    $intr = DboIntrari::finder()->findByintrareid($this->getPost("intrareid"));
    	    if( is_null($intr->data_receptie) ){
    	        $intr->data_receptie = date('Y-m-d H:i');
    	        $intr->save();
    	    }
	    }

	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['intrare_det_id'] = $pac->intrare_det_id;
	    return json_encode($this->response);
	}
	
	
	protected function deleteDetIntrari(){
	    
	    DboIntrari_det::strictFields(false);
	    $a = DboIntrari_det::finder()->findByintrare_det_id( $this->getPost("intrare_det_id") );
	    $a->isActive = 0;
	    $a->save();
	    
	    if($a->art_sn_id > 0){
    	    DboArt_sn::strictFields(false);
    	    $b = DboArt_sn::finder()->findByart_sn_id( $a->art_sn_id );
    	    $b->isActive = 0;
    	    $b->save();
	    }
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	    
	    /*
	    if ($this->isUsedArticol($this->getPost("articolid"))){
	        $this->response['err'] = FALSE;
	        $this->response['msg'] = "Articolul apare in inregsitrari !";
	        return json_encode($this->response);
	    }
	    else {
	        DboArticole::strictFields(false);
	        $a = DboArticole::finder()->findByarticolid( $this->getPost("articolid") );
	        $a->isActive = 0;
	        $a->save();
	        
	        $this->response['err'] = FALSE;
	        $this->response['msg'] = "Operatiune reusita !";
	        return json_encode($this->response);
	    }
	    */
	}
	
	
	protected function BatchProcessIntrari(){
	    
	    $intrari_ids = explode(',', $this->getPost('ids'));
	    //echo $this->getPost('ids');
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('batch_depozit'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    
	    // validez prima data drepturile pe CRUD
	    DboIntrari_det::strictFields(FALSE);	    
	    $select = "SELECT * FROM intrari_det WHERE intrare_det_id IN (".$this->getPost('ids').")";
	    $series = DboIntrari_det::finder()->findAllBySql($select);
	    
	    
	    if(count($series) > 0){	        
	        foreach ($series as $p){
	            $sql = "UPDATE intrari_det SET cant = '" . $p->cant_nir . "', depozit = '" . $this->getPost("batch_depozit") . "' 
                       WHERE intrare_det_id  = '" . $p->intrare_det_id . "'";
	            DboIntrari::finder()->findBySql($sql);
	            //$this->updateStocIntrari($p->articolid);	          
	        }	        
	    }
	   	    
	    //$this->updateStocIntrari($this->getPost('articolid'));
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    //$this->response['intrare_det_id'] = $pac->intrare_det_id;
	    return json_encode($this->response);
	}
	
	
	
	protected function loadGridReclamatii(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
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
				   DATE_FORMAT(s.data_in_service, '%d.%m.%Y') AS data_in_service, s.data, DATE_FORMAT(s.data_facturii, '%d.%m.%Y') AS data_facturii,
				   s.angajatid, f.nume AS nume_producator, s.status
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );	        
	        
	        $fp = DboContracte::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);	        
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
	            $data[] = array (
	                'claimid' => $p->claimid,
	                'serviceid' => $p->serviceid,
	                'articolid' => $p->articolid,
	                'cod_ext' => strtoupper($p->cod_ext),
	                'denumire' => cleanText($p->denumire),
	                'serie' => strtoupper($p->serie),
	                'data_in_service' => $p->data_in_service,
	                'data_facturii' => $p->data_facturii,
	                'cod_ext_replace1' => $p->cod_ext_replace1,
	                'cod_ext_replace2' => $p->cod_ext_replace2,
	                'cod_ext_replace3' => $p->cod_ext_replace3,
	                'defect' => cleanText($p->defect),
	                'nume_producator' => $p->nume_producator,
	                'status' => $p->status,
	                'data' => (!is_null($p->data)) ? date_format(date_create($p->data),"d.m.Y") : '',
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
	
	
	
	
	/**********
	 *
	 * start dezmembrari
	 *
	 */
	
	protected function loadGridDez(){
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    //'dez_dep_in_name' => (strtr($p->dez_dep_in, $depozit_name) != '0') ? strtr($p->dez_dep_in, $depozit_name) : '',
	    
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    /*
	     $where_date = '';
	     $where_furnizor = ($this->getPost('furnizorid') != "") ? " AND f.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";
	     
	     if($this->getPost('date_from') != ''){
	     $where_date = ' AND c.data >= "' . datefmt($this->getPost('date_from'), "Y-m-d") . '"';
	     }
	     if($this->getPost('date_to') != ''){
	     $where_date = ' AND c.data <= "' . datefmt($this->getPost('date_to'), "Y-m-d") . '"';
	     }
	     if($this->getPost('date_from') != '' AND $this->getPost('date_to') != ''){
	     $where_date = ' AND c.data BETWEEN "' . datefmt($this->getPost('date_from'), "Y-m-d") . '" AND "' . datefmt($this->getPost('date_to'), "Y-m-d") . '"';
	     }
	     */
	    
	    $select = "SELECT dz.dez_id AS dez_id, dz.articolid AS from_articolid, dz.denumire AS from_denumire, dz.serie AS from_serie,                     
                    dz.depozit_in AS dez_dep_in, dz.depozit_out AS dez_dep_out, dz.miscari_id
                    FROM dezmembrari dz 
                    WHERE dz.isActive = 1 ";
	    
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    //echo count($fp);
	    //echo $select;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                //$where[]="t." . $column . " like '%".$_POST['search']['value']."%'";
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        $where = " HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        //$where = " AND (".implode(" OR " , $where) . ")";// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboCom_fur_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s  ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    $sum = 0;
	    if( count($fp) > 0 ){
	        $i = 1;
	        
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'dez_id' => $p->dez_id,
	                'from_articolid' => $p->from_articolid,
	                'from_denumire' => cleanText($p->from_denumire),
	                'from_serie' => $p->from_serie,
	                'dez_dep_in' => $p->dez_dep_in,
	                'dez_dep_out' => $p->dez_dep_out,
	                'dez_dep_in_name' => (strtr($p->dez_dep_in, $depozit_name) != '0') ? strtr($p->dez_dep_in, $depozit_name) : '',
	                //'dez_articolid' => $p->dez_articolid,
	                //'dez_denumire' => $p->dez_denumire,
	                //'dez_serie' => $p->dez_serie,
	                //'dez_iesit' => $p->dez_iesit,
	                'miscari_id' => $p->miscari_id,
	            );
	            $i++;
	            
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function loadGridDezDet(){
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    //$prod_search = $this->getPost('prod_search');
	    //$status_search = $this->getPost('status_search');
	    
	    $dez_id = ($this->getPost('dez_id')) ? $this->getPost('dez_id') : 0;
	    
	    
	    DboDezmembrari_det::strictFields(true);
	    $select = "SELECT COUNT(d.dez_id) AS total
				FROM dezmembrari_det d
                LEFT JOIN articole a ON d.articolid = a.articolid
				WHERE dez_id = '" . $dez_id . "' AND d.isActive = 1 ";
	    
	    DboDezmembrari::strictFields(true);
	    $fp = DboDezmembrari::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "SELECT d.* FROM dezmembrari_det d
            LEFT JOIN articole a ON d.articolid = a.articolid
			WHERE dez_id = '" . $dez_id . "' AND d.isActive = 1 ";
	    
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboDezmembrari::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    //echo $sql;
	    
	    $fp = DboDezmembrari::finder()->findAllBySql($sql);
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            $data[] = array (
	                'dez_det_id' => $p->dez_det_id,
	                'dez_id' => $p->dez_id,
	                'articolid' => $p->articolid,
	                'denumire' => cleanText($p->denumire),
	                'serie' => strtoupper($p->serie),
	                'iesit' => $p->iesit,
	                'intrat' => $p->intrat,
	                'depozit' => $p->depozit,
	                'depozit_name' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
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
	
	
	
	
	protected function saveDezmembrari(){
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('from_articolid', 'dez_dep_out', 'dez_dep_in'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    $this->valid->valid_number(array('dez_dep_out', 'dez_dep_in'));
	    
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Campul trebuie sa fie numeric.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }    
	    
	    // obtin datele din inregistarea curent sau adaug alta noua
	    $dez_id = $this->getPost('dez_id');
	    DboDezmembrari::strictFields(FALSE);
	    //e din dezasamblari
	    if ($this->getPost("dez_id") > 0){
	        $dez = DboDezmembrari::finder()->findBydez_id($this->getPost("dez_id"));
	    }
	    else{
	        $dez = new DboDezmembrari();
	        $dez->data_dez = date('Y-m-d H:i');
	    }
	    
	    
	    // validare serie articol
	    $art_sn_id = 0;
	    $check = $this->checkSerial($this->getPost('from_articolid'), $dez->serie, trim($this->getPost('from_serie')), 1, 1, 'from_serie');
	    
	    if(!$check['error']){
	        $art_sn_id = $check['art_sn_id'];
	    }
	    elseif (isset($check[art_sn_id]) && $check[art_sn_id] == 0){
	        $art_sn_id = 0;
	    }
	    else{
	        return json_encode($check);
	    }
	    
	    $art_sn_id = (trim($this->getPost('from_serie')) != '') ? trim($this->getPost('from_serie')) : $art_sn_id;
	    
	    //obtin datele vechi din db
	    $dez_from_serie = $dez->serie;
	    $dez_old_art_sn_id = $dez->art_sn_id;
	    $dez_old_from_depozit = $dez->depozit_out;

	    
	    //generez si miscarea de transfer, produsul dezmembrat il bag in depozit out, produsul vandut in locatia initiala a dezmembratului
	    DboMiscari::strictFields(false);
	    if ($this->getPost("dez_id")) {
	        //il caut in miscari dupa tip = "DZ" si tip_id = dez_id
	        $misc = DboMiscari::finder()->findBytipAndtip_idAndisActive('DZ', $this->getPost("dez_id"),1);
	    }
	    else {
	        $misc = new DboMiscari();
	        $misc->data = date('Y-m-d H:i');
	    }
	    $misc->angajat_out = $this->getRep('user','UserID');
	    $misc->angajat_in = $this->getRep('user','UserID');
	    $misc->tip = 'DZ';
	    $misc->tip_id = $dez_id;
	    $misc->partener = 0;
	    $misc->status = 1;
	    $misc->save();
	    $dez_miscari_id = $misc->miscari_id;
	    
	    
	    //daca produsul provine dintr-un articol deja dezmembrat, fac transferul produsului initial cu valoare 0 pentru a pastra trasabilitatea
	    //provine din articol dezmembrat daca depozitul din care iese = depozit in care intra sau mai gasesc aceeasi serie
	    DboAngajati::strictFields(true);
	    $query = sprintf("SELECT dez_id FROM dezmembrari WHERE isActive = 1 AND articolid = '%s' and serie = '%s' LIMIT 1 ", $this->getPost('from_articolid'), $this->getPost('from_serie'));
	    $a = DboAngajati::finder()->findBysql($query);
	    
	    if($this->getPost('dez_dep_out') == $this->getPost('dez_dep_in') && count($a) > 0){
	        $iesit = 0;
	        $intrat = 0;
	    }
	    else{
	        $iesit = 1;
	        $intrat = 1;
	    }
	    
	    //introduc si in transfer produsul dezmembrat
	    DboMiscari_det::strictFields(true);
	    if ($this->getPost("dez_id")){
	        //scot produsul dezmembrat din depozitul initial
	        $sql = "UPDATE miscari_det SET
                    miscari_id = '".$dez_miscari_id."', articolid = '".$this->getPost('from_articolid')."', denumire = '".$this->getPost('from_denumire')."', serie = '".$this->getPost('from_serie')."', iesit = '".$iesit."', depozit = '".$this->getPost('dez_dep_out')."'
                    WHERE miscari_id = '".$this->getPost('dez_miscari_id')."' AND articolid = '".$this->getPost('from_articolid')."' AND isActive = 1;";
	        $fp = DboMiscari_det::finder()->findBySql($sql);
	        //bag produsul dezmembrat in depozitul de dezmembrate
	        $sql = "UPDATE miscari_det SET
                    miscari_id = '".$dez_miscari_id."', articolid = '".$this->getPost('from_articolid')."', denumire = '".$this->getPost('from_denumire')."', serie = '".$this->getPost('from_serie')."', intrat = '".$intrat."', depozit = '".$this->getPost('dez_dep_in')."'
                    WHERE miscari_id = '".$this->getPost('dez_miscari_id')."' AND articolid = '".$this->getPost('from_articolid')."' AND isActive = 1;";
	        $fp = DboMiscari_det::finder()->findBySql($sql);
	    }
	    else    {
	        $sql = "INSERT INTO miscari_det (miscari_id, articolid, denumire, serie, iesit, intrat, depozit, comandat) VALUES ";
	        //scot produsul dezmembrat din depozitul initial
	        $sql .= "('".$dez_miscari_id."', '".$this->getPost('from_articolid')."', '".$this->getPost('from_denumire')."',  '".$this->getPost('from_serie')."',  '".$iesit."', 0,  '".$this->getPost('dez_dep_out')."', 0), ";
	        //bag produsul dezmembrat in depozitul de dezmembrate
	        $sql .= "('".$dez_miscari_id."', '".$this->getPost('from_articolid')."', '".$this->getPost('from_denumire')."',  '".$this->getPost('from_serie')."',  0, '".$intrat."', '".$this->getPost('dez_dep_in')."', 0); ";
	        $fp = DboMiscari_det::finder()->findBySql($sql);
	    }
	    
	    //modificare in art_sn
	    //update la art_sn cu noua locatie a depozitului daca este cazul
	    DboArt_sn::strictFields(true);
	    $sn_sql = "UPDATE art_sn SET art_sn_depozit = '" . $this->getPost('dez_dep_in') . "' WHERE
                art_sn_articolid = '" . $this->getPost('from_articolid') . "' AND art_sn_serie = '" . $this->getPost('from_serie') . "'";
	    $art_sn = DboArt_sn::finder()->findBySql($sn_sql);
	    //daca este alt sn, il repun pe cel vechi in depozitul initial
	    if($dez_old_art_sn_id != $art_sn_id){
	        $sn_sql = "UPDATE art_sn SET art_sn_depozit = '" . $dez_old_from_depozit . "' WHERE
                    art_sn_id = '" . $dez_old_art_sn_id . "'";
	        $art_sn = DboArt_sn::finder()->findBySql($sn_sql);
	    }
	    
	    
	    //acum fac updateul in dezmembrari cu toate datele disponibile
	    $dez->miscari_id = $dez_miscari_id;
	    $dez->angajatid = $this->getRep('user','UserID');
	    $dez->articolid = $this->getPost('from_articolid');
	    $dez->denumire = $this->getPost('from_denumire');
	    $dez->serie = strtoupper($this->getPost('from_serie'));
	    $dez->art_sn_id = $art_sn_id;
	    $dez->depozit_out = $this->getPost('dez_dep_out');
	    $dez->depozit_in = $this->getPost('dez_dep_in');
	    $dez->save();
	    $dez_id = $dez->dez_id;
	    $data_dez = $dez->data_dez;

	    $sql = "UPDATE miscari SET tip_id = '" . $dez_id . "' WHERE miscari_id = '" . $dez_miscari_id . "'";
	    $msc = DboArt_sn::finder()->findBySql($sql);
	    	    
	    
	    // sterg articolul daca a fost creat si nu mai este utilizat
	    /*
	     if($old_articolid && $old_articolid != $this->getPost('articolid')){
	     $clean_articolid = $this->CleanUnusedArticol($old_articolid);
	     }
	     */
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['dez_id'] = $dez_id;
	    $this->response['miscari_id'] = $dez_miscari_id;
	    return json_encode($this->response);
	}
	
	
	protected function rezolvatDezmembrari(){
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('from_articolid', 'dez_dep_out', 'dez_dep_in'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    $this->valid->valid_number(array('dez_dep_out', 'dez_dep_in'));
	    
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Campul trebuie sa fie numeric.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    
	    // obtin datele din inregistarea curent sau adaug alta noua
	    $dez_id = $this->getPost('dez_id');
	    DboDezmembrari::strictFields(FALSE);
	    //e din dezasamblari
	    if ($this->getPost("dez_id") > 0){
	        $dez = DboDezmembrari::finder()->findBydez_id($this->getPost("dez_id"));
	    }
	    
	    $art_sn_id = (trim($this->getPost('from_serie')) != '') ? trim($this->getPost('from_serie')) : '';	    
	    
	    //introduc si in transfer produsul dezmembrat pe depozitul initial
	    DboMiscari_det::strictFields(true);
        $sql = "INSERT INTO miscari_det (miscari_id, articolid, denumire, serie, iesit, intrat, depozit, comandat) VALUES ";
        //scot produsul dezmembrat din depozitul initial
        $sql .= "('".$dez->miscari_id."', '".$this->getPost('from_articolid')."', '".$this->getPost('from_denumire')."',  '".$this->getPost('from_serie')."',  '1', 0,  '".$this->getPost('dez_dep_in')."', 0), ";
        //bag produsul dezmembrat in depozitul de dezmembrate
        $sql .= "('".$dez->miscari_id."', '".$this->getPost('from_articolid')."', '".$this->getPost('from_denumire')."',  '".$this->getPost('from_serie')."',  0, '1', '".$this->getPost('dez_dep_out')."', 0); ";
        $fp = DboMiscari_det::finder()->findBySql($sql);	    
	    
	    //modificare in art_sn
	    //update la art_sn cu noua locatie a depozitului daca este cazul
	    DboArt_sn::strictFields(true);
	    $sn_sql = "UPDATE art_sn SET art_sn_depozit = '" . $this->getPost('dez_dep_out') . "' WHERE
                art_sn_articolid = '" . $this->getPost('from_articolid') . "' AND art_sn_serie = '" . $this->getPost('from_serie') . "'";
	    $art_sn = DboArt_sn::finder()->findBySql($sn_sql);

	    
	    //acum fac updateul in dezmembrari cu toate datele disponibile
	    $dez->miscari_id = $dez_miscari_id;
	    $dez->angajatid = $this->getRep('user','UserID');
	    $dez->articolid = $this->getPost('from_articolid');
	    $dez->denumire = $this->getPost('from_denumire');
	    $dez->serie = strtoupper($this->getPost('from_serie'));
	    $dez->art_sn_id = $art_sn_id;
	    $dez->depozit_out = $this->getPost('dez_dep_in'); //$this->getPost('dez_dep_out'); 
	    $dez->depozit_in = $this->getPost('dez_dep_out');//$this->getPost('dez_dep_in');
	    $dez->save();
	    
	    /*
	    $dez_id = $dez->dez_id;
	    $data_dez = $dez->data_dez;	    
	    $sql = "UPDATE miscari SET tip_id = '" . $dez_id . "' WHERE miscari_id = '" . $dez_miscari_id . "'";
	    $msc = DboArt_sn::finder()->findBySql($sql);
	    */
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['dez_id'] = $dez_id;
	    $this->response['miscari_id'] = $dez_miscari_id;
	    return json_encode($this->response);
	}
	
	
	protected function deleteDezmembrari()	{  
	    
	    $pac = DboDezmembrari::finder()->findBydez_id($this->getPost("dez_id"));
        $miscari_id = $pac->miscari_id; //pentru miscari
	    $dez_id = $pac->dez_id; //pentru dezmembrari
	    
	    DboDezmembrari::strictFields(TRUE);
	    $sql = "UPDATE dezmembrari SET isActive = 0 WHERE dez_id = '". $dez_id . "';";
	    $fp = DboDezmembrari::finder()->findBySql($sql);
	    $sql = "UPDATE dezmembrari_det SET isActive = 0 WHERE dez_id = '". $dez_id . "';";
	    $fp = DboDezmembrari::finder()->findBySql($sql);
	    $sql = "UPDATE miscari SET isActive = 0 WHERE miscari_id = '". $miscari_id . "';";
	    $fp = DboDezmembrari::finder()->findBySql($sql);	
	    $sql = "UPDATE miscari_det SET isActive = 0 WHERE miscari_id = '". $miscari_id . "';";
	    $fp = DboDezmembrari::finder()->findBySql($sql);
	    
	    //to do: trebuie sa repun art_sn in depozitele corecte;
	    $asql = "UPDATE art_sn SET art_sn_depozit = '" . $pac->depozit_out . "' WHERE art_sn_id = '" . $pac->art_sn_id . "'";
	    $art_sn = DboArt_sn::finder()->findBySql($asql);
	    
	    //sterg art_sn create pt piesele dezmembrate
	    $sql = "SELECT * FROM dezmembrari_det WHERE dez_id = '" . $dez_id . "'";
	    $dez = DboDezmembrari_det::finder()->findAllBySql($sql);
	    if(count($dez) > 0){
	        foreach($dez as $d){
	            if($d->art_sn_id > 0){
	                //sterg art_sn deoarece a fost adaugat/creat prin dezmembrare
	                $asql = "UPDATE art_sn SET isActive = 0 WHERE art_sn_id = '" . $d->art_sn_id . "'";
	                echo $asql;
	                $art_sn = DboArt_sn::finder()->findBySql($asql);
	            }
	        }
	    }
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	protected function saveDezmembrariDet(){
	    
	    if($this->getPost('dez_tip') == 'asamblare') { 
	        return $this->editAsamblare(); 
	    }
	    if($this->getPost('dez_tip') == 'dezmembrare') {
	        return $this->editDezmembrare();
	    }
	    
	    
	}
	
	protected function exportDezmembrari(){
	    //pentru inventarele procesate, inchise
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    
	    $select = "SELECT d.dez_id, d.miscari_id, d.articolid, d.denumire, d.serie, d.depozit_out, d.depozit_in, 
                    dd.articolid AS articolid_dez, dd.denumire AS denumire_dez, dd.serie AS serie_dez, dd.iesit AS iesit_dez, dd.intrat AS intrat_dez, 
                    dd.depozit AS depozit_dez, a.nume, f.nume AS furnizor
                    FROM dezmembrari d
                    LEFT JOIN dezmembrari_det dd ON d.dez_id = dd.dez_id
                    LEFT JOIN miscari m ON d.miscari_id = m.miscari_id
                    LEFT JOIN angajati a ON m.angajat_out = a.angajatid
                    LEFT JOIN articole ar ON dd.articolid = ar.articolid
                    LEFT JOIN furnizori f ON ar.furnizorid = f.furnizorid
                    WHERE d.isActive = 1 AND dd.isActive = 1
                    ORDER BY d.dez_id ASC";
	    
	    //echo $select
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    
	    $data = array();
	    $dez_id = '';
	    //$show_total = false;
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){
	            $i++;
	            
	            //if ($dez_id != $p->dez_id){
	                //dezmembrare noua	                
	                $data[] = array (
	                    'dez_id' => $p->dez_id,
	                    'miscare_id' => 'DZ ' . $p->miscari_id,
	                    'angajat' => $p->nume,
	                    'articolid' => $p->articolid,
	                    'denumire' => cleanText($p->denumire),
	                    'serie' => cleanText($p->serie),
	                    //'cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                    'depozit_iesit' => (strtr($p->depozit_out, $depozit_name) != '0') ? strtr($p->depozit_out, $depozit_name) : '',
	                    'depozit_intrat' => (strtr($p->depozit_in, $depozit_name) != '0') ? strtr($p->depozit_in, $depozit_name) : '',	 
	                    'articolid_dez' => $p->articolid_dez,
	                    'denumire_dez' => cleanText($p->denumire_dez),
	                    'serie_dez' => cleanText($p->serie_dez),	                    
	                    'iesit_dez' => $p->iesit_dez,
	                    'intrat_dez' => $p->intrat_dez,
	                    'depozit_dez' => (strtr($p->depozit_dez, $depozit_name) != '0') ? strtr($p->depozit_dez, $depozit_name) : '',
	                    'furnizor' => $p->furnizor
	                );	                
	                $dez_id = $p->dez_id;
	                //$inv_id = $p->inv_id;
	                //$total = $p->cant;
	                
	            /*	                
	            }
	            else{
	                //
	                if($p->unic == 1){
	                    //echo $articolid . '-' . $inv_id . ';';
	                    // este pozitie noua in inventar
	                    $inv_id = $p->inv_id;
	                    $total = $total + $p->cant;
	                    $show_total = true;
	                    
	                    $data[] = array (
	                        //'inv_id' => $p->inv_id,
	                        'articolid' => $p->articolid,
	                        'denumire' => cleanText($p->denumire),
	                        'cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                        'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	                        'explicatii' => '',
	                        'culoare' => '',
	                        'furtune' => '',
	                        'aspiratie' => ''
	                    );
	                }
	                else{
	                    // acelasi produs cu serii
	                    
	                    $data[] = array (
	                        //'inv_id' => $p->inv_id,
	                        'articolid' => '-',
	                        'denumire' => '- ' . $p->serie,
	                        'cant' => number_format($p->cant, 2, '.', ''),//number_format($p->cant, 2),
	                        'depozit' => (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '',
	                        'explicatii' => $explicatii,
	                        'culoare' => $culoare,
	                        'furtune' => $furtune,
	                        'aspiratie' => $aspiratie
	                    );
	                }
	            }
	        }
	        */
	        }
	    }
	    else{
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu exista date despre inventarul precedent.";
	        return json_encode($this->response);
	    }
	    
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	    
	}
	
	protected function editAsamblare(){
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('dez_articolid', 'dez_intrat', 'depozit_asamb'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    $this->valid->valid_number(array('dez_intrat'));
	    
	    if($this->getPost("addArticol") != "true"){
	        $this->valid->filled_out(array('dez_articolid'));
	        if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    }
	    
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Campul trebuie sa fie numeric.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    
	    
	    //aduc datele existente in dezmembrari_det pt comparare cu cele noi
	    DboDezmembrari_det::strictFields(FALSE);
	    if ($this->getPost("dez_det_id")){
	        $dez = DboDezmembrari_det::finder()->findBydez_det_id($this->getPost("dez_det_id"));
	    }
	    else{
	        $dez = new DboDezmembrari_det();
	    }
	    
	    
	    //scot din art_sn daca a fost introdus
	    $art_sn_id = 0;
	    if($this->getPost('dez_serie')){
	        DboArt_sn::strictFields(false);
	        if ($this->getPost('dez_serie')) {
	            $art = DboArt_sn::finder()->findByart_sn_serie($this->getPost('dez_serie'));
	        }
	        
	        $art->art_sn_articolid = $this->getPost('dez_articolid');
	        $art->art_sn_denumire = $this->getPost('dez_denumire');
	        $art->art_sn_serie = $this->getPost('dez_serie');
	        $art->art_sn_iesit = $this->getPost('dez_intrat');
	        //$art->art_sn_depozit = $this->getPost('dez_dep_in');
	        $art->save();
	        $art_sn_id = $art->art_sn_id;
	    }
	    // end art_sn
	    
	    
	    // introduc in dezmembrari_det
	    $dez->dez_id = $this->getPost('dez_id');
	    $dez->articolid = $this->getPost('dez_articolid');
	    $dez->denumire = $this->getPost('dez_denumire');
	    $dez->intrat = $this->getPost('dez_intrat');
	    $dez->serie = strtoupper($this->getPost('dez_serie'));
	    $dez->depozit = $this->getPost('depozit_asamb');
	    $dez->art_sn_id = $art_sn_id;
	    $dez->save();
	    $dez_det_id = $dez->dez_det_id;
	    
	    // generez si miscarea de transfer, produsul dezmembrat il bag in depozit out, produsul vandut in locatia initiala a dezmembratului
	    DboMiscari_det::strictFields(false);
	    if ($this->getPost("dez_det_id")) {
	        $misc = DboMiscari_det::finder()->findBymiscari_idAndarticolid($this->getPost("miscari_id"),$this->getPost("dez_articolid"));
	    }
	    else {
	        $misc = new DboMiscari_Det();
	    }
	    $misc->miscari_id = $this->getPost("miscari_id");
	    $misc->articolid = $this->getPost('dez_articolid');
	    $misc->dez_id = $dez_det_id;
	    $misc->denumire = $this->getPost('dez_denumire');
	    $misc->serie = $this->getPost('dez_serie');
	    $misc->iesit = $this->getPost('dez_intrat');
	    $misc->depozit = $this->getPost('depozit_asamb');
	    $misc->comandat = $this->getPost('dez_intrat');
	    $misc->save();
	    // end miscari_det
	    
	    // sterg articolul daca a fost creat si nu mai este utilizat
	    /*
	     if($old_articolid && $old_articolid != $this->getPost('articolid')){
	     $clean_articolid = $this->CleanUnusedArticol($old_articolid);
	     }
	     */
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['dez_det_id'] = $dez_det_id;
	    return json_encode($this->response);
	}
	
	
	
	protected function editDezmembrare(){
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('dez_articolid', 'dez_iesit'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    $this->valid->valid_number(array('dez_iesit'));
	    
	    if($this->getPost("addArticol") != "true"){
	        $this->valid->filled_out(array('dez_articolid'));
	        if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    }
	    
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Campul trebuie sa fie numeric.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    
	 
	    //aduc datele existente in dezmembrari_det pt comparare cu cele noi
	    DboDezmembrari_det::strictFields(FALSE);
	    if ($this->getPost("dez_det_id")){
	        $dez = DboDezmembrari_det::finder()->findBydez_det_id($this->getPost("dez_det_id"));
	    }
	    else{
	        $dez = new DboDezmembrari_det();
	    }

	    
	    //adaug in art_sn
	    $art_sn_id = 0;
	    if($this->getPost('dez_serie')){
    	    DboArt_sn::strictFields(false);
    	    if ($this->getPost('dez_serie')) {
    	        $art = DboArt_sn::finder()->findByart_sn_serie($this->getPost('dez_serie'));
    	    }
    	    else {
    	        $art = new DboArt_sn();
    	        
    	        $art->art_sn_articolid = $this->getPost('dez_articolid');
    	        $art->art_sn_denumire = $this->getPost('dez_denumire');
    	        $art->art_sn_serie = $this->getPost('dez_serie');
    	        $art->art_sn_cant = $this->getPost('dez_iesit');
    	    }
    	    if($art){
        	    $art->art_sn_depozit = $this->getPost('dez_dep_in');
        	    $art->save();
        	    $art_sn_id = $art->art_sn_id;
    	    }
	    }
	    // end art_sn
	    
	    
	    // introduc in dezmembrari_det
	    $dez->dez_id = $this->getPost('dez_id');
	    $dez->articolid = $this->getPost('dez_articolid');
	    $dez->denumire = $this->getPost('dez_denumire');
	    $dez->iesit = $this->getPost('dez_iesit');
	    $dez->serie = strtoupper($this->getPost('dez_serie'));
	    $dez->depozit = $this->getPost('dez_dep_in');
	    $dez->art_sn_id = $art_sn_id;
	    $dez->save();
	    $dez_det_id = $dez->dez_det_id;	
	    
	    // generez si miscarea de transfer, produsul dezmembrat il bag in depozit out, produsul vandut in locatia initiala a dezmembratului
	    DboMiscari_det::strictFields(false);
	    if ($this->getPost("dez_det_id")) {
	        $misc = DboMiscari_det::finder()->findBymiscari_idAndarticolid($this->getPost("miscari_id"),$this->getPost("dez_articolid"));
	    }
	    else {
	        $misc = new DboMiscari_Det();
	    }
	    $misc->miscari_id = $this->getPost("miscari_id");
	    $misc->articolid = $this->getPost('dez_articolid');
	    $misc->dez_id = $dez_det_id;
	    $misc->denumire = $this->getPost('dez_denumire');
	    $misc->serie = $this->getPost('dez_serie');
	    $misc->intrat = $this->getPost('dez_iesit');
	    $misc->depozit = $this->getPost('dez_dep_in');
	    $misc->comandat = $this->getPost('dez_iesit');
	    $misc->save();
	    // end miscari_det
	    
	    // sterg articolul daca a fost creat si nu mai este utilizat
	    /*
	     if($old_articolid && $old_articolid != $this->getPost('articolid')){
	     $clean_articolid = $this->CleanUnusedArticol($old_articolid);
	     }
	     */
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['dez_det_id'] = $dez_det_id;
	    return json_encode($this->response);
	}
	
	
	
	protected function deleteDezmembrari_det()	{
	    
	    $pac = DboDezmembrari_det::finder()->findBydez_det_id($this->getPost("dez_det_id"));
	    
	    DboDezmembrari::strictFields(TRUE);
	    $sql = "UPDATE dezmembrari_det SET isActive = 0 WHERE dez_det_id = '". $this->getPost("dez_det_id") . "';";
	    $fp = DboDezmembrari::finder()->findBySql($sql);
	    $sql = "UPDATE miscari_det SET isActive = 0 WHERE dez_id = '". $this->getPost("dez_det_id") . "';";
	    $fp = DboDezmembrari::finder()->findBySql($sql);
	    
	    //to do: trebuie sa repun art_sn in depozitele corecte, sau sa le sterg;
	    if($pac->art_sn_id > 0){
	        $asql = "UPDATE art_sn SET isActive = 0 WHERE art_sn_id = '" . $d->art_sn_id . "'";
	        $art_sn = DboArt_sn::finder()->findBySql($asql);
	    }    
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	
	
	protected function loadGridMagazie(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    //$transfer = ($this->getPost('transfer') == "true") ? "AND m.tip != 'TR' " : "";
	    
	    $transfer = $this->getPost('transfer');
	    if (is_array($transfer)) {
	        $filtru = " AND (m.tip NOT IN ('" . implode("','", $transfer) . "')) ";
	    } else {
	        $filtru = ($transfer != '') ? " AND m.tip != '".$transfer."' " : "";
	    }
	    
	    //$filtru = " AND m.tip != 'TR' ";
	    
	    
	    if (empty($_POST['search']['value']) && strlen($_POST['search']['value']) < 3){
    	    $this->response['err'] = FALSE;
    	    $this->response['draw'] = intval($draw);
    	    $this->response['recordsTotal'] = 0;
    	    $this->response['recordsFiltered'] = 0;
    	    $this->response['data'] = [];
    	    return json_encode($this->response, JSON_UNESCAPED_UNICODE);
	    }
	    
	    /*
	    $sql = "SELECT COUNT(intrare_det_id) AS total FROM intrari_det WHERE isActive = 1";
	    DboIntrari_det::strictFields(true);
	    $fp = DboIntrari_det::finder()->findBySql($sql);
	    $recordsTotal = $fp->total;
	    //echo count((array)$sp1);
	    */
	    

	    $select = "SELECT t.*, cv.catName AS depozitName FROM (
                SELECT id.articolid, a.ext_articolid, a.denumire, i.data_intrare AS data, CONCAT('NIR - ', i.nir) AS document, 
                i.factura, f.nume AS partener, SUM(id.cant) AS intrat, 0 AS iesit, id.depozit, '' AS tip
                FROM intrari_det id 
                JOIN intrari i ON id.intrareid = i.intrareid AND i.isActive = 1 AND id.cant != 0
                LEFT JOIN furnizori f ON f.furnizorid = i.furnizorid
                LEFT JOIN articole a ON a.articolid = id.articolid
                WHERE id.isActive = 1 GROUP BY id.articolid, id.intrareid, id.depozit
                UNION
                SELECT md.articolid, a.ext_articolid, a.denumire, m.data AS data, CONCAT(m.tip, m.tip_id) AS document, '' AS factura, 
                c.nume AS partener, SUM(md.intrat), SUM(md.iesit), md.depozit, co.tip
                FROM miscari_det md 
                LEFT JOIN miscari m ON md.miscari_id = m.miscari_id AND m.isActive = 1 " . $filtru . "
LEFT JOIN comenzi co ON m.tip_id = co.comandaid AND m.tip = 'CO'
                LEFT JOIN clienti c ON c.clientid = m.partener
                LEFT JOIN articole a ON md.articolid = a.articolid
                WHERE md.isActive = 1 AND m.status = 1 GROUP BY md.articolid, md.miscari_id, md.depozit           
                ) AS t
                LEFT JOIN category_value cv ON t.depozit = cv.catId";
	    
	    $select_sold = "SELECT t.* FROM (
                SELECT SUM(id.cant) AS intrat
                FROM intrari_det id
                LEFT JOIN intrari i ON id.intrareid = i.intrareid AND i.isActive = 1 AND id.cant != 0
                LEFT JOIN articole a ON a.articolid = id.articolid
                WHERE id.isActive = 1
                UNION
                SELECT SUM(md.intrat), SUM(md.iesit)
                FROM miscari_det md
                LEFT JOIN miscari m ON md.miscari_id = m.miscari_id AND m.isActive = 1
                LEFT JOIN articole a ON md.articolid = a.articolid
                WHERE md.isActive = 1 AND m.status = 1 " . $filtru ."
                ) AS t";
           
	    
	    if($this->getPost('date_from') != $this->getPost('date_to')){
	        $select = $select . ' WHERE t.data BETWEEN "' . datefmt($this->getPost('date_from'), "Y-m-d") . '" AND "' . datefmt($this->getPost('date_to'), "Y-m-d") . '"';
	        $select_sold = $select_sold. ' WHERE t.data < "' . datefmt($this->getPost('date_from'), "Y-m-d") . '"';
	    }
	    
	    
	    DboIntrari_det::strictFields(true);
	    $fp = DboIntrari_det::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);
	    
	    //echo $select;
	    
	     
	    if(!empty($_POST['search']['value'])){
	        
	        if(empty($this->getPost('column_search'))) {
    	        /* WHERE Clause for searching */
    	        for($i=0 ; $i<count($_POST['columns']);$i++){
    	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
    	            if ($_POST['columns'][$i]['searchable'] == 'true') {
    	                $where[]="$column like '%".$_POST['search']['value']."%'";
    	            }
    	        }
    	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
    	        /* End WHERE */
	        }
	        else{
	            $where = "HAVING " . $this->getPost('column_search') . " like '%".$_POST['search']['value']."%'";
	        }
	        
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
	    
	    $fp = DboService::finder()->findAllBySql($sql);
	    
	    //echo $sql;
	    $data = array();
	    $total_in = 0;
	    $total_out = 0;
	    
	    if( count($fp) > 0 ){
	        
	        $an = $this->getRep("Gest","Depozite");
	        $depozite[0] = array('denumire'=>'');
	        foreach ($an as $dep){
	            $depozite[$dep->catID] = array(
	                'denumire' => $dep->denumire
	            );
	        }
	        
	        foreach($fp as $p){
	            $total_in = $total_in + $p->intrat;
	            $total_out = $total_out + $p->iesit;
	            $data[] = array (
	                'articolid' => $p->articolid,
	                'ext_articolid' => $p->ext_articolid,
	                'denumire' => $p->denumire,
	                'data' => ($p->data) ? date("d.m.Y", strtotime($p->data)) : '',
	                'document' => $p->document,
	                'tip' => $p->tip,
	                'factura' => $p->factura,
	                'partener' => utf8_encode($p->partener),
	                'intrat' => $p->intrat,
	                'iesit' => $p->iesit,
	                'depozit' => $p->depozit,
	                'depozitName' => !is_null($p->depozit) ? $depozite[$p->depozit]['denumire'] : '',
	                //'serie' => $p->serie
	            );
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    $this->response['total_in'] = number_format($total_in, 2);
	    $this->response['total_out'] = number_format($total_out, 2);
	    return json_encode($this->response, JSON_UNESCAPED_UNICODE);
	}
	
	
	
	protected function getIntrareDet(){
	    
	    $intrare_det_id = ($this->getPost('intrare_det_id'));
	    
	    DboArticole::strictFields(true);
	    $str_sql = "SELECT id.*, asn.*, a.*
		            FROM intrari_det id, articole a LEFT JOIN category_value c on a.producator = c.catID, art_sn asn 
		            WHERE id.articolid = a.articolid AND id.art_sn_id = asn.art_sn_id 
                    AND id.intrare_det_id = '".$intrare_det_id."' AND id.isActive = 1";
	    //echo $str_sql;
	    
	    $str_sql = "SELECT id.*, asn.*, a.*
		            FROM intrari_det id 
                        LEFT JOIN articole a ON id.articolid = a.articolid 
                        LEFT JOIN art_sn asn ON id.art_sn_id = asn.art_sn_id
		            WHERE id.intrare_det_id = '".$intrare_det_id."' AND id.isActive = 1";
	    //echo $str_sql;
	    /*
	    $obs = unserialize(stripslashes($p->art_sn_explicatii));
	    $det = '';
	    if ($obs){
	        foreach ($obs as $id=>$val){
	            if($id != 'explicatii') $det .= $val . ",";//$id . ":" . $val . ", ";
	        }
	    }			
	    */
	        
	    
	    $art = DboArticole::finder()->findBySQL($str_sql);
	    //print_r($art);
	    $obs = '';
	    if ($art->art_sn_explicatii != ''){
    	    $obs = unserialize(stripslashes($art->art_sn_explicatii));
    	    //print_r($obs);
    	    $det = '';
    	    if ($obs){
    	        foreach ($obs as $id=>$val){
    	            if($id != 'explicatii') $det .= $val . ",";//$id . ":" . $val . ", ";
    	        }
    	    }
	    }
	    
	    $data = array(
	        'intrare_det_id' => $art->intrare_det_id,
	        'art_sn_id' => $art->art_sn_id,
	        'denumire' => $art->denumire,
	        'articolid' => $art->articolid,
	        'ext_articolid' => $art->ext_articolid,
	        'det_furnizorid' => $art->furnizorid,
	        'cod_ext' => strtoupper($art->cod_ext),
	        'catid' => $art->catID,
	        'producator' => $art->producator,
	        'stoc_rec' => $art->stoc_rec,
	        'um' => $art->um,
	        'cant' => $art->cant,
	        'pret' => $art->pret,
	        'pretEuro' => $art->pretEuro,
	        'garantie' => $art->garantie,
	        'observatii' => $art->observatii,	   
	        'depozit' => $art->depozit,
	        'cant_nir' => $art->cant_nir,
	        'art_sn_serie' => is_null($art->art_sn_serie) ? '' : strtoupper($art->art_sn_serie),
	        'art_sn_explicatii' => $obs,//stripslashes_deep($art->art_sn_explicatii)
	    );
	    
	    $this->response['success'] = TRUE;
	    $this->response['rows'] = $data;//art;
	    
	    return json_encode($this->response);
	}
	
	
	protected function importFurnizoriSaga(){
	    
	    //$this->operationPerm(PERM_CLIENT, 'C');
	    DboFurnizori::strictFields(true);
	    $sql = "SELECT MAX(CAST(extID AS UNSIGNED)) AS max_saga FROM furnizori WHERE isActive = 1";
	    $fp = DboFurnizori::finder()->findBySql($sql);
	    //echo $fp->max_saga;
	    $max_saga = $fp->max_saga;
	    $max_saga = str_pad($max_saga, 5, '0', STR_PAD_LEFT);
	    //echo $max_saga;
	    //exit;
	    //$max_saga = 0;
	    
	    
	    $sel_SAGA = "SELECT * FROM furnizori WHERE cod > '".$max_saga."' ORDER BY cod asc";
	    //$sel_SAGA = "SELECT * FROM furnizori ORDER BY cod asc rows 2001 to 3000";
	    $saga = new Saga(SAGA_HOST1);
	    $sp = $saga->getSaga($sel_SAGA, false);
	    
	    $a = new DboFurnizori();
	    $lk = $a->link;
	    
	    //print_r($sp);
	    
	    if( count( (array)$sp ) > 0 ){
	        foreach($sp as $p){
	            
	            $cl = new DboFurnizori();
	            $adr = new DboAdrese();
	            
	            $cl->extID = $p->cod;
	            $cl->nume = cleanText($p->denumire);
	            $cl->cif = $p->cod_fiscal;
	            $cl->regcom = $p->reg_com;
	            $cl->banca = $p->banca;
	            $cl->cont = $p->cont_banca;
	            $cl->telefonM = $p->tel;
	            $cl->email = $p->email;
	            $cl->reprezentant = '-';
	            $cl->save();
	            $furnizorid = $cl->furnizorid;
	            
	            $adr->clientid = $furnizorid;
	            $adr->isClient = 0;
	            $adr->sediu = 1;
	            $adr->adresa1 = cleanText($p->adresa);
	            $adr->judet = $p->judet;
	            $adr->gps = '0,0';
	            $adr->save();
	            
	        }
	        //$sql = rtrim($sql,", ") . ";";
	        //$fp = DboClienti::finder()->findBySql($sql);
	    };
	    
	    
	    //si pt Distribution
	    $sel_SAGA = "SELECT * FROM furnizori WHERE cod > '".$max_saga."' ORDER BY cod asc";
	    //$sel_SAGA = "SELECT * FROM furnizori ORDER BY cod asc rows 2001 to 3000";
	    $saga = new Saga(SAGA_DISTRIB);
	    $sp1 = $saga->getSaga($sel_SAGA, false);
	    
	    $a = new DboFurnizori();
	    $lk = $a->link;
	    
	    //print_r($sp);
	    
	    if( count( (array)$sp1 ) > 0 ){
	        foreach($sp1 as $p){
	            
	            $cl = new DboFurnizori();
	            $adr = new DboAdrese();
	            
	            $cl->extID = $p->cod;
	            $cl->nume = cleanText($p->denumire);
	            $cl->cif = $p->cod_fiscal;
	            $cl->regcom = $p->reg_com;
	            $cl->banca = $p->banca;
	            $cl->cont = $p->cont_banca;
	            $cl->telefonM = $p->tel;
	            $cl->email = $p->email;
	            $cl->reprezentant = '-';
	            $cl->save();
	            $furnizorid = $cl->furnizorid;
	            
	            $adr->clientid = $furnizorid;
	            $adr->isClient = 0;
	            $adr->sediu = 1;
	            $adr->adresa1 = cleanText($p->adresa);
	            $adr->judet = $p->judet;
	            $adr->gps = '0,0';
	            $adr->save();
	            
	        }
	        //$sql = rtrim($sql,", ") . ";";
	        //$fp = DboClienti::finder()->findBySql($sql);
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['import_count'] = count($sp) + count($sp1);
	    return json_encode($this->response);
	}
	
	
	
	
	/*****
	 * 
	 * COMENZI
	 * 
	 */
	public function searchFurnizor(){
	    
	    $search_key = $this->getPost('search_key');	    
	    $data = array();	    
	    DboFurnizori::strictFields(true);
	    if(strlen(trim($search_key)) > 0){
	        $art = DboFurnizori::finder(array('furnizorid'=>'furnizorid','nume'=>'furnizor'))->findAll("(nume LIKE '%?%' OR furnizorid LIKE '%?%') ORDER BY nume ASC", $search_key, $search_key);
	        if(count($art) > 0){
	            foreach($art as $p){
	                $data[] = array (
	                    'furnizorid' => $p->furnizorid,
	                    'furnizor' => htmlspecialchars_decode($p->furnizor),
	                );
	            }
	        }
	    }
	    $this->response['date'] = $data;
	    return json_encode($this->response);
	} 
	
	
	protected function loadGridFurnizori(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	//(isset($_POST['order'][0]['column'])) ? $_POST['order'][0]['column'] : 0;//
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $sel = "SELECT COUNT(c.furnizorid) AS total FROM furnizori c WHERE c.isActive = 1";
	    
	    
	    DboFurnizori::strictFields(true);
	    $tp = DboFurnizori::finder()->findBySql($sel);
	    $recordsTotal = $tp->total;
	    
	    //echo $recordsTotal;
	    
	    $select = "SELECT c.furnizorid AS furnizorid, c.nume AS nume, c.cif, c.extID, c.reprezentant, c.telefonM AS telefon,
					a.adresa1 AS adresa, a.localitate AS localitate, c.tip
					FROM furnizori c RIGHT JOIN adrese a ON c.furnizorid = a.clientid
					WHERE a.isClient = 0 AND c.isActive = 1";
	    $select = trim(preg_replace('/\s\s+/', ' ', $select));
	    
	    /*
	    if(!empty($_POST['search']['value'])){
	        
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        $where = "HAVING ".implode(" OR " , $where);
	        
	        //$sql = sprintf("%s %s", $select, $where);
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        //DboClienti::strictFields(true);
	        $fp = DboFurnizori::finder()->findAllBySql($sql);
	        $recordsFiltered = count($fp);	        
	    }
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	        
	        DboFurnizori::strictFields(true);
	        $fp = DboFurnizori::finder()->findAllBySql($sql);
	    }
	    */
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //$where = "WHERE ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );	   
	        
	        $fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);        
	        
	    }
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    //print_r($sp1);
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){
	            $data[] = array (
	                'furnizorid' => $p->furnizorid,
	                'nume' => utf8_encode(stripslashes($p->nume)),
	                'cif' => $p->cif,
	                'adresa' => $p->adresa,
	                'localitate' => $p->localitate,
	                'reprezentant' => $p->reprezentant,
	                'telefon' => $p->telefon,
	                'extID' => $p->extID,
	            );
	        }
	    };

	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['sql'] = $sql;
	    $this->response['recordsTotal'] = intval($recordsTotal);
	    $this->response['recordsFiltered'] = intval($recordsFiltered);
	    $this->response['data'] = (!empty($data)) ? $data : array();
	    return json_encode($this->response);
	}
	
	
	protected function getFurnizorDetails($session = false){
	    $furnizorid = ($this->getPost('furnizorid'));
	    if ($furnizorid != null) {
	        DboFurnizori::strictFields(true);
	        $str_sql = "SELECT c.*, a.*
			 FROM furnizori c, adrese a WHERE c.furnizorid = '" . $furnizorid . "'
			 AND a.clientid = c.furnizorid AND a.isClient = 0 AND c.isActive = 1";
	        $pac = DboFurnizori::finder()->findBySQL($str_sql);
	        //print_r($pac);
	        $this->response['err'] = FALSE;
	        $this->response['success'] = TRUE;
	        $this->response['rows'] = cleanText($pac);
	    }
	    else {
	        $this->response['success'] = FALSE;
	    }
	    return json_encode($this->response);
	}
	
	
	protected function saveFurnizori(){
	    $nume = $this->getPost('nume');
	    $reprezentant = $this->getPost('reprezentant');
	    
	    DboFurnizori::strictFields(false);
	    if($this->getPost("furnizorid")) {
	        $this->operationPerm(PERM_CLIENT, 'U');
	        $pac = DboFurnizori::finder()->findByfurnizorid($this->getPost("furnizorid"));
	        $adr = DboAdrese::finder()->findBySql("SELECT * FROM adrese WHERE clientid = '".$this->getPost("furnizorid")."' AND isClient = 0");//findByfurnizoridandisClient(array($this->getPost("furnizorid"), 0));
	    }
	    else {
	        $this->operationPerm(PERM_CLIENT, 'C');
	        $pac = new DboFurnizori();
	        $adr = new DboAdrese();
	    }
	    
	    
	    $valid_fields = array('nume');//, 'cli_reprezentant_id'
	    
	    $this->valid->filled_out($valid_fields);
	    if(!$this->valid->isValid()){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Va rugam completati informatiile obligatorii.";
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }
	    
	    if ($this->getPost('email')){
	        $this->valid->valid_email('email');
	        if(!$this->valid->isValid()){
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Email invalid. Va rugam corectati adresa de email!";
	            $this->response['errFields'] = array_unique($this->valid->getErrFields());
	            return json_encode($this->response);
	        }
	    }
	    
	    
	    $pac->nume = strtoupper(stripslashes($this->getPost('nume')));// strtoupper($this->getPost('cli_nume'));
	    $pac->short_name = stripslashes($this->getPost('short_name'));
	    $pac->extID = $this->getPost('extID');
	    $pac->cif = $this->getPost('cif');
	    $pac->regcom = $this->getPost('regcom');
	    $pac->banca = $this->getPost('banca');
	    $pac->cont = $this->getPost('cont');
	    $pac->telefonF = $this->getPost('telefonF');
	    $pac->telefonM = $this->getPost('telefonM');
	    $pac->email = $this->getPost('email');
	    $pac->reprezentant = $this->getPost('reprezentant');
	    $pac->reprezentant_id = $this->getPost('reprezentant_id');
	    $pac->tip = $this->getPost('tip');
	    $pac->observatii = $this->getPost('observatii');
	    $pac->save();
	    
	    $furnizorid = $pac->furnizorid;
	    
	    //adresa
	    $adr->clientid = $furnizorid;
	    $adr->sediu = 1;//$this->getPost('sediu');
	    $adr->urban = '';//$this->getPost('cli_urban');//$this->getPost('sediu');
	    $adr->adresa1 = $this->getPost('adresa1');
	    $adr->adresa2 = $this->getPost('adresa2');
	    $adr->localitate = $this->getPost('localitate');
	    $adr->judet = $this->getPost('judet');//ucwords(strtolower(stripDiacritics($this->getPost('cli_judet'))));//$this->getPost('cli_judet');
	    $adr->codpost = $this->getPost('codpost');
	    $adr->telefon = $this->getPost('telefon');
	    $adr->gps = "0,0";
	    $adr->isClient = 0;
	    $adr->distanta = 1;//$this->getPost('cli_distanta');
	    $adr->save();
	    
	    $adresaid = $adr->adresaid;
	    
	    $abonamentName = "";
   
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['clientid'] = $pac->furnizorid;
	    $this->response['adresaid'] = $adr->adresaid;
	    return json_encode($this->response);
	}
	
	 
	 protected function loadGridComenzi(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    //$finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $finalizate = ($this->getPost('finalizate') == "true") ? " AND c.status < 3 " : "";
	    
	    $sql = "SELECT COUNT(c.com_fur_id) AS total FROM com_fur c WHERE c.isActive = 1 ". $finalizate;
	    DboCom_fur::strictFields(true);
	    $fp = DboCom_fur::finder()->findBySql($sql);
	    $recordsTotal = $fp->total;
	    //echo count((array)$sp1);
	    
	    $sql = "SELECT c.com_fur_id, c.tip, a.nume AS angajat, c.furnizorid, c.data_comanda, c.status AS stat, c.data_livrare, c.observatii, f.nume AS furnizor 
                FROM com_fur c 
                LEFT JOIN furnizori f ON c.furnizorid = f.furnizorid 
                LEFT JOIN angajati a ON c.angajatid = a.angajatid
                WHERE c.isActive = 1 " . $finalizate;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $sql, $where);//Search query without limit clause (No pagination)
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $sql, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboCom_fur::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $sql, $orderBy, $orderType, $start, $length);
	        $fp = DboCom_fur::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    //print_r($sp1);
	    $status = '';
	    if( count($fp) > 0 ){
	        foreach($fp as $p){
	            
	            switch ($p->stat) {
	                case 0:
	                    $status = 'in lucru';
	                    break;
	                case 1:
	                    $status = 'generat';
	                    break;
	                case 2:
	                    $status = 'trimis';
	                    break;
	                case 3:
	                    $status = 'finalizat';
	                    break;
	            }
	            
	            $data[] = array (
	                'com_fur_id' => $p->com_fur_id,
	                'tip' => $p->tip,
	                'angajat' => $p->angajat,
	                'furnizor' => utf8_encode(stripslashes($p->furnizor)),
	                'data_comanda' => ($p->data_comanda) ? date("d.m.Y", strtotime($p->data_comanda)) : '',
	                'status' => $status,
	                'stat' => $p->stat,
	                'data_livrare' => ($p->data_livrare) ? date("d.m.Y", strtotime($p->data_livrare)) : '',
	                'furnizorid' => $p->furnizorid,
	                'observatii' => cleanText($p->observatii)
	            );
	        }
	    };
	    
	    //print_r($data);
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response, JSON_UNESCAPED_UNICODE);
	}
	
	
	protected function saveComenzi(){
	    
	    // validez prima data drepturile pe CRUD
	    DboCom_fur::strictFields(false);
	    if ($this->getPost("com_fur_id")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        $pac = DboCom_fur::finder()->findBycom_fur_id($this->getPost("com_fur_id"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboCom_fur();
	        $pac->angajatid = $this->getRep('user','UserID');
	        $pac->status = 1;
	    }
	    
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('furnizorid'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }

	    if($this->getPost("data_comanda") == ''){
	        //echo "ceva";
	    }	    
	    
	    if($this->getRep('user','Acces') > 0){
	        if($pac->status > 1 && $this->getPost("status") < $pac->status){
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = "Acesta comanda a fost trimisa sau finalizata!";
	            return json_encode($this->response);
	            
	            if($this->getPost("status") < 2){
	               
	            }
	        }
	    }
	    else{
	        $pac->status = $this->getPost('status') ? $this->getPost('status') : 1;
	    }
	    
	    if(!$this->getPost('com_fur_id')){
	        //inserez in comanda existenta, nu updatez datele
	        $pac->data_comanda = ( $this->getPost('data_comanda') ) ? datefmt($this->getPost('data_comanda'), "Y-m-d") : NULL;	       
	        $pac->tip = $this->getPost('tip');
	        $pac->furnizorid = $this->getPost('furnizorid');	        
	    }	    
	    $pac->data_livrare = ( $this->getPost('data_livrare') ) ? datefmt($this->getPost('data_livrare'), "Y-m-d") : NULL;
	    $pac->observatii = $this->getPost('obs');
	    //$pac->status = $this->getPost('status');
	    $pac->save();
	    
	    //daca vine din necesar, il procesez
	    $com_fur_id = $pac->com_fur_id;	  
	    //echo htmlspecialchars_decode($this->getPost("ids"));
	    if($this->getPost("ids")){
	        //$data = json_decode(htmlspecialchars_decode($this->getPost("ids")), JSON_THROW_ON_ERROR);
	        //$data = json_decode($this->getPost("ids"), true);
	        //$data1 = htmlspecialchars_decode($_POST["ids"]);
	        $data = json_decode($_POST["ids"], true);
    	    //echo count($data);
    	    if( count($data) > 0 ){

    	        DboCom_fur_det::strictFields(false);
    	        for($i=0 ; $i<count($data);$i++){
                    //echo $data[$i]['com_fur_det_id'];
    	            if($data[$i]['com_fur_det_id'] > 0){    	                
    	                $cd = DboCom_fur_det::finder()->findBycom_fur_det_id( $data[$i]['com_fur_det_id'] );
    	                $cd->com_fur_id = $com_fur_id;
    	                $cd->save();
    	            }
    	            else{
    	                //este din articole, update de stoc
    	                $art = DboArticole::finder()->findByarticolid( $data[$i]['articolid'] );
    	                
    	                $cd = new DboCom_fur_det();
    	                $cd->com_fur_id = $com_fur_id;
    	                $cd->articolid = $data[$i]['articolid'];
    	                $cd->denumire = $art->denumire;
    	                $cd->furnizorid = $art->furnizorid;
    	                $cd->cod_ext = strtoupper($art->cod_ext);
    	                $cd->cant = $data[$i]['cant'];
    	                $cd->comenzi = $data[$i]['observatii'];
    	                $cd->save();
    	            }
    	        }
    	    };
	    }
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['com_fur_id'] = $pac->com_fur_id;
	    return json_encode($this->response);
	}
	
	
	protected function deleteComenzi()	{ 
	    $sql_man = sprintf("UPDATE com_fur SET isActive = 0 WHERE com_fur_id = '%s'", $this->getPost("com_fur_id"));
	    $det = DboCom_fur::finder()->findAllbySql($sql_man);
	    
	    $sql_man_det = sprintf("UPDATE com_fur_det SET com_fur_id = 0 WHERE com_fur_id = '%s'", $this->getPost("com_fur_id"));
	    $det_man_det = DboCom_fur_det::finder()->findAllbySql($sql_man_det);
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	protected function splitComenziFurnizor(){
	    
	    // validez prima data drepturile pe CRUD
	    DboCom_fur::strictFields(false);
	    if ($this->getPost("com_fur_id")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        $com_old = DboCom_fur::finder()->findBycom_fur_id($this->getPost("com_fur_id"));
	    }	
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('com_fur_det_ids', 'data_new_comanda'));
	    if(!$this->valid->isValid()) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = array_unique($this->valid->getErrFields());
	        return json_encode($this->response);
	    }    
	    
	    
	    //$this->operationPerm(PERM_FISASERVICE, 'C');
	    $com_new = new DboCom_fur();
	    $com_new->angajatid = $this->getRep('user','UserID');
	    $com_new->tip = $com_old->tip;
	    $com_new->furnizorid = $com_old->furnizorid;
	    $com_new->data_comanda = $com_old->data_comanda;
	    $com_new->status = $com_old->status;
	    $com_new->data_livrare = datefmt($this->getPost('data_new_comanda'), "Y-m-d");
	    $com_new->observatii = "ref. comanda " . $this->getPost("com_fur_id");
	    $com_new->save();
	    
	    $new_com_id = $com_new->com_fur_id;
	    
	    $sql = "UPDATE com_fur_det SET com_fur_id = '" . $new_com_id . "'
                WHERE com_fur_det_id NOT IN (". $this->getPost('com_fur_det_ids') .") AND com_fur_id = '" . $this->getPost("com_fur_id") ."'"  ;
	    DboCom_fur_det::strictFields(false);
	    $com_det = DboCom_fur_det::finder()->findAllBySql($sql);
	    
	    //echo $sql;	    
        /*
        $ids = explode(',', $this->getPost('com_fur_det_ids'));

        foreach($ids as $id){
            DboCom_fur_det::strictFields(false);
            $com_det = DboCom_fur_det::finder()->findBycom_fur_det_id($id);
            $com_det->com_fur_id = $new_com_id;
            $com_det->save();
        }	
        */	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    return json_encode($this->response);
	}
	
	
	
	/*
	 * 
	 * COMENZI DETALII
	 * 
	 * 
	 */
	 
	
	protected function loadGridComenziDet(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    
	    $select = "SELECT count(com_fur_det_id) AS total FROM com_fur_det WHERE com_fur_id = '".$this->getPost('com_fur_id')."' AND com_fur_id > 0 AND isActive = 1";
	    
	    DboCom_fur_det::strictFields(true);
	    $fp = DboCom_fur_det::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    //$select = "SELECT *, CONCAT(tip, '', tip_id) AS pentru FROM com_fur_det WHERE com_fur_id = '".$this->getPost('com_fur_id')."' AND com_fur_id > 0 AND isActive = 1";
	    
		$select = "SELECT c.*, CONCAT(c.tip, '', c.tip_id) AS pentru, a.ext_articolid 
                    FROM com_fur_det c LEFT JOIN articole a ON c.articolid = a.articolid
                    WHERE c.com_fur_id = '".$this->getPost('com_fur_id')."' AND c.com_fur_id > 0 AND c.isActive = 1";
	 
		
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboCom_fur_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);	        
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboCom_fur_det::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'com_fur_det_id' => $p->com_fur_det_id,
	                'articolid' => $p->articolid,
					'ext_articolid' => $p->ext_articolid,
	                'cod_ext' => strtoupper($p->cod_ext),
	                'denumire' => cleanText($p->denumire),
	                'cant' => number_format($p->cant,2),
	                //'pentru' => ($p->pentru != '0') ? $p->pentru : 'update stoc',
	                'pentru' => ($p->comenzi != '') ? cleanText($p->comenzi) : 'update stoc',
	                'observatii' => cleanText($p->observatii),
	            );
	        }
	    };
	    
	    //print_r($data);
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function saveComenziDet(){
	    // validez prima data drepturile pe CRUD
	    DboCom_fur_det::strictFields(false);
	    if ($this->getPost("com_fur_det_id")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        $pac = DboCom_fur_det::finder()->findBycom_fur_det_id($this->getPost("com_fur_det_id"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboCom_fur_det();
	    }
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    /*
	     $this->valid->filled_out(array('articolid'));
	     if(!$this->valid->isValid()) {
	     $this->response['err'] = TRUE;
	     $this->response['msg'] = $err_msg;
	     $this->response['errFields'] = array_unique($this->valid->getErrFields());
	     return json_encode($this->response);
	     }
	     */
	    $pac->com_fur_id = $this->getPost('com_fur_id');
	    $pac->articolid = $this->getPost('articolid');
	    $pac->denumire = $this->getPost('denumire');
	    $pac->cod_ext = strtoupper($this->getPost('cod_ext'));
	    $pac->furnizorid = $this->getPost('furnizorid');
	    $pac->cant = $this->getPost('cant');
	    $pac->observatii = $this->getPost('observatii');
	    $pac->comenzi = cleanText($this->getPost('pentru'));
	    $pac->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['com_fur_det_id'] = $pac->com_fur_det_id;
	    return json_encode($this->response);
	}
	
	protected function deleteComenziDet()	{
	    //$this->operationPerm(PERM_FISASERVICE, 'D');
	    //$this->userPerm( $this->getPost("serviceid") );
	    if($this->getPost("com_fur_det_id")){
	        DboCom_fur_det::strictFields(false);
	        $pac = DboCom_fur_det::finder()->findBycom_fur_det_id($this->getPost("com_fur_det_id"));
	        $pac->com_fur_id = 0;
	        $pac->comenzi = '';
	        //$pac->isActive = 0;
	        $pac->save();
	    }
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	protected function loadGridNecesar(){
	    
	    /*
	     * de adaugat observatii: la cele din comenzi - obs comenzi
	     * la update stoc - observatii articole
	     * 
	     */
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    //$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    if($this->getPost('no_furnizor') == "true"){
	        $where_furnizor = " WHERE t.furnizorid = '0'";
	    }
	    else{
            $where_furnizor = ($this->getPost('furnizorid') != "") ? " WHERE t.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";
	    }
        //filtru pentru data livrare comenzi
	    $data_comanda = ($this->getPost('filtru_comenzi') != "") ? " AND c.valabil > '" . datefmt($this->getPost('filtru_comenzi'), "Y-m-d") . "' " : "";
	    
	   	    
	    $select = "SELECT t.articolid AS articolid, t.ext_articolid AS ext_articolid, t.com_fur_det_id, t.denumire AS denumire, t.cod_ext AS cod_ext, t.stoc_rec, t.stoc, t.rezervat, t.explicatii, t.cant, f.nume AS furnizor,
                       COALESCE(com.comandat,0) AS comandat, COALESCE(obs.obs_com,'') AS observatii, COALESCE(com_data.comenzi_limit,0) AS comenzi_limit FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid, a.ext_articolid,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, COALESCE(vr.rezervat,0) AS rezervat,
                       IF((COALESCE(SUM(vs.cant),0) + a.dif) < 0, 0 ,COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0)) AS stoc,
                       If(a.stoc_rec - IF((COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0)) < 0, 0 ,(COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0))) + COALESCE(vr.rezervat,0) < 0, 0, a.stoc_rec - IF((COALESCE(SUM(vs.cant),0) + a.dif) < 0, 0 ,(COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0))) + COALESCE(vr.rezervat,0)) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a
                       LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid
                       LEFT JOIN v_rezervari vr ON a.articolid = vr.articolid
                       WHERE a.isActive = 1  GROUP BY a.articolid
	                   ) t ";
	    $select .= "LEFT JOIN
                        (SELECT sum(cfd.cant) AS comandat, cfd.articolid
                        FROM com_fur_det cfd
                        LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id
                        LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id 
                        WHERE cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status <= 2 GROUP BY cfd.articolid) com
                   ON t.articolid = com.articolid ";
	    
	    $select .= "LEFT JOIN
                        (SELECT cfd.articolid, cfd.tip, cfd.tip_id, c.valabil,
                        group_concat('-',CONCAT(IF(cfd.tip='CO', c.tip, cfd.tip),cfd.tip_id,IF(DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'%d.%m.%Y') = '00.00.0000', '', DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'/%d.%m.%Y')),': ',cfd.observatii) SEPARATOR ' *') AS obs_com
                        FROM com_fur_det cfd
                        LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id 
                        WHERE cfd.com_fur_id = 0 AND cfd.isActive = 1 AND tip_id > 0 AND c.status < 2 AND c.isActive = 1 GROUP BY cfd.articolid) obs
                   ON t.articolid = obs.articolid ";
	    if ($data_comanda != ''){
	        $select .= "LEFT JOIN
                            (SELECT comd.articolid, SUM(comd.cant) AS comenzi_limit, c.valabil
                            FROM comenzi_det comd
                            LEFT JOIN comenzi c ON c.comandaid = comd.comandaid AND comd.isActive = 1
                            WHERE comd.isActive = 1 AND c.status < 1 AND c.isActive = 1 " . $data_comanda ."
                            GROUP BY comd.articolid) com_data ";
	    }
	    else{
	        $select .= "LEFT JOIN
                        (SELECT comd.articolid, 0 AS comenzi_limit
                        FROM comenzi_det comd
                        GROUP BY comd.articolid) com_data ";
	    }
	    $select .= "ON t.articolid = com_data.articolid
                   LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor . " HAVING cant - comandat - comenzi_limit > 0 ";
				   
		
	    
	    //HAVING cant - comandat > 0
	    
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    //echo count($fp);
	    //echo $select;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                //$where[]="t." . $column . " like '%".$_POST['search']['value']."%'";
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //$where = " HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        $where = " AND (".implode(" OR " , $where) . ")";// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        //$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboCom_fur_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);	        
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s  ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    $sum = 0;
	    if( count($fp) > 0 ){
	        $i = 1;
	        
	        foreach($fp as $p){	

	            $data[] = array (
	                'id' => $i,
	                'com_fur_det_id' => $p->com_fur_det_id,
	                'articolid' => $p->articolid,
	                'ext_articolid' => $p->ext_articolid,
	                'cod_ext' => strtoupper($p->cod_ext),
	                'explicatii' => $p->explicatii,
	                'denumire' => cleanText($p->denumire),
	                'cant' => number_format($p->cant - $p->comandat - $p->comenzi_limit),//number_format($p->cant, 2),
	                'stoc_rec' => number_format($p->stoc_rec,2),
	                'stoc' => number_format($p->stoc,2),
	                'rezervat' => number_format($p->rezervat - $p->comenzi_limit,2),
	                'comandat' => number_format($p->comandat, 2),//$p->cant,//'0.00',
	                'necesar' => '',//number_format($p->necesar,2),
	                'furnizor' => cleanText($p->furnizor),
	                'observatii' => cleanText(str_replace("*", "<br>", $p->observatii)),//cleanText($p->observatii),
	                'comenzi_limit' => $p->comenzi_limit
	            );   
	            $sum += $p->cant - $p->comandat;

	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['sum'] = $sum;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function exportGridNecesar(){
	    
	    //$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $where_furnizor = ($this->getPost('furnizorid') != "") ? " WHERE t.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";

	    $select = "SELECT t.articolid, t.com_fur_det_id, t.denumire, t.cod_ext, t.stoc_rec, t.stoc, t.rezervat, t.explicatii, t.cant, f.nume AS furnizor, COALESCE(com.comandat,0) AS comandat, COALESCE(obs.obs_com,'') AS observatii FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, vs.rezervat AS rezervat,
                       IF((COALESCE(vs.inv,0) + vs.intrat - vs.iesit + a.dif) < 0, 0 ,COALESCE((COALESCE(vs.inv,0) + vs.intrat - vs.iesit + a.dif),0)) AS stoc,
                       If(a.stoc_rec - IF((COALESCE((COALESCE(vs.inv,0) + vs.intrat - vs.iesit + a.dif),0)) < 0, 0 ,(COALESCE((COALESCE(vs.inv,0) + vs.intrat - vs.iesit + a.dif),0))) + vs.rezervat < 0, 0, a.stoc_rec - IF((COALESCE(vs.inv,0) + vs.intrat - vs.iesit + a.dif) < 0, 0 ,(COALESCE((COALESCE(vs.inv,0) + vs.intrat - vs.iesit + a.dif),0))) + vs.rezervat) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid WHERE a.isActive = 1
	                   ) t
                   LEFT JOIN
                        (SELECT sum(cfd.cant) AS comandat, cfd.articolid
                        FROM com_fur_det cfd
                        LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id
                        LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id AND c.tip != 'RC'
                        WHERE cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status < 3 GROUP BY cfd.articolid) com
                   ON t.articolid = com.articolid
	               LEFT JOIN
                        (SELECT cfd.articolid, cfd.tip, cfd.tip_id, c.valabil,
                        group_concat('-',CONCAT(cfd.tip,cfd.tip_id,IF(DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'%d.%m.%Y') = '00.00.0000', '', DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'/%d.%m.%Y')),': ',cfd.observatii) SEPARATOR ' *') AS obs_com
                        FROM com_fur_det cfd LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id AND c.tip != 'RC'
                        WHERE cfd.com_fur_id = 0 AND cfd.isActive = 1 AND tip_id > 0 AND c.status < 3 AND c.isActive = 1 GROUP BY cfd.articolid) obs
                   ON t.articolid = obs.articolid
                   LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor . " HAVING cant - comandat > 0";
	    
	    $select = "SELECT t.articolid AS articolid, t.com_fur_det_id, t.denumire AS denumire, t.cod_ext AS cod_ext, t.stoc_rec, t.stoc, t.rezervat, t.explicatii, t.cant, f.nume AS furnizor, COALESCE(com.comandat,0) AS comandat, COALESCE(obs.obs_com,'') AS observatii FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, COALESCE(vr.rezervat,0) AS rezervat,
                       IF((COALESCE(SUM(vs.cant),0) + a.dif) < 0, 0 ,COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0)) AS stoc,
                       If(a.stoc_rec - IF((COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0)) < 0, 0 ,(COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0))) + COALESCE(vr.rezervat,0) < 0, 0, a.stoc_rec - IF((COALESCE(SUM(vs.cant),0) + a.dif) < 0, 0 ,(COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0))) + COALESCE(vr.rezervat,0)) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a
                       LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid
                       LEFT JOIN v_rezervari vr ON a.articolid = vr.articolid
                       WHERE a.isActive = 1  GROUP BY a.articolid
	                   ) t ";
	    $select .= "LEFT JOIN
                        (SELECT sum(cfd.cant) AS comandat, cfd.articolid
                        FROM com_fur_det cfd
                        LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id
                        LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id AND c.tip != 'RC'
                        WHERE cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status < 3 GROUP BY cfd.articolid) com
                   ON t.articolid = com.articolid ";
	    $select .= "LEFT JOIN
                        (SELECT cfd.articolid, cfd.tip, cfd.tip_id, c.valabil,
                        group_concat('-',CONCAT(cfd.tip,cfd.tip_id,IF(DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'%d.%m.%Y') = '00.00.0000', '', DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'/%d.%m.%Y')),': ',cfd.observatii) SEPARATOR ' *') AS obs_com
                        FROM com_fur_det cfd
                        LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id AND c.tip != 'RC'
                        WHERE cfd.com_fur_id = 0 AND cfd.isActive = 1 AND tip_id > 0 AND c.status < 3 AND c.isActive = 1 GROUP BY cfd.articolid) obs
                   ON t.articolid = obs.articolid
                   LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor . " HAVING cant - comandat > 0 ";

	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    //echo count($fp);
	    //echo $select;
	    	    
	    //echo $sql;
	    $data = array();
	    
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){
	            $i++;
	            $data[] = array (
	                //'nr' => $i,
	                'articolid' => $p->articolid,
	                'cod_furnizor' => strtoupper($p->cod_ext),
	                'denumire' => cleanText($p->denumire),
	                'recomandat' => number_format($p->stoc_rec,2),
	                'stoc' => number_format($p->stoc,2),
	                'rezervat' => number_format($p->rezervat,2),
	                'comandat' => number_format($p->comandat, 2),//$p->cant,//'0.00',
	                'cant' => number_format($p->cant - $p->comandat),//number_format($p->cant, 2),	                
	                'explicatii' => $p->explicatii,
	                'observatii' => cleanText(str_replace("*", "\r\n", $p->observatii)),//cleanText($p->observatii),
	                //'necesar' => number_format($p->necesar,2),
	                'furnizor' => cleanText($p->furnizor)	                
	            );
	            
	        }
	    };
	    
	    //$xlsData = $this->exportExcel($data, 'raport.xlsx', $furnizor);
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    
	    //$this->response['filename'] = 'raport.xlsx';
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	}
	
	
	protected function loadGridNecesar_working(){
	    
	    /*
	     * de adaugat observatii: la cele din comenzi - obs comenzi
	     * la update stoc - observatii articole
	     *
	     */
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $where_furnizor = ($this->getPost('furnizorid') != "") ? " WHERE t.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";
	    
	    $select_grupat = "SELECT *, t.cant, f.nume AS furnizor FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid,
                       COALESCE((SELECT sum(cfd.cant) FROM com_fur_det cfd LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id WHERE cfd.articolid = a.articolid AND cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status < 3 GROUP BY articolid),0) AS comandat,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, vs.rezervat AS rezervat,
                       (COALESCE(vs.inv,0) + vs.intrat - vs.iesit) AS stoc,
                       If(a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat - (SELECT comandat) < 0, 0, a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat - (SELECT comandat)) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid WHERE a.isActive = 1
	                   ) t
	               LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor . " HAVING cant > 0";
	    
	    $select1 = "SELECT t.*, f.nume AS furnizor, '' AS id FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid,
                       COALESCE((SELECT sum(cfd.cant) FROM com_fur_det cfd LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id WHERE cfd.articolid = a.articolid AND cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status < 3 GROUP BY articolid),0) AS comandat,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, vs.rezervat AS rezervat,
                       (COALESCE(vs.inv,0) + vs.intrat - vs.iesit) AS stoc,
                       If(a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat - (SELECT comandat) < 0, 0, a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) - vs.rezervat - (SELECT comandat)) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid WHERE (COALESCE(vs.inv,0) + vs.intrat - vs.iesit - vs.rezervat) < a.stoc_rec AND a.isActive = 1
	                   UNION
	                   SELECT c.com_fur_det_id, c.articolid, 0 AS comandat, c.denumire, c.cod_ext, CONCAT(c.tip,c.tip_id) AS explicatii, 0 AS stoc_rec, 0 AS stoc, 0 AS rezervat, c.cant, a.furnizorid, c.observatii
	                   FROM com_fur_det c LEFT JOIN articole a ON c.articolid = a.articolid
                       WHERE c.com_fur_id = '0' AND c.isActive = 1) t
	               LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor . " HAVING cant > 0";
	    
	    
	    $select = "SELECT *, t.cant, f.nume AS furnizor FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, vs.rezervat AS rezervat,
                       (COALESCE(vs.inv,0) + vs.intrat - vs.iesit) AS stoc,
                       If(a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat < 0, 0, a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid WHERE a.isActive = 1
	                   ) t
	               LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor . " HAVING cant > 0";
	    
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    //echo count($fp);
	    
	    
	    // sql care aduce din comenzi_furnizor si detaliile comenzii
	    $sql = "SELECT sum(cfd.cant) AS comandat, articolid, cfd.furnizorid
                FROM com_fur_det cfd
                LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id
                LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id
                WHERE cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status < 3 GROUP BY articolid ";// . $where_furnizor;
	    DboComenzi::strictFields(true);
	    $com = DboComenzi::finder()->findAllBySql($sql);
	    //echo $sql;
	    
	    $comenzi = array();
	    for($i=0; $i<count($com); $i++){
	        $comenzi[$com[$i]->articolid]['comandat'] = $com[$i]->comandat;
	    }
	    //print_r($comenzi);
	    
	    $sql1 = "SELECT articolid, cfd.tip, cfd.tip_id, c.valabil,
                group_concat('- ',CONCAT(cfd.tip,cfd.tip_id,IF(DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'%d.%m.%Y') = '00.00.0000', '', DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),' / %d.%m.%Y')),': ',cfd.observatii) SEPARATOR ' *') AS observatii
                FROM com_fur_det cfd LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id
                WHERE cfd.com_fur_id = 0 AND cfd.isActive = 1 AND tip_id > 0 GROUP BY articolid";
	    DboComenzi_det::strictFields(true);
	    $com_det = DboComenzi_det::finder()->findAllBySql($sql1);
	    //echo $sql;
	    
	    $comenzi_det = array();
	    for($i=0; $i<count($com_det); $i++){
	        $comenzi_det[$com_det[$i]->articolid]['observatii'] = $com_det[$i]->observatii;
	    }
	    //print_r($comenzi);
	    
	    $select_plecare = "SELECT t.*, f.nume AS furnizor, '' AS id FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid,
                       COALESCE((SELECT sum(cfd.cant) FROM com_fur_det cfd LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id WHERE cfd.articolid = a.articolid AND cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status < 3 GROUP BY articolid,0) AS comandat,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, vs.rezervat AS rezervat,
                       (COALESCE(vs.inv,0) + vs.intrat - vs.iesit) AS stoc,
                       If(a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat < 0, 0, a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid WHERE (COALESCE(vs.inv,0) + vs.intrat - vs.iesit - vs.rezervat) < a.stoc_rec AND a.isActive = 1
	                   UNION
	                   SELECT c.com_fur_det_id, c.articolid, 0 AS comandat, c.denumire, c.cod_ext, CONCAT(c.tip,c.tip_id) AS explicatii, 0 AS stoc_rec, 0 AS stoc, 0 AS rezervat, c.cant, a.furnizorid, c.observatii
	                   FROM com_fur_det c LEFT JOIN articole a ON c.articolid = a.articolid WHERE c.com_fur_id = '0' AND c.isActive = 1) t
	               LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor;
	    
	    $select_lucru = "SELECT t.*, f.nume AS furnizor, '' AS id FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid,
                       COALESCE((SELECT sum(cfd.cant) FROM com_fur_det cfd LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id WHERE cfd.articolid = a.articolid AND cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status < 3 GROUP BY articolid),0) AS comandat,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, vs.rezervat AS rezervat,
                       (COALESCE(vs.inv,0) + vs.intrat - vs.iesit) AS stoc,
                       If(a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat - (SELECT comandat) < 0, 0, a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) - vs.rezervat - (SELECT comandat)) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid WHERE (COALESCE(vs.inv,0) + vs.intrat - vs.iesit - vs.rezervat) < a.stoc_rec AND a.isActive = 1
	                   UNION
	                   SELECT c.com_fur_det_id, c.articolid, 0 AS comandat, c.denumire, c.cod_ext, CONCAT(c.tip,c.tip_id) AS explicatii, 0 AS stoc_rec, 0 AS stoc, 0 AS rezervat, c.cant, a.furnizorid, c.observatii
	                   FROM com_fur_det c LEFT JOIN articole a ON c.articolid = a.articolid
                       WHERE c.com_fur_id = '0' AND c.isActive = 1) t
	               LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor . " HAVING cant > 0";
	    
	    $select1 = "SELECT t.*, f.nume AS furnizor, '' AS id FROM
            	    (SELECT 0 AS com_fur_det_id, a.articolid,
            	        (SELECT sum(cfd.cant) FROM com_fur_det cfd LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id WHERE cfd.articolid = a.articolid AND cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status < 3 GROUP BY articolid) AS comandat,
            	        (SELECT sum(cd.cant) FROM comenzi_det cd LEFT JOIN comenzi c ON cd.comandaid = c.comandaid WHERE cd.articolid = a.articolid AND cd.comanda = 1 AND cd.iesireid = 0 AND cd.isActive = 1 AND c.status < 3 GROUP BY articolid) AS decomandat,
            	        a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, vs.rezervat AS rezervat, (COALESCE(vs.inv,0) + vs.intrat - vs.iesit) AS stoc,  a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat - (SELECT decomandat) AS cant, a.furnizorid, '' AS observatii
            	        FROM articole a LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid WHERE (COALESCE(vs.inv,0) + vs.intrat - vs.iesit - vs.rezervat) < a.stoc_rec AND a.isActive = 1
            	    UNION
        	        SELECT c.com_fur_det_id, c.articolid, 0 AS comandat, 0 AS decomandat, c.denumire, c.cod_ext, CONCAT(c.tip,c.tip_id) AS explicatii, 0 AS stoc_rec, 0 AS stoc, 0 AS rezervat, c.cant, a.furnizorid, c.observatii
        	        FROM com_fur_det c LEFT JOIN articole a ON c.articolid = a.articolid WHERE c.com_fur_id = '0' AND c.isActive = 1) t
        	        LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor;
	    
	    
	    $select_grupat = "SELECT t.*, f.nume AS furnizor, '' AS id FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid,
                       COALESCE((SELECT sum(cfd.cant) FROM com_fur_det cfd LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id WHERE cfd.articolid = a.articolid AND cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status < 3 GROUP BY articolid),0) AS comandat,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, vs.rezervat AS rezervat,
                       (COALESCE(vs.inv,0) + vs.intrat - vs.iesit) AS stoc,
                       If(a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat - (SELECT comandat) < 0, 0, a.stoc_rec-(COALESCE(vs.inv,0) + vs.intrat - vs.iesit) + vs.rezervat - (SELECT comandat)) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid WHERE a.isActive = 1
	                   ) t
	               LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor . " HAVING cant > 0";
	    //echo $select;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //$where = "WHERE ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        $where = " AND ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboCom_fur_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);        
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){
	            //$cant = ($p->cant - $p->comandat < 0) ? 0 : $p->cant - $p->comandat;
	            
	            $comandat = (isset($comenzi[$p->articolid]['comandat'])) ? $comenzi[$p->articolid]['comandat'] : 0;
	            $observatii = (isset($comenzi_det[$p->articolid]['observatii'])) ? $comenzi_det[$p->articolid]['observatii'] : 0;
	            
	            $cant = ($p->cant - $comandat > 0) ? $p->cant - $comandat : 0;
	            if($cant > 0){
	                $data[] = array (
	                    'id' => $i,
	                    'com_fur_det_id' => $p->com_fur_det_id,
	                    'articolid' => $p->articolid,
	                    'cod_ext' => strtoupper($p->cod_ext),
	                    'explicatii' => $p->explicatii,
	                    'denumire' => cleanText($p->denumire),
	                    'cant' => number_format($cant),//($p->cant, 2),
	                    'stoc_rec' => number_format($p->stoc_rec,2),
	                    'stoc' => number_format($p->stoc,2),
	                    'rezervat' => number_format($p->rezervat,2),
	                    'comandat' => $comandat,//number_format($p->comandat, 2),//$p->cant,//'0.00',
	                    'necesar' => '',//number_format($p->necesar,2),
	                    'furnizor' => cleanText($p->furnizor),
	                    'observatii' => cleanText(str_replace("*", "<br>", $observatii)),//cleanText($p->observatii),
	                );
	                $i++;
	            }
	        }
	    };
	    
	    //print_r($data);
	    
	    $this->response['err'] = FALSE;
	    $this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	
	
	/*
	public function updateStocIntrari($articolid){
	    
	    DboIntrari::strictFields(false);
	    $u = DboIntrari::finder()->findBySql("UPDATE stoc SET cant = 0");	    
	    
	    DboClienti::strictFields(true);	    
	    $select = "SELECT SUM(cant) AS stoc, articolid, depozit, denumire FROM intrari_det  
                   WHERE articolid = '" . $articolid . "' 
                   GROUP BY articolid, depozit";
	    $fp = DboClienti::finder()->findAllBySql($select);

	    
	    if( count($fp) > 0 ){	 
	        DboStoc::strictFields(false);
	        foreach($fp as $p){
	            $pac = DboStoc::finder()->findByarticolidAnddepozit($p->articolid, $p->depozit);
	            if(!isset($pac->stocid)){
	                $pac = new DboStoc();
	                $pac->articolid = $p->articolid;
	                $pac->denumire = $p->denumire;
	                $pac->depozit = $p->depozit;
	            }	            
	            $pac->cant = $p->stoc;
	            $pac->save();
	        }
	    }
	}
	*/
	
	protected function exportOrder(){   	    
	    
	    $com_fur_id = $this->getPost('com_fur_id');
	    $exp = array();
	    
	    DboCom_fur_det::strictFields(true);
	    
	    /*
	    $select = "SELECT cd.articolid, cd.denumire, cd.cod_ext, cd.cant, cd.observatii, cd.tip, cd.tip_id, cf.furnizorid
			FROM com_fur_det cd
            LEFT JOIN articole a ON a.articolid = cd.articolid
            LEFT JOIN com_fur cf ON cf.com_fur_id = cd.com_fur_id
			WHERE cd.isActive = 1 AND cd.com_fur_id ='" . $com_fur_id . "' AND cf.status < 3";
	    */
	    
	    $select = "SELECT c.*, CONCAT(c.tip, '', c.tip_id) AS pentru, a.ext_articolid
                    FROM com_fur_det c LEFT JOIN articole a ON c.articolid = a.articolid
                    WHERE c.com_fur_id = '" . $com_fur_id . "' AND c.com_fur_id > 0 AND c.isActive = 1";
	    
	    $fp = DboCom_fur_det::finder()->findAllBySql($select);

        if( count($fp) > 0 ){
            $i=1;
            foreach($fp as $p){            
                $exp[] = array (
                    /*
                    'No' => $i,
                    'Ref. code' => strtoupper($p->cod_ext),
                    'Product' => cleanText($p->denumire),
                    'Qty' => $p->cant,
                    'Notes' => cleanText($p->observatii),
                    'For' => ($p->tip != '') ? $p->tip . $p->tip_id : 'update stoc'
                    */
                    'No' => $i,
                    'Ref. code' => strtoupper($p->cod_ext),
                    'Product' => cleanText($p->denumire),
                    'Qty' => number_format($p->cant,2),
                    'For' => ($p->comenzi != '') ? $p->comenzi : 'update stoc',
                    'Notes' => cleanText($p->observatii),
                );
                $i++;
            }
        };
        
        DboCom_fur::strictFields(true);
        $sql = "UPDATE com_fur SET status = 1, data_comanda = '". date('Y-m-d') ."' WHERE com_fur_id = '" . $com_fur_id . "'";
        //$com = DboCom_fur::finder()->findAllBySql($sql);
	    
        DboFurnizori::strictFields(true);
        $fur = DboFurnizori::finder(array('denumire'))->findByfurnizorid($p->furnizorid);
        //echo $fur->denumire;
        $header = array (
            'No' => $com_fur_id,
            'Furnizor' => $fur->nume
        );
        
	    $xlsData = $this->exportExcel($exp, $header);
	    $this->response['filename'] = 'raport.xlsx';
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".$xlsData;
	    return json_encode($this->response);
	    
	}
	
	protected function exportExcel($data, $header){
	    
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
	    
	    $objPHPExcel->getActiveSheet()->setCellValue('A1','Order No.: ' . $header['No']);
	    $objPHPExcel->getActiveSheet()->setCellValue('A2','Date: ' . date("Y/m/d"));
	    $objPHPExcel->getActiveSheet()->setCellValue('A3','Supplier: ' . $header['Furnizor']);

	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A5'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A6'); // Data
	    
	    // Rename worksheet
	    //$objPHPExcel->getActiveSheet()->setTitle($reportTitle);
	    
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    //echo $xlsData;
	    
	    return base64_encode($xlsData);
	    
	}
	
	
	protected function loadGridNecesar1(){
	    
	    /*
	     * de adaugat observatii: la cele din comenzi - obs comenzi
	     * la update stoc - observatii articole
	     *
	     */
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    //$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $where_furnizor = ($this->getPost('furnizorid') != "") ? " WHERE t.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";
	    //filtru pentru data livrare comenzi
	    $data_comanda = ($this->getPost('filtru_comenzi') != "") ? " AND c.valabil > '" . datefmt($this->getPost('filtru_comenzi'), "Y-m-d") . "' " : "";
	    
	    
	    $select = "SELECT t.articolid AS articolid, t.com_fur_det_id, t.denumire AS denumire, t.cod_ext AS cod_ext, t.stoc_rec, t.stoc, t.rezervat, t.explicatii, t.cant, f.nume AS furnizor,
                       COALESCE(com.comandat,0) AS comandat, COALESCE(obs.obs_com,'') AS observatii, COALESCE(com_data.comenzi_limit,0) AS comenzi_limit FROM
	                   (SELECT 0 AS com_fur_det_id, a.articolid,
                       a.denumire, a.cod_ext, 'update stoc' AS explicatii, a.stoc_rec, COALESCE(vr.rezervat,0) AS rezervat,
                       IF((COALESCE(SUM(vs.cant),0) + a.dif) < 0, 0 ,COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0)) AS stoc,
                       If(a.stoc_rec - IF((COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0)) < 0, 0 ,(COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0))) + COALESCE(vr.rezervat,0) < 0, 0, a.stoc_rec - IF((COALESCE(SUM(vs.cant),0) + a.dif) < 0, 0 ,(COALESCE((COALESCE(SUM(vs.cant),0) + a.dif),0))) + COALESCE(vr.rezervat,0)) AS cant, a.furnizorid, '' AS observatii
	                   FROM articole a
                       LEFT JOIN v_stocuri vs ON a.articolid = vs.articolid
                       LEFT JOIN v_rezervari vr ON a.articolid = vr.articolid
                       WHERE a.isActive = 1  GROUP BY a.articolid
	                   ) t ";
	    $select .= "LEFT JOIN
                        (SELECT sum(cfd.cant) AS comandat, cfd.articolid
                        FROM com_fur_det cfd
                        LEFT JOIN com_fur cf ON cfd.com_fur_id = cf.com_fur_id
                        LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id AND c.tip != 'RC'
                        WHERE cfd.com_fur_id > 0 AND cfd.isActive = 1 AND cf.status <= 2 GROUP BY cfd.articolid) com
                   ON t.articolid = com.articolid ";
	    $select .= "LEFT JOIN
                        (SELECT cfd.articolid, cfd.tip, cfd.tip_id, c.valabil,
                        group_concat('-',CONCAT(cfd.tip,cfd.tip_id,IF(DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'%d.%m.%Y') = '00.00.0000', '', DATE_FORMAT(IFNULL(c.valabil,'0000-00-00'),'/%d.%m.%Y')),': ',cfd.observatii) SEPARATOR ' *') AS obs_com
                        FROM com_fur_det cfd
                        LEFT JOIN comenzi c ON c.comandaid = cfd.tip_id AND c.tip != 'RC'
                        WHERE cfd.com_fur_id = 0 AND cfd.isActive = 1 AND tip_id > 0 AND c.status < 2 AND c.isActive = 1 GROUP BY cfd.articolid) obs
                   ON t.articolid = obs.articolid ";
	    if ($data_comanda != ''){
	        $select .= "LEFT JOIN
                            (SELECT comd.articolid, SUM(comd.cant) AS comenzi_limit, c.valabil
                            FROM comenzi_det comd
                            LEFT JOIN comenzi c ON c.comandaid = comd.comandaid AND c.tip != 'RC' AND comd.isActive = 1
                            WHERE comd.isActive = 1 AND c.status < 1 AND c.isActive = 1 " . $data_comanda ."
                            GROUP BY comd.articolid) com_data ";
	    }
	    else{
	        $select .= "LEFT JOIN
                        (SELECT comd.articolid, 0 AS comenzi_limit
                        FROM comenzi_det comd
                        GROUP BY comd.articolid) com_data ";
	    }
	    $select .= "ON t.articolid = com_data.articolid
                   LEFT JOIN furnizori f on t.furnizorid = f.furnizorid " . $where_furnizor . " HAVING cant - comandat - comenzi_limit > 0 ";
	    
	    
	    
	    //HAVING cant - comandat > 0
	    
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    //echo count($fp);
	    //echo $select;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                //$where[]="t." . $column . " like '%".$_POST['search']['value']."%'";
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //$where = " HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        $where = " AND (".implode(" OR " , $where) . ")";// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        //$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboCom_fur_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s  ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = count($fp);//$recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    $sum = 0;
	    if( count($fp) > 0 ){
	        $i = 1;
	        
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'id' => $i,
	                'com_fur_det_id' => $p->com_fur_det_id,
	                'articolid' => $p->articolid,
	                'cod_ext' => strtoupper($p->cod_ext),
	                'explicatii' => $p->explicatii,
	                'denumire' => cleanText($p->denumire),
	                'cant' => number_format($p->cant - $p->comandat - $p->comenzi_limit),//number_format($p->cant, 2),
	                'stoc_rec' => number_format($p->stoc_rec,2),
	                'stoc' => number_format($p->stoc,2),
	                'rezervat' => number_format($p->rezervat - $p->comenzi_limit,2),
	                'comandat' => number_format($p->comandat, 2),//$p->cant,//'0.00',
	                'necesar' => '',//number_format($p->necesar,2),
	                'furnizor' => cleanText($p->furnizor),
	                'observatii' => cleanText(str_replace("*", "<br>", $p->observatii)),//cleanText($p->observatii),
	                'comenzi_limit' => $p->comenzi_limit
	            );
	            $sum += $p->cant - $p->comandat;
	            
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['sum'] = $sum;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function loadGridRulaje(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
        $where_date = '';
	    $where_furnizor = ($this->getPost('furnizorid') != "") ? " AND f.furnizorid = '" . $this->getPost('furnizorid') . "'" : "";

	    if($this->getPost('date_from') != ''){
	        $where_date = ' AND c.data >= "' . datefmt($this->getPost('date_from'), "Y-m-d") . '"';
	    }
	    if($this->getPost('date_to') != ''){
	        $where_date = ' AND c.data <= "' . datefmt($this->getPost('date_to'), "Y-m-d") . '"';
	    }
	    if($this->getPost('date_from') != '' AND $this->getPost('date_to') != ''){
	        $where_date = ' AND c.data BETWEEN "' . datefmt($this->getPost('date_from'), "Y-m-d") . '" AND "' . datefmt($this->getPost('date_to'), "Y-m-d") . '"';
	    }
	    
	    $select = "SELECT cd.articolid AS articol, a.cod_ext, a.denumire AS nume, SUM(cd.iesit - cd.intrat) AS cant, f.nume AS furnizor
                        FROM miscari_det cd
                        LEFT JOIN miscari c ON c.miscari_id = cd.miscari_id AND cd.isActive = 1
                        LEFT JOIN articole a ON cd.articolid = a.articolid
                        LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
                        WHERE cd.isActive = 1 AND c.status = 1 AND c.isActive = 1 AND c.tip != 'INV' AND c.tip != 'TR' " . $where_furnizor . $where_date . "
                        GROUP BY cd.articolid ";
	    
	    DboArticole::strictFields(true);
	    $fp = DboArticole::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);//$fp->total;
	    //echo count($fp);
	    //echo $select;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                //$where[]="t." . $column . " like '%".$_POST['search']['value']."%'";
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //$where = " HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        $where = " AND (".implode(" OR " , $where) . ")";// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	        $fp = DboCom_fur_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s  ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboArticole::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    $sum = 0;
	    if( count($fp) > 0 ){
	        $i = 1;
	        
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'id' => $i,
	                'articol' => $p->articol,
	                'cod_ext' => strtoupper($p->cod_ext),
	                'nume' => cleanText($p->nume),
	                'cant' => number_format($p->cant),
	                'furnizor' => cleanText($p->furnizor)
	            );
	            $i++;
	            
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	

	
	public function checkSerial($articolid, $old_serial, $serial, $old_cant = 0, $cant, $field){
	    //verific daca se gestioneaza cu serii
	    DboArticole::strictFields(true);
	    $serii = DboArticole::finder()->findByarticolid($articolid);
	    if ($serii->serii == 0){
	        //nu se gestioneaza cu serii
	        $this->response['error'] = FALSE;
	        $this->response['art_sn_id'] = 0;
	        return $this->response;
	    }
	    //daca articolid este in tabel de numere seriale, returnez eroare la verificare serial	    
	    DboArt_sn::strictFields(true);
	    $art = DboArt_sn::finder()->findByArt_sn_articolid($articolid);
	    //echo count($art);
	    //$old_cant = ($old_cant != '') ? $old_cant : 0;
	    //$old_cant = ($art_sn_id != 0) ? $old_cant : 0;
	    //echo $old_cant;
	    //$old_cant = 0;
	    $old_cant = ($old_serial == $serial) ? $old_cant : 0;
	    if($serial){
	        if ( count($art) > 0){
	            //este in articole_sn, validez seria
	            $sql_old = "SELECT art_sn_id, art_sn_cant, art_sn_depozit, art_sn_depozit FROM art_sn
                        WHERE art_sn_serie = '".$serial."' AND art_sn_articolid = '".$articolid."' AND isActive = 1 AND art_sn_rez = 0";

	            $sql = "SELECT sn.art_sn_id, COALESCE(SUM(sn.art_sn_cant),0) - (COALESCE(SUM(sn.art_sn_rez),0) - '" . $old_cant . "') - '" . $cant . "' AS cant  
                        FROM art_sn sn LEFT JOIN articole a ON sn.art_sn_id = a.articolid
                        WHERE (sn.art_sn_serie = '".$serial."') AND sn.art_sn_articolid = '".$articolid."' AND sn.isActive = 1 AND sn.art_sn_cant > 0
                        GROUP BY sn.art_sn_articolid, sn.art_sn_serie";
	            //echo $sql;
	            $sn = DboArt_sn::finder()->findBySql($sql);
                //echo $sn->cant;
	            //if (count($sn) > 0 && $sn->cant >= 0 ){
	            if (count($sn) > 0){
	                if( ($sn->cant < 0 && ($old_serial != $serial)) || $sn->cant < -1 && ($old_serial == $serial) ){	
	                    $this->response['error'] = TRUE;
	                    $this->response['err'] = TRUE;
	                    $this->response['msg'] = "Aceasta serie nu exista sau este rezervata.";
	                    $this->response['errFields'] = array($field);
	                    return $this->response; //json_encode($this->response);
	                }
	                else{
	                    $this->response['error'] = FALSE;
	                    $this->response['art_sn_id'] = $sn->art_sn_id;
	                    return $this->response; 
	                }
	            }
	            else{
	                $this->response['error'] = TRUE;
	                $this->response['err'] = TRUE;
	                $this->response['msg'] = "Aceasta serie nu exista.";
	                $this->response['errFields'] = array($field);
	                return $this->response; //json_encode($this->response);
	            }
	        }
	        else{
	            //echo "cacat";
	            $this->response['error'] = FALSE;
	            $this->response['art_sn_id'] = 0;
	            return $this->response;
	        }
	    }	    
	    else{
	        $this->response['error'] = FALSE;
	        $this->response['art_sn_id'] = 0;
	        return $this->response;
	        //return false;
	    }
	}	
	
}

class CustomUploadHandlerImaginiArticol extends UploadHandler {
    
    protected function handle_form_data($file, $index) {
        $file->title = @$_REQUEST['title'][$index];
        $file->description = @$_REQUEST['description'][$index];
        $file->type = @$_REQUEST['type'][$index];
        //echo $file->name;
    }
    
    protected function handle_file_upload($uploaded_file, $name, $size, $type, $error,$index = null, $content_range = null) {
        $file = parent::handle_file_upload($uploaded_file, strtolower($name), $size, $type, $error, $index, $content_range);
        //echo 'ccc';
        if (empty($file->error)) {            
            
            //introduc si in articole
            $pagina = new PageGestiune;            
            DboArticole::strictFields(false);
            $sql = "UPDATE articole SET image = '" . $name . "' WHERE articolid = '" . $pagina->getPost("articolid") . "'";
            $fp = DboArticole::finder()->findBySql($sql);
            
        }
        return $file;
    }
    
}