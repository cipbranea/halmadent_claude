<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordService_det extends ModelActiveRecord{

	const TABLE = 'service_det';
	
	protected $pk = 'det_serviceid';
	
	public $det_serviceid;
	public $serviceid;
	public $mentenanta_det_id;
	public $service_man_id;
	public $det_data;
	public $det_articolid;
	public $det_ext_articolid;
	public $garantial;
	public $det_angajatid;
	public $det_cant;
	public $det_pret;
	public $det_pretEuro;
	public $comanda;
	public $det_serie;
	public $det_garantie;
	public $miscari_det_id;
	public $det_observatii;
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
//	we have set_id as Pk
	public function getPk(){
		return "det_serviceid";
	}	
}