<?php

/**
 * Parent for all pages in system !
*/

class PageBase extends Sw2aPage{


	public $request;

	public $valid;
	public $page;
	
	public $arr_judete;

	/**
	 * data to render in vewi
	 * @var Array
	 */
	public $data;

	
	public $permName = '';

	/**
	 * parent constructor for all pages !
	 */
	function __construct(){
		$this->cssFiles = $this->getCss();
		$this->jsFiles = $this->getJs();
		parent::__construct();
		$this->valid = new Validator($this);
		$this->request = openPage($this->pname, 0, true) . 'ajax/';
	}


	/**
	 * Make render for components in page !
	 * @return
	 * @param $registry Object : the registry object !
	 */
	function render ($registry){
		if($this->pname!='login'){
			$this->securityRedirect('login');
		}
		
		$notLoggedPages = array('login', 'home');
		if(!in_array($this->pname, $notLoggedPages)){
			$_SESSION['LoginRedirect'] = WEB_PATH . substr($_SERVER['REQUEST_URI'], 1);
		}
		
		/*
		if(strlen($this->permName)>0){
			if(!$this->hasPerm(constant($this->permName), 'R')){
				ob_start();
				header("Access:denied");
				//header("Location: ".openPage("home", 2));
				if( !$this->isAjax() )  {
					header("Location: ".openPage("home", 2));
				}				
				ob_end_flush();
				exit();
			}
		}
		*/

		parent::render($registry);
		
		$this->arr_judete = array(
			'AB'=>'Alba',
			'AR'=>'Arad',
			'AG'=>'Argeș',
			'BC'=>'Bacău',
			'BH'=>'Bihor',
			'BN'=>'Bistrița-Năsăud',
			'BT'=>'Botoșani',
			'BR'=>'Brăila',
			'BV'=>'Brașov',
			'B'=>'București',
			'BZ'=>'Buzău',
			'CL'=>'Călărași',
			'CS'=>'Caraș-Severin',
			'CJ'=>'Cluj',
			'CT'=>'Constanța',
			'CV'=>'Covasna',
			'DB'=>'Dâmbovița',
			'DJ'=>'Dolj',
			'GL'=>'Galați',
			'GR'=>'Giurgiu',
			'GJ'=>'Gorj',
			'HR'=>'Harghita',
			'HD'=>'Hunedoara',
			'IL'=>'Ialomița',
			'IS'=>'Iași',
			'IF'=>'Ilfov',
			'MM'=>'Maramureș',
			'MH'=>'Mehedinți',
			'MS'=>'Mureș',
			'NT'=>'Neamț',
			'OT'=>'Olt',
			'PH'=>'Prahova',
			'SJ'=>'Sălaj',
			'SM'=>'Satu Mare',
			'SB'=>'Sibiu',
			'SV'=>'Suceava',
			'TR'=>'Teleorman',
			'TM'=>'Timiș',
			'TL'=>'Tulcea',
			'VL'=>'Vâlcea',
			'VS'=>'Vaslui',
			'VN'=>'Vrancea'
	);
	}
	
	public function PageAccess(){
		if(strlen($this->permName)>0){
			if(!$this->hasPerm(constant($this->permName), 'R')){
				ob_start();
				header("Access:denied");
				//header("Location: ".openPage("home", 2));
				if( !$this->isAjax() )  {
					header("Location: ".openPage("home", 2));
				}				
				ob_end_flush();
				exit();
			}
		}
	}


	/**
	 * get repository
	 * @param class $c
	 * @param fields $p
	 */
	public function getRep($c, $p = '*'){
		$r = 'Rep' . ucfirst($c);
		$rep = new $r();
		if($p=='*'){
			return $rep->getFields();
		}else if (is_array($p)){
			$t = array();
			$all = $rep->getFields();
			foreach($p as $prop){
				$t[$prop] = $all[$prop];
			}
			return $t;
		}else{
			return $rep->$p;
		}
	}


	public function isUserLogged(){
		$us = isset($_SESSION['user']) ? unserialize($_SESSION['user']) : array();
		if(empty($us)){
			return $this->getRep('user', 'UserID') > 0;
		}else{
			return $us['UserID'] > 0;
		}
	}

	
	public function pageData(){
		$r = $this->registry->get('segments'); // getSetting
		if(isset($r[2])&&$r[2]=='ajax'){
			$m = isset($r[3])?$r[3]:'processForm';
			if($r[0]=='admin'){
			//	print_r($this->item);
			}else{
				echo $this->$m();
				exit();
			}
		}
		
		if(isset($r[1]) && $r[1] == 'edit')	{
			//echo $r[2];
			include_once APP_PATH . 'web/view/default/frm/' . $r[2] . '.phtml';
			exit();
		}
		
	}


	/**
	 * get user permission
	 * @param  $pName : PName
	 * @param  $mode : C R U D
	 * @return boolean
	 */
	function hasPerm($pName, $mode){
		$permID = DboPermission::finder()->findByPName($pName);
		$u = $this->getRep('user');
		if(!empty($permID)){
			$pName = $permID->PermissionID;
			if(!($u['Permissions'])){
				return false;
			}
		}
		//echo $pName;
		return isset($u['Permissions'][$pName]) && isset($u['Permissions'][$pName][$mode]) && $u['Permissions'][$pName][$mode] == 1;
	}
	
	
	function operationPerm($pName, $mode){
		if (!$this->hasPerm($pName, $mode)) {
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Nu aveti drepturi pentru aceasta operatiune.";				
			exit(json_encode($this->response));
		}	
	}
	
	
	protected function userPerm($type, $id){
	    
	    $angajatid = $this->getRep('user','UserID');
	    $acces = $this->getRep('user','Acces');
	    
	    switch ($type) {
	        
	        case 'comenzi':
	            $sql = "SELECT comandaid FROM comenzi WHERE comandaid = '" . $id . "' AND angajatid = '" . $angajatid . "'";
	            break;
	        /*    
	        case 'miscari':
	            $image = imagecreatefromstring($imageContents);
	            imagejpeg($image, APP_PATH . "uploads/products/$filename.jpeg", 100);
	            $new_file = "$filename.jpeg";
	            break;
	            
	        case 'image/png':
	            $image = imagecreatefromstring($imageContents);
	            imagepng($image, APP_PATH . "uploads/products/$filename.png", 9);
	            $new_file = "$filename.png";
	            break;
	            
	        default:
	            continue 2;
	        */
	    }
	    
	    //$sql = "SELECT comandaid FROM comenzi WHERE comandaid = '" . $comandaid . "' AND angajatid = '" . $angajatid . "'";
	    $p = DboComenzi::finder()->findBySql($sql);
	    //echo count($p);
	    if (count($p) < 1 && $acces > 0) {
	        return false;
	    }
	    else{
	        return true;
	    }
	}


