<?php

/**
 * page setings. the main page
 */
class PageSettings extends PageBase implements PageModel{

	
	public $pname = 'settings';
	public $subpage;
	public $permName = 'PERM_SETTINGS';
	
	
	public function getCss(){
		return array(	
		    'assets/bootstrap-select/css/bootstrap-select',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname),
			//'skin/' . SKIN_NAME . '/css/flexigrid',
			//'js/framework/jquery.ux/color-picker/jquery.miniColors',
		);
	}

	public function getJs(){				
		return array(
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			//'js/framework/jquery.ux/flexigrid/js/flexigrid',
			//'js/framework/jquery.ux/color-picker/jquery.miniColors',	
			//'assets/ckeditor/ckeditor',	
			//'assets/ckeditor/adapters/jquery',
		    'assets/bootstrap-select/js/bootstrap-select',
			'assets/tinymce/js/tinymce/jquery.tinymce.min',
			'assets/tinymce/js/tinymce/tinymce.min'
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
	
	public function pageData_to_check(){
		parent::pageData();
		$this->securityRedirect('login');
		
		$s = $this->registry->get("segments");
		$seg = explode('.', $s[1]);
		$this->subpage = $seg[0];

		$c = count($s);

		//dau acces pe setari utilizatori
		if($this->subpage != 'utilizatori'){
			$this->PageAccess();
		}
		
		$get_value = decrypt( $s[$c-1] );
		if ( is_numeric($get_value) ){
			$contractid = $get_value;
		}
		//echo $contractid;
		// merge un case dupa $s[$c-2] (tipul variabilei), eventual o validare dupa count($s)
		$data = array();
		$index = array();
	}

	

	
	/*
	 * 
	 *  Info companie
	 */
	protected function EditFirma(){
		
		$this->valid->filled_out(array('numefirma','cf','reg','adresa','localitate','judet','cont','banca','contact'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		$fields = array ('numefirma','cf','reg','adresa','localitate','judet','cont','banca','telefon','fax','email','www','contact');
 		$val = array();
		foreach ($fields as $field)	{
	    	$f_val = array($field => $this->getPost($field));	    	
	    	$val = $val + $f_val;
		}
		
		DboSetari::strictFields(false);
		$a = DboSetari::finder()->findByset_name('company');

		if (!$a) $a = new DboSetari();

		$a->set_option = json_encode($val);
		$a->set_name = 'company';
		$a->save();
		
		$gb = new RepGlobal();
		$gb->DateFirma = $val;
		$gb->save();
		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	/*
	 * 
	 * END INFO COMPANIE
	 */
	
	
	/*
	 * 
	 *  EMAIL SETTINGS
	 */
	protected function EditEmail(){
		
		$this->valid->filled_out(array('from','fromname','host','user','password','port'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		$fields = array ('from','fromname','host','user','password','port');
 		$val = array();
		foreach ($fields as $field)	{
	    	$f_val = array($field => $this->getPost($field));	    	
	    	$val = $val + $f_val;
		}
		//print_r($val);
		
		DboSetari::strictFields(false);
		$a = DboSetari::finder()->findByset_name('email');

		if (!$a) $a = new DboSetari();

		$a->set_option = json_encode($val);
		$a->set_name = 'email';
		$a->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	
	
	protected function SendEmail(){
		
		$t = new Tools();
		$data = array('App' => APP_NAME);
		$mail = $t->sendEmail($this->getPost('test_email'), 'Test trimitere emailuri', '', $template='test_smtp', APP_NAME, '', $data);
		
		if ($mail) {
				$this->response['err'] = TRUE;
				$this->response['msg'] = "Emailul a fost trimis.";
				return json_encode($this->response);
		}
		else {
			$this->response['err'] = TRUE;
			$this->response['msg'] = "A aparut o eroare la trimiterea emailului.";
			return json_encode($this->response);
		}
	}
	
	/*
	 * 
	 * END EMAIL
	 */


	/*
	 * Programari :: START
	 *
	 */

	protected function ScheduleLegend(){
		$denumire = $this->getPost("denumire");
		$color = $this->getPost("color");
		$color_font = $this->getPost("color_font");
		$val = array();
		$i = 0;

		for($c = 0; $c < sizeof($denumire); $c++) {
			if ($denumire[$c])	{
        		$val1 = array('id' => $c+1, 'denumire' => $denumire[$c], 'color' => $color[$c], 'color_font' => $color_font[$c]);
        		array_push($val, $val1);
			}
    	}
    	
		DboSetari::strictFields(false);
			$a = DboSetari::finder()->findByset_name("event_legend");
			if (!$a) $a = new DboSetari();
			$a->set_name = "event_legend";
			$a->set_option = json_encode($val);
			$a->save();

		return json_encode($this->response);
	}

	/**
	 * Programari :: END
	 *
	 */
	
	
	/** START DEPOZITE **/
	protected function getDepoziteList(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		DboCategory_value::strictFields(true);
		$select = "SELECT COUNT(a.catID) AS total FROM category_value a, category b WHERE b.categoryID = a.categoryID AND b.categoryName = 'depozite' AND a.isActive = 1";
		$fp = DboCategory_value::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		//$select = "SELECT angajatid, nume FROM angajati WHERE isActive=1";
		$select = "SELECT a.*, b.*, c.nume AS gestionar, (SELECT catName FROM category_value WHERE catID = a.parent) AS parentName 
                   FROM category_value a 
                   LEFT JOIN category b ON b.categoryID = a.categoryID
                   LEFT JOIN angajati c ON a.obs = c.angajatid
                   WHERE b.categoryName = 'depozite' AND a.isActive = 1";	
		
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
		
			$fp = DboArticole::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
		
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
		
		$fp = DboArticole::finder()->findAllBySql($sql);
		$data = array();
	
		$fp = DboCategory_value::finder()->findAllBySql($select);
		$data = array();
	
		if( count($fp) > 0 ){
			foreach($fp as $p){
				$data[] = array (
						'catID' => $p->catID,
						'catName' => $p->catName,
						'parent' => $p->parent,
						'parentName' => $p->parentName,
				        'obs' => $p->obs,
				        'gestionar' => $p->gestionar
				);
			}
		};
	
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsTotal;
		$this->response['data'] = $data;
		return json_encode($this->response);
	
	}
	
	protected function editDepozite(){
		$catID = $this->getPost("catID");
	
		$this->valid->filled_out(array('catName'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
	
		DboCategory_value::strictFields(false);
	
		if ($catID) {
			$a = DboCategory_value::finder()->findBycatID($catID);
		}
		else {
			$a = new DboCategory_value();
		}
	
		$cat = DboCategory_value::finder()->findBySQL("SELECT categoryID FROM category WHERE categoryName = 'depozite'");
	
		$a->categoryID = $cat->categoryID;
		$a->catName = $this->getPost("catName");
		$a->parent = $this->getPost("parent");
		$a->obs = $this->getPost("angajatid");
		$a->save();
		
		$home = new PageHome();
		$dep = $home->getDepozite();		
		
		$this->response['err'] = FALSE;
		$this->response['catID'] = $a->catID;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	
	protected function deleteDepozite(){
		$catID = $this->getPost("catID");
		DboCategory_value::strictFields(false);
		$a = DboCategory_value::finder()->findBycatID($catID);
		$a->isActive = 0;
		$a->save();
		
		$home = new PageHome();
		$dep = $home->getDepozite();	
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	/* END DEPOZITE */
	
	/*  START Meserii */
	protected function loadMeserii() {
		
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
		

		DboCategory_value::strictFields(false);
		$sql = "SELECT a.catID, a.catName FROM category_value a, category b WHERE b.categoryID = a.categoryID AND b.categoryName = 'meserii' AND a.isActive = 1"; 
		$p = DboCategory_value::finder()->findAllBySql($sql);
		$count = count($p);

		if( $count > 0 ) {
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
								'catID' => $p[$i]->catID,
								'catName' => $p[$i]->catName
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
	
	
	protected function editMeserii(){
		$catID = $this->getPost("catID");

		$this->valid->filled_out(array('catName'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}

		DboCategory_value::strictFields(false);
		
		if ($catID) {
			$a = DboCategory_value::finder()->findBycatID($catID);
		}
		else {
			$a = new DboCategory_value();
		}
		
		$cat = DboCategory_value::finder()->findBySQL("SELECT categoryID FROM category WHERE categoryName = 'meserii'");
		
			$a->categoryID = $cat->categoryID;
			$a->catName = $this->getPost("catName");
			$a->save();			

		$this->response['err'] = FALSE;
		$this->response['catID'] = $a->catID;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	
	protected function deleteMeserii(){
		$catID = $this->getPost("catID");		
		DboCategory_value::strictFields(false);
			$a = DboCategory_value::finder()->findBycatID($catID);
			$a->isActive = 0;
			$a->save();

		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	/*  END MESERII */
	
	
	
	
	/*  START CONTRACTE */
	protected function loadContracte() {
		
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
		

		DboCategory_value::strictFields(false);
		$sql = "SELECT a.catID, a.catName, a.obs FROM category_value a, category b WHERE b.categoryID = a.categoryID AND b.categoryName = 'contracte' AND a.isActive = 1"; 
		$p = DboCategory_value::finder()->findAllBySql($sql);
		$count = count($p);

		if( $count > 0 ) {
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
								'catID' => $p[$i]->catID,
								'catName' => $p[$i]->catName,
								'igp' => $p[$i]->obs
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
	
	
	protected function editContracte(){
		$catID = $this->getPost("catID");
		$igp = ($this->getPost("igp"))	?	1 : 0; 
		
		$this->valid->filled_out(array('catName'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}

		DboCategory_value::strictFields(false);
		
		if ($catID) {
			$a = DboCategory_value::finder()->findBycatID($catID);
		}
		else {
			$a = new DboCategory_value();
		}
		
		$cat = DboCategory_value::finder()->findBySQL("SELECT categoryID FROM category WHERE categoryName = 'contracte'");
		
			$a->categoryID = $cat->categoryID;
			$a->catName = $this->getPost("catName");
			$a->obs = $igp;			
			$a->save();			

		$this->response['err'] = FALSE;
		$this->response['catID'] = $a->catID;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	
	protected function deleteContracte(){
		$catID = $this->getPost("catID");		
		DboCategory_value::strictFields(false);
			$a = DboCategory_value::finder()->findBycatID($catID);
			$a->isActive = 0;
			$a->save();

		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	/*  END CONTRACTE */
	
	
	
	
		
	/**
	 * GENERALE :: END
	 *
	 */




	/*
	 * SETARI UTILIZATORI
	 *
	 *
	 */
	protected function getUserDetail(){
		$angajatid = $this->getPost('angajatid');
		$angajatid = ($this->getPost('angajatid')) ? $this->getPost('angajatid') : $this->getRep('user','UserID');
	//	angajat info
		DboAngajati::strictFields(true);
		$sql = "SELECT *, DATE_FORMAT(datanasterii,'%d.%m.%Y') AS nascut FROM angajati WHERE angajatid = " . $angajatid;
		$ang = DboAngajati::finder()->findBySql($sql);
	//	permission

		DboPermission_user::strictFields(true);
		$sql = "select * from permission_user where UserID = {$angajatid}";
		$p = DboPermission_user::finder()->findAllBySql($sql);
		$this->response['permission'] = $p;
		$this->response['date'] = $ang;
		$this->response['err'] = FALSE;
		return json_encode($this->response);
	}

	
	protected function getUsersList(){
		
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$select = "SELECT COUNT(angajatid) AS total FROM angajati WHERE isActive = 1";
	
		DboAngajati::strictFields(true);
		$fp = DboAngajati::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select1 = "SELECT c.clientid AS clientid, c.nume AS nume, cif, tipclient, reprezentant, CONCAT(telefonM,' ',telefonF) AS telefon, deplata, achitat, achitat - deplata AS sold,
					a.adresa1 AS adresa, a.localitate AS localitate
					FROM clienti c RIGHT JOIN adrese a ON c.clientid = a.clientid
					WHERE a.sediu = 1 AND c.isActive = 1";
		
		$sort = DboSetari::finder()->findByset_name('sort_angajati');
		$sort_ids = ( count($sort) > 0 ) ? stripslashes($sort->set_option) : '';
		
		$select = "SELECT angajatid, nume FROM angajati WHERE isActive=1 ORDER BY angajatid ASC";
		//if ($sort_ids <> '') $select .= "  ORDER BY FIELD(angajatid, " . rtrim($sort_ids, ",") . ")";
	
		
	
		$fp = DboAngajati::finder()->findAllBySql($select);
		$data = array();
	
		if( count($fp) > 0 ){
			foreach($fp as $p){
				$data[] = array (
						'angajatid' => $p->angajatid,
						'nume' => $p->nume
				);
			}
		};
		
		$a = DboSetari::finder()->findByset_name("agenda_angajati");
		$sched_angajatid = '';
		if (count($a) > 0) {
		    $sched_angajatid = $a->set_option;
		}

	
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsTotal;
		$this->response['data'] = $data;
		$this->response['sched_angajatid'] = $sched_angajatid;//explode(',', $sched_angajatid);
		return json_encode($this->response);
	
	}
	
	
	protected function EditUser(){
		$angajatid = $this->getPost("angajatid");
		$nume = $this->getPost("nume");
		$datanasterii = $this->getPost("datanasterii");
		
		$this->valid->filled_out(array('email','nume','acces'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		$this->valid->valid_email('email');
		if(!$this->valid->isValid()){		
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Email invalid. Va rugam corectati!";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		if($this->getPost("parola") != $this->getPost("c_parola")){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Parola si confirmarea parolei nu coincid.";
			$this->response['errFields'] = array('parola','c_parola');
			return json_encode($this->response);
		}
		
		DboAngajati::strictFields(false);

        if ($angajatid) {
			$a = DboAngajati::finder()->findByangajatid($angajatid);
		}else{
			$a = new DboAngajati();
		}
		
		$salt = md5($this->getPost("parola"));
		$pass = crypt($this->getPost("parola"), '$2a$07$' . $salt . '$');
	
		if ($this->getPost("parola")) $a->parola = $pass;
		$a->email = $this->getPost("email");
		$a->nume = $this->getPost("nume");
		//$a->grad = "medic";
		$a->acces = $this->getPost("acces");
		$a->cnp = $this->getPost("cnp");
		$a->licenta = $this->getPost("licenta");
		$a->adresa = $this->getPost("adresa");
		$a->oras = $this->getPost("oras");
		$a->judet = $this->getPost("judet");
		$a->telefonacasa = $this->getPost("telefonacasa");
		$a->telefonservici = $this->getPost("telefonservici");
		$a->datanasterii = datefmt($datanasterii,"Y-m-d");
		$a->meserie = $this->getPost("meserie");
		$a->comision = ($this->getPost("comision")) ? 1 : 0;
		$a->id = $this->getPost("id");
		$a->save();
		
		
		if ($this->getRep('user','UserID') == $angajatid) {
			$pr = new RepUser();		
			$pr->Name = $this->getPost("nume");
			$pr->Email = $this->getPost("email");
			$pr->Acces = $this->getPost("acces");
			$pr->save();
		}		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['angajatid'] = $a->angajatid;
		return json_encode($this->response);
	}	
		

	protected function DeleteUser(){
		$angajatid = $this->getPost("angajatid");

		DboAngajati::strictFields(false);
		$a = DboAngajati::finder()->findByangajatid($angajatid);
		$a->isActive = 0;
		$a->save();

		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	
	protected function EditUserPassword(){
		$angajatid = $this->getPost("angajatid_p");
		
		$this->valid->filled_out(array('angajatid_p'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Nici un utilizator selectat.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}		
		
		$this->valid->filled_out(array('parola','c_parola'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}		
		
		if($this->getPost("parola") != $this->getPost("c_parola")){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Parola si confirmare parola nu coincid!";
			$this->response['errFields'] = array('parola','c_parola');
			return json_encode($this->response);
		}
		
		$salt = md5($this->getPost("parola"));
		$pass = crypt($this->getPost("parola"), '$2a$07$' . $salt . '$');	
		
		DboAngajati::strictFields(false);
		$a = DboAngajati::finder()->findByangajatid($angajatid);
		$a->parola = $pass;
		$a->save();		
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}
	
	
	protected function savePermission(){
		$angajatid = $this->getPost('angajatid');
		$chk = $this->getPost('chk');
		
		$this->valid->filled_out(array('angajatid'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Nu ati selectat nici un utilizator.";
			//$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}		

		//DboPermission_user::strictFields(false);
		$all = DboPermission_user::finder()->findAllByUserID($angajatid);
		if(!empty($all)){
			foreach ($all as $a){
				$a->delete();
			}
		}
		$perms = array();	//	module : c r u d
		foreach ($chk as $perm){
			$permArr = explode("_", $perm);
			$perms[$permArr[0]][$permArr[1]] = 1;
		}
		
		foreach ($perms as $permId => $permData){
			$pu = new DboPermission_user();
			$pu->UserID = $angajatid;
			$pu->PermissionID = $permId;
			foreach ($permData as $k=>$v){
				$pu->$k = $v;
			}
			$pu->save();
		}
	
		//	permissions
		if ( $angajatid == $this->getRep('user','UserID') ){
			$all = DboPermission_user::finder()->findAllByUserID($angajatid);
			$pr = new RepUser();	
			$perms = array();
			$a = array('C', 'R', 'U', 'D');
			if(!empty($all)){
				foreach ($all as $prms){
					foreach ($a as $l){
						$perms[$prms->PermissionID][$l] = $prms->$l;
					}
				}
			}
			$pr->Permissions = $perms;
			$pr->save();
		}
		
		$this->response['msg'] = "Permisiunile au fost modificate!";
		$this->response['err'] = FALSE;
		return json_encode($this->response);
	}
	
	protected function sortUsersList() {
		$sorted = $this->getPost('sorted');		
		
		DboSetari::strictFields(false);
		$a = DboSetari::finder()->findByset_name("sort_angajati");
		if (count($a) > 0) {
			//$a->set_option = $sorted;
		}
		else {
			$a = new DboSetari();
			$a->set_name = "sort_angajati";
		}
		
		$a->set_option = $sorted;
		$a->save();

        $this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		return json_encode($this->response);
	}

	protected function EditUserSchedule() {
	       
	    $angajatid = implode(",",$this->getPost("sched_angajatid"));
	    //$angajatid = $this->getPost("sched_angajatid");
	    
	    DboSetari::strictFields(false);
	    $a = DboSetari::finder()->findByset_name("agenda_angajati");
	    if (count($a) > 0) {
	        //$a->set_option = $sorted;
	    }
	    else {
	        $a = new DboSetari();
	        $a->set_name = "agenda_angajati";
	    }
	    
	    $a->set_option = $angajatid;
	    $a->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    return json_encode($this->response);
	}
	
	/***
	 * 
	 * SERII DOCUMENTE
	 * 
	 * ***/
	
	
	protected function LoadSeriiGrid(){		
		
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
	
		DboSerii_doc::strictFields(true);
		//$sql = "SELECT s.stat_id FROM pacienti_stat s WHERE (s.stat_deplata - s.stat_achitat) != 0"; 
		$pTotal = DboSerii_doc::finder()->findAllByisActive(1);
		$count = count($pTotal);
		
		DboSerii_doc::strictFields(true);
		$sql = "SELECT * FROM serii_doc	WHERE isActive=1"; 
		$sql .= " $sort $limit";
		$p = DboSerii_doc::finder()->findAllBySql( $sql );
		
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

		if (count($p) > 0) {
		
			for($i=0; $i<count($p); $i++){	
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'serieid' => $p[$i]->serieid,
								'tip' => $p[$i]->tip,
								'an' => $p[$i]->an,
								'serie' => $p[$i]->serie,
								'start' => $p[$i]->start,
								'end' => $p[$i]->end,
								),
				);			
			}		
		}
		else {$rows = null;}		
		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;

		return json_encode($this->response);
	}
	
	
	protected function EditSerii(){
		$serieid = $this->getPost("serieid");
		$start = $this->getPost("start");
		$end = $this->getPost("end");
		
		$this->valid->filled_out(array('tip','start','end'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		$this->valid->valid_integer(array('an','start','end'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Introduceti doar cifre.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		if ($end && strval($end) <= strval($start)) {
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Numar sfarsit este mai mic decat numa inceput.";
			$this->response['errFields'] = array_unique(array('end'));
			return json_encode($this->response);
		}
		
		DboSerii_doc::strictFields(false);

        if ($serieid) {
			$a = DboSerii_doc::finder()->findByserieid($serieid);
		}else{
			$a = new DboSerii_doc();
		}
		
		//echo $_POST['serie'];
		$a->an = $this->getPost("an");
		$a->tip = $this->getPost("tip");
		$a->serie = $this->getPost("serie");
		$a->start = $this->getPost("start");
		$a->end = $this->getPost("end");
		$a->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['serieid'] = $a->serieid;
		return json_encode($this->response);
	}
	
	protected function DeleteSerii(){
		$serieid = $this->getPost("serieid");

		DboSerii_doc::strictFields(false);
		$a = DboSerii_doc::finder()->findByserieid($serieid);
		//$a = DboSerii_doc::finder()->findAll("serieid = '?'", $serieid);
		$a->isActive = 0;
		$a->save();

		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	
	
	
	protected function LoadGridDocumente(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		DboDocumente::strictFields(true);
		$select = "SELECT COUNT(docid) AS total FROM documente WHERE editabil = 1 AND isActive = 1";
			
		DboSolicitari::strictFields(true);
		$fp = DboSolicitari::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT * FROM documente WHERE editabil = 1 AND isActive = 1";
			
		$fp = DboDocumente::finder()->findAllBySql($select);
		$data = array();
	
		if( count($fp) > 0 ){
	
			foreach($fp as $p){
				$data[] = array (
					'docid' => $p->docid,
					'denumire' => $p->denumire,
					'tip' => $p->tip,
					'format' => $p->format,
				);
			}
		};
	
		$this->response['err'] = FALSE;
		$this->response['draw'] = intval($draw);
		$this->response['recordsTotal'] = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsTotal;
		$this->response['data'] = $data;
		return json_encode($this->response);
	}
	
	protected function LoadGridDocumente1(){		
		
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
		
		DboMateriale::strictFields(true);
		$sql = "SELECT * FROM documente WHERE editabil = 1 AND isActive = 1 " . $where;
		$pTotal = DboMateriale::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "SELECT * FROM documente WHERE editabil = 1 AND isActive = 1 " . $where;
		$sql .= " $sort $limit";
		$p = DboMateriale::finder()->findAllBySql($sql);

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
							'docid' => $p[$i]->docid,
							'denumire' => $p[$i]->denumire,
							'tip' => $p[$i]->tip,
							'format' => $p[$i]->format,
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
	
	
	protected function getDocument() {
		
		DboDocumente::strictFields(false);
		$doc = DboDocumente::finder(array('continut'))->findBydocid($this->getPost("docid"));
		
		$value = $doc->continut;
		if ( get_magic_quotes_gpc() )	{
			$value = htmlspecialchars( stripslashes((string)$value) );
		}
		else	{
			$value = htmlspecialchars( (string)$value );
		}
		
		if ($doc) {		
			$this->response['err'] = FALSE;
			$this->response['msg'] = "Operatiune reusita !";
			$this->response['continut'] = $this->stripDoc($doc->continut); ///stripslashes ($value);//$doc->continut;//$value;//htmlspecialchars($doc->continut);
			return json_encode($this->response);
			//return $this->response;
		}
		else {
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Eroare !";
			return json_encode($this->response);
		}
	}
	
	
	protected function saveDocument(){

		$this->valid->filled_out(array('denumire'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		//echo $this->getPost('continut');
		$value = parent::getPost('continut');
		if ( get_magic_quotes_gpc() )
			$value = htmlspecialchars( stripslashes((string)$value) );
		else
			$value = htmlspecialchars( (string)$value );
		
				
		DboDocumente::strictFields(false);
		$man = ($this->getPost("docid")) ? DboDocumente::finder()->findBydocid($this->getPost("docid")) : new DboDocumente();
		
		$man->denumire = $this->getPost('denumire');
		if ($this->getPost('tip')) $man->tip = $this->getPost('tip');
		$man->continut = $_POST['continut'];
		$man->format = $this->getPost('format');
		$man->editabil = 1;
		$man->save();

		$materialid = $man->docid;
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['docid'] = $man->docid;

		return json_encode($this->response);
	}
	
	
	protected function deleteDocument(){
		$docid = $this->getPost("docid");

		DboDocumente::strictFields(false);
		$a = DboDocumente::finder()->findBydocid($docid);
		$a->isActive = 0;
		$a->save();

		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	

}

