<?php 

//include_once 'config.php';
//include_once 'functions.php';

include_once APP_PATH . 'lib/Tools.php' ;

$c = new Cron();
$c->run();
	

	
class Cron{
	
	
	private $db;
	
	
	private $tasks = array();
	
	
	function __construct(){}
	
	
	public function run(){
		$this->initDb();
		$this->setTask();
		$this->runTask();
		$this->db->close();
	}	
	
	
	
	private function setTask() {
		
		$sql = "SELECT * FROM db_config";
		$result = $this->db->query($sql);
		$dbs = array();
		if($result){
			while ($row = $result->fetch_object()){
				$dbs[] = $row;
			}
			$result->close();
		}
		
		$fake_date =  '2012-07-15 13:50:00';//date("Y-m-d H:i:00");//
		$t = array();
		$b = array();
		foreach($dbs as $c){
			$mysqli = new mysqli($c->Host, $c->User, $c->Password, $c->Dbname);
			if (!$mysqli->connect_error){
				$sql = "SELECT 			
							'alert' as tip,				
		 					a.alertid, a.alert_type AS alert_type, a.alert_interval, a.alert_value, a.alert_date, a.alert_status,
							e.eventid, e.eventUser, e.eventPatient, e.eventObs, e.eventType, e.isActive, DATE_FORMAT(e.eventStart,'%d.%m.%Y') AS Data, DATE_FORMAT(e.eventStart,'%H:%i') AS Ora,
							p.nume, p.prenume, p.email AS email, p.telservici AS telefon, ang.nume as angajatNume, ang.email as angajatEmail,
							(SELECT numefirma FROM firme WHERE self = 1) AS cabinet
						FROM alerts a 
							LEFT JOIN events e ON e.eventId = a.eventid
							LEFT JOIN pacienti p ON p.pacientid = e.eventPatient
							LEFT JOIN angajati ang ON ang.angajatid = e.eventUser 
						WHERE a.alert_date LIKE '{$fake_date}'
						ORDER BY e.eventId DESC ";				
				$result = $mysqli->query($sql);
				
				if($result){
		     		while ($row = $result->fetch_object()){
		     			$t[] = $row; 
		    		}
		    		//$this->tasks = $t;    
				    $result->close();
				}
				
				//pentru aniversari, se trimite email la ora fixa, ex. 4.00 AM
				if (date("H") == "15"){
					$birth = date('m-d');
					$sql = "SELECT 
							'birthday' AS tip,
							nume, prenume, email, telservici AS telefon, (SELECT numefirma FROM firme WHERE self = 1) AS cabinet
							FROM pacienti WHERE DATE_FORMAT(datan,'%m-%d') = '{$birth}'";
					$results = $mysqli->query($sql);
				}
				
				if($results){
		     		while ($row = $results->fetch_object()){
		     			$b[] = $row;
		    		};
				    $results->close();
				}
				$this->tasks = array_merge($t,$b);
			}
		}
	}
	
	
	private function runTask(){
		if(empty($this->tasks)){
			die("no alerts to run. yet!");
		}
		$this->sendAlert();
	}
	
	
	private function sendAlert(){
		if(empty($this->tasks)){
			echo "no task to run... yet.";
		}else{
			$t = new Tools();
			foreach ($this->tasks as $task){
				/*
				 * fields in task:
				 * 	a.alertid, alert_type, a.alert_interval, a.alert_value, a.alert_date, a.alert_status,
							e.eventid, e.eventUser, e.eventPatient, e.eventObs, e.eventType, e.isActive, Data, Ora,
							p.nume, p.prenume, email, ang.nume as angajatNume, ang.email as angajatEmail,
							cabinet
				 */
				
				
				//$t->sendEmail("cipbranea@yahoo.com", "Reamintire programare", "", 'alerte', "", "", 
				$data = array(
							'Pacient' => $task->nume . ' ' . $task->prenume,
							'Medic' => $task->angajatNume,
							'Data' => $task->Data,
							'Ora' => $task->Ora,
							'Cabinet' => $task->cabinet,
							'Email' => 'cipbranea@yahoo.com', //$task->email,
							'From' => $task->cabinet,
							'Telefon' =>$task->telefon,
							//'Template' => 'birthday',
						);
				
				if ($task->tip == "birthday") {
					if ($task->telefon) {													
						$t->sendSMS(array_merge($data, array('Template' => 'birthday')));
					}
					else {														
						$t->sendEmail(array_merge($data, array('Template' => 'birthday')));						
					}					
				}
				
				
				if ($task->tip == "alert") {
					if($task->alert_type == "email") {														
						$t->sendSMS(array_merge($data, array('Template' => 'alerte')));
					}
					else {														
						$t->sendEmail(array_merge($data, array('Template' => 'alerte')));		
					}					
				}
			}
		}
	}
	
	
	private function _out($v, $f=FALSE){
		echo '<pre>';
		print_r($v);
		echo '</pre>';
		if($f) exit();
	}
	

}