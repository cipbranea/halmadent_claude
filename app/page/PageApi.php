<?php


/**
 * page patient. the main page
 */
class PageApi extends PageBase implements PageModel{
	
	
	public $pname = 'api';	
	public $permName = 'Api';
	protected $db;
	

	public function getCss(){
		return array();
	}
	

	public function getJs(){
		return array();
	}
	
	
	function render ( $registry ){
		//parent::render($registry);
		//$this->pageData();
		//parent::displayPage();
	    $this->initDb();
	    $this->response();
	}
	
	
	/**
	 * Data for this page !
	 **/
	public function pageData(){
		//parent::pageData();	
		//$this->securityRedirect('login');
	}
	
	
	protected function getApi(){
 		echo "api";
	}
	
	public function response(){
	    
	    // Allow from any origin
	    if (isset($_SERVER['HTTP_ORIGIN'])) {
	        //header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
	        header("Access-Control-Allow-Origin: *");
	        header('Access-Control-Allow-Credentials: true');
	        header('Access-Control-Max-Age: 0');    // cache for 1 day
	    }
	    // Access-Control headers are received during OPTIONS requests
	    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
	        
	        if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
	            header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
	            
	            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
	                header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
	    }
	    
	    //header("Access-Control-Allow-Origin: *");
	    header("Content-Type: application/json");
	    header("Expires: 0");
	    header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
	    header("Cache-Control: no-store, no-cache, must-revalidate");
	    //header("Cache-Control: post-check=0, pre-check=0", false);
	    header("Pragma: no-cache");
	    
