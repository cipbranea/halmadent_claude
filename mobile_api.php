<?php
include_once 'config.php';
include_once 'functions.php';
$c = new ScheduleAPI();
$c->run();

class ScheduleAPI {
    
    private $db;
    private $response = ['error' => 1, 'msg' => 'No action performed'];
    
    function __construct() {}
    
    public function run() {
        $this->initDb();
        if ($this->db) {
            $this->db->close();
        }
        $this->response();
    }
    
    private function response() {
        // Allow from any origin
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 86400');    // cache for 1 day
        }
        
        // Access-Control headers for OPTIONS requests
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
                header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
                
                if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
                    header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
        }
        
        header("Content-Type: application/json");
        header("Expires: on, 01 Jan 1970 00:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        echo json_encode($this->response);
    }
    
    private function initDb() {
        // Initialize database connection first
        $this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->db->connect_error) {
            $this->response['error'] = true;
            $this->response['msg'] = 'Connection error: Unable to connect to database';
            return;
        }
        
        // Sanitize action parameter after DB connection is established
        $action = isset($_GET['action']) ? $this->db->real_escape_string(htmlspecialchars(trim($_GET['action']))) : '';
        
        if ($action != '') {
            switch (strtolower($action)) {
                case 'site_stock':
                    $this->getSiteStock();
                    break;
                case 'solicitare_service':
                    $this->solicitareService();
                    break;
                default:
                    $this->response['error'] = true;
                    $this->response['msg'] = 'No valid action provided.';
            }
        } else {
            $this->response['error'] = true;
            $this->response['msg'] = 'No valid action provided.';
        }
    }
    
    protected function getSiteStock() {
        DboArticole::strictFields(true);
        $sql = "SELECT a.cod_ext AS sku, COALESCE(SUM(v.cant) + COALESCE(a.dif,0) - COALESCE(rez.rezervat,0), 0) AS stoc
                    FROM articole a
                    LEFT JOIN v_stocuri v ON a.articolid = v.articolid
                    LEFT JOIN v_rezervari rez ON a.articolid = rez.articolid
                WHERE a.catID = '124' AND a.isActive = 1 GROUP BY a.articolid";
        $art = DboArticole::finder()->findAllBySql($sql);
        
        $articol = array();
        if (count($art) > 0) {
            foreach ($art as $p) {
                $articol[] = array(
                    'stoc' => number_format($p->stoc, 2),
                    'cod_ext' => strtoupper($p->sku),
                );
            }
            $this->response['error'] = false;
            $this->response['date'] = $articol;
        } else {
            $this->response['error'] = true;
            $this->response['msg'] = "No data found";
        }
        return json_encode($this->response);
    }
    
    
    
    protected function solicitareService() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->response['error'] = 1;
            $this->response['msg'] = 'POST method required';
            return;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if(!isset($input['key']) || $input['key'] != '5tDntiQ1dMV1knXfgUo7LZRL4vPbKtc61VSAnDh0EAiuNwABo4hAHCMnGjjHYPfsOpcJnU5MBdIvCqbVlMRQJ6WGyguf4cKMaIkxNyABX374bVC2ArjEm2V4CG43KqCA'){
            $this->response['error'] = 1;
            $this->response['msg'] = 'Lipsa API key sau API key eronat';
            return;
        }
        
        if (!isset($input['cif']) || !isset($input['solicitant']) || !isset($input['telefon'])) {
            $this->response['error'] = 1;
            $this->response['msg'] = 'Missing required fields: cif, solicitant, or telefon';
            return;
        }
        
        $cif = $this->db->real_escape_string(trim($input['cif']));
        $solicitant = $this->db->real_escape_string(trim($input['solicitant']));
        $telefon = $this->db->real_escape_string(trim($input['telefon']));
        $email = $this->db->real_escape_string(trim($input['email']));
        $adresa = $this->db->real_escape_string(trim($input['adresa']));
        $deranjament = $this->db->real_escape_string(trim($input['deranjament']));
        $serie = $this->db->real_escape_string(trim($input['serie']));
        $images = $this->db->real_escape_string(trim($input['images']));
        $clientid = 0;
        $adresaid = 0;
        
        if (empty($cif) || empty($solicitant) || empty($telefon)) {
            $this->response['error'] = 1;
            $this->response['msg'] = 'All fields must be non-empty';
            return;
        }
        
        DboComenzi::strictFields(true);
        $sql = "SELECT c.clientid, c.nume, a.adresa1, a.adresaid
                FROM clienti c
                LEFT JOIN adrese a ON c.clientid = a.clientid AND a.isClient = 1 AND a.sediu = 1
                WHERE REGEXP_REPLACE(UPPER(c.cif), '[^0-9]', '') = REGEXP_REPLACE(UPPER('".$cif."'), '[^0-9]', '') LIMIT 1";
        $art = DboComenzi::finder()->findBySql($sql);
        if(count($art) > 0){
            $clientid = $art->clientid;
            $adresaid = $art->adresaid;
        }
        //print_r($art);
        $sol_online = "CIF: ".$cif.", Adresa: ".$adresa.", Email: ".$email.", Serie echipament: ".$serie;
        
        /*
        $sql = "INSERT INTO solicitari (clientid, adresaid, deranjament, solicitant, tel_solicitant, sol_online, solData, status) VALUES 
                ('".$clientid."', '".$adresaid."', '".$deranjament."', '".$solicitant."', '".$telefon."', '".htmlspecialchars_deep($sol_online)."', '".date('Y-m-d H:i')."', 0)";
        DboSolicitari::strictFields(false);
        $pac = DboSolicitari::finder()->findBySQL($sql);
        */        
        
        DboSolicitari::strictFields(false);
        $sol = new DboSolicitari;   
    
        $sol->clientid = $clientid;
        $sol->adresaid = $adresaid;
        $sol->deranjament = $deranjament;
        $sol->solicitant = $solicitant;
        $sol->tel_solicitant = $telefon;
        $sol->sol_online = htmlspecialchars_deep($sol_online);
        $sol->solData = date('Y-m-d H:i');
        $sol->status = 0;
        $sol->istoric = date('Y-m-d H:i') . "- adaugat: online; ";
        $sol->save();
        
        
        $this->response['error'] = 0;
        $this->response['msg'] = 'Solicitare salvata';
        
        //adaug si imaginile daca exista
        if($images != ''){
            $image_list = explode(";", $images);
            DboImage::strictFields(false);
            foreach($image_list as $img){
                $i = new DboImage;  
                $i->type = 'solicitare';
                $i->clientid = $clientid;
                $i->lucrareid = $sol->solicitareid;
                $i->image_date = date('Y-m-d');
                $i->image_tags = 'initial';
                $i->image_name = 'Google Drive';
                $i->image_type = 'Google Drive';
                $i->image_path = $img;
                $i->image_thumb = $img;
                $i->save();
            }
        }
        
        
        //trimit sms medicului solicitant
        $tools = new Tools();         
        $data = array (
            'Solicitareid' => $sol->solicitareid,
            'Telefon' => '0722322370',//$telefon,
            'Template' => 'sms_preluare_solicitare_online_medic'
        );
        $send = $tools->sendSMS($data);      
        
        //trimit SMS Georgianei
        $data = array (
            'Solicitareid' => $sol->solicitareid,
            'Telefon' => '0722322370',//'0722332323',
            'Body' => 'Ai primit o solicitare de interventie inregistrata in OnService cu #' . $sol->solicitareid . '. Aloca cu prioritate un coleg prezent in Service.'
        );
        $send = $tools->sendSMS($data);      
        
        //print_r($send);
        
    }
}
?>