	public function securityRedirect($page = 'home', $redirect = false){
		if($redirect){
			$_SESSION['REDIRECT_URL'] = WEB_PATH . substr($_SERVER['REDIRECT_URL'], 1);
		}
		
		/*
		if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 30)) {
		    // last request was more than 30 minutes ago
		    session_unset();     // unset $_SESSION variable for the run-time 
		    session_destroy();   // destroy session data in storage
		}
		$_SESSION['LAST_ACTIVITY'] = time(); // update last activity time stamp
		
		if (!isset($_SESSION['CREATED'])) {
		    $_SESSION['CREATED'] = time();
		} else if (time() - $_SESSION['CREATED'] > 30) {
		    // session started more than 30 minutes ago
		    session_regenerate_id(true);    // change session ID for the current session an invalidate old session ID
		    $_SESSION['CREATED'] = time();  // update creation time
		}
		*/
		
		if(!$this->isUserLogged()){
			ob_start();
			/*
			if( $this->isAjax() )  {
				//header('NOT_AUTHORIZED: 499');
				header('Access:denied');
				//$this->response['records'] = "ceva";
				//return json_encode($this->response);
			}
			else {
				header("Location: ".openPage($page));
				//header('NOT_AUTHORIZED: 499');
			}
			*/
			header("Location: ".openPage($page));
			ob_end_flush();
			exit();
		}
	}

	
	protected function isAjax() {
		return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
	}
	
	protected function securityCheck(){
		$fn = $_POST['fn'];
		$proceed = false;
		$seconds = 60*60; // 60*10;
		if(isset($_POST['ts']) && isset($_COOKIE['token'.$fn]) && $_COOKIE['token'.$fn] == sha1('sejurmagic'.$_POST['ts'])){
			$proceed = true;
		}
		if($proceed){
			if(((int)$_POST['ts'] + $seconds) < time()) {
				$proceed = false;
			}
		}
		return $proceed;
	}

	
	/**
	 * Now display the page !
	 *
	 */
	public function displayPage(){
	  parent::displayPage();
	}

	
	protected function html(){
		$s = $this->registry->get("segments");
		include_once APP_PATH . 'web/view/'.SKIN_NAME.'/' . $this->pname . '/' . $s[4] . '.phtml' ;
		exit();
	}
	
	
	