	    echo json_encode($this->response);
	}
	
	protected function initDb() {
	    $action = $this->getPost('action');//$this->getPost('action');
	    
	    $this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	    if (!$this->db->connect_error) {
	        if ($action != ''){
	            switch (strtolower($action)){
	                case 'login':
	                    $this->login();
	                    break;
	                case 'patients':
	                    $angajatid = $this->getPost('angajatid');
	                    $this->getPatients($angajatid);
	                    break;
	                case 'search_miscare':
	                    $angajatid = $this->getPost('angajatid');
	                    $miscareid = $this->getPost('miscareid');
	                    $this->searchMiscare($angajatid, $miscareid);
	                    break;
	                case 'search_articol':
	                    //$angajatid = $this->getPost('angajatid');
	                    $search_type = $this->getPost('search_type');
	                    $search_key = $this->getPost('search_key');
	                    $this->searchArticol($search_type, $search_key);
	                    break;
	                case 'site_stock':
	                    //$search_type = $this->getPost('search_type');
	                    //$search_key = $this->getPost('search_key');
	                    //$this->searchArticol($search_type, $search_key);
	                    $this->getSiteStock();
	                    break;
	                    // --- NEW: endpoint pentru POST cURL cu CIF/telefon/nume ---
	                case 'receive_contact':
	                    $this->receiveContact($cif, $telefon, $nume);
	                    break;
	            }
	        }
	        else {
	            $this->response['error'] = 'No valid action provided.';
	        }
	    }
	    else {$this->response['error'] = 'Connection error';}
	}
	
	
	protected function login(){
	    
	    $pass = $this->getPost('password');
	    $email = $this->getPost('email');
	    
	    $salt = md5($pass);
	    $pass = crypt($pass, '$2a$07$' . $salt . '$');
	    
	    $sql = sprintf("SELECT * FROM angajati WHERE isActive = 1 AND email = '%s' AND parola = '%s' LIMIT 1 ", $email, $pass);
	    $result = $this->db->query($sql);
	    $row = $result->fetch_object();
	    
	    if (isset($row->angajatid)){
	        $this->response['error'] = false;
	        $this->response['angajatid'] = $row->angajatid;
	    }
	    else{
	        //echo "error";
	        $this->response['error'] = true;
	    }
	}
	
	
	
	protected function getPatients($angajatid){
	    
	    $sql = sprintf("SELECT acces FROM users WHERE isActive = 1 AND angajatid = '%s'", $angajatid);
	    $result = $this->db->query($sql);
	    if($result){
	        $row = $result->fetch_object();
	        $acces = $row->acces;
	    }
	    
	    /*
	     if ($acces == 2){
	     $sql = "SELECT p.*, s.*, DATE_FORMAT(MAX(s.study_date),'%d.%m.%Y') AS last_date FROM pacienti p, study s
	     WHERE p.pacientid = s.study_pacientid AND s.study_angajatid = '".$angajatid."' GROUP BY s.study_pacientid
	     ORDER BY nume ASC";
	     
	     $sql = "SELECT p.*, s.*, DATE_FORMAT(MAX(i.image_date),'%d.%m.%Y') AS last_date
	     FROM pacienti p, images i LEFT JOIN user_study s ON i.imageid = s.imageid
	     WHERE s.angajatid = '".$angajatid."' AND i.pacientid = p.pacientid GROUP BY p.pacientid
	     ORDER BY nume ASC";
	     }
	     else {
	     $sql = "SELECT p.*, s.*, DATE_FORMAT(MAX(s.study_date),'%d.%m.%Y') AS last_date FROM pacienti p, study s
	     WHERE p.pacientid = s.study_pacientid GROUP BY s.study_pacientid ORDER BY nume ASC";
	     }
	     */
	    
	    
	    if ($acces == 2){
	        $sql = "SELECT p.*, s.*, DATE_FORMAT(MAX(i.image_date),'%d.%m.%Y') AS last_date
				FROM pacienti p, images i LEFT JOIN user_study s ON i.imageid = s.imageid
				WHERE s.angajatid = '".$angajatid."' AND i.pacientid = p.pacientid GROUP BY p.pacientid
				ORDER BY MAX(i.image_date) DESC limit 100";
	    }
	    else {
	        $sql = "SELECT p.*, i.*, DATE_FORMAT(MAX(i.image_date),'%d.%m.%Y') AS last_date FROM pacienti p, images i
					WHERE p.pacientid = i.pacientid GROUP BY i.pacientid ORDER BY MAX(i.image_date) DESC limit 100";
	    }
	    
	    $patients = array();
	    
	    $result = $this->db->query($sql);
	    if($result){
	        while ($row = $result->fetch_object()){
	            $dbs[] = $row;
	            $patients[] = array(
	                'patientName' => $row->nume . " " . $row->prenume,
	                'id' => $row->id,
	                'patientId' => $row->pacientid,
	                'studyDate' => $row->last_date,
	                'studyId' => $row->study_uid
	            );
	        }
	        $this->response['error'] = false;
	        $this->response['patients'] = $patients;
	    }
	}
	
	
	protected function searchMiscare($angajatid, $miscareid){
	    /*
	    $sql = sprintf("SELECT acces FROM users WHERE isActive = 1 AND angajatid = '%s'", $angajatid);
	    $result = $this->db->query($sql);
	    if($result){
	        $row = $result->fetch_object();
	        $acces = $row->acces;
	    }
        */
        $sql = "SELECT * FROM miscari WHERE miscari_id = '".$miscareid."' AND isActive = 1";   
	    $miscari = array();	    
	    
	    $result = $this->db->query($sql);
	    if($result){
	        while ($row = $result->fetch_object()){
	            $dbs[] = $row;
	            $miscari[] = array(
	                'miscari_id' => $row->miscari_id,
	                'tip' => $row->tip,
	                'tip_id' => $row->tip_id
	            );
	        }	       
	        $this->response['error'] = false;
	        $this->response['miscari'] = $miscari;
	    }
	    else{
	        $this->response['error'] = true;
	        $this->response['msg'] = "Nu am gasit miscarea cu acest ID";
	    }	    
	}
	
	
	protected function searchArticol($search_type, $search_key){
	    
	    if($search_type == "barcode"){
	    //if (strlen($search_key) == 13 && substr($search_key, 0, 4) == '5940') {
	        $search_key = substr($search_key, 4, 8); 
	        $search_key = ltrim( $search_key, "0");
	    }

	    DboArticole::strictFields(true);

        $sql = "SELECT a.articolid AS id, a.denumire AS value, a.pret, a.isActive, a.pretEuro, a.um, a.garantie,
                    a.ext_articolid, a.furnizorid, '' AS listaid, a.cod_ext,
                    COALESCE(SUM(v.cant) + COALESCE(a.dif,0) - COALESCE(rez.rezervat,0), 0) AS stoc
                    FROM articole a
                    LEFT JOIN v_stocuri v ON a.articolid = v.articolid
                    LEFT JOIN v_rezervari rez ON a.articolid = rez.articolid
                WHERE a.articolid = '".$search_key."' AND a.isActive = 1 GROUP BY a.articolid ORDER BY a.ext_articolid DESC, value ASC";

	    
	    
	    $art = DboArticole::finder()->findAllBySql($sql);
	    
	    //echo $sql;
	    
	    $articol = array();
	    if(count($art) > 0){
	        foreach($art as $p){
	            //echo $p->stoc . "*" . $p->id . "*";
	            $articol[] = array (
	                'id' => $p->id,
	                'value' => htmlspecialchars_decode($p->value),
	                'pret' => $p->pret,
	                'pretEuro' => $p->pretEuro,
	                'stoc' => ($p->stoc < 0 ) ? 0 : number_format($p->stoc, 2),
	                'ext_articolid' => $p->ext_articolid,
	                'cod_ext' => strtoupper($p->cod_ext),
	            );
	        }
	        
	        $depozit = $this->searchDepozit($p->id);
	        
	        $this->response['error'] = false;
	        $this->response['articol'] = $articol;
	        $this->response['depozit'] = $depozit;
	    }
	    else{
	        $this->response['error'] = true;
	        $this->response['msg'] = "Nu am gasit articol cu acest cod";
	    }	    
	}
	
	
	protected function getSiteStock(){
	    DboArticole::strictFields(true);	    
	    $sql = "SELECT a.cod_ext AS sku, COALESCE(SUM(v.cant) + COALESCE(a.dif,0) - COALESCE(rez.rezervat,0), 0) AS stoc
                    FROM articole a
                    LEFT JOIN v_stocuri v ON a.articolid = v.articolid
                    LEFT JOIN v_rezervari rez ON a.articolid = rez.articolid
                WHERE a.catID = '124' AND a.isActive = 1 GROUP BY a.articolid";  	    
	    $art = DboArticole::finder()->findAllBySql($sql);
	    
	    //echo $sql;
	    
	    $articol = array();
	    if(count($art) > 0){
	        foreach($art as $p){
	            $articol[] = array (
	                'stoc' => number_format($p->stoc, 2),//($p->stoc < 0 ) ? 0 : number_format($p->stoc, 2),
	                'cod_ext' => strtoupper($p->sku),
	            );
	        }	        
	        $this->response['error'] = false;
	        $this->response['date'] = $art;
	    }
	    else{
	        $this->response['error'] = true;
	        $this->response['msg'] = "Eroare";
	    }
	    return json_encode($this->response);
	}
	
	
	protected function searchDepozit($articolid){
	   
	    DboArticole::strictFields(true);
	    
	    $sql = 'SELECT IFNULL(CONCAT((SELECT catName from category_value where a.parent = catID), "/", a.catName), a.catName) AS denumire, a.catID, a.parent
				FROM category_value a, category b
				WHERE b.categoryID = a.categoryID AND b.categoryName = "depozite" AND a.isActive = 1
				ORDER BY catID ASC';
	    //echo $sql;
	    $an = DboArticole::finder()->findAllBySql($sql);
	    
	    if (count(array($an)) > 0) {
	        for($i=0; $i<count($an); $i++){
	            $depozit_name[$an[$i]->catID] = $an[$i]->denumire;
	        }
	    }
	    
	    //print_r($depozit_name);
	    
	    
	    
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
                    WHERE articolid = '".$articolid."' GROUP BY articolid, depozit";
	    
	    //echo $sql;
	    DboMiscari::strictFields(true);
	    $fp = DboMiscari::finder()->findAllBySql($sql);
	    $data = array();
	    
	    
	    if (count($fp) > 0) {
	        foreach ($fp as $p) {
	            //$nume = (strtr($p->depozit, $depozit) != '0') ? strtr($p->depozit, $depozit) : '';
	            $nume = (strtr($p->depozit, $depozit_name) != '0') ? strtr($p->depozit, $depozit_name) : '';
	            //$nume = ($p->depozit != 0) ? $p->nume_depozit : '';

	            $data[$p->depozit] = $nume;

	        }
	        
	    }
	    
	    if($articolid == ''){
	        $data = array();//$depozit;
	    }
	    
	    return $data;
	}
	
	
		
	protected function getUserData($angajatid){
	    
	    $sql = sprintf("SELECT * FROM users WHERE angajatid = '%s'", $angajatid);
	    $result = $this->db->query($sql);
	    if($result){
	        $row = $result->fetch_object();
	    }
	    
	    $this->response['error'] = false;
	    $this->response['date'] = $row;
	    
	}
	
	protected function editUser(){
	    
	    $angajatid = $this->getPost('angajatid');
	    $password = $this->getPost('password');
	    $c_password = $this->getPost('c_password');
	    $email = $this->getPost('email');
	    
	    if ($password != $c_password){
	        $this->response['error'] = true;
	        $this->response['message'] = 'Parola si confirmarea parolei nu coincid';
	        return json_encode($this->response);
	        exit();
	    }
	    
	    DboUsers::strictFields(false);
	    if ($angajatid) {
	        $a = DboUsers::finder()->findByangajatid($angajatid);
	    }else{
	        $a = new DboUsers();
	    }
	    
	    $salt = md5($password);
	    $pass = crypt($password, '$2a$07$' . $salt . '$');
	    
	    $a->email = $this->getPost('email');
	    if ($password != '') $a->parola = $pass;
	    //$a->parola = $pass;
	    $a->nume = $this->getPost('nume');
	    $a->cabinet = $this->getPost('cabinet');
	    $a->adresa = $this->getPost('adresa');
	    $a->oras = $this->getPost('oras');
	    $a->judet = $this->getPost('judet');
	    $a->telefonacasa = $this->getPost('telefonacasa');
	    $a->telefonservici = $this->getPost('telefonservici');
	    //$a->datanasterii = datefmt($datanasterii,"Y-m-d");
	    $a->sendEmail = $this->getPost('sendEmail');;
	    //$a->id = $this->getPost("id");
	    $a->save();
	    
	    
	    $this->response['error'] = false;
	    //$this->response['images'] = 'ceva';
	    //$this->response['total'] = number_format($total, 2, ',', ' ');
	    
	}
	
	
	// --- NEW: helper citire JSON body o singură dată ---
	protected function getJsonBody() {
	    if ($this->jsonBody !== null) return $this->jsonBody;
	    $raw = file_get_contents('php://input');
	    $data = json_decode($raw, true);
	    $this->jsonBody = (json_last_error() === JSON_ERROR_NONE && is_array($data)) ? $data : [];
	    return $this->jsonBody;
	}
	
	// --- NEW: citește o cheie din $_POST / JSON (prima care există) ---
	protected function getInputAny(array $keys, $default = '') {
	    // încearcă PageBase::getPost / $_POST
	    foreach ($keys as $k) {
	        $v = $this->getPost($k);
	        if ($v !== null && $v !== '') return trim($v);
	    }
	    // încearcă corpul JSON
	    $json = $this->getJsonBody();
	    foreach ($keys as $k) {
	        if (isset($json[$k]) && $json[$k] !== '') return trim($json[$k]);
	    }
	    return $default;
	}
	
	// --- NEW: handler pentru primirea datelor din cURL ---
	protected function receiveContact($cifRaw, $telefonRaw, $numeRaw) {
	    // normalizare
	    $nume = trim((string)$numeRaw);
	    
	    $cif = strtoupper(trim((string)$cifRaw));
	    // acceptă „RO12345678” sau doar cifre
	    if (strpos($cif, 'RO') === 0) $cif = substr($cif, 2);
	    $cifDigits = preg_replace('/\D+/', '', $cif);
	    
	    $telefon = trim((string)$telefonRaw);
	    $telefonDigits = preg_replace('/\D+/', '', $telefon);
	    // păstrează prefixul + dacă exista
	    if (strlen($telefon) > 0 && $telefon[0] === '+') {
	        $telefonDigits = '+' . $telefonDigits;
	    }
	    
	    // validare minimă
	    $missing = [];
	    if ($nume === '')        $missing[] = 'nume';
	    if ($cifDigits === '')   $missing[] = 'CIF';
	    if ($telefonDigits === '') $missing[] = 'telefon';
	    
	    if (!empty($missing)) {
	        $this->response = [
	            'error' => true,
	            'message' => 'Câmpuri lipsă: ' . implode(', ', $missing),
	            'received' => [
	                'CIF' => $cifRaw,
	                'telefon' => $telefonRaw,
	                'nume' => $numeRaw
	            ]
	        ];
	        return;
	    }
	    
	    // aici poți salva în DB dacă dorești (ex. tabel leads) — momentan doar returnăm
	    $this->response = [
	        'error' => false,
	        'data' => [
	            'nume' => $nume,
	            'CIF' => 'RO' . $cifDigits,
	            'CIF_digits' => $cifDigits,
	            'telefon' => $telefonDigits
	        ],
	        'message' => 'Date primite cu succes.'
	    ];
	}

	
}