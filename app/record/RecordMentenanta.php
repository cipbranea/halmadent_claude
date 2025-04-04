<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordMentenanta extends ModelActiveRecord{

	const TABLE = 'mentenanta';
	
	protected $pk = 'mentenanta_id';
	
	public $mentenanta_id;
	public $tip;
	public $contractid;
	public $inregistrat_de;
	public $angajatid;
	public $clientid;
	public $adresaid;
	public $livrare_adresaid;
	public $urgent;	
	public $defect;
	public $constatare;
	public $rezolvare;	
	public $mod_rezolvare;
	public $time_start;
	public $time_end;
	public $time_price;
	public $distanta;
	public $distanta_price;
	public $data_service;
	public $data_receive_service;
	public $rezolvare_service;
	public $data_send_client;
	public $cost_primire;
	public $cost;	
	public $cost_serv_ext;
	public $mod_achitare;
	public $factura_serv;
	public $observatii;
	public $recomandari;
	public $status;
	public $comandaid;
	public $awb;
	public $sign_client;
	public $sign_angajat;
	public $isActive;


	public static function finder( $fields = '*', $className = __CLASS__ ){
		return parent::finder($fields, $className);
	}

	
	public static function strictFields( $strict ){
		return parent::strictFields($strict);
	}
	
	
	/**
	 * get table name.
	 */
	public function getTable(){
		return self::TABLE;
	}
//	we have lucrare_id as Pk
	public function getPk(){
		return "mentenanta_id";
	}	
}