	protected function getUserDetail() {
		$query = $this->getPost('angajatid');		
		DboAngajati::strictFields(true);

		if(strlen(trim($query))>0){
			$p = DboAngajati::finder()->findAll("angajatid = '?'", $query);			
		}

		if (!empty($p)) {
			$this->response['rows'] = $p;
			return json_encode($this->response);
		}
	}
	
	
	protected function SerieDocAjax(){		
		
		$data = $this->GetDocumentSerial($this->getPost('doc_type'));
	
		$this->response['err'] = FALSE;
		$this->response['data'] = $data;
		return json_encode($this->response);
	}
	
	
	protected function GetDocumentSerial($doc_type){
		/*
		 * 		$doc_type = Tip achitari: P-bon, CP-chitanta, OP-ordin plata
		 * 				  = contract, factura, chitanta
		 */

		$seria = array();
		
		if ( in_array($doc_type, array('contract')) ) {	
			DboSerii_doc::strictFields(true);
			$sql = "SELECT *, CONCAT(serie, ' ', start) AS serienr FROM serii_doc WHERE tip = '" . $doc_type . "' AND isActive=1"; 
			$p = DboSerii_doc::finder()->findAllBySql( $sql );
			
			DboChitante::strictFields(true);
			if (count($p) > 0) {		
				for($i=0; $i<count($p); $i++){	
					
					//$sql = "SELECT IFNULL(max(substring_index(nrcontract,' ',-1)), 0) + 1 AS numar FROM contracte 
					$sql = "SELECT IFNULL(max(substring_index(nrcontract,' ',-1)), 0) AS numar FROM contracte
							WHERE substring_index(nrcontract,' ',1) = '" . $p[$i]->serie . "' AND isActive = 1";				
					$t = DboChitante::finder()->findBySQL($sql);
					
					if (count($t) > 0) {
						$numar = ($t->numar == 0) ? $p[$i]->start : $t->numar + 1;
						array_push($seria, $p[$i]->serie . " " . $numar);
					}
					else {
						array_push($seria, $p[$i]->serie . " " . $p[$i]->start);
					}
					
				}
			}
			else $seria = array('1');
		}
		
		if ( in_array($doc_type, array('proces-verbal')) ) {	
			DboSerii_doc::strictFields(true);
			$sql = "SELECT *, CONCAT(serie, ' ', start) AS serienr FROM serii_doc WHERE tip = '" . $doc_type . "' AND isActive=1"; 
			$p = DboSerii_doc::finder()->findAllBySql( $sql );
			
			DboChitante::strictFields(true);
			if (count($p) > 0) {		
				for($i=0; $i<count($p); $i++){	
					
					//$sql = "SELECT IFNULL(max(substring_index(nrcontract,' ',-1)), 0) + 1 AS numar FROM contracte 
					//SELECT MAX( CAST(SUBSTRING(invoice_number, 4, length(invoice_number)-3) AS UNSIGNED) ) FROM table
					/*
					$sql = "SELECT IFNULL(max(substring_index(nr_pv,' ',-1)), 0) AS numar FROM contracte
							WHERE substring_index(nr_pv,' ',1) = '" . $p[$i]->serie . "' AND isActive = 1";
					*/
					$sql = "SELECT IFNULL(max(CAST(substring_index(nr_pv,' ',-1) AS UNSIGNED) ), 0) AS numar FROM contracte
							WHERE substring_index(nr_pv,' ',1) = '" . $p[$i]->serie . "' AND isActive = 1";
							
										
										
					$t = DboChitante::finder()->findBySQL($sql);
					
					if (count($t) > 0) {
						$numar = ($t->numar == 0) ? $p[$i]->start : $t->numar + 1;
						array_push($seria, $p[$i]->serie . " " . $numar);
					}
					else {
						array_push($seria, $p[$i]->serie . " " . $p[$i]->start);
					}
					
				}
			}
			else $seria = array('1');
		}
		
		if ( in_array($doc_type, array('lucrare')) ) {	
			DboSerii_doc::strictFields(true);
			$sql = "SELECT *, CONCAT(serie, ' ', start) AS serienr FROM serii_doc WHERE tip = '" . $doc_type . "' AND isActive=1"; 
			$p = DboSerii_doc::finder()->findAllBySql( $sql );
			
			DboChitante::strictFields(true);
			if (count($p) > 0) {		
				for($i=0; $i<count($p); $i++){	
					
					//$sql = "SELECT IFNULL(max(substring_index(nrcontract,' ',-1)), 0) + 1 AS numar FROM contracte 
					$sql = "SELECT IFNULL(max(substring_index(nrlucrare,' ',-1)), 0) AS numar FROM lucrari
							WHERE substring_index(nrlucrare,' ',1) = '" . $p[$i]->serie . "' AND isActive = 1";				
					$t = DboChitante::finder()->findBySQL($sql);
					
					if (count($t) > 0) {
						$numar = ($t->numar == 0) ? $p[$i]->start : $t->numar + 1;
						array_push($seria, $p[$i]->serie . " " . $numar);
					}
					else {
						array_push($seria, $p[$i]->serie . " " . $p[$i]->start);
					}
					
				}
			}
			else $seria = array('1');
		}
		
		return $seria;
		
		/*
		if ( in_array($doc_type, array('BON','CHIT','OP','CARD','OBS')) ) {		
			DboChitante::strictFields(true);
			$sql = "SELECT MAX( CAST(chitanta AS UNSIGNED) ) + 1 AS chit FROM chitante WHERE tipchit= '". $doc_type. "' AND incasat <> 0";
			$p = DboChitante::finder()->findBySQL($sql);			

			if ($doc_type == 'CHIT')	{
				$numar = ($p && $p->chit > 0) ? $p->chit : $inc_chit;
			}
			else {
				$numar = ($p && $p->chit > 0) ? $p->chit : 1;
			}

			$serie = $ser_chit;			
		}
		
		elseif ($doc_type == 'FACT') {
			DboFacturi::strictFields(true);
			$sql = "SELECT MAX( CAST(nrfactura AS UNSIGNED) ) + 1 AS fact FROM facturi WHERE intrare = false";
			$p = DboFacturi::finder()->findBySQL($sql);			

			$numar = ($p && $p->fact > 0) ? $p->fact : $inc_fact;
			$serie = $ser_fact;			
		}
		
		elseif ($doc_type == 'CONTRACT') {
			DboContracte::strictFields(true);
			$sql = "SELECT MAX( CAST(nrcontract AS UNSIGNED) ) + 1 AS fact FROM contracte WHERE isActive = 1";
			$p = DboContracte::finder()->findBySQL($sql);			

			$numar = ($p && $p->fact > 0) ? $p->fact : $inc_fact;
			$serie = $ser_fact;			
		}

		return array('numar'=>$numar, 'serie'=>$serie);	
		*/
		
		
	}
	protected function DrawSelectFurnizori($name, $id, $class, $selected = ''){
	    echo '<select name="' . $name . '" id="' . $id . '" class="' . $class . '">';
	    echo '<option value="">-selectati-</option>';
    	    DboFurnizori::strictFields(true);
    	    $sql = "SELECT furnizorid, short_name FROM furnizori WHERE isActive=1 AND short_name != '' ORDER BY short_name ASC";
    	    $an = DboFurnizori::finder()->findAllBySql($sql);
    	    
    	    foreach ($an as $usr){
    	        echo '<option value="'.$usr->furnizorid.'"';
    	        //if ($usr->angajatid == $this->getRep('user','UserID')) echo 'selected';
    	        if ($usr->furnizorid == $selected) echo 'selected';
    	        echo '>'.$usr->short_name.'</option>';
    	    }
	    echo '</select>';
	}
	
	
	protected function DrawSelectAngajati($name, $id){
		//deseneaza selectul de angajati
		// daca e secretariat, medicul selectat e alpacientului activ, daca nu e medicul logat
		$curr_medic = ($this->getRep('user','Acces') == 3) ? $this->getRep('patient','AngajatID') : $this->getRep('user','UserID');

		echo '<select name="' . $name . '" id="' . $id . '" class="full-width">';
		if ($this->getRep('user','Acces') == 2){
			echo '<option value="'.$this->getRep('user','UserID').'" selected>' . $this->getRep('user','Name') . '</option>';										
		}
		else { 	
			//$an = DboAngajati::finder(array('angajatid','nume'))->findAll("isActive = ? AND acces < ?", 1 ,3);
			
			$sort = DboSetari::finder()->findByset_name('sort_angajati');
			$sort_ids = ( count($sort) > 0 ) ? stripslashes($sort->set_option) : '';
			
			DboAngajati::strictFields(true);
			$sql = "SELECT angajatid, nume FROM angajati WHERE isActive=1 AND acces < 3";
			if ($sort_ids <> '') $sql .= "  ORDER BY FIELD(angajatid, " . rtrim($sort_ids, ",") . ")";
			//echo $sql;
			$an = DboAngajati::finder()->findAllBySql($sql);
			
			foreach ($an as $usr){
				echo '<option value="'.$usr->angajatid.'"';
				//if ($usr->angajatid == $this->getRep('user','UserID')) echo 'selected';
				if ($usr->angajatid == $curr_medic) echo 'selected';
				echo '>'.$usr->nume.'</option>';
			}
		}
		echo '</select>';	
	}
	
	
	protected function DrawSelectJudet($name, $id, $class, $selected = ''){
		echo '<select name="' . $name . '" id="' . $id . '" class="' . $class . '">';
		$judete1 = array('Alba','Arad','Argeș','Bacău','Bihor','Bistrița-Năsăud','Botoșani','Brăila','Brașov','București','Buzău','Călărași','Caraș-Severin',
					'Cluj','Constanța','Covasna','Dâmbovița','Dolj','Galați','Giurgiu','Gorj','Harghita','Hunedoara','Ialomița','Iași','Ilfov','Maramureș',
					'Mehedinți','Mureș','Neamț','Olt','Prahova','Sălaj','Satu Mare','Sibiu','Suceava','Teleorman','Timiș','Tulcea','Vâlcea',
					'Vaslui','Vrancea');		
		echo '<option value="">-selectati-</option>';
		foreach ($this->arr_judete as $k => $v){
			echo '<option value="'.$k.'"';
			if ($k == $selected) echo 'selected';
			echo '>'.$v.'</option>';
		}
		echo '</select>';	
	}
	
	
	protected function updateComenzi($tip, $tip_id, $articolid, $cant, $isActive = 1, $observatii = ''){
	    
	    DboCom_fur_det::strictFields(false);
	    $sql = "SELECT * FROM com_fur_det WHERE tip = '".$tip."' AND tip_id = '".$tip_id."' AND articolid = '".$articolid."'";
	    $com = DboCom_fur_det::finder()->findBySql($sql);
	    //print_r($com);

	    if (!isset($com)) {
	        $com = new DboCom_fur_det();	        	        
	    }
	    $art = DboArticole::finder()->findByarticolid($articolid);
	    
	    $com->tip = $tip;
	    $com->tip_id = $tip_id;
	    $com->articolid = $articolid;
	    $com->furnizorid = $art->furnizorid;
	    $com->cod_ext = $art->cod_ext;
	    $com->denumire = $art->denumire;
	    $com->cant = $cant;
	    $com->observatii = $observatii;
	    $com->isActive = $isActive;
	    $com->save();

	    return $com->com_fur_det_id;
	    
	}
	
