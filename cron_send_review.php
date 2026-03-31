<?php 

//include_once 'config_local.php';
include_once 'functions.php';
include_once 'lib/Tools.php';

$c = new Cron();
$c->run();


	
class Cron{	
	
	private $db;	
	private $tasks = array();	
	
	function __construct(){}	
	
	public function run(){
	    //$this->initDb();
	    
	    $date = date('Y-m-d');//'2018-11-21';		
	    $dayofweek = date('N', strtotime($date)); //1-monday, 7-sunday
	    
	    if ((int)$dayofweek < '6'){
	        //este zi a saptamanii
	        $date_ref = $date;	        
	        $this->SMS_review($date_ref);	        
	    }
	    else{
	        $date_ref = date('Y-m-d', strtotime($date . ' +1 Weekday'));	
	    }
	    
	    $dayofweek = date('N');
	    //echo $dayofweek;
	}
	
	
	private function initDb() {
	    $this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	    if ($this->db->connect_error) {
	        die('Connect Error (' . $this->db->connect_errno . ') ' . $this->db->connect_error);
	    }
	}
	
	public function SMS_review($date){

	    $tools = new Tools();
	    $date_start = date("Y-m-d", strtotime($date . '- 7 day'));
	    //trimit la lucrarile inchise acum 7 zile
	    //echo $date_start;
	    
	    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	    if (!$mysqli->connect_error){        	        

    	    //pentru instalari din comenzi	    	    
    	    $sql = "SELECT a.telefon AS telefon, c.tehn_s_id AS angajatid 
                    FROM comenzi c
            	    LEFT JOIN adrese a ON c.adresaid = a.adresaid
            	    WHERE c.tip = 'CI' AND c.isActive = 1 AND c.tehn_s_tip = 1 
            	    AND c.tehn_s_id IN(17,88,89,95,97,102,105,131,132,136,138)
            	    AND DATE_FORMAT(c.finalizat,'%Y-%m-%d') = '" . $date_start . "'";
    	        	    
    	    $results = $mysqli->query($sql);

    	    $comenzi = array();
    	    if($results){
    	        while ($row = $results->fetch_object()){
    	            $comenzi[] = $row;
    	        };
    	        $results->close();
    	    }    	    
    	    $this->tasks = array_merge($this->tasks, $comenzi);
    	    
    	    //pentru solicitari service
    	    $sql = "SELECT s.tel_solicitant AS telefon, SUBSTRING_INDEX(s.angajatOut, ',', 1) AS angajatid 
                    FROM solicitari s
                    WHERE s.isActive = 1 AND s.angajatOut IN(17,88,89,95,97,102,105,131,132,136,138)
                    AND DATE_FORMAT(s.finalizat,'%Y-%m-%d') = '" . $date_start . "'" ;	    
    	    $results = $mysqli->query($sql);
    	    //echo $sql;
    	    $solicitari = array();
    	    if($results){
    	        while ($row = $results->fetch_object()){
    	            $solicitari[] = $row;
    	        };
    	        $results->close();
    	    }
    	    // adun recall la alerte
    	    $this->tasks = array_merge($this->tasks, $solicitari);
    	    
    	    foreach($this->tasks as $p){
    	        $data = array (
    	            'Telefon' => $p->telefon,
    	            'Link' => " https://bit.ly/halmadent-" . $p->angajatid,
    	            'Template' => 'sms_review_tehnician'
    	        );
    	        $send = $tools->sendSMS($data);
    	        print_r($send);
    	    }
    	    //echo count($sp);
    	    //$recordsTotal = count((array)$sp1);
    	    
	    }
	}
	

}