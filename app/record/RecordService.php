<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordService extends ModelActiveRecord{

	const TABLE = 'service';
	
	protected $pk = 'serviceid';
	
	public $serviceid;
	public $mentenanta_id;
	public $tip;
	public $contractid;
	public $inregistrat_de;
	public $angajatid;
	public $clientid;
	public $adresaid;
	public $livrare_adresaid;
	public $furnizorid;
	public $urgent;
	public $articolid;
	public $denumire;
	public $serie;
	public $factura;
	public $data_factura;
	public $accesorii;
	public $garantie;
	public $alt_furnizor;
	public $defect;
	public $accesory_sent;
	public $constatare;
	public $rezolvare;	
	public $mod_rezolvare;
	public $data_intrare;
	public $data_est_rez;
	public $data_send_service;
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
		return "serviceid";
	}	
}