	protected function searchDepozit(){
	    
	    
	    $articolid = $this->getPost("articolid");
	    $stoc = $this->getPost("stoc") ? $this->getPost("stoc") : false;
	    
	    $dep = $this->getRep("Gest","Depozite");
	    for($i=0; $i<count($dep); $i++){
	        $depozit_name[$dep[$i]->catID] = $dep[$i]->denumire;
	    }
	    
	    $sql = "SELECT t.articolid, t.depozit, SUM(t.cant) - SUM(t.iesit) AS cant, t.qry
                    FROM (
                      SELECT ch.art_sn_articolid AS articolid, pa.art_sn_depozit AS depozit, ch.art_sn_cant AS cant, 0 AS iesit, 1 AS qry
                        FROM art_sn ch
                        LEFT JOIN art_sn pa ON ch.art_sn_parent_articolid = pa.art_sn_articolid
                        WHERE pa.art_sn_depozit <> 0 AND ch.isActive = 1 AND pa.isActive = 1
                      UNION        
                        SELECT s.articolid, s.depozit, s.stoc_initial AS cant, 0 AS iesit, 2 as qry
                        FROM stoc s
                      UNION
                        SELECT intr.articolid, intr.depozit, SUM(intr.cant), 0 AS iesit, 3 as qry
                        FROM intrari_det intr GROUP BY intr.articolid, intr.depozit
                      UNION
                        SELECT md.articolid, md.depozit, 0 as cant, SUM(md.iesit - md.intrat) AS iesit, 4 as qry
                        FROM miscari_det md LEFT JOIN miscari m ON m.miscari_id = md.miscari_id
                        WHERE m.isActive = 1 AND md.isActive = 1 AND m.status = 1 GROUP BY md.articolid, md.depozit ) t
                    WHERE articolid = '".$articolid."' GROUP BY articolid, depozit";
	    
	    $sql = "SELECT t.articolid, t.depozit, cv.catName AS nume_depozit, SUM(inv) + SUM(t.intrat) - SUM(t.iesit) AS cant, sum(t.inv), sum(t.intrat), sum(t.iesit), t.qry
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
                    LEFT JOIN category_value cv ON t.depozit = cv.catId
                    WHERE articolid = '".$articolid."' GROUP BY articolid, depozit HAVING cant != 0";
	    
	    //echo $sql;
	    DboMiscari::strictFields(true);
	    $fp = DboMiscari::finder()->findAllBySql($sql);
	    $data = array();
	    
	    
	    if (count($fp) > 0) {
	        foreach ($fp as $p) {
	            //$nume = (strtr($p->depozit, $depozit) != '0') ? strtr($p->depozit, $depozit) : '';
	            $nume = (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '';
	            //$nume = ($p->depozit != 0) ? $p->nume_depozit : '';
	            if ($stoc){
	               $data[$p->depozit] = $nume . " (" . $p->cant . " buc.)";
	            }
	            else{
	                $data[$p->depozit] = $nume;
	            }
	        }
	        
	    }	
	    /*
	    else {
	        $data = "";//$depozit;
	    }
	    */
	    
	    if($articolid == ''){
	        $data = array();//$depozit;
	    }
	    
	    $this->response['err'] = FALSE;
	    $this->response['data'] = $data;
	    
	    return json_encode($this->response);
	}
	
	
	
	/**
	 * Format Judet
	 *
	 *
	 * @example echo myClass::format_judet( 'Brasov', 'abbr'); // BV
	 * @example echo myClass::format_judet( 'suntem din brasov' ) // Brasov
	 *
	 * @param  string $input  Input to be formatted
	 * @param  string $format Accepts 'abbr' to output abbreviated state, default full state name.
	 * @return string          Formatted judet on success,
	 */
	public function format_judet( $input, $format = '' ) {
		if( ! $input || empty( $input ) )
			return;	
			foreach( $this->arr_judete as $abbr => $name ) {
				if ( preg_match( "/\b($name)\b/", ucwords( strtolower( $input ) ), $match ) )  {
					if( 'abbr' == $format ){
						return $abbr;
					}
					else return $name;
				}
				elseif( preg_match("/\b($abbr)\b/", strtoupper( $input ), $match) ) {
					if( 'abbr' == $format ){
						return $abbr;
					}
					else return $name;
				}
			}
			return;
	}
	
	
	public function getSagaStoc($cod, $comp = 1){
		$stoc1 = 0;
		$stoc2 = 0;
	
		if ($comp == 1) {
			$sql_SAGA = "SELECT stoc FROM articole WHERE cod = '" . $cod . "'";
			$saga = new Saga(SAGA_HOST1);
			$sg1 = $saga->getSaga($sql_SAGA, true);
			$stoc1 = ($sg1) ? $sg1->stoc : 0;
		};
		if ($comp == 2) {
			$sql_SAGA = "SELECT stoc FROM articole WHERE cod = '" . $cod . "'";
			$saga = new Saga(SAGA_HOST2);
			$sg2 = $saga->getSaga($sql_SAGA, true);
			$stoc2 = ($sg2) ? $sg2->stoc : 0;
		};
			
		$stoc = $stoc1 + $stoc2;
		return number_format($stoc, 2) ;
	}
	
	
	
	
	public function saveAwb(){
	    
	    // validez prima data drepturile pe CRUD
	    DboAwb::strictFields(false);
	    if ($this->getPost("awb_id")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        //DboService_schimb::strictFields(false);
	        $pac = DboAwb::finder()->findByawb_id($this->getPost("awb_id"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboAwb();
	    }
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('awb_judet','awb_tip','awb_nr_plic','awb_nr_colet','awb_greutate','awb_plata_expeditii'));//
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }	    
	  
	    
	    if($this->getPost('curier') == 'fancurier'){
	        
	        //validare campuri
            $this->valid->filled_out(array('company'));//
            if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
            
            if ($ErrFields){
                $this->response['err'] = TRUE;
                $this->response['msg'] = $err_msg;
                $this->response['errFields'] = $ErrFields;
                return json_encode($this->response);
            }
	        
    	    // Exemplu de utilizare pentru o societate:
    	    require_once APP_PATH . 'lib/curier/FancurierAPI.php';
    	   
	        // Configurare client 1
	        $client1 = new FancurierAPI($this->getPost('company'));
	        
	        // Generare AWB
	        $awbData = array(
	            array(
	                "info"=> array(
	                    "service" => $this->getPost('awb_tip'),
	                    //"bank" => "",
	                    //"bankAccount" => "",
	                    "packages" => array(
	                        "envelope" => intval($this->getPost('awb_nr_plic')),
	                        "parcel" => intval($this->getPost('awb_nr_colet'))
	                    ),
	                    "weight" => $this->getPost('awb_greutate'),
	                    "cod" => $this->getPost('awb_ramburs'),
	                    "declaredValue" => $this->getPost('awb_valoare'),
	                    "payment" => $this->getPost('awb_plata_expeditii'),
	                    "refund" => $this->getPost('awb_restituire'),
	                    "returnPayment" => $this->getPost('awb_plata_expeditii'),
	                    "observation" => ($this->getPost("awb_observatii")) ? implode(";", $this->getPost("awb_observatii")) : '',
	                    "content" => $this->getPost('awb_continut'),
	                    "dimensions" => array(
	                        "length" => $this->getPost('awb_length'),
	                        "height" => $this->getPost('awb_height'),
	                        "width" => $this->getPost('awb_width')
	                    ),
	                    //"costCenter" => "DEP IT",
	                    "options" => ($this->getPost("awb_optiuni")) ? $this->getPost("awb_optiuni") : []
	                ),
	                /*
	                 "sender" => array(
	                 "name" => "FAN COURIERUL",
	                 ),
	                 */
	                "recipient" => array(
	                    "name" => $this->getPost('numeclient'),
	                    "phone" => $this->getPost('awb_telefon'),
	                    //"email" => "adresa@email.com",
	                    "address" => array(
	                        "county" => convertJudet($this->getPost('awb_judet'), "long"),
	                        "locality" => strip_diacritics(ucwords($this->getPost('awb_localitate'))),
	                        "street" => ucwords($this->getPost('awb_strada')),
	                        "streetNo" => $this->getPost('awb_nr'),
	                        "building" => $this->getPost('awb_bl'),
	                        "entrance" => $this->getPost('awb_sc'),
	                        //"floor" => $this->getPost('awb_sc'),
	                        "apartment" => $this->getPost('awb_ap'),
	                        "zipCode" => $this->getPost('awb_codpost'),
	                    )
	                )
	            )
	        );

	        $generatedAWB = $client1->generateAWB($awbData);	        
	        //print_r($generatedAWB);
	        if($generatedAWB['err']){
	            $this->response['err'] = true;
	            $this->response['msg'] = ($generatedAWB['msg']) ? $generatedAWB['msg'] : "Eroare la generare AWB.";
	            return json_encode($this->response);
	        }
	        
	        $awbNumber = $generatedAWB['response'][0]['awbNumber'];
	        
	        // Printare AWB
	        //$awbPdf = $client1->printAWB(array($awbNumber), 1); //pdf
	        $awbHtml = $client1->printAWB(array($awbNumber), 1); //html   	        
    	    
	    }
	    
	    if($this->getPost('curier') == 'cargus'){
	        
	        //validare campuri
            $this->valid->filled_out(array('awb_codpost'));//
            if( !$this->valid->isValid() )	{
                $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
            }
            
            if($this->getPost('awb_nr_colet') > 0) {
                if( intval($this->getPost('awb_length')) == 0 || intval($this->getPost('awb_height')) == 0 || intval($this->getPost('awb_width')) == 0 ){                    
                    $this->response['err'] = TRUE;
                    $ErrFields = array_merge($ErrFields, array('awb_width', 'awb_height', 'awb_length'));
                }
            }
            
            if ($ErrFields){
                $this->response['err'] = TRUE;
                $this->response['msg'] = $err_msg;
                $this->response['errFields'] = $ErrFields;
                return json_encode($this->response);
            }

	        require_once APP_PATH . 'lib/curier/CargusAPI.php';

            // Configurare client 1
            $client = new CargusAPI($this->getPost('company'));
            $awbGenerator = new AWBGenerator($client);
            

            $awbData = array(
                "ServiceId" => 39,//$this->getPost('awb_tip'),//34 for totalweight 0 ≤ 31 kg ; 35 for 31 kg < totalweight ≤ 50 ; 36 for totalweitght > 50 kg
                "PriceTableId"=> 273912, //adaugat ulterior
                "Envelopes" => intval($this->getPost('awb_nr_plic')),
                "Parcels" => intval($this->getPost('awb_nr_colet')),
                "TotalWeight" => $this->getPost('awb_greutate'), 
                "DeclaredValue" => intval($this->getPost('awb_valoare')),	                
                "ShipmentPayer" => $this->getPost('awb_plata_expeditii'),//ShipmentPayer value must be 1 (for Sender), 2 (for Recipient) or 3 (for Third party)
                //"refund" => $this->getPost('awb_restituire'),
                //"returnPayment" => $this->getPost('awb_plata_expeditii'),
                "Observations" => ($this->getPost("awb_observatii")),
                "OtherRepayment" => ($this->getPost("awb_restituire")),
                //"content" => $this->getPost('awb_continut'),   
                //"BarCode" => "",
                /*
                "ParcelCodes" => array(
                    0 => array(
    	                "Code" => 0,
    	                "Type" => 1,
	                    "Weight" => $this->getPost('awb_greutate'),
	                    "Length" => $this->getPost('awb_length'),
	                    "Width" => $this->getPost('awb_width'),
	                    "Height" => $this->getPost('awb_height'),
    	                "ParcelContent" => "",
    	                "NetAmount" => 0
                    ),
	            ),
	            */
                "Sender" => array(
                    "Name" => "FAN COURIERUL",
                ),
                "Recipient" => array(
                    "Name" => $this->getPost('numeclient'),
                    "PhoneNumber" => $this->getPost('awb_telefon'),
                    "CountyName" => convertJudet($this->getPost('awb_judet'), "long"),
                    "LocalityName" => strip_diacritics(ucwords($this->getPost('awb_localitate'))),
                    "StreetName" => ucwords($this->getPost('awb_strada')),
                    "BuildingNumber" => $this->getPost('awb_nr'),
                    "AddressText" => (($this->getPost('awb_bl')) ? "Bl." . $this->getPost('awb_bl') : "") . ", " . (($this->getPost('awb_sc')) ? "Sc." . $this->getPost('awb_sc') : "") . ", " . (($this->getPost('awb_ap')) ? "Ap. " . $this->getPost('awb_ap') : ""),
                    "PostalCode" => $this->getPost('awb_codpost')
                )
            );
            
            if(intval($this->getPost('awb_tip')) == 34){
                //este ramburs
                $awbData['cashRepayment'] = $this->getPost('awb_ramburs');
            }
            else{
                $awbData['bankRepayment'] = $this->getPost('awb_ramburs');
            }
            
            if(intval($this->getPost('awb_nr_plic')) > 0) {
                //sunt plicuri                
                $awbData['Length'] = $this->getPost('awb_length');
                $awbData['Width'] = $this->getPost('awb_width');
                $awbData['Height'] = $this->getPost('awb_heigth');
                $awbData['ParcelCodes'][0] = array(
                    "Code" => "0",
                    "Type" => "0",
                    "Weight" => $this->getPost('awb_greutate'),
                    "Length" => $this->getPost('awb_length'),
                    "Width" => $this->getPost('awb_width'),
                    "Height" => $this->getPost('awb_height'),
                    "ParcelContent" => "",
                    "NetAmount" => 0
                );
            }
            if(intval($this->getPost('awb_nr_colet')) > 0){
                $awbData['ParcelCodes'][0] = array(
                    "Code" => "0",
                    "Type" => "1",
                    "Weight" => $this->getPost('awb_greutate'),
                    "Length" => $this->getPost('awb_length'),
                    "Width" => $this->getPost('awb_width'),
                    "Height" => $this->getPost('awb_height'),
                    "ParcelContent" => "",
                    "NetAmount" => 0
                );
            }
            
            
            //print_r($awbData);
            
            $response = $awbGenerator->generateAWB($awbData);
            //print_r($response);
            if ($response['status'] == 200) {
                $awbNumber = json_decode($response['message']);
                //echo "AWB Created: $awbNumber";
            } else {
                //echo "Error: " . $response['message'];
                $this->response['err'] = TRUE;
                $this->response['msg'] = "AWB - eroare" . $response['message'];
                return json_encode($this->response);
            }
            
            if($awbNumber){
                $awbPdf = $awbGenerator->printAWB($awbNumber);
                //echo $awbPdf;
                //file_put_contents('awb_label.pdf', base64_decode($awbPdf));
                //$awbPdf = base64_decode($awbPdf);
                //echo $awbPdf;
            }
	        
	    }
	    //echo $awbNumber;
	    //generare reusita a AWB-ului
	    $awbNo = $awbNumber;	    
	   
	    //modific si adresa pentru a fi inregistrata corect
	    DboAdrese::strictFields(false);
	    if ($this->getPost("awb_adresaid")) {
	       $adr = DboAdrese::finder()->findByadresaid($this->getPost("awb_adresaid"));
	       $adr->strada = ucwords($this->getPost('awb_strada'));
	       $adr->nr = $this->getPost('awb_nr');
	       $adr->bl = ucwords($this->getPost('awb_bl'));
	       $adr->sc = ucwords($this->getPost('awb_sc'));
	       $adr->ap = $this->getPost('awb_ap');
	       $adr->localitate = ucwords($this->getPost('awb_localitate'));
	       $adr->judet = $this->getPost('awb_judet');
	       $adr->telefon = $this->getPost('awb_telefon');
	       $adr->codpost = $this->getPost('awb_codpost');
	       $adr->save();
	    }
	    
	    $pac->angajatid = $this->getRep('user','UserID');
	    $pac->adresaid = $this->getPost('awb_adresaid');
	    $pac->clientid = $this->getPost('clientid');
	    $pac->data_awb = date('Y-m-d');
	    $pac->company = $this->getPost('company');
	    $pac->awb = $awbNo;
	    
	    $pac->strada = ucwords($this->getPost('awb_strada'));
	    $pac->nr = $this->getPost('awb_nr');
	    $pac->bloc = ucwords($this->getPost('awb_bl'));
	    $pac->scara = ucwords($this->getPost('awb_sc'));
	    $pac->ap = $this->getPost('awb_ap');
	    $pac->localitate = ucwords($this->getPost('awb_localitate'));
	    $pac->judet = $this->getPost('awb_judet');
	    $pac->zip = $this->getPost('awb_codpost');
	    
	    $pac->telefon = $this->getPost('awb_telefon');
	    
	    $pac->tip = $this->getPost('awb_tip');
	    $pac->nr_plic = $this->getPost('awb_nr_plic');
	    $pac->nr_colet = $this->getPost('awb_nr_colet');
	    $pac->greutate = $this->getPost('awb_greutate');
	    $pac->height = $this->getPost('awb_height');
	    $pac->width = $this->getPost('awb_width');
	    $pac->length = $this->getPost('awb_length');
	    $pac->plata_expeditii = $this->getPost('awb_plata_expeditii');
	    //$pac->valoare_ramburs = $this->getPost('valoare_ramburs');
	    $pac->ramburs = $this->getPost('awb_ramburs');
	    $pac->restituire = $this->getPost('awb_restituire');
	    $pac->plata_ramburs_la = $this->getPost('awb_plata_ramburs_la');
	    $pac->valoare = $this->getPost('awb_valoare');
	    $pac->continut = $this->getPost('awb_continut');
	    $pac->observatii = ($this->getPost("awb_observatii")) ? implode(",",$this->getPost("awb_observatii")) : '';//$this->getPost('awb_observatii');
	    $pac->optiuni = ($this->getPost("awb_optiuni")) ? implode(",",$this->getPost("awb_optiuni")) : '';

	    $pac->isActive = 1;
	    $pac->save();
	    
	    
	    //exit();
	    
	    /*
	    // din comenzi
	    if ($this->getPost('comandaid') > 0){
	        $sql = "UPDATE comenzi SET awb = '" . $awbNo . "' WHERE comandaid = '" . $this->getPost('comandaid') . "'";
	        $fp = DboComenzi_det::finder()->findAllBySql($sql);
	        
	        // verific daca vine din reclamatii client si update fisa service cu nr. AWB si data_preluare_client
	        DboService::strictFields(true);
	        $com = DboService::finder()->findBycomandaid($this->getPost('comandaid'));
	        
	        if (isset($com->serviceid)){
	            $sql = "UPDATE service SET awb = '" . $awbNo . "' WHERE serviceid = '" . $com->serviceid . "'";
	            $fp = DboComenzi_det::finder()->findAllBySql($sql);
	        }
	    }
	    
	    // din fisa service -> piesa la schimb
	    if ($this->getPost('schimb_id') > 0){
	        $sql = "UPDATE service_schimb SET awb = '" . $awbNo . "', data_out = '" . date('Y-m-d') . "' WHERE schimb_id = '" . $this->getPost('schimb_id') . "'";
	        $fp = DboComenzi_det::finder()->findAllBySql($sql);
	    }
	    else{
	        // din fisa service
	        if ($this->getPost('serviceid') > 0){
	            $sql = "UPDATE service SET awb = '" . $awbNo . "' WHERE serviceid = '" . $this->getPost('serviceid') . "'";
	            $fp = DboComenzi_det::finder()->findAllBySql($sql);
	        }
	    }
	    */
	    
	    
	    // din comenzi
	    if ($this->getPost('subiect_tip') == 'comanda'){
	        $sql = "UPDATE comenzi SET awb = '" . $awbNo . "' WHERE comandaid = '" . $this->getPost('subiect_id') . "'";
	        $fp = DboComenzi_det::finder()->findAllBySql($sql);
	        
	        // verific daca vine din reclamatii client si update fisa service cu nr. AWB si data_preluare_client
	        DboService::strictFields(true);
	        $com = DboService::finder()->findBycomandaid($this->getPost('subiect_id'));
	        
	        if (isset($com->serviceid)){
	            $sql = "UPDATE service SET awb = '" . $awbNo . "' WHERE serviceid = '" . $com->serviceid . "'";
	            $fp = DboComenzi_det::finder()->findAllBySql($sql);
	        }
	    }
	    
	    // din fisa service -> piesa la schimb
	    if ($this->getPost('subiect_tip') == 'service_schimb'){
	        $sql = "UPDATE service_schimb SET awb = '" . $awbNo . "', data_out = '" . date('Y-m-d') . "' WHERE schimb_id = '" . $this->getPost('subiect_id') . "'";
	        $fp = DboComenzi_det::finder()->findAllBySql($sql);
	    }

        // din fisa service
        if ($this->getPost('subiect_tip') == 'service'){
            $sql = "UPDATE service SET awb = '" . $awbNo . "' WHERE serviceid = '" . $this->getPost('subiect_id') . "'";
            $fp = DboComenzi_det::finder()->findAllBySql($sql);
        }

	    
	    //trimit si sms
	    /*
         $tools = new Tools();

         $data = array (
             'Awb' => $awbNo,
             'Valoare' => $this->getPost('valoare_ramburs'),
             'Telefon' => $this->getPost('awb_telefon'),
             'Template' => 'predare_fancurier'
         );
         */
         //disable automatic send sms
         //$send = $tools->sendSMS($data);
	     
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['awb_id'] = $pac->awb_id;
	    //$this->response['awb_print_link'] = $awbHtml;
	    $this->response['awb_print_html'] = $awbHtml;
	    $this->response['awb_print_pdf'] = $awbPdf;
	    $this->response['awb'] = $awbNo;
	    return json_encode($this->response);
	    
	} 
	
	public function AwbSendSms(){
	    //trimit si sms
	    $tools = new Tools();
	    $data = array (
	        'Awb' => $this->getPost('awb'),
	        'Valoare' => $this->getPost('awb_ramburs'),
	        'Telefon' => $this->getPost('awb_telefon'),
	        'Template' => 'predare_fancurier'
	    );
	    $send = $tools->sendSMS($data);
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "SMS trimis !";
	    return json_encode($this->response);
	}
	
	public function getAWB(){
	    
	    $awb = array();
	    
	    if($this->getPost("awb")){
	        DboAwb::strictFields(true);
	        $awb = DboAwb::finder()->findByawb($this->getPost("awb"));
	        /*
	        if( count($fp)>0 ){
	            foreach($fp as $p){
	                print_r($fp);
	                $awb[] = array (
	                    "strada" => $p->strada,
	                    "nr" => $p->nr,
	                    "bloc" => $p->bloc,
	                    "scara" => $p->scara,
    	                "ap" => $p->ap,
    	                "etaj" => $p->etaj,
    	                "zip" => $p->zip,
    	                "localitate" => $p->localitate,
    	                "judet" => $p->judet,
    	                "telefon" => $p->telefon,    
    	                "adresaid" => $p->adresaid,
    	                "clientid" => $p->clientid,
    	                "awb" => $p->awb,
	                    "tip_serviciu" => $p->tip,
    	                "nr_plic" => $p->nr_plic,
    	                "nr_colet" => $p->nr_colet,
    	                "greutate" => $p->greutate,
    	                "height" => $p->height,
    	                "width" => $p->width,
    	                "length" => $p->length,
    	                "plata_expeditii" => $p->plata_expeditii,
    	                "valoare_ramburs" => $p->valoare_ramburs,
    	                "restituire" => $p->restituire,
    	                "plata_ramburs_la" => $p->plata_ramburs_la,
    	                "valoare" => $p->val_decl,
    	                "continut" => $p->continut,
    	                "observatii" => $p->observatii
	                );
	            }
	        }
	        */
	    }
	    
	    $this->response['err'] = FALSE;
	    $this->response['awb'] = $awb;
	    return json_encode($this->response);
	    
	}
	
	
	public function saveAwbNemo(){
	    
	    // validez prima data drepturile pe CRUD
	    DboAwb::strictFields(false);
	    if ($this->getPost("awb_id")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        //DboService_schimb::strictFields(false);
	        $pac = DboAwb::finder()->findByawb_id($this->getPost("awb_id"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboAwb();
	    }
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('service_type','envelope_nr','payer','cash_on_delivery_type','cash_on_delivery'));//
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    //$pac->$awb_id = $this->getPost('awb_id');
	    $pac->curier = 'NEMO';
	    $pac->tip_intern = 'S';//$this->getPost('tip_intern');
	    $pac->id_intern = $this->getPost('serviceid');
	    $pac->data_awb = date('Y-m-d H:i:s');
	    $pac->awb = $this->getPost('awb');
	    $pac->clientid = $this->getPost('clientid');
	    $pac->adresaid = $this->getPost('adresaid');
	    $pac->service_type = $this->getPost('service_type');
	    $pac->envelope_nr = $this->getPost('envelope_nr');
	    $pac->package_nr = $this->getPost('package_nr');
	    $pac->pallet_nr = $this->getPost('pallet_nr');
	    $pac->weight = $this->getPost('weight');
	    $pac->payer = $this->getPost('payer');
	    $pac->ramburs_type = $this->getPost('ramburs_type');
	    $pac->ramburs_val = $this->getPost('ramburs_val');
	    $pac->mentiuni = $this->getPost('mentiuni');
	    $pac->retur_documente = $this->getPost('retur_documente');
	    $pac->observatii = $this->getPost('observatii');
	    $pac->isActive = 1;
	    $pac->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['awb_id'] = $pac->awb_id;
	    $this->response['awb'] = $pac->awb;
	    return json_encode($this->response);
	    
	}
	
	function getPost ($p){
	    $newP = $p;
	    $post = parent::getPost($newP);
	    //$post = htmlentities(strip_tags($post));
	    
	    //if (get_magic_quotes_runtime()) {
	        $post = stripslashes_deep($post);
	    //}
	    
	    $post = htmlspecialchars_deep($post);
	    //$post = stripslashes_deep($post);
	    return $post;
	}	
	
	function getPost2 ($p){ //prodent corect diacritice
		$newP = $p;
		$post = parent::getPost($newP);
		$post = stripslashes_deep($post);
		$post = htmlspecialchars_deep($post);
		return $post;
	}
	
	
	function stripslashes_r($array) {
	  foreach ($array as $key => $value) {
	    $array[$key] = is_array($value) ?
	      stripcslashes_r($value) :
	      stripcslashes($value);
	  }
	  return $array;
	}
	
	function getPost1 ($p){
		$newP = $p;
		$post = parent::getPost($newP);
		//$post = stripslashes_deep($post);
		//$post = htmlspecialchars_deep($post);
		if (get_magic_quotes_runtime()) {
			$post = $this->stripslashes_r($post);
		}		
		return $post;
	}
	
	function stripDoc ($content) {
		$value = $content;
		if ( get_magic_quotes_gpc() )	{
			$value = htmlspecialchars( stripslashes((string)$value) );
		}
		else	{
			$value = htmlspecialchars( (string)$value );
		}		
		return stripslashes ($value);
	}
	
	protected function updateCurs(){
	    
	    $ErrFields = array();	    
	    
	    $this->valid->filled_out(array('curs_euro','curs_dolar'));//
	    if(!$this->valid->isValid())	{
	        $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	        $err_msg = "Va rugam completati informatiile obligatorii.";
	    }
	    
	    $this->valid->valid_number(array('curs_euro','curs_dolar'));
	    if(!$this->valid->isValid())	{
	        $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	        $err_msg = "Introduceti doar valori numerice.";
	    }
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    $euro = $this->getPost('curs_euro');
	    $dolar = $this->getPost('curs_dolar');
	    $datacurs = date("Y-m-d H:i:s");
	    
	    //echo $euro;

        $sql = sprintf("INSERT INTO curs (data_curs, euro, dolar) VALUES ('%s', '%s', '%s')", $datacurs, $euro, $dolar);
        $curs = DboCurs::finder()->findBySql($sql);

    	$gb = new RepGlobal();
    	$gb->CursEuro = $euro;
    	$gb->CursUSD = $dolar;
    	$gb->DataCurs = date("d.m.Y");
    	$gb->save();
    	
    	//print_r( $this->getRep('global') );
    	
    	$this->response['err'] = FALSE;
    	$this->response['message'] = "Inregistrare reusita !";
    	return json_encode($this->response);

	}
	
	/*
	public function getPostalCode($address)
	{
	    $addressEncoded = urlencode($address);
	    $url = "https://maps.googleapis.com/maps/api/geocode/json?address={$addressEncoded}&region=ro&key=AIzaSyCcsRnubFWtub-pz17_BsvvYohZk6U2fV0";
	    
	    $response = @file_get_contents($url);
	    if (!$response) {
	        return null;
	    }
	    
	    $data = json_decode($response, true);
	    if (!isset($data['status']) || $data['status'] !== 'OK') {
	        return null;
	    }
	    $lat = $data->results[0]->geometry->location->lat;
	    $long = $data->results[0]->geometry->location->lng;
	    //echo $lat;
	    //echo $long;
	    
	    //print_r($data);
	    $components = isset($data['results'][0]['address_components']) ? $data['results'][0]['address_components'] : [];
	    
	    foreach ($components as $component) {
	        if (in_array('postal_code', $component['types'])) {
	            return $component['long_name'];
	        }
	    }
	    
	    return null;
	}
	*/
	
	public function getLatLong($address) {
	    //$address = str_replace(' ', '+', $address);
	    //$address = str_replace(' ','', $address);
	    $address = urlencode($address);
	    //echo $address;
	    //$address = urlencode("Str. Mircea cel Batran, nr.45, Brasov,");
	    $url = 'https://maps.googleapis.com/maps/api/geocode/json?address='.$address.'&region=ro&key=AIzaSyCcsRnubFWtub-pz17_BsvvYohZk6U2fV0';
	    //echo $url;
	    //$url = "https://maps.googleapis.com/maps/api/geocode/json?address={$addressEncoded}&region=ro&key=AIzaSyCcsRnubFWtub-pz17_BsvvYohZk6U2fV0";
	    
	    $ch = curl_init();
	    curl_setopt($ch, CURLOPT_PORT , 443);
	    curl_setopt($ch, CURLOPT_URL, $url);
	    curl_setopt($ch, CURLOPT_TIMEOUT, 400);
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);//1
	    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);//
	    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	    
	    $geoloc = curl_exec($ch);
	    $json = json_decode($geoloc);
	    
	    $coord = "0,0";
	    $lat = 0;
	    $long = 0;
	    $cod_postal = '';
	    
	    //echo $json->results[0]->geometry->location->lat;
	    
	    if (count($json->results) > 0){
	        //if ($json->results[0]->status != 'ZERO_RESULTS')
	        $lat = $json->results[0]->geometry->location->lat;
	        $long = $json->results[0]->geometry->location->lng;
	        
	        //print_r($data);
	        $components = isset($json->results[0]->address_components) ? $json->results[0]->address_components : '';
	        
	        foreach ($components as $component) {
	            if (in_array('postal_code', $component->types)) {
	                $cod_postal = $component->long_name;
	            }
	        }
	    }
	    //echo $cod_postal;
	    $location = array(
	        'gps' => $lat . ',' . $long,
	        'codpost' => $cod_postal
	    );
	    return $location;
	}
		
}