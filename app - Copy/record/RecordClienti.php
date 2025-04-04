<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordClienti extends ModelActiveRecord{

	const TABLE = 'clienti';
	
	protected $pk = 'clientid';
	
	public $clientid;
	public $extID;
	public $nume;
	public $cif;
	public $regcom;
	public $caen_cod;
	public $caen_desc;
	public $cont;
	public $banca;
	public $telefonF;
	public $telefonM;
	public $email;
	public $reprezentant;
	public $reprezentant_id;	
	public $pj;
	public $tipclient;
	public $observatii;
	public $contacte;
	public $deplata;
	public $achitat;
	public $rate;
	public $tip;
	public $isActive;

	public static function finder( $fields = '*', $className = __CLASS__ ){
		return parent::finder($fields, $className);
	}

	
	public static function strictFields( $strict ){
		return parent::strictFields($strict);
	}
	
	/*
	public function save(){
		if($this->clientid > 0){
			echo '9';
			echo $this->clientid;
			$p = DboClienti::finder()->findByclientid($this->clientid);
			$diff = array();
			$dates = array('nume');
			$skip = array();
			foreach($p as $k=>$v){
				if(!in_array($k, $skip)){
					$v1 = $this->$k;
					$v2 = $v;
					//echo $this->$k;
					//print_r($v1) ;
					//print_r($v2);

					if(in_array($k, $dates)){
						$v1 = strtotime($v1);
						$v2 = strtotime($v2);
					}
					
					if($v1 != $v2){	//	diff
						echo 'ceva';
						$diff[$k] = array(
							'old' => $v, 'new' => $this->$k
						);
					}
				}
			}
			if(!empty($diff)){
				$h = new DboHistory();
				$h->saveItem($diff, 'clienti', $this->clientid);
			}
		}
		//print_r($diff);
		//	die("save ? ");
		parent::save();
	}
	*/
	
	/**
	 * get table name.
	 */
	public function getTable(){
		return self::TABLE;
	}
//	we have achit_id as Pk
	public function getPk(){
		return "clientid";
	}